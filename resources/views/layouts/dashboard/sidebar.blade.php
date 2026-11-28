  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

      <ul class="sidebar-nav" id="sidebar-nav">

          <!-- Dashboard -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('dashboard') ? '' : 'collapsed' }}" href="{{ route('dashboard') }}">
                  <i class="bi bi-grid"></i>
                  <span>Dashboard</span>
              </a>
          </li><!-- End Dashboard Nav -->

          @php
              $currentUser = Auth::user();
              $isAdmin = $currentUser?->isAdmin();
              $isPenulis = $currentUser?->hasExactRole('penulis');
              $isOrganisasi = $currentUser?->hasExactRole('organisasi');
          @endphp

          @if($isAdmin)
          <li class="nav-heading">Susunan Konten &amp; Layanan ULD</li>

          <!-- Bagian 1. Hero Section -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('banner.*') ? '' : 'collapsed' }}" href="{{ route('banner.index') }}">
                  <i class="bi bi-image"></i>
                  <span>1. Hero Section</span>
              </a>
          </li>

          <!-- Tentang ULD & Sambutan (Bawah Hero) -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('about.*') || Route::is('sambutan-dekan.*') ? '' : 'collapsed' }}" data-bs-target="#tentang-uld-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-info-circle"></i><span>Tentang ULD &amp; Sambutan</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="tentang-uld-nav" class="nav-content collapse {{ Route::is('about.*') || Route::is('sambutan-dekan.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('about.index') }}" class="{{ Route::is('about.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Tentang ULD UIS</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('sambutan-dekan.index') }}" class="{{ Route::is('sambutan-dekan.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Sambutan Pimpinan ULD</span>
                      </a>
                  </li>
              </ul>
          </li>

          <!-- Bagian 2. Layanan Utama -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('layanan.*') || Route::is('volunteer.*') ? '' : 'collapsed' }}" data-bs-target="#layanan-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-person-raised-hand"></i><span>2. Layanan Utama</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="layanan-nav" class="nav-content collapse {{ Route::is('layanan.*') || Route::is('volunteer.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('layanan.index') }}" class="{{ Route::is('layanan.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Empat Pilar Layanan Utama</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('volunteer.index') }}" class="{{ Route::is('volunteer.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Permohonan &amp; Volunteer</span>
                      </a>
                  </li>
              </ul>
          </li>

          <!-- Bagian 3. Profil -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('milestone.*') || Route::is('visimisi.*') || Route::is('struktur-organisasi.*') ? '' : 'collapsed' }}" data-bs-target="#profil-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-building-check"></i><span>3. Profil</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="profil-nav" class="nav-content collapse {{ Route::is('milestone.*') || Route::is('visimisi.*') || Route::is('struktur-organisasi.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('milestone.index') }}" class="{{ Route::is('milestone.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Sejarah Pembentukan</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('visimisi.index') }}" class="{{ Route::is('visimisi.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Visi dan Misi</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('struktur-organisasi.index') }}" class="{{ Route::is('struktur-organisasi.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Struktur Organisasi</span>
                      </a>
                  </li>
              </ul>
          </li>

          <!-- Bagian 4. Fasilitas dan Aksesibilitas Kampus -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('sarana.*') ? '' : 'collapsed' }}" href="{{ route('sarana.index') }}">
                  <i class="bi bi-universal-access-circle"></i>
                  <span>4. Fasilitas &amp; Aksesibilitas</span>
              </a>
          </li>

          <!-- Bagian 5. Program Kerja dan Kegiatan -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('program-kerja.*') || Route::is('gallery.*') ? '' : 'collapsed' }}" data-bs-target="#program-kegiatan-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-briefcase"></i><span>5. Program &amp; Kegiatan</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="program-kegiatan-nav" class="nav-content collapse {{ Route::is('program-kerja.*') || Route::is('gallery.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('program-kerja.index') }}" class="{{ Route::is('program-kerja.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Program Kerja ULD</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('gallery.index') }}" class="{{ Route::is('gallery.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Dokumentasi Kegiatan</span>
                      </a>
                  </li>
              </ul>
          </li>

          <!-- Bagian 6. Data dan Statistik -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('admin-statistik-mahasiswa.*') || Route::is('faculty-stat.*') ? '' : 'collapsed' }}" data-bs-target="#data-statistik-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-bar-chart-line"></i><span>6. Data &amp; Statistik</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="data-statistik-nav" class="nav-content collapse {{ Route::is('admin-statistik-mahasiswa.*') || Route::is('faculty-stat.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('admin-statistik-mahasiswa.index') }}" class="{{ Route::is('admin-statistik-mahasiswa.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Data Mahasiswa &amp; Dukungan</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('faculty-stat.index') }}" class="{{ Route::is('faculty-stat.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Ringkasan Angka Agregat</span>
                      </a>
                  </li>
              </ul>
          </li>
          @elseif($isOrganisasi)
          <!-- Menu Khusus Role Organisasi Mahasiswa -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('organisasi-mahasiswa.*') ? '' : 'collapsed' }}" href="{{ route('organisasi-mahasiswa.index') }}">
                  <i class="bi bi-people-fill"></i><span>Organisasi Mahasiswa</span>
              </a>
          </li>
          @endif

          @if($isAdmin || $isPenulis)
          <!-- Bagian 7. Berita dan Informasi -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('news.*') || Route::is('faq.*') ? '' : 'collapsed' }}" data-bs-target="#informasi-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-newspaper"></i><span>7. Berita &amp; Informasi</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="informasi-nav" class="nav-content collapse {{ Route::is('news.*') || Route::is('faq.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('news.index') }}" class="{{ Route::is('news.index') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Semua Berita &amp; Informasi</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('news.create') }}" class="{{ Route::is('news.create') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Tulis Berita / Informasi</span>
                      </a>
                  </li>
                  @if($isAdmin)
                  <li>
                      <a href="{{ route('faq.index') }}" class="{{ Route::is('faq.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>FAQ Akademik Inklusif</span>
                      </a>
                  </li>
                  @endif
              </ul>
          </li>
          @endif

          @if($isAdmin)
          <!-- Bagian 8. Hubungi ULD -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('contact.*') ? '' : 'collapsed' }}" href="{{ route('contact.index') }}">
                  <i class="bi bi-telephone"></i>
                  <span>8. Hubungi ULD</span>
              </a>
          </li>
          @endif

          <li class="nav-heading">Pengaturan &amp; Administrator</li>

          <li class="nav-item">
              <a class="nav-link {{ Route::is('user.my-profile') || Route::is('profil.*') ? '' : 'collapsed' }}" href="{{ route('user.my-profile') }}">
                  <i class="bi bi-person"></i>
                  <span>Profil Akun</span>
              </a>
          </li>

          @if($isAdmin)
          <li class="nav-item">
              <a class="nav-link {{ Route::is('user.*') && !Route::is('user.my-profile') ? '' : 'collapsed' }}" href="{{ route('user.index') }}">
                  <i class="bi bi-people"></i>
                  <span>Manajemen Pengguna</span>
              </a>
          </li>

          <li class="nav-item">
              <a class="nav-link {{ Route::is('theme.*') ? '' : 'collapsed' }}" href="{{ route('theme.index') }}">
                  <i class="bi bi-palette-fill"></i>
                  <span>Warna Header, Footer &amp; Layout</span>
              </a>
          </li>
          @endif

      </ul>

  </aside>
