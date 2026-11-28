@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Edit Program Kerja</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('program-kerja.index') }}">Program Kerja</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

<div class="card shadow-sm">
    <div class="card-header py-3">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-pencil-square me-2 text-primary"></i>Edit Program Kerja: {{ $program_kerja->judul }}
        </h5>
    </div>
    <div class="card-body pt-3">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('program-kerja.update', $program_kerja->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-8">
                    <label for="judul" class="form-label fw-semibold">Nama / Judul Program Kerja <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul', $program_kerja->judul) }}" required>
                    @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="kategori_select" class="form-label fw-semibold">Bidang / Kategori <span class="text-danger">*</span></label>
                    @php
                        $allPkCategories = \App\Models\ProgramKerjaCategory::getList();
                        $currentCat = old('kategori', $program_kerja->kategori ?: ($allPkCategories[0] ?? 'Bidang Pendampingan & Inklusi'));
                        if (!empty($currentCat) && !in_array($currentCat, $allPkCategories, true)) {
                            $allPkCategories[] = $currentCat;
                        }
                    @endphp
                    <div class="input-group">
                        <select class="form-select @error('kategori') is-invalid @enderror"
                                id="kategori_select"
                                onchange="document.getElementById('kategori').value = this.value">
                            @foreach($allPkCategories as $opt)
                                <option value="{{ $opt }}" {{ $currentCat === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                        </select>
                        <button type="button" class="btn btn-outline-primary" onclick="toggleAddPkCatBox()" title="Tambah Bidang / Kategori Baru">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                        <button type="button" class="btn btn-outline-danger" onclick="deleteSelectedPkCat()" title="Hapus Bidang / Kategori yang Dipilih">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>

                    <input type="hidden" id="kategori" name="kategori" value="{{ $currentCat }}">

                    <div id="custom_pk_cat_wrap" class="mt-2 p-2 rounded border bg-light" style="display: none;">
                        <div class="input-group input-group-sm">
                            <input type="text"
                                   id="custom_pk_cat_input"
                                   class="form-control"
                                   placeholder="Ketik bidang / kategori baru...">
                            <button type="button" class="btn btn-primary fw-semibold" onclick="saveNewPkCat()">
                                Simpan
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="toggleAddPkCatBox(false)">
                                Batal
                            </button>
                        </div>
                    </div>

                    <div class="form-text small text-muted">
                        Klik <strong>+</strong> untuk menambah bidang baru, atau ikon <strong>tempat sampah</strong> untuk menghapus bidang terpilih.
                    </div>
                    @error('kategori') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi & Rincian Kegiatan <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $program_kerja->deskripsi) }}</textarea>
                    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="sasaran" class="form-label fw-semibold">Sasaran Peserta / Penerima Manfaat</label>
                    <input type="text" class="form-control @error('sasaran') is-invalid @enderror" id="sasaran" name="sasaran" value="{{ old('sasaran', $program_kerja->sasaran) }}">
                    @error('sasaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="target_waktu" class="form-label fw-semibold">Target Waktu / Jadwal</label>
                    <input type="text" class="form-control @error('target_waktu') is-invalid @enderror" id="target_waktu" name="target_waktu" value="{{ old('target_waktu', $program_kerja->target_waktu) }}">
                    @error('target_waktu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="penanggung_jawab" class="form-label fw-semibold">Penanggung Jawab (PIC)</label>
                    <input type="text" class="form-control @error('penanggung_jawab') is-invalid @enderror" id="penanggung_jawab" name="penanggung_jawab" value="{{ old('penanggung_jawab', $program_kerja->penanggung_jawab) }}">
                    @error('penanggung_jawab') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="status" class="form-label fw-semibold">Status Progress <span class="text-danger">*</span></label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        @php $currentStatus = old('status', $program_kerja->status); @endphp
                        <option value="Direncanakan" {{ $currentStatus == 'Direncanakan' ? 'selected' : '' }}>Direncanakan</option>
                        <option value="Sedang Berjalan" {{ $currentStatus == 'Sedang Berjalan' ? 'selected' : '' }}>Sedang Berjalan</option>
                        <option value="Terlaksana" {{ $currentStatus == 'Terlaksana' ? 'selected' : '' }}>Terlaksana</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="urutan" class="form-label fw-semibold">Nomor Urut Tampil</label>
                    <input type="number" class="form-control @error('urutan') is-invalid @enderror" id="urutan" name="urutan" value="{{ old('urutan', $program_kerja->urutan) }}" min="0">
                    @error('urutan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4 d-flex align-items-center">
                    <div class="form-check form-switch mt-4">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $program_kerja->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_active">Publikasikan (Aktif)</label>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-2 border-top d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i> Perbarui Program Kerja
                </button>
                <a href="{{ route('program-kerja.index') }}" class="btn btn-secondary px-4">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleAddPkCatBox(forceState) {
        const wrap = document.getElementById('custom_pk_cat_wrap');
        const inp = document.getElementById('custom_pk_cat_input');
        const show = typeof forceState === 'boolean' ? forceState : (wrap.style.display === 'none');
        wrap.style.display = show ? 'block' : 'none';
        if (show) {
            inp.value = '';
            inp.focus();
        }
    }

    function rebuildPkCategorySelect(categories, selectedVal) {
        const sel = document.getElementById('kategori_select');
        const hiddenInp = document.getElementById('kategori');
        sel.innerHTML = '';
        categories.forEach(function (c) {
            const opt = document.createElement('option');
            opt.value = c;
            opt.textContent = c;
            if (c === selectedVal) opt.selected = true;
            sel.appendChild(opt);
        });
        hiddenInp.value = sel.value || (categories[0] || 'Bidang Pendampingan & Inklusi');
    }

    function saveNewPkCat() {
        const inp = document.getElementById('custom_pk_cat_input');
        const name = (inp.value || '').trim();
        if (!name) return;

        fetch('{{ route("program-kerja.categories.store") }}', {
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
                rebuildPkCategorySelect(data.categories, data.name);
                toggleAddPkCatBox(false);
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Bidang / Kategori "' + data.name + '" berhasil ditambahkan.',
                    icon: 'success',
                    timer: 1800,
                    showConfirmButton: false,
                    customClass: { popup: 'rounded-4 shadow-lg border-0' }
                });
            }
        });
    }

    function deleteSelectedPkCat() {
        const sel = document.getElementById('kategori_select');
        const current = sel.value;
        if (!current) return;

        Swal.fire({
            title: 'Hapus Bidang / Kategori?',
            text: 'Hapus "' + current + '" dari daftar pilihan Bidang / Kategori?',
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
                fetch('{{ route("program-kerja.categories.destroy") }}', {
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
                        rebuildPkCategorySelect(data.categories, data.categories[0] || '');
                        Swal.fire({
                            title: 'Terhapus!',
                            text: 'Bidang / Kategori "' + current + '" berhasil dihapus.',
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
@endpush
