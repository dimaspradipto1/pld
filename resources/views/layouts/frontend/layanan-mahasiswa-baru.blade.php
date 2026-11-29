@extends('layouts.frontend.template')

@section('title', ($maba->hero_judul ?: 'Layanan Mahasiswa Baru') . ' — Pusat Layanan Disabilitas (PLD UIS)')
@section('meta_description', \Illuminate\Support\Str::limit(trim(strip_tags(html_entity_decode($maba->deskripsi_pengantar ?? ''))), 160))
@section('meta_keywords', 'layanan mahasiswa baru disabilitas uis, pmb jalur disabilitas 2026/2027, pld universitas ibnu sina')

@section('content')

<!-- ═══════════════════════════════════════════════
     HERO BANNER
═══════════════════════════════════════════════ -->
<div class="layanan-hero">
  <div class="container">
    <div data-aos="fade-up">
      <h1 class="layanan-hero-title">
        {{ $maba->hero_judul ?: 'Layanan Mahasiswa Baru' }}
        @if(!empty($maba->hero_sorotan))
          <em>{{ $maba->hero_sorotan }}</em>
        @endif
      </h1>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-fill me-1"></i>Beranda</a>
        <span>/</span>
        <span>Layanan Inklusif</span>
        <span>/</span>
        <span class="active">Layanan Mahasiswa Baru</span>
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
              <a href="{{ route('homepage.layanan-maba') }}" class="ld-sidebar-link active">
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
              <a href="{{ route('homepage.layanan-magang') }}" class="ld-sidebar-link">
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

        <!-- CTA PMB & Pendampingan -->
        <div class="p-4 rounded-4 shadow-sm" style="background: #173B65; color: #FFFFFF;">
          <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-mortarboard-fill fs-4" style="color: #F2C14E;"></i>
            <h6 class="fw-bold mb-0" style="color: #FFFFFF;">Pendaftaran PMB Jalur Disabilitas</h6>
          </div>
          <p class="small mb-3" style="color: #EAF2FA; line-height: 1.6;">
            Butuh pendampingan pengisian formulir admisi daring atau pendamping tes seleksi? Tim PLD UIS siap mendampingi Anda langkah demi langkah.
          </p>
          <div class="d-grid gap-2">
            @if(!empty($maba->link_pmb))
              <a href="{{ $maba->link_pmb }}" target="_blank" rel="noopener noreferrer"
                 class="btn btn-sm fw-semibold rounded-pill py-2"
                 style="background: #F2C14E; color: #173B65;">
                <i class="bi bi-pencil-square me-1"></i> Portal PMB UIS
              </a>
            @endif
            <a href="{{ route('homepage.kontak') }}"
               class="btn btn-sm fw-semibold rounded-pill py-2"
               style="background: rgba(255,255,255,0.14); color: #FFFFFF; border: 1px solid rgba(255,255,255,0.35);">
              <i class="bi bi-headset me-1"></i> Ajukan Pendampingan PMB
            </a>
          </div>
        </div>
      </div>

      <!-- RIGHT: Main Detail -->
      <div class="col-lg-8 order-1 order-lg-2" data-aos="fade-left">
        <div class="ld-content-card">
          <h2 class="fw-bold mb-3" style="color: #173B65;">{{ $maba->judul_utama ?: 'Layanan Mahasiswa Baru' }}</h2>
          <div class="divider-line mb-4"></div>

          {{-- Foto Utama / Thumbnail --}}
          @if(!empty($maba->image))
            <div class="mb-4 rounded-4 overflow-hidden border shadow-sm" style="background: #EAF2FA;">
              <img src="{{ asset($maba->image) }}"
                   alt="{{ $maba->judul_utama }}"
                   class="w-100"
                   style="max-height: 430px; object-fit: cover; cursor: zoom-in;"
                   onclick="openMabaLightbox('{{ asset($maba->image) }}', '{{ addslashes($maba->judul_utama) }}')">
            </div>
          @endif

          {{-- Pengantar --}}
          @if(!empty($maba->deskripsi_pengantar))
            <div class="fs-6 mb-4" style="color: #263238; line-height: 1.85; text-align: justify;">
              {!! $maba->deskripsi_pengantar !!}
            </div>
          @endif

          {{-- Konten Lengkap Bentuk Layanan --}}
          @if(!empty($maba->konten_lengkap))
            <div class="p-4 rounded-4 mb-4" style="background: #F8FBFF; border: 1px solid #DCE8F5; color: #263238; line-height: 1.85;">
              {!! $maba->konten_lengkap !!}
            </div>
          @endif

          {{-- Galeri Dokumentasi --}}
          @if(is_array($maba->galeri_images) && count($maba->galeri_images) > 0)
            <div class="mt-4 pt-4 border-top">
              <h5 class="fw-bold mb-3" style="color: #173B65;">
                <i class="bi bi-images me-2" style="color: #168C83;"></i>Galeri Dokumentasi Layanan Mahasiswa Baru
              </h5>
              <div class="row g-3">
                @foreach($maba->galeri_images as $idx => $gImg)
                  <div class="col-6 col-md-4">
                    <div class="rounded-3 overflow-hidden border shadow-sm" style="height: 150px; background: #EAF2FA; cursor: zoom-in;"
                         onclick="openMabaLightbox('{{ asset($gImg) }}', '{{ addslashes($maba->judul_utama) }} — Foto {{ $idx + 1 }}')">
                      <img src="{{ asset($gImg) }}"
                           alt="{{ $maba->judul_utama }} - Foto {{ $idx + 1 }}"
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
<div class="modal fade" id="mabaLightboxModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 bg-transparent">
      <div class="modal-header border-0 pb-1 justify-content-end">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-0 text-center">
        <img id="mabaLightboxImg" src="" alt="" class="img-fluid rounded-3 shadow-lg" style="max-height: 80vh; object-fit: contain;">
        <p id="mabaLightboxCaption" class="text-white small mt-2 mb-0 fw-semibold"></p>
      </div>
    </div>
  </div>
</div>

<script>
  function openMabaLightbox(src, caption) {
    document.getElementById('mabaLightboxImg').src = src;
    document.getElementById('mabaLightboxCaption').textContent = caption || '';
    const modal = new bootstrap.Modal(document.getElementById('mabaLightboxModal'));
    modal.show();
  }
</script>

@endsection
