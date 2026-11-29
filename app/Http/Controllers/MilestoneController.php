<?php

namespace App\Http\Controllers;

use App\DataTables\MilestoneDataTable;
use App\Http\Requests\MilestoneRequest;
use App\Models\Milestone;
use App\Models\SejarahSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MilestoneController extends Controller
{
    public function index(MilestoneDataTable $dataTable)
    {
        $setting = SejarahSetting::current();
        return $dataTable->render('pages.milistone.index', compact('setting'));
    }

    public function updateSetting(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label_seksi'        => ['required', 'string', 'max:120'],
            'judul_utama'        => ['required', 'string', 'max:255'],
            'judul_sorotan'      => ['nullable', 'string', 'max:255'],
            'paragraf_1'         => ['required', 'string'],
            'paragraf_2'         => ['nullable', 'string'],
            'komitmen_judul'     => ['required', 'string', 'max:255'],
            'komitmen_subjudul'  => ['nullable', 'string', 'max:255'],
            'komitmen_deskripsi' => ['required', 'string'],
        ]);

        $validated['paragraf_2'] = null;

        $setting = SejarahSetting::current();
        $setting->update($validated);

        alert()->success('Berhasil!', 'Narasi Sejarah & Kartu Komitmen berhasil diperbarui.');

        return redirect()
            ->route('milestone.index')
            ->with('success', 'Pengaturan Narasi Sejarah & Kartu Komitmen berhasil diperbarui.');
    }

    public function create(): View
    {
        return view('pages.milistone.create');
    }

    public function store(MilestoneRequest $request): RedirectResponse
    {
        Milestone::create($request->validated());

        return redirect()
            ->route('milestone.index')
            ->with('success', 'Milestone berhasil ditambahkan.');
    }

    public function edit(Milestone $milestone): View
    {
        return view('pages.milistone.edit', compact('milestone'));
    }

    public function update(MilestoneRequest $request, Milestone $milestone): RedirectResponse
    {
        $milestone->update($request->validated());

        return redirect()
            ->route('milestone.index')
            ->with('success', 'Milestone berhasil diperbarui.');
    }

    public function destroy(Milestone $milestone): RedirectResponse
    {
        $milestone->delete();

        return redirect()
            ->route('milestone.index')
            ->with('success', 'Milestone berhasil dihapus.');
    }
}
