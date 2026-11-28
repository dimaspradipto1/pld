@extends('layouts.frontend.template')

@section('title', 'Struktur Organisasi — Pusat Layanan Disabilitas (PLD UIS)')
@section('meta_description', 'Susunan kepengurusan, divisi pendampingan akademik, konseling, dan tata kelola Pusat Layanan Disabilitas (PLD) Universitas Ibnu Sina.')
@section('meta_keywords', 'struktur organisasi pld, pimpinan pld uis, divisi pendampingan disabilitas, manajemen pld uis')


@section('content')

<!-- ═══════════════════════════════════════════════
     HERO BANNER
═══════════════════════════════════════════════ -->
<div class="about-hero">
  <div class="container">
    <div data-aos="fade-up">
      <h1 class="about-hero-title">
        Struktur <em>Organisasi</em>
      </h1>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-fill me-1"></i>Beranda</a>
        <span>/</span>
        <a href="{{ route('homepage.sejarah') }}">Profil</a>
        <span>/</span>
        <span class="active">Struktur Organisasi</span>
      </div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════
     STRUKTUR ORGANISASI SECTION
═══════════════════════════════════════════════ -->
@php
  $struktur = $struktur ?? \App\Models\StrukturOrganisasi::current();
@endphp
<section class="section-bg-sand">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-label mx-auto">Tata Kelola Pusat Layanan Disabilitas</div>
      <h2 class="section-title">{{ $struktur->judul ?: 'Bagan Kepemimpinan & Organisasi PLD UIS' }}</h2>
      <div class="divider-line centered"></div>
      <p class="section-desc mx-auto">
        {{ trim(strip_tags(html_entity_decode($struktur->deskripsi ?: 'Sinergi pimpinan PLD bersama koordinator layanan akademik, teknologi adaptif, konseling & advokasi, serta relawan mahasiswa (Inclusive Buddy) dalam tata kelola yang profesional dan akuntabel.'))) }}
      </p>
    </div>

    <div class="row justify-content-center" data-aos="zoom-in" data-aos-delay="100">
      <div class="col-lg-10">
        <div class="struktur-card text-center">
          @if(isset($struktur) && $struktur->url_struktur)
            <img
              src="{{ asset($struktur->url_struktur) }}"
              alt="Struktur Organisasi PLD"
              class="img-fluid rounded-4"
              style="max-width: 900px; width: 100%;"
            >
          @else
            <div class="py-5">
              <i class="bi bi-diagram-3 fs-1 text-muted d-block mb-3"></i>
              <h5 class="fw-bold">Bagan Struktur Organisasi</h5>
              <p class="text-muted small">Bagan susunan organisasi dapat diperbarui melalui panel administrator.</p>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
