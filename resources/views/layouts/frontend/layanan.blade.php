@extends('layouts.frontend.template')

@section('title', 'Layanan Pendamping dan Konseling — Pusat Layanan Disabilitas (PLD UIS)')
@section('meta_description', 'Layanan pendampingan akademik, konseling psikologis, akomodasi ujian, dan juru bahasa isyarat Pusat Layanan Disabilitas Universitas Ibnu Sina.')
@section('meta_keywords', 'layanan pendamping pld, konseling disabilitas uis, juru bahasa isyarat batam, kampus inklusif')


@section('content')

<!-- ═══════════════════════════════════════════════
     HERO BANNER
═══════════════════════════════════════════════ -->
<div class="layanan-hero">
  <div class="container">
    <div data-aos="fade-up">
      <h1 class="layanan-hero-title">
        Layanan Pendamping &amp; <em>Konseling</em>
      </h1>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-fill me-1"></i>Beranda</a>
        <span>/</span>
        <a href="{{ route('homepage.layanan') }}">Layanan</a>
        <span>/</span>
        <span class="active">Layanan Pendamping &amp; Konseling</span>
      </div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════
     LAYANAN LIST
═══════════════════════════════════════════════ -->
<section class="section-bg-white">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-label mx-auto">Pusat Layanan Disabilitas</div>
      <h2 class="section-title">Akomodasi &amp; <em>Dukungan Inklusif</em></h2>
      <div class="divider-line centered"></div>
      <p class="section-desc mx-auto">
        Menyediakan ekosistem pendampingan terpadu untuk memastikan seluruh mahasiswa disabilitas mendapatkan hak pendidikan tinggi secara optimal, nyaman, dan berkeadilan.
      </p>
    </div>

    <div class="row g-4">
      @forelse($layanans as $layanan)
        @php
          $rincianItems = $layanan->rincian
            ? array_filter(array_map('trim', explode("\n", $layanan->rincian)))
            : [];
        @endphp
        <div class="col-lg-6" data-aos="fade-up">
          <div class="layanan-card-box">
            <div>
              @if(!empty($layanan->image))
                <div class="mb-3 rounded-3 overflow-hidden" style="height: 185px; background: #EAF2FA;">
                  <img src="{{ asset($layanan->image) }}" alt="{{ $layanan->judul }}" class="w-100 h-100" style="object-fit: cover;">
                </div>
              @endif
              <div class="layanan-card-head">
                <div class="layanan-card-icon"><i class="bi {{ $layanan->icon }}"></i></div>
                <div>
                  <h3 class="layanan-card-title">{{ $layanan->judul }}</h3>
                  @if($layanan->dasar_hukum)
                    <span class="layanan-card-badge">{{ $layanan->dasar_hukum }}</span>
                  @endif
                </div>
              </div>
              <div class="layanan-card-desc mb-3" style="line-height: 1.65; text-align: left;">
                {!! $layanan->deskripsi !!}
              </div>
              @if(!empty($layanan->rincian))
                @if(str_contains($layanan->rincian, '<') && str_contains($layanan->rincian, '>'))
                  <div class="layanan-rich-rincian small mb-3">
                    {!! $layanan->rincian !!}
                  </div>
                @else
                  <ul class="layanan-card-list">
                    @foreach(array_slice($rincianItems, 0, 4) as $item)
                      <li><i class="bi bi-check-circle-fill"></i> {!! strip_tags($item) !!}</li>
                    @endforeach
                  </ul>
                @endif
              @endif
            </div>
            <div class="d-flex gap-2 flex-wrap">
              @if($layanan->link)
                <a href="{{ $layanan->link }}" target="_blank" rel="noopener noreferrer" class="layanan-detail-btn" style="background:var(--pld-purple); color:#fff; border-color:var(--pld-purple);">
                  Website Prodi <i class="bi bi-box-arrow-up-right ms-1"></i>
                </a>
              @endif
              <a href="{{ route('homepage.layanan.detail', $layanan->id) }}" class="layanan-detail-btn">
                Lihat Detail <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12 text-center py-5">
          <p class="text-muted">Belum ada data program studi atau fasilitas.</p>
        </div>
      @endforelse
    </div>
    <!-- Banner Unduh Buku Panduan Resmi -->
    <div class="mt-5 p-4 p-md-5 rounded-4 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3"
         style="background: linear-gradient(135deg, #173B65 0%, #2563A6 100%); color: #FFFFFF;" data-aos="fade-up">
      <div>
        <span class="badge rounded-pill mb-2" style="background: rgba(242,193,78,0.2); color: #F2C14E; border: 1px solid rgba(242,193,78,0.45);">
          <i class="bi bi-file-earmark-pdf-fill me-1"></i> SK Rektor No. 967/UIS.R/SK/X/2025
        </span>
        <h4 class="fw-bold mb-1" style="color: #FFFFFF;">Buku Panduan Disabilitas PLD Universitas Ibnu Sina 2025</h4>
        <p class="mb-0" style="color: #EAF2FA; font-size: 14.5px;">
          Pelajari prosedur lengkap PMB Jalur Disabilitas, Orientasi Prakuliah, Pedoman Kelas Inklusif, Magang/KPM, hingga Wisuda. Layanan tatap muka di <strong>Gedung C Lantai 2 (14.00 – 20.00 WIB)</strong>.
        </p>
      </div>
      @php
        $aboutPanduan = \App\Models\About::first();
        $layananPanduanUrl = $aboutPanduan?->panduan_url ?: asset('assets/docs/PANDUAN-DISABILITAS-UIS-2025.pdf');
        $layananPanduanLabel = $aboutPanduan?->label_tombol_panduan ?: 'Unduh Panduan (PDF)';
      @endphp
      <div class="flex-shrink-0 d-flex flex-wrap gap-2">
        <a href="{{ $layananPanduanUrl }}" target="_blank" rel="noopener noreferrer"
           class="btn fw-semibold px-4 py-2 rounded-pill"
           style="background: #F2C14E; color: #173B65; border: none;">
          <i class="bi bi-download me-1"></i> {{ $layananPanduanLabel }}
        </a>
        <a href="{{ route('homepage.kontak') }}" class="btn fw-semibold px-4 py-2 rounded-pill"
           style="background: rgba(255,255,255,0.14); color: #FFFFFF; border: 1px solid rgba(255,255,255,0.35);">
          <i class="bi bi-send-fill me-1"></i> Ajukan Layanan
        </a>
      </div>
    </div>
  </div>
</section>

@endsection
