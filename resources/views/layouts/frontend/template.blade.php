<!DOCTYPE html>
<html lang="id">
@php
  $cleanWa = '';
  if (!empty($contact->no_wa)) {
      $cleanWa = preg_replace('/[^0-9]/', '', $contact->no_wa);
      if (strpos($cleanWa, '08') === 0) {
          $cleanWa = '628' . substr($cleanWa, 2);
      }
  }
  $isHome = request()->routeIs('homepage') || request()->routeIs('homepage.galeri');
@endphp
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
  <title>@yield('title', 'PLD — Pusat Layanan Disabilitas UIS | Unggul & Inklusif')</title>
  <meta name="description" content="@yield('meta_description', 'Portal Resmi Pusat Layanan Disabilitas Universitas Ibnu Sina (PLD UIS) — Mewujudkan Kampus Inklusif, Ramah Disabilitas, Unggul & Berintegritas.')">
  <meta name="keywords" content="@yield('meta_keywords', 'pld uis, pusat layanan disabilitas, universitas ibnu sina, kampus inklusif, disabilitas batam, layanan disabilitas, beasiswa disabilitas')">
  <meta name="author" content="@yield('meta_author', 'Pusat Layanan Disabilitas UIS')">

  <!-- Open Graph / Facebook / WhatsApp / Telegram Preview -->
  <meta property="og:type" content="@yield('og_type', 'website')">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:title" content="@yield('og_title', View::yieldContent('title', 'PLD — Pusat Layanan Disabilitas UIS | Unggul & Inklusif'))">
  <meta property="og:description" content="@yield('og_description', View::yieldContent('meta_description', 'Portal Resmi Pusat Layanan Disabilitas Universitas Ibnu Sina (PLD UIS) — Mewujudkan Kampus Inklusif, Ramah Disabilitas, Unggul & Berintegritas.'))">
  <meta property="og:image" content="@yield('og_image', asset('assets/img/logouis.png'))">
  <meta property="og:image:secure_url" content="@yield('og_image', asset('assets/img/logouis.png'))">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:type" content="image/jpeg">
  <meta property="og:site_name" content="Pusat Layanan Disabilitas UIS">
  <meta property="og:locale" content="id_ID">
  @stack('extra_meta')

  <!-- Twitter / X Cards -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:url" content="{{ url()->current() }}">
  <meta name="twitter:title" content="@yield('og_title', View::yieldContent('title', 'PLD — Pusat Layanan Disabilitas UIS | Unggul & Inklusif'))">
  <meta name="twitter:description" content="@yield('og_description', View::yieldContent('meta_description', 'Portal Resmi Pusat Layanan Disabilitas Universitas Ibnu Sina (PLD UIS) — Mewujudkan Kampus Inklusif, Ramah Disabilitas, Unggul & Berintegritas.'))">
  <meta name="twitter:image" content="@yield('og_image', asset('assets/img/logouis.png'))">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('assets/img/logouis.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('assets/img/logouis.png') }}">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- AOS Animation CSS -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <!-- Swiper Slider CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

  <!-- Main Unified Frontend Style CSS -->
  <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}?v={{ filemtime(public_path('frontend/css/style.css')) }}">

  @stack('styles')

  @php
    $thHdrBg      = $themeSetting?->header_bg_color ?: '#56823D';
    $thHdrTxt     = $themeSetting?->header_text_color ?: '#ffffff';
    $thHdrActBg   = $themeSetting?->header_active_bg_color ?: '#73985c';
    $thHdrActTxt  = $themeSetting?->header_active_text_color ?: '#A8D27D';
    $thHdrLogBg   = $themeSetting?->header_login_bg_color ?: '#6d9455';
    $thHdrLogTxt  = $themeSetting?->header_login_text_color ?: '#ffffff';
    $thHdrPmbBg   = $themeSetting?->header_lang_bg_color ?: '#D99032';
    $thHdrPmbTxt  = $themeSetting?->header_lang_text_color ?: '#ffffff';
    $thHdrShadow  = $themeSetting?->header_shadow_color ?: $thHdrBg;
    $thHdrSticky  = $themeSetting ? ($themeSetting->header_is_sticky ?? true) : true;
    $thTopBg      = $themeSetting?->topbar_bg_color ?: '#233618';
    $thTopTxt     = $themeSetting?->topbar_text_color ?: '#ffffff';
    $thTopSocBg   = $themeSetting?->topbar_social_bg_color ?: '#56823D';
    $thTopSocTxt  = $themeSetting?->topbar_social_text_color ?: '#ffffff';
    $thAccent     = $themeSetting?->accent_color ?: '#D99032';
    $thFtrBg      = $themeSetting?->footer_bg_color ?: '#3b5d28';
    $thFtrTxt     = $themeSetting?->footer_text_color ?: '#ffffff';
    $thFtrHead    = $themeSetting?->footer_heading_color ?: '#ffffff';
    $thFtrBorder  = $themeSetting?->footer_border_top_color ?: '#D99032';
    $thFtrLink    = $themeSetting?->footer_link_color ?: '#ffffff';
    $thFtrLinkHov = $themeSetting?->footer_link_hover_color ?: '#ffd026';
    $thFtrSocBg   = $themeSetting?->footer_social_bg_color ?: '#56823D';
    $thFtrSocTxt  = $themeSetting?->footer_social_text_color ?: '#ffffff';

    $thMobPanelBg     = $themeSetting?->mobile_panel_bg_color ?: '#233618';
    $thMobPanelBorder = $themeSetting?->mobile_panel_border_color ?: '#A8D27D';
    $thMobItemBg      = $themeSetting?->mobile_item_bg_color ?: '#2e4720';
    $thMobItemTxt     = $themeSetting?->mobile_item_text_color ?: '#ffffff';
    $thMobActBg       = $themeSetting?->mobile_active_bg_color ?: $thHdrActBg;
    $thMobActTxt      = $themeSetting?->mobile_active_text_color ?: $thHdrActTxt;
    $thMobDdBg        = $themeSetting?->mobile_dropdown_bg_color ?: '#1b2b13';
    $thMobDdTxt       = $themeSetting?->mobile_dropdown_text_color ?: '#ffffff';
    $thMobHamBg       = $themeSetting?->mobile_hamburger_bg_color ?: '#56823D';
    $thMobHamIcon     = $themeSetting?->mobile_hamburger_icon_color ?: '#ffffff';
  @endphp
  <style id="dynamic-theme-styles">
    :root {
      --hdr-bg: {{ $thHdrBg }};
      --hdr-text: {{ $thHdrTxt }};
      --hdr-act-bg: {{ $thHdrActBg }};
      --hdr-act-text: {{ $thHdrActTxt }};
      --hdr-log-bg: {{ $thHdrLogBg }};
      --hdr-log-text: {{ $thHdrLogTxt }};
      --hdr-pmb-bg: {{ $thHdrPmbBg }};
      --hdr-pmb-text: {{ $thHdrPmbTxt }};
      --hdr-shadow: {{ $thHdrShadow }};
      --mob-panel-bg: {{ $thMobPanelBg }};
      --mob-panel-border: {{ $thMobPanelBorder }};
      --mob-item-bg: {{ $thMobItemBg }};
      --mob-item-text: {{ $thMobItemTxt }};
      --mob-act-bg: {{ $thMobActBg }};
      --mob-act-text: {{ $thMobActTxt }};
      --mob-dd-bg: {{ $thMobDdBg }};
      --mob-dd-text: {{ $thMobDdTxt }};
      --mob-ham-bg: {{ $thMobHamBg }};
      --mob-ham-icon: {{ $thMobHamIcon }};
      --topbar-custom-bg: {{ $thTopBg }};
      --topbar-custom-text: {{ $thTopTxt }};
      --topbar-soc-bg: {{ $thTopSocBg }};
      --topbar-soc-txt: {{ $thTopSocTxt }};
      --accent-custom: {{ $thAccent }};
      --ftr-bg: {{ $thFtrBg }};
      --ftr-text: {{ $thFtrTxt }};
      --ftr-head: {{ $thFtrHead }};
      --ftr-border: {{ $thFtrBorder }};
      --ftr-link: {{ $thFtrLink }};
      --ftr-link-hov: {{ $thFtrLinkHov }};
      --ftr-soc-bg: {{ $thFtrSocBg }};
      --ftr-soc-txt: {{ $thFtrSocTxt }};
    }
    .header-sticky-wrapper {
      {{ $thHdrSticky ? 'position: fixed;' : 'position: relative;' }}
    }
    @if(!$thHdrSticky)
    .header-spacer {
      display: none !important;
      height: 0 !important;
    }
    @endif
    .topbar-main {
      background: var(--topbar-custom-bg) !important;
      color: var(--topbar-custom-text) !important;
    }
    .topbar-main a, .topbar-main .topbar-marquee-text {
      color: var(--topbar-custom-text) !important;
    }
    .navbar-main {
      background: var(--hdr-bg) !important;
      border-bottom: 3px solid var(--ftr-border) !important;
    }
    .brand-title-main {
      color: var(--hdr-text) !important;
    }
    .brand-subtitle-main {
      color: var(--hdr-text) !important;
      opacity: 0.9 !important;
    }
    .nav-link-custom {
      color: var(--hdr-text) !important;
    }
    .nav-link-custom:hover,
    .nav-link-custom.active,
    .show > .nav-link-custom {
      background: var(--hdr-act-bg) !important;
      color: var(--hdr-act-text) !important;
    }
    .btn-pmb-nav {
      background: var(--hdr-pmb-bg) !important;
      border-color: var(--hdr-pmb-bg) !important;
      color: var(--hdr-pmb-text) !important;
    }
    .btn-pmb-nav i,
    .btn-pmb-nav span {
      color: var(--hdr-pmb-text) !important;
    }
    .btn-pmb-nav:hover {
      background: var(--hdr-pmb-bg) !important;
      border-color: var(--hdr-pmb-bg) !important;
      color: var(--hdr-pmb-text) !important;
      opacity: 0.9 !important;
    }
    .btn-portal-nav {
      background: var(--hdr-log-bg) !important;
      color: var(--hdr-log-text) !important;
      border-color: rgba(255, 255, 255, 0.45) !important;
    }
    .btn-portal-nav i,
    .btn-portal-nav span {
      color: var(--hdr-log-text) !important;
    }
    .btn-portal-nav:hover {
      background: var(--hdr-log-bg) !important;
      color: var(--hdr-log-text) !important;
      opacity: 0.9 !important;
    }
    /* Kustomisasi Warna Menu Mobile & Tablet (< 1200px) */
    @media (max-width: 1199.98px) {
      .navbar-main .navbar-toggler {
        background: var(--mob-ham-bg) !important;
        border: 2px solid var(--mob-panel-border) !important;
        border-radius: 10px !important;
        padding: 6px 10px !important;
      }
      .navbar-main .navbar-toggler-icon {
        background-image: none !important;
        filter: none !important;
        position: relative;
        width: 22px;
        height: 16px;
        display: inline-block;
        border-top: 2px solid var(--mob-ham-icon) !important;
        border-bottom: 2px solid var(--mob-ham-icon) !important;
      }
      .navbar-main .navbar-toggler-icon::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        height: 2px;
        background: var(--mob-ham-icon) !important;
      }
      .navbar-main .navbar-collapse {
        background: var(--mob-panel-bg) !important;
        border: 2px solid var(--mob-panel-border) !important;
      }
      .navbar-main .nav-link-custom {
        background: var(--mob-item-bg) !important;
        color: var(--mob-item-text) !important;
        border: 1.5px solid var(--mob-panel-border) !important;
      }
      .navbar-main .nav-link-custom i {
        color: var(--mob-item-text) !important;
      }
      .navbar-main .nav-link-custom:hover,
      .navbar-main .nav-link-custom.active,
      .navbar-main .show > .nav-link-custom {
        background: var(--mob-act-bg) !important;
        color: var(--mob-act-text) !important;
        border-color: var(--mob-act-bg) !important;
      }
      .navbar-main .nav-link-custom:hover i,
      .navbar-main .nav-link-custom.active i,
      .navbar-main .show > .nav-link-custom i {
        color: var(--mob-act-text) !important;
      }
      .navbar-main .dropdown-menu-custom {
        background: var(--mob-dd-bg) !important;
        border-color: var(--mob-panel-border) !important;
      }
      .navbar-main .dropdown-item-custom {
        background: var(--mob-dd-bg) !important;
        color: var(--mob-dd-text) !important;
      }
      .navbar-main .dropdown-item-custom:hover,
      .navbar-main .dropdown-item-custom.active {
        background: var(--mob-act-bg) !important;
        color: var(--mob-act-text) !important;
      }
    }
    .footer-main {
      background: var(--ftr-bg) !important;
      color: var(--ftr-text) !important;
      border-top: 3.5px solid var(--ftr-border) !important;
    }
    .footer-heading,
    .footer-brand-title {
      color: var(--ftr-head) !important;
    }
    .footer-desc,
    .footer-brand-subtitle,
    .footer-contact-text,
    .footer-contact-text strong,
    .footer-bottom,
    .footer-bottom span {
      color: var(--ftr-text) !important;
    }
    .footer-links a,
    .footer-bottom a:not([style*="pld-orange"]) {
      color: var(--ftr-link) !important;
    }
    .footer-links a:hover,
    .footer-bottom a:hover {
      color: var(--ftr-link-hov) !important;
    }
    .footer-social a {
      background: var(--ftr-soc-bg) !important;
      color: var(--ftr-soc-txt) !important;
      border-color: rgba(255, 255, 255, 0.25) !important;
    }
    .footer-social a:hover {
      background: var(--ftr-link-hov) !important;
      border-color: var(--ftr-link-hov) !important;
      color: #000000 !important;
    }
  </style>
</head>

<body>

<header class="header-sticky-wrapper" id="headerStickyWrapper">
  @include('layouts.frontend.header')
</header>
<div class="header-spacer" id="headerSpacer"></div>

@yield('content')

@include('layouts.frontend.footer')

<!-- Back to Top -->
<a href="#" class="back-to-top" id="backToTop">
  <i class="bi bi-chevron-up"></i>
</a>

<!-- Accessibility Voice Assistant (Hover, Select & Focus Reader) -->
@include('layouts.frontend.voice-assistant')

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- AOS JS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<!-- Swiper Slider JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
  AOS.init({
    once: true,
    duration: 400,
    offset: 20,
    delay: 0,
    disable: function() {
      return window.innerWidth < 768;
    }
  });

  const btn = document.getElementById('backToTop');
  window.addEventListener('scroll', () => {
    btn.classList.toggle('show', window.scrollY > 400);
  });
  btn.addEventListener('click', (e) => {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  function toggleFaq(id) {
    const item = document.getElementById(id);
    const isOpen = item.classList.contains('open');
    document.querySelectorAll('.faq-item').forEach(f => f.classList.remove('open'));
    if (!isOpen) item.classList.add('open');
  }

  // Sinkronisasi tinggi spacer dengan fixed header secara dinamis
  function syncHeaderSpacer() {
    const header = document.getElementById('headerStickyWrapper');
    const spacer = document.getElementById('headerSpacer');
    if (header && spacer) {
      spacer.style.height = header.offsetHeight + 'px';
    }
  }
  window.addEventListener('resize', syncHeaderSpacer);
  window.addEventListener('load', syncHeaderSpacer);
  document.addEventListener('DOMContentLoaded', syncHeaderSpacer);
  syncHeaderSpacer();
</script>

@stack('scripts')

</body>
</html>
