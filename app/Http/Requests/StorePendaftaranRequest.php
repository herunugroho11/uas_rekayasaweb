<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePendaftaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'event_id' => ['required', 'integer', 'exists:events,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'event_id.required' => 'Silakan pilih seminar yang ingin diikuti.',
            'event_id.exists' => 'Seminar yang dipilih tidak ditemukan.',
        ];
    }
}
