<?php

namespace App\Http\Controllers;

use App\Http\Requests\StrukturOrganisasiRequest;
use App\Models\StrukturOrganisasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StrukturOrganisasiController extends Controller
{
    public function index(): View
    {
        $struktur = StrukturOrganisasi::current();
        return view('pages.struktur-organisasi.index', compact('struktur'));
    }

    public function store(StrukturOrganisasiRequest $request): RedirectResponse
    {
        $struktur = StrukturOrganisasi::current();

        $struktur->judul = $request->input('judul', $struktur->judul);
        $struktur->deskripsi = $request->input('deskripsi', $struktur->deskripsi);

        if ($request->hasFile('url_struktur')) {
            if ($struktur->url_struktur) {
                Storage::disk('public')->delete(str_replace('storage/', '', $struktur->url_struktur));
            }

            $path = $request->file('url_struktur')->store('struktur-organisasi', 'public');
            $struktur->url_struktur = 'storage/' . $path;
        }

        $struktur->save();

        return redirect()
            ->route('struktur-organisasi.index')
            ->with('success', 'Data & bagan Struktur Organisasi berhasil diperbarui.');
    }

    public function destroy(StrukturOrganisasi $strukturOrganisasi): RedirectResponse
    {
        if ($strukturOrganisasi->url_struktur) {
            Storage::disk('public')->delete(str_replace('storage/', '', $strukturOrganisasi->url_struktur));
        }
        $strukturOrganisasi->update(['url_struktur' => null]);

        return redirect()
            ->route('struktur-organisasi.index')
            ->with('success', 'Gambar struktur organisasi berhasil dihapus.');
    }
}
