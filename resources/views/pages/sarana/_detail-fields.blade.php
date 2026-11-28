{{-- Bagian detail fasilitas: gambar utama, konten halaman detail, dan galeri foto --}}
@php $s = $sarana ?? null; @endphp

<hr class="my-4">
<h6 class="fw-bold mb-3" style="color:#173B65;"><i class="bi bi-file-earmark-richtext me-1"></i> Halaman Detail Fasilitas</h6>

{{-- Gambar Utama --}}
<div class="mb-3 p-3 rounded border bg-light">
    <label for="gambar" class="form-label fw-semibold"><i class="bi bi-image me-1 text-primary"></i> Gambar Utama Fasilitas</label>
    @if($s && $s->gambar)
        <div class="d-flex align-items-center gap-3 mb-2">
            <img src="{{ asset($s->gambar) }}" alt="{{ $s->nama }}" class="rounded border" style="width:140px;height:90px;object-fit:cover;">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="hapus_gambar" value="1" id="hapus_gambar">
                <label class="form-check-label text-danger small" for="hapus_gambar">Hapus gambar ini</label>
            </div>
        </div>
    @endif
    <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp"
           class="form-control @error('gambar') is-invalid @enderror">
    <div class="form-text">Tampil sebagai gambar sampul di kartu & halaman detail. Format: JPG, JPEG, PNG, WebP. Maks: 20 MB.</div>
    @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

{{-- Konten Detail --}}
<div class="mb-3">
    <label for="konten" class="form-label fw-semibold">Konten / Penjelasan Lengkap</label>
    <textarea id="konten" name="konten" rows="8"
              class="form-control tinymce-editor @error('konten') is-invalid @enderror"
              placeholder="Jelaskan fasilitas secara lengkap: lokasi, spesifikasi, cara penggunaan, jam layanan...">{{ old('konten', $s->konten ?? '') }}</textarea>
    <div class="form-text">Ditampilkan pada halaman detail fasilitas. Bisa menyisipkan gambar langsung lewat editor.</div>
    @error('konten') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
</div>

{{-- Galeri Foto --}}
<div class="mb-3 p-3 rounded border bg-light">
    <div class="d-flex justify-content-between align-items-center mb-1">
        <label for="galeri" class="form-label fw-semibold mb-0"><i class="bi bi-images me-1 text-success"></i> Galeri Foto Fasilitas</label>
        <span class="badge bg-warning text-dark">Multi Upload</span>
    </div>

    @if($s && count($s->galeri_list))
        <div class="row g-2 my-2">
            @foreach($s->galeri_list as $idx => $foto)
                <div class="col-4 col-md-3">
                    <label class="d-block position-relative border rounded overflow-hidden bg-white" style="cursor:pointer;">
                        <img src="{{ asset($foto) }}" alt="Foto {{ $idx + 1 }}" style="width:100%;height:90px;object-fit:cover;">
                        <span class="d-flex align-items-center gap-1 px-2 py-1 small text-danger">
                            <input type="checkbox" class="form-check-input m-0" name="hapus_galeri[]" value="{{ $foto }}"> Hapus
                        </span>
                    </label>
                </div>
            @endforeach
        </div>
        <div class="form-text mb-2">Centang foto yang ingin dihapus, lalu klik simpan.</div>
    @endif

    <input type="file" id="galeri" name="galeri[]" multiple accept="image/jpeg,image/png,image/webp"
           class="form-control @error('galeri.*') is-invalid @enderror">
    <div class="form-text">Tekan Ctrl / Shift untuk memilih lebih dari 1 foto. Format: JPG, JPEG, PNG, WebP. Maks: 20 MB per foto.</div>
    @error('galeri.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
