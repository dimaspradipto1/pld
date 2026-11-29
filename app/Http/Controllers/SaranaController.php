<?php

namespace App\Http\Controllers;

use App\DataTables\SaranaDataTable;
use App\Http\Requests\SaranaRequest;
use App\Models\Sarana;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SaranaController extends Controller
{
    /**
     * Tampilkan daftar sarana via DataTables.
     */
    public function index(SaranaDataTable $dataTables)
    {
        Sarana::ensureColumns();
        return $dataTables->render('pages.sarana.index');
    }

    /**
     * Tampilkan form tambah sarana.
     */
    public function create(): View
    {
        Sarana::ensureColumns();
        return view('pages.sarana.create');
    }

    /**
     * Simpan data sarana baru.
     */
    public function store(SaranaRequest $request): RedirectResponse
    {
        Sarana::ensureColumns();

        $imagePath = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('sarana', 'public');
            $imagePath = 'storage/' . $path;
        }

        $galeriPaths = [];
        if ($request->hasFile('galeri_images')) {
            foreach ($request->file('galeri_images') as $file) {
                $path = $file->store('sarana/galeri', 'public');
                $galeriPaths[] = 'storage/' . $path;
            }
        }

        Sarana::create([
            'icon'          => $request->icon,
            'nama'          => $request->nama,
            'deskripsi'     => $request->deskripsi,
            'image'         => $imagePath,
            'galeri_images' => !empty($galeriPaths) ? $galeriPaths : null,
            'urutan'        => $request->urutan ?? 0,
            'is_active'     => $request->boolean('is_active', true),
        ]);

        alert()->success('Berhasil!', 'Fasilitas berhasil ditambahkan.');

        return redirect()->route('sarana.index');
    }

    /**
     * Tampilkan form edit sarana.
     */
    public function edit(Sarana $sarana): View
    {
        Sarana::ensureColumns();
        return view('pages.sarana.edit', compact('sarana'));
    }

    /**
     * Update data sarana.
     */
    public function update(SaranaRequest $request, Sarana $sarana): RedirectResponse
    {
        Sarana::ensureColumns();

        $imagePath = $sarana->image;

        // Hapus foto utama jika dicentang hapus atau diganti dengan foto baru
        if (($request->boolean('remove_image') || $request->hasFile('image')) && $sarana->image) {
            Storage::disk('public')->delete(str_replace('storage/', '', $sarana->image));
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('sarana', 'public');
            $imagePath = 'storage/' . $path;
        }

        // Kelola galeri foto tambahan
        $galeriPaths = is_array($sarana->galeri_images) ? $sarana->galeri_images : [];
        $toRemove = $request->input('remove_galeri', []);
        if (!empty($toRemove)) {
            foreach ($toRemove as $rmPath) {
                Storage::disk('public')->delete(str_replace('storage/', '', $rmPath));
            }
            $galeriPaths = array_values(array_diff($galeriPaths, $toRemove));
        }

        if ($request->hasFile('galeri_images')) {
            foreach ($request->file('galeri_images') as $file) {
                $path = $file->store('sarana/galeri', 'public');
                $galeriPaths[] = 'storage/' . $path;
            }
        }

        $sarana->update([
            'icon'          => $request->icon,
            'nama'          => $request->nama,
            'deskripsi'     => $request->deskripsi,
            'image'         => $imagePath,
            'galeri_images' => !empty($galeriPaths) ? $galeriPaths : null,
            'urutan'        => $request->urutan ?? 0,
            'is_active'     => $request->boolean('is_active', true),
        ]);

        alert()->success('Berhasil!', 'Fasilitas berhasil diperbarui.');

        return redirect()->route('sarana.index');
    }

    /**
     * Hapus data sarana.
     */
    public function destroy(Sarana $sarana): RedirectResponse
    {
        if ($sarana->image) {
            Storage::disk('public')->delete(str_replace('storage/', '', $sarana->image));
        }

        if (is_array($sarana->galeri_images)) {
            foreach ($sarana->galeri_images as $img) {
                Storage::disk('public')->delete(str_replace('storage/', '', $img));
            }
        }

        $sarana->delete();

        alert()->success('Berhasil!', 'Fasilitas berhasil dihapus.');

        return redirect()->route('sarana.index');
    }
}
