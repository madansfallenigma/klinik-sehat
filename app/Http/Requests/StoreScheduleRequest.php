<?php

namespace App\Http\Requests;

use App\Models\JadwalPraktik;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreScheduleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'id_dokter' => [
                'required',
                Rule::exists('dokter', 'id_dokter')->where('status_dokter', 'Aktif'),
            ],
            'tanggal_praktik' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'kuota_antrean' => ['required', 'integer', 'min:1', 'max:500'],
            'status' => ['required', 'in:'.JadwalPraktik::STATUS_AKTIF->value.','.JadwalPraktik::STATUS_TIDAK_AKTIF->value],
        ];
    }
}
