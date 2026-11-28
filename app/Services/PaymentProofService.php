<?php

namespace App\Services;

use App\Models\Pembayaran;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class PaymentProofService
{
    public function response(Pembayaran $pembayaran): Response
    {
        abort_unless($pembayaran->bukti_pembayaran !== null, 404, 'Bukti pembayaran belum diunggah.');

        $disk = Storage::disk('local');
        $path = $pembayaran->bukti_pembayaran;

        abort_unless($disk->exists($path), 404, 'Bukti pembayaran tidak ditemukan.');

        $tipe = $disk->mimeType($path) ?: 'application/octet-stream';

        abort_unless(in_array($tipe, ['image/jpeg', 'image/png'], true), 415, 'Format bukti pembayaran tidak didukung.');

        $ekstensi = pathinfo($path, PATHINFO_EXTENSION) ?: 'jpg';
        $nama = 'bukti-'.($pembayaran->reservasi?->no_reservasi ?? $pembayaran->id_pembayaran).'.'.$ekstensi;

        return response($disk->get($path), 200, [
            'Content-Type' => $tipe,
            'Content-Disposition' => 'inline; filename="'.$nama.'"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
