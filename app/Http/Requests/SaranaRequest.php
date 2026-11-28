<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaranaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'icon'          => ['required', 'string', 'max:100'],
            'nama'          => ['required', 'string', 'max:200'],
            'deskripsi'     => ['nullable', 'string', 'max:1000'],
            'konten'        => ['nullable', 'string'],
            'gambar'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'hapus_gambar'  => ['nullable', 'boolean'],
            'galeri'        => ['nullable', 'array'],
            'galeri.*'      => ['image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'hapus_galeri'  => ['nullable', 'array'],
            'hapus_galeri.*'=> ['string'],
            'urutan'        => ['nullable', 'integer', 'min:0'],
            'is_active'     => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'icon.required'   => 'Icon Bootstrap wajib diisi.',
            'nama.required'   => 'Nama fasilitas wajib diisi.',
            'gambar.image'    => 'Gambar utama harus berupa file gambar.',
            'gambar.mimes'    => 'Gambar utama harus berformat JPG, JPEG, PNG, atau WebP.',
            'gambar.max'      => 'Ukuran gambar utama maksimal 20 MB.',
            'galeri.*.image'  => 'Setiap file galeri harus berupa gambar.',
            'galeri.*.mimes'  => 'Foto galeri harus berformat JPG, JPEG, PNG, atau WebP.',
            'galeri.*.max'    => 'Ukuran setiap foto galeri maksimal 20 MB.',
        ];
    }
}
