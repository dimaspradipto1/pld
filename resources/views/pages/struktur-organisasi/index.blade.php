@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Struktur Organisasi</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Struktur Organisasi</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header py-3">
                <h5 class="mb-0 fw-semibold text-primary">
                    <i class="bi bi-diagram-3 me-2"></i>Pengaturan Teks &amp; Gambar Struktur Organisasi
                </h5>
            </div>
            <div class="card-body pt-4">
                <form action="{{ route('struktur-organisasi.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="judul" class="form-label fw-bold">Judul Halaman Struktur Organisasi</label>
                        <input type="text" id="judul" name="judul" class="form-control @error('judul') is-invalid @enderror"
                               value="{{ old('judul', $struktur->judul ?? 'Bagan Kepemimpinan & Organisasi PLD UIS') }}" required>
                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label fw-bold">Deskripsi Struktur Organisasi (Tampil di Beranda &amp; Halaman Struktur)</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror" required>{{ old('deskripsi', $struktur->deskripsi ?? '') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="url_struktur" class="form-label fw-bold">Unggah Gambar Bagan Struktur Organisasi (Opsional)</label>
                        <input class="form-control @error('url_struktur') is-invalid @enderror" type="file" id="url_struktur" name="url_struktur" accept="image/png,image/jpeg,image/webp">
                        <div class="form-text text-muted">Format yang didukung: <strong>PNG, JPG, WEBP</strong>. Ukuran maksimal: <strong>20 MB</strong>.</div>
                        @error('url_struktur')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-floppy me-1"></i> Simpan Perubahan
                        </button>

                        @if(isset($struktur) && $struktur->url_struktur)
                            <button type="button" class="btn btn-danger" onclick="Swal.fire({title: 'Hapus Struktur Organisasi?', text: 'Gambar bagan struktur organisasi akan dihapus!', icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc3545', cancelButtonColor: '#6c757d', confirmButtonText: '<i class=\'bi bi-trash me-1\'></i> Ya, Hapus', cancelButtonText: 'Batal', reverseButtons: true, customClass: { popup: 'rounded-4 shadow-lg border-0', confirmButton: 'px-4 py-2 rounded-3 fw-semibold', cancelButton: 'px-4 py-2 rounded-3 fw-semibold' }}).then((result) => { if(result.isConfirmed) { document.getElementById('delete-form').submit(); } })">
                                <i class="bi bi-trash me-1"></i> Hapus Gambar
                            </button>
                        @endif
                    </div>
                </form>

                @if(isset($struktur) && $struktur->url_struktur)
                    <form id="delete-form" action="{{ route('struktur-organisasi.destroy', $struktur->id) }}" method="POST" class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-eye me-2"></i>Pratinjau Struktur Organisasi
                </h5>
            </div>
            <div class="card-body pt-4 text-center">
                @if(isset($struktur) && $struktur->url_struktur)
                    <div class="bg-light p-3 rounded border text-center d-inline-block w-100">
                        <img src="{{ asset($struktur->url_struktur) }}" alt="Struktur Organisasi" class="img-fluid rounded border shadow-sm" style="max-height: 450px;">
                    </div>
                    <div class="mt-2 text-muted small">Path: <code>{{ $struktur->url_struktur }}</code></div>
                @else
                    <div class="py-5 text-center text-muted">
                        <i class="bi bi-image fs-1 d-block mb-3 text-secondary"></i>
                        <span>Belum ada gambar struktur organisasi yang diunggah.</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
