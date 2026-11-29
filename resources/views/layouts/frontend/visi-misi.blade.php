@extends('layouts.frontend.template')

@section('title', 'Visi, Misi, Tujuan & Tata Nilai — Pusat Layanan Disabilitas (PLD UIS)')
@section('meta_description', 'Visi, Misi, Tujuan, dan Tata Nilai Pusat Layanan Disabilitas Universitas Ibnu Sina dalam mewujudkan pendidikan tinggi inklusif.')
@section('meta_keywords', 'visi misi tujuan tata nilai pld, visi pld uis, pusat layanan disabilitas universitas ibnu sina')

@section('content')

@php
  // 1. VISI
  $visiPoin = ($visiMisis['visi'] ?? collect())->pluck('isi')->filter();
  if ($visiPoin->isEmpty()) {
    $visiPoin = collect([
      $about->visi ?? 'Menjadi Pusat Layanan Disabilitas yang unggul, adaptif, dan berdaya saing nasional dalam mewujudkan ekosistem pendidikan tinggi inklusif berlandaskan nilai kemanusiaan, kesetaraan, dan integritas moral.',
    ]);
  }

  // 2. MISI
  $misiPoin = ($visiMisis['misi'] ?? collect())->pluck('isi')->filter();
  if ($misiPoin->isEmpty()) {
    $misiPoin = collect([
      'Menyelenggarakan layanan pendampingan akademik, advokasi hak belajar, serta konseling psikososial yang profesional bagi mahasiswa disabilitas.',
      'Mengembangkan sarana aksesibilitas fisik, teknologi asistif digital, dan akomodasi kurikulum ramah disabilitas.',
      'Membangun budaya kampus inklusif melalui pelatihan Bahasa Isyarat Indonesia (BISINDO) dan penguatan relawan mahasiswa.',
      'Menjalin kemitraan kolaboratif dengan komunitas disabilitas, pegiat Intelek Tuli, dunia usaha, dan instansi pemerintah guna memperluas kesempatan karier alumni.',
    ]);
  }

  // 3. TUJUAN
  $tujuanPoin = ($visiMisis['tujuan'] ?? collect())->pluck('isi')->filter();
  if ($tujuanPoin->isEmpty()) {
    $tujuanPoin = collect([
      'Menjamin pemenuhan hak pendidikan tinggi dan akomodasi yang layak bagi seluruh mahasiswa penyandang disabilitas sesuai Permendikbudristek No. 48 Tahun 2023.',
      'Meningkatkan kesiapan akademik, kemandirian belajar, dan kelulusan tepat waktu mahasiswa disabilitas di seluruh program studi Universitas Ibnu Sina.',
      'Menumbuhkan kesadaran disabilitas dan kompetensi pengajaran inklusif di kalangan dosen, tenaga kependidikan, serta sivitas akademika.',
      'Memperkuat jejaring inklusi antara perguruan tinggi, komunitas disabilitas, pemerintah daerah, dan dunia kerja.',
    ]);
  }

  // 4. TATA NILAI
  $rawTataNilai = ($visiMisis['tata_nilai'] ?? collect())->pluck('isi')->filter();
  $tataNilaiIcons = [
    ['icon' => 'bi-universal-access-circle', 'bg' => '#EAF2FA', 'color' => '#173B65', 'accent' => '#2563A6'],
    ['icon' => 'bi-shield-check',            'bg' => '#E6F4F3', 'color' => '#168C83', 'accent' => '#168C83'],
    ['icon' => 'bi-heart-pulse-fill',        'bg' => '#FEF7E0', 'color' => '#B7791F', 'accent' => '#F2C14E'],
    ['icon' => 'bi-people-fill',             'bg' => '#EAF2FA', 'color' => '#2563A6', 'accent' => '#173B65'],
    ['icon' => 'bi-award-fill',              'bg' => '#E6F4F3', 'color' => '#168C83', 'accent' => '#168C83'],
    ['icon' => 'bi-lightbulb-fill',          'bg' => '#FEF7E0', 'color' => '#B7791F', 'accent' => '#F2C14E'],
  ];

  $tataNilaiItems = collect();
  if ($rawTataNilai->isNotEmpty()) {
    foreach ($rawTataNilai->values() as $idx => $raw) {
      $clean = trim(strip_tags(html_entity_decode($raw)));
      if (str_contains($clean, ':')) {
        [$judul, $desc] = array_map('trim', explode(':', $clean, 2));
      } else {
        $judul = 'Tata Nilai ' . ($idx + 1);
        $desc  = $clean;
      }
      $tataNilaiItems->push(['judul' => $judul, 'desc' => $desc]);
    }
  } else {
    $tataNilaiItems = collect([
      ['judul' => 'Inklusivitas',       'desc' => 'Menjamin kesetaraan hak, kesempatan, dan partisipasi penuh bagi setiap mahasiswa tanpa diskriminasi.'],
      ['judul' => 'Aksesibilitas',      'desc' => 'Menghadirkan layanan, ruang fisik, serta media pembelajaran yang mudah diakses seluruh ragam disabilitas.'],
      ['judul' => 'Empati & Integritas','desc' => 'Melayani dengan kepekaan manusiawi, menjaga kerahasiaan data pribadi, serta menjunjung etika profesi.'],
      ['judul' => 'Kemandirian',        'desc' => 'Memberdayakan potensi mahasiswa disabilitas agar tumbuh mandiri, percaya diri, dan siap berkarya.'],
    ]);
  }
@endphp

<style>
  .vm-vision-card {
    background: linear-gradient(135deg, #173B65 0%, #0F2947 60%, #1E4E86 100%);
    border-radius: 24px;
    padding: 48px 40px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 45px rgba(23, 59, 101, 0.18);
  }
  .vm-vision-card::before {
    content: "";
    position: absolute;
    top: -60px;
    right: -60px;
    width: 240px;
    height: 240px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(242, 193, 78, 0.22) 0%, rgba(242, 193, 78, 0) 70%);
    pointer-events: none;
  }
  .vm-vision-card::after {
    content: "";
    position: absolute;
    bottom: -70px;
    left: -50px;
    width: 220px;
    height: 220px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(22, 140, 131, 0.25) 0%, rgba(22, 140, 131, 0) 70%);
    pointer-events: none;
  }
  .vm-vision-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 18px;
    border-radius: 999px;
    background: rgba(242, 193, 78, 0.16);
    border: 1px solid rgba(242, 193, 78, 0.45);
    color: #F2C14E;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.9px;
    text-transform: uppercase;
  }
  .vm-vision-quote {
    font-size: clamp(1.15rem, 2.1vw, 1.55rem);
    font-weight: 600;
    line-height: 1.75;
    color: #FFFFFF;
    max-width: 860px;
    margin: 0 auto;
  }
  .vm-pillar-card {
    background: #FFFFFF;
    border-radius: 20px;
    border: 1px solid #E2ECF6;
    box-shadow: 0 10px 30px rgba(23, 59, 101, 0.06);
    padding: 36px 32px;
    height: 100%;
    position: relative;
    overflow: hidden;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
  }
  .vm-pillar-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 36px rgba(23, 59, 101, 0.10);
  }
  .vm-pillar-card.misi-accent { border-top: 4px solid #2563A6; }
  .vm-pillar-card.tujuan-accent { border-top: 4px solid #168C83; }

  .vm-list-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 14px 16px;
    border-radius: 14px;
    background: #F8FBFF;
    border: 1px solid #EBF2FA;
    margin-bottom: 12px;
    transition: background 0.2s ease, border-color 0.2s ease;
  }
  .vm-list-item:last-child { margin-bottom: 0; }
  .vm-list-item:hover {
    background: #EAF2FA;
    border-color: #CFE0F2;
  }
  .vm-num-badge {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: #173B65;
    color: #FFFFFF;
    font-size: 13px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .vm-check-badge {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: #E6F4F3;
    color: #168C83;
    font-size: 17px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .vm-nilai-card {
    background: #FFFFFF;
    border-radius: 18px;
    border: 1px solid #E2ECF6;
    padding: 28px 24px;
    height: 100%;
    position: relative;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    box-shadow: 0 8px 24px rgba(23, 59, 101, 0.05);
  }
  .vm-nilai-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 34px rgba(23, 59, 101, 0.11);
  }
  @media (max-width: 767.98px) {
    .vm-vision-card { padding: 32px 22px; }
    .vm-pillar-card { padding: 26px 20px; }
  }
</style>

<!-- ═══════════════════════════════════════════════
     HERO BANNER
═══════════════════════════════════════════════ -->
<div class="visimisi-hero">
  <div class="container">
    <div data-aos="fade-up">
      <h1 class="visimisi-hero-title">
        Visi, Misi, Tujuan &amp; <em>Tata Nilai</em>
      </h1>
      <div class="breadcrumb-custom">
        <a href="{{ route('homepage') }}"><i class="bi bi-house-fill me-1"></i>Beranda</a>
        <span>/</span>
        <a href="{{ route('homepage.tentang') }}">Profil</a>
        <span>/</span>
        <span class="active">Visi, Misi, Tujuan &amp; Tata Nilai</span>
      </div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════
     BAGIAN 1: VISI (FULL-WIDTH STATEMENT BANNER)
═══════════════════════════════════════════════ -->
<section class="section-bg-white py-5">
  <div class="container py-2">
    <div class="text-center mb-4" data-aos="fade-up">
      <div class="section-label mx-auto"><i class="bi bi-compass-fill"></i> Arah &amp; Landasan Institusi</div>
      <h2 class="section-title">Arah Strategis <em>PLD Universitas Ibnu Sina</em></h2>
      <div class="divider-line centered"></div>
      <p class="section-desc mx-auto" style="max-width: 680px;">
        Komitmen fundamental yang mengarahkan setiap langkah layanan, pendampingan, aksesibilitas, dan advokasi di Pusat Layanan Disabilitas Universitas Ibnu Sina.
      </p>
    </div>

    <div class="vm-vision-card text-center mt-4" data-aos="fade-up" data-aos-delay="80">
      <div class="position-relative" style="z-index: 1;">
        <div class="vm-vision-badge mb-3">
          <i class="bi bi-eye-fill"></i> Visi PLD UIS
        </div>
        @foreach($visiPoin as $v)
          <p class="vm-vision-quote {{ !$loop->last ? 'mb-3' : 'mb-0' }}">
            &ldquo;{{ trim(strip_tags(html_entity_decode($v))) }}&rdquo;
          </p>
        @endforeach
        <div class="mt-4 d-flex justify-content-center">
          <span style="display:inline-block;width:64px;height:3px;border-radius:99px;background:#F2C14E;"></span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════
     BAGIAN 2: MISI & TUJUAN (2 KOLOM SEIMBANG)
═══════════════════════════════════════════════ -->
<section class="section-bg-sand py-5">
  <div class="container py-2">
    <div class="row g-4 align-items-stretch">
      {{-- Kolom Kiri: MISI --}}
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
        <div class="vm-pillar-card misi-accent">
          <div class="d-flex align-items-center gap-3 mb-4">
            <div style="width: 54px; height: 54px; border-radius: 14px; background: #EAF2FA; color: #2563A6; display: flex; align-items: center; justify-content: center; font-size: 24px; flex-shrink: 0;">
              <i class="bi bi-rocket-takeoff-fill"></i>
            </div>
            <div>
              <span class="text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.9px; color: #2563A6;">Langkah Strategis</span>
              <h3 class="fw-bold mb-0" style="color: #173B65; font-size: 22px;">Misi PLD UIS</h3>
            </div>
          </div>

          <div>
            @foreach($misiPoin->values() as $idx => $poin)
              <div class="vm-list-item">
                <span class="vm-num-badge">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <p class="mb-0" style="color: #263238; font-size: 14.8px; line-height: 1.75; text-align: justify;">
                  {{ trim(strip_tags(html_entity_decode($poin))) }}
                </p>
              </div>
            @endforeach
          </div>
        </div>
      </div>

      {{-- Kolom Kanan: TUJUAN --}}
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="180">
        <div class="vm-pillar-card tujuan-accent">
          <div class="d-flex align-items-center gap-3 mb-4">
            <div style="width: 54px; height: 54px; border-radius: 14px; background: #E6F4F3; color: #168C83; display: flex; align-items: center; justify-content: center; font-size: 24px; flex-shrink: 0;">
              <i class="bi bi-bullseye"></i>
            </div>
            <div>
              <span class="text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.9px; color: #168C83;">Capaian &amp; Sasaran</span>
              <h3 class="fw-bold mb-0" style="color: #173B65; font-size: 22px;">Tujuan PLD UIS</h3>
            </div>
          </div>

          <div>
            @foreach($tujuanPoin->values() as $poin)
              <div class="vm-list-item">
                <span class="vm-check-badge"><i class="bi bi-check2-circle"></i></span>
                <p class="mb-0" style="color: #263238; font-size: 14.8px; line-height: 1.75; text-align: justify;">
                  {{ trim(strip_tags(html_entity_decode($poin))) }}
                </p>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════
     BAGIAN 3: TATA NILAI PLD UIS
═══════════════════════════════════════════════ -->
<section class="section-bg-white py-5">
  <div class="container py-2">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-label mx-auto"><i class="bi bi-gem"></i> Budaya &amp; Etika Pelayanan</div>
      <h2 class="section-title">Tata Nilai <em>PLD UIS</em></h2>
      <div class="divider-line centered"></div>
      <p class="section-desc mx-auto" style="max-width: 650px;">
        Nilai-nilai inti yang menjadi pedoman perilaku seluruh pengelola, pendamping, dan relawan dalam membangun kampus inklusif.
      </p>
    </div>

    @php
      $colClass = $tataNilaiItems->count() === 3 ? 'col-md-6 col-lg-4' : 'col-md-6 col-lg-3';
    @endphp
    <div class="row g-4 justify-content-center">
      @foreach($tataNilaiItems->values() as $idx => $nilai)
        @php $style = $tataNilaiIcons[$idx % count($tataNilaiIcons)]; @endphp
        <div class="{{ $colClass }}" data-aos="fade-up" data-aos-delay="{{ 80 + ($idx * 80) }}">
          <div class="vm-nilai-card" style="border-top: 3px solid {{ $style['accent'] }};">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div style="width: 50px; height: 50px; border-radius: 14px; background: {{ $style['bg'] }}; color: {{ $style['color'] }}; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                <i class="bi {{ $style['icon'] }}"></i>
              </div>
              <span class="fw-bold" style="font-size: 13px; color: #94A3B8; letter-spacing: 0.5px;">
                {{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}
              </span>
            </div>
            <h4 class="fw-bold mb-2" style="color: #173B65; font-size: 18px;">
              {{ $nilai['judul'] }}
            </h4>
            <p class="mb-0" style="color: #64748B; font-size: 14.3px; line-height: 1.7;">
              {{ $nilai['desc'] }}
            </p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

@endsection
