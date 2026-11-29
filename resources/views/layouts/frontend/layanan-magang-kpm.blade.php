@extends('layouts.frontend.template')

@section('title', ($magang->hero_judul ?: 'Layanan Pendampingan Magang dan KPM') . ' — Pusat Layanan Disabilitas (PLD UIS)')
@section('meta_description', \Illuminate\Support\Str::limit(trim(strip_tags(html_entity_decode($magang->deskripsi_pengantar ?? ''))), 160))
@section('meta_keywords', 'layanan pendampingan magang dan kpm uis, fgd orientasi magang kpm disabilitas, pld uis')

@section('content')

<!-- ═══════════════════════════════════════════════
     HERO BANNER
═══════════════════════════════════════════════ -->
<div class="layanan-hero">
  <div class="container">
    <div data-aos="fade-up">
      <h1 class="layanan-hero-title">
        {{ $magang->hero_judul ?: 'Layanan Pendampingan Magang dan KPM' }}
        @if(!empty($magang->hero_sorotan))
          <em>{{ $magang->hero_sorotan }}</em>
        @endif
      </h1>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-fill me-1"></i>Beranda</a>
        <span>/</span>
        <span>Layanan Inklusif</span>
        <span>/</span>
        <span class="active">Layanan Pendampingan Magang dan KPM</span>
      </div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════
     MAIN CONTENT
═══════════════════════════════════════════════ -->
<section class="section-bg-sand py-5">
  <div class="container py-2">
    <div class="row g-4 g-lg-5">

      <!-- LEFT: Sidebar Navigation -->
      <div class="col-lg-4 order-2 order-lg-1" data-aos="fade-right">
        <div class="ld-sidebar mb-4">
          <div class="ld-sidebar-title">
            <i class="bi bi-grid-fill me-2" style="color: #168C83;"></i>Layanan Inklusif PLD UIS
          </div>
          <ul class="ld-sidebar-list">
            <li>
              <a href="{{ route('homepage.layanan-maba') }}" class="ld-sidebar-link">
                <i class="bi bi-person-plus-fill"></i>
                <span>Layanan Mahasiswa Baru</span>
              </a>
            </li>
            <li>
              <a href="{{ route('homepage.layanan-prakuliah') }}" class="ld-sidebar-link">
                <i class="bi bi-compass-fill"></i>
                <span>Layanan Pendampingan Prakuliah</span>
              </a>
            </li>
            <li>
              <a href="{{ route('homepage.layanan-kelas') }}" class="ld-sidebar-link">
                <i class="bi bi-mortarboard-fill"></i>
                <span>Layanan Kelas Inklusif</span>
              </a>
            </li>
            <li>
              <a href="{{ route('homepage.layanan-magang') }}" class="ld-sidebar-link active">
                <i class="bi bi-briefcase-fill"></i>
                <span>Layanan Pendampingan Magang dan KPM</span>
              </a>
            </li>
            <li>
              <a href="{{ route('homepage.layanan-wisuda') }}" class="ld-sidebar-link">
                <i class="bi bi-award-fill"></i>
                <span>Layanan Wisuda</span>
              </a>
            </li>
            @foreach($layanans as $item)
              @if(!in_array(strtolower(trim($item->judul)), ['layanan mahasiswa baru', 'layanan pendampingan prakuliah', 'layanan kelas inklusif', 'layanan pendampingan magang dan kpm', 'layanan wisuda'], true))
                <li>
                  <a href="{{ route('homepage.layanan.detail', $item->id) }}" class="ld-sidebar-link">
                    <i class="bi {{ $item->icon ?: 'bi-person-raised-hand' }}"></i>
                    <span>{{ $item->judul }}</span>
                  </a>
                </li>
              @endif
            @endforeach
            <li>
              <a href="{{ route('homepage.volunteer') }}" class="ld-sidebar-link">
                <i class="bi bi-people-fill"></i>
                <span>Volunteer</span>
              </a>
            </li>
          </ul>
        </div>

        <!-- CTA Koordinasi Magang & KPM -->
        <div class="p-4 rounded-4 shadow-sm" style="background: #173B65; color: #FFFFFF;">
          <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-briefcase-fill fs-4" style="color: #F2C14E;"></i>
            <h6 class="fw-bold mb-0" style="color: #FFFFFF;">Koordinasi Magang &amp; KPM</h6>
          </div>
          <p class="small mb-3" style="color: #EAF2FA; line-height: 1.6;">
            Daftar FGD Orientasi Magang dan KPM atau konsultasikan kebutuhan aksesibilitas lokasi penempatan bersama tim PLD UIS.
          </p>
          <a href="{{ route('homepage.kontak') }}"
             class="btn btn-sm fw-semibold w-100 rounded-pill py-2"
             style="background: #F2C14E; color: #173B65;">
            <i class="bi bi-envelope-paper-fill me-1"></i> Hubungi Tim PLD UIS
          </a>
        </div>
      </div>

      <!-- RIGHT: Main Detail -->
      <div class="col-lg-8 order-1 order-lg-2" data-aos="fade-left">
        <div class="ld-content-card">
          <h2 class="fw-bold mb-3" style="color: #173B65;">{{ $magang->judul_utama ?: 'Layanan Pendampingan Magang dan KPM' }}</h2>
          <div class="divider-line mb-4"></div>

          {{-- Foto Utama / Thumbnail --}}
          @if(!empty($magang->image))
            <div class="mb-4 rounded-4 overflow-hidden border shadow-sm" style="background: #EAF2FA;">
              <img src="{{ asset($magang->image) }}"
                   alt="{{ $magang->judul_utama }}"
                   class="w-100"
                   style="max-height: 430px; object-fit: cover; cursor: zoom-in;"
                   onclick="openMagangLightbox('{{ asset($magang->image) }}', '{{ addslashes($magang->judul_utama) }}')">
            </div>
          @endif

          {{-- Pengantar --}}
          @if(!empty($magang->deskripsi_pengantar))
            <div class="fs-6 mb-4" style="color: #263238; line-height: 1.85; text-align: justify;">
              {!! $magang->deskripsi_pengantar !!}
            </div>
          @endif

          {{-- Konten Lengkap Prinsip Layanan --}}
          @if(!empty($magang->konten_lengkap))
            <div class="p-4 rounded-4 mb-4" style="background: #F8FBFF; border: 1px solid #DCE8F5; color: #263238; line-height: 1.85;">
              {!! $magang->konten_lengkap !!}
            </div>
          @endif

          {{-- Galeri Dokumentasi --}}
          @if(is_array($magang->galeri_images) && count($magang->galeri_images) > 0)
            <div class="mt-4 pt-4 border-top">
              <h5 class="fw-bold mb-3" style="color: #173B65;">
                <i class="bi bi-images me-2" style="color: #168C83;"></i>Galeri Dokumentasi Magang &amp; KPM
              </h5>
              <div class="row g-3">
                @foreach($magang->galeri_images as $idx => $gImg)
                  <div class="col-6 col-md-4">
                    <div class="rounded-3 overflow-hidden border shadow-sm" style="height: 150px; background: #EAF2FA; cursor: zoom-in;"
                         onclick="openMagangLightbox('{{ asset($gImg) }}', '{{ addslashes($magang->judul_utama) }} — Foto {{ $idx + 1 }}')">
                      <img src="{{ asset($gImg) }}"
                           alt="{{ $magang->judul_utama }} - Foto {{ $idx + 1 }}"
                           class="w-100 h-100"
                           style="object-fit: cover;">
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          @endif

        </div>
      </div>

    </div>
  </div>
</section>

<!-- Lightbox Modal -->
<div class="modal fade" id="magangLightboxModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 bg-transparent">
      <div class="modal-header border-0 pb-1 justify-content-end">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-0 text-center">
        <img id="magangLightboxImg" src="" alt="" class="img-fluid rounded-3 shadow-lg" style="max-height: 80vh; object-fit: contain;">
        <p id="magangLightboxCaption" class="text-white small mt-2 mb-0 fw-semibold"></p>
      </div>
    </div>
  </div>
</div>

<script>
  function openMagangLightbox(src, caption) {
    document.getElementById('magangLightboxImg').src = src;
    document.getElementById('magangLightboxCaption').textContent = caption || '';
    const modal = new bootstrap.Modal(document.getElementById('magangLightboxModal'));
    modal.show();
  }
</script>

@endsection
