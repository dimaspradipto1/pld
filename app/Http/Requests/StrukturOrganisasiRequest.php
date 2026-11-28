<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StrukturOrganisasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul'        => ['nullable', 'string', 'max:255'],
            'deskripsi'    => ['nullable', 'string'],
            'url_struktur' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:20480'],
        ];
    }

    public function messages(): array
    {
        return [
            'url_struktur.image' => 'File harus berupa gambar.',
            'url_struktur.mimes' => 'Gambar struktur organisasi harus dalam format PNG, JPG, atau WEBP.',
            'url_struktur.max'   => 'Ukuran gambar maksimal 20 MB.',
        ];
    }
}
