<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJadwalKeretaRequest extends FormRequest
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
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
            'nama_kereta' => ['required', 'string', 'max:255'],
            'stasiun_awal' => ['required', 'string', 'max:255'],
            'stasiun_tujuan' => ['required', 'string', 'max:255'],
            'waktu_keberangkatan' => ['required', 'date_format:H:i'],
            'waktu_kedatangan' => ['required', 'date_format:H:i'],
        ];
    }
}
