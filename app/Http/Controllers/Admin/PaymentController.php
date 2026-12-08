<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RejectPembayaranRequest;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Notifications\PaymentRejected;
use App\Notifications\PaymentVerified;
use App\Services\AuditService;
use App\Services\NotificationService;
use App\Services\PaymentProofService;
use App\Services\ReservationService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $pencarian = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $metode = (string) $request->query('metode', '');

        $pembayaran = Pembayaran::query()
            ->with(['reservasi.pasien.user', 'reservasi.dokter', 'verifier'])
            ->when($status !== '', fn (Builder $query) => $query->where('status_pembayaran', $status))
            ->when($metode !== '', fn (Builder $query) => $query->where('metode_pembayaran', $metode))
            ->when($pencarian !== '', function (Builder $query) use ($pencarian): void {
                $query->where(function (Builder $query) use ($pencarian): void {
                    $query->whereHas('reservasi', fn (Builder $reservasi) => $reservasi->where('no_reservasi', 'like', '%'.$pencarian.'%'))
                        ->orWhereHas('reservasi.pasien.user', fn (Builder $user) => $user->where('nama', 'like', '%'.$pencarian.'%'));
                });
            })
            ->latest('id_pembayaran')
            ->paginate(12)
            ->withQueryString();

        return view('admin.pembayaran.index', compact('pembayaran', 'pencarian', 'status', 'metode'));
    }

    public function show(Pembayaran $pembayaran): View
    {
        Gate::authorize('review', $pembayaran);

        $pembayaran->load(['reservasi.pasien.user', 'reservasi.dokter', 'reservasi.jadwal', 'verifier']);

        return view('admin.pembayaran.show', compact('pembayaran'));
    }

    public function bukti(Pembayaran $pembayaran, PaymentProofService $proofService): Response
    {
        Gate::authorize('review', $pembayaran);

        return $proofService->response($pembayaran);
    }

    public function verify(
        Pembayaran $pembayaran,
        ReservationService $reservationService,
        NotificationService $notificationService
    ): RedirectResponse {
        Gate::authorize('review', $pembayaran);

        $hasil = DB::transaction(function () use ($pembayaran, $reservationService): string {
            $terkunci = Pembayaran::query()->lockForUpdate()->findOrFail($pembayaran->id_pembayaran);

            if ($terkunci->status_pembayaran === Pembayaran::STATUS_TERVERIFIKASI) {
                return 'sudah';
            }

            if ($terkunci->status_pembayaran !== Pembayaran::STATUS_MENUNGGU) {
                return 'belum_upload';
            }

            $reservasi = Reservasi::query()->lockForUpdate()->findOrFail($terkunci->id_reservasi);

            if ($reservasi->status_reservasi === Reservasi::STATUS_DIBATALKAN) {
                return 'dibatalkan';
            }

            $gatewayPayload = $terkunci->gateway_payload;

            if (is_array($gatewayPayload)) {
                unset($gatewayPayload['verification_error'], $gatewayPayload['expected_amount'], $gatewayPayload['paid_amount']);
            }

            $terkunci->update([
                'status_pembayaran' => Pembayaran::STATUS_TERVERIFIKASI,
                'alasan_penolakan' => null,
                'gateway_payload' => $gatewayPayload,
                'waktu_verifikasi' => now(),
                'verified_by' => auth()->id(),
            ]);

            $reservasi->update(['status_verifikasi' => Reservasi::VERIFIKASI_SUDAH]);

            $reservationService->issueNumbersIfMissing($reservasi);

            return 'berhasil';
        });

        $pembayaran->refresh();

        if ($hasil === 'berhasil') {
            $pembayaran->loadMissing('reservasi.pasien.user');

            $notificationService->send(
                $pembayaran->reservasi?->pasien?->user,
                new PaymentVerified($pembayaran)
            );

            app(AuditService::class)->log(
                'payment.verified',
                'Admin memverifikasi pembayaran '.$pembayaran->id_pembayaran.'.',
                $pembayaran,
                ['status_pembayaran' => Pembayaran::STATUS_MENUNGGU->value],
                ['status_pembayaran' => Pembayaran::STATUS_TERVERIFIKASI->value],
            );
        }

        return match ($hasil) {
            'berhasil' => back()->with('success', 'Pembayaran diverifikasi. Reservasi pasien telah dikonfirmasi.'),
            'sudah' => back()->with('info', 'Pembayaran ini sudah terverifikasi.'),
            'dibatalkan' => back()->with('error', 'Reservasi dibatalkan, pembayaran tidak dapat diverifikasi.'),
            default => back()->with('error', 'Bukti pembayaran belum diunggah pasien.'),
        };
    }

    public function reject(
        RejectPembayaranRequest $request,
        Pembayaran $pembayaran,
        NotificationService $notificationService
    ): RedirectResponse {
        Gate::authorize('review', $pembayaran);

        $hasil = DB::transaction(function () use ($request, $pembayaran): string {
            $terkunci = Pembayaran::query()->lockForUpdate()->findOrFail($pembayaran->id_pembayaran);

            if ($terkunci->status_pembayaran !== Pembayaran::STATUS_MENUNGGU) {
                return 'tidak_valid';
            }

            $terkunci->update([
                'status_pembayaran' => Pembayaran::STATUS_DITOLAK,
                'alasan_penolakan' => $request->string('alasan_penolakan')->trim()->toString(),
                'waktu_verifikasi' => now(),
                'verified_by' => auth()->id(),
            ]);

            return 'berhasil';
        });

        $pembayaran->refresh();

        if ($hasil === 'berhasil') {
            $pembayaran->loadMissing('reservasi.pasien.user');

            $notificationService->send(
                $pembayaran->reservasi?->pasien?->user,
                new PaymentRejected($pembayaran)
            );

            app(AuditService::class)->log(
                'payment.rejected',
                'Admin menolak pembayaran '.$pembayaran->id_pembayaran.'.',
                $pembayaran,
                ['status_pembayaran' => Pembayaran::STATUS_MENUNGGU->value],
                ['status_pembayaran' => Pembayaran::STATUS_DITOLAK->value, 'alasan_penolakan' => $pembayaran->alasan_penolakan],
            );
        }

        return $hasil === 'berhasil'
            ? back()->with('success', 'Pembayaran ditolak. Pasien dapat mengunggah ulang bukti pembayaran.')
            : back()->with('error', 'Hanya pembayaran yang menunggu verifikasi yang dapat ditolak.');
    }
}
