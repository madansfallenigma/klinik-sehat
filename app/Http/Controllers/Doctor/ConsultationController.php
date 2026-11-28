<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Notifications\ConsultationCompleted;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ConsultationController extends Controller
{
    public function index(Request $request): View
    {
        $dokter = $request->user()->dokter()->first();

        abort_unless($dokter !== null, 403, 'Profil dokter tidak ditemukan.');

        $tanggal = $request->query('tanggal');
        $status = (string) $request->query('status', Reservasi::STATUS_BERHASIL->value);
        $konsultasi = (string) $request->query('konsultasi', '');

        $reservasi = $dokter->reservasi()
            ->with(['pasien.user', 'jadwal', 'pembayaran'])
            ->whereHas('pembayaran', fn (Builder $query) => $query->where('status_pembayaran', Pembayaran::STATUS_TERVERIFIKASI))
            ->when($tanggal, fn (Builder $query) => $query->whereDate('tanggal_konsultasi', $tanggal))
            ->when($status !== '' && $status !== 'semua', fn (Builder $query) => $query->where('status_reservasi', $status))
            ->when($konsultasi !== '' && $konsultasi !== 'semua', fn (Builder $query) => $query->where('status_konsultasi', $konsultasi))
            ->orderBy('tanggal_konsultasi')
            ->orderBy('no_antrean')
            ->paginate(12)
            ->withQueryString();

        return view('dokter.konsultasi.index', compact('dokter', 'reservasi', 'tanggal', 'status', 'konsultasi'));
    }

    public function show(Request $request, Reservasi $reservasi): View
    {
        Gate::authorize('view', $reservasi);

        $reservasi->load(['pasien.user', 'dokter', 'jadwal']);

        return view('dokter.konsultasi.show', compact('reservasi'));
    }

    public function complete(Reservasi $reservasi, NotificationService $notificationService): RedirectResponse
    {
        Gate::authorize('complete', $reservasi);

        if ($reservasi->status_reservasi !== Reservasi::STATUS_BERHASIL) {
            return back()->with('error', 'Reservasi yang dibatalkan tidak dapat diselesaikan.');
        }

        if ($reservasi->status_verifikasi !== Reservasi::VERIFIKASI_SUDAH) {
            return back()->with('error', 'Reservasi belum terverifikasi sehingga belum dapat diselesaikan.');
        }

        if ($reservasi->status_konsultasi === Reservasi::KONSULTASI_SELESAI) {
            return back()->with('info', 'Konsultasi ini sudah ditandai selesai.');
        }

        if ($reservasi->tanggal_konsultasi?->isFuture()) {
            return back()->with('error', 'Konsultasi belum dapat diselesaikan sebelum tanggal konsultasi.');
        }

        $reservasi->update(['status_konsultasi' => Reservasi::KONSULTASI_SELESAI]);
        $reservasi->loadMissing('pasien.user');

        $notificationService->send(
            $reservasi->pasien?->user,
            new ConsultationCompleted($reservasi)
        );

        app(AuditService::class)->log(
            'consultation.completed',
            'Dokter menandai konsultasi selesai untuk reservasi '.$reservasi->no_reservasi.'.',
            $reservasi,
            ['status_konsultasi' => Reservasi::KONSULTASI_MENUNGGU->value],
            ['status_konsultasi' => Reservasi::KONSULTASI_SELESAI->value],
        );

        return back()->with('success', 'Konsultasi berhasil ditandai selesai.');
    }
}
