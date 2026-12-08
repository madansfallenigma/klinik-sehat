<?php

namespace App\Services;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Notifications\PaymentVerified;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use RuntimeException;

class MidtransService
{
    public function __construct(
        private NotificationService $notificationService,
        private AuditService $auditService,
    ) {}

    public function enabled(): bool
    {
        return (bool) config('payment.midtrans.enabled')
            && filled(config('payment.midtrans.server_key'))
            && filled(config('payment.midtrans.client_key'));
    }

    public function configure(): void
    {
        Config::$serverKey = (string) config('payment.midtrans.server_key');
        Config::$isProduction = (bool) config('payment.midtrans.is_production');
        Config::$isSanitized = (bool) config('payment.midtrans.is_sanitized', true);
        Config::$is3ds = (bool) config('payment.midtrans.is_3ds', true);
    }

    public function createSnapToken(Pembayaran $pembayaran): string
    {
        if (! $this->enabled()) {
            throw new RuntimeException('Midtrans belum dikonfigurasi.');
        }

        $this->configure();

        $pembayaran->loadMissing(['reservasi.pasien.user', 'reservasi.dokter']);

        if ($pembayaran->status_pembayaran === PaymentStatus::Terverifikasi) {
            throw new RuntimeException('Pembayaran sudah terverifikasi.');
        }

        if ($pembayaran->status_pembayaran === PaymentStatus::Ditolak) {
            throw new RuntimeException('Pembayaran ditolak. Silakan buat reservasi baru.');
        }

        if ($pembayaran->snap_token && $pembayaran->status_pembayaran === PaymentStatus::Pending) {
            return $pembayaran->snap_token;
        }

        $orderId = $this->generateOrderId($pembayaran);

        try {
            $snapToken = Snap::getSnapToken($this->snapParams($pembayaran, $orderId));
        } catch (\Throwable $e) {
            if (str_contains(strtolower($e->getMessage()), 'order_id')) {
                $orderId = $this->generateOrderId($pembayaran);
                $snapToken = Snap::getSnapToken($this->snapParams($pembayaran, $orderId));
            } else {
                throw $e;
            }
        }

        $pembayaran->update([
            'payment_gateway' => 'midtrans',
            'gateway_order_id' => $orderId,
            'snap_token' => $snapToken,
            'metode_pembayaran' => PaymentMethod::Midtrans,
            'status_pembayaran' => PaymentStatus::Pending,
            'alasan_penolakan' => null,
        ]);

        return $snapToken;
    }

    /**
     * @return array<string, mixed>
     */
    private function snapParams(Pembayaran $pembayaran, string $orderId): array
    {
        return [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) round((float) $pembayaran->nominal),
            ],
            'customer_details' => [
                'first_name' => Str::limit((string) ($pembayaran->reservasi?->pasien?->nama ?? 'Pasien'), 50, ''),
                'email' => $pembayaran->reservasi?->pasien?->user?->email,
                'phone' => $pembayaran->reservasi?->pasien?->no_telepon,
            ],
            'item_details' => [[
                'id' => (string) $pembayaran->id_pembayaran,
                'price' => (int) round((float) $pembayaran->nominal),
                'quantity' => 1,
                'name' => Str::limit('Konsultasi '.($pembayaran->reservasi?->dokter?->nama_dokter ?? 'Dokter'), 50, ''),
            ]],
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array{status:string, pembayaran:Pembayaran|null}
     */
    public function handleNotification(array $payload): array
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');
        $transactionStatus = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus = (string) ($payload['fraud_status'] ?? '');
        $paymentType = (string) ($payload['payment_type'] ?? '');
        $transactionId = (string) ($payload['transaction_id'] ?? '');

        $serverKey = (string) config('payment.midtrans.server_key');
        $expectedSignature = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        if ($serverKey === '' || ! hash_equals($expectedSignature, $signatureKey)) {
            $grossFormatted = number_format((float) $grossAmount, 2, '.', '');
            $expectedFormatted = hash('sha512', $orderId.$statusCode.$grossFormatted.$serverKey);
            if ($serverKey === '' || ! hash_equals($expectedFormatted, $signatureKey)) {
                throw new RuntimeException('Signature Midtrans tidak valid.');
            }
            $grossAmount = $grossFormatted;
        }

        $pembayaran = Pembayaran::query()->where('gateway_order_id', $orderId)->first();

        if (! $pembayaran) {
            return ['status' => 'not_found', 'pembayaran' => null];
        }

        $status = $this->mapStatus($transactionStatus, $fraudStatus);
        $expectedAmount = (int) round((float) $pembayaran->nominal);
        $paidAmount = (int) round((float) $grossAmount);
        $amountMismatch = $status === PaymentStatus::Terverifikasi && $paidAmount !== $expectedAmount;

        if ($amountMismatch) {
            $status = PaymentStatus::MenungguVerifikasi;
        }

        $oldStatus = DB::transaction(function () use (
            $pembayaran,
            $status,
            $transactionId,
            $paymentType,
            $payload,
            $amountMismatch,
            $expectedAmount,
            $paidAmount,
        ): ?string {
            $terkunci = Pembayaran::query()->lockForUpdate()->findOrFail($pembayaran->id_pembayaran);

            if ($terkunci->status_pembayaran === PaymentStatus::Terverifikasi && $status !== PaymentStatus::Terverifikasi) {
                return null;
            }

            $gatewayPayload = $payload;

            if ($amountMismatch) {
                $gatewayPayload = array_merge($payload, [
                    'verification_error' => 'Nominal pembayaran tidak sesuai.',
                    'expected_amount' => $expectedAmount,
                    'paid_amount' => $paidAmount,
                ]);
            }

            $updates = [
                'payment_gateway' => 'midtrans',
                'metode_pembayaran' => PaymentMethod::Midtrans,
                'gateway_transaction_id' => $transactionId ?: $terkunci->gateway_transaction_id,
                'gateway_payment_type' => $paymentType ?: $terkunci->gateway_payment_type,
                'gateway_payload' => $gatewayPayload,
                'status_pembayaran' => $status,
            ];

            if ($status === PaymentStatus::Terverifikasi) {
                $updates['waktu_pembayaran'] = $terkunci->waktu_pembayaran ?? now();
                $updates['waktu_verifikasi'] = $terkunci->waktu_verifikasi ?? now();
                $updates['alasan_penolakan'] = null;
            }

            if ($status === PaymentStatus::MenungguVerifikasi || $status === PaymentStatus::Pending) {
                $updates['waktu_pembayaran'] = $terkunci->waktu_pembayaran ?? now();
            }

            $statusSebelumnya = $terkunci->status_pembayaran;
            $terkunci->update($updates);

            if ($status !== PaymentStatus::Terverifikasi) {
                return null;
            }

            $reservasi = $terkunci->reservasi()->lockForUpdate()->first();

            if ($reservasi && $reservasi->status_reservasi !== Reservasi::STATUS_DIBATALKAN) {
                $reservasi->update(['status_verifikasi' => Reservasi::VERIFIKASI_SUDAH]);
                app(ReservationService::class)->issueNumbersIfMissing($reservasi);
            }

            return $statusSebelumnya === PaymentStatus::Terverifikasi ? null : $statusSebelumnya->value;
        });

        $pembayaran = $pembayaran->fresh() ?? $pembayaran;

        if ($amountMismatch) {
            $this->auditService->log(
                'payment.gateway_amount_mismatch',
                'Nominal pembayaran Midtrans '.$orderId.' tidak sesuai.',
                $pembayaran,
                null,
                [
                    'gateway' => 'midtrans',
                    'order_id' => $orderId,
                    'expected_amount' => $expectedAmount,
                    'paid_amount' => $paidAmount,
                ],
            );
        }

        if ($oldStatus !== null) {
            $pembayaran->loadMissing('reservasi.pasien.user');

            $this->notificationService->send(
                $pembayaran->reservasi?->pasien?->user,
                new PaymentVerified($pembayaran)
            );

            $this->auditService->log(
                'payment.gateway_verified',
                'Pembayaran Midtrans '.$orderId.' terverifikasi otomatis.',
                $pembayaran,
                ['status_pembayaran' => $oldStatus],
                [
                    'status_pembayaran' => PaymentStatus::Terverifikasi->value,
                    'gateway' => 'midtrans',
                    'order_id' => $orderId,
                ],
            );
        }

        return ['status' => 'ok', 'pembayaran' => $pembayaran];
    }

    private function mapStatus(string $transactionStatus, string $fraudStatus): PaymentStatus
    {
        return match ($transactionStatus) {
            'capture' => $fraudStatus === 'challenge' ? PaymentStatus::MenungguVerifikasi : PaymentStatus::Terverifikasi,
            'settlement' => PaymentStatus::Terverifikasi,
            'pending' => PaymentStatus::Pending,
            'deny', 'expire', 'cancel' => PaymentStatus::Ditolak,
            default => PaymentStatus::Pending,
        };
    }

    private function generateOrderId(Pembayaran $pembayaran): string
    {
        return 'PAY-'.$pembayaran->id_pembayaran.'-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4));
    }
}
