<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSuratRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'nomor_surat' => 'required|unique:surats,nomor_surat',
            'perihal' => 'required|string|max:255',
            'jenis' => 'required|in:masuk,keluar',
            'file_surat' => 'required|file|mimes:pdf|max:20480', // Max 20MB PDF
        ];

        return $rules;
    }
}

