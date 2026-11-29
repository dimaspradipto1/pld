<?php

namespace App\Http\Controllers;

use App\DataTables\VolunteerDataTable;
use App\Models\Volunteer;
use App\Models\VolunteerSetting;
use Illuminate\Http\Request;

class VolunteerController extends Controller
{
    public function index(VolunteerDataTable $dataTable)
    {
        return $dataTable->setMode('volunteer')->render('pages.volunteer.index', [
            'mode' => 'volunteer',
        ]);
    }

    public function permohonan(VolunteerDataTable $dataTable)
    {
        return $dataTable->setMode('permohonan')->render('pages.volunteer.index', [
            'mode' => 'permohonan',
        ]);
    }

    public function show(Volunteer $volunteer)
    {
        $isPermohonan = str_starts_with((string) $volunteer->keahlian, '[Permohonan Layanan]');
        return view('pages.volunteer.show', compact('volunteer', 'isPermohonan'));
    }

    public function updateStatus(Request $request, Volunteer $volunteer)
    {
        $request->validate([
            'status' => 'required|in:Menunggu Review,Diterima,Ditolak',
        ]);

        $volunteer->update([
            'status' => $request->status,
        ]);

        alert()->success('Berhasil!', 'Status berhasil diperbarui.');

        return redirect()->route('volunteer.show', $volunteer->id)->with('success', 'Status berhasil diperbarui.');
    }

    public function destroy(Volunteer $volunteer)
    {
        $isPermohonan = str_starts_with((string) $volunteer->keahlian, '[Permohonan Layanan]');
        $volunteer->delete();

        alert()->success('Berhasil!', $isPermohonan ? 'Permohonan layanan berhasil dihapus.' : 'Data pendaftar volunteer berhasil dihapus.');

        return redirect()
            ->route($isPermohonan ? 'permohonan.index' : 'volunteer.index')
            ->with('success', $isPermohonan ? 'Permohonan layanan berhasil dihapus.' : 'Data pendaftar volunteer berhasil dihapus.');
    }

    public function settings()
    {
        $setting = VolunteerSetting::current();
        return view('pages.volunteer.settings', compact('setting'));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'hero_judul'          => ['required', 'string', 'max:150'],
            'hero_sorotan'        => ['nullable', 'string', 'max:150'],
            'badge_label'         => ['nullable', 'string', 'max:150'],
            'judul_utama'         => ['required', 'string', 'max:200'],
            'deskripsi_utama'     => ['nullable', 'string'],
            'manfaat_1_icon'      => ['nullable', 'string', 'max:100'],
            'manfaat_1_judul'     => ['nullable', 'string', 'max:150'],
            'manfaat_1_deskripsi' => ['nullable', 'string'],
            'manfaat_2_icon'      => ['nullable', 'string', 'max:100'],
            'manfaat_2_judul'     => ['nullable', 'string', 'max:150'],
            'manfaat_2_deskripsi' => ['nullable', 'string'],
            'manfaat_3_icon'      => ['nullable', 'string', 'max:100'],
            'manfaat_3_judul'     => ['nullable', 'string', 'max:150'],
            'manfaat_3_deskripsi' => ['nullable', 'string'],
            'manfaat_4_icon'      => ['nullable', 'string', 'max:100'],
            'manfaat_4_judul'     => ['nullable', 'string', 'max:150'],
            'manfaat_4_deskripsi' => ['nullable', 'string'],
            'form_judul'          => ['nullable', 'string', 'max:200'],
            'form_deskripsi'      => ['nullable', 'string'],
        ]);

        $setting = VolunteerSetting::current();
        $setting->update($validated);

        alert()->success('Berhasil!', 'Konten halaman Volunteer berhasil diperbarui.');

        return redirect()->route('volunteer.settings');
    }
}
