<?php

namespace App\Http\Controllers;

use App\DataTables\AboutDataTable;
use App\Http\Requests\AboutRequest;
use App\Models\About;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        About::ensurePanduanColumns();
        $about = About::first();
        if (!$about) {
            (new \Database\Seeders\AboutSeeder())->run();
            $about = About::first();
        }
        return view('pages.about.edit', compact('about'));
    }

    public function create(): View
    {
        return view('pages.about.create');
    }

    public function store(AboutRequest $request): RedirectResponse
    {
        About::create($request->validated());

        return redirect()
            ->route('about.index')
            ->with('success', 'Data Profil Tentang Kami berhasil ditambahkan.');
    }

    public function edit(About $about): View
    {
        return view('pages.about.edit', compact('about'));
    }

    public function update(AboutRequest $request, About $about): RedirectResponse
    {
        About::ensurePanduanColumns();
        $data = $request->validated();
        $data['deskripsi_profil_2'] = null;
        unset($data['file_panduan'], $data['remove_file_panduan']);

        $filePanduanPath = $about->file_panduan;

        if (($request->boolean('remove_file_panduan') || $request->hasFile('file_panduan')) && $about->file_panduan) {
            if (str_starts_with($about->file_panduan, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $about->file_panduan));
            }
            $filePanduanPath = null;
        }

        if ($request->hasFile('file_panduan')) {
            $path = $request->file('file_panduan')->store('panduan', 'public');
            $filePanduanPath = 'storage/' . $path;
        }

        $data['file_panduan'] = $filePanduanPath;

        $about->update($data);

        alert()->success('Berhasil!', 'Data Tentang PLD UIS berhasil diperbarui.');

        return redirect()
            ->route('about.index')
            ->with('success', 'Data Tentang PLD UIS berhasil diperbarui.');
    }

    public function destroy(About $about): RedirectResponse
    {
        $about->delete();

        return redirect()
            ->route('about.index')
            ->with('success', 'Data Profil Tentang Kami berhasil dihapus.');
    }
}
