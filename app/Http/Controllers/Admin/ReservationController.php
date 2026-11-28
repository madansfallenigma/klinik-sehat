<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\Reservasi;
use App\Notifications\ReservationCancelled;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $pencarian = trim((string) $request->query('q', ''));
        $tanggal = $request->query('tanggal');
        $idDokter = $request->query('id_dokter');
        $status = $request->query('status');
        $verifikasi = $request->query('verifikasi');

        $reservasi = Reservasi::query()
            ->with(['pasien.user', 'dokter', 'jadwal'])
            ->when($pencarian !== '', function (Builder $query) use ($pencarian): void {
                $query->where(function (Builder $query) use ($pencarian): void {
                    $query->where('no_reservasi', 'like', '%'.$pencarian.'%')
                        ->orWhereHas('pasien.user', fn (Builder $user) => $user->where('nama', 'like', '%'.$pencarian.'%'));
                });
            })
            ->when($tanggal, fn (Builder $query) => $query->whereDate('tanggal_konsultasi', $tanggal))
            ->when($idDokter, fn (Builder $query) => $query->where('id_dokter', $idDokter))
            ->when($status, fn (Builder $query) => $query->where('status_reservasi', $status))
            ->when($verifikasi, fn (Builder $query) => $query->where('status_verifikasi', $verifikasi))
            ->latest('tanggal_reservasi')
            ->paginate(12)
            ->withQueryString();

        $daftarDokter = Dokter::query()->orderBy('nama_dokter')->get();

        return view('admin.reservasi.index', compact(
            'reservasi',
            'daftarDokter',
            'pencarian',
            'tanggal',
            'idDokter',
            'status',
            'verifikasi'
        ));
    }

    public function show(Reservasi $reservasi): View
    {
        $reservasi->load(['pasien.user', 'dokter', 'jadwal']);

        return view('admin.reservasi.show', compact('reservasi'));
    }

    public function verify(Reservasi $reservasi): RedirectResponse
    {
        if ($reservasi->status_reservasi !== Reservasi::STATUS_BERHASIL) {
            return back()->with('error', 'Reservasi yang dibatalkan tidak dapat diverifikasi.');
        }

        if ($reservasi->status_verifikasi === Reservasi::VERIFIKASI_SUDAH) {
            return back()->with('info', 'Reservasi ini sudah terverifikasi.');
        }

        $reservasi->update(['status_verifikasi' => Reservasi::VERIFIKASI_SUDAH]);

        app(AuditService::class)->log(
            'reservation.verified',
            'Admin memverifikasi reservasi '.$reservasi->no_reservasi.'.',
            $reservasi,
            ['status_verifikasi' => Reservasi::VERIFIKASI_BELUM->value],
            ['status_verifikasi' => Reservasi::VERIFIKASI_SUDAH->value],
        );

        return back()->with('success', 'Reservasi berhasil diverifikasi.');
    }

    public function cancel(Reservasi $reservasi, NotificationService $notificationService): RedirectResponse
    {
        if ($reservasi->status_reservasi === Reservasi::STATUS_DIBATALKAN) {
            return back()->with('info', 'Reservasi ini sudah dibatalkan.');
        }

        $reservasi->update(['status_reservasi' => Reservasi::STATUS_DIBATALKAN]);
        $reservasi->loadMissing('pasien.user');

        $notificationService->send(
            $reservasi->pasien?->user,
            new ReservationCancelled($reservasi, 'Reservasi dibatalkan oleh admin klinik.')
        );

        app(AuditService::class)->log(
            'reservation.cancelled_by_admin',
            'Admin membatalkan reservasi '.$reservasi->no_reservasi.'.',
            $reservasi,
            ['status_reservasi' => Reservasi::STATUS_BERHASIL->value],
            ['status_reservasi' => Reservasi::STATUS_DIBATALKAN->value],
        );

        return back()->with('success', 'Reservasi berhasil dibatalkan.');
    }
}
