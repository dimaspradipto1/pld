@extends('layouts.frontend.template')

@section('title', $layanan->judul . ' — Pusat Layanan Disabilitas (PLD UIS)')
@section('meta_description', \Illuminate\Support\Str::limit(trim(strip_tags(html_entity_decode($layanan->deskripsi ?? ''))), 160))
@section('meta_keywords', 'pld uis, ' . strtolower($layanan->judul) . ', layanan pendidikan inklusif')

@section('content')
@php
  $rincianItems = $layanan->rincian
    ? array_filter(array_map('trim', explode("\n", $layanan->rincian)))
    : [];
@endphp

<!-- ═══════════════════════════════════════════════
     HERO BANNER
═══════════════════════════════════════════════ -->
<div class="layanan-hero">
  <div class="container">
    <div data-aos="fade-up">
      <h1 class="layanan-hero-title">{{ $layanan->judul }}</h1>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-fill me-1"></i>Beranda</a>
        <span>/</span>
        <a href="{{ route('homepage.layanan') }}">Layanan Pendidikan Inklusif</a>
        <span>/</span>
        <span class="active">{{ \Illuminate\Support\Str::limit($layanan->judul, 40) }}</span>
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
            <i class="bi bi-grid-fill me-2" style="color: #168C83;"></i>Layanan Pendidikan Inklusif
          </div>
          <ul class="ld-sidebar-list">
            @foreach($layanans as $item)
              <li>
                <a href="{{ route('homepage.layanan.detail', $item->id) }}"
                   class="ld-sidebar-link {{ $item->id === $layanan->id ? 'active' : '' }}">
                  <i class="bi {{ $item->icon ?: 'bi-person-raised-hand' }}"></i>
                  <span>{{ $item->judul }}</span>
                </a>
              </li>
            @endforeach
          </ul>
        </div>

        <div class="p-4 rounded-4 shadow-sm" style="background: #173B65; color: #FFFFFF;">
          <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-headset fs-4" style="color: #F2C14E;"></i>
            <h6 class="fw-bold mb-0" style="color: #FFFFFF;">Butuh Layanan Ini?</h6>
          </div>
          <p class="small mb-3" style="color: #EAF2FA; line-height: 1.6;">
            Ajukan permohonan layanan atau konsultasikan kebutuhan akomodasi Anda bersama tim PLD UIS (Gedung C Lantai 2, 14.00 – 20.00 WIB).
          </p>
          <a href="{{ route('homepage.kontak') }}" class="btn btn-sm fw-semibold w-100 rounded-pill py-2"
             style="background: #F2C14E; color: #173B65;">
            <i class="bi bi-envelope-paper-fill me-1"></i> Ajukan Permohonan Layanan
          </a>
        </div>
      </div>

      <!-- RIGHT: Main Detail -->
      <div class="col-lg-8 order-1 order-lg-2" data-aos="fade-left">
        <div class="ld-content-card">
          @if($layanan->dasar_hukum)
            <span class="ld-badge"><i class="bi bi-award-fill me-1"></i> {{ $layanan->dasar_hukum }}</span>
          @endif

          <h2 class="fw-bold mb-3" style="color: #173B65;">{{ $layanan->judul }}</h2>
          <div class="divider-line mb-4"></div>

          {{-- Thumbnail / Foto Utama --}}
          @if(!empty($layanan->image))
            <div class="mb-4 rounded-4 overflow-hidden border shadow-sm" style="background: #EAF2FA;">
              <img src="{{ asset($layanan->image) }}"
                   alt="{{ $layanan->judul }}"
                   class="w-100"
                   style="max-height: 430px; object-fit: cover; cursor: zoom-in;"
                   onclick="openLayananLightbox('{{ asset($layanan->image) }}', '{{ addslashes($layanan->judul) }}')">
            </div>
          @endif

          {{-- Deskripsi --}}
          <div class="fs-6 mb-4" style="color: #263238; line-height: 1.85; text-align: justify;">
            {!! $layanan->deskripsi !!}
          </div>

          {{-- Rincian & Pedoman Layanan --}}
          @if(!empty($layanan->rincian))
            <h4 class="fw-bold mb-3 mt-4" style="color: #173B65;">
              <i class="bi bi-list-check me-2" style="color: #168C83;"></i>Rincian &amp; Pedoman Layanan
            </h4>
            @if(str_contains($layanan->rincian, '<') && str_contains($layanan->rincian, '>'))
              <div class="p-4 rounded-4 mb-4" style="background: #F8FBFF; border: 1px solid #DCE8F5; color: #263238; line-height: 1.8;">
                {!! $layanan->rincian !!}
              </div>
            @else
              <div class="row g-3 mb-4">
                @foreach($rincianItems as $item)
                  <div class="col-12">
                    <div class="p-3 rounded-3" style="background: #F8FBFF; border: 1px solid #DCE8F5; display: flex; align-items: flex-start; gap: 12px;">
                      <i class="bi bi-check2-circle fs-5" style="color: #168C83; margin-top: -2px;"></i>
                      <span class="fw-medium text-dark">{!! strip_tags($item) !!}</span>
                    </div>
                  </div>
                @endforeach
              </div>
            @endif
          @endif

          {{-- Galeri Foto Layanan --}}
          @if(is_array($layanan->galeri_images) && count($layanan->galeri_images) > 0)
            <div class="mt-4 pt-4 border-top">
              <h5 class="fw-bold mb-3" style="color: #173B65;">
                <i class="bi bi-images me-2" style="color: #168C83;"></i>Galeri Dokumentasi Layanan
              </h5>
              <div class="row g-3">
                @foreach($layanan->galeri_images as $idx => $gImg)
                  <div class="col-6 col-md-4">
                    <div class="rounded-3 overflow-hidden border shadow-sm" style="height: 150px; background: #EAF2FA; cursor: zoom-in;"
                         onclick="openLayananLightbox('{{ asset($gImg) }}', '{{ addslashes($layanan->judul) }} — Foto {{ $idx + 1 }}')">
                      <img src="{{ asset($gImg) }}"
                           alt="{{ $layanan->judul }} - Foto {{ $idx + 1 }}"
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
<div class="modal fade" id="layananLightboxModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 bg-transparent">
      <div class="modal-header border-0 pb-1 justify-content-end">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-0 text-center">
        <img id="layananLightboxImg" src="" alt="" class="img-fluid rounded-3 shadow-lg" style="max-height: 80vh; object-fit: contain;">
        <p id="layananLightboxCaption" class="text-white small mt-2 mb-0 fw-semibold"></p>
      </div>
    </div>
  </div>
</div>

<script>
  function openLayananLightbox(src, caption) {
    document.getElementById('layananLightboxImg').src = src;
    document.getElementById('layananLightboxCaption').textContent = caption || '';
    const modal = new bootstrap.Modal(document.getElementById('layananLightboxModal'));
    modal.show();
  }
</script>

@endsection
