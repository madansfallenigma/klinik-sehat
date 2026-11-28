<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $dokter = $request->user()->dokter()->with('user')->first();

        abort_unless($dokter !== null, 403, 'Profil dokter tidak ditemukan.');

        $reservasiHariIni = $dokter->reservasi()
            ->with(['pasien.user', 'jadwal'])
            ->whereDate('tanggal_konsultasi', today())
            ->where('status_reservasi', Reservasi::STATUS_BERHASIL)
            ->orderBy('no_antrean')
            ->get();

        $jadwalMendatang = $dokter->jadwalPraktik()
            ->aktif()
            ->akanDatang()
            ->withCount('reservasiBerhasil')
            ->orderBy('tanggal_praktik')
            ->orderBy('jam_mulai')
            ->take(5)
            ->get();

        $ringkasan = [
            'hari_ini' => $reservasiHariIni->count(),
            'mendatang' => $dokter->reservasi()
                ->whereDate('tanggal_konsultasi', '>', today())
                ->where('status_reservasi', Reservasi::STATUS_BERHASIL)
                ->count(),
            'total_pasien' => $dokter->jumlahPasien(),
            'belum_diverifikasi' => $dokter->reservasi()
                ->where('status_verifikasi', Reservasi::VERIFIKASI_BELUM)
                ->where('status_reservasi', Reservasi::STATUS_BERHASIL)
                ->count(),
        ];

        return view('dokter.dashboard', compact('dokter', 'reservasiHariIni', 'jadwalMendatang', 'ringkasan'));
    }
}
