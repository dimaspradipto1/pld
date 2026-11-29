@extends('layouts.dashboard.template')

@section('content')
@php
    $isPermohonan = ($mode ?? 'volunteer') === 'permohonan';
@endphp

<div class="pagetitle">
    <h1>{{ $isPermohonan ? 'Permohonan Layanan PLD' : 'Pendaftar Volunteer / Relawan' }}</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Layanan Utama</li>
            <li class="breadcrumb-item active">{{ $isPermohonan ? 'Permohonan Layanan' : 'Pendaftar Volunteer' }}</li>
        </ol>
    </nav>
</div>

<div class="card shadow-sm">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2 py-3">
        <h5 class="mb-0 fw-semibold">
            @if($isPermohonan)
                <i class="bi bi-envelope-paper-heart-fill me-2 text-primary"></i>Daftar Permohonan Layanan Masuk
            @else
                <i class="bi bi-people-fill me-2 text-success"></i>Daftar Pendaftar Volunteer / Relawan Pendamping
            @endif
        </h5>
        <div class="d-flex gap-2">
            @if($isPermohonan)
                <a href="{{ route('homepage.kontak') }}" target="_blank" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Formulir Permohonan Publik
                </a>
            @else
                <a href="{{ route('homepage.volunteer') }}" target="_blank" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Formulir Pendaftaran Volunteer
                </a>
            @endif
        </div>
    </div>
    <div class="card-body pt-3">
        <div class="alert alert-info alert-dismissible fade show mb-3 small" role="alert">
            <i class="bi bi-info-circle-fill me-2"></i>
            @if($isPermohonan)
                <strong>Permohonan Layanan:</strong> Tabel ini khusus memuat pengajuan layanan dan akomodasi mahasiswa dari <strong>Formulir Permohonan Layanan PLD</strong> (halaman Kontak &amp; Beranda). Klik ikon mata (<i class="bi bi-eye-fill"></i>) untuk melihat uraian kebutuhan dan mengubah status tindak lanjut.
            @else
                <strong>Pendaftar Volunteer:</strong> Tabel ini khusus memuat data mahasiswa/relawan yang mendaftar sebagai <strong>Volunteer / Relawan Pendamping Inklusif</strong>. Klik ikon mata (<i class="bi bi-eye-fill"></i>) untuk melihat detail profil dan memverifikasi status penerimaan.
            @endif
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
