{{-- Bidang / Kategori Program Kerja (Pilih, Tambah, atau Hapus) --}}
@php
    $pkCatOptions = \App\Models\ProgramKerjaCategory::getList();
    $pkCat = old('kategori', $selected ?? ($pkCatOptions[0] ?? ''));
    if (!empty($pkCat) && !in_array($pkCat, $pkCatOptions, true)) {
        $pkCatOptions[] = $pkCat;
    }
@endphp
<label for="kategori_select" class="form-label fw-semibold">Bidang / Kategori <span class="text-danger">*</span></label>
<div class="input-group">
    <select id="kategori_select" class="form-select @error('kategori') is-invalid @enderror"
            onchange="document.getElementById('kategori').value = this.value">
        @foreach($pkCatOptions as $opt)
            <option value="{{ $opt }}" {{ $pkCat === $opt ? 'selected' : '' }}>{{ $opt }}</option>
        @endforeach
    </select>
    <button type="button" class="btn btn-outline-primary" onclick="pkToggleAddCat()" title="Tambah Bidang Baru">
        <i class="bi bi-plus-lg"></i>
    </button>
    <button type="button" class="btn btn-outline-danger" onclick="pkDeleteCat()" title="Hapus Bidang yang Dipilih">
        <i class="bi bi-trash"></i>
    </button>
</div>

<input type="hidden" id="kategori" name="kategori" value="{{ $pkCat }}">

<div id="pk_cat_wrap" class="mt-2 p-2 rounded border bg-light" style="display: none;">
    <div class="input-group input-group-sm">
        <input type="text" id="pk_cat_input" class="form-control" maxlength="100" placeholder="Ketik nama bidang baru...">
        <button type="button" class="btn btn-primary fw-semibold" onclick="pkSaveCat()">Simpan</button>
        <button type="button" class="btn btn-secondary" onclick="pkToggleAddCat(false)">Batal</button>
    </div>
</div>

<div class="form-text small text-muted">
    Klik <strong>+</strong> untuk menambah bidang baru, atau ikon <strong>tempat sampah</strong> untuk menghapus bidang terpilih.
</div>

@error('kategori')
    <div class="invalid-feedback d-block">{{ $message }}</div>
@enderror

<script>
    function pkToggleAddCat(forceState) {
        const wrap = document.getElementById('pk_cat_wrap');
        const inp = document.getElementById('pk_cat_input');
        const show = typeof forceState === 'boolean' ? forceState : (wrap.style.display === 'none');
        wrap.style.display = show ? 'block' : 'none';
        if (show) { inp.value = ''; inp.focus(); }
    }

    function pkRebuildSelect(categories, selectedVal) {
        const sel = document.getElementById('kategori_select');
        sel.innerHTML = '';
        categories.forEach(function (c) {
            const opt = document.createElement('option');
            opt.value = c;
            opt.textContent = c;
            if (c === selectedVal) opt.selected = true;
            sel.appendChild(opt);
        });
        document.getElementById('kategori').value = sel.value || (categories[0] || '');
    }

    function pkPost(url, name) {
        return fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ name: name })
        }).then(r => r.json());
    }

    function pkSaveCat() {
        const inp = document.getElementById('pk_cat_input');
        const name = (inp.value || '').trim();
        if (!name) { inp.focus(); return; }

        pkPost('{{ route("program-kerja.categories.store") }}', name).then(data => {
            if (data.success) {
                pkRebuildSelect(data.categories, data.name);
                pkToggleAddCat(false);
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Bidang "' + data.name + '" berhasil ditambahkan.',
                    icon: 'success',
                    timer: 1800,
                    showConfirmButton: false,
                    customClass: { popup: 'rounded-4 shadow-lg border-0' }
                });
            }
        });
    }

    function pkDeleteCat() {
        const current = document.getElementById('kategori_select').value;
        if (!current) return;

        Swal.fire({
            title: 'Hapus Bidang?',
            text: 'Hapus bidang "' + current + '" dari daftar pilihan? Program kerja yang sudah memakai bidang ini tidak ikut terhapus.',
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
            if (!result.isConfirmed) return;
            pkPost('{{ route("program-kerja.categories.destroy") }}', current).then(data => {
                if (data.success) {
                    pkRebuildSelect(data.categories, data.categories[0] || '');
                    Swal.fire({
                        title: 'Terhapus!',
                        text: 'Bidang "' + current + '" berhasil dihapus.',
                        icon: 'success',
                        timer: 1800,
                        showConfirmButton: false,
                        customClass: { popup: 'rounded-4 shadow-lg border-0' }
                    });
                }
            });
        });
    }
</script>
