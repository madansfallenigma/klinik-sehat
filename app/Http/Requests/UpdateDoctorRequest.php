<?php

namespace App\Http\Requests;

use App\Models\Dokter;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDoctorRequest extends FormRequest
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
        /** @var Dokter $dokter */
        $dokter = $this->route('dokter');
        $idPengguna = $dokter->id_pengguna;

        return [
            'nama_dokter' => ['required', 'string', 'max:150'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'no_telepon' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                $idPengguna
                    ? Rule::unique('users', 'email')->ignore($idPengguna)
                    : Rule::unique('users', 'email'),
                Rule::unique('dokter', 'email')->ignore($dokter->id_dokter, 'id_dokter'),
            ],
            'spesialisasi' => ['required', 'string', 'max:100'],
            'pengalaman' => ['required', 'string', 'max:2000'],
            'biaya_konsultasi' => ['required', 'numeric', 'min:0', 'max:100000000'],
            'status_dokter' => ['required', 'in:'.Dokter::STATUS_AKTIF->value.','.Dokter::STATUS_TIDAK_AKTIF->value],
            'rating' => ['nullable', 'numeric', 'between:0,5'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('email')) {
            $this->merge(['email' => strtolower(trim((string) $this->input('email')))]);
        }
    }
}
