<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\User;
use App\Notifications\PaymentVerified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class MidtransPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_midtrans_token_endpoint_returns_503_when_disabled(): void
    {
        config(['payment.midtrans.enabled' => false]);

        $reservasi = Reservasi::factory()->create();
        $pembayaran = Pembayaran::factory()->forReservasi($reservasi)->create();
        $user = $reservasi->pasien->user;

        $this->actingAs($user)
            ->postJson(route('pasien.pembayaran.midtrans.token', $pembayaran))
            ->assertStatus(503);
    }

    public function test_midtrans_webhook_rejects_invalid_signature(): void
    {
        config(['payment.midtrans.server_key' => 'test-server-key']);

        $this->postJson(route('midtrans.webhook'), [
            'order_id' => 'PAY-1-20261128120000-ABCD',
            'status_code' => '200',
            'gross_amount' => '150000.00',
            'signature_key' => 'invalid',
            'transaction_status' => 'settlement',
        ])->assertStatus(400);
    }

    public function test_midtrans_webhook_verifies_payment_and_reservation(): void
    {
        Notification::fake();

        config(['payment.midtrans.server_key' => 'test-server-key']);

        $reservasi = Reservasi::factory()->create([
            'status_reservasi' => Reservasi::STATUS_BERHASIL,
            'status_verifikasi' => Reservasi::VERIFIKASI_BELUM,
        ]);
        $pembayaran = Pembayaran::factory()->forReservasi($reservasi)->create([
            'status_pembayaran' => Pembayaran::STATUS_PENDING,
            'payment_gateway' => 'midtrans',
            'gateway_order_id' => 'PAY-TEST-001',
            'nominal' => 150000,
        ]);

        $signature = hash('sha512', 'PAY-TEST-001200150000.00test-server-key');

        $this->postJson(route('midtrans.webhook'), [
            'order_id' => 'PAY-TEST-001',
            'status_code' => '200',
            'gross_amount' => '150000.00',
            'signature_key' => $signature,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'transaction_id' => 'trx-123',
        ])->assertOk();

        $pembayaran->refresh();
        $reservasi->refresh();

        $this->assertSame(Pembayaran::STATUS_TERVERIFIKASI, $pembayaran->status_pembayaran);
        $this->assertSame(Reservasi::VERIFIKASI_SUDAH, $reservasi->status_verifikasi);
        $this->assertSame('midtrans', $pembayaran->payment_gateway);
        $this->assertDatabaseHas('audit_logs', ['action' => 'payment.gateway_verified']);
        Notification::assertSentTo($reservasi->pasien->user, PaymentVerified::class);
    }

    public function test_midtrans_webhook_with_mismatched_amount_requires_manual_review(): void
    {
        Notification::fake();

        config(['payment.midtrans.server_key' => 'test-server-key']);

        $reservasi = Reservasi::factory()->create([
            'status_reservasi' => Reservasi::STATUS_BERHASIL,
            'status_verifikasi' => Reservasi::VERIFIKASI_BELUM,
        ]);
        $pembayaran = Pembayaran::factory()->forReservasi($reservasi)->create([
            'status_pembayaran' => Pembayaran::STATUS_PENDING,
            'payment_gateway' => 'midtrans',
            'gateway_order_id' => 'PAY-MISMATCH-001',
            'nominal' => 150000,
        ]);

        $signature = hash('sha512', 'PAY-MISMATCH-001200100000.00test-server-key');

        $this->postJson(route('midtrans.webhook'), [
            'order_id' => 'PAY-MISMATCH-001',
            'status_code' => '200',
            'gross_amount' => '100000.00',
            'signature_key' => $signature,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'transaction_id' => 'trx-mismatch',
        ])->assertOk();

        $pembayaran->refresh();
        $reservasi->refresh();

        $this->assertSame(Pembayaran::STATUS_MENUNGGU, $pembayaran->status_pembayaran);
        $this->assertSame(Reservasi::VERIFIKASI_BELUM, $reservasi->status_verifikasi);
        $this->assertSame('Nominal pembayaran tidak sesuai.', $pembayaran->gateway_payload['verification_error']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'payment.gateway_amount_mismatch']);
        Notification::assertNothingSent();
    }

    public function test_admin_can_verify_midtrans_payment_and_clear_mismatch_flag(): void
    {
        Notification::fake();

        $reservasi = Reservasi::factory()->create([
            'status_reservasi' => Reservasi::STATUS_BERHASIL,
            'status_verifikasi' => Reservasi::VERIFIKASI_BELUM,
        ]);
        $pembayaran = Pembayaran::factory()->forReservasi($reservasi)->create([
            'status_pembayaran' => Pembayaran::STATUS_MENUNGGU,
            'payment_gateway' => 'midtrans',
            'gateway_order_id' => 'PAY-ADMIN-001',
            'nominal' => 150000,
            'gateway_payload' => [
                'verification_error' => 'Nominal pembayaran tidak sesuai.',
                'expected_amount' => 150000,
                'paid_amount' => 100000,
            ],
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.pembayaran.verify', $pembayaran))
            ->assertSessionHasNoErrors();

        $pembayaran->refresh();
        $reservasi->refresh();

        $this->assertSame(Pembayaran::STATUS_TERVERIFIKASI, $pembayaran->status_pembayaran);
        $this->assertSame(Reservasi::VERIFIKASI_SUDAH, $reservasi->status_verifikasi);
        $this->assertArrayNotHasKey('verification_error', $pembayaran->gateway_payload ?? []);
        Notification::assertSentTo($reservasi->pasien->user, PaymentVerified::class);
    }

    public function test_midtrans_webhook_is_idempotent_for_duplicate_paid_notification(): void
    {
        Notification::fake();

        config(['payment.midtrans.server_key' => 'test-server-key']);

        $reservasi = Reservasi::factory()->create([
            'status_reservasi' => Reservasi::STATUS_BERHASIL,
            'status_verifikasi' => Reservasi::VERIFIKASI_BELUM,
        ]);
        $pembayaran = Pembayaran::factory()->forReservasi($reservasi)->create([
            'status_pembayaran' => Pembayaran::STATUS_PENDING,
            'payment_gateway' => 'midtrans',
            'gateway_order_id' => 'PAY-DUPLICATE-001',
            'nominal' => 150000,
        ]);

        $payload = [
            'order_id' => 'PAY-DUPLICATE-001',
            'status_code' => '200',
            'gross_amount' => '150000.00',
            'signature_key' => hash('sha512', 'PAY-DUPLICATE-001200150000.00test-server-key'),
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'transaction_id' => 'trx-duplicate',
        ];

        $this->postJson(route('midtrans.webhook'), $payload)->assertOk();
        $this->postJson(route('midtrans.webhook'), $payload)->assertOk();

        $this->assertSame(Pembayaran::STATUS_TERVERIFIKASI, $pembayaran->fresh()->status_pembayaran);
        $this->assertSame(1, AuditLog::query()->where('action', 'payment.gateway_verified')->count());
        Notification::assertSentToTimes($reservasi->pasien->user, PaymentVerified::class, 1);
    }
}
