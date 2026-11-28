@extends('layouts.frontend.template')

@section('title', 'Tugas dan Fungsi — Unit Layanan Disabilitas (ULD / PLD UIS)')
@section('meta_description', 'Tugas pokok, fungsi, dan profil kelembagaan Unit Layanan Disabilitas (ULD / PLD UIS) dalam penyelenggaraan pendidikan tinggi inklusif.')
@section('meta_keywords', 'tugas dan fungsi uld, profil unit layanan disabilitas, visi misi pld, struktur organisasi pld, kampus inklusif uis')

@section('content')
@php
  $cleanWa = '';
  if (!empty($contact->no_wa)) {
      $cleanWa = preg_replace('/[^0-9]/', '', $contact->no_wa);
      if (strpos($cleanWa, '08') === 0) {
          $cleanWa = '628' . substr($cleanWa, 2);
      }
  }
@endphp

<!-- ═══════════════════════════════════════════════
     HERO BANNER
═══════════════════════════════════════════════ -->
<div class="about-hero">
  <div class="container">
    <div data-aos="fade-up">
      <h1 class="about-hero-title">
        Tugas dan <em>Fungsi ULD</em>
      </h1>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-fill me-1"></i>Beranda</a>
        <span>/</span>
        <a href="{{ route('homepage') }}#profil-uld">Profil ULD</a>
        <span>/</span>
        <span class="active">Tugas dan Fungsi</span>
      </div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════
     PROFIL & TUGAS POKOK ULD
═══════════════════════════════════════════════ -->
<section class="section-bg-white py-5">
  <div class="container">
    <div class="row justify-content-center mb-5">
      <div class="col-lg-11 col-xl-10" data-aos="fade-up">
        <div class="section-label"><i class="bi bi-building-check"></i> Profil &amp; Mandat Kelembagaan</div>
        <h2 class="section-title">{!! $about->judul_profil ?? 'Tugas Pokok dan <em>Fungsi Unit Layanan Disabilitas</em>' !!}</h2>
        <div class="divider-line"></div>
        <div class="section-desc mb-3" style="text-align: justify; font-size: 15.5px; line-height: 1.85; color: #263238;">
          {!! $about->deskripsi_profil_1 ?? 'Unit Layanan Disabilitas (ULD) Universitas Ibnu Sina mempunyai tugas pokok memfasilitasi, mengoordinasikan, dan menyediakan layanan akomodasi yang layak bagi mahasiswa penyandang disabilitas agar dapat mengikuti proses pendidikan tinggi secara optimal, setara, dan bermartabat.' !!}
        </div>
        @if($about?->deskripsi_profil_2)
          <div class="section-desc mb-0" style="text-align: justify; font-size: 15.5px; line-height: 1.85; color: #263238;">
            {!! $about->deskripsi_profil_2 !!}
          </div>
        @endif
      </div>
    </div>

    <!-- 6 Fungsi Utama ULD -->
    <div class="row g-4">
      @if(isset($features) && $features->count() > 0)
        @foreach($features as $index => $feature)
          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 80 }}">
            <div class="value-card h-100">
              <div class="value-icon-wrap">
                <i class="bi {{ $feature->icon ?? 'bi-check-circle' }}"></i>
              </div>
              <div class="value-title">{{ $feature->judul }}</div>
              <p class="value-desc">{{ trim(strip_tags(html_entity_decode($feature->deskripsi ?? ''))) }}</p>
            </div>
          </div>
        @endforeach
      @else
        @php
          $defaultFungsi = [
              ['icon' => 'bi-clipboard2-pulse-fill', 'judul' => '1. Asesmen & Identifikasi Kebutuhan', 'desc' => 'Melaksanakan asesmen fungsional dan akademik bagi mahasiswa penyandang disabilitas untuk menentukan bentuk akomodasi pembelajaran dan ujian yang layak.'],
              ['icon' => 'bi-person-raised-hand', 'judul' => '2. Pendampingan Mahasiswa & Relawan', 'desc' => 'Menyediakan layanan pendampingan akademik (notetaker, reader, juru bahasa isyarat BISINDO) serta merekrut dan melatih relawan mahasiswa inklusif.'],
              ['icon' => 'bi-laptop-fill', 'judul' => '3. Penyediaan Teknologi Asistif & Media', 'desc' => 'Mengelola perangkat bantu belajar (assistive technology) dan memfasilitasi konversi bahan ajar ke format digital yang aksesibel.'],
              ['icon' => 'bi-chat-heart-fill', 'judul' => '4. Konsultasi, Konseling & Pengaduan', 'desc' => 'Memberikan layanan konseling psikososial bagi mahasiswa, konsultasi pengajaran inklusif bagi dosen, serta penanganan pengaduan hambatan aksesibilitas.'],
              ['icon' => 'bi-megaphone-fill', 'judul' => '5. Sosialisasi & Pelatihan Kampus Inklusif', 'desc' => 'Menyelenggarakan sosialisasi kesadaran disabilitas dan pelatihan keterampilan layanan inklusif bagi dosen, tenaga kependidikan, serta mahasiswa.'],
              ['icon' => 'bi-diagram-3-fill', 'judul' => '6. Pengelolaan Data Agregat & Kolaborasi', 'desc' => 'Mengelola pangkalan data agregat mahasiswa disabilitas dengan menjaga privasi serta menjalin kemitraan dengan komunitas, pemerintah, dan dunia kerja.'],
          ];
        @endphp
        @foreach($defaultFungsi as $idx => $f)
          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($idx + 1) * 80 }}">
            <div class="value-card h-100">
              <div class="value-icon-wrap" style="background: #EAF2FA; color: #2563A6;">
                <i class="bi {{ $f['icon'] }}"></i>
              </div>
              <div class="value-title" style="color: #263238;">{{ $f['judul'] }}</div>
              <p class="value-desc mb-0" style="color: #64748B;">{{ $f['desc'] }}</p>
            </div>
          </div>
        @endforeach
      @endif
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════
     NAVIGASI PROFIL ULD LAINNYA
═══════════════════════════════════════════════ -->
<section class="section-bg-sand py-5">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-label mx-auto">Profil Kelembagaan ULD</div>
      <h2 class="section-title">Eksplorasi <em>Profil ULD UIS</em></h2>
      <div class="divider-line centered"></div>
    </div>

    <div class="row g-4 justify-content-center">
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
        <a href="{{ route('homepage.sejarah') }}" class="text-decoration-none">
          <div class="p-4 rounded-4 text-center border h-100 shadow-sm bg-white">
            <div class="p-3 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="background: #EAF2FA; color: #173B65; width: 60px; height: 60px; font-size: 24px;">
              <i class="bi bi-hourglass-split"></i>
            </div>
            <h5 class="fw-bold text-dark mb-2">Sejarah Pembentukan</h5>
            <p class="text-muted small mb-0">Latar belakang dan linimasa pendirian ULD UIS.</p>
          </div>
        </a>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
        <a href="{{ route('homepage.visi-misi') }}" class="text-decoration-none">
          <div class="p-4 rounded-4 text-center border h-100 shadow-sm bg-white">
            <div class="p-3 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="background: #EAF2FA; color: #2563A6; width: 60px; height: 60px; font-size: 24px;">
              <i class="bi bi-bullseye"></i>
            </div>
            <h5 class="fw-bold text-dark mb-2">Visi dan Misi</h5>
            <p class="text-muted small mb-0">Arah strategis dan komitmen pelayanan inklusif.</p>
          </div>
        </a>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
        <a href="{{ route('homepage.struktur-organisasi') }}" class="text-decoration-none">
          <div class="p-4 rounded-4 text-center border h-100 shadow-sm bg-white">
            <div class="p-3 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="background: #E6F4F3; color: #168C83; width: 60px; height: 60px; font-size: 24px;">
              <i class="bi bi-diagram-3"></i>
            </div>
            <h5 class="fw-bold text-dark mb-2">Struktur Organisasi</h5>
            <p class="text-muted small mb-0">Bagan tata kelola dan susunan divisi ULD UIS.</p>
          </div>
        </a>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
        <a href="{{ route('homepage.layanan') }}" class="text-decoration-none">
          <div class="p-4 rounded-4 text-center border h-100 shadow-sm bg-white">
            <div class="p-3 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="background: #FEF9EC; color: #173B65; width: 60px; height: 60px; font-size: 24px;">
              <i class="bi bi-person-raised-hand"></i>
            </div>
            <h5 class="fw-bold text-dark mb-2">Layanan Utama</h5>
            <p class="text-muted small mb-0">Pendampingan, asesmen, teknologi asistif &amp; konsultasi.</p>
          </div>
        </a>
      </div>
    </div>
  </div>
</section>
@endsection
