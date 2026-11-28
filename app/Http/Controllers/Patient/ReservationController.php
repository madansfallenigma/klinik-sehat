<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $pasien = $request->user()->pasien()->first();

        abort_unless($pasien, 403, 'Profil pasien tidak ditemukan.');

        $status = (string) $request->query('status', '');

        $reservasi = $pasien->reservasi()
            ->with(['dokter', 'jadwal', 'pembayaran'])
            ->when($status !== '', fn ($query) => $query->where('status_reservasi', $status))
            ->orderByDesc('tanggal_reservasi')
            ->paginate(8)
            ->withQueryString();

        return view('pasien.reservasi.index', compact('pasien', 'reservasi', 'status'));
    }

    public function show(Request $request, Reservasi $reservasi): View
    {
        Gate::authorize('view', $reservasi);

        $reservasi->load(['pasien.user', 'dokter', 'jadwal', 'pembayaran']);

        return view('pasien.reservasi.show', compact('reservasi'));
    }

    public function success(Request $request, Reservasi $reservasi): View
    {
        Gate::authorize('view', $reservasi);

        $reservasi->load(['pasien.user', 'dokter', 'jadwal', 'pembayaran']);

        return view('pasien.reservasi.berhasil', compact('reservasi'));
    }
}
