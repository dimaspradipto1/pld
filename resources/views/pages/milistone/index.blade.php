@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Manajemen Sejarah &amp; Milestone</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Sejarah &amp; Milestone</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- 1. Pengaturan Narasi Sejarah & Kartu Komitmen --}}
<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between" style="border-top: 3px solid #173B65; border-radius: 12px 12px 0 0;">
        <h5 class="mb-0 fw-bold" style="color: #173B65; font-size: 15.5px;">
            <i class="bi bi-journal-richtext me-2 text-primary"></i>Pengaturan Narasi Sejarah Pembentukan &amp; Kartu Komitmen
        </h5>
        <span class="badge" style="background-color: #173B65; color: #ffffff; font-size: 11px; font-weight: 700; padding: 6px 12px; border-radius: 6px;">Halaman Sejarah</span>
    </div>
    <div class="card-body pt-3 pb-4">
        <form action="{{ route('milestone.update-setting') }}" method="POST">
            @csrf
            <div class="row g-4">
                {{-- Kolom Kiri: Narasi Sejarah --}}
                <div class="col-lg-7">
                    <div class="p-3 rounded-3 h-100" style="background: #F8FAFC; border: 1px solid #E2E8F0;">
                        <div class="fw-bold mb-3 d-flex align-items-center gap-2" style="color: #173B65; font-size: 13.5px;">
                            <i class="bi bi-text-left"></i> Bagian Kiri: Judul &amp; Narasi Sejarah
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Label Badge <span class="text-danger">*</span></label>
                                <input type="text" name="label_seksi" class="form-control form-control-sm @error('label_seksi') is-invalid @enderror"
                                       value="{{ old('label_seksi', $setting->label_seksi ?? 'Jejak Langkah PLD UIS') }}" required>
                                @error('label_seksi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Judul Utama (Baris 1) <span class="text-danger">*</span></label>
                                <input type="text" name="judul_utama" class="form-control form-control-sm @error('judul_utama') is-invalid @enderror"
                                       value="{{ old('judul_utama', $setting->judul_utama ?? 'Perjalanan Berkelanjutan') }}" required>
                                @error('judul_utama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Judul Highlight Biru (Baris 2)</label>
                                <input type="text" name="judul_sorotan" class="form-control form-control-sm @error('judul_sorotan') is-invalid @enderror"
                                       value="{{ old('judul_sorotan', $setting->judul_sorotan ?? 'Mewujudkan Kampus Inklusif') }}">
                                @error('judul_sorotan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            @php
                                $combinedSejarah = old('paragraf_1');
                                if ($combinedSejarah === null) {
                                    $p1 = trim((string) ($setting->paragraf_1 ?? ''));
                                    $p2 = trim((string) ($setting->paragraf_2 ?? ''));
                                    if ($p1 !== '' && $p2 !== '') {
                                        $p1Html = str_contains($p1, '<') ? $p1 : '<p>' . e($p1) . '</p>';
                                        $p2Html = str_contains($p2, '<') ? $p2 : '<p>' . e($p2) . '</p>';
                                        $combinedSejarah = $p1Html . "\n" . $p2Html;
                                    } else {
                                        $combinedSejarah = $p1 !== '' ? $p1 : $p2;
                                    }
                                }
                            @endphp
                            <div class="col-12">
                                <label for="sejarah_deskripsi" class="form-label fw-semibold small text-dark">Deskripsi Sejarah Pembentukan <span class="text-danger">*</span></label>
                                <textarea id="sejarah_deskripsi" name="paragraf_1" rows="6" class="form-control tinymce-editor @error('paragraf_1') is-invalid @enderror">{{ $combinedSejarah }}</textarea>
                                @error('paragraf_1')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Kartu Komitmen Navy --}}
                <div class="col-lg-5">
                    <div class="p-3 rounded-3 h-100" style="background: #F8FAFC; border: 1px solid #E2E8F0;">
                        <div class="fw-bold mb-3 d-flex align-items-center gap-2" style="color: #173B65; font-size: 13.5px;">
                            <i class="bi bi-card-heading"></i> Bagian Kanan: Kartu Highlight Komitmen
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold small text-dark">Judul Kartu Komitmen <span class="text-danger">*</span></label>
                                <input type="text" name="komitmen_judul" class="form-control form-control-sm @error('komitmen_judul') is-invalid @enderror"
                                       value="{{ old('komitmen_judul', $setting->komitmen_judul ?? 'Komitmen Pendidikan Inklusif Terpadu') }}" required>
                                @error('komitmen_judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold small text-dark">Subjudul Kartu Komitmen</label>
                                <input type="text" name="komitmen_subjudul" class="form-control form-control-sm @error('komitmen_subjudul') is-invalid @enderror"
                                       value="{{ old('komitmen_subjudul', $setting->komitmen_subjudul ?? 'Aksesibilitas, Kesetaraan & Kemandirian') }}">
                                @error('komitmen_subjudul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold small text-dark">Deskripsi Kartu Komitmen <span class="text-danger">*</span></label>
                                <textarea name="komitmen_deskripsi" rows="4" class="form-control form-control-sm @error('komitmen_deskripsi') is-invalid @enderror" required>{{ old('komitmen_deskripsi', $setting->komitmen_deskripsi ?? '') }}</textarea>
                                @error('komitmen_deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary btn-sm px-4 py-2 fw-semibold">
                        <i class="bi bi-floppy me-1"></i> Simpan Narasi Sejarah
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- 2. Tabel Daftar Milestone --}}
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex align-items-center justify-content-between py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-clock-history me-2 text-primary"></i>Daftar Milestone
                </h5>
                <a href="{{ route('milestone.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Milestone
                </a>
            </div>
            <div class="card-body pt-4">
                {{ $dataTable->table(['class' => 'table table-hover table-bordered align-middle']) }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @if(app()->environment('production'))
        {!! str_replace('http:', 'https:', $dataTable->scripts()) !!}
    @else
        {!! $dataTable->scripts() !!}
    @endif
@endpush
