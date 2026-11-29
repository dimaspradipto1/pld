@extends('layouts.frontend.template')

@section('title', 'Fasilitas dan Aksesibilitas Kampus — Pusat Layanan Disabilitas (PLD UIS)')
@section('meta_description', 'Daftar fasilitas dan infrastruktur aksesibilitas kampus ramah disabilitas di Pusat Layanan Disabilitas Universitas Ibnu Sina.')
@section('meta_keywords', 'fasilitas pld uis, aksesibilitas kampus inklusif, resource center disabilitas, universitas ibnu sina')

@section('content')

<!-- ═══════════════════════════════════════════════
     HERO BANNER
═══════════════════════════════════════════════ -->
<div class="layanan-hero">
  <div class="container">
    <div data-aos="fade-up">
      <h1 class="layanan-hero-title">
        Fasilitas &amp; <em>Aksesibilitas Kampus</em>
      </h1>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-fill me-1"></i>Beranda</a>
        <span>/</span>
        <span class="active">Fasilitas</span>
      </div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════
     DAFTAR FASILITAS & AKSESIBILITAS
═══════════════════════════════════════════════ -->
<section class="section-bg-white py-5">
  <div class="container py-2">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-label mx-auto"><i class="bi bi-universal-access-circle"></i> Sarana &amp; Aksesibilitas</div>
      <h2 class="section-title">Fasilitas dan <em>Aksesibilitas Kampus</em></h2>
      <div class="divider-line centered"></div>
      <p class="section-desc mx-auto">
        Menunjang kemandirian mobilitas dan kenyamanan belajar mahasiswa melalui penyediaan infrastruktur fisik serta fasilitas teknologi asistif yang aksesibel.
      </p>
    </div>

    <div class="row g-4">
      @forelse($saranas as $index => $sarana)
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ 80 + (($index % 3) * 80) }}">
          <a href="{{ route('homepage.fasilitas.detail', $sarana->id) }}" class="text-decoration-none d-block h-100">
            <div class="fasilitas-box h-100 p-0 overflow-hidden d-flex flex-column" style="transition: transform .25s ease, box-shadow .25s ease;">
              @if($sarana->image)
                <div style="height: 205px; overflow: hidden; background: #EAF2FA; position: relative;">
                  <img src="{{ asset($sarana->image) }}"
                       alt="{{ $sarana->nama }}"
                       class="w-100 h-100"
                       style="object-fit: cover; transition: transform .35s ease;">
                  <div style="position: absolute; bottom: 12px; left: 14px; width: 42px; height: 42px; border-radius: 10px; background: rgba(255,255,255,0.95); color: #168C83; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(23,59,101,0.16); font-size: 20px;">
                    <i class="bi {{ $sarana->icon ?? 'bi-universal-access-circle' }}"></i>
                  </div>
                </div>
              @else
                <div style="height: 150px; background: linear-gradient(135deg, #EAF2FA 0%, #DCEAF8 100%); display: flex; align-items: center; justify-content: center; position: relative;">
                  <div style="width: 64px; height: 64px; border-radius: 16px; background: #FFFFFF; color: #168C83; border: 1px solid #D5E4F3; display: flex; align-items: center; justify-content: center; font-size: 30px; box-shadow: 0 6px 16px rgba(23,59,101,0.08);">
                    <i class="bi {{ $sarana->icon ?? 'bi-universal-access-circle' }}"></i>
                  </div>
                </div>
              @endif

              <div class="p-4 d-flex flex-column flex-grow-1">
                <h4 class="fw-bold mb-2" style="font-size: 18px; color: #173B65; line-height: 1.35;">
                  {{ $sarana->nama }}
                </h4>
                <p class="small mb-3 flex-grow-1" style="color: #64748B; line-height: 1.65;">
                  {{ \Illuminate\Support\Str::limit(trim(strip_tags(html_entity_decode($sarana->deskripsi ?? ''))), 135) ?: 'Fasilitas ramah disabilitas yang mendukung aksesibilitas dan kenyamanan proses belajar mahasiswa.' }}
                </p>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: #EDF2F7 !important;">
                  <span class="fw-semibold small" style="color: #2563A6;">
                    Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                  </span>
                  @if(is_array($sarana->galeri_images) && count($sarana->galeri_images) > 0)
                    <span class="badge rounded-pill" style="background: #EAF2FA; color: #173B65; font-weight: 600; font-size: 11px;">
                      <i class="bi bi-images me-1"></i>{{ count($sarana->galeri_images) + ($sarana->image ? 1 : 0) }} Foto
                    </span>
                  @endif
                </div>
              </div>
            </div>
          </a>
        </div>
      @empty
        <div class="col-12 text-center py-5">
          <div class="p-5 rounded-4" style="background: #EAF2FA;">
            <i class="bi bi-universal-access-circle fs-1 mb-2 d-block" style="color: #168C83;"></i>
            <p class="text-muted mb-0">Belum ada data fasilitas yang dipublikasikan.</p>
          </div>
        </div>
      @endforelse
    </div>

    <!-- CTA Bantuan -->
    <div class="mt-5 p-4 p-md-5 rounded-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3"
         style="background: linear-gradient(135deg, #173B65 0%, #2563A6 100%); color: #FFFFFF;" data-aos="fade-up">
      <div>
        <h4 class="fw-bold mb-1" style="color: #FFFFFF;">Membutuhkan Akses Fasilitas atau Pendampingan Khusus?</h4>
        <p class="mb-0" style="color: #EAF2FA; font-size: 14.5px;">
          Hubungi tim Pusat Layanan Disabilitas (PLD) Universitas Ibnu Sina untuk peminjaman perangkat asistif, akses ruang tenang, atau konsultasi.
        </p>
      </div>
      <div class="flex-shrink-0">
        <a href="{{ route('homepage.kontak') }}" class="btn fw-semibold px-4 py-2 rounded-pill"
           style="background: #F2C14E; color: #173B65; border: none;">
          <i class="bi bi-send-fill me-1"></i> Hubungi PLD UIS
        </a>
      </div>
    </div>
  </div>
</section>

@endsection
