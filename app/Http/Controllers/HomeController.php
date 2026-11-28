<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\Pasien;
use App\Models\Reservasi;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class HomeController extends Controller
{
    public function index(): View
    {
        $dokterUnggulan = Dokter::query()
            ->where('status_dokter', Dokter::STATUS_AKTIF)
            ->withCount([
                'jadwalPraktik as jadwal_tersedia_count' => fn (Builder $query) => $query
                    ->where('status', JadwalPraktik::STATUS_AKTIF)
                    ->whereDate('tanggal_praktik', '>=', today()),
            ])
            ->orderByDesc('rating')
            ->orderBy('nama_dokter')
            ->take(4)
            ->get();

        $statistik = [
            'dokter' => Dokter::query()->where('status_dokter', Dokter::STATUS_AKTIF)->count(),
            'pasien' => Pasien::query()->count(),
            'reservasi' => Reservasi::query()->where('status_reservasi', Reservasi::STATUS_BERHASIL)->count(),
        ];

        return view('public.home', compact('dokterUnggulan', 'statistik'));
    }
}
