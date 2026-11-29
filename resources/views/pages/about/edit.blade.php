@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Tentang PLD UIS</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Profil</li>
            <li class="breadcrumb-item active">Tentang PLD UIS</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-lg-10">
        <div class="card shadow-sm">
            <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-building-check me-2 text-primary"></i>Pengaturan Halaman Tentang PLD UIS
                </h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('visimisi.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-bullseye me-1"></i> Kelola Visi, Misi &amp; Tujuan
                    </a>
                    <a href="{{ route('homepage.tentang') }}" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman Tentang
                    </a>
                </div>
            </div>
            <div class="card-body pt-4">

                <div class="alert alert-info d-flex align-items-center gap-2 py-2 small mb-4">
                    <i class="bi bi-info-circle-fill fs-5 flex-shrink-0"></i>
                    <div>
                        Halaman ini khusus untuk mengelola konten <strong>Tentang PLD UIS</strong> (tampil di halaman <code>/tentang</code> dan ringkasan beranda).
                        Untuk mengubah <strong>Visi, Misi &amp; Tujuan</strong>, silakan gunakan menu terpisah <a href="{{ route('visimisi.index') }}" class="fw-bold text-decoration-underline">Profil &rarr; Visi dan Misi</a>.
                    </div>
                </div>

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

                <form action="{{ route('about.update', $about->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- SECTION 1: PROFIL & IDENTITAS PLD UIS -->
                    <div class="border-bottom pb-3 mb-4">
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-building me-2"></i>1. Profil &amp; Identitas PLD UIS</h6>

                        <div class="mb-3">
                            <label for="judul_profil" class="form-label fw-semibold">Judul Profil PLD</label>
                            <input type="text" id="judul_profil" name="judul_profil" class="form-control @error('judul_profil') is-invalid @enderror" value="{{ old('judul_profil', $about->judul_profil) }}" placeholder="Contoh: Pusat Layanan Disabilitas Universitas Ibnu Sina">
                            @error('judul_profil')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @php
                            $combinedDesc = old('deskripsi_profil_1');
                            if ($combinedDesc === null) {
                                $p1 = trim((string) ($about->deskripsi_profil_1 ?? ''));
                                $p2 = trim((string) ($about->deskripsi_profil_2 ?? ''));
                                if ($p1 !== '' && $p2 !== '') {
                                    $p1Html = str_contains($p1, '<') ? $p1 : '<p>' . e($p1) . '</p>';
                                    $p2Html = str_contains($p2, '<') ? $p2 : '<p>' . e($p2) . '</p>';
                                    $combinedDesc = $p1Html . "\n" . $p2Html;
                                } else {
                                    $combinedDesc = $p1 !== '' ? $p1 : $p2;
                                }
                            }
                        @endphp
                        <div class="mb-3">
                            <label for="deskripsi_profil_1" class="form-label fw-semibold">Deskripsi Profil PLD UIS</label>
                            <textarea id="deskripsi_profil_1" name="deskripsi_profil_1" rows="6" class="form-control @error('deskripsi_profil_1') is-invalid @enderror" placeholder="Tuliskan deskripsi lengkap mengenai Pusat Layanan Disabilitas Universitas Ibnu Sina...">{{ $combinedDesc }}</textarea>
                            @error('deskripsi_profil_1')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- SECTION 2: LANDASAN HUKUM & FILE BUKU PANDUAN (PDF) -->
                    <div class="border-bottom pb-3 mb-4">
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-file-earmark-pdf-fill me-2"></i>2. Landasan Hukum &amp; File Buku Panduan (PDF)</h6>

                        <div class="row g-3 mb-3">
                            <div class="col-md-8">
                                <label for="judul_landasan_hukum" class="form-label fw-semibold">Judul Kotak Landasan Hukum</label>
                                <input type="text" id="judul_landasan_hukum" name="judul_landasan_hukum"
                                       class="form-control @error('judul_landasan_hukum') is-invalid @enderror"
                                       value="{{ old('judul_landasan_hukum', $about->judul_landasan_hukum ?: 'Landasan Hukum & Buku Panduan Resmi (SK Rektor No. 967/UIS.R/SK/X/2025)') }}"
                                       placeholder="Contoh: Landasan Hukum & Buku Panduan Resmi (SK Rektor No. 967/UIS.R/SK/X/2025)">
                                @error('judul_landasan_hukum')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="label_tombol_panduan" class="form-label fw-semibold">Label Tombol Unduh</label>
                                <input type="text" id="label_tombol_panduan" name="label_tombol_panduan"
                                       class="form-control @error('label_tombol_panduan') is-invalid @enderror"
                                       value="{{ old('label_tombol_panduan', $about->label_tombol_panduan ?: 'Buku Panduan (PDF)') }}"
                                       placeholder="Buku Panduan (PDF)">
                                @error('label_tombol_panduan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi_landasan_hukum" class="form-label fw-semibold">Deskripsi Landasan Hukum</label>
                            <textarea id="deskripsi_landasan_hukum" name="deskripsi_landasan_hukum" rows="3"
                                      class="form-control @error('deskripsi_landasan_hukum') is-invalid @enderror"
                                      placeholder="Tuliskan daftar dasar hukum / SK Rektor...">{{ old('deskripsi_landasan_hukum', $about->deskripsi_landasan_hukum ?: 'Berlandaskan UU No. 20/2003, UU No. 8/2016, Permenristekdikti No. 46/2017, Permendikbud No. 3/2020, SK Pembentukan PLD No. 574/UIS.R/PG/VIII/2025, dan Renstra PLD 2025–2030 No. 966/UIS.R/SK/X/2025.') }}</textarea>
                            @error('deskripsi_landasan_hukum')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="p-3 rounded border bg-light bg-opacity-50">
                            <label for="file_panduan" class="form-label fw-semibold">
                                <i class="bi bi-cloud-arrow-up text-primary me-1"></i> Unggah File Buku Panduan (PDF)
                            </label>

                            @if($about->panduan_url)
                                <div class="mb-2 d-flex align-items-center justify-content-between flex-wrap gap-2 p-2 rounded bg-white border">
                                    <div class="small">
                                        <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i>
                                        <strong>File Aktif:</strong>
                                        <a href="{{ $about->panduan_url }}" target="_blank" rel="noopener noreferrer" class="fw-semibold text-decoration-underline">
                                            {{ $about->file_panduan ? basename($about->file_panduan) : 'PANDUAN-DISABILITAS-UIS-2025.pdf (Bawaan)' }}
                                        </a>
                                    </div>
                                    @if($about->file_panduan)
                                        <div class="form-check m-0">
                                            <input class="form-check-input" type="checkbox" id="remove_file_panduan" name="remove_file_panduan" value="1">
                                            <label class="form-check-label text-danger small fw-semibold" for="remove_file_panduan">
                                                Hapus file unggahan &amp; kembali ke bawaan
                                            </label>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <input type="file"
                                   id="file_panduan"
                                   name="file_panduan"
                                   accept="application/pdf,.pdf"
                                   class="form-control @error('file_panduan') is-invalid @enderror">
                            <div class="form-text">
                                Format: <strong>PDF</strong>. Maksimal <strong>20 MB</strong>. File ini akan otomatis digunakan pada tombol <strong>Buku Panduan (PDF)</strong> di halaman Tentang PLD UIS dan Layanan Utama.
                            </div>
                            @error('file_panduan')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- SECTION 3: NILAI UTAMA / PRINSIP LAYANAN -->
                    <div class="border-bottom pb-3 mb-4">
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-award me-2"></i>3. Nilai Utama &amp; Prinsip Layanan PLD</h6>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="judul_nilai" class="form-label fw-semibold">Judul Section Nilai</label>
                                <input type="text" id="judul_nilai" name="judul_nilai" class="form-control" value="{{ old('judul_nilai', $about->judul_nilai) }}" placeholder="Contoh: Prinsip Layanan Kampus Inklusif">
                            </div>
                            <div class="col-md-6">
                                <label for="deskripsi_nilai" class="form-label fw-semibold">Deskripsi Section Nilai</label>
                                <input type="text" id="deskripsi_nilai" name="deskripsi_nilai" class="form-control" value="{{ old('deskripsi_nilai', $about->deskripsi_nilai) }}" placeholder="Contoh: Empat prinsip utama yang menjadi landasan pelayanan PLD UIS.">
                            </div>
                        </div>

                        <div class="row g-3">
                            <!-- Card 1 -->
                            <div class="col-md-6">
                                <div class="p-3 border rounded bg-light">
                                    <div class="fw-bold text-secondary mb-2"><i class="bi bi-1-circle-fill"></i> Nilai 1</div>
                                    <div class="mb-2">
                                        <label class="form-label small">Judul</label>
                                        <input type="text" name="nilai_1_judul" class="form-control form-control-sm" value="{{ old('nilai_1_judul', $about->nilai_1_judul) }}" placeholder="Aksesibilitas Universal">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small">Deskripsi</label>
                                        <textarea name="nilai_1_deskripsi" rows="2" class="form-control form-control-sm" placeholder="Deskripsi nilai 1">{{ old('nilai_1_deskripsi', $about->nilai_1_deskripsi) }}</textarea>
                                    </div>
                                    <div>
                                        <label class="form-label small">Icon (Bootstrap Icon Class)</label>
                                        <input type="text" name="nilai_1_icon" class="form-control form-control-sm" value="{{ old('nilai_1_icon', $about->nilai_1_icon) }}" placeholder="bi-universal-access-circle">
                                    </div>
                                </div>
                            </div>

                            <!-- Card 2 -->
                            <div class="col-md-6">
                                <div class="p-3 border rounded bg-light">
                                    <div class="fw-bold text-secondary mb-2"><i class="bi bi-2-circle-fill"></i> Nilai 2</div>
                                    <div class="mb-2">
                                        <label class="form-label small">Judul</label>
                                        <input type="text" name="nilai_2_judul" class="form-control form-control-sm" value="{{ old('nilai_2_judul', $about->nilai_2_judul) }}" placeholder="Kerahasiaan & Etika">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small">Deskripsi</label>
                                        <textarea name="nilai_2_deskripsi" rows="2" class="form-control form-control-sm" placeholder="Deskripsi nilai 2">{{ old('nilai_2_deskripsi', $about->nilai_2_deskripsi) }}</textarea>
                                    </div>
                                    <div>
                                        <label class="form-label small">Icon (Bootstrap Icon Class)</label>
                                        <input type="text" name="nilai_2_icon" class="form-control form-control-sm" value="{{ old('nilai_2_icon', $about->nilai_2_icon) }}" placeholder="bi-shield-check">
                                    </div>
                                </div>
                            </div>

                            <!-- Card 3 -->
                            <div class="col-md-6">
                                <div class="p-3 border rounded bg-light">
                                    <div class="fw-bold text-secondary mb-2"><i class="bi bi-3-circle-fill"></i> Nilai 3</div>
                                    <div class="mb-2">
                                        <label class="form-label small">Judul</label>
                                        <input type="text" name="nilai_3_judul" class="form-control form-control-sm" value="{{ old('nilai_3_judul', $about->nilai_3_judul) }}" placeholder="Empati & Non-Diskriminatif">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small">Deskripsi</label>
                                        <textarea name="nilai_3_deskripsi" rows="2" class="form-control form-control-sm" placeholder="Deskripsi nilai 3">{{ old('nilai_3_deskripsi', $about->nilai_3_deskripsi) }}</textarea>
                                    </div>
                                    <div>
                                        <label class="form-label small">Icon (Bootstrap Icon Class)</label>
                                        <input type="text" name="nilai_3_icon" class="form-control form-control-sm" value="{{ old('nilai_3_icon', $about->nilai_3_icon) }}" placeholder="bi-heart-pulse-fill">
                                    </div>
                                </div>
                            </div>

                            <!-- Card 4 -->
                            <div class="col-md-6">
                                <div class="p-3 border rounded bg-light">
                                    <div class="fw-bold text-secondary mb-2"><i class="bi bi-4-circle-fill"></i> Nilai 4</div>
                                    <div class="mb-2">
                                        <label class="form-label small">Judul</label>
                                        <input type="text" name="nilai_4_judul" class="form-control form-control-sm" value="{{ old('nilai_4_judul', $about->nilai_4_judul) }}" placeholder="Kolaborasi & Kemandirian">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small">Deskripsi</label>
                                        <textarea name="nilai_4_deskripsi" rows="2" class="form-control form-control-sm" placeholder="Deskripsi nilai 4">{{ old('nilai_4_deskripsi', $about->nilai_4_deskripsi) }}</textarea>
                                    </div>
                                    <div>
                                        <label class="form-label small">Icon (Bootstrap Icon Class)</label>
                                        <input type="text" name="nilai_4_icon" class="form-control form-control-sm" value="{{ old('nilai_4_icon', $about->nilai_4_icon) }}" placeholder="bi-people-fill">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Simpan Tentang PLD UIS
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
