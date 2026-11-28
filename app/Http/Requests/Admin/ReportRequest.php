<?php

namespace App\Http\Requests\Admin;

use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
            'id_dokter' => ['nullable', 'integer', 'exists:dokter,id_dokter'],
            'status' => ['nullable', Rule::in([Reservasi::STATUS_BERHASIL, Reservasi::STATUS_DIBATALKAN])],
            'verifikasi' => ['nullable', Rule::in([Reservasi::VERIFIKASI_BELUM, Reservasi::VERIFIKASI_SUDAH])],
            'konsultasi' => ['nullable', Rule::in([Reservasi::KONSULTASI_MENUNGGU, Reservasi::KONSULTASI_SELESAI])],
            'pembayaran' => ['nullable', Rule::in([
                Pembayaran::STATUS_PENDING,
                Pembayaran::STATUS_MENUNGGU,
                Pembayaran::STATUS_TERVERIFIKASI,
                Pembayaran::STATUS_DITOLAK,
            ])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'dari' => 'tanggal awal',
            'sampai' => 'tanggal akhir',
            'id_dokter' => 'dokter',
            'status' => 'status reservasi',
            'verifikasi' => 'status verifikasi',
            'konsultasi' => 'status konsultasi',
            'pembayaran' => 'status pembayaran',
        ];
    }
}
