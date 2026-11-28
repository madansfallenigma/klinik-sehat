<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ConsultationController extends Controller
{
    public function index(Request $request): View
    {
        $dokter = $request->user()->dokter()->first();

        abort_unless($dokter, 403, 'Profil dokter tidak ditemukan.');

        $tanggal = $request->query('tanggal');
        $status = (string) $request->query('status', Reservasi::STATUS_BERHASIL);

        $reservasi = $dokter->reservasi()
            ->with(['pasien.user', 'jadwal', 'pembayaran'])
            ->whereHas('pembayaran', fn (Builder $query) => $query->where('status_pembayaran', Pembayaran::STATUS_TERVERIFIKASI))
            ->when($tanggal, fn (Builder $query) => $query->whereDate('tanggal_konsultasi', $tanggal))
            ->when($status !== '' && $status !== 'semua', fn (Builder $query) => $query->where('status_reservasi', $status))
            ->orderBy('tanggal_konsultasi')
            ->orderBy('no_antrean')
            ->paginate(12)
            ->withQueryString();

        return view('dokter.konsultasi.index', compact('dokter', 'reservasi', 'tanggal', 'status'));
    }

    public function show(Request $request, Reservasi $reservasi): View
    {
        Gate::authorize('view', $reservasi);

        $reservasi->load(['pasien.user', 'dokter', 'jadwal']);

        return view('dokter.konsultasi.show', compact('reservasi'));
    }
}
