@extends('layouts.frontend.template')

@section('title', 'Tentang PLD UIS — Pusat Layanan Disabilitas Universitas Ibnu Sina')
@section('meta_description', 'Profil kelembagaan, mandat, dan nilai utama Pusat Layanan Disabilitas (PLD) Universitas Ibnu Sina dalam mewujudkan pendidikan tinggi inklusif.')
@section('meta_keywords', 'tentang pld uis, pusat layanan disabilitas universitas ibnu sina, kampus inklusif batam')

@section('content')

<!-- ═══════════════════════════════════════════════
     HERO BANNER
═══════════════════════════════════════════════ -->
<div class="about-hero">
  <div class="container">
    <div data-aos="fade-up">
      <h1 class="about-hero-title">
        Tentang <em>PLD UIS</em>
      </h1>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-fill me-1"></i>Beranda</a>
        <span>/</span>
        <span>Profil</span>
        <span>/</span>
        <span class="active">Tentang PLD UIS</span>
      </div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════
     BAGIAN 1: PROFIL & IDENTITAS PLD UIS
═══════════════════════════════════════════════ -->
<section class="section-bg-white py-5">
  <div class="container py-2">
    <div class="row justify-content-center">
      <div class="col-lg-10" data-aos="fade-up">
        <div class="section-label"><i class="bi bi-building-check"></i> Profil Kelembagaan</div>
        <h2 class="section-title mb-3">
          {!! $about?->judul_profil ?: 'Pusat Layanan Disabilitas <em>Universitas Ibnu Sina</em>' !!}
        </h2>
        <div class="divider-line mb-4"></div>

        <div class="mb-3" style="text-align: justify; font-size: 16px; line-height: 1.85; color: #263238;">
          {!! $about?->deskripsi_profil_1 ?: 'Pusat Layanan Disabilitas (PLD) Universitas Ibnu Sina adalah unit kelembagaan resmi yang berkomitmen mewujudkan ekosistem pendidikan tinggi yang inklusif, aksesibel, ramah, dan berkeadilan bagi seluruh mahasiswa penyandang disabilitas.' !!}
        </div>

        @if(!empty($about?->deskripsi_profil_2))
          <div class="mb-4" style="text-align: justify; font-size: 16px; line-height: 1.85; color: #263238;">
            {!! $about->deskripsi_profil_2 !!}
          </div>
        @endif

        <div class="p-4 rounded-4 mt-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3"
             style="background: #EAF2FA; border: 1px solid #D5E4F3;">
          <div class="d-flex align-items-start gap-3">
            <div style="width: 46px; height: 46px; border-radius: 12px; background: #173B65; color: #F2C14E; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;">
              <i class="bi bi-shield-check"></i>
            </div>
            <div>
              <h6 class="fw-bold mb-1" style="color: #173B65;">Landasan Hukum &amp; Standar Layanan</h6>
              <p class="small mb-0" style="color: #263238; line-height: 1.6;">
                Diselenggarakan berdasarkan <strong>UU No. 8 Tahun 2016</strong> tentang Penyandang Disabilitas dan <strong>Permendikbudristek No. 48 Tahun 2023</strong> tentang Akomodasi yang Layak di Perguruan Tinggi.
              </p>
            </div>
          </div>
          <div class="flex-shrink-0">
            <a href="{{ route('homepage.visi-misi') }}" class="btn btn-sm fw-semibold rounded-pill px-4 py-2"
               style="background: #173B65; color: #FFFFFF;">
              <i class="bi bi-bullseye me-1"></i> Lihat Visi, Misi &amp; Tujuan
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════
     BAGIAN 2: NILAI UTAMA & PRINSIP LAYANAN PLD
═══════════════════════════════════════════════ -->
@php
  $nilaiList = collect([
    [
      'judul' => $about?->nilai_1_judul,
      'desc'  => $about?->nilai_1_deskripsi,
      'icon'  => $about?->nilai_1_icon ?: 'bi-universal-access-circle',
    ],
    [
      'judul' => $about?->nilai_2_judul,
      'desc'  => $about?->nilai_2_deskripsi,
      'icon'  => $about?->nilai_2_icon ?: 'bi-shield-check',
    ],
    [
      'judul' => $about?->nilai_3_judul,
      'desc'  => $about?->nilai_3_deskripsi,
      'icon'  => $about?->nilai_3_icon ?: 'bi-heart-pulse-fill',
    ],
    [
      'judul' => $about?->nilai_4_judul,
      'desc'  => $about?->nilai_4_deskripsi,
      'icon'  => $about?->nilai_4_icon ?: 'bi-people-fill',
    ],
  ])->filter(fn($n) => !empty(trim((string) $n['judul'])));

  if ($nilaiList->isEmpty()) {
    $nilaiList = collect([
      ['icon' => 'bi-universal-access-circle', 'judul' => 'Aksesibilitas Universal', 'desc' => 'Menjamin setiap sarana, media ajar, dan layanan akademik mudah diakses tanpa hambatan bagi seluruh ragam disabilitas.'],
      ['icon' => 'bi-shield-check', 'judul' => 'Kerahasiaan & Etika', 'desc' => 'Menjaga kerahasiaan data pribadi, rekam asesmen, serta menghormati martabat dan otonomi mahasiswa disabilitas.'],
      ['icon' => 'bi-heart-pulse-fill', 'judul' => 'Empati & Non-Diskriminatif', 'desc' => 'Memberikan pendampingan yang setara, suportif, dan bebas stigma di seluruh lingkungan sivitas akademika.'],
      ['icon' => 'bi-people-fill', 'judul' => 'Kolaborasi & Kemandirian', 'desc' => 'Membangun sinergi dosen, relawan mahasiswa (Inclusive Buddy), dan mitra untuk mendorong kemandirian belajar mahasiswa.'],
    ]);
  }
@endphp

<section class="section-bg-sand py-5">
  <div class="container py-2">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-label mx-auto"><i class="bi bi-award-fill"></i> Nilai Utama PLD</div>
      <h2 class="section-title">
        {!! $about?->judul_nilai ?: 'Prinsip Layanan <em>Kampus Inklusif</em>' !!}
      </h2>
      <div class="divider-line centered"></div>
      <p class="section-desc mx-auto">
        {{ $about?->deskripsi_nilai ?: 'Empat prinsip utama yang menjadi landasan pelayanan Pusat Layanan Disabilitas Universitas Ibnu Sina.' }}
      </p>
    </div>

    <div class="row g-4">
      @foreach($nilaiList->values() as $idx => $nilai)
        <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="{{ 80 + ($idx * 80) }}">
          <div class="value-card h-100 bg-white">
            <div class="value-icon-wrap" style="background: #EAF2FA; color: #168C83;">
              <i class="bi {{ $nilai['icon'] }}"></i>
            </div>
            <div class="value-title" style="color: #173B65;">{{ $nilai['judul'] }}</div>
            <p class="value-desc mb-0" style="color: #64748B;">{{ $nilai['desc'] }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════
     BAGIAN 3: NAVIGASI PROFIL PLD LAINNYA
═══════════════════════════════════════════════ -->
<section class="section-bg-white py-5">
  <div class="container py-2">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-label mx-auto">Profil Kelembagaan PLD</div>
      <h2 class="section-title">Eksplorasi <em>Profil PLD UIS</em></h2>
      <div class="divider-line centered"></div>
    </div>

    <div class="row g-4 justify-content-center">
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
        <a href="{{ route('homepage.sambutan-dekan') }}" class="text-decoration-none">
          <div class="p-4 rounded-4 text-center border h-100 shadow-sm bg-white">
            <div class="p-3 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="background: #FEF9EC; color: #173B65; width: 60px; height: 60px; font-size: 24px;">
              <i class="bi bi-person-badge"></i>
            </div>
            <h5 class="fw-bold text-dark mb-2">Sambutan Pimpinan</h5>
            <p class="text-muted small mb-0">Kata pengantar resmi Pimpinan PLD Universitas Ibnu Sina.</p>
          </div>
        </a>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="180">
        <a href="{{ route('homepage.sejarah') }}" class="text-decoration-none">
          <div class="p-4 rounded-4 text-center border h-100 shadow-sm bg-white">
            <div class="p-3 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="background: #EAF2FA; color: #173B65; width: 60px; height: 60px; font-size: 24px;">
              <i class="bi bi-hourglass-split"></i>
            </div>
            <h5 class="fw-bold text-dark mb-2">Sejarah Pembentukan</h5>
            <p class="text-muted small mb-0">Latar belakang dan linimasa pendirian PLD UIS.</p>
          </div>
        </a>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="260">
        <a href="{{ route('homepage.visi-misi') }}" class="text-decoration-none">
          <div class="p-4 rounded-4 text-center border h-100 shadow-sm bg-white">
            <div class="p-3 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="background: #EAF2FA; color: #2563A6; width: 60px; height: 60px; font-size: 24px;">
              <i class="bi bi-bullseye"></i>
            </div>
            <h5 class="fw-bold text-dark mb-2">Visi, Misi &amp; Tujuan</h5>
            <p class="text-muted small mb-0">Arah strategis, misi, dan tujuan pelayanan inklusif PLD.</p>
          </div>
        </a>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="340">
        <a href="{{ route('homepage.struktur-organisasi') }}" class="text-decoration-none">
          <div class="p-4 rounded-4 text-center border h-100 shadow-sm bg-white">
            <div class="p-3 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="background: #E6F4F3; color: #168C83; width: 60px; height: 60px; font-size: 24px;">
              <i class="bi bi-diagram-3"></i>
            </div>
            <h5 class="fw-bold text-dark mb-2">Struktur Organisasi</h5>
            <p class="text-muted small mb-0">Bagan tata kelola dan susunan divisi PLD UIS.</p>
          </div>
        </a>
      </div>
    </div>
  </div>
</section>

@endsection
