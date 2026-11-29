@extends('layouts.frontend.template')

@section('title', $sarana->nama . ' — Fasilitas PLD UIS')
@section('meta_description', \Illuminate\Support\Str::limit(trim(strip_tags(html_entity_decode($sarana->deskripsi ?? ''))), 160))
@section('meta_keywords', 'fasilitas pld uis, ' . strtolower($sarana->nama) . ', aksesibilitas kampus')

@section('content')

<!-- ═══════════════════════════════════════════════
     HERO BANNER
═══════════════════════════════════════════════ -->
<div class="layanan-hero">
  <div class="container">
    <div data-aos="fade-up">
      <h1 class="layanan-hero-title">{{ $sarana->nama }}</h1>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-fill me-1"></i>Beranda</a>
        <span>/</span>
        <a href="{{ route('homepage.fasilitas') }}">Fasilitas</a>
        <span>/</span>
        <span class="active">{{ \Illuminate\Support\Str::limit($sarana->nama, 40) }}</span>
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
            <i class="bi bi-universal-access-circle me-2" style="color: #168C83;"></i>Fasilitas Lainnya
          </div>
          <ul class="ld-sidebar-list">
            @foreach($saranas as $item)
              <li>
                <a href="{{ route('homepage.fasilitas.detail', $item->id) }}"
                   class="ld-sidebar-link {{ $item->id === $sarana->id ? 'active' : '' }}">
                  <i class="bi {{ $item->icon ?: 'bi-universal-access-circle' }}"></i>
                  <span>{{ $item->nama }}</span>
                </a>
              </li>
            @endforeach
          </ul>
        </div>

        <div class="p-4 rounded-4 shadow-sm" style="background: #173B65; color: #FFFFFF;">
          <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-headset fs-4" style="color: #F2C14E;"></i>
            <h6 class="fw-bold mb-0" style="color: #FFFFFF;">Butuh Menggunakan Fasilitas Ini?</h6>
          </div>
          <p class="small mb-3" style="color: #EAF2FA; line-height: 1.6;">
            Ajukan permohonan pemanfaatan fasilitas atau konsultasikan kebutuhan aksesibilitas Anda bersama tim PLD UIS.
          </p>
          <a href="{{ route('homepage.kontak') }}" class="btn btn-sm fw-semibold w-100 rounded-pill py-2"
             style="background: #F2C14E; color: #173B65;">
            <i class="bi bi-envelope-paper-fill me-1"></i> Ajukan Layanan / Kontak PLD
          </a>
        </div>
      </div>

      <!-- RIGHT: Main Detail -->
      <div class="col-lg-8 order-1 order-lg-2" data-aos="fade-left">
        <div class="ld-content-card">
          <div class="d-flex align-items-center gap-3 mb-3">
            <div style="width: 52px; height: 52px; border-radius: 14px; background: #EAF2FA; color: #168C83; border: 1px solid #D5E4F3; display: flex; align-items: center; justify-content: center; font-size: 24px; flex-shrink: 0;">
              <i class="bi {{ $sarana->icon ?: 'bi-universal-access-circle' }}"></i>
            </div>
            <div>
              <span class="badge rounded-pill mb-1" style="background: #EAF2FA; color: #173B65; font-weight: 600;">
                <i class="bi bi-universal-access-circle me-1" style="color: #168C83;"></i> Sarana &amp; Aksesibilitas PLD UIS
              </span>
              <h2 class="fw-bold mb-0" style="color: #173B65; font-size: 1.65rem;">{{ $sarana->nama }}</h2>
            </div>
          </div>

          <div class="divider-line mb-4"></div>

          {{-- Foto Utama --}}
          @if($sarana->image)
            <div class="mb-4 rounded-4 overflow-hidden border shadow-sm position-relative" style="background: #EAF2FA;">
              <img src="{{ asset($sarana->image) }}"
                   alt="{{ $sarana->nama }}"
                   class="w-100"
                   style="max-height: 440px; object-fit: cover; cursor: zoom-in;"
                   onclick="openFacilityLightbox('{{ asset($sarana->image) }}', '{{ addslashes($sarana->nama) }}')">
            </div>
          @endif

          {{-- Deskripsi Lengkap --}}
          <div class="fs-6 mb-4" style="color: #263238; line-height: 1.85; text-align: justify;">
            @if(!empty($sarana->deskripsi))
              {!! $sarana->deskripsi !!}
            @else
              <p class="text-muted mb-0">
                Fasilitas ramah disabilitas yang disediakan Pusat Layanan Disabilitas Universitas Ibnu Sina untuk mendukung aksesibilitas dan kenyamanan belajar mahasiswa.
              </p>
            @endif
          </div>

          {{-- Galeri Foto Tambahan --}}
          @if(is_array($sarana->galeri_images) && count($sarana->galeri_images) > 0)
            <div class="mt-4 pt-4 border-top">
              <h5 class="fw-bold mb-3" style="color: #173B65;">
                <i class="bi bi-images me-2" style="color: #168C83;"></i>Galeri Foto Fasilitas
              </h5>
              <div class="row g-3">
                @foreach($sarana->galeri_images as $idx => $gImg)
                  <div class="col-6 col-md-4">
                    <div class="rounded-3 overflow-hidden border shadow-sm" style="height: 150px; background: #EAF2FA; cursor: zoom-in;"
                         onclick="openFacilityLightbox('{{ asset($gImg) }}', '{{ addslashes($sarana->nama) }} — Foto {{ $idx + 1 }}')">
                      <img src="{{ asset($gImg) }}"
                           alt="{{ $sarana->nama }} - Foto {{ $idx + 1 }}"
                           class="w-100 h-100"
                           style="object-fit: cover; transition: transform .3s ease;">
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          @endif

          {{-- Tombol Kembali --}}
          <div class="mt-4 pt-4 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
            <a href="{{ route('homepage.fasilitas') }}" class="btn btn-outline-secondary rounded-pill px-4">
              <i class="bi bi-arrow-left me-1"></i> Semua Fasilitas
            </a>
            <a href="{{ route('homepage.kontak') }}" class="btn rounded-pill px-4 fw-semibold"
               style="background: #173B65; color: #FFFFFF;">
              <i class="bi bi-chat-dots-fill me-1"></i> Tanya Tentang Fasilitas Ini
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Lightbox Modal -->
<div class="modal fade" id="facilityLightboxModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 bg-transparent">
      <div class="modal-header border-0 pb-1 justify-content-end">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-0 text-center">
        <img id="facilityLightboxImg" src="" alt="" class="img-fluid rounded-3 shadow-lg" style="max-height: 80vh; object-fit: contain;">
        <p id="facilityLightboxCaption" class="text-white small mt-2 mb-0 fw-semibold"></p>
      </div>
    </div>
  </div>
</div>

<script>
  function openFacilityLightbox(src, caption) {
    document.getElementById('facilityLightboxImg').src = src;
    document.getElementById('facilityLightboxCaption').textContent = caption || '';
    const modal = new bootstrap.Modal(document.getElementById('facilityLightboxModal'));
    modal.show();
  }
</script>

@endsection
