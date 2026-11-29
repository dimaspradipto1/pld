@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Pengaturan Kontak</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Kontak</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Periksa kembali data Anda:</strong>
        <ul class="mb-0 mt-1 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between" style="border-top: 3px solid #173B65; border-radius: 12px 12px 0 0;">
                <h5 class="mb-0 fw-bold" style="color: #173B65; font-size: 16px;">
                    <i class="bi bi-telephone-fill me-2 text-primary"></i>Edit Informasi Kontak &amp; Sekretariat PLD
                </h5>
                <span class="badge" style="background: #173B65; color: #ffffff; font-size: 11px;">Sinkron Beranda &amp; Footer</span>
            </div>
            <div class="card-body pt-4">
                <form id="contactForm" action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="map_b64" id="map_b64" value="">

                    <div class="row g-3">
                        {{-- Nomor Telepon --}}
                        <div class="col-md-6">
                            <label for="no_wa" class="form-label fw-semibold text-dark">
                                Nomor Telepon Resmi
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-telephone-fill text-primary"></i></span>
                                <input type="text"
                                       id="no_wa"
                                       name="no_wa"
                                       class="form-control @error('no_wa') is-invalid @enderror"
                                       value="{{ old('no_wa', $contact->no_wa) }}"
                                       placeholder="Contoh: (0778) 4083113">
                                @error('no_wa')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text small">Nomor telepon resmi sekretariat yang ditampilkan di website.</div>
                        </div>

                        {{-- Email --}}
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold text-dark">
                                Email Resmi
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-envelope text-primary"></i></span>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $contact->email) }}"
                                       placeholder="Contoh: uld@uis.ac.id">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Alamat --}}
                        <div class="col-12">
                            <label for="alamat" class="form-label fw-semibold text-dark">
                                Alamat Lengkap Sekretariat
                            </label>
                            <textarea id="alamat"
                                      name="alamat"
                                      class="form-control @error('alamat') is-invalid @enderror"
                                      rows="2"
                                      placeholder="Masukkan alamat lengkap sekretariat PLD">{{ old('alamat', $contact->alamat) }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Jam Operasional --}}
                        <div class="col-12">
                            <label for="jam_operasional" class="form-label fw-semibold text-dark">
                                Jam Operasional Layanan
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-clock text-primary"></i></span>
                                <textarea id="jam_operasional"
                                          name="jam_operasional"
                                          class="form-control @error('jam_operasional') is-invalid @enderror"
                                          rows="2"
                                          placeholder="Contoh:&#10;Senin - Jumat: 08.00 - 16.30 WIB&#10;Sabtu: 08.00 - 13.00 WIB">{{ old('jam_operasional', $contact->jam_operasional ?: "Senin - Jumat: 08.00 - 16.30 WIB\nSabtu: 08.00 - 13.00 WIB") }}</textarea>
                                @error('jam_operasional')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text small">Gunakan baris baru (Enter) untuk memisahkan jadwal hari.</div>
                        </div>

                        {{-- Latitude & Longitude --}}
                        <div class="col-md-6">
                            <label for="latitude" class="form-label fw-semibold text-dark">
                                Latitude <span class="text-muted fw-normal small">(Opsional)</span>
                            </label>
                            <input type="text"
                                   id="latitude"
                                   name="latitude"
                                   class="form-control @error('latitude') is-invalid @enderror"
                                   value="{{ old('latitude', $contact->latitude) }}"
                                   placeholder="Contoh: 1.1419">
                            @error('latitude')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="longitude" class="form-label fw-semibold text-dark">
                                Longitude <span class="text-muted fw-normal small">(Opsional)</span>
                            </label>
                            <input type="text"
                                   id="longitude"
                                   name="longitude"
                                   class="form-control @error('longitude') is-invalid @enderror"
                                   value="{{ old('longitude', $contact->longitude) }}"
                                   placeholder="Contoh: 104.0136">
                            @error('longitude')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Map Embed (Iframe Code) --}}
                        <div class="col-12">
                            <label for="map" class="form-label fw-semibold text-dark">
                                Embed Map (Kode Iframe Google Maps) <span class="text-muted fw-normal small">(Opsional)</span>
                            </label>
                            <textarea id="map"
                                      name="map"
                                      class="form-control @error('map') is-invalid @enderror"
                                      rows="3"
                                      placeholder="Tempelkan kode <iframe src=...> dari Google Maps">{{ old('map', $contact->map) }}</textarea>
                            <div class="form-text small">Tempelkan kode iframe dari fitur Bagikan -> Sematkan Peta di Google Maps.</div>
                            @error('map')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 text-end pt-2">
                            <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">
                                <i class="bi bi-floppy me-1"></i> Simpan Perubahan Kontak
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-header bg-white py-3" style="border-top: 3px solid #168C83; border-radius: 12px 12px 0 0;">
                <h5 class="mb-0 fw-bold" style="color: #173B65; font-size: 15.5px;">
                    <i class="bi bi-eye me-2 text-success"></i>Ringkasan Kontak Aktif
                </h5>
            </div>
            <div class="card-body pt-3">
                <div class="p-3 rounded-3 mb-3" style="background: #F8FAFC; border: 1px solid #E2E8F0;">
                    <div class="small text-muted fw-semibold mb-1"><i class="bi bi-geo-alt-fill text-primary me-1"></i> Alamat Sekretariat</div>
                    <div class="fw-semibold text-dark small">{{ $contact->alamat ?: '-' }}</div>
                </div>

                <div class="p-3 rounded-3 mb-3" style="background: #F8FAFC; border: 1px solid #E2E8F0;">
                    <div class="small text-muted fw-semibold mb-1"><i class="bi bi-telephone-fill text-primary me-1"></i> Nomor Telepon</div>
                    <div class="fw-semibold text-dark small">{{ $contact->no_wa ?: '-' }}</div>
                </div>

                <div class="p-3 rounded-3 mb-3" style="background: #F8FAFC; border: 1px solid #E2E8F0;">
                    <div class="small text-muted fw-semibold mb-1"><i class="bi bi-envelope-fill text-primary me-1"></i> Email Resmi</div>
                    <div class="fw-semibold text-dark small">{{ $contact->email ?: '-' }}</div>
                </div>

                <div class="p-3 rounded-3 mb-3" style="background: #F8FAFC; border: 1px solid #E2E8F0;">
                    <div class="small text-muted fw-semibold mb-1"><i class="bi bi-clock-fill text-primary me-1"></i> Jam Operasional</div>
                    <div class="fw-semibold text-dark small">{!! nl2br(e($contact->jam_operasional ?: "Senin - Jumat: 08.00 - 16.30 WIB\nSabtu: 08.00 - 13.00 WIB")) !!}</div>
                </div>

                <div class="p-3 rounded-3 mb-0" style="background: #EAF2FA; border: 1px solid #D5E4F3;">
                    <div class="fw-bold small mb-1" style="color: #173B65;"><i class="bi bi-inbox-fill me-1"></i> Kotak Masuk Permohonan Layanan</div>
                    <p class="small text-muted mb-2">Seluruh pengajuan dari <strong>Formulir Permohonan Layanan PLD</strong> dapat dilihat dan ditindaklanjuti pada menu Permohonan &amp; Volunteer.</p>
                    <a href="{{ route('permohonan.index') }}" class="btn btn-sm btn-primary w-100 fw-semibold">
                        <i class="bi bi-envelope-open me-1"></i> Lihat Daftar Permohonan Masuk
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('contactForm');
    const mapTextarea = document.getElementById('map');
    const mapB64Input = document.getElementById('map_b64');

    if (form && mapTextarea && mapB64Input) {
        form.addEventListener('submit', function () {
            const rawVal = mapTextarea.value || '';
            if (rawVal.trim() !== '') {
                mapB64Input.value = btoa(unescape(encodeURIComponent(rawVal)));
                mapTextarea.value = '';
            }
        });
    }
});
</script>
@endsection
