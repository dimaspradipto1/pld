<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\About;

class AboutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        About::truncate();

        About::create([
            // Profil PLD
            'judul_profil'       => 'Pusat Layanan Disabilitas Universitas Ibnu Sina',
            'deskripsi_profil_1' => '<p>Pusat Layanan Disabilitas (PLD) Universitas Ibnu Sina adalah unit kelembagaan resmi yang berkomitmen mewujudkan ekosistem pendidikan tinggi yang inklusif, aksesibel, ramah, dan berkeadilan bagi seluruh mahasiswa penyandang disabilitas.</p>',
            'deskripsi_profil_2' => '<p>Berlandaskan Undang-Undang Nomor 8 Tahun 2016 tentang Penyandang Disabilitas dan Permendikbudristek Nomor 48 Tahun 2023 tentang Akomodasi yang Layak, PLD Universitas Ibnu Sina menyelenggarakan asesmen kebutuhan terintegrasi PDDikti, pendampingan akademik (Inclusive Buddy & JBI BISINDO), penyediaan teknologi asistif, serta layanan konseling dan advokasi karier.</p>',

            // Visi
            'visi_judul' => 'Visi PLD UIS',
            'visi_icon'  => 'bi-eye',
            'visi'       => 'Menjadi Pusat Layanan Disabilitas perguruan tinggi yang unggul, adaptif, dan berdaya saing nasional dalam mewujudkan ekosistem akademik inklusif berlandaskan kesetaraan, kemandirian, dan integritas.',

            // Misi
            'misi_judul' => 'Misi PLD UIS',
            'misi_icon'  => 'bi-rocket-takeoff',
            'misi'       => "Menyelenggarakan layanan asesmen fungsional, pendampingan akademik, dan konseling psikososial yang terstandar bagi mahasiswa penyandang disabilitas.\nMengembangkan infrastruktur aksesibilitas fisik, teknologi asistif pembelajaran (Assistive Learning Hub), dan penyesuaian evaluasi akademik yang layak.\nMeningkatkan kapasitas dosen, tenaga kependidikan, dan relawan mahasiswa (Inclusive Buddy) dalam pelayanan serta pengajaran inklusif.\nMenjalin kemitraan strategis dengan kementerian, organisasi disabilitas, dan dunia usaha/industri (DUDI) guna memperluas peluang magang serta karier lulusan.",

            // Nilai Budaya Civitas
            'judul_nilai'     => 'Nilai Budaya Civitas PLD',
            'deskripsi_nilai' => 'Prinsip dasar yang melandasi seluruh pelayanan, pendampingan, dan advokasi inklusif di lingkungan Universitas Ibnu Sina.',

            // Nilai 1 — Inklusivitas
            'nilai_1_judul'     => 'Inklusivitas',
            'nilai_1_deskripsi' => 'Menerima dan merangkul keberagaman kemampuan dengan perlakuan setara, bermartabat, serta tanpa diskriminasi.',
            'nilai_1_icon'      => 'bi-universal-access',

            // Nilai 2 — Aksesibilitas
            'nilai_2_judul'     => 'Aksesibilitas',
            'nilai_2_deskripsi' => 'Menyediakan fasilitas fisik, teknologi bantu, dan materi pembelajaran yang mudah dijangkau serta dimanfaatkan.',
            'nilai_2_icon'      => 'bi-key-fill',

            // Nilai 3 — Empati & Humanis
            'nilai_3_judul'     => 'Empati & Humanis',
            'nilai_3_deskripsi' => 'Mengedepankan ketulusan, kepedulian mendalam, serta keterbukaan dalam mendengarkan setiap aspirasi mahasiswa.',
            'nilai_3_icon'      => 'bi-heart-fill',

            // Nilai 4 — Kemandirian
            'nilai_4_judul'     => 'Kemandirian',
            'nilai_4_deskripsi' => 'Mendorong rasa percaya diri, penguasaan keterampilan hidup, dan daya saing profesional bagi seluruh mahasiswa binaan.',
            'nilai_4_icon'      => 'bi-stars',
        ]);
    }
}
