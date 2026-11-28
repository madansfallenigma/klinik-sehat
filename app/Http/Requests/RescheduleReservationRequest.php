<?php

namespace App\Http\Requests;

use App\Models\Reservasi;
use Illuminate\Foundation\Http\FormRequest;

class RescheduleReservationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $reservasi = $this->route('reservasi');

        return $reservasi instanceof Reservasi
            && $this->user()?->can('reschedule', $reservasi) === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'id_jadwal' => ['required', 'integer', 'exists:jadwal_praktik,id_jadwal'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'id_jadwal' => 'jadwal baru',
        ];
    }
}
