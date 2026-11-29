@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Visi, Misi, Tujuan &amp; Tata Nilai</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Profil</li>
            <li class="breadcrumb-item active">Visi, Misi, Tujuan &amp; Tata Nilai</li>
        </ol>
    </nav>
</div>

<div class="card shadow-sm">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2 py-3">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-bullseye me-2 text-primary"></i>Daftar Visi, Misi, Tujuan &amp; Tata Nilai PLD UIS
        </h5>
        <div class="d-flex gap-2">
            <a href="{{ route('homepage.visi-misi') }}" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman
            </a>
            <a href="{{ route('visimisi.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Poin
            </a>
        </div>
    </div>
    <div class="card-body pt-3">
        <div class="alert alert-info alert-dismissible fade show mb-3 small" role="alert">
            <i class="bi bi-info-circle-fill me-2"></i>
            <strong>Tips Pengisian:</strong>
            <span class="badge me-1" style="background:#173B65;color:#fff;">Visi</span> cukup 1 poin utama.
            <span class="badge mx-1" style="background:#2563A6;color:#fff;">Misi</span> &amp;
            <span class="badge mx-1" style="background:#168C83;color:#fff;">Tujuan</span> ditambahkan satu per satu sesuai urutan.
            Untuk <span class="badge mx-1" style="background:#F2C14E;color:#173B65;">Tata Nilai</span>, gunakan format <code>Nama Nilai: Penjelasan singkat</code> (contoh: <code>Inklusivitas: Menjamin kesetaraan akses bagi seluruh mahasiswa.</code>).
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <div class="table-responsive">
            {{ $dataTable->table([
                'class' => 'table table-striped table-bordered align-middle',
                'style' => 'width:100%',
            ]) }}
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
