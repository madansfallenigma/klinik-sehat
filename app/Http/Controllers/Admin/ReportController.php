<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReportRequest;
use App\Models\Dokter;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(ReportRequest $request): View
    {
        $filters = $this->filters($request);
        $query = $this->query($filters);

        $ringkasan = [
            'total' => (clone $query)->count(),
            'berhasil' => (clone $query)->where('status_reservasi', Reservasi::STATUS_BERHASIL)->count(),
            'dibatalkan' => (clone $query)->where('status_reservasi', Reservasi::STATUS_DIBATALKAN)->count(),
            'selesai' => (clone $query)->where('status_konsultasi', Reservasi::KONSULTASI_SELESAI)->count(),
            'pendapatan' => (float) (clone $query)
                ->join('pembayaran', 'pembayaran.id_reservasi', '=', 'reservasi.id_reservasi')
                ->where('pembayaran.status_pembayaran', Pembayaran::STATUS_TERVERIFIKASI)
                ->sum('pembayaran.nominal'),
        ];

        $reservasi = $query
            ->with(['pasien.user', 'dokter', 'jadwal', 'pembayaran'])
            ->orderBy('tanggal_konsultasi')
            ->orderBy('no_antrean')
            ->paginate(20)
            ->withQueryString();

        $daftarDokter = Dokter::query()->orderBy('nama_dokter')->get();

        return view('admin.laporan.index', compact('reservasi', 'daftarDokter', 'filters', 'ringkasan'));
    }

    public function export(ReportRequest $request): StreamedResponse
    {
        $filters = $this->filters($request);

        $query = $this->query($filters)
            ->with(['pasien.user', 'dokter', 'jadwal', 'pembayaran'])
            ->orderBy('tanggal_konsultasi')
            ->orderBy('no_antrean');

        $namaFile = 'laporan-reservasi-'.$filters['dari'].'-'.$filters['sampai'].'.csv';

        return response()->streamDownload(function () use ($query): void {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'No Reservasi',
                'Tanggal Konsultasi',
                'Jam',
                'Pasien',
                'NIK',
                'Dokter',
                'Status Reservasi',
                'Status Verifikasi',
                'Status Konsultasi',
                'Status Pembayaran',
                'Nominal',
                'Metode',
            ]);

            $query->chunk(200, function ($reservasi) use ($handle): void {
                foreach ($reservasi as $item) {
                    /** @var Reservasi $item */
                    fputcsv($handle, [
                        $item->no_reservasi,
                        $item->tanggal_konsultasi?->toDateString(),
                        $item->jam_konsultasi,
                        $item->pasien?->nama,
                        $item->pasien?->nik,
                        $item->dokter?->nama_dokter,
                        $item->status_reservasi->value,
                        $item->status_verifikasi->value,
                        $item->status_konsultasi->value,
                        $item->pembayaran?->status_label ?? '-',
                        $item->pembayaran ? (float) $item->pembayaran->nominal : 0,
                        $item->pembayaran?->metode_pembayaran->value ?? '-',
                    ]);
                }
            });

            fclose($handle);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * @return array{dari: string, sampai: string, id_dokter: ?int, status: ?string, verifikasi: ?string, konsultasi: ?string, pembayaran: ?string}
     */
    private function filters(ReportRequest $request): array
    {
        $dari = $request->date('dari') ?? now()->startOfMonth();
        $sampai = $request->date('sampai') ?? now()->endOfMonth();

        if ($sampai->lt($dari)) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        return [
            'dari' => $dari->toDateString(),
            'sampai' => $sampai->toDateString(),
            'id_dokter' => $request->filled('id_dokter') ? $request->integer('id_dokter') : null,
            'status' => $request->string('status')->toString() ?: null,
            'verifikasi' => $request->string('verifikasi')->toString() ?: null,
            'konsultasi' => $request->string('konsultasi')->toString() ?: null,
            'pembayaran' => $request->string('pembayaran')->toString() ?: null,
        ];
    }

    /**
     * @param  array{dari: string, sampai: string, id_dokter: ?int, status: ?string, verifikasi: ?string, konsultasi: ?string, pembayaran: ?string}  $filters
     */
    private function query(array $filters): Builder
    {
        return Reservasi::query()
            ->whereDate('tanggal_konsultasi', '>=', $filters['dari'])
            ->whereDate('tanggal_konsultasi', '<=', $filters['sampai'])
            ->when($filters['id_dokter'], fn (Builder $query, int $idDokter) => $query->where('id_dokter', $idDokter))
            ->when($filters['status'], fn (Builder $query, string $status) => $query->where('status_reservasi', $status))
            ->when($filters['verifikasi'], fn (Builder $query, string $verifikasi) => $query->where('status_verifikasi', $verifikasi))
            ->when($filters['konsultasi'], fn (Builder $query, string $konsultasi) => $query->where('status_konsultasi', $konsultasi))
            ->when($filters['pembayaran'], fn (Builder $query, string $pembayaran) => $query->whereHas(
                'pembayaran',
                fn (Builder $pembayaranQuery) => $pembayaranQuery->where('status_pembayaran', $pembayaran)
            ));
    }
}
