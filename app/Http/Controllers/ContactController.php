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
        $contact = Contact::first();
        if (!$contact) {
            $contact = Contact::create([
                'no_wa'     => '6281234567890',
                'email'     => 'uld@uis.ac.id',
                'alamat'    => 'Gedung Kampus Terpadu Universitas Ibnu Sina, Jl. Teuku Umar, Lubuk Baja, Kota Batam',
                'latitude'  => '1.1419',
                'longitude' => '104.0136',
                'map'       => null,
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

    public function store(ContactRequest $request): RedirectResponse
    {
        $contact = $this->currentContact();
        $contact->update([
            'latitude'  => $request->latitude,
            'longitude' => $request->longitude,
            'map'       => $request->map,
            'no_wa'     => $request->no_wa,
            'email'     => $request->email,
            'alamat'    => $request->alamat,
        ]);

        return redirect()
            ->route('contact.index')
            ->with('success', 'Informasi kontak berhasil disimpan.');
    }

    public function edit(Contact $contact): View
    {
        return view('pages.contact.index', compact('contact'));
    }

    public function update(ContactRequest $request, Contact $contact): RedirectResponse
    {
        $contact->update([
            'latitude'  => $request->latitude,
            'longitude' => $request->longitude,
            'map'       => $request->map,
            'no_wa'     => $request->no_wa,
            'email'     => $request->email,
            'alamat'    => $request->alamat,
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
