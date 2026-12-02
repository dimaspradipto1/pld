@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Edit Post / Berita</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('news.index') }}">Post</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-lg-10 col-md-12">
        <div class="card shadow-sm">
            <div class="card-header py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-pencil-square me-2 text-warning"></i>Form Edit Post & Berita PLD
                </h5>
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

                <form id="form-news-edit" action="{{ route('news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="description_b64" id="description_b64">
                    <input type="hidden" name="content_b64" id="content_b64">

                    {{-- Judul --}}
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">
                            Judul Post / Berita <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="title"
                               name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $news->title) }}"
                               placeholder="Masukkan judul artikel/berita"
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Deskripsi Singkat --}}
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">
                            Deskripsi Singkat <span class="text-danger">*</span>
                        </label>
                        <textarea id="description"
                                  name="description"
                                  class="form-control @error('description') is-invalid @enderror"
                                  rows="2"
                                  placeholder="Deskripsi singkat atau kutipan artikel"
                                  required>{{ old('description', $news->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Isi Konten (TinyMCE) --}}
                    <div class="mb-3">
                        <label for="content" class="form-label fw-semibold">
                            Konten Lengkap <span class="text-danger">*</span>
                        </label>
                        <textarea id="content"
                                  name="content"
                                  class="form-control @error('content') is-invalid @enderror"
                                  rows="10">{{ old('content', $news->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Baris: Status + Kategori + Unggulan --}}
                    <div class="row mb-4">
                        {{-- Status --}}
                        <div class="col-md-4 mb-3 mb-md-0">
                            <label for="status" class="form-label fw-semibold">
                                Status <span class="text-danger">*</span>
                            </label>
                            <select id="status"
                                    name="status"
                                    class="form-select @error('status') is-invalid @enderror"
                                    required>
                                <option value="draft"     {{ old('status', $news->status) == 'draft'     ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ old('status', $news->status) == 'published' ? 'selected' : '' }}>Published (Terbit)</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Kategori (Bisa Pilih, Tambah Custom, atau Hapus Kategori) --}}
                        <div class="col-md-4 mb-3 mb-md-0">
                            <label for="category_select" class="form-label fw-semibold">
                                Kategori Berita <span class="text-danger">*</span>
                            </label>
                            @php
                                $allCatOptions = \App\Models\NewsCategory::getList();
                                $cat = old('category', $news->category ?: ($allCatOptions[0] ?? 'Berita'));
                                if (!empty($cat) && !in_array($cat, $allCatOptions, true)) {
                                    $allCatOptions[] = $cat;
                                }
                            @endphp
                            <div class="input-group">
                                <select id="category_select"
                                        class="form-select @error('category') is-invalid @enderror"
                                        onchange="document.getElementById('category').value = this.value">
                                    @foreach($allCatOptions as $opt)
                                        <option value="{{ $opt }}" {{ $cat === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                    @endforeach
                                </select>
                                <button type="button" class="btn btn-outline-primary" onclick="toggleAddCatBox()" title="Tambah Kategori Baru">
                                    <i class="bi bi-plus-lg"></i>
                                </button>
                                <button type="button" class="btn btn-outline-danger" onclick="deleteSelectedNewsCat()" title="Hapus Kategori yang Dipilih">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>

                            <input type="hidden" id="category" name="category" value="{{ $cat }}">

                            <div id="custom_cat_wrap" class="mt-2 p-2 rounded border bg-light" style="display: none;">
                                <div class="input-group input-group-sm">
                                    <input type="text"
                                           id="custom_cat_input"
                                           class="form-control"
                                           placeholder="Ketik nama kategori baru...">
                                    <button type="button" class="btn btn-primary fw-semibold" onclick="saveNewNewsCat()">
                                        Simpan
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="toggleAddCatBox(false)">
                                        Batal
                                    </button>
                                </div>
                            </div>

                            <div class="form-text small text-muted">
                                Klik <strong>+</strong> untuk menambah kategori baru, atau ikon <strong>tempat sampah</strong> untuk menghapus kategori terpilih.
                            </div>

                            @error('category')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <script>
                                function toggleAddCatBox(forceState) {
                                    const wrap = document.getElementById('custom_cat_wrap');
                                    const inp = document.getElementById('custom_cat_input');
                                    const show = typeof forceState === 'boolean' ? forceState : (wrap.style.display === 'none');
                                    wrap.style.display = show ? 'block' : 'none';
                                    if (show) {
                                        inp.value = '';
                                        inp.focus();
                                    }
                                }

                                function rebuildCategorySelect(categories, selectedVal) {
                                    const sel = document.getElementById('category_select');
                                    const hiddenInp = document.getElementById('category');
                                    sel.innerHTML = '';
                                    categories.forEach(function (c) {
                                        const opt = document.createElement('option');
                                        opt.value = c;
                                        opt.textContent = c;
                                        if (c === selectedVal) opt.selected = true;
                                        sel.appendChild(opt);
                                    });
                                    hiddenInp.value = sel.value || (categories[0] || 'Berita');
                                }

                                function saveNewNewsCat() {
                                    const inp = document.getElementById('custom_cat_input');
                                    const name = (inp.value || '').trim();
                                    if (!name) return;

                                    fetch('{{ route("news.categories.store") }}', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                            'Accept': 'application/json'
                                        },
                                        body: JSON.stringify({ name: name })
                                    })
                                    .then(r => r.json())
                                    .then(data => {
                                        if (data.success) {
                                            rebuildCategorySelect(data.categories, data.name);
                                            toggleAddCatBox(false);
                                            Swal.fire({
                                                title: 'Berhasil!',
                                                text: 'Kategori "' + data.name + '" berhasil ditambahkan.',
                                                icon: 'success',
                                                timer: 1800,
                                                showConfirmButton: false,
                                                customClass: { popup: 'rounded-4 shadow-lg border-0' }
                                            });
                                        }
                                    });
                                }

                                function deleteSelectedNewsCat() {
                                    const sel = document.getElementById('category_select');
                                    const current = sel.value;
                                    if (!current) return;

                                    Swal.fire({
                                        title: 'Hapus Kategori?',
                                        text: 'Hapus kategori "' + current + '" dari daftar pilihan kategori?',
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonColor: '#dc3545',
                                        cancelButtonColor: '#6c757d',
                                        confirmButtonText: '<i class="bi bi-trash me-1"></i> Ya, Hapus',
                                        cancelButtonText: 'Batal',
                                        reverseButtons: true,
                                        customClass: {
                                            popup: 'rounded-4 shadow-lg border-0',
                                            confirmButton: 'px-4 py-2 rounded-3 fw-semibold',
                                            cancelButton: 'px-4 py-2 rounded-3 fw-semibold'
                                        }
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            fetch('{{ route("news.categories.destroy") }}', {
                                                method: 'POST',
                                                headers: {
                                                    'Content-Type': 'application/json',
                                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                    'Accept': 'application/json'
                                                },
                                                body: JSON.stringify({ name: current })
                                            })
                                            .then(r => r.json())
                                            .then(data => {
                                                if (data.success) {
                                                    rebuildCategorySelect(data.categories, data.categories[0] || '');
                                                    Swal.fire({
                                                        title: 'Terhapus!',
                                                        text: 'Kategori "' + current + '" berhasil dihapus.',
                                                        icon: 'success',
                                                        timer: 1800,
                                                        showConfirmButton: false,
                                                        customClass: { popup: 'rounded-4 shadow-lg border-0' }
                                                    });
                                                }
                                            });
                                        }
                                    });
                                }
                            </script>
                        </div>

                        {{-- Artikel Unggulan --}}
                        <div class="col-md-4">
                            <label class="form-label fw-semibold d-block">Artikel Unggulan</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input"
                                       type="checkbox"
                                       role="switch"
                                       id="is_featured"
                                       name="is_featured"
                                       value="1"
                                       {{ old('is_featured', $news->is_featured) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_featured">
                                    Jadikan Berita Utama
                                </label>
                            </div>
                            <div class="form-text text-muted small">
                                <i class="bi bi-star-fill text-warning"></i> Ditampilkan di banner sorotan utama.
                            </div>
                        </div>
                    </div>

                    {{-- Thumbnail --}}
                    <div class="mb-4 p-3 rounded bg-light border">
                        <div class="row">
                            {{-- Thumbnail Saat Ini --}}
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label class="form-label fw-semibold">Thumbnail Saat Ini</label>
                                <div>
                                    @if ($news->thumbnail)
                                        <img src="{{ asset('storage/' . $news->thumbnail) }}"
                                             alt="{{ $news->title }}"
                                             class="img-thumbnail rounded shadow-sm"
                                             style="max-height: 140px; object-fit: cover;">
                                    @else
                                        <span class="badge bg-secondary">Tidak ada thumbnail</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Ganti Thumbnail --}}
                            <div class="col-md-8">
                                <label for="thumbnail" class="form-label fw-semibold">
                                    Ganti Thumbnail <span class="text-muted small">(Opsional)</span>
                                </label>
                                <input type="file"
                                       id="thumbnail"
                                       name="thumbnail"
                                       class="form-control @error('thumbnail') is-invalid @enderror"
                                       accept="image/*"
                                       onchange="previewThumbnail(this)">
                                <div class="form-text text-muted">
                                    Kosongkan jika tidak ingin mengganti. Format: JPG, JPEG, PNG, WebP. Maks: 20 MB.
                                </div>
                                @error('thumbnail')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                {{-- Preview thumbnail baru --}}
                                <div id="thumbnailPreviewWrap" class="mt-2 d-none">
                                    <p class="small text-muted mb-1 fw-semibold">Preview Baru:</p>
                                    <img id="thumbnailPreview"
                                         src=""
                                         alt="Preview Thumbnail"
                                         class="img-thumbnail rounded"
                                         style="max-height: 120px; object-fit: cover;">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Galeri Foto Berita --}}
                    <div class="mb-4 p-3 rounded bg-light border">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-semibold mb-0">
                                <i class="bi bi-images me-1 text-success"></i> Galeri Dokumentasi Foto
                            </label>
                            <span class="badge bg-primary rounded-pill">Multi Upload</span>
                        </div>

                        {{-- Galeri Yang Sudah Ada --}}
                        @if(!empty($news->gallery) && is_array($news->gallery) && count($news->gallery) > 0)
                            <div class="mt-2 mb-3 p-3 bg-white rounded border">
                                <p class="small fw-semibold text-dark mb-2">
                                    <i class="bi bi-collection-play me-1"></i> Foto Galeri Tersimpan ({{ count($news->gallery) }} foto):
                                </p>
                                <div class="row g-2">
                                    @foreach($news->gallery as $gIndex => $imgPath)
                                        <div class="col-6 col-sm-4 col-md-3">
                                            <div class="card h-100 border p-1 position-relative shadow-sm">
                                                <img src="{{ asset('storage/' . $imgPath) }}" class="rounded w-100" style="height: 100px; object-fit: cover;">
                                                <div class="form-check p-1 bg-white rounded border mt-1 mx-auto w-100 text-center">
                                                    <input class="form-check-input ms-1" type="checkbox" name="delete_gallery_images[]" value="{{ $imgPath }}" id="del_img_{{ $gIndex }}">
                                                    <label class="form-check-label small text-danger fw-semibold ms-1" for="del_img_{{ $gIndex }}" style="font-size: 11px;">
                                                        Hapus Foto
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="form-text text-muted small mt-2">
                                    <i class="bi bi-info-circle"></i> Centang opsi <strong>"Hapus Foto"</strong> pada foto yang ingin dihapus dari galeri berita ini saat menyimpan.
                                </div>
                            </div>
                        @endif

                        {{-- Tambah Foto Galeri Baru --}}
                        <div class="mt-2">
                            <label for="gallery" class="form-label small fw-semibold text-dark">
                                Tambah Foto Baru ke Galeri:
                            </label>
                            <input type="file"
                                   id="gallery"
                                   name="gallery[]"
                                   class="form-control @error('gallery') is-invalid @enderror @error('gallery.*') is-invalid @enderror"
                                   multiple
                                   accept="image/*"
                                   onchange="previewGallery(this)">
                            <div class="form-text text-muted">Bisa memilih lebih dari 1 file sekaligus (JPG, PNG, WebP. Maks 20 MB).</div>
                            @error('gallery')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            @error('gallery.*')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror

                            {{-- Preview Foto Baru yang Akan Diupload --}}
                            <div id="galleryPreviewContainer" class="mt-3 d-none">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="small fw-semibold text-dark" id="galleryCountText">Foto Baru Terpilih: 0</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearGallery()">
                                        <i class="bi bi-trash"></i> Reset
                                    </button>
                                </div>
                                <div id="galleryGrid" class="row g-2"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Tombol --}}
                    <div class="d-flex gap-2 justify-content-end pt-3 border-top">
                        <a href="{{ route('news.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary" style="background: var(--pld-purple); border-color: var(--pld-purple);">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>

    function previewThumbnail(input) {
        const wrap = document.getElementById('thumbnailPreviewWrap');
        const img = document.getElementById('thumbnailPreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                wrap.classList.remove('d-none');
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            wrap.classList.add('d-none');
        }
    }

    function previewGallery(input) {
        const container = document.getElementById('galleryPreviewContainer');
        const grid = document.getElementById('galleryGrid');
        const countText = document.getElementById('galleryCountText');
        grid.innerHTML = '';

        if (input.files && input.files.length > 0) {
            countText.innerText = `Foto Baru Terpilih: ${input.files.length} Gambar`;
            container.classList.remove('d-none');

            Array.from(input.files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const col = document.createElement('div');
                    col.className = 'col-6 col-md-4 col-lg-3';
                    col.innerHTML = `
                        <div class="card h-100 shadow-sm border p-1 position-relative">
                            <img src="${e.target.result}" class="rounded w-100" style="height: 100px; object-fit: cover;">
                            <span class="badge bg-dark position-absolute top-0 start-0 m-2 opacity-75">+${index + 1}</span>
                            <div class="small text-truncate text-muted mt-1 px-1" style="font-size: 11px;">${file.name}</div>
                        </div>
                    `;
                    grid.appendChild(col);
                };
                reader.readAsDataURL(file);
            });
        } else {
            container.classList.add('d-none');
        }
    }

    function clearGallery() {
        const input = document.getElementById('gallery');
        input.value = '';
        document.getElementById('galleryPreviewContainer').classList.add('d-none');
        document.getElementById('galleryGrid').innerHTML = '';
    }

    // Encode HTML TinyMCE ke Base64 sebelum submit agar bebas blokir ModSecurity LiteSpeed (403)
    document.getElementById('form-news-edit').addEventListener('submit', function () {
        if (typeof tinymce !== 'undefined') { tinymce.triggerSave(); }
        const enc = (str) => btoa(unescape(encodeURIComponent(str || '')));
        const descEl = document.getElementById('description');
        const contEl = document.getElementById('content');
        if (descEl) {
            document.getElementById('description_b64').value = enc(descEl.value);
            descEl.removeAttribute('name');
        }
        if (contEl) {
            document.getElementById('content_b64').value = enc(contEl.value);
            contEl.removeAttribute('name');
        }
    });
</script>
@endpush
