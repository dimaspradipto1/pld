<?php

namespace App\Http\Controllers;

use App\Models\LayananMagangKpm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LayananMagangKpmController extends Controller
{
    public function index(): View
    {
        $magang = LayananMagangKpm::current();
        return view('pages.layanan-magang.index', compact('magang'));
    }

    public function update(Request $request): RedirectResponse
    {
        if ($request->filled('deskripsi_pengantar_b64')) {
            $decoded = base64_decode((string) $request->input('deskripsi_pengantar_b64'), true);
            if ($decoded !== false) {
                $request->merge(['deskripsi_pengantar' => $decoded]);
            }
        }
        if ($request->filled('konten_lengkap_b64')) {
            $decoded = base64_decode((string) $request->input('konten_lengkap_b64'), true);
            if ($decoded !== false) {
                $request->merge(['konten_lengkap' => $decoded]);
            }
        }

        $validated = $request->validate([
            'hero_judul'          => ['required', 'string', 'max:150'],
            'hero_sorotan'        => ['nullable', 'string', 'max:150'],
            'judul_utama'         => ['required', 'string', 'max:255'],
            'deskripsi_pengantar' => ['nullable', 'string'],
            'konten_lengkap'      => ['required', 'string'],
            'image'               => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'remove_image'        => ['nullable', 'boolean'],
            'galeri_images'       => ['nullable', 'array'],
            'galeri_images.*'     => ['image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'remove_galeri'       => ['nullable', 'array'],
            'remove_galeri.*'     => ['string'],
        ], [
            'hero_judul.required'     => 'Judul Hero wajib diisi.',
            'judul_utama.required'    => 'Judul Utama wajib diisi.',
            'konten_lengkap.required' => 'Prinsip Layanan Magang dan KPM wajib diisi.',
            'image.max'               => 'Ukuran foto utama maksimal 20 MB.',
            'galeri_images.*.max'     => 'Ukuran setiap foto galeri maksimal 20 MB.',
        ]);

        $magang = LayananMagangKpm::current();

        // Thumbnail / Foto Utama
        $imagePath = $magang->image;
        if (($request->boolean('remove_image') || $request->hasFile('image')) && $imagePath) {
            if (str_starts_with($imagePath, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $imagePath));
            }
            $imagePath = null;
        }
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('layanan-magang', 'public');
            $imagePath = 'storage/' . $path;
        }

        // Galeri Foto
        $galeriPaths = is_array($magang->galeri_images) ? $magang->galeri_images : [];
        $toRemove = $request->input('remove_galeri', []);
        if (!empty($toRemove)) {
            foreach ($toRemove as $rmPath) {
                if (str_starts_with($rmPath, 'storage/')) {
                    Storage::disk('public')->delete(str_replace('storage/', '', $rmPath));
                }
            }
            $galeriPaths = array_values(array_diff($galeriPaths, $toRemove));
        }
        if ($request->hasFile('galeri_images')) {
            foreach ($request->file('galeri_images') as $file) {
                $path = $file->store('layanan-magang/galeri', 'public');
                $galeriPaths[] = 'storage/' . $path;
            }
        }

        $magang->update([
            'hero_judul'          => $validated['hero_judul'],
            'hero_sorotan'        => $validated['hero_sorotan'] ?? null,
            'judul_utama'         => $validated['judul_utama'],
            'deskripsi_pengantar' => $validated['deskripsi_pengantar'] ?? null,
            'konten_lengkap'      => $validated['konten_lengkap'],
            'image'               => $imagePath,
            'galeri_images'       => !empty($galeriPaths) ? $galeriPaths : null,
        ]);

        alert()->success('Berhasil!', 'Halaman Layanan Pendampingan Magang dan KPM berhasil diperbarui.');

        return redirect()->route('layanan-magang.index');
    }
}
