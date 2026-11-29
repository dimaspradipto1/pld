@extends('layouts.frontend.template')

@section('title', 'Pusat Layanan Disabilitas (PLD UIS) — Kampus Inklusif, Ramah & Aksesibel | Universitas Ibnu Sina')
@section('meta_description', 'Portal Resmi Pusat Layanan Disabilitas Universitas Ibnu Sina (PLD UIS) — Pendampingan Mahasiswa, Asesmen Kebutuhan, Teknologi Asistif, serta Konsultasi dan Pengaduan.')

@section('content')
@php
  $cleanWa = $cleanWa ?? '';
  if (empty($cleanWa) && !empty($contact?->no_wa)) {
      $cleanWa = preg_replace('/[^0-9]/', '', $contact->no_wa);
      if (strpos($cleanWa, '08') === 0) {
          $cleanWa = '628' . substr($cleanWa, 2);
      }
  }

  $activeSectionsList = isset($themeSetting) ? $themeSetting->getActiveSectionsList() : \App\Models\ThemeSetting::defaultSections();
  $sectionSelectorMap = [
      'hero_section'            => '#hero-section',
      'tentang_uld'             => '#tentang-uld',
      'layanan_utama'           => '#layanan-utama',
      'profil_uld'              => '#profil-uld',
      'fasilitas_aksesibilitas' => '#fasilitas-aksesibilitas',
      'program_kegiatan'        => '#program-kegiatan',
      'data_statistik'          => '#data-statistik',
      'berita_informasi'        => '#berita',
      'hubungi_uld'             => '#hubungi-uld',
  ];
@endphp
<style>
  #pldHomepageSections { display: flex; flex-direction: column; }
  @foreach($activeSectionsList as $secItem)
    @if(isset($sectionSelectorMap[$secItem['key']]))
      #pldHomepageSections > {{ $sectionSelectorMap[$secItem['key']] }} {
        order: {{ (int) ($secItem['order'] ?? 1) }};
        {!! empty($secItem['is_active']) ? 'display: none !important;' : '' !!}
      }
    @endif
  @endforeach
</style>

<div id="pldHomepageSections">

<!-- ═══════════════════════════════════════════════
     BAGIAN 1. HERO SECTION
═══════════════════════════════════════════════ -->
<section class="hero-slider-section p-0" id="hero-section">
  <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">

    @php
      $activeBanners = isset($banners) ? $banners->filter(fn($b) => !empty($b->url) || !empty($b->gambar)) : collect();
    @endphp

    @if($activeBanners->count() > 1)
      <div class="carousel-indicators">
        @foreach($activeBanners as $index => $banner)
          <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}" aria-current="{{ $loop->first ? 'true' : 'false' }}" aria-label="Slide {{ $loop->iteration }}"></button>
        @endforeach
      </div>
    @endif

    <div class="carousel-inner">
      @if($activeBanners->count() > 0)
        @foreach($activeBanners as $index => $banner)
          @php $imgPath = $banner->url ?? $banner->gambar; @endphp
          <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
            <img src="{{ asset('storage/' . $imgPath) }}" alt="{{ $banner->judul ?? 'Banner Hero PLD UIS' }}" class="hero-banner-img">
          </div>
        @endforeach
      @else
        <div class="carousel-item active">
          <div class="hero-banner-img d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #0F2947 0%, #173B65 55%, #2563A6 100%); min-height: 400px; color: #FFFFFF;">
            <div class="container py-5">
              <div class="row align-items-center g-4">
                <div class="col-lg-8 text-center text-lg-start">
                  <span class="badge px-3 py-2 rounded-pill mb-3" style="background: #F2C14E; color: #173B65; font-weight: 800; font-size: 12px; letter-spacing: 0.5px;">
                    <i class="bi bi-universal-access-circle me-1"></i> UNIT LAYANAN DISABILITAS — UNIVERSITAS IBNU SINA
                  </span>
                  <h1 class="fw-bold mb-3" style="color: #FFFFFF; font-size: clamp(1.8rem, 3.8vw, 2.75rem); line-height: 1.25;">
                    Mewujudkan Pendidikan Tinggi yang <span style="color: #F2C14E;">Inklusif, Aksesibel &amp; Setara</span>
                  </h1>
                  <p class="mb-4" style="color: rgba(255, 255, 255, 0.88); font-size: 15.5px; max-width: 640px; line-height: 1.75;">
                    Mendukung kemandirian akademik dan pemenuhan hak belajar mahasiswa penyandang disabilitas melalui pendampingan terpadu, asesmen kebutuhan, teknologi asistif, serta layanan konsultasi.
                  </p>
                  <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
                    <a href="#hubungi-uld" class="btn px-4 py-3 fw-bold rounded-3 shadow-sm" style="background: #F2C14E; color: #173B65; border: none;">
                      <i class="bi bi-send-check-fill me-1"></i> Ajukan Permohonan Layanan
                    </a>
                    <a href="#layanan-utama" class="btn px-4 py-3 fw-bold rounded-3" style="background: rgba(255, 255, 255, 0.14); color: #FFFFFF; border: 1.5px solid rgba(255, 255, 255, 0.45);">
                      <i class="bi bi-grid-fill me-1"></i> Jelajahi Layanan Utama
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @endif
    </div>

    @if($activeBanners->count() > 1)
      <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Sebelumnya</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Selanjutnya</span>
      </button>
    @endif

  </div>
</section>

<!-- ═══════════════════════════════════════════════
     TENTANG PLD UNIVERSITAS IBNU SINA
═══════════════════════════════════════════════ -->
<section class="section-bg-sand py-5" id="tentang-uld">
  <div class="container py-2">
    <div class="row align-items-center g-4 g-lg-5">
      <!-- Kolom Kiri: Pengantar Tentang PLD UIS -->
      <div class="col-lg-7" data-aos="fade-right">
        <div class="section-label"><i class="bi bi-universal-access-circle"></i> Tentang Kami</div>
        <h2 class="section-title mb-2">{{ !empty($about?->judul_profil) ? $about->judul_profil : 'Tentang PLD Universitas Ibnu Sina' }}</h2>
        <div class="divider-line mb-3"></div>
        <p class="mb-3" style="color: #263238; font-size: 15px; line-height: 1.8; font-weight: 500;">
          {{ !empty($about?->deskripsi_profil_1) ? strip_tags($about->deskripsi_profil_1) : 'Pusat Layanan Disabilitas (PLD) Universitas Ibnu Sina adalah unit khusus yang berkomitmen mewujudkan ekosistem pendidikan tinggi yang inklusif, ramah, aksesibel, dan berkeadilan bagi seluruh sivitas akademika penyandang disabilitas.' }}
        </p>
        <p class="mb-4" style="color: #64748B; font-size: 14.5px; line-height: 1.8;">
          {{ !empty($about?->deskripsi_profil_2) ? strip_tags($about->deskripsi_profil_2) : 'Berlandaskan amanat Undang-Undang Nomor 8 Tahun 2016 tentang Penyandang Disabilitas dan Permendikbudristek Nomor 48 Tahun 2023 tentang Akomodasi yang Layak, PLD Universitas Ibnu Sina hadir mendampingi mahasiswa mulai dari proses penerimaan, asesmen kebutuhan, penyediaan teknologi asistif, hingga pendampingan akademik dan karier.' }}
        </p>

        <!-- 3 Pilar Komitmen Utama -->
        <div class="row g-3 mb-4">
          <div class="col-sm-4">
            <div class="p-3 rounded-4 h-100 bg-white" style="border: 1px solid #D5E4F3; box-shadow: 0 4px 14px rgba(23, 59, 101, 0.04);">
              <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-2" style="width: 38px; height: 38px; background: #EAF2FA; color: #2563A6; font-size: 18px;">
                <i class="bi bi-shield-check"></i>
              </div>
              <h6 class="fw-bold mb-1" style="color: #173B65; font-size: 13.5px;">Akomodasi Layak</h6>
              <p class="mb-0" style="color: #64748B; font-size: 12px; line-height: 1.5;">Penyesuaian pembelajaran dan ujian sesuai kebutuhan mahasiswa.</p>
            </div>
          </div>
          <div class="col-sm-4">
            <div class="p-3 rounded-4 h-100 bg-white" style="border: 1px solid #D5E4F3; box-shadow: 0 4px 14px rgba(23, 59, 101, 0.04);">
              <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-2" style="width: 38px; height: 38px; background: rgba(22, 140, 131, 0.12); color: #168C83; font-size: 18px;">
                <i class="bi bi-people-fill"></i>
              </div>
              <h6 class="fw-bold mb-1" style="color: #173B65; font-size: 13.5px;">Pendampingan</h6>
              <p class="mb-0" style="color: #64748B; font-size: 12px; line-height: 1.5;">Dukungan relawan pendamping sebaya, juru bahasa isyarat, &amp; konselor.</p>
            </div>
          </div>
          <div class="col-sm-4">
            <div class="p-3 rounded-4 h-100 bg-white" style="border: 1px solid #D5E4F3; box-shadow: 0 4px 14px rgba(23, 59, 101, 0.04);">
              <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-2" style="width: 38px; height: 38px; background: rgba(242, 193, 78, 0.22); color: #173B65; font-size: 18px;">
                <i class="bi bi-cpu-fill"></i>
              </div>
              <h6 class="fw-bold mb-1" style="color: #173B65; font-size: 13.5px;">Kampus Aksesibel</h6>
              <p class="mb-0" style="color: #64748B; font-size: 12px; line-height: 1.5;">Sarana fisik dan teknologi asistif untuk kemandirian belajar.</p>
            </div>
          </div>
        </div>

        <div class="d-flex flex-wrap gap-3 align-items-center">
          <a href="#profil-uld" class="btn px-4 py-2.5 fw-bold rounded-3" style="background: #2563A6; color: #FFFFFF; font-size: 13.5px; padding-top: 10px; padding-bottom: 10px;">
            <i class="bi bi-building-check me-1"></i> Lihat Profil Lengkap PLD
          </a>
          <a href="#hubungi-uld" class="btn px-4 py-2.5 fw-bold rounded-3" style="background: #FFFFFF; color: #173B65; border: 1.5px solid #2563A6; font-size: 13.5px; padding-top: 10px; padding-bottom: 10px;">
            <i class="bi bi-send-check me-1"></i> Ajukan Permohonan Layanan
          </a>
        </div>
      </div>

      <!-- Kolom Kanan: Kartu Highlight & Sambutan / Identitas PLD UIS -->
      <div class="col-lg-5" data-aos="fade-left">
        <div class="p-4 p-xl-5 rounded-4 position-relative overflow-hidden shadow-sm" style="background: linear-gradient(145deg, #173B65 0%, #0F2947 100%); color: #FFFFFF; border: 1px solid rgba(255,255,255,0.12);">
          <div class="d-flex align-items-center gap-3 mb-4">
            <img src="{{ asset('assets/img/logouis.png') }}" alt="Logo Universitas Ibnu Sina" style="width: 56px; height: 56px; object-fit: contain; background: #FFFFFF; padding: 6px; border-radius: 14px;">
            <div>
              <span class="badge rounded-pill px-2.5 py-1 mb-1" style="background: #F2C14E; color: #173B65; font-size: 10.5px; font-weight: 800;">KAMPUS INKLUSIF UIS</span>
              <h5 class="fw-bold mb-0 text-white" style="font-size: 17px;">Pusat Layanan Disabilitas</h5>
              <div style="font-size: 12.5px; color: rgba(255,255,255,0.75);">Universitas Ibnu Sina (PLD UIS)</div>
            </div>
          </div>

          <div class="p-3 rounded-3 mb-4" style="background: rgba(255,255,255,0.08); border-left: 4px solid #F2C14E;">
            <p class="mb-2 fst-italic" style="font-size: 13.5px; color: rgba(255,255,255,0.92); line-height: 1.7;">
              "{{ Str::limit(trim(strip_tags(html_entity_decode($sambutanDekan?->kutipan_singkat ?? ($sambutanDekan?->kutipan ?? 'Setiap mahasiswa memiliki hak dan kesempatan yang setara untuk tumbuh, belajar, dan berprestasi tanpa hambatan di lingkungan Universitas Ibnu Sina.')))), 185) }}"
            </p>
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-2">
              <div class="fw-bold" style="font-size: 12.5px; color: #F2C14E;">
                — {{ $sambutanDekan?->nama_dekan ?: 'Kepala Pusat Layanan Disabilitas' }}
                <span class="fw-normal d-block" style="color: rgba(255,255,255,0.75); font-size: 11.5px;">{{ $sambutanDekan?->jabatan_dekan ?? ($sambutanDekan?->jabatan ?? 'Pusat Layanan Disabilitas UIS') }}</span>
              </div>
              <a href="{{ route('homepage.sambutan-dekan') }}" class="text-decoration-none fw-bold" style="font-size: 12px; color: #F2C14E;">
                Sambutan Lengkap <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>

          <div class="row g-2 text-center">
            <div class="col-4">
              <div class="p-2.5 py-3 rounded-3" style="background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.12);">
                <div class="fw-bold" style="font-size: 20px; color: #F2C14E;">4 Pilar</div>
                <div style="font-size: 11px; color: rgba(255,255,255,0.8);">Layanan Utama</div>
              </div>
            </div>
            <div class="col-4">
              <div class="p-2.5 py-3 rounded-3" style="background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.12);">
                <div class="fw-bold" style="font-size: 20px; color: #5EEAD4;">100%</div>
                <div style="font-size: 11px; color: rgba(255,255,255,0.8);">Akomodasi Layak</div>
              </div>
            </div>
            <div class="col-4">
              <div class="p-2.5 py-3 rounded-3" style="background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.12);">
                <div class="fw-bold" style="font-size: 20px; color: #FFFFFF;">Terpadu</div>
                <div style="font-size: 11px; color: rgba(255,255,255,0.8);">Pendampingan</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════
     BAGIAN 2. LAYANAN UTAMA
     - Pendampingan mahasiswa
     - Asesmen kebutuhan
     - Teknologi asistif
     - Konsultasi dan pengaduan
═══════════════════════════════════════════════ -->
<section class="section-bg-white py-5" id="layanan-utama">
  <div class="container py-2">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-label mx-auto"><i class="bi bi-person-raised-hand"></i> Layanan Pendidikan Inklusif</div>
      <h2 class="section-title">Layanan Inklusif <em>PLD UIS</em></h2>
      <div class="divider-line centered"></div>
      <p class="section-desc mx-auto">
        Mendukung mahasiswa penyandang disabilitas dalam seluruh rangkaian kegiatan akademik mulai dari penerimaan mahasiswa baru, masa prakuliah, kelas inklusif, magang &amp; KPM, hingga wisuda.
      </p>
    </div>

    <div class="row g-4 justify-content-center">
      @if(isset($layanans) && $layanans->count() > 0)
        @foreach($layanans as $index => $l)
          @php
            $rincianRaw = (string) ($l->rincian ?? '');
            if (preg_match_all('/<li[^>]*>(.*?)<\/li>/si', $rincianRaw, $m) && !empty($m[1])) {
                $rincianItems = array_values(array_filter(array_map(fn($x) => trim(strip_tags(html_entity_decode($x))), $m[1])));
            } else {
                $rincianItems = $rincianRaw ? array_filter(array_map('trim', explode("\n", strip_tags($rincianRaw)))) : [];
            }
            $layananUrl = !empty($l->link) ? $l->link : route('homepage.layanan.detail', $l->id);
            $isExternal = !empty($l->link) && (str_starts_with($l->link, 'http://') || str_starts_with($l->link, 'https://'));
            $badgeText = trim(strip_tags(html_entity_decode($l->dasar_hukum ?? 'Layanan PLD UIS')));
            if (mb_strlen($badgeText) > 30) {
                $badgeText = \Illuminate\Support\Str::limit($badgeText, 28);
            }
            $cleanDesc = trim(strip_tags(html_entity_decode($l->deskripsi ?? '')));
          @endphp
          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 80 }}">
            <div class="prodi-card h-100 d-flex flex-column justify-content-between" style="padding: 24px 20px; border-radius: 18px; border: 1px solid #DCE7F3; border-top: 4px solid #2563A6; background: #FFFFFF; box-shadow: 0 6px 20px rgba(23, 59, 101, 0.05); overflow: hidden;">
              <div>
                @if(!empty($l->image))
                  <div class="mb-3 rounded-3 overflow-hidden" style="height: 155px; background: #EAF2FA;">
                    <img src="{{ asset($l->image) }}" alt="{{ $l->judul }}" class="w-100 h-100" style="object-fit: cover;">
                  </div>
                @endif
                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                  <div class="d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width: 44px; height: 44px; background: #EAF2FA; color: #2563A6; font-size: 20px; border: 1px solid #D5E4F3;">
                    <i class="bi {{ $l->icon ?: 'bi-person-raised-hand' }}"></i>
                  </div>
                  @if($badgeText)
                    <span class="d-inline-flex align-items-center px-2.5 py-1 text-truncate" style="max-width: calc(100% - 52px); background: #E6F4F3; color: #168C83; font-size: 10.5px; font-weight: 700; border-radius: 6px; border: 1px solid #C7E8E5; padding: 4px 9px; letter-spacing: 0.1px;">
                      <i class="bi bi-patch-check-fill me-1" style="font-size: 10px;"></i>{{ $badgeText }}
                    </span>
                  @endif
                </div>

                <h3 class="prodi-title mb-2" style="font-size: 16.5px; font-weight: 800; color: #173B65; line-height: 1.35;">
                  {{ $l->judul }}
                </h3>
                <p class="mb-3" style="color: #64748B; font-size: 12.8px; line-height: 1.55; text-align: left; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; min-height: 59px;">
                  {{ $cleanDesc }}
                </p>

                @if(!empty($rincianItems))
                  <div class="p-2.5 rounded-3" style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 12px;">
                    <div class="fw-bold mb-2 d-flex align-items-center" style="font-size: 11px; color: #168C83; text-transform: uppercase; letter-spacing: 0.4px;">
                      <i class="bi bi-check2-square me-1.5" style="font-size: 12px;"></i> Cakupan Layanan
                    </div>
                    <ul class="prodi-list mb-0" style="display: flex; flex-direction: column; gap: 7px;">
                      @foreach(array_slice($rincianItems, 0, 3) as $point)
                        <li class="d-flex align-items-start gap-2" style="font-size: 12px; line-height: 1.4; color: #263238; margin: 0;">
                          <i class="bi bi-check-circle-fill flex-shrink-0" style="color: #168C83; font-size: 11.5px; margin-top: 2px;"></i>
                          <span>{{ \Illuminate\Support\Str::limit(trim(strip_tags(html_entity_decode($point))), 48) }}</span>
                        </li>
                      @endforeach
                    </ul>
                  </div>
                @endif
              </div>

              <div class="mt-3 pt-3 border-top" style="border-color: #EBF1F8 !important;">
                <a href="{{ $layananUrl }}" @if($isExternal) target="_blank" rel="noopener noreferrer" @endif class="btn-primary-hero w-100 justify-content-center" style="font-size: 12.5px; padding: 9px 14px; border-radius: 10px;">
                  <span>Detail Layanan</span>
                  @if($isExternal)<i class="bi bi-box-arrow-up-right" style="font-size: 12px;"></i>@else<i class="bi bi-arrow-right" style="font-size: 12px;"></i>@endif
                </a>
              </div>
            </div>
          </div>
        @endforeach
      @endif
    </div>

    <div class="text-center mt-4 pt-2" data-aos="fade-up">
      <a href="{{ route('homepage.layanan') }}" class="btn-outline-pld me-2">
        <i class="bi bi-grid-fill"></i> Lihat Semua Layanan
      </a>
      <a href="#hubungi-uld" class="btn-primary-hero" style="padding: 11px 24px; font-size: 14px; border-radius: 25px;">
        <i class="bi bi-envelope-paper-fill"></i> Permohonan Layanan
      </a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════
     BAGIAN 3. PROFIL PLD
     - Sejarah pembentukan
     - Visi dan misi
     - Struktur organisasi
═══════════════════════════════════════════════ -->
<section class="section-bg-sand py-5" id="profil-uld">
  <div class="container py-2">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-label mx-auto"><i class="bi bi-building-check"></i> Tata Kelola Kelembagaan</div>
      <h2 class="section-title">Profil &amp; Mandat <em>Pusat Layanan Disabilitas</em></h2>
      <div class="divider-line centered"></div>
      <p class="section-desc mx-auto">
        Landasan sejarah pembentukan, arah kebijakan strategis, serta struktur koordinasi PLD Universitas Ibnu Sina sesuai standar nasional pendidikan tinggi inklusif.
      </p>
    </div>

    @php
      $homeSejarahSetting = \App\Models\SejarahSetting::current();
      $homeStrukturSetting = $struktur ?? \App\Models\StrukturOrganisasi::current();
      $homeVisiText = (isset($visiMisis['visi']) && $visiMisis['visi']->count() > 0)
          ? $visiMisis['visi']->first()->isi
          : ($about->visi ?? 'Menjadi Pusat Layanan Disabilitas perguruan tinggi yang unggul, adaptif, dan berdaya saing nasional dalam mewujudkan ekosistem akademik inklusif berlandaskan kesetaraan, kemandirian, dan integritas.');
    @endphp
    <!-- 3 Kartu Pilar Profil PLD -->
    <div class="row g-4 mb-4">
      <!-- 1. Sejarah Pembentukan -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
        <div class="value-card h-100 d-flex flex-column justify-content-between p-4" style="border-top: 4px solid #173B65; border-radius: 18px;">
          <div>
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div class="value-icon-wrap mb-0" style="width: 48px; height: 48px; font-size: 22px; background: #EAF2FA; color: #173B65;">
                <i class="bi bi-hourglass-split"></i>
              </div>
              <span class="badge" style="background: #EAF2FA; color: #173B65; font-size: 10.5px; font-weight: 700;">{{ $homeSejarahSetting->label_seksi ?: 'Mandat Institusi' }}</span>
            </div>
            <h4 class="fw-bold mb-2" style="font-size: 17px; color: #173B65;">Sejarah Pembentukan</h4>
            <p class="mb-3" style="color: #64748B; font-size: 13px; line-height: 1.6; text-align: left; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
              {{ trim(strip_tags(html_entity_decode($homeSejarahSetting->paragraf_1 ?: 'Tonggak pendirian PLD Universitas Ibnu Sina sebagai unit pelaksana mandat UU No. 8/2016 dan Permendikbudristek No. 48/2023 di lingkungan pendidikan tinggi.'))) }}
            </p>
          </div>
          <div class="pt-3 border-top" style="border-color: #EBF1F8 !important;">
            <a href="{{ route('homepage.sejarah') }}" class="fw-bold text-decoration-none small d-inline-flex align-items-center gap-1" style="color: #2563A6;">
              <span>Jejak Langkah &amp; Sejarah</span> <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- 2. Visi dan Misi -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
        <div class="value-card h-100 d-flex flex-column justify-content-between p-4" style="border-top: 4px solid #2563A6; border-radius: 18px;">
          <div>
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div class="value-icon-wrap mb-0" style="width: 48px; height: 48px; font-size: 22px; background: #EAF2FA; color: #2563A6;">
                <i class="bi bi-bullseye"></i>
              </div>
              <span class="badge" style="background: #EAF2FA; color: #2563A6; font-size: 10.5px; font-weight: 700;">Arah Strategis</span>
            </div>
            <h4 class="fw-bold mb-2" style="font-size: 17px; color: #173B65;">Visi dan Misi</h4>
            <p class="mb-3" style="color: #64748B; font-size: 13px; line-height: 1.6; text-align: left; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
              {{ trim(strip_tags(html_entity_decode($homeVisiText))) }}
            </p>
          </div>
          <div class="pt-3 border-top" style="border-color: #EBF1F8 !important;">
            <a href="{{ route('homepage.visi-misi') }}" class="fw-bold text-decoration-none small d-inline-flex align-items-center gap-1" style="color: #2563A6;">
              <span>Visi, Misi &amp; Nilai</span> <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- 3. Struktur Organisasi -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
        <div class="value-card h-100 d-flex flex-column justify-content-between p-4" style="border-top: 4px solid #168C83; border-radius: 18px;">
          <div>
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div class="value-icon-wrap mb-0" style="width: 48px; height: 48px; font-size: 22px; background: #E6F4F3; color: #168C83;">
                <i class="bi bi-diagram-3-fill"></i>
              </div>
              <span class="badge" style="background: #E6F4F3; color: #168C83; font-size: 10.5px; font-weight: 700;">Koordinasi Unit</span>
            </div>
            <h4 class="fw-bold mb-2" style="font-size: 17px; color: #173B65;">Struktur Organisasi</h4>
            <p class="mb-3" style="color: #64748B; font-size: 13px; line-height: 1.6; text-align: left; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
              {{ trim(strip_tags(html_entity_decode($homeStrukturSetting->deskripsi ?: 'Sinergi pimpinan PLD bersama koordinator layanan akademik, teknologi adaptif, konseling & advokasi, serta relawan mahasiswa (Inclusive Buddy).'))) }}
            </p>
          </div>
          <div class="pt-3 border-top" style="border-color: #EBF1F8 !important;">
            <a href="{{ route('homepage.struktur-organisasi') }}" class="fw-bold text-decoration-none small d-inline-flex align-items-center gap-1" style="color: #2563A6;">
              <span>Bagan Struktur PLD</span> <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Alur Standar Pelayanan Akomodasi PLD (Standar Kemdiktisaintek) -->
    <div class="p-4 rounded-4 bg-white shadow-sm mt-4" style="border: 1px solid #D5E4F3;" data-aos="fade-up">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 pb-2 border-bottom" style="border-color: #EBF1F8 !important;">
        <div class="d-flex align-items-center gap-2">
          <span class="badge rounded-pill px-2.5 py-1" style="background: #173B65; color: #F2C14E; font-size: 10.5px; font-weight: 800;">SOP LAYANAN</span>
          <h5 class="fw-bold mb-0" style="font-size: 15.5px; color: #173B65;">Alur Standar Pelayanan &amp; Akomodasi Mahasiswa Disabilitas</h5>
        </div>
        <span class="small fw-semibold" style="color: #168C83; font-size: 12px;"><i class="bi bi-patch-check-fill me-1"></i>Terintegrasi PMB &amp; PDDikti</span>
      </div>
      <div class="row g-3">
        <div class="col-sm-6 col-lg-3">
          <div class="d-flex align-items-start gap-2.5">
            <span class="badge rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 30px; height: 30px; background: #EAF2FA; color: #2563A6; font-weight: 800; font-size: 12px;">01</span>
            <div class="ms-2">
              <div class="fw-bold" style="font-size: 13px; color: #173B65;">Registrasi &amp; PMB Inklusif</div>
              <div style="font-size: 12px; color: #64748B; line-height: 1.45;">Pendataan awal mahasiswa disabilitas &amp; sinkronisasi PDDikti.</div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="d-flex align-items-start gap-2.5">
            <span class="badge rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 30px; height: 30px; background: #E6F4F3; color: #168C83; font-weight: 800; font-size: 12px;">02</span>
            <div class="ms-2">
              <div class="fw-bold" style="font-size: 13px; color: #173B65;">Asesmen Fungsional</div>
              <div style="font-size: 12px; color: #64748B; line-height: 1.45;">Pemetaan profil kebutuhan belajar, ujian, dan mobilitas.</div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="d-flex align-items-start gap-2.5">
            <span class="badge rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 30px; height: 30px; background: #EAF2FA; color: #2563A6; font-weight: 800; font-size: 12px;">03</span>
            <div class="ms-2">
              <div class="fw-bold" style="font-size: 13px; color: #173B65;">Akomodasi &amp; Pendamping</div>
              <div style="font-size: 12px; color: #64748B; line-height: 1.45;">Penugasan *Inclusive Buddy*, JBI, perangkat asistif &amp; prodi.</div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="d-flex align-items-start gap-2.5">
            <span class="badge rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 30px; height: 30px; background: #FEF9EC; color: #173B65; font-weight: 800; font-size: 12px;">04</span>
            <div class="ms-2">
              <div class="fw-bold" style="font-size: 13px; color: #173B65;">Evaluasi &amp; Karier Inklusif</div>
              <div style="font-size: 12px; color: #64748B; line-height: 1.45;">Monitoring capaian studi, konseling, &amp; persiapan magang/kerja.</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════
     BAGIAN 4. FASILITAS DAN AKSESIBILITAS KAMPUS
═══════════════════════════════════════════════ -->
<section class="section-bg-white py-5" id="fasilitas-aksesibilitas">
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
      @if(isset($saranas) && $saranas->count())
        @foreach($saranas as $index => $sarana)
          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ 100 + ($index * 80) }}">
            <a href="{{ route('homepage.fasilitas.detail', $sarana->id) }}" class="text-decoration-none d-block h-100">
              <div class="fasilitas-box h-100 d-flex flex-column">
                @if($sarana->image)
                  <div class="mb-3 rounded-3 overflow-hidden" style="height: 165px; background: #EAF2FA;">
                    <img src="{{ asset($sarana->image) }}" alt="{{ $sarana->nama }}" class="w-100 h-100" style="object-fit: cover;">
                  </div>
                @else
                  <div class="fasilitas-icon" style="background: #EAF2FA; color: #168C83; border: 1px solid #D5E4F3;">
                    <i class="bi {{ $sarana->icon ?? 'bi-universal-access-circle' }}"></i>
                  </div>
                @endif
                <h4 class="fw-bold mb-2" style="font-size: 18px; color: #263238;">{{ $sarana->nama }}</h4>
                <p class="small mb-3 flex-grow-1" style="color: #64748B; line-height: 1.65;">
                  {{ \Illuminate\Support\Str::limit(trim(strip_tags(html_entity_decode($sarana->deskripsi ?? ''))), 130) ?: 'Fasilitas ramah disabilitas yang mendukung aksesibilitas dan kenyamanan proses belajar mahasiswa.' }}
                </p>
                <div class="small fw-semibold" style="color: #2563A6;">
                  Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                </div>
              </div>
            </a>
          </div>
        @endforeach
      @endif
    </div>

    <div class="text-center mt-4 pt-2" data-aos="fade-up">
      <a href="{{ route('homepage.fasilitas') }}" class="btn-outline-pld" style="font-size: 14px; padding: 10px 24px;">
        <i class="bi bi-universal-access-circle me-1"></i> Lihat Semua Fasilitas Kampus
      </a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════
     BAGIAN 5. PROGRAM KERJA DAN KEGIATAN
     - Dokumentasi kegiatan, pelatihan, sosialisasi, pendampingan, dan kolaborasi
═══════════════════════════════════════════════ -->
<section class="section-bg-sand py-5" id="program-kegiatan">
  <div class="container py-2">
    <div class="d-flex align-items-end justify-content-between mb-5 flex-wrap gap-3" data-aos="fade-up">
      <div>
        <div class="section-label mb-2"><i class="bi bi-briefcase-fill"></i> Agenda &amp; Dokumentasi</div>
        <h2 class="section-title mb-1">Program Kerja dan <em>Kegiatan PLD</em></h2>
        <p class="mb-0" style="color: #64748B; font-size: 15px;">
          Dokumentasi kegiatan, pelatihan, sosialisasi, pendampingan, dan kolaborasi inklusif.
        </p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('homepage.program-kerja') }}" class="btn-outline-pld" style="font-size: 13.5px; padding: 10px 20px;">
          <i class="bi bi-list-check"></i> Semua Program Kerja
        </a>
        <a href="{{ route('homepage.galeri') }}" class="btn-primary-hero" style="font-size: 13.5px; padding: 10px 20px; border-radius: 25px;">
          <i class="bi bi-images"></i> Galeri Dokumentasi
        </a>
      </div>
    </div>

    <!-- Daftar Program Kerja (Pelatihan, Sosialisasi, Pendampingan, Kolaborasi) -->
    @if(isset($homeProgramKerjas) && $homeProgramKerjas->count() > 0)
      <div class="row g-4 mb-5">
        @foreach($homeProgramKerjas->take(4) as $pk)
          @php
            $pkBadge = trim(strip_tags(html_entity_decode($pk->kategori ?: 'Program PLD')));
            if (mb_strlen($pkBadge) > 22) {
                $pkBadge = \Illuminate\Support\Str::limit($pkBadge, 20);
            }
          @endphp
          <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 80 }}">
            <div class="p-4 rounded-4 bg-white h-100 d-flex flex-column justify-content-between shadow-sm" style="border: 1px solid #D5E4F3; border-top: 4px solid #168C83;">
              <div>
                <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                  <span class="badge px-2.5 py-1 text-truncate" style="max-width: 68%; background: #E6F4F3; color: #168C83; font-size: 10.5px; font-weight: 700; border-radius: 6px; border: 1px solid #C7E8E5;">
                    {{ $pkBadge }}
                  </span>
                  <span class="badge flex-shrink-0" style="background: #EAF2FA; color: #173B65; font-size: 10px; font-weight: 700;">
                    {{ $pk->status ?: 'Aktif' }}
                  </span>
                </div>
                <h4 class="fw-bold mb-2" style="color: #173B65; font-size: 15.5px; line-height: 1.38; min-height: 42px;">{{ $pk->judul }}</h4>
                <p class="mb-3" style="color: #64748B; font-size: 12.8px; line-height: 1.55; text-align: left; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                  {{ trim(strip_tags(html_entity_decode($pk->deskripsi ?? ''))) }}
                </p>
              </div>
              <div class="pt-3 border-top mt-auto" style="color: #64748B; font-size: 12px; border-color: #EBF1F8 !important;">
                @if($pk->target_waktu)
                  <div class="mb-1 text-truncate"><i class="bi bi-calendar3 me-1.5" style="color: #2563A6;"></i> {{ $pk->target_waktu }}</div>
                @endif
                @if($pk->sasaran)
                  <div class="text-truncate"><i class="bi bi-people-fill me-1.5" style="color: #168C83;"></i> {{ $pk->sasaran }}</div>
                @endif
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif

    <!-- Dokumentasi Kegiatan Visual -->
    @if(isset($galleries) && $galleries->count() > 0)
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h5 class="fw-bold mb-0" style="color: #173B65;">
          <i class="bi bi-camera-fill me-2" style="color: #168C83;"></i>Dokumentasi Kegiatan Terkini
        </h5>
      </div>
      <div class="row g-4">
        @foreach($galleries->take(3) as $index => $gal)
          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
            <a href="{{ route('homepage.galeri.detail', $gal->slug ?? $gal->id) }}" class="gallery-card-item d-block text-decoration-none">
              <div class="gallery-img-container">
                @if(!empty($gal->url))
                  <img src="{{ asset('storage/' . $gal->url) }}" alt="{{ $gal->judul }}" class="gallery-card-img" loading="lazy">
                @else
                  <div class="gallery-fallback-box">
                    <i class="bi bi-camera-fill fs-1 text-white-50"></i>
                  </div>
                @endif
                <div class="gallery-card-overlay">
                  <span class="gallery-tag" style="background: #168C83;"><i class="bi bi-tag-fill me-1"></i>Dokumentasi PLD</span>
                  <h5 class="gallery-card-title">{{ $gal->judul }}</h5>
                  @if(!empty($gal->deskripsi))
                    <p class="gallery-card-desc mb-0">{{ Str::limit(trim(strip_tags(html_entity_decode($gal->deskripsi))), 90) }}</p>
                  @endif
                </div>
              </div>
            </a>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>

<!-- ═══════════════════════════════════════════════
     BAGIAN 6. DATA DAN STATISTIK
     - Informasi jumlah mahasiswa disabilitas, kategori kebutuhan dukungan,
       program, dan perkembangan layanan.
     - Disajikan secara agregat dengan tetap menjaga privasi.
═══════════════════════════════════════════════ -->
<section class="py-5" id="data-statistik" style="background: linear-gradient(135deg, #0F2947 0%, #173B65 55%, #2563A6 100%); color: #FFFFFF;">
  <div class="container py-2">
    <div class="row align-items-end justify-content-between mb-4 g-3" data-aos="fade-up">
      <div class="col-lg-8">
        <span class="badge px-3 py-2 rounded-pill mb-2" style="background: rgba(242, 193, 78, 0.2); color: #F2C14E; font-weight: 800; font-size: 11.5px; letter-spacing: 0.6px;">
          <i class="bi bi-shield-lock-fill me-1"></i> DATA AGREGAT &amp; PRIVASI TERJAGA
        </span>
        <h2 class="fw-bold text-white mb-2" style="font-size: clamp(1.6rem, 3.2vw, 2.25rem);">
          {{ !empty($facultyStat?->title) ? $facultyStat->title : 'Data dan Statistik Layanan Inklusif PLD' }}
        </h2>
        <p class="mb-0" style="color: rgba(255, 255, 255, 0.85); font-size: 14.5px; line-height: 1.7;">
          Informasi jumlah mahasiswa disabilitas, kategori kebutuhan dukungan, sebaran program, dan perkembangan layanan. Seluruh data disajikan secara agregat untuk menjaga kerahasiaan dan privasi mahasiswa.
        </p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a href="{{ route('homepage.statistik-mahasiswa') }}" class="btn px-4 py-2 fw-bold rounded-pill" style="background: #F2C14E; color: #173B65;">
          <i class="bi bi-bar-chart-line-fill me-1"></i> Lihat Detail Statistik Agregat
        </a>
      </div>
    </div>

    @php
      $aggTotalMhs = !empty($facultyStat?->total_mahasiswa)
          ? $facultyStat->total_mahasiswa
          : ((isset($statKategoriCounts) && $statKategoriCounts->sum() > 0) ? $statKategoriCounts->sum() : 24);
      $aggKategoriCount = !empty($facultyStat?->total_alumni)
          ? $facultyStat->total_alumni
          : ((isset($statKategoriCounts) && $statKategoriCounts->count() > 0) ? $statKategoriCounts->count() : 5);
      $aggProgramCount = !empty($facultyStat?->jumlah_prodi)
          ? $facultyStat->jumlah_prodi
          : ((isset($statProgramCounts) && $statProgramCounts->count() > 0) ? $statProgramCounts->count() : 6);
      $aggRelawanCount = !empty($facultyStat?->total_dosen) ? $facultyStat->total_dosen : 18;

      $displayKategori = (isset($statKategoriCounts) && $statKategoriCounts->count() > 0)
          ? $statKategoriCounts
          : collect([
              'Dukungan Tunanetra (Screen Reader & Braille)' => 6,
              'Dukungan Tunarungu / Tuli (JBI & Notetaker)' => 8,
              'Dukungan Tunadaksa & Aksesibilitas Mobilitas' => 5,
              'Akomodasi Kesulitan Belajar & Kurikulum' => 3,
              'Konseling Psikososial & Pendampingan Sebaya' => 2,
          ]);
      $maxKatVal = max(1, $displayKategori->sum());
    @endphp

    <!-- 4 Indikator Utama Agregat -->
    <div class="row g-3 mb-4" data-aos="fade-up" data-aos-delay="100">
      <div class="col-6 col-lg-3">
        <div class="p-4 rounded-4 h-100" style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.18); backdrop-filter: blur(8px);">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="small text-white-50 fw-semibold">Mahasiswa Terlayani</span>
            <i class="bi bi-people-fill fs-4" style="color: #F2C14E;"></i>
          </div>
          <div class="fw-bold" style="font-size: 2.1rem; color: #F2C14E; line-height: 1.1;">{{ $aggTotalMhs }}</div>
          <div class="small mt-1" style="color: rgba(255,255,255,0.8); font-size: 12px;">Mahasiswa Disabilitas Aktif</div>
        </div>
      </div>

      <div class="col-6 col-lg-3">
        <div class="p-4 rounded-4 h-100" style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.18); backdrop-filter: blur(8px);">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="small text-white-50 fw-semibold">Kategori Dukungan</span>
            <i class="bi bi-heart-pulse-fill fs-4" style="color: #168C83;"></i>
          </div>
          <div class="fw-bold" style="font-size: 2.1rem; color: #FFFFFF; line-height: 1.1;">{{ $aggKategoriCount }}</div>
          <div class="small mt-1" style="color: rgba(255,255,255,0.8); font-size: 12px;">Kategori Kebutuhan Akomodasi</div>
        </div>
      </div>

      <div class="col-6 col-lg-3">
        <div class="p-4 rounded-4 h-100" style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.18); backdrop-filter: blur(8px);">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="small text-white-50 fw-semibold">Sebaran Program</span>
            <i class="bi bi-mortarboard-fill fs-4" style="color: #F2C14E;"></i>
          </div>
          <div class="fw-bold" style="font-size: 2.1rem; color: #F2C14E; line-height: 1.1;">{{ $aggProgramCount }}</div>
          <div class="small mt-1" style="color: rgba(255,255,255,0.8); font-size: 12px;">Program Studi Inklusif</div>
        </div>
      </div>

      <div class="col-6 col-lg-3">
        <div class="p-4 rounded-4 h-100" style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.18); backdrop-filter: blur(8px);">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="small text-white-50 fw-semibold">Capaian Layanan</span>
            <i class="bi bi-graph-up-arrow fs-4" style="color: #168C83;"></i>
          </div>
          <div class="fw-bold" style="font-size: 2.1rem; color: #FFFFFF; line-height: 1.1;">100%</div>
          <div class="small mt-1" style="color: rgba(255,255,255,0.8); font-size: 12px;">Terdampingi &amp; Terasesmen ({{ $aggRelawanCount }} Pendamping)</div>
        </div>
      </div>
    </div>

    <!-- Distribusi Kategori Kebutuhan Dukungan & Perkembangan Layanan -->
    <div class="row g-4" data-aos="fade-up" data-aos-delay="150">
      <div class="col-lg-7">
        <div class="p-4 rounded-4 h-100" style="background: rgba(15, 41, 71, 0.55); border: 1px solid rgba(255, 255, 255, 0.16);">
          <h5 class="fw-bold text-white mb-3 fs-6 d-flex align-items-center justify-content-between">
            <span><i class="bi bi-pie-chart-fill me-2" style="color: #F2C14E;"></i>Distribusi Kategori Kebutuhan Dukungan (Agregat)</span>
            <span class="badge" style="background: #168C83; color: #FFFFFF; font-size: 11px;">Anonim &amp; Agregat</span>
          </h5>
          <div class="d-flex flex-column gap-3">
            @foreach($displayKategori->take(5) as $katName => $katCount)
              @php $pct = round(($katCount / $maxKatVal) * 100); @endphp
              <div>
                <div class="d-flex justify-content-between small mb-1">
                  <span class="fw-semibold text-white">{{ $katName }}</span>
                  <span style="color: #F2C14E; font-weight: 700;">{{ $katCount }} Mahasiswa ({{ $pct }}%)</span>
                </div>
                <div class="progress" style="height: 8px; background: rgba(255,255,255,0.12); border-radius: 99px;">
                  <div class="progress-bar" role="progressbar" style="width: {{ max(8, $pct) }}%; background: linear-gradient(90deg, #168C83 0%, #F2C14E 100%); border-radius: 99px;"></div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="p-4 rounded-4 h-100 d-flex flex-column justify-content-between" style="background: rgba(15, 41, 71, 0.55); border: 1px solid rgba(255, 255, 255, 0.16);">
          <div>
            <h5 class="fw-bold text-white mb-3 fs-6">
              <i class="bi bi-check2-all me-2" style="color: #168C83;"></i>Perkembangan Layanan &amp; Program
            </h5>
            <ul class="list-unstyled d-flex flex-column gap-2 small mb-3" style="color: rgba(255,255,255,0.88); line-height: 1.65;">
              <li class="d-flex align-items-start gap-2">
                <i class="bi bi-check-circle-fill mt-1" style="color: #F2C14E;"></i>
                <span><strong>Asesmen Kebutuhan Awal:</strong> 100% mahasiswa disabilitas terdaftar telah melalui pemetaan kebutuhan akomodasi pembelajaran.</span>
              </li>
              <li class="d-flex align-items-start gap-2">
                <i class="bi bi-check-circle-fill mt-1" style="color: #F2C14E;"></i>
                <span><strong>Pendampingan &amp; Teknologi Asistif:</strong> Tersedia pendamping sebaya, JBI, dan perangkat bantu belajar di seluruh program studi terkait.</span>
              </li>
              <li class="d-flex align-items-start gap-2">
                <i class="bi bi-check-circle-fill mt-1" style="color: #F2C14E;"></i>
                <span><strong>Perlindungan Privasi Data:</strong> Data individu disimpan secara rahasia dan hanya ditampilkan dalam bentuk rekapitulasi statistik agregat.</span>
              </li>
            </ul>
          </div>
          <div class="p-3 rounded-3 d-flex align-items-center gap-2 small" style="background: rgba(22, 140, 131, 0.25); border: 1px solid rgba(22, 140, 131, 0.5); color: #FFFFFF;">
            <i class="bi bi-shield-check fs-5" style="color: #F2C14E;"></i>
            <span>Sesuai standar etika layanan disabilitas, identitas pribadi mahasiswa tidak dipublikasikan.</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════
     BAGIAN 7. BERITA DAN INFORMASI
     - Kegiatan terbaru, pengumuman, kebijakan, serta informasi akademik inklusif
═══════════════════════════════════════════════ -->
<section class="section-bg-white py-5" id="berita">
  <div class="container py-3">
    <div class="d-flex align-items-end justify-content-between mb-4 flex-wrap gap-3" data-aos="fade-up">
      <div>
        <div class="section-label mb-2"><i class="bi bi-newspaper"></i> Publikasi &amp; Informasi</div>
        <h2 class="section-title mb-1">Berita dan <em>Informasi Inklusif</em></h2>
        <p class="mb-0" style="color: #64748B; font-size: 14.5px;">
          Kegiatan terbaru, pengumuman, kebijakan, serta informasi akademik inklusif.
        </p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        @foreach(\App\Models\NewsCategory::getList() as $hCat)
          <a href="{{ route('homepage.news', ['category' => $hCat]) }}" class="cat-pill-item" style="font-size: 12.5px; padding: 6px 14px;">{{ $hCat }}</a>
        @endforeach
      </div>
    </div>

    <div class="row g-4 g-lg-5">
      {{-- KOLOM KIRI (BERITA & KEGIATAN TERBARU) --}}
      <div class="col-lg-8" data-aos="fade-right">
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-newspaper fs-3" style="color: var(--pld-purple, #2563A6);"></i>
            <h3 class="section-heading-pld mb-0" style="font-size: 22px;">Kegiatan &amp; Berita Terbaru</h3>
          </div>

          {{-- Search Bar Berita --}}
          <form action="{{ route('homepage') }}#berita" method="GET" class="news-search-pill" id="home-news-search-form">
            <input type="text" name="q" id="home-news-search-input" value="{{ $searchBerita ?? '' }}" placeholder="Cari berita atau informasi..." aria-label="Cari Berita" autocomplete="off">
            <button type="button" id="home-news-search-clear" class="me-1 text-secondary {{ empty($searchBerita) ? 'd-none' : '' }}" aria-label="Hapus Pencarian" title="Hapus Pencarian" style="font-size: 13px;">
              <i class="bi bi-x-circle-fill"></i>
            </button>
            <button type="submit" aria-label="Tombol Cari">
              <i class="bi bi-search" id="home-news-search-icon"></i>
              <span class="spinner-border spinner-border-sm d-none" id="home-news-search-spinner" role="status" style="width: 14px; height: 14px; color: var(--pld-purple, #2563A6);"></span>
            </button>
          </form>
        </div>

        <div id="home-berita-list-container">
          @include('layouts.frontend.partials.home-berita-list')
        </div>
      </div>

      {{-- KOLOM KANAN: PENGUMUMAN, KEBIJAKAN & INFORMASI AKADEMIK INKLUSIF --}}
      <div class="col-lg-4" data-aos="fade-left">
        <div class="row g-4">
          {{-- PENGUMUMAN --}}
          <div class="col-12">
            <div class="d-flex align-items-center gap-2 mb-3">
              <i class="bi bi-megaphone-fill fs-4" style="color: var(--pld-purple, #2563A6);"></i>
              <h3 class="section-heading-pld mb-0" style="font-size: 20px;">Pengumuman</h3>
            </div>

            <div class="announcement-list">
              @if(isset($announcements) && $announcements->count() > 0)
                @foreach($announcements->take(3) as $ann)
                  <a href="{{ route('homepage.news.detail', $ann->slug ?? $ann->id) }}" class="announcement-card-box">
                    <h6 class="announcement-card-title">{{ Str::limit($ann->title, 65) }}</h6>
                    <div class="announcement-card-date">
                      {{ $ann->created_at->translatedFormat('d F Y') }}
                    </div>
                  </a>
                @endforeach
              @else
                <div class="p-3 rounded-3 bg-light text-muted small text-center">
                  Belum ada pengumuman terbaru.
                </div>
              @endif
            </div>

            <div class="mt-2">
              <a href="{{ route('homepage.news', ['category' => 'Pengumuman']) }}" class="btn-agenda-pill">
                Semua Pengumuman
              </a>
            </div>
          </div>

          {{-- KEBIJAKAN & INFORMASI AKADEMIK INKLUSIF --}}
          <div class="col-12">
            <div class="d-flex align-items-center gap-2 mb-3">
              <i class="bi bi-journal-check fs-4" style="color: #168C83;"></i>
              <h3 class="section-heading-pld mb-0" style="font-size: 20px;">Agenda</h3>
            </div>

            <div class="agenda-list">
              @if(isset($agendas) && $agendas->count() > 0)
                @foreach($agendas->take(3) as $agd)
                  <a href="{{ route('homepage.news.detail', $agd->slug ?? $agd->id) }}" class="text-decoration-none d-block mb-3">
                    <div class="agenda-time-text">
                      {{ $agd->created_at->translatedFormat('d F Y') }}
                    </div>
                    <div class="agenda-badge-card">
                      {{ Str::limit($agd->title, 55) }}
                    </div>
                  </a>
                @endforeach
              @else
                <div class="p-3 rounded-3 bg-light text-muted small text-center mb-3">
                  Belum ada agenda atau dokumen kebijakan terbaru.
                </div>
              @endif
            </div>

            <div class="mt-2">
              <a href="{{ route('homepage.faq') }}" class="btn-agenda-pill">
                <i class="bi bi-question-circle me-1"></i> Panduan &amp; FAQ Akademik Inklusif
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════
     BAGIAN 8. HUBUNGI PLD
     - Alamat, email, telepon, jam operasional, dan formulir permohonan layanan
═══════════════════════════════════════════════ -->
<section class="section-bg-sand py-5" id="hubungi-uld">
  <div class="container py-2">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-label mx-auto"><i class="bi bi-envelope-paper-heart-fill"></i> Layanan &amp; Bantuan</div>
      <h2 class="section-title">Hubungi <em>Pusat Layanan Disabilitas</em></h2>
      <div class="divider-line centered"></div>
      <p class="section-desc mx-auto">
        Informasi alamat sekretariat, email, telepon/WhatsApp, jam operasional, serta formulir pengajuan permohonan layanan pendampingan dan asesmen kebutuhan.
      </p>
    </div>

    <div class="row g-4 align-items-stretch">
      <!-- Kolom Kiri: Alamat, Email, Telepon, Jam Operasional -->
      <div class="col-lg-5" data-aos="fade-right">
        <div class="p-4 p-md-5 rounded-4 h-100 d-flex flex-column justify-content-between shadow-sm" style="background: #173B65; color: #FFFFFF;">
          <div>
            <span class="badge px-3 py-1 rounded-pill mb-3" style="background: #F2C14E; color: #173B65; font-weight: 800; font-size: 11px;">
              SEKRETARIAT PLD UIS
            </span>
            <h3 class="fw-bold text-white mb-3" style="font-size: 22px;">Informasi Kontak Resmi</h3>
            <p class="small mb-4" style="color: rgba(255, 255, 255, 0.85); line-height: 1.7;">
              Silakan kunjungi sekretariat kami atau hubungi kanal komunikasi resmi berikut pada jam layanan untuk mendapatkan pendampingan langsung.
            </p>

            <div class="d-flex flex-column gap-3">
              <!-- Alamat -->
              <div class="d-flex align-items-start gap-3 p-3 rounded-3" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.14);">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px; background: #2563A6; color: #F2C14E; font-size: 18px;">
                  <i class="bi bi-geo-alt-fill"></i>
                </div>
                <div>
                  <div class="fw-bold small" style="color: #F2C14E;">Alamat Sekretariat</div>
                  <div class="small text-white">{{ $contact->alamat ?? 'Gedung C Lantai 2, Universitas Ibnu Sina, Jl. Teuku Umar, Lubuk Baja, Kota Batam' }}</div>
                </div>
              </div>

              <!-- Email -->
              <div class="d-flex align-items-start gap-3 p-3 rounded-3" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.14);">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px; background: #2563A6; color: #F2C14E; font-size: 18px;">
                  <i class="bi bi-envelope-fill"></i>
                </div>
                <div>
                  <div class="fw-bold small" style="color: #F2C14E;">Email Resmi</div>
                  <a href="mailto:{{ $contact->email ?? 'uld@uis.ac.id' }}" class="small text-white text-decoration-none">
                    {{ $contact->email ?? 'uld@uis.ac.id' }}
                  </a>
                </div>
              </div>

              <!-- Nomor Telepon -->
              <div class="d-flex align-items-start gap-3 p-3 rounded-3" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.14);">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px; background: #168C83; color: #FFFFFF; font-size: 18px;">
                  <i class="bi bi-telephone-fill"></i>
                </div>
                <div>
                  <div class="fw-bold small" style="color: #F2C14E;">Nomor Telepon</div>
                  <div class="small text-white">{{ $contact->no_wa ?? '(0778) 4083113' }}</div>
                </div>
              </div>

              <!-- Jam Operasional -->
              <div class="d-flex align-items-start gap-3 p-3 rounded-3" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.14);">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px; background: #2563A6; color: #F2C14E; font-size: 18px;">
                  <i class="bi bi-clock-fill"></i>
                </div>
                <div>
                  <div class="fw-bold small" style="color: #F2C14E;">Jam Operasional Layanan</div>
                  <div class="small text-white">{!! nl2br(e($contact->jam_operasional ?? "Hari Kerja (Senin – Jumat): 14.00 – 20.00 WIB\nSabtu, Minggu & Hari Libur Nasional: Tutup")) !!}</div>
                </div>
              </div>
            </div>
          </div>

          <div class="mt-4 pt-3 border-top d-flex flex-wrap gap-2" style="border-color: rgba(255,255,255,0.16) !important;">
            @if(!empty($contact?->no_wa))
              <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact->no_wa) }}" class="btn fw-bold flex-fill" style="background: #168C83; color: #FFFFFF; border-radius: 10px; font-size: 13.5px;">
                <i class="bi bi-telephone-outbound-fill me-1"></i> Hubungi Telepon
              </a>
            @endif
            <a href="{{ route('homepage.kontak') }}" class="btn fw-bold flex-fill" style="background: rgba(255,255,255,0.14); color: #FFFFFF; border: 1px solid rgba(255,255,255,0.35); border-radius: 10px; font-size: 13.5px;">
              <i class="bi bi-map me-1"></i> Lihat Peta Lokasi
            </a>
          </div>
        </div>
      </div>

      <!-- Kolom Kanan: Formulir Permohonan Layanan -->
      <div class="col-lg-7" data-aos="fade-left">
        <div class="p-4 p-md-5 rounded-4 bg-white h-100 shadow-sm" style="border: 1.5px solid #D5E4F3;">
          <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <div>
              <h3 class="fw-bold mb-1" style="font-size: 21px; color: #263238;">Formulir Permohonan Layanan PLD</h3>
              <p class="small mb-0" style="color: #64748B;">
                Ajukan permohonan pendampingan mahasiswa, asesmen kebutuhan, teknologi asistif, atau konsultasi &amp; pengaduan.
              </p>
            </div>
            <span class="badge px-3 py-2" style="background: #EAF2FA; color: #2563A6; font-weight: 700; border-radius: 8px;">
              <i class="bi bi-lock-fill me-1"></i> Data Rahasia &amp; Aman
            </span>
          </div>

          @if(session('permohonan_success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
              <i class="bi bi-check-circle-fill me-2"></i>
              <strong>Berhasil Terkirim!</strong> {{ session('permohonan_success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif

          <form action="{{ route('homepage.permohonan.store') }}" method="POST">
            @csrf
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color: #263238;">Nama Lengkap Pemohon <span class="text-danger">*</span></label>
                <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap" value="{{ old('nama_lengkap') }}" required style="border-color: #D5E4F3; border-radius: 10px;">
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color: #263238;">NIM / Status Pemohon</label>
                <input type="text" name="nim" class="form-control" placeholder="Contoh: 23010101 / Mahasiswa Baru" value="{{ old('nim') }}" style="border-color: #D5E4F3; border-radius: 10px;">
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color: #263238;">Program Studi / Fakultas</label>
                <input type="text" name="jurusan_prodi" class="form-control" placeholder="Contoh: Teknik Informatika / FST" value="{{ old('jurusan_prodi') }}" style="border-color: #D5E4F3; border-radius: 10px;">
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color: #263238;">Nomor WhatsApp <span class="text-danger">*</span></label>
                <input type="tel" name="no_hp_wa" class="form-control" placeholder="Contoh: 081234567890" value="{{ old('no_hp_wa') }}" required style="border-color: #D5E4F3; border-radius: 10px;">
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color: #263238;">Alamat Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required style="border-color: #D5E4F3; border-radius: 10px;">
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color: #263238;">Jenis Layanan yang Dimohonkan <span class="text-danger">*</span></label>
                <select name="jenis_layanan" class="form-select" required style="border-color: #D5E4F3; border-radius: 10px;">
                  <option value="Pendampingan Mahasiswa (Notetaker / JBI / Reader / Mobilitas)">1. Pendampingan Mahasiswa</option>
                  <option value="Asesmen Kebutuhan Belajar & Akomodasi Ujian">2. Asesmen Kebutuhan</option>
                  <option value="Peminjaman / Dukungan Teknologi Asistif">3. Teknologi Asistif</option>
                  <option value="Konsultasi Akademik, Konseling & Pengaduan">4. Konsultasi dan Pengaduan</option>
                  <option value="Pendaftaran Relawan / Volunteer Inklusif">5. Pendaftaran Relawan / Volunteer</option>
                </select>
              </div>

              <div class="col-12">
                <label class="form-label fw-semibold small" style="color: #263238;">Uraian Kebutuhan / Permohonan Layanan <span class="text-danger">*</span></label>
                <textarea name="uraian_kebutuhan" rows="3" class="form-control" placeholder="Jelaskan bentuk dukungan, akomodasi, atau konsultasi yang Anda butuhkan..." required style="border-color: #D5E4F3; border-radius: 10px;">{{ old('uraian_kebutuhan') }}</textarea>
              </div>

              <div class="col-12 pt-2">
                <button type="submit" class="btn-primary-hero w-100 justify-content-center py-3" style="border-radius: 12px;">
                  <i class="bi bi-send-check-fill"></i>
                  <span>Kirim Permohonan Layanan PLD</span>
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    // Live Auto-Search & AJAX Pagination untuk Berita di Beranda
    const searchInput = document.getElementById('home-news-search-input');
    const searchForm = document.getElementById('home-news-search-form');
    const searchSpinner = document.getElementById('home-news-search-spinner');
    const searchIcon = document.getElementById('home-news-search-icon');
    const searchClear = document.getElementById('home-news-search-clear');
    const listContainer = document.getElementById('home-berita-list-container');

    if (searchInput && searchForm && listContainer) {
      let debounceTimer = null;
      let currentController = null;

      function setLoading(isLoading) {
        if (searchSpinner && searchIcon) {
          searchSpinner.classList.toggle('d-none', !isLoading);
          searchIcon.classList.toggle('d-none', isLoading);
        }
      }

      function updateClearButton() {
        if (searchClear) {
          searchClear.classList.toggle('d-none', searchInput.value.trim() === '');
        }
      }

      function fetchHomeBerita(url) {
        if (currentController) {
          currentController.abort();
        }
        currentController = new AbortController();
        setLoading(true);

        fetch(url, {
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'text/html'
          },
          signal: currentController.signal
        })
        .then(function (response) {
          if (!response.ok) throw new Error('Network error');
          return response.text();
        })
        .then(function (html) {
          listContainer.innerHTML = html;
          setLoading(false);
          bindHomeBeritaLinks();
        })
        .catch(function (err) {
          if (err.name !== 'AbortError') {
            setLoading(false);
          }
        });
      }

      function triggerHomeSearch() {
        updateClearButton();
        const query = searchInput.value.trim();
        const url = new URL('{{ route("homepage") }}', window.location.origin);
        if (query !== '') {
          url.searchParams.set('q', query);
        }
        window.history.replaceState({}, '', url.pathname + url.search + '#berita');
        fetchHomeBerita(url.toString());
      }

      function bindHomeBeritaLinks() {
        listContainer.querySelectorAll('.home-berita-pagination a').forEach(function (link) {
          link.addEventListener('click', function (e) {
            e.preventDefault();
            const targetUrl = this.getAttribute('href');
            if (targetUrl) {
              fetchHomeBerita(targetUrl);
            }
          });
        });

        listContainer.querySelectorAll('.home-berita-reset-btn').forEach(function (btn) {
          btn.addEventListener('click', function (e) {
            e.preventDefault();
            searchInput.value = '';
            triggerHomeSearch();
            searchInput.focus();
          });
        });
      }

      searchInput.addEventListener('input', function () {
        updateClearButton();
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(triggerHomeSearch, 300);
      });

      searchForm.addEventListener('submit', function (e) {
        e.preventDefault();
        clearTimeout(debounceTimer);
        triggerHomeSearch();
      });

      if (searchClear) {
        searchClear.addEventListener('click', function () {
          searchInput.value = '';
          triggerHomeSearch();
          searchInput.focus();
        });
      }

      bindHomeBeritaLinks();
    }
  });
</script>
@endpush
