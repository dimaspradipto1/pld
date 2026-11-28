@extends('layouts.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Manajemen Permohonan Layanan &amp; Volunteer PLD</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Layanan Utama</li>
            <li class="breadcrumb-item active">Permohonan &amp; Volunteer</li>
        </ol>
    </nav>
</div>

<div class="card shadow-sm">
    <div class="card-header d-flex align-items-center justify-content-between py-3">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-envelope-paper-heart-fill me-2 text-primary"></i>Daftar Permohonan Layanan PLD &amp; Pendaftar Volunteer
        </h5>
        <a href="{{ route('homepage.kontak') }}" target="_blank" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-box-arrow-up-right me-1"></i> Buka Formulir Permohonan Publik
        </a>
    </div>
    <div class="card-body pt-3">
        <div class="alert alert-info alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-info-circle-fill me-2"></i>
            <strong>Informasi:</strong> Tabel ini memuat seluruh data masuk dari <strong>Formulir Permohonan Layanan PLD</strong> (di Beranda &amp; halaman Kontak) serta pendaftaran <strong>Volunteer / Relawan Pendamping</strong>. Klik tombol detail mata (<i class="bi bi-eye-fill"></i>) untuk membaca uraian kebutuhan permohonan dan mengubah status tindak lanjut (Diterima / Ditolak / Menunggu Review).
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
