<!-- ═══════════════════════════════════════════════
     NAVBAR HEADER UTAMA — PLD UIS
═══════════════════════════════════════════════ -->
<nav class="navbar navbar-expand-xl navbar-main">
  <div class="container-fluid px-2 px-lg-3 px-xl-3">
    <!-- Logo PLD UIS -->
    <a class="navbar-brand navbar-brand-custom me-2 flex-shrink-0" href="{{ route('homepage') }}">
      <img src="{{ $themeSetting?->logo_url ?? asset('assets/img/logouis.png') }}" alt="{{ $themeSetting?->header_title ?: 'Logo PLD UIS' }}" class="brand-logo-img" style="height: 40px; max-height: 40px; width: auto; object-fit: contain;">
      <div class="d-flex flex-column ms-2 justify-content-center">
        <span class="brand-title-main" style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 13px; line-height: 1.15; letter-spacing: 0.3px;">{{ $themeSetting?->header_title ?: 'PUSAT LAYANAN DISABILITAS' }}</span>
        <span class="brand-subtitle-main" style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 600; font-size: 9.5px; line-height: 1.2; letter-spacing: 0.25px;">{{ $themeSetting?->header_subtitle ?: 'UNIVERSITAS IBNU SINA' }}</span>
      </div>
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav mx-auto align-items-center" style="gap: 2px;">
        <!-- 1. Beranda -->
        <li class="nav-item">
          <a href="{{ route('homepage') }}" class="nav-link nav-link-custom {{ request()->routeIs('homepage') ? 'active' : '' }}">Beranda</a>
        </li>

        <!-- 2. Layanan Inklusif Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link nav-link-custom dropdown-toggle {{ request()->routeIs('homepage.layanan*') || request()->routeIs('homepage.volunteer*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Layanan Inklusif <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-custom">
            <li>
              <a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.layanan-maba') ? 'active' : '' }}" href="{{ route('homepage.layanan-maba') }}">
                <i class="bi bi-person-plus-fill"></i> Layanan Mahasiswa Baru
              </a>
            </li>
            <li>
              <a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.layanan-prakuliah') ? 'active' : '' }}" href="{{ route('homepage.layanan-prakuliah') }}">
                <i class="bi bi-compass-fill"></i> Layanan Pendampingan Prakuliah
              </a>
            </li>
            <li>
              <a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.layanan-kelas') ? 'active' : '' }}" href="{{ route('homepage.layanan-kelas') }}">
                <i class="bi bi-mortarboard-fill"></i> Layanan Kelas Inklusif
              </a>
            </li>
            <li>
              <a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.layanan-magang') ? 'active' : '' }}" href="{{ route('homepage.layanan-magang') }}">
                <i class="bi bi-briefcase-fill"></i> Layanan Pendampingan Magang dan KPM
              </a>
            </li>
            <li>
              <a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.layanan-wisuda') ? 'active' : '' }}" href="{{ route('homepage.layanan-wisuda') }}">
                <i class="bi bi-award-fill"></i> Layanan Wisuda
              </a>
            </li>
            @if(isset($navProdis) && $navProdis->count() > 0)
              @foreach($navProdis as $navLayanan)
                @if(!in_array(strtolower(trim($navLayanan->judul)), ['layanan mahasiswa baru', 'layanan pendampingan prakuliah', 'layanan kelas inklusif', 'layanan pendampingan magang dan kpm', 'layanan wisuda'], true))
                  <li>
                    <a class="dropdown-item dropdown-item-custom {{ request()->is('layanan/' . $navLayanan->id) ? 'active' : '' }}" href="{{ route('homepage.layanan.detail', $navLayanan->id) }}">
                      <i class="bi {{ $navLayanan->icon ?: 'bi-person-raised-hand' }}"></i> {{ $navLayanan->judul }}
                    </a>
                  </li>
                @endif
              @endforeach
            @endif
            <li><hr class="dropdown-divider my-1"></li>
            <li><a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.volunteer*') ? 'active' : '' }}" href="{{ route('homepage.volunteer') }}"><i class="bi bi-people-fill"></i> Volunteer</a></li>
          </ul>
        </li>

        <!-- 3. Profil Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link nav-link-custom dropdown-toggle {{ request()->routeIs('homepage.sejarah') || request()->routeIs('homepage.visi-misi') || request()->routeIs('homepage.struktur-organisasi') || request()->routeIs('homepage.sambutan-dekan') || request()->routeIs('homepage.tentang') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Profil <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-custom">
            <li><a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.tentang') ? 'active' : '' }}" href="{{ route('homepage.tentang') }}"><i class="bi bi-building-check"></i> Tentang PLD UIS</a></li>
            <li><a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.sambutan-dekan') ? 'active' : '' }}" href="{{ route('homepage.sambutan-dekan') }}"><i class="bi bi-person-badge"></i> Sambutan Pimpinan PLD</a></li>
            <li><a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.sejarah') ? 'active' : '' }}" href="{{ route('homepage.sejarah') }}"><i class="bi bi-hourglass-split"></i> Sejarah Pembentukan</a></li>
            <li><a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.visi-misi') ? 'active' : '' }}" href="{{ route('homepage.visi-misi') }}"><i class="bi bi-bullseye"></i> Visi dan Misi</a></li>
            <li><a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.struktur-organisasi') ? 'active' : '' }}" href="{{ route('homepage.struktur-organisasi') }}"><i class="bi bi-diagram-3"></i> Struktur Organisasi</a></li>
          </ul>
        </li>

        <!-- 4. Fasilitas & Aksesibilitas -->
        <li class="nav-item">
          <a href="{{ route('homepage.fasilitas') }}" class="nav-link nav-link-custom {{ request()->routeIs('homepage.fasilitas*') ? 'active' : '' }}">Fasilitas</a>
        </li>

        <!-- 5. Program & Kegiatan Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link nav-link-custom dropdown-toggle {{ request()->routeIs('homepage.program-kerja*') || request()->routeIs('homepage.galeri*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Program &amp; Kegiatan <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-custom">
            <li><a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.program-kerja*') ? 'active' : '' }}" href="{{ route('homepage.program-kerja') }}"><i class="bi bi-briefcase-fill"></i> Program Kerja PLD</a></li>
            <li><a class="dropdown-item dropdown-item-custom {{ request()->routeIs('homepage.galeri*') ? 'active' : '' }}" href="{{ route('homepage.galeri') }}"><i class="bi bi-images"></i> Dokumentasi Kegiatan</a></li>
          </ul>
        </li>

        <!-- 6. Data & Statistik -->
        <li class="nav-item">
          <a href="{{ route('homepage.statistik-mahasiswa') }}" class="nav-link nav-link-custom {{ request()->routeIs('homepage.statistik-mahasiswa') ? 'active' : '' }}">Data &amp; Statistik</a>
        </li>

        <!-- 7. Informasi Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link nav-link-custom dropdown-toggle {{ request()->routeIs('homepage.news*') || request()->routeIs('homepage.faq') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Informasi <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-custom">
            @php
              $navNewsCats = \App\Models\NewsCategory::getList();
              $navCatIcons = [
                'Berita' => 'bi-newspaper',
                'Pengumuman' => 'bi-megaphone',
                'Agenda' => 'bi-journal-check',
                'Informasi Akademik Inklusif' => 'bi-lightbulb-fill',
              ];
            @endphp
            @foreach($navNewsCats as $nc)
              <li><a class="dropdown-item dropdown-item-custom" href="{{ route('homepage.news', ['category' => $nc]) }}"><i class="bi {{ $navCatIcons[$nc] ?? 'bi-bookmark-star' }}"></i> {{ $nc }}</a></li>
            @endforeach
            <li><a class="dropdown-item dropdown-item-custom" href="{{ route('homepage.faq') }}"><i class="bi bi-question-circle"></i> FAQ Informasi</a></li>
          </ul>
        </li>

        <!-- 8. Kontak -->
        <li class="nav-item">
          <a href="{{ route('homepage.kontak') }}" class="nav-link nav-link-custom {{ request()->routeIs('homepage.kontak') ? 'active' : '' }}">Kontak</a>
        </li>
      </ul>

      <!-- CTA Buttons -->
      <div class="d-flex align-items-center gap-2 mt-3 mt-xl-0">
        <a href="https://pmb.uis.ac.id/" target="_blank" rel="noopener noreferrer" class="btn-pmb-nav" title="Penerimaan Mahasiswa Baru UIS">
          <i class="bi bi-pencil-square"></i>
          <span>PMB</span>
        </a>
        <a href="{{ route('login') }}" class="btn-portal-nav" title="Login">
          <i class="bi bi-box-arrow-in-right"></i>
          <span>Login</span>
        </a>
      </div>
    </div>
  </div>
</nav>
