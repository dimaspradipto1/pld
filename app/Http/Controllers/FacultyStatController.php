<?php

namespace App\Http\Controllers;

use App\Models\FacultyStat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FacultyStatController extends Controller
{
    private function currentStat(): FacultyStat
    {
        $stat = FacultyStat::first();
        if (!$stat) {
            $stat = FacultyStat::create([
                'title'           => 'Data dan Statistik Layanan Inklusif PLD',
                'total_mahasiswa' => \App\Models\StatistikMahasiswa::count() ?: 24,
                'total_alumni'    => 5,
                'jumlah_prodi'    => 6,
                'total_dosen'     => \App\Models\Volunteer::count() ?: 18,
                'image'           => null,
                'is_active'       => true,
            ]);
        }

        return $stat;
    }

    public function index(): View
    {
        $facultyStat = $this->currentStat();
        return view('pages.faculty-stat.index', compact('facultyStat'));
    }

    public function create(): View
    {
        $facultyStat = $this->currentStat();
        return view('pages.faculty-stat.index', compact('facultyStat'));
    }

    public function store(Request $request): RedirectResponse
    {
        $facultyStat = $this->currentStat();
        return $this->saveStat($request, $facultyStat);
    }

    public function edit(FacultyStat $facultyStat): View
    {
        return view('pages.faculty-stat.index', compact('facultyStat'));
    }

    public function update(Request $request, FacultyStat $facultyStat): RedirectResponse
    {
        return $this->saveStat($request, $facultyStat);
    }

    private function saveStat(Request $request, FacultyStat $facultyStat): RedirectResponse
    {
        $validated = $request->validate([
            'title'           => ['required', 'string', 'max:255'],
            'image'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'total_mahasiswa' => ['required', 'integer', 'min:0'],
            'total_alumni'    => ['required', 'integer', 'min:0'],
            'jumlah_prodi'    => ['required', 'integer', 'min:0'],
            'total_dosen'     => ['required', 'integer', 'min:0'],
            'is_active'       => ['nullable', 'boolean'],
        ], [
            'title.required'           => 'Judul section wajib diisi.',
            'image.image'              => 'File harus berupa gambar.',
            'image.max'                => 'Ukuran gambar maksimal 20 MB.',
            'total_mahasiswa.required' => 'Jumlah Mahasiswa Terlayani wajib diisi.',
            'total_alumni.required'    => 'Jumlah Kategori Dukungan wajib diisi.',
            'jumlah_prodi.required'    => 'Jumlah Sebaran Program Studi wajib diisi.',
            'total_dosen.required'     => 'Jumlah Pendamping & Relawan wajib diisi.',
        ]);

        $data = [
            'title'           => $validated['title'],
            'total_mahasiswa' => $validated['total_mahasiswa'],
            'total_alumni'    => $validated['total_alumni'],
            'jumlah_prodi'    => $validated['jumlah_prodi'],
            'total_dosen'     => $validated['total_dosen'],
            'is_active'       => $request->has('is_active') ? true : true,
        ];

        if ($request->hasFile('image')) {
            if ($facultyStat->image && Storage::disk('public')->exists($facultyStat->image)) {
                Storage::disk('public')->delete($facultyStat->image);
            }
            $data['image'] = $request->file('image')->store('faculty-stats', 'public');
        }

        if ($request->boolean('remove_image') && !$request->hasFile('image')) {
            if ($facultyStat->image && Storage::disk('public')->exists($facultyStat->image)) {
                Storage::disk('public')->delete($facultyStat->image);
            }
            $data['image'] = null;
        }

        $facultyStat->update($data);

        return redirect()
            ->route('faculty-stat.index')
            ->with('success', 'Ringkasan Angka Agregat berhasil disimpan.');
    }

    public function destroy(FacultyStat $facultyStat): RedirectResponse
    {
        return redirect()->route('faculty-stat.index');
    }
}
