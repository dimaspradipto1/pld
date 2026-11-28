<!-- ═══════════════════════════════════════════════
     FOOTER — ULD / PLD UIS
═══════════════════════════════════════════════ -->
<footer class="footer-main">
  <div class="container">
    <div class="row g-5">
      <!-- Brand -->
      <div class="col-lg-4">
        <a href="{{ route('homepage') }}" class="footer-logo mb-3 d-inline-flex align-items-center gap-2 text-decoration-none">
          <img src="{{ $themeSetting?->logo_url ?? asset('assets/img/logouis.png') }}" alt="{{ $themeSetting?->header_title ?: 'Logo ULD UIS' }}" style="height: 46px; width: auto; object-fit: contain;">
          <div class="d-flex flex-column">
            <span class="footer-brand-title" style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 15.5px; color: {{ $themeSetting?->footer_heading_color ?: '#F2C14E' }}; letter-spacing: 0.4px; line-height: 1.15;">{{ $themeSetting?->header_title ?: 'PUSAT LAYANAN DISABILITAS' }}</span>
            <span class="footer-brand-subtitle" style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 600; font-size: 11px; color: {{ $themeSetting?->footer_text_color ?: '#ffffff' }}; letter-spacing: 0.3px; opacity: 0.9;">{{ $themeSetting?->header_subtitle ?: 'UNIVERSITAS IBNU SINA' }}</span>
          </div>
        </a>
        <p class="footer-desc">
          {{ $themeSetting?->footer_description ?: 'Unit Layanan Disabilitas Universitas Ibnu Sina berdedikasi mewujudkan ekosistem pendidikan tinggi yang inklusif, ramah, aksesibel, dan berkeadilan bagi seluruh mahasiswa disabilitas.' }}
        </p>
        <div class="footer-social">
          <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
          <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
        </div>
      </div>

      <!-- Profil & Layanan Utama -->
      <div class="col-6 col-lg-2">
        <div class="footer-heading">Profil ULD</div>
        <ul class="footer-links">
          <li><a href="{{ route('homepage.sejarah') }}"><i class="bi bi-chevron-right"></i> Sejarah Pembentukan</a></li>
          <li><a href="{{ route('homepage.visi-misi') }}"><i class="bi bi-chevron-right"></i> Visi dan Misi</a></li>
          <li><a href="{{ route('homepage.struktur-organisasi') }}"><i class="bi bi-chevron-right"></i> Struktur Organisasi</a></li>
          <li><a href="{{ route('homepage.tentang') }}"><i class="bi bi-chevron-right"></i> Tugas dan Fungsi</a></li>
          <li><a href="{{ route('homepage') }}#fasilitas-aksesibilitas"><i class="bi bi-chevron-right"></i> Fasilitas Kampus</a></li>
        </ul>
      </div>

      <!-- Layanan & Informasi -->
      <div class="col-6 col-lg-2">
        <div class="footer-heading">Layanan &amp; Data</div>
        <ul class="footer-links">
          <li><a href="{{ route('homepage.layanan') }}"><i class="bi bi-chevron-right"></i> Layanan Utama</a></li>
          <li><a href="{{ route('homepage.program-kerja') }}"><i class="bi bi-chevron-right"></i> Program &amp; Kegiatan</a></li>
          <li><a href="{{ route('homepage.galeri') }}"><i class="bi bi-chevron-right"></i> Dokumentasi Kegiatan</a></li>
          <li><a href="{{ route('homepage.statistik-mahasiswa') }}"><i class="bi bi-chevron-right"></i> Data &amp; Statistik</a></li>
          <li><a href="{{ route('homepage.news') }}"><i class="bi bi-chevron-right"></i> Berita &amp; Informasi</a></li>
        </ul>
      </div>

      <!-- Hubungi ULD -->
      <div class="col-lg-4">
        <div class="footer-heading">Hubungi ULD</div>
        <div class="footer-contact-item">
          <div class="footer-contact-icon"><i class="bi bi-geo-alt"></i></div>
          <div class="footer-contact-text">
            <strong>Alamat Kampus</strong>
            {{ $contact->alamat ?? 'Unit Layanan Disabilitas, Kampus Terpadu UIS, Batam' }}
          </div>
        </div>
        <div class="footer-contact-item">
          <div class="footer-contact-icon"><i class="bi bi-telephone"></i></div>
          <div class="footer-contact-text">
            <strong>Telepon / WhatsApp</strong>
            {{ $contact->no_wa ?? '+62 812 3456 7890' }}
          </div>
        </div>
        <div class="footer-contact-item">
          <div class="footer-contact-icon"><i class="bi bi-envelope"></i></div>
          <div class="footer-contact-text">
            <strong>Email Resmi</strong>
            {{ $contact->email ?? 'info@pld.ac.id' }}
          </div>
        </div>
        <div class="footer-contact-item">
          <div class="footer-contact-icon"><i class="bi bi-clock"></i></div>
          <div class="footer-contact-text">
            <strong>Jam Operasional</strong>
            Senin – Sabtu: 08.00 – 17.00 WIB
          </div>
        </div>
      </div>
    </div>

    <div class="footer-divider"></div>

    <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 footer-bottom">
      <span>{{ $themeSetting?->footer_copyright ?: '© ' . date('Y') . ' PLD — Pelayanan Disabilitas. All rights reserved.' }}</span>
      <div class="d-flex gap-3">
        <a href="{{ route('homepage.kontak') }}">Permohonan Layanan</a>
        <a href="{{ route('homepage.faq') }}">FAQ Informasi</a>
        <a href="{{ route('login') }}" style="color: #F2C14E; font-weight: 700;">Portal Admin</a>
      </div>
    </div>
  </div>
</footer>
