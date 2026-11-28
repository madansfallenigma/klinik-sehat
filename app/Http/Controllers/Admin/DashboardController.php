<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\Pasien;
use App\Models\Reservasi;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $ringkasan = [
            'dokter_aktif' => Dokter::query()->aktif()->count(),
            'total_dokter' => Dokter::query()->count(),
            'pasien' => Pasien::query()->count(),
            'jadwal_hari_ini' => JadwalPraktik::query()->whereDate('tanggal_praktik', today())->count(),
            'reservasi_hari_ini' => Reservasi::query()
                ->whereDate('tanggal_konsultasi', today())
                ->where('status_reservasi', Reservasi::STATUS_BERHASIL)
                ->count(),
            'belum_diverifikasi' => Reservasi::query()
                ->where('status_verifikasi', Reservasi::VERIFIKASI_BELUM)
                ->where('status_reservasi', Reservasi::STATUS_BERHASIL)
                ->count(),
            'total_reservasi' => Reservasi::query()->where('status_reservasi', Reservasi::STATUS_BERHASIL)->count(),
        ];

        $jadwalHariIni = JadwalPraktik::query()
            ->with('dokter')
            ->withCount('reservasiBerhasil')
            ->whereDate('tanggal_praktik', today())
            ->orderBy('jam_mulai')
            ->get();

        $reservasiHariIni = Reservasi::query()
            ->with(['pasien.user', 'dokter', 'jadwal'])
            ->whereDate('tanggal_konsultasi', today())
            ->where('status_reservasi', Reservasi::STATUS_BERHASIL)
            ->orderBy('no_antrean')
            ->take(8)
            ->get();

        $reservasiTerbaru = Reservasi::query()
            ->with(['pasien.user', 'dokter', 'jadwal'])
            ->latest('tanggal_reservasi')
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'ringkasan',
            'jadwalHariIni',
            'reservasiHariIni',
            'reservasiTerbaru'
        ));
    }
}
