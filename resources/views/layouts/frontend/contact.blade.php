@extends('layouts.frontend.template')

@section('title', 'Hubungi PLD & Permohonan Layanan — Pusat Layanan Disabilitas (PLD UIS)')
@section('meta_description', 'Hubungi Pusat Layanan Disabilitas (PLD UIS) — alamat, email, telepon, jam operasional, dan formulir permohonan layanan pendampingan serta asesmen kebutuhan.')
@section('meta_keywords', 'hubungi uld, kontak pld, formulir permohonan layanan disabilitas, alamat uld uis batam')

@section('content')
@php
  $cleanWa = $cleanWa ?? '';
  if (empty($cleanWa) && !empty($contact->no_wa)) {
      $cleanWa = preg_replace('/[^0-9]/', '', $contact->no_wa);
      if (strpos($cleanWa, '08') === 0) {
          $cleanWa = '628' . substr($cleanWa, 2);
      }
  }
@endphp

<!-- ═══════════════════════════════════════════════
     HERO BANNER
═══════════════════════════════════════════════ -->
<div class="contact-hero">
  <div class="container">
    <div data-aos="fade-up">
      <h1 class="contact-hero-title">
        Hubungi <em>PLD &amp; Permohonan Layanan</em>
      </h1>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-fill me-1"></i>Beranda</a>
        <span>/</span>
        <span class="active">Hubungi PLD</span>
      </div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════
     CONTACT INFO CARDS, FORMULIR PERMOHONAN & MAP
═══════════════════════════════════════════════ -->
<section class="section-bg-white py-5" id="hubungi-uld">
  <div class="container">

    <div class="row g-4 mb-5">
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
        <div class="contact-card-box h-100">
          <div class="contact-card-icon"><i class="bi bi-geo-alt-fill"></i></div>
          <h4 class="contact-card-title">Alamat Kampus</h4>
          <p class="contact-card-text">
            {{ $contact->alamat ?? 'Gedung C Lantai 2, Pusat Layanan Disabilitas, Universitas Ibnu Sina, Jl. Teuku Umar, Lubuk Baja, Kota Batam' }}
          </p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
        <div class="contact-card-box h-100">
          <div class="contact-card-icon"><i class="bi bi-envelope-open-fill"></i></div>
          <h4 class="contact-card-title">Email Resmi</h4>
          <p class="contact-card-text">
            <a href="mailto:{{ $contact->email ?? 'info@pld.ac.id' }}" class="text-decoration-none fw-bold" style="color: var(--pld-purple);">
              {{ $contact->email ?? 'info@pld.ac.id' }}
            </a>
          </p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
        <div class="contact-card-box h-100">
          <div class="contact-card-icon"><i class="bi bi-telephone-fill"></i></div>
          <h4 class="contact-card-title">Nomor Telepon</h4>
          <p class="contact-card-text">
            @if(!empty($contact?->no_wa))
              <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact->no_wa) }}" class="text-decoration-none fw-bold" style="color: var(--pld-purple);">
                <i class="bi bi-telephone-outbound-fill me-1"></i> {{ $contact->no_wa }}
              </a>
            @else
              <span>(0778) 4083113</span>
            @endif
          </p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
        <div class="contact-card-box h-100">
          <div class="contact-card-icon"><i class="bi bi-clock-fill"></i></div>
          <h4 class="contact-card-title">Jam Operasional</h4>
          <p class="contact-card-text">
            {!! nl2br(e($contact->jam_operasional ?? "Hari Kerja (Senin – Jumat): 14.00 – 20.00 WIB\nSabtu, Minggu & Hari Libur Nasional: Tutup")) !!}
          </p>
        </div>
      </div>
    </div>

    <!-- FORMULIR PERMOHONAN LAYANAN PLD -->
    <div class="row justify-content-center mb-5" data-aos="fade-up">
      <div class="col-lg-10">
        <div class="p-4 p-md-5 rounded-4 shadow-sm" style="background: #EAF2FA; border: 1.5px solid #D5E4F3;">
          <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
            <div>
              <span class="badge px-3 py-1 rounded-pill mb-2" style="background: #168C83; color: #FFFFFF; font-weight: 700; font-size: 11px;">
                LAYANAN TERPADU PLD
              </span>
              <h3 class="fw-bold mb-1" style="color: #173B65;">Formulir Permohonan Layanan PLD</h3>
              <p class="small mb-0" style="color: #64748B;">
                Silakan isi formulir berikut untuk mengajukan permohonan pendampingan mahasiswa, asesmen kebutuhan, peminjaman teknologi asistif, maupun konsultasi dan pengaduan.
              </p>
            </div>
          </div>

          @if(session('permohonan_success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
              <i class="bi bi-check-circle-fill me-2"></i>
              <strong>Berhasil Terkirim!</strong> {{ session('permohonan_success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif

          <form action="{{ route('homepage.permohonan.store') }}" method="POST" class="bg-white p-4 rounded-4 border" style="border-color: #D5E4F3 !important;">
            @csrf
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color: #263238;">Nama Lengkap Pemohon <span class="text-danger">*</span></label>
                <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap" value="{{ old('nama_lengkap') }}" required>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color: #263238;">NIM / Status Pemohon</label>
                <input type="text" name="nim" class="form-control" placeholder="Contoh: 23010101 / Mahasiswa / Dosen" value="{{ old('nim') }}">
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color: #263238;">Program Studi / Fakultas</label>
                <input type="text" name="jurusan_prodi" class="form-control" placeholder="Contoh: Teknik Informatika / FST" value="{{ old('jurusan_prodi') }}">
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color: #263238;">Nomor WhatsApp <span class="text-danger">*</span></label>
                <input type="tel" name="no_hp_wa" class="form-control" placeholder="Contoh: 081234567890" value="{{ old('no_hp_wa') }}" required>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color: #263238;">Alamat Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color: #263238;">Jenis Layanan yang Dimohonkan <span class="text-danger">*</span></label>
                <select name="jenis_layanan" class="form-select" required>
                  <option value="Pendampingan Mahasiswa (Notetaker / JBI / Reader / Mobilitas)">1. Pendampingan Mahasiswa</option>
                  <option value="Asesmen Kebutuhan Belajar & Akomodasi Ujian">2. Asesmen Kebutuhan</option>
                  <option value="Peminjaman / Dukungan Teknologi Asistif">3. Teknologi Asistif</option>
                  <option value="Konsultasi Akademik, Konseling & Pengaduan">4. Konsultasi dan Pengaduan</option>
                  <option value="Pendaftaran Relawan / Volunteer Inklusif">5. Pendaftaran Relawan / Volunteer</option>
                </select>
              </div>

              <div class="col-12">
                <label class="form-label fw-semibold small" style="color: #263238;">Uraian Kebutuhan / Permohonan Layanan <span class="text-danger">*</span></label>
                <textarea name="uraian_kebutuhan" rows="4" class="form-control" placeholder="Jelaskan bentuk dukungan, akomodasi, atau konsultasi yang Anda butuhkan..." required>{{ old('uraian_kebutuhan') }}</textarea>
              </div>

              <div class="col-12 pt-2">
                <button type="submit" class="btn-primary-hero w-100 justify-content-center py-3">
                  <i class="bi bi-send-check-fill"></i>
                  <span>Kirim Permohonan Layanan PLD</span>
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- PETA LOKASI -->
    @if(isset($contact) && !empty($contact->map))
      <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 24px; border: 1px solid var(--border-light) !important;" data-aos="fade-up">
        <div class="p-3 bg-light border-bottom fw-bold text-dark d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center">
            <i class="bi bi-pin-map-fill text-danger me-2 fs-5"></i>
            <span>Lokasi Sekretariat PLD UIS di Google Maps</span>
          </div>
          @if(!empty($contact->latitude) && !empty($contact->longitude))
            <a href="https://www.google.com/maps/search/?api=1&query={{ $contact->latitude }},{{ $contact->longitude }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold" style="font-size: 12.5px;">
              <i class="bi bi-box-arrow-up-right me-1"></i> Buka Peta Penuh
            </a>
          @endif
        </div>
        <div class="map-responsive-container">
          {!! $contact->map !!}
        </div>
      </div>
    @endif

  </div>
</section>

@endsection
