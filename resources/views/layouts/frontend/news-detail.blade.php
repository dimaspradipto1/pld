@extends('layouts.frontend.template')
@php
  $cleanTitle = trim(strip_tags($news->title));
  $cleanDesc = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($news->description ?: $news->content)))), 160);
  $newsThumbUrl = !empty($news->thumbnail) ? asset('storage/' . $news->thumbnail) : asset('assets/img/logouis.png');
  if (app()->environment('production') || str_starts_with(url()->current(), 'https://')) {
      $newsThumbUrl = str_replace('http://', 'https://', $newsThumbUrl);
  }
@endphp

@section('title', $cleanTitle . ' — PLD UIS')
@section('meta_description', $cleanDesc)
@section('meta_keywords', 'berita pld, pld uis, mahasiswa disabilitas, ' . ($news->category ?? 'informasi kampus'))
@section('meta_author', $news->user?->name ?? 'Admin PLD UIS')

{{-- Open Graph & Social Share Preview Meta Data --}}
@section('og_type', 'article')
@section('og_title', $cleanTitle)
@section('og_description', $cleanDesc)
@section('og_image', $newsThumbUrl)

@push('extra_meta')
  <meta property="article:published_time" content="{{ $news->created_at->toIso8601String() }}">
  <meta property="article:modified_time" content="{{ $news->updated_at->toIso8601String() }}">
  <meta property="article:author" content="{{ $news->user?->name ?? 'Admin PLD UIS' }}">
  <meta property="article:section" content="{{ $news->category ?? 'Berita' }}">
@endpush


@section('content')

<!-- ═══════════════════════════════════════════════
     HERO / TITLE BANNER
═══════════════════════════════════════════════ -->
<div class="article-hero">
  <div class="container">
    <div data-aos="fade-up">
      <div class="breadcrumb-custom mb-2">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-fill me-1"></i>Beranda</a>
        <span>/</span>
        <a href="{{ route('homepage.news') }}">Informasi</a>
        <span>/</span>
        <span class="active">{{ Str::limit($news->title, 35) }}</span>
      </div>
      <h1 class="article-title-main">{{ $news->title }}</h1>
      <div class="d-flex flex-wrap align-items-center gap-3 text-white-50 small mt-2">
        <span><i class="bi bi-tag-fill me-1" style="color:var(--pld-orange);"></i> {{ $news->category ?? 'Berita' }}</span>
        <span>•</span>
        <span><i class="bi bi-calendar3 me-1" style="color:var(--pld-orange);"></i> {{ $news->created_at->translatedFormat('d F Y') }}</span>
        <span>•</span>
        <span><i class="bi bi-person me-1" style="color:var(--pld-orange);"></i> {{ $news->user?->name ?? 'Redaksi PLD UIS' }}</span>
      </div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════
     ARTICLE CONTENT & GALLERY
═══════════════════════════════════════════════ -->
<section class="section-bg-sand py-5">
  <div class="container">
    <div class="row g-5">

      <!-- Kolom Konten Berita -->
      <div class="col-lg-8" data-aos="fade-right">
        <div class="article-main-card">

          {{-- Thumbnail Utama --}}
          @if($news->thumbnail)
            <img src="{{ asset('storage/' . $news->thumbnail) }}" alt="{{ $news->title }}" class="article-main-thumb">
          @endif

          {{-- Isi Berita --}}
          <div class="article-typography">
            {!! $news->content !!}
          </div>

          {{-- DOKUMENTASI GALERI FOTO BERITA (JIKA ADA) --}}
          @if(!empty($news->gallery) && is_array($news->gallery) && count($news->gallery) > 0)
            @php
              $photoCount = count($news->gallery);
              $gridClass = $photoCount === 1 ? 'gallery-grid-1' : ($photoCount === 2 ? 'gallery-grid-2' : 'gallery-grid-3');
            @endphp
            <div class="gallery-section-box">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold mb-0 text-dark">
                  <i class="bi bi-images me-2" style="color:var(--pld-purple);"></i>Dokumentasi Foto Kegiatan ({{ $photoCount }} Foto)
                </h5>
                <span class="badge" style="background: var(--pld-orange); color:#ffffff;">Galeri Foto</span>
              </div>
              <p class="text-muted small mb-3">Klik gambar untuk melihat tampilan resolusi penuh.</p>

              <div class="gallery-grid-dynamic {{ $gridClass }}">
                @foreach($news->gallery as $gIndex => $photoPath)
                  <div class="gallery-item-wrap" onclick="showImageModal('{{ asset('storage/' . $photoPath) }}')">
                    <img src="{{ asset('storage/' . $photoPath) }}" alt="Foto Dokumentasi #{{ $gIndex + 1 }}">
                    <div class="gallery-item-overlay">
                      <i class="bi bi-zoom-in"></i>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          @endif

          {{-- Author Card --}}
          <div class="author-box">
            <div class="author-avatar">{{ strtoupper(substr($news->user?->name ?? 'A', 0, 1)) }}</div>
            <div>
              <div class="small text-muted">Diterbitkan oleh:</div>
              <div class="fw-bold text-dark">{{ $news->user?->name ?? 'Redaksi PLD UIS' }}</div>
              <div class="small text-muted">Pelayanan Disabilitas — Universitas Ibnu Sina</div>
            </div>
          </div>

          {{-- Share & Back --}}
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-4 mt-4 border-top">
            <a href="{{ route('homepage.news') }}" class="btn-outline-pld" style="font-size:13px; padding:8px 18px;">
              <i class="bi bi-arrow-left"></i> Kembali ke Daftar Berita
            </a>
            <div class="d-flex align-items-center gap-2">
              <span class="small fw-semibold text-muted me-1">Bagikan:</span>
              <a href="https://api.whatsapp.com/send?text={{ urlencode($news->title . "\n\n" . url()->current()) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-success rounded-circle" style="width:34px;height:34px;display:flex;align-items:center;justify-content:center;" title="Bagikan ke WhatsApp">
                <i class="bi bi-whatsapp"></i>
              </a>
              <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm rounded-circle text-white" style="width:34px;height:34px;display:flex;align-items:center;justify-content:center;background:#1877f2;border-color:#1877f2;" title="Bagikan ke Facebook">
                <i class="bi bi-facebook"></i>
              </a>
              <a href="https://twitter.com/intent/tweet?text={{ urlencode($news->title) }}&url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-dark rounded-circle" style="width:34px;height:34px;display:flex;align-items:center;justify-content:center;" title="Bagikan ke X / Twitter">
                <i class="bi bi-twitter-x"></i>
              </a>
              <a href="https://t.me/share/url?url={{ urlencode(url()->current()) }}&text={{ urlencode($news->title) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm rounded-circle text-white" style="width:34px;height:34px;display:flex;align-items:center;justify-content:center;background:#24A1DE;border-color:#24A1DE;" title="Bagikan ke Telegram">
                <i class="bi bi-telegram"></i>
              </a>
              <button onclick="copyCurrentUrl()" class="btn btn-sm btn-outline-secondary rounded-circle" style="width:34px;height:34px;display:flex;align-items:center;justify-content:center;" title="Salin Tautan">
                <i class="bi bi-link-45deg"></i>
              </button>
            </div>
          </div>

        </div>
      </div>

      <!-- Sidebar -->
      <div class="col-lg-4" data-aos="fade-left">

        {{-- Ringkasan --}}
        <div class="sidebar-box">
          <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-info-circle me-2" style="color:var(--pld-purple);"></i>Sekilas Berita</h5>
          <p class="text-muted small mb-0" style="line-height:1.7;">
            {{ $news->description ?? Str::limit(strip_tags($news->content), 180) }}
          </p>
        </div>

        {{-- Berita Terkait --}}
        @if(isset($relatedNews) && $relatedNews->count() > 0)
          <div class="sidebar-box">
            <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-newspaper me-2" style="color:var(--pld-orange);"></i>Berita Lainnya</h5>
            <div class="d-flex flex-column gap-3">
              @foreach($relatedNews as $related)
                <a href="{{ route('homepage.news.detail', $related->slug ?? $related->id) }}" class="d-flex gap-3 text-decoration-none text-dark group-hover">
                  @if($related->thumbnail)
                    <img src="{{ asset('storage/' . $related->thumbnail) }}" alt="{{ $related->title }}" class="related-thumb">
                  @else
                    <div class="related-thumb bg-light border d-flex align-items-center justify-content-center text-muted">
                      <i class="bi bi-image"></i>
                    </div>
                  @endif
                  <div>
                    <h6 class="fw-bold mb-1 small text-dark" style="line-height:1.4;">{{ Str::limit($related->title, 55) }}</h6>
                    <span class="text-muted" style="font-size:11px;"><i class="bi bi-calendar3 me-1"></i>{{ $related->created_at->format('d M Y') }}</span>
                  </div>
                </a>
              @endforeach
            </div>
          </div>
        @endif

        {{-- Widget Kategori Berita --}}
        <div class="sidebar-box">
          <h5 class="fw-bold mb-3 text-dark">
            <i class="bi bi-grid-fill me-2" style="color:var(--pld-purple);"></i>Kategori Berita
          </h5>
          <div class="category-widget-list">
            @php
              $allCategories = [
                'Berita'       => 'bi-newspaper',
                'Pengumuman'   => 'bi-megaphone',
                'Agenda'       => 'bi-calendar-event',
                'Intelek Tuli' => 'bi-lightbulb-fill',
              ];
              $counts = isset($categories) ? $categories->pluck('total', 'category')->toArray() : [];
              foreach (array_keys($counts) as $cName) {
                  if (!empty($cName) && !isset($allCategories[$cName])) {
                      $allCategories[$cName] = 'bi-bookmark-star';
                  }
              }
            @endphp

            @foreach($allCategories as $catName => $icon)
              @php $count = $counts[$catName] ?? 0; @endphp
              <a href="{{ route('homepage.news', ['category' => $catName]) }}" class="category-widget-link {{ ($news->category ?? '') === $catName ? 'active' : '' }}">
                <div class="d-flex align-items-center gap-2">
                  <i class="bi {{ $icon }} cat-icon"></i>
                  <span>{{ $catName }}</span>
                </div>
                <span class="cat-count-badge">{{ $count }}</span>
              </a>
            @endforeach
          </div>
        </div>

        {{-- Banner PMB Mini --}}
        <div class="sidebar-box text-white" style="background: var(--obsidian-dark); border: 2px solid var(--pld-purple);">
          <span class="badge mb-2" style="background: #F2C14E; color:#173B65; font-weight:800;">PMB 2026/2027</span>
          <h5 class="fw-bold text-white mb-2" style="color: #FFFFFF !important;">Ingin Kuliah di PLD UIS?</h5>
          <p class="small mb-3" style="color: rgba(255, 255, 255, 0.9) !important;">Tersedia layanan pendampingan dan akomodasi inklusif di seluruh Program Studi Universitas Ibnu Sina.</p>
          <a href="{{ route('homepage.kontak') }}" class="btn-primary-hero w-100 justify-content-center" style="font-size:13px; padding:9px 14px;">
            Daftar Sekarang <i class="bi bi-arrow-right"></i>
          </a>
        </div>

      </div>

    </div>
  </div>
</section>

<!-- Modal Lightbox Galeri Foto -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-transparent border-0">
      <div class="modal-body p-0 text-center position-relative">
        <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
        <img id="modalImg" src="" class="img-fluid rounded shadow-lg" style="max-height:85vh; object-fit:contain;">
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
  function showImageModal(src) {
    document.getElementById('modalImg').src = src;
    var myModal = new bootstrap.Modal(document.getElementById('imageModal'));
    myModal.show();
  }

  function copyCurrentUrl() {
    navigator.clipboard.writeText(window.location.href);
    alert('Tautan berita berhasil disalin ke clipboard!');
  }

  /* Susun Otomatis Gambar di Dalam Teks Artikel Menjadi Grid Rapi */
  document.addEventListener('DOMContentLoaded', function() {
    const typography = document.querySelector('.article-typography');
    if (!typography) return;

    const children = Array.from(typography.children);
    let currentGroup = [];

    function processGroup(group) {
      if (group.length === 0) return;

      let imgs = [];
      group.forEach(el => {
        if (el.tagName === 'IMG') {
          imgs.push(el);
        } else {
          imgs.push(...el.querySelectorAll('img'));
        }
      });

      if (imgs.length === 0) return;

      if (imgs.length === 1) {
        // 1 Gambar: Tampil Penuh (100% Full Width)
        const wrap = document.createElement('div');
        wrap.className = 'content-image-single';
        const singleImg = document.createElement('img');
        singleImg.src = imgs[0].src;
        singleImg.alt = imgs[0].alt || 'Gambar Berita';
        singleImg.setAttribute('onclick', `showImageModal('${imgs[0].src}')`);
        singleImg.style.cursor = 'zoom-in';
        wrap.appendChild(singleImg);
        group[0].replaceWith(wrap);
        for (let i = 1; i < group.length; i++) group[i].remove();
        return;
      }

      // Jika 2 gambar = 2 kolom (50% - 50%)
      // Jika 3 gambar = 3 kolom (kiri, tengah, kanan)
      // Jika 4+ gambar = grid 3 kolom per baris
      const colCount = Math.min(imgs.length, 3);
      const grid = document.createElement('div');
      grid.className = `content-image-grid content-image-grid-${colCount}`;

      imgs.forEach((img, idx) => {
        const item = document.createElement('div');
        item.className = 'content-image-item';
        const newImg = document.createElement('img');
        newImg.src = img.src;
        newImg.alt = img.alt || `Gambar Dokumentasi ${idx + 1}`;
        newImg.setAttribute('onclick', `showImageModal('${img.src}')`);
        item.appendChild(newImg);
        grid.appendChild(item);
      });

      group[0].replaceWith(grid);
      for (let i = 1; i < group.length; i++) {
        group[i].remove();
      }
    }

    children.forEach(el => {
      // Cek apakah elemen hanya berupa gambar atau paragraf kosong yang berisi gambar
      const hasImg = el.querySelector('img') || el.tagName === 'IMG';
      const textOnly = el.textContent.replace(/\u00a0/g, ' ').trim();

      if (hasImg && textOnly === '') {
        currentGroup.push(el);
      } else {
        processGroup(currentGroup);
        currentGroup = [];
      }
    });

    processGroup(currentGroup);
  });
</script>
@endpush
