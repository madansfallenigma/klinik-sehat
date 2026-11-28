<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\UploadBuktiPembayaranRequest;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Services\PaymentProofService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $pasien = $request->user()->pasien()->first();

        abort_unless($pasien !== null, 403, 'Profil pasien tidak ditemukan.');

        $status = (string) $request->query('status', '');

        $pembayaran = $pasien->pembayaran()
            ->with(['reservasi.dokter', 'reservasi.jadwal'])
            ->when($status !== '', fn ($query) => $query->where('status_pembayaran', $status))
            ->latest('id_pembayaran')
            ->paginate(10)
            ->withQueryString();

        return view('pasien.pembayaran.index', compact('pembayaran', 'status'));
    }

    public function show(Request $request, Reservasi $reservasi): View
    {
        Gate::authorize('view', $reservasi);

        $reservasi->load(['pasien.user', 'dokter', 'jadwal']);

        $pembayaran = $reservasi->pembayaran()->firstOrCreate([], [
            'id_pasien' => $reservasi->id_pasien,
            'metode_pembayaran' => Pembayaran::METODE_QRIS,
            'nominal' => (float) ($reservasi->dokter?->biaya_konsultasi ?? 0),
            'status_pembayaran' => Pembayaran::STATUS_PENDING,
        ]);

        $riwayat = $request->user()->pasien?->pembayaran()
            ->with('reservasi.dokter')
            ->latest('id_pembayaran')
            ->limit(5)
            ->get() ?? collect();

        return view('pasien.pembayaran.show', [
            'reservasi' => $reservasi,
            'pembayaran' => $pembayaran,
            'riwayat' => $riwayat,
            'qris' => config('payment.qris'),
            'qrisUrl' => $this->resolveQrisUrl((string) config('payment.qris.image'), (string) config('payment.placeholder_image')),
            'bank' => config('payment.bank'),
            'placeholderImage' => config('payment.placeholder_image'),
        ]);
    }

    public function upload(UploadBuktiPembayaranRequest $request, Pembayaran $pembayaran): RedirectResponse
    {
        $berkas = $request->file('bukti_pembayaran');
        $tipe = strtolower((string) $berkas->getMimeType());

        abort_unless(
            in_array($tipe, ['image/jpeg', 'image/png'], true) && $berkas->getSize() <= 2 * 1024 * 1024,
            422,
            'Bukti pembayaran harus berupa JPG atau PNG dengan ukuran maksimal 2 MB.'
        );

        DB::transaction(function () use ($request, $pembayaran, $berkas, $tipe): void {
            $terkunci = Pembayaran::query()->lockForUpdate()->findOrFail($pembayaran->id_pembayaran);

            abort_unless(Gate::allows('update', $terkunci), 403, 'Bukti pembayaran ini tidak dapat diubah.');

            $ekstensi = strtolower((string) $berkas->getClientOriginalExtension());
            $ekstensi = in_array($ekstensi, ['jpg', 'jpeg', 'png'], true)
                ? $ekstensi
                : ($tipe === 'image/png' ? 'png' : 'jpg');

            $path = $berkas->storeAs(
                'bukti-pembayaran/'.now()->format('Y/m'),
                Str::uuid()->toString().'.'.$ekstensi,
                'local'
            );

            $lama = $terkunci->bukti_pembayaran;

            $terkunci->update([
                'metode_pembayaran' => $request->string('metode_pembayaran')->toString(),
                'bukti_pembayaran' => $path,
                'status_pembayaran' => Pembayaran::STATUS_MENUNGGU,
                'alasan_penolakan' => null,
                'waktu_pembayaran' => now(),
                'waktu_verifikasi' => null,
                'verified_by' => null,
            ]);

            if ($lama && Storage::disk('local')->exists($lama)) {
                Storage::disk('local')->delete($lama);
            }
        });

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
    }

    public function bukti(Pembayaran $pembayaran, PaymentProofService $proofService): Response
    {
        Gate::authorize('view', $pembayaran);

        return $proofService->response($pembayaran);
    }

    private function resolveQrisUrl(string $gambar, string $placeholder): string
    {
        if ($gambar !== '' && Str::startsWith($gambar, ['http://', 'https://'])) {
            return $gambar;
        }

        return asset($gambar !== '' ? $gambar : $placeholder);
    }
}
