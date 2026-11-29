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
          <li class="nav-heading">Susunan Konten &amp; Layanan PLD</li>

          <!-- Hero Section -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('banner.*') ? '' : 'collapsed' }}" href="{{ route('banner.index') }}">
                  <i class="bi bi-image"></i>
                  <span>Hero Section</span>
              </a>
          </li>

          <!-- Layanan Inklusif -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('layanan-maba.*') || Route::is('layanan-prakuliah.*') || Route::is('layanan-kelas.*') || Route::is('layanan-magang.*') || Route::is('layanan-wisuda.*') || Route::is('layanan.*') || Route::is('permohonan.*') ? '' : 'collapsed' }}" data-bs-target="#layanan-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-person-check"></i><span>Layanan Inklusif</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="layanan-nav" class="nav-content collapse {{ Route::is('layanan-maba.*') || Route::is('layanan-prakuliah.*') || Route::is('layanan-kelas.*') || Route::is('layanan-magang.*') || Route::is('layanan-wisuda.*') || Route::is('layanan.*') || Route::is('permohonan.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('layanan-maba.index') }}" class="{{ Route::is('layanan-maba.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Layanan Mahasiswa Baru</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('layanan-prakuliah.index') }}" class="{{ Route::is('layanan-prakuliah.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Layanan Pendampingan Prakuliah</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('layanan-kelas.index') }}" class="{{ Route::is('layanan-kelas.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Layanan Kelas Inklusif</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('layanan-magang.index') }}" class="{{ Route::is('layanan-magang.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Layanan Magang &amp; KPM</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('layanan-wisuda.index') }}" class="{{ Route::is('layanan-wisuda.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Layanan Wisuda</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('layanan.index') }}" class="{{ Route::is('layanan.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Layanan Inklusif PLD</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('permohonan.index') }}" class="{{ Route::is('permohonan.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Permohonan Layanan</span>
                      </a>
                  </li>
              </ul>
          </li>

          <!-- Volunteer -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('volunteer.*') ? '' : 'collapsed' }}" data-bs-target="#volunteer-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-people-fill"></i><span>Volunteer</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="volunteer-nav" class="nav-content collapse {{ Route::is('volunteer.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('volunteer.index') }}" class="{{ Route::is('volunteer.index') || Route::is('volunteer.show') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Pendaftar Volunteer</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('volunteer.settings') }}" class="{{ Route::is('volunteer.settings*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Konten Halaman Volunteer</span>
                      </a>
                  </li>
              </ul>
          </li>

          <!-- Profil -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('milestone.*') || Route::is('visimisi.*') || Route::is('struktur-organisasi.*') || Route::is('sambutan-dekan.*') || Route::is('about.*') ? '' : 'collapsed' }}" data-bs-target="#profil-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-building"></i><span>Profil</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="profil-nav" class="nav-content collapse {{ Route::is('milestone.*') || Route::is('visimisi.*') || Route::is('struktur-organisasi.*') || Route::is('sambutan-dekan.*') || Route::is('about.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('about.index') }}" class="{{ Route::is('about.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Tentang PLD UIS</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('sambutan-dekan.index') }}" class="{{ Route::is('sambutan-dekan.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Sambutan Pimpinan PLD</span>
                      </a>
                  </li>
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

          <!-- Fasilitas dan Aksesibilitas Kampus -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('sarana.*') ? '' : 'collapsed' }}" href="{{ route('sarana.index') }}">
                  <i class="bi bi-universal-access-circle"></i>
                  <span>Fasilitas &amp; Aksesibilitas</span>
              </a>
          </li>

          <!-- Program Kerja dan Kegiatan -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('program-kerja.*') || Route::is('gallery.*') ? '' : 'collapsed' }}" data-bs-target="#program-kegiatan-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-briefcase"></i><span>Program &amp; Kegiatan</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="program-kegiatan-nav" class="nav-content collapse {{ Route::is('program-kerja.*') || Route::is('gallery.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('program-kerja.index') }}" class="{{ Route::is('program-kerja.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Program Kerja PLD</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('gallery.index') }}" class="{{ Route::is('gallery.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Dokumentasi Kegiatan</span>
                      </a>
                  </li>
              </ul>
          </li>

          <!-- Data dan Statistik -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('admin-statistik-mahasiswa.*') || Route::is('faculty-stat.*') ? '' : 'collapsed' }}" data-bs-target="#data-statistik-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-bar-chart-line"></i><span>Data &amp; Statistik</span><i class="bi bi-chevron-down ms-auto"></i>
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
          <!-- Informasi -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('news.*') || Route::is('faq.*') ? '' : 'collapsed' }}" data-bs-target="#informasi-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-newspaper"></i><span>Informasi</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="informasi-nav" class="nav-content collapse {{ Route::is('news.*') || Route::is('faq.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="{{ route('news.index') }}" class="{{ Route::is('news.index') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Semua Berita</span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('news.create') }}" class="{{ Route::is('news.create') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>Tulis Berita</span>
                      </a>
                  </li>
                  @if($isAdmin)
                  <li>
                      <a href="{{ route('faq.index') }}" class="{{ Route::is('faq.*') ? 'active' : '' }}">
                          <i class="bi bi-circle"></i><span>FAQ Informasi</span>
                      </a>
                  </li>
                  @endif
              </ul>
          </li>
          @endif

          @if($isAdmin)
          <!-- Kontak -->
          <li class="nav-item">
              <a class="nav-link {{ Route::is('contact.*') ? '' : 'collapsed' }}" href="{{ route('contact.index') }}">
                  <i class="bi bi-telephone"></i>
                  <span>Kontak</span>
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
