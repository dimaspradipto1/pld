<?php

namespace Database\Seeders;

use App\Models\About;
use App\Models\Contact;
use App\Models\Faq;
use App\Models\Layanan;
use App\Models\Milestone;
use App\Models\SambutanDekan;
use App\Models\Sarana;
use App\Models\SejarahSetting;
use App\Models\VisiMisi;
use Illuminate\Database\Seeder;

class PanduanPldUisSeeder extends Seeder
{
    /**
     * Sinkronisasi seluruh konten menu PLD UIS berdasarkan dokumen resmi:
     * "Buku Panduan Disabilitas pada Pusat Layanan Disabilitas (PLD) Universitas Ibnu Sina Tahun 2025"
     * (Keputusan Rektor UIS No. 967/UIS.R/SK/X/2025, 10 Oktober 2025).
     */
    public function run(): void
    {
        // 1. TENTANG PLD UIS (About)
        $aboutData = [
            'judul_profil'       => 'Pusat Layanan Disabilitas Universitas Ibnu Sina',
            'deskripsi_profil_1' => '<p>Pusat Layanan Disabilitas (PLD) Universitas Ibnu Sina adalah unit pelaksana resmi yang dibentuk berdasarkan <strong>Keputusan Rektor UIS Nomor: 574/UIS.R/PG/VIII/2025</strong> untuk mewujudkan kampus yang inklusif, aksesibel, ramah, dan bebas dari diskriminasi bagi mahasiswa, dosen, dan tenaga kependidikan penyandang disabilitas.</p>'
                . '<p>Berpedoman pada <strong>Buku Panduan Disabilitas PLD UIS Tahun 2025 (SK Rektor No. 967/UIS.R/SK/X/2025)</strong> dan <strong>Renstra PLD 2025–2030 (No. 966/UIS.R/SK/X/2025)</strong>, PLD UIS bertugas mengoordinasikan dukungan lintas unit guna menjamin pemenuhan hak, asesmen kebutuhan, penyediaan akomodasi yang layak, penyesuaian pembelajaran dan evaluasi akademik, aksesibilitas sarana-prasarana serta TIK, hingga mekanisme penanganan pengaduan dan evaluasi berkala.</p>',
            'deskripsi_profil_2' => null,
            'judul_nilai'        => 'Prinsip Layanan Kampus Inklusif UIS',
            'deskripsi_nilai'    => 'Empat prinsip utama penyelenggaraan layanan disabilitas di lingkungan Universitas Ibnu Sina sesuai Buku Panduan Disabilitas 2025.',
            'nilai_1_judul'      => 'Inklusivitas & Kesetaraan',
            'nilai_1_deskripsi'  => 'Menjamin pemenuhan hak pendidikan tinggi tanpa diskriminasi serta kesetaraan partisipasi bagi seluruh mahasiswa penyandang disabilitas.',
            'nilai_1_icon'       => 'bi-universal-access-circle',
            'nilai_2_judul'      => 'Akomodasi yang Layak',
            'nilai_2_deskripsi'  => 'Menyediakan asesmen kebutuhan, penyesuaian pembelajaran & evaluasi, pendampingan, serta aksesibilitas sarana-prasarana dan TIK.',
            'nilai_2_icon'       => 'bi-shield-check',
            'nilai_3_judul'      => 'Humanis & Melindungi',
            'nilai_3_deskripsi'  => 'Menghadirkan layanan konseling, rujukan medis/psikososial, serta kanal pengaduan yang aman, konfidensial, dan bermartabat.',
            'nilai_3_icon'       => 'bi-heart-pulse-fill',
            'nilai_4_judul'      => 'Kolaborasi Lintas Unit',
            'nilai_4_deskripsi'  => 'Menguatkan sinergi fakultas, program studi, dosen, tenaga kependidikan, keluarga, komunitas disabilitas, dan dunia kerja.',
            'nilai_4_icon'       => 'bi-people-fill',
        ];

        $about = About::first();
        if ($about) {
            $about->update($aboutData);
        } else {
            About::create($aboutData);
        }

        // 2. SAMBUTAN PIMPINAN PLD (Kata Pengantar Ketua PLD UIS — Halaman vii)
        $sambutanData = [
            'nama_dekan'      => 'Dr. Fitri Sari Dewi, S.KM., M.KKK',
            'jabatan_dekan'   => 'Ketua Pusat Layanan Disabilitas (PLD) Universitas Ibnu Sina · NUP: 777 0608 455',
            'kutipan_singkat' => 'Universitas Ibnu Sina meneguhkan diri sebagai kampus yang ramah disabilitas dan berkomitmen mewujudkan layanan pendidikan yang inklusif, adil, dan bebas dari diskriminasi.',
            'sambutan_dekan'  => '<p>Puji syukur ke hadirat Allah SWT atas limpahan rahmat dan karunia-Nya. Universitas Ibnu Sina (UIS) meneguhkan diri sebagai kampus yang ramah disabilitas dan berkomitmen mewujudkan layanan pendidikan yang inklusif, adil, dan bebas dari diskriminasi. Kehadiran Buku Panduan Disabilitas ini diharapkan menjadi acuan praktis bagi seluruh sivitas akademika baik mahasiswa penyandang disabilitas, dosen, maupun tenaga kependidikan dalam melaksanakan dan mendampingi proses pembelajaran inklusif di lingkungan UIS.</p>'
                . '<p>Buku panduan ini merangkum prinsip, prosedur, serta bentuk akomodasi yang layak untuk memastikan setiap mahasiswa memperoleh kesempatan belajar yang setara. Kami mendorong pemanfaatan panduan ini secara konsisten di tingkat fakultas, program studi, dan unit layanan, serta pembaruan berkelanjutan sesuai kebutuhan dan perkembangan regulasi.</p>'
                . '<p>Ucapan terima kasih kami sampaikan kepada Bapak Rektor (<strong>Dr. Ir. Larisang, S.T., M.T., IPU</strong>) beserta jajaran pimpinan, para Dekan dan Ketua Program Studi, serta seluruh Tim Pusat Layanan Disabilitas (PLD) UIS yang telah bekerja keras, khususnya Tim Penyusun yang memberikan dukungan penuh hingga tersusunnya panduan ini. Semoga panduan ini membantu seluruh pihak dalam penyelenggaraan pendidikan inklusif dan menjadi pijakan kuat bagi terciptanya ekosistem kampus yang aman, aksesibel, dan memberdayakan.</p>'
                . '<p><em>Batam, 10 Oktober 2025 — Ketua PLD Universitas Ibnu Sina</em></p>',
        ];

        $sambutan = SambutanDekan::first();
        if ($sambutan) {
            $sambutan->update($sambutanData);
        } else {
            SambutanDekan::create($sambutanData);
        }

        // 3. SEJARAH PEMBENTUKAN & MILESTONE
        $sejarah = SejarahSetting::current();
        $sejarah->update([
            'label_seksi'        => 'Jejak Langkah PLD UIS',
            'judul_utama'        => 'Sejarah & Dasar Hukum',
            'judul_sorotan'      => 'PLD Universitas Ibnu Sina',
            'paragraf_1'         => '<p>Pendidikan inklusif berangkat dari kesadaran hak asasi manusia sesuai <strong>Pasal 31 UUD 1945</strong>, <strong>UU No. 20 Tahun 2003</strong> tentang Sistem Pendidikan Nasional, <strong>UU No. 8 Tahun 2016</strong> tentang Penyandang Disabilitas, <strong>Permenristekdikti No. 46 Tahun 2017</strong> tentang Pendidikan Khusus dan Layanan Khusus di Perguruan Tinggi, serta <strong>Permendikbud No. 3 Tahun 2020</strong> tentang Standar Nasional Pendidikan Tinggi.</p>'
                . '<p>Sebagai wujud nyata komitmen tersebut, Universitas Ibnu Sina secara resmi membentuk <strong>Pusat Layanan Disabilitas (PLD)</strong> melalui <strong>SK Rektor No. 574/UIS.R/PG/VIII/2025</strong> (Agustus 2025), dilanjutkan penetapan <strong>Renstra PLD 2025–2030 (No. 966/UIS.R/SK/X/2025)</strong> dan <strong>Buku Panduan Disabilitas PLD UIS (SK Rektor No. 967/UIS.R/SK/X/2025)</strong> pada 10 Oktober 2025.</p>',
            'paragraf_2'         => null,
            'komitmen_judul'     => 'SK Rektor No. 967/UIS.R/SK/X/2025',
            'komitmen_subjudul'  => 'Ditetapkan di Batam, 10 Oktober 2025',
            'komitmen_deskripsi' => 'Seluruh pimpinan fakultas, program studi, dan unit kerja di lingkungan Universitas Ibnu Sina mengadopsi ketentuan Buku Panduan Disabilitas ke dalam SOP masing-masing unit guna menjamin akomodasi yang layak dan ekosistem kampus bebas diskriminasi.',
        ]);

        Milestone::query()->delete();
        $milestones = [
            [
                'tahun'     => 2025,
                'judul'     => 'Agustus 2025 — Pembentukan Resmi Unit PLD UIS',
                'deskripsi' => 'Universitas Ibnu Sina resmi membentuk Unit Pusat Layanan Disabilitas (PLD) berdasarkan SK Rektor Nomor: 574/UIS.R/PG/VIII/2025 sebagai unit pelaksana layanan pendidikan inklusif.',
            ],
            [
                'tahun'     => 2025,
                'judul'     => '10 Oktober 2025 — Penetapan Renstra & Buku Panduan Disabilitas UIS',
                'deskripsi' => 'Rektor UIS menetapkan Renstra PLD 2025–2030 (No. 966/UIS.R/SK/X/2025) dan Buku Panduan Disabilitas PLD UIS (No. 967/UIS.R/SK/X/2025), disertai pembangunan fasilitas Ramp, Jalur Khusus, dan Lift Disabilitas di Gedung C dan F.',
            ],
            [
                'tahun'     => 2026,
                'judul'     => 'TA 2026/2027 — Pembukaan Perdana PMB Jalur Disabilitas UIS',
                'deskripsi' => 'Untuk pertama kalinya Universitas Ibnu Sina membuka Penerimaan Mahasiswa Baru (PMB) melalui jalur disabilitas, dilengkapi layanan pendampingan admisi, asesmen dukungan keluarga, orientasi prakuliah, kelas inklusif, magang/KPM, hingga wisuda aksesibel.',
            ],
        ];
        foreach ($milestones as $m) {
            Milestone::create($m);
        }

        // 4. VISI, MISI, TUJUAN & TATA NILAI
        VisiMisi::query()->delete();
        $visiMisiItems = [
            // Visi
            ['tipe' => 'visi', 'urutan' => 1, 'isi' => 'Menjadi Pusat Layanan Disabilitas yang unggul, inklusif, adaptif, dan berkeadilan dalam mewujudkan ekosistem pendidikan tinggi ramah disabilitas dan bebas diskriminasi di Universitas Ibnu Sina.'],
            // Misi
            ['tipe' => 'misi', 'urutan' => 1, 'isi' => 'Menyelenggarakan layanan asesmen kebutuhan, pendampingan mahasiswa baru, prakuliah, kelas inklusif, magang/KPM, hingga wisuda dengan akomodasi yang layak.'],
            ['tipe' => 'misi', 'urutan' => 2, 'isi' => 'Mengoordinasikan penyediaan dan pemeliharaan aksesibilitas sarana-prasarana fisik (ramp, lift disabilitas, jalur khusus, guiding block, toilet aksesibel, signage Braille) serta teknologi informasi yang aksesibel.'],
            ['tipe' => 'misi', 'urutan' => 3, 'isi' => 'Menyelenggarakan sosialisasi, pelatihan, dan pendampingan implementasi pendidikan inklusif bagi dosen, tenaga kependidikan, serta sivitas akademika Universitas Ibnu Sina.'],
            ['tipe' => 'misi', 'urutan' => 4, 'isi' => 'Membangun kemitraan strategis dengan komunitas peduli disabilitas, instansi pemerintah, fasilitas kesehatan, dan dunia kerja serta melaksanakan monitoring, evaluasi, dan pengelolaan kanal pengaduan secara berkala.'],
            // Tujuan
            ['tipe' => 'tujuan', 'urutan' => 1, 'isi' => 'Menjamin pemenuhan hak, aksesibilitas, akomodasi yang layak, dan perlindungan dari diskriminasi bagi mahasiswa, dosen, dan tenaga kependidikan penyandang disabilitas di lingkungan UIS.'],
            ['tipe' => 'tujuan', 'urutan' => 2, 'isi' => 'Memberikan acuan operasional baku bagi fakultas, program studi, dan unit layanan dalam menyelenggarakan pembelajaran, evaluasi akademik, serta layanan kemahasiswaan yang inklusif.'],
            ['tipe' => 'tujuan', 'urutan' => 3, 'isi' => 'Memastikan setiap mahasiswa penyandang disabilitas memperoleh dukungan mulai dari seleksi PMB, orientasi prakuliah, perkuliahan, magang/KPM, hingga kelulusan dan wisuda secara aman, nyaman, dan setara.'],
            ['tipe' => 'tujuan', 'urutan' => 4, 'isi' => 'Mewujudkan tata kelola layanan inklusif yang akuntabel melalui pelaporan berkala setiap semester kepada Rektor serta penyempurnaan layanan berkelanjutan.'],
            // Tata Nilai
            ['tipe' => 'tata_nilai', 'urutan' => 1, 'isi' => 'Inklusivitas: Menjamin hak pendidikan tanpa diskriminasi dan kesetaraan partisipasi bagi setiap sivitas akademika.'],
            ['tipe' => 'tata_nilai', 'urutan' => 2, 'isi' => 'Aksesibilitas: Menghadirkan lingkungan fisik, ruang belajar, dan layanan informasi yang mudah diakses seluruh ragam disabilitas.'],
            ['tipe' => 'tata_nilai', 'urutan' => 3, 'isi' => 'Humanis & Empati: Melayani dengan ramah, menjaga kerahasiaan, serta menghormati martabat dan keberagaman individu.'],
            ['tipe' => 'tata_nilai', 'urutan' => 4, 'isi' => 'Kolaboratif & Berkelanjutan: Bersinergi lintas unit kampus, keluarga, dan mitra demi perbaikan mutu layanan yang berkesinambungan.'],
        ];
        foreach ($visiMisiItems as $vm) {
            VisiMisi::create($vm);
        }

        // 5. LAYANAN UTAMA (4 Layanan Resmi sesuai Bab III Buku Panduan Disabilitas UIS 2025)
        Layanan::query()->delete();
        $layanans = [
            [
                'icon'        => 'bi-person-plus-fill',
                'judul'       => 'Layanan Mahasiswa Baru (PMB)',
                'dasar_hukum' => 'Bab III.A · PMB Jalur Disabilitas TA 2026/2027',
                'link'        => null,
                'deskripsi'   => '<p>Pada tahun akademik 2026/2027, Universitas Ibnu Sina (UIS) untuk pertama kalinya membuka penerimaan mahasiswa baru melalui <strong>Jalur Disabilitas</strong>. Setiap calon mahasiswa penyandang disabilitas berhak mendapatkan bantuan teknis dan akomodasi yang layak agar dapat mengikuti seluruh proses seleksi secara setara.</p>',
                'rincian'     => "Pendampingan proses pendaftaran langkah demi langkah (pembayaran hingga pengisian formulir admisi daring)\nPenyediaan pendamping tes seleksi disesuaikan ragam disabilitas (Tuna Rungu, Tuna Daksa, Tuna Grahita)\nPenyelenggaraan Asesmen Dukungan Keluarga bersama wali pada hari tes TPA, Wawancara, dan Kesehatan\nPemetaan kebutuhan awal dan rencana akomodasi studi sejak diterima sebagai mahasiswa UIS",
                'urutan'      => 1,
                'aktif'       => true,
            ],
            [
                'icon'        => 'bi-compass-fill',
                'judul'       => 'Pendampingan Prakuliah (PKKMB)',
                'dasar_hukum' => 'Bab III.B · Orientasi Kampus Inklusif',
                'link'        => null,
                'deskripsi'   => '<p>Untuk membantu adaptasi mahasiswa baru penyandang disabilitas terhadap lingkungan kampus, PLD UIS menyelenggarakan <strong>Orientasi Kampus Inklusif</strong> menjelang kegiatan Pengenalan Kehidupan Kampus bagi Mahasiswa Baru (PKKMB) Universitas Ibnu Sina.</p>',
                'rincian'     => "Pengenalan hak mahasiswa disabilitas dan prosedur layanan resmi PLD UIS\nPengenalan rute aksesibel kampus (ramp, lift Gedung C & F, jalur khusus, titik kumpul)\nPelatihan tata cara pengajuan permohonan akomodasi dan kanal pengaduan\nSimulasi situasi kelas serta penyiapan Tim Pendamping Prakuliah paling lambat H-1 PKKMB",
                'urutan'      => 2,
                'aktif'       => true,
            ],
            [
                'icon'        => 'bi-mortarboard-fill',
                'judul'       => 'Layanan Kelas Inklusif & Evaluasi',
                'dasar_hukum' => 'Bab III.C · Pedoman Pembelajaran Adaptif',
                'link'        => null,
                'deskripsi'   => '<p>PLD UIS memfasilitasi penyesuaian metode pembelajaran, tata ruang kelas, praktikum, serta evaluasi akademik bagi mahasiswa penyandang disabilitas (Tuna Rungu, Tuna Daksa, Tuna Grahita, Tunanetra, ASD, dan kesulitan belajar khusus) sesuai asesmen kebutuhan masing-masing.</p>',
                'rincian'     => "Tuna Rungu: tempat duduk baris depan, satu pembicara bergiliran, instruksi tertulis & ringkasan materi, izin rekam suara, waktu tambahan kuis\nTuna Daksa: tata ruang ramah kursi roda, toleransi perpindahan kelas, adaptasi praktikum, pendamping pencatat, waktu tambahan & opsi ujian lisan\nTuna Grahita: instruksi langkah demi langkah, pemecahan tugas bertahap, contoh acuan, rubrik transparan, konsultasi rutin terjadwal\nKonsultasi & pelatihan pembelajaran inklusif bagi dosen dan tenaga kependidikan",
                'urutan'      => 3,
                'aktif'       => true,
            ],
            [
                'icon'        => 'bi-award-fill',
                'judul'       => 'Pendampingan Magang, KPM & Wisuda',
                'dasar_hukum' => 'Bab III.D & E · Layanan Akhir Studi',
                'link'        => null,
                'deskripsi'   => '<p>PLD UIS memastikan mahasiswa penyandang disabilitas dapat mengikuti kegiatan <strong>Magang dan Kuliah Pengabdian Masyarakat (KPM)</strong> secara penuh serta menjalani prosesi <strong>Wisuda</strong> dengan aman, nyaman, dan aksesibel.</p>',
                'rincian'     => "Penyelenggaraan FGD Orientasi Magang & KPM untuk memetakan kebutuhan lapangan\nKoordinasi bersama panitia KPM terkait pemilihan lokasi aksesibel, jarak, dan komposisi kelompok\nPendampingan administrasi dan konfirmasi kebutuhan akomodasi sejak awal pendaftaran wisuda\nAkses khusus hari Wisuda: jalur masuk, posisi duduk, akses naik-turun panggung, dan bantuan petugas Universitas/Fakultas",
                'urutan'      => 4,
                'aktif'       => true,
            ],
        ];
        foreach ($layanans as $l) {
            Layanan::create($l);
        }

        // 6. FASILITAS & AKSESIBILITAS KAMPUS (Sesuai Bab II.A Halaman 5-7 — pertahankan gambar yg sudah diupload jika ada)
        Sarana::ensureColumns();
        $existingSaranas = Sarana::orderBy('urutan')->orderBy('id')->get()->values();
        $saranaPayload = [
            [
                'icon'      => 'bi-building-up',
                'nama'      => 'Lift Disabilitas Gedung C & F',
                'deskripsi' => '<p>Pembangunan dan penyediaan <strong>Lift Disabilitas di Gedung C dan Gedung F</strong> sebagai akses vertikal utama bagi pengguna kursi roda, kruk, tongkat, serta mahasiswa dengan hambatan mobilitas sementara maupun permanen.</p><p>Lift di Gedung F telah selesai dibangun dan beroperasi, sementara pembangunan Lift Gedung C terus berjalan untuk menunjang akses menuju Kantor PLD di Gedung C Lantai 2 dan ruang perkuliahan.</p>',
                'urutan'    => 1,
                'is_active' => true,
            ],
            [
                'icon'      => 'bi-universal-access-circle',
                'nama'      => 'Ramp (Tangga Landai) & Handrail',
                'deskripsi' => '<p>Penyediaan <strong>ramp (tangga landai)</strong> yang dilengkapi pegangan tangan (<em>handrail</em>) untuk memudahkan pengguna kursi roda, kruk, dan alat bantu gerak mengakses gedung, selasar, maupun ruang perkuliahan secara aman dan mandiri.</p>',
                'urutan'    => 2,
                'is_active' => true,
            ],
            [
                'icon'      => 'bi-signpost-split-fill',
                'nama'      => 'Jalur Khusus Disabilitas & Guiding Block',
                'deskripsi' => '<p>Penyediaan <strong>jalur khusus disabilitas</strong> pada permukaan jalan untuk memudahkan akses kursi roda tanpa hambatan, dilengkapi <em>guiding block</em> (jalur pemandu tunanetra) serta jalur evakuasi dan titik kumpul (<em>assembly point</em>) yang inklusif.</p>',
                'urutan'    => 3,
                'is_active' => true,
            ],
            [
                'icon'      => 'bi-p-circle-fill',
                'nama'      => 'Toilet Aksesibel & Area Parkir Prioritas',
                'deskripsi' => '<p>Fasilitas <strong>toilet ramah disabilitas</strong> yang lapang dengan pegangan pengaman serta penyediaan <strong>area parkir prioritas</strong> berpenanda khusus yang dekat dengan pintu masuk gedung guna mempermudah mobilitas sivitas penyandang disabilitas.</p>',
                'urutan'    => 4,
                'is_active' => true,
            ],
            [
                'icon'      => 'bi-sign-turn-right-fill',
                'nama'      => 'Signage Ramah Disabilitas (Braille & Piktogram)',
                'deskripsi' => '<p>Penunjuk arah, rambu aksesibilitas kursi roda, papan informasi titik kumpul evakuasi, dan <em>signage</em> ruangan ramah disabilitas termasuk huruf Braille dan piktogram berkontras tinggi di area kampus Universitas Ibnu Sina.</p>',
                'urutan'    => 5,
                'is_active' => true,
            ],
            [
                'icon'      => 'bi-easel2-fill',
                'nama'      => 'Penataan Ruang Belajar Aksesibel',
                'deskripsi' => '<p>Penataan ruang kelas dan laboratorium dengan pencahayaan memadai, akustik ruang yang mendukung (minim kebisingan), jalur masuk lapang, serta meja dengan ruang kaki cukup agar menunjang mobilitas kursi roda, kruk, tongkat, dan teknologi asistif.</p>',
                'urutan'    => 6,
                'is_active' => true,
            ],
        ];

        foreach ($saranaPayload as $idx => $item) {
            if (isset($existingSaranas[$idx])) {
                $existingSaranas[$idx]->update($item);
            } else {
                Sarana::create($item);
            }
        }

        // 7. KONTAK & JAM OPERASIONAL (Sesuai Halaman ii & Bab IV Halaman 11)
        Contact::ensureSchema();
        $contact = Contact::first();
        $contactData = [
            'alamat'          => 'Kantor PLD: Gedung C Lantai 2, Universitas Ibnu Sina — Jl. Teuku Umar, Lubuk Baja, Kota Batam, Kepulauan Riau',
            'email'           => 'info@uis.ac.id',
            'jam_operasional' => "Hari Kerja (Senin – Jumat): 14.00 – 20.00 WIB\nSabtu, Minggu & Hari Libur Nasional: Tutup",
        ];
        if ($contact) {
            if (empty($contact->no_wa)) {
                $contactData['no_wa'] = '0778-4083113';
            }
            $contact->update($contactData);
        } else {
            $contactData['no_wa'] = '0778-4083113';
            Contact::create($contactData);
        }

        // 8. FAQ INFORMASI & PENJELASAN ISTILAH (Bab I.C & Bab II–IV Panduan)
        Faq::query()->delete();
        $faqs = [
            [
                'category' => 'Layanan & Prosedur',
                'question' => 'Di mana lokasi kantor dan jam operasional Pusat Layanan Disabilitas (PLD) UIS?',
                'answer'   => 'Kantor Pusat Layanan Disabilitas (PLD) Universitas Ibnu Sina berlokasi di <strong>Gedung C Lantai 2</strong>, Jl. Teuku Umar, Lubuk Baja, Kota Batam. Layanan konsultasi, pendampingan, dan pelaporan hambatan dibuka pada <strong>hari dan jam kerja pukul 14.00 – 20.00 WIB</strong>.',
            ],
            [
                'category' => 'Penerimaan Mahasiswa Baru',
                'question' => 'Apakah Universitas Ibnu Sina membuka PMB Jalur Disabilitas?',
                'answer'   => 'Ya. Mulai <strong>Tahun Akademik 2026/2027</strong>, Universitas Ibnu Sina membuka penerimaan mahasiswa baru melalui Jalur Disabilitas. PLD mendampingi proses pendaftaran daring, menyediakan pendamping tes sesuai ragam disabilitas (Tuna Rungu, Tuna Daksa, Tuna Grahita), serta menyelenggarakan <em>Asesmen Dukungan Keluarga</em> bersama wali pada hari tes TPA, Wawancara, dan Kesehatan.',
            ],
            [
                'category' => 'Layanan & Prosedur',
                'question' => 'Bagaimana cara mahasiswa mengajukan akomodasi pembelajaran atau melaporkan hambatan aksesibilitas?',
                'answer'   => 'Mahasiswa dapat mengisi formulir permohonan layanan melalui halaman <strong>Kontak</strong> di website resmi PLD UIS (<code>pld.uis.ac.id</code>) atau datang langsung ke Kantor PLD di Gedung C Lantai 2 (14.00 – 20.00 WIB). Tim PLD akan melakukan asesmen kebutuhan dan berkoordinasi dengan Fakultas/Program Studi terkait.',
            ],
            [
                'category' => 'Istilah Disabilitas',
                'question' => 'Apa pengertian Disabilitas dan Mahasiswa Disabilitas menurut Buku Panduan UIS?',
                'answer'   => '<strong>Disabilitas</strong> adalah kondisi hambatan pada fungsi atau aktivitas tertentu yang memerlukan dukungan khusus (alat bantu, penyesuaian lingkungan, teknik alternatif, atau teknologi asistif) agar dapat belajar dan berpartisipasi secara penuh dan setara. <strong>Mahasiswa disabilitas</strong> adalah peserta didik yang membutuhkan akomodasi dan penyesuaian tersebut dalam proses pendidikan tinggi.',
            ],
            [
                'category' => 'Istilah Disabilitas',
                'question' => 'Apa perbedaan Tunanetra (Low Vision & Blind) serta Tunarungu (Hard of Hearing & Deaf)?',
                'answer'   => '<strong>Tunanetra</strong> meliputi kurang lihat (<em>low vision</em>) yang masih memiliki sisa penglihatan dengan bantuan khusus, serta buta (<em>blind</em>) yang mengandalkan Braille, audio, atau media non-visual. <strong>Tunarungu</strong> mencakup kurang dengar (<em>hard of hearing</em>) yang umumnya terbantu alat bantu dengar, serta tuli (<em>deaf</em>) yang memerlukan layanan komunikasi khusus seperti Juru Bahasa Isyarat dan instruksi visual.',
            ],
            [
                'category' => 'Istilah Disabilitas',
                'question' => 'Apa yang dimaksud dengan Tunadaksa, ASD (Autism Spectrum Disorder), dan Kesulitan Belajar Khusus?',
                'answer'   => '<strong>Tunadaksa</strong> adalah hambatan fisik/motorik yang memerlukan alat bantu gerak (kursi roda, kruk, tongkat, prostesis) atau adaptasi ruang. <strong>ASD</strong> adalah kondisi spektrum perkembangan terkait interaksi sosial, komunikasi, rutinitas, dan sensitivitas sensorik. <strong>Kesulitan Belajar Khusus</strong> (seperti disleksia, disgrafia, diskalkulia) terjadi pada individu dengan kecerdasan rata-rata atau di atas rata-rata yang mengalami hambatan pada keterampilan akademik inti tertentu.',
            ],
            [
                'category' => 'Layanan Akademik',
                'question' => 'Apakah mahasiswa penyandang disabilitas tetap mengikuti Magang, KPM, dan Wisuda?',
                'answer'   => 'Ya, mahasiswa penyandang disabilitas mengikuti Magang dan KPM secara penuh tanpa penempatan khusus yang memisahkan mereka. PLD menyelenggarakan <strong>FGD Orientasi Magang & KPM</strong> dan berkoordinasi dengan panitia untuk memastikan lokasi yang aksesibel. Untuk <strong>Wisuda</strong>, PLD memfasilitasi pendampingan administrasi serta akses khusus jalur masuk, posisi duduk, dan naik-turun panggung.',
            ],
        ];
        foreach ($faqs as $f) {
            Faq::create($f);
        }
    }
}
