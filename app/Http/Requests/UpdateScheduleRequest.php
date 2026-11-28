<?php

namespace App\Http\Requests;

use App\Models\Dokter;
use App\Models\JadwalPraktik;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateScheduleRequest extends FormRequest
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
        $jadwal = $this->route('jadwal');
        $idDokterSekarang = $jadwal instanceof JadwalPraktik ? $jadwal->id_dokter : null;
        $tanggalSekarang = $jadwal instanceof JadwalPraktik
            ? $jadwal->tanggal_praktik?->toDateString()
            : null;
        $tanggalTidakBerubah = $tanggalSekarang !== null
            && $this->input('tanggal_praktik') === $tanggalSekarang;

        return [
            'id_dokter' => [
                'required',
                Rule::exists('dokter', 'id_dokter')->where(function (QueryBuilder $query) use ($idDokterSekarang): void {
                    $query->where('status_dokter', Dokter::STATUS_AKTIF->value);

                    if ($idDokterSekarang !== null) {
                        $query->orWhere('id_dokter', $idDokterSekarang);
                    }
                }),
            ],
            'tanggal_praktik' => array_merge(
                ['required', 'date'],
                $tanggalTidakBerubah ? [] : ['after_or_equal:today']
            ),
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'kuota_antrean' => ['required', 'integer', 'min:1', 'max:500'],
            'status' => ['required', 'in:'.JadwalPraktik::STATUS_AKTIF->value.','.JadwalPraktik::STATUS_TIDAK_AKTIF->value],
        ];
    }
}
