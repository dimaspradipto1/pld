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
            'icon'            => ['required', 'string', 'max:100'],
            'nama'            => ['required', 'string', 'max:200'],
            'deskripsi'       => ['nullable', 'string'],
            'image'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'galeri_images'   => ['nullable', 'array'],
            'galeri_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'remove_image'    => ['nullable', 'boolean'],
            'remove_galeri'   => ['nullable', 'array'],
            'remove_galeri.*' => ['string'],
            'urutan'          => ['nullable', 'integer', 'min:0'],
            'is_active'       => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'icon.required'         => 'Icon Bootstrap wajib diisi.',
            'nama.required'         => 'Nama sarana/fasilitas wajib diisi.',
            'image.image'           => 'Foto utama harus berupa file gambar.',
            'image.mimes'           => 'Format foto utama harus JPG, JPEG, PNG, atau WebP.',
            'image.max'             => 'Ukuran foto utama maksimal 20 MB.',
            'galeri_images.*.image' => 'Semua file galeri harus berupa gambar.',
            'galeri_images.*.mimes' => 'Format foto galeri harus JPG, JPEG, PNG, atau WebP.',
            'galeri_images.*.max'   => 'Ukuran setiap foto galeri maksimal 20 MB.',
        ];
    }
}
