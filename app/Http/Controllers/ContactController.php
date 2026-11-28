<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    private function currentContact(): Contact
    {
        Contact::ensureSchema();

        $contact = Contact::first();
        if (!$contact) {
            $contact = Contact::create([
                'no_wa'           => '6281234567890',
                'email'           => 'uld@uis.ac.id',
                'alamat'          => 'Gedung Kampus Terpadu Universitas Ibnu Sina, Jl. Teuku Umar, Lubuk Baja, Kota Batam',
                'jam_operasional' => "Senin - Jumat: 08.00 - 16.30 WIB\nSabtu: 08.00 - 13.00 WIB",
                'latitude'        => '1.1419',
                'longitude'       => '104.0136',
                'map'             => null,
            ]);
        } elseif (empty($contact->jam_operasional)) {
            $contact->update([
                'jam_operasional' => "Senin - Jumat: 08.00 - 16.30 WIB\nSabtu: 08.00 - 13.00 WIB",
            ]);
        }

        return $contact;
    }

    public function index(): View
    {
        $contact = $this->currentContact();
        return view('pages.contact.index', compact('contact'));
    }

    public function create(): View
    {
        $contact = $this->currentContact();
        return view('pages.contact.index', compact('contact'));
    }

    private function resolveMapValue(ContactRequest $request, ?string $currentMap = null): ?string
    {
        if ($request->filled('map_b64')) {
            $decoded = base64_decode((string) $request->input('map_b64'), true);
            if ($decoded !== false) {
                return $decoded;
            }
        }
        if ($request->has('map')) {
            return $request->input('map');
        }
        return $currentMap;
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        $contact = $this->currentContact();
        $contact->update([
            'latitude'        => $request->latitude,
            'longitude'       => $request->longitude,
            'map'             => $this->resolveMapValue($request, $contact->map),
            'no_wa'           => $request->no_wa,
            'email'           => $request->email,
            'alamat'          => $request->alamat,
            'jam_operasional' => $request->jam_operasional,
        ]);

        return redirect()
            ->route('contact.index')
            ->with('success', 'Informasi kontak berhasil disimpan.');
    }

    public function edit(Contact $contact): View
    {
        Contact::ensureSchema();
        return view('pages.contact.index', compact('contact'));
    }

    public function update(ContactRequest $request, Contact $contact): RedirectResponse
    {
        Contact::ensureSchema();
        $contact->update([
            'latitude'        => $request->latitude,
            'longitude'       => $request->longitude,
            'map'             => $this->resolveMapValue($request, $contact->map),
            'no_wa'           => $request->no_wa,
            'email'           => $request->email,
            'alamat'          => $request->alamat,
            'jam_operasional' => $request->jam_operasional,
        ]);

        return redirect()
            ->route('contact.index')
            ->with('success', 'Informasi kontak berhasil disimpan.');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        return redirect()->route('contact.index');
    }
}
