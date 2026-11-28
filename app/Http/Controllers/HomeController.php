<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Reservasi;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class HomeController extends Controller
{
    public function index(): View
    {
        $dokterUnggulan = Dokter::query()
            ->aktif()
            ->withCount([
                'jadwalPraktik as jadwal_tersedia_count' => fn (Builder $query) => $query->aktif()->akanDatang(),
            ])
            ->orderByDesc('rating')
            ->orderBy('nama_dokter')
            ->take(4)
            ->get();

        $statistik = [
            'dokter' => Dokter::query()->aktif()->count(),
            'pasien' => Pasien::query()->count(),
            'reservasi' => Reservasi::query()->where('status_reservasi', Reservasi::STATUS_BERHASIL)->count(),
        ];

        return view('public.home', compact('dokterUnggulan', 'statistik'));
    }
}
