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
    public function __construct()
    {
        Sarana::ensureColumns();
    }

    /**
     * Tampilkan daftar fasilitas via DataTables.
     */
    public function index(SaranaDataTable $dataTables)
    {
        return $dataTables->render('pages.sarana.index');
    }

    public function create(): View
    {
        return view('pages.sarana.create');
    }

    public function store(SaranaRequest $request): RedirectResponse
    {
        $data = $this->baseData($request);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = 'storage/' . $request->file('gambar')->store('fasilitas', 'public');
        }

        $data['galeri'] = $this->uploadGaleri($request, []);

        Sarana::create($data);

        alert()->success('Berhasil!', 'Fasilitas berhasil ditambahkan.');

        return redirect()->route('sarana.index');
    }

    public function edit(Sarana $sarana): View
    {
        return view('pages.sarana.edit', compact('sarana'));
    }

    public function update(SaranaRequest $request, Sarana $sarana): RedirectResponse
    {
        $data = $this->baseData($request);

        // Gambar utama: ganti atau hapus
        if ($request->hasFile('gambar')) {
            $this->deleteFile($sarana->gambar);
            $data['gambar'] = 'storage/' . $request->file('gambar')->store('fasilitas', 'public');
        } elseif ($request->boolean('hapus_gambar')) {
            $this->deleteFile($sarana->gambar);
            $data['gambar'] = null;
        }

        // Galeri: hapus foto yang dicentang lalu tambahkan foto baru
        $galeri = $sarana->galeri_list;
        $hapus  = (array) $request->input('hapus_galeri', []);
        foreach ($hapus as $path) {
            if (in_array($path, $galeri, true)) {
                $this->deleteFile($path);
            }
        }
        $galeri = array_values(array_diff($galeri, $hapus));
        $data['galeri'] = $this->uploadGaleri($request, $galeri);

        $sarana->update($data);

        alert()->success('Berhasil!', 'Fasilitas berhasil diperbarui.');

        return redirect()->route('sarana.index');
    }

    public function destroy(Sarana $sarana): RedirectResponse
    {
        $this->deleteFile($sarana->gambar);
        foreach ($sarana->galeri_list as $path) {
            $this->deleteFile($path);
        }

        $sarana->delete();

        alert()->success('Berhasil!', 'Fasilitas berhasil dihapus.');

        return redirect()->route('sarana.index');
    }

    private function baseData(SaranaRequest $request): array
    {
        return [
            'icon'      => $request->icon,
            'nama'      => $request->nama,
            'deskripsi' => $request->deskripsi,
            'konten'    => $request->konten,
            'urutan'    => $request->urutan ?? 0,
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function uploadGaleri(SaranaRequest $request, array $galeri): array
    {
        if ($request->hasFile('galeri')) {
            foreach ($request->file('galeri') as $file) {
                $galeri[] = 'storage/' . $file->store('fasilitas/galeri', 'public');
            }
        }
        return array_values($galeri);
    }

    private function deleteFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'storage/')) {
            Storage::disk('public')->delete(substr($path, strlen('storage/')));
        }
    }
}
