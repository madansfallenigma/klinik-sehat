<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class DoctorCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $pencarian = trim((string) $request->query('q', ''));
        $filterSpesialisasi = (string) $request->query('spesialisasi', '');

        $dokter = Dokter::query()
            ->aktif()
            ->withCount([
                'jadwalPraktik as jadwal_tersedia_count' => fn (Builder $query) => $query->aktif()->akanDatang(),
            ])
            ->when($pencarian !== '', function (Builder $query) use ($pencarian): void {
                $query->where(function (Builder $query) use ($pencarian): void {
                    $query->where('nama_dokter', 'like', '%'.$pencarian.'%')
                        ->orWhere('spesialisasi', 'like', '%'.$pencarian.'%');
                });
            })
            ->when($filterSpesialisasi !== '', fn (Builder $query) => $query->where('spesialisasi', $filterSpesialisasi))
            ->orderBy('nama_dokter')
            ->paginate(9)
            ->withQueryString();

        $daftarSpesialisasi = Dokter::query()
            ->aktif()
            ->select('spesialisasi')
            ->distinct()
            ->orderBy('spesialisasi')
            ->pluck('spesialisasi');

        return view('public.dokter.index', compact('dokter', 'daftarSpesialisasi', 'pencarian', 'filterSpesialisasi'));
    }

    public function show(Dokter $dokter): View
    {
        abort_unless($dokter->status_dokter === Dokter::STATUS_AKTIF, 404);

        $dokter->load('user');

        $jadwal = $dokter->jadwalPraktik()
            ->aktif()
            ->akanDatang()
            ->withCount('reservasiBerhasil')
            ->orderBy('tanggal_praktik')
            ->orderBy('jam_mulai')
            ->get()
            ->filter(fn ($item) => ! $item->is_lewat)
            ->values();

        $jadwalPerTanggal = $jadwal->groupBy(fn ($item) => $item->tanggal_praktik->toDateString());
        $jumlahPasien = $dokter->jumlahPasien();

        return view('public.dokter.show', compact('dokter', 'jadwal', 'jadwalPerTanggal', 'jumlahPasien'));
    }
}
