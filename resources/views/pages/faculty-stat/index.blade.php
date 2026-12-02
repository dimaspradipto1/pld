@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Ringkasan Angka Agregat PLD</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Data &amp; Statistik</li>
            <li class="breadcrumb-item active">Ringkasan Angka Agregat</li>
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
                    <i class="bi bi-bar-chart-line-fill me-2 text-primary"></i>Edit Ringkasan Angka Agregat (Bagian 6 Beranda)
                </h5>
                <span class="badge" style="background: #173B65; color: #ffffff; font-size: 11px;">Sinkron Beranda</span>
            </div>
            <div class="card-body pt-4">
                <form action="{{ route('faculty-stat.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Judul Section --}}
                    <div class="mb-4">
                        <label for="title" class="form-label fw-semibold text-dark">
                            Judul Section Data &amp; Statistik <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="title"
                               name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $facultyStat->title ?: 'Data dan Statistik Layanan Inklusif PLD') }}"
                               placeholder="Contoh: Data dan Statistik Layanan Inklusif PLD"
                               required>
                        <div class="form-text small">Judul utama yang tampil pada section Data dan Statistik di halaman beranda.</div>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- 4 Indikator Angka Agregat --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-dark d-block mb-3">
                            <i class="bi bi-hash me-1 text-primary"></i>4 Indikator Utama Statistik Agregat <span class="text-danger">*</span>
                        </label>
                        <div class="row g-3">
                            {{-- 1. Mahasiswa Terlayani --}}
                            <div class="col-sm-6 col-md-3">
                                <div class="p-3 rounded-3 text-center h-100 d-flex flex-column justify-content-between" style="background: #EAF2FA; border: 1px solid #D5E4F3;">
                                    <div class="mb-2">
                                        <i class="bi bi-people-fill fs-4 mb-1 d-block" style="color: #173B65;"></i>
                                        <label for="total_mahasiswa" class="form-label fw-bold mb-1 d-block" style="color: #173B65; font-size: 13px; line-height: 1.3;">Mahasiswa Terlayani</label>
                                        <div class="text-muted" style="font-size: 11px; line-height: 1.35;">Mahasiswa Disabilitas Aktif</div>
                                    </div>
                                    <div>
                                        <input type="number"
                                               id="total_mahasiswa"
                                               name="total_mahasiswa"
                                               class="form-control form-control-sm text-center fw-bold @error('total_mahasiswa') is-invalid @enderror"
                                               style="font-size: 17px; padding: 6px 10px;"
                                               value="{{ old('total_mahasiswa', $facultyStat->total_mahasiswa) }}"
                                               min="0"
                                               required>
                                        @error('total_mahasiswa')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- 2. Kategori Dukungan --}}
                            <div class="col-sm-6 col-md-3">
                                <div class="p-3 rounded-3 text-center h-100 d-flex flex-column justify-content-between" style="background: #E6F4F3; border: 1px solid #C7E8E5;">
                                    <div class="mb-2">
                                        <i class="bi bi-heart-pulse-fill fs-4 mb-1 d-block" style="color: #168C83;"></i>
                                        <label for="total_alumni" class="form-label fw-bold mb-1 d-block" style="color: #173B65; font-size: 13px; line-height: 1.3;">Kategori Dukungan</label>
                                        <div class="text-muted" style="font-size: 11px; line-height: 1.35;">Kategori Akomodasi</div>
                                    </div>
                                    <div>
                                        <input type="number"
                                               id="total_alumni"
                                               name="total_alumni"
                                               class="form-control form-control-sm text-center fw-bold @error('total_alumni') is-invalid @enderror"
                                               style="font-size: 17px; padding: 6px 10px;"
                                               value="{{ old('total_alumni', $facultyStat->total_alumni ?: 5) }}"
                                               min="0"
                                               required>
                                        @error('total_alumni')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- 3. Sebaran Program --}}
                            <div class="col-sm-6 col-md-3">
                                <div class="p-3 rounded-3 text-center h-100 d-flex flex-column justify-content-between" style="background: #FEF9EC; border: 1px solid #F7E3B5;">
                                    <div class="mb-2">
                                        <i class="bi bi-mortarboard-fill fs-4 mb-1 d-block" style="color: #173B65;"></i>
                                        <label for="jumlah_prodi" class="form-label fw-bold mb-1 d-block" style="color: #173B65; font-size: 13px; line-height: 1.3;">Sebaran Program</label>
                                        <div class="text-muted" style="font-size: 11px; line-height: 1.35;">Program Studi Inklusif</div>
                                    </div>
                                    <div>
                                        <input type="number"
                                               id="jumlah_prodi"
                                               name="jumlah_prodi"
                                               class="form-control form-control-sm text-center fw-bold @error('jumlah_prodi') is-invalid @enderror"
                                               style="font-size: 17px; padding: 6px 10px;"
                                               value="{{ old('jumlah_prodi', $facultyStat->jumlah_prodi ?: 6) }}"
                                               min="0"
                                               required>
                                        @error('jumlah_prodi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- 4. Jumlah Pendamping / Relawan --}}
                            <div class="col-sm-6 col-md-3">
                                <div class="p-3 rounded-3 text-center h-100 d-flex flex-column justify-content-between" style="background: #EAF2FA; border: 1px solid #D5E4F3;">
                                    <div class="mb-2">
                                        <i class="bi bi-person-check-fill fs-4 mb-1 d-block" style="color: #2563A6;"></i>
                                        <label for="total_dosen" class="form-label fw-bold mb-1 d-block" style="color: #173B65; font-size: 13px; line-height: 1.3;">Jumlah Pendamping</label>
                                        <div class="text-muted" style="font-size: 11px; line-height: 1.35;">Pendamping &amp; Relawan</div>
                                    </div>
                                    <div>
                                        <input type="number"
                                               id="total_dosen"
                                               name="total_dosen"
                                               class="form-control form-control-sm text-center fw-bold @error('total_dosen') is-invalid @enderror"
                                               style="font-size: 17px; padding: 6px 10px;"
                                               value="{{ old('total_dosen', $facultyStat->total_dosen ?: 18) }}"
                                               min="0"
                                               required>
                                        @error('total_dosen')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-end pt-2">
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">
                            <i class="bi bi-floppy me-1"></i> Simpan Perubahan Angka Agregat
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-header bg-white py-3" style="border-top: 3px solid #168C83; border-radius: 12px 12px 0 0;">
                <h5 class="mb-0 fw-bold" style="color: #173B65; font-size: 15.5px;">
                    <i class="bi bi-eye me-2 text-success"></i>Ringkasan Aktif di Beranda
                </h5>
            </div>
            <div class="card-body pt-3">
                <div class="p-3 rounded-3 mb-3 text-white" style="background: linear-gradient(135deg, #0F2947 0%, #173B65 100%);">
                    <div class="small fw-semibold mb-1" style="color: #F2C14E;">Judul Section</div>
                    <div class="fw-bold small">{{ $facultyStat->title ?: 'Data dan Statistik Layanan Inklusif PLD' }}</div>
                </div>

                <div class="row g-2">
                    <div class="col-6">
                        <div class="p-3 rounded-3 text-center" style="background: #F8FAFC; border: 1px solid #E2E8F0;">
                            <div class="fw-bold fs-4" style="color: #173B65;">{{ $facultyStat->total_mahasiswa }}</div>
                            <div class="small text-muted" style="font-size: 11.5px;">Mahasiswa Terlayani</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 text-center" style="background: #F8FAFC; border: 1px solid #E2E8F0;">
                            <div class="fw-bold fs-4" style="color: #168C83;">{{ $facultyStat->total_alumni ?: 5 }}</div>
                            <div class="small text-muted" style="font-size: 11.5px;">Kategori Dukungan</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 text-center" style="background: #F8FAFC; border: 1px solid #E2E8F0;">
                            <div class="fw-bold fs-4" style="color: #2563A6;">{{ $facultyStat->jumlah_prodi ?: 6 }}</div>
                            <div class="small text-muted" style="font-size: 11.5px;">Program Studi</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 text-center" style="background: #F8FAFC; border: 1px solid #E2E8F0;">
                            <div class="fw-bold fs-4" style="color: #173B65;">{{ $facultyStat->total_dosen ?: 18 }}</div>
                            <div class="small text-muted" style="font-size: 11.5px;">Pendamping Aktif</div>
                        </div>
                    </div>
                </div>

                <div class="mt-3 pt-3 border-top">
                    <a href="{{ route('admin-statistik-mahasiswa.index') }}" class="btn btn-outline-primary btn-sm w-100 fw-semibold">
                        <i class="bi bi-table me-1"></i> Kelola Rincian Data Mahasiswa
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
