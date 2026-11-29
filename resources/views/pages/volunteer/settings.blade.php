@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Konten Halaman Volunteer</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Layanan Utama</li>
            <li class="breadcrumb-item active">Konten Halaman Volunteer</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-lg-10">
        <div class="card shadow-sm">
            <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-pencil-square me-2 text-primary"></i>Pengaturan Konten &amp; Manfaat Halaman Volunteer
                </h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('volunteer.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-people me-1"></i> Lihat Pendaftar
                    </a>
                    <a href="{{ route('homepage.volunteer') }}" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman Volunteer
                    </a>
                </div>
            </div>
            <div class="card-body pt-4">

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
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

                <form action="{{ route('volunteer.settings.update') }}" method="POST">
                    @csrf

                    {{-- BAGIAN 1: HEADER & PENGANTAR --}}
                    <div class="border-bottom pb-3 mb-4">
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-card-heading me-2"></i>1. Header &amp; Pengantar Halaman</h6>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="hero_judul" class="form-label fw-semibold">Judul Hero <span class="text-danger">*</span></label>
                                <input type="text" id="hero_judul" name="hero_judul" class="form-control"
                                       value="{{ old('hero_judul', $setting->hero_judul) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="hero_sorotan" class="form-label fw-semibold">Sorotan Hero (Miring/Warna Aksen)</label>
                                <input type="text" id="hero_sorotan" name="hero_sorotan" class="form-control"
                                       value="{{ old('hero_sorotan', $setting->hero_sorotan) }}">
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-5">
                                <label for="badge_label" class="form-label fw-semibold">Label Badge Atas</label>
                                <input type="text" id="badge_label" name="badge_label" class="form-control"
                                       value="{{ old('badge_label', $setting->badge_label) }}"
                                       placeholder="Mengapa Bergabung Bersama Kami?">
                            </div>
                            <div class="col-md-7">
                                <label for="judul_utama" class="form-label fw-semibold">Judul Seksi Manfaat <span class="text-danger">*</span></label>
                                <input type="text" id="judul_utama" name="judul_utama" class="form-control"
                                       value="{{ old('judul_utama', $setting->judul_utama) }}"
                                       placeholder="Peran Mulia Bersama PLD UIS" required>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label for="deskripsi_utama" class="form-label fw-semibold">Deskripsi Pengantar</label>
                            <textarea id="deskripsi_utama" name="deskripsi_utama" rows="2" class="form-control">{{ old('deskripsi_utama', $setting->deskripsi_utama) }}</textarea>
                        </div>
                    </div>

                    {{-- BAGIAN 2: 4 KARTU MANFAAT VOLUNTEER --}}
                    <div class="border-bottom pb-3 mb-4">
                        <h6 class="fw-bold text-primary mb-1"><i class="bi bi-grid-fill me-2"></i>2. Empat Kartu Manfaat Volunteer</h6>
                        <p class="text-muted small mb-3">Kosongkan judul kartu jika ingin menyembunyikan kartu tertentu. Daftar ikon dapat dilihat di <a href="https://icons.getbootstrap.com/" target="_blank">icons.getbootstrap.com</a>.</p>

                        <div class="row g-3">
                            @for($i = 1; $i <= 4; $i++)
                                @php
                                    $iconVal  = old("manfaat_{$i}_icon", $setting->{"manfaat_{$i}_icon"});
                                    $judulVal = old("manfaat_{$i}_judul", $setting->{"manfaat_{$i}_judul"});
                                    $descVal  = old("manfaat_{$i}_deskripsi", $setting->{"manfaat_{$i}_deskripsi"});
                                @endphp
                                <div class="col-md-6">
                                    <div class="p-3 border rounded bg-light h-100">
                                        <div class="fw-bold text-secondary mb-2">
                                            <i class="bi bi-{{ $i }}-circle-fill text-primary me-1"></i> Kartu Manfaat {{ $i }}
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small fw-semibold">Judul Kartu</label>
                                            <input type="text" name="manfaat_{{ $i }}_judul" class="form-control form-control-sm" value="{{ $judulVal }}">
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small fw-semibold">Deskripsi</label>
                                            <textarea name="manfaat_{{ $i }}_deskripsi" rows="3" class="form-control form-control-sm">{{ $descVal }}</textarea>
                                        </div>
                                        <div>
                                            <label class="form-label small fw-semibold">Bootstrap Icon Class</label>
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-white text-primary" id="icon-prev-{{ $i }}">
                                                    <i class="bi {{ $iconVal ?: 'bi-star-fill' }}"></i>
                                                </span>
                                                <input type="text" name="manfaat_{{ $i }}_icon" class="form-control" value="{{ $iconVal }}"
                                                       oninput="document.getElementById('icon-prev-{{ $i }}').innerHTML = '<i class=\'bi ' + (this.value.trim() || 'bi-star-fill') + '\'></i>'">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>

                    {{-- BAGIAN 3: JUDUL FORMULIR PENDAFTARAN --}}
                    <div class="pb-2 mb-4">
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-ui-checks me-2"></i>3. Judul &amp; Keterangan Formulir Pendaftaran</h6>

                        <div class="mb-3">
                            <label for="form_judul" class="form-label fw-semibold">Judul Formulir Pendaftaran</label>
                            <input type="text" id="form_judul" name="form_judul" class="form-control"
                                   value="{{ old('form_judul', $setting->form_judul) }}"
                                   placeholder="Formulir Pendaftaran Volunteer PLD">
                        </div>

                        <div class="mb-2">
                            <label for="form_deskripsi" class="form-label fw-semibold">Keterangan Formulir</label>
                            <textarea id="form_deskripsi" name="form_deskripsi" rows="2" class="form-control">{{ old('form_deskripsi', $setting->form_deskripsi) }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Simpan Konten Volunteer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
