@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Edit Fasilitas &amp; Aksesibilitas</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('sarana.index') }}">Fasilitas &amp; Aksesibilitas</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-lg-8 col-md-10">
        <div class="card shadow-sm">
            <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-pencil-square me-2 text-warning"></i>Form Edit Fasilitas &amp; Aksesibilitas
                </h5>
                <a href="{{ route('homepage.fasilitas.detail', $sarana->id) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman Detail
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

                <form action="{{ route('sarana.update', $sarana->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="icon" class="form-label fw-semibold">
                            Bootstrap Icon Class <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light" id="icon-preview-box" style="font-size:22px;color:#168C83;min-width:52px;justify-content:center;">
                                <i class="bi {{ old('icon', $sarana->icon ?? 'bi-universal-access-circle') }}"></i>
                            </span>
                            <input type="text"
                                   id="icon"
                                   name="icon"
                                   class="form-control @error('icon') is-invalid @enderror"
                                   value="{{ old('icon', $sarana->icon ?? 'bi-universal-access-circle') }}"
                                   placeholder="Contoh: bi-laptop, bi-shield-check, bi-book-half"
                                   oninput="updateIconPreview(this.value)">
                        </div>
                        <div class="form-text">
                            Ketik nama class icon Bootstrap.
                            Lihat daftar lengkap di <a href="https://icons.getbootstrap.com/" target="_blank">icons.getbootstrap.com</a>.
                        </div>
                        @error('icon')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">
                            Nama Fasilitas / Aksesibilitas <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="nama"
                               name="nama"
                               class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama', $sarana->nama) }}"
                               placeholder="Contoh: Resource Center & Komputer Asistif">
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Foto Utama --}}
                    <div class="mb-3 p-3 rounded border bg-light bg-opacity-50">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-1 mb-1">
                            <label for="image" class="form-label fw-semibold mb-0">
                                <i class="bi bi-image text-primary me-1"></i> Foto Utama Fasilitas (Thumbnail &amp; Halaman Detail)
                            </label>
                            <span class="badge bg-info bg-opacity-10 text-primary border border-primary border-opacity-25">
                                <i class="bi bi-aspect-ratio me-1"></i>Rekomendasi: 1200 &times; 675 px (16:9 Landscape)
                            </span>
                        </div>
                        @if($sarana->image)
                            <div class="mb-2 d-flex align-items-center gap-3 flex-wrap">
                                <img src="{{ asset($sarana->image) }}" alt="{{ $sarana->nama }}" class="rounded border shadow-sm" style="height:80px;width:120px;object-fit:cover;">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1">
                                    <label class="form-check-label text-danger small fw-semibold" for="remove_image">
                                        Hapus foto utama saat ini
                                    </label>
                                </div>
                            </div>
                        @endif
                        <input type="file"
                               id="image"
                               name="image"
                               accept="image/jpeg,image/png,image/webp"
                               class="form-control @error('image') is-invalid @enderror"
                               onchange="previewMainImage(this)">
                        <div class="form-text">
                            <strong>Ukuran disarankan:</strong> <strong>1200 &times; 675 px</strong> (rasio <strong>16:9 landscape</strong>, minimal 800 &times; 450 px) agar tidak terpotong di kartu &amp; halaman detail.<br>
                            Format: JPG, JPEG, PNG, WebP. Maks: 20 MB. Unggah foto baru untuk mengganti foto lama.
                        </div>
                        <div id="image-dim-info" class="small mt-1 fw-semibold" style="display:none;"></div>
                        @error('image')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Galeri Foto Tambahan --}}
                    <div class="mb-3 p-3 rounded border bg-light bg-opacity-50">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-1 mb-1">
                            <label for="galeri_images" class="form-label fw-semibold mb-0">
                                <i class="bi bi-images text-success me-1"></i> Galeri Foto Tambahan (Opsional)
                            </label>
                            <div class="d-flex gap-1 align-items-center">
                                <span class="badge bg-info bg-opacity-10 text-primary border border-primary border-opacity-25">
                                    <i class="bi bi-aspect-ratio me-1"></i>Rekomendasi: 1200 &times; 800 px (3:2 / 16:9)
                                </span>
                                <span class="badge bg-warning text-dark">Multi Upload</span>
                            </div>
                        </div>
                        @if(is_array($sarana->galeri_images) && count($sarana->galeri_images) > 0)
                            <div class="row g-2 mb-2 mt-1">
                                @foreach($sarana->galeri_images as $idx => $gImg)
                                    <div class="col-6 col-sm-4 col-md-3">
                                        <div class="border rounded p-1 bg-white text-center">
                                            <img src="{{ asset($gImg) }}" alt="Galeri {{ $idx + 1 }}" class="img-fluid rounded mb-1" style="height:68px;width:100%;object-fit:cover;">
                                            <div class="form-check d-inline-flex align-items-center justify-content-center gap-1 m-0">
                                                <input class="form-check-input m-0" type="checkbox" id="rm_galeri_{{ $idx }}" name="remove_galeri[]" value="{{ $gImg }}">
                                                <label class="form-check-label text-danger" style="font-size:11px;" for="rm_galeri_{{ $idx }}">Hapus</label>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        <input type="file"
                               id="galeri_images"
                               name="galeri_images[]"
                               accept="image/jpeg,image/png,image/webp"
                               multiple
                               class="form-control @error('galeri_images.*') is-invalid @enderror">
                        <div class="form-text">
                            <strong>Ukuran disarankan:</strong> <strong>1200 &times; 800 px</strong> atau <strong>800 &times; 500 px</strong> (orientasi landscape) agar rapi di grid galeri detail.<br>
                            Pilih beberapa foto sekaligus (tekan Ctrl / Shift). Format: JPG, JPEG, PNG, WebP. Maks: 20 MB per gambar.
                        </div>
                        @error('galeri_images.*')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi &amp; Detail Fasilitas</label>
                        <textarea id="deskripsi"
                                  name="deskripsi"
                                  class="form-control @error('deskripsi') is-invalid @enderror"
                                  rows="5"
                                  placeholder="Tuliskan keterangan lengkap mengenai fasilitas, lokasi, dan cara pemanfaatannya...">{{ old('deskripsi', $sarana->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-sm-4 mb-3">
                            <label for="urutan" class="form-label fw-semibold">Urutan Tampil</label>
                            <input type="number"
                                   id="urutan"
                                   name="urutan"
                                   class="form-control @error('urutan') is-invalid @enderror"
                                   value="{{ old('urutan', $sarana->urutan ?? 0) }}"
                                   min="0"
                                   placeholder="0">
                            <div class="form-text">Angka kecil tampil lebih dulu.</div>
                            @error('urutan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-sm-4 mb-3">
                            <label class="form-label fw-semibold">Status Tampil</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input"
                                       type="checkbox"
                                       role="switch"
                                       id="is_active"
                                       name="is_active"
                                       value="1"
                                       {{ old('is_active', $sarana->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Tampilkan di website</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-2">
                        <a href="{{ route('sarana.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-warning text-white">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-10 mt-4 mt-lg-0">
        <div class="card shadow-sm border-0" style="background:linear-gradient(135deg,#EAF2FA,#fff);">
            <div class="card-header bg-transparent border-0 pt-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-eye me-1 text-primary"></i> Preview Frontend</h6>
                <small class="text-muted">Begini tampilan di halaman Fasilitas</small>
            </div>
            <div class="card-body pt-2">
                <div class="rounded-3 border bg-white shadow-sm overflow-hidden">
                    <div id="prev-img-wrap" style="{{ $sarana->image ? '' : 'display:none;' }}height:160px;overflow:hidden;background:#EAF2FA;">
                        <img id="prev-img" src="{{ $sarana->image ? asset($sarana->image) : '' }}" alt="Preview" style="width:100%;height:100%;object-fit:cover;">
                    </div>
                    <div class="p-3">
                        <div id="prev-icon-wrap" style="width:48px;height:48px;border-radius:12px;background:#EAF2FA;border:1px solid #D5E4F3;display:flex;align-items:center;justify-content:center;margin-bottom:12px;">
                            <i id="prev-icon" class="bi {{ old('icon', $sarana->icon ?? 'bi-universal-access-circle') }}" style="font-size:22px;color:#168C83;"></i>
                        </div>
                        <div id="prev-nama" class="fw-bold mb-1" style="font-size:15px;color:#263238;">{{ $sarana->nama }}</div>
                        <div id="prev-deskripsi" class="text-muted small" style="line-height:1.6;">{{ trim(strip_tags(html_entity_decode($sarana->deskripsi ?? ''))) ?: 'Deskripsi fasilitas akan tampil di sini.' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function updateIconPreview(val) {
    const cleanVal = val.trim();
    const box = document.getElementById('icon-preview-box');
    const prevIcon = document.getElementById('prev-icon');
    const cls = cleanVal || 'bi-universal-access-circle';
    box.innerHTML = '<i class="bi ' + cls + '"></i>';
    prevIcon.className = 'bi ' + cls;
    prevIcon.style.fontSize = '22px';
    prevIcon.style.color = '#168C83';
}

function previewMainImage(input) {
    const wrap = document.getElementById('prev-img-wrap');
    const img = document.getElementById('prev-img');
    const dimInfo = document.getElementById('image-dim-info');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            img.src = e.target.result;
            wrap.style.display = 'block';
            const probe = new Image();
            probe.onload = function () {
                const isLandscape = probe.width >= probe.height;
                dimInfo.style.display = 'block';
                dimInfo.className = 'small mt-1 fw-semibold ' + (isLandscape ? 'text-success' : 'text-warning');
                dimInfo.innerHTML = '<i class="bi ' + (isLandscape ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill') + ' me-1"></i>'
                    + 'Resolusi foto dipilih: ' + probe.width + ' &times; ' + probe.height + ' px'
                    + (isLandscape ? ' (Landscape — cocok)' : ' (Portrait — disarankan foto landscape 16:9 agar tidak terpotong)');
            };
            probe.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

document.addEventListener('DOMContentLoaded', function () {
    updateIconPreview(document.getElementById('icon').value);

    document.getElementById('nama').addEventListener('input', function () {
        document.getElementById('prev-nama').textContent = this.value || 'Nama Fasilitas';
    });

    document.getElementById('deskripsi').addEventListener('input', function () {
        document.getElementById('prev-deskripsi').textContent = this.value || 'Deskripsi fasilitas akan tampil di sini.';
    });
});
</script>
@endpush
