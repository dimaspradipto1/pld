@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Layanan Mahasiswa Baru (PMB Jalur Disabilitas)</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Layanan Inklusif</li>
            <li class="breadcrumb-item active">Layanan Mahasiswa Baru</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-lg-10">
        <div class="card shadow-sm">
            <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-person-plus-fill me-2 text-primary"></i>Pengaturan Halaman Layanan Mahasiswa Baru
                </h5>
                <a href="{{ route('homepage.layanan-maba') }}" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman Publik
                </a>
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

                <form id="form-layanan-maba" action="{{ route('layanan-maba.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="deskripsi_pengantar_b64" id="deskripsi_pengantar_b64">
                    <input type="hidden" name="konten_lengkap_b64" id="konten_lengkap_b64">

                    {{-- 1. HEADER & IDENTITAS --}}
                    <div class="border-bottom pb-3 mb-4">
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-card-heading me-2"></i>1. Header &amp; Judul Halaman</h6>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="hero_judul" class="form-label fw-semibold">Judul Hero <span class="text-danger">*</span></label>
                                <input type="text" id="hero_judul" name="hero_judul" class="form-control"
                                       value="{{ old('hero_judul', $maba->hero_judul) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="hero_sorotan" class="form-label fw-semibold">Sorotan Hero (Aksen)</label>
                                <input type="text" id="hero_sorotan" name="hero_sorotan" class="form-control"
                                       value="{{ old('hero_sorotan', $maba->hero_sorotan) }}"
                                       placeholder="Jalur Disabilitas TA 2026/2027">
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="badge_label" class="form-label fw-semibold">Label Badge</label>
                                <input type="text" id="badge_label" name="badge_label" class="form-control"
                                       value="{{ old('badge_label', $maba->badge_label) }}">
                            </div>
                            <div class="col-md-5">
                                <label for="judul_utama" class="form-label fw-semibold">Judul Utama Konten <span class="text-danger">*</span></label>
                                <input type="text" id="judul_utama" name="judul_utama" class="form-control"
                                       value="{{ old('judul_utama', $maba->judul_utama) }}" required>
                            </div>
                            <div class="col-md-3">
                                <label for="link_pmb" class="form-label fw-semibold">Link Portal PMB</label>
                                <input type="url" id="link_pmb" name="link_pmb" class="form-control"
                                       value="{{ old('link_pmb', $maba->link_pmb ?: 'https://pmb.uis.ac.id/') }}"
                                       placeholder="https://pmb.uis.ac.id/">
                            </div>
                        </div>
                    </div>

                    {{-- 2. THUMBNAIL & GALERI FOTO --}}
                    <div class="border-bottom pb-3 mb-4">
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-images me-2"></i>2. Foto Utama (Thumbnail) &amp; Galeri Dokumentasi</h6>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="p-3 rounded border bg-light bg-opacity-50 h-100">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-1 mb-2">
                                        <label for="image" class="form-label fw-semibold mb-0">
                                            <i class="bi bi-image text-primary me-1"></i> Foto Utama / Thumbnail
                                        </label>
                                        <span class="badge bg-info bg-opacity-10 text-primary border border-primary border-opacity-25">
                                            1200 &times; 675 px (16:9)
                                        </span>
                                    </div>
                                    @if($maba->image)
                                        <div class="mb-2 d-flex align-items-center gap-3 flex-wrap">
                                            <img src="{{ asset($maba->image) }}" alt="{{ $maba->judul_utama }}" class="rounded border shadow-sm" style="height: 70px; width: 112px; object-fit: cover;">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1">
                                                <label class="form-check-label text-danger small fw-semibold" for="remove_image">Hapus foto utama</label>
                                            </div>
                                        </div>
                                    @endif
                                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-control">
                                    <div class="form-text">Format: JPG, PNG, WebP (Landscape 16:9). Maks: 20 MB.</div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 rounded border bg-light bg-opacity-50 h-100">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-1 mb-2">
                                        <label for="galeri_images" class="form-label fw-semibold mb-0">
                                            <i class="bi bi-images text-success me-1"></i> Galeri Foto Tambahan
                                        </label>
                                        <span class="badge bg-warning text-dark">Multi Upload · 1200 &times; 800 px</span>
                                    </div>
                                    @if(is_array($maba->galeri_images) && count($maba->galeri_images) > 0)
                                        <div class="d-flex flex-wrap gap-2 mb-2">
                                            @foreach($maba->galeri_images as $idx => $gImg)
                                                <div class="border rounded p-1 bg-white text-center" style="width: 78px;">
                                                    <img src="{{ asset($gImg) }}" alt="Galeri" class="rounded mb-1" style="width: 100%; height: 48px; object-fit: cover;">
                                                    <div class="form-check d-inline-flex align-items-center gap-1 m-0">
                                                        <input class="form-check-input m-0" type="checkbox" id="rm_gal_{{ $idx }}" name="remove_galeri[]" value="{{ $gImg }}">
                                                        <label class="form-check-label text-danger" style="font-size: 10px;" for="rm_gal_{{ $idx }}">Hapus</label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                    <input type="file" id="galeri_images" name="galeri_images[]" accept="image/jpeg,image/png,image/webp" multiple class="form-control">
                                    <div class="form-text">Pilih beberapa foto sekaligus (Ctrl/Shift). Maks: 20 MB per gambar.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 3. KONTEN UTAMA (TINYMCE) --}}
                    <div class="pb-2 mb-4">
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-journal-richtext me-2"></i>3. Narasi &amp; Rincian Layanan Mahasiswa Baru</h6>

                        <div class="mb-3">
                            <label for="deskripsi_pengantar" class="form-label fw-semibold">Pengantar PMB Jalur Disabilitas</label>
                            <textarea id="deskripsi_pengantar" name="deskripsi_pengantar" rows="4" class="form-control tinymce-editor">{{ old('deskripsi_pengantar', $maba->deskripsi_pengantar) }}</textarea>
                        </div>

                        <div class="mb-2">
                            <label for="konten_lengkap" class="form-label fw-semibold">Rincian Bentuk Layanan &amp; Ragam Disabilitas <span class="text-danger">*</span></label>
                            <textarea id="konten_lengkap" name="konten_lengkap" rows="8" class="form-control tinymce-editor">{{ old('konten_lengkap', $maba->konten_lengkap) }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Simpan Layanan Mahasiswa Baru
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('form-layanan-maba').addEventListener('submit', function () {
    if (typeof tinymce !== 'undefined') { tinymce.triggerSave(); }
    const enc = (str) => btoa(unescape(encodeURIComponent(str || '')));
    const f1 = document.getElementById('deskripsi_pengantar');
    const f2 = document.getElementById('konten_lengkap');
    if (f1) {
        document.getElementById('deskripsi_pengantar_b64').value = enc(f1.value);
        f1.removeAttribute('name');
    }
    if (f2) {
        document.getElementById('konten_lengkap_b64').value = enc(f2.value);
        f2.removeAttribute('name');
    }
});
</script>
@endsection
