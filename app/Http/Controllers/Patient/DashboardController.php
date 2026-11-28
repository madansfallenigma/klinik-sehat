<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $pasien = $request->user()->pasien()->with('user')->first();

        abort_unless($pasien !== null, 403, 'Profil pasien tidak ditemukan.');

        $reservasiAktif = $pasien->reservasi()
            ->with(['dokter', 'jadwal'])
            ->berhasil()
            ->akanDatang()
            ->orderBy('tanggal_konsultasi')
            ->orderBy('no_antrean')
            ->get();

        $reservasiBerikutnya = $reservasiAktif->first();

        $ringkasan = [
            'total' => $pasien->reservasi()->count(),
            'aktif' => $reservasiAktif->count(),
            'terverifikasi' => $pasien->reservasi()->where('status_verifikasi', Reservasi::VERIFIKASI_SUDAH)->count(),
            'dibatalkan' => $pasien->reservasi()->where('status_reservasi', Reservasi::STATUS_DIBATALKAN)->count(),
        ];

        $reservasiTerbaru = $pasien->reservasi()
            ->with(['dokter', 'jadwal'])
            ->latest('tanggal_reservasi')
            ->take(5)
            ->get();

        return view('pasien.dashboard', compact(
            'pasien',
            'reservasiBerikutnya',
            'ringkasan',
            'reservasiTerbaru'
        ));
    }
}
