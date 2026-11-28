<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LayananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Layanan::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $layanans = [
            [
                'icon'        => 'bi-person-raised-hand',
                'judul'       => 'Pendampingan Mahasiswa',
                'dasar_hukum' => 'Permendikbudristek 48/2023',
                'link'        => null,
                'deskripsi'   => 'Pendampingan akademik dan mobilitas kampus bagi mahasiswa disabilitas terdaftar PDDikti guna menjamin kelancaran studi.',
                'rincian'     => "Pendamping pencatat kuliah (Notetaker)\nJuru Bahasa Isyarat (JBI / BISINDO)\nPendamping baca (Reader) & mobilitas\nPeer-support relawan inklusif UIS",
                'urutan'      => 1,
                'aktif'       => true,
            ],
            [
                'icon'        => 'bi-clipboard2-pulse-fill',
                'judul'       => 'Asesmen Kebutuhan',
                'dasar_hukum' => 'Standar PDDikti & SN-Dikti',
                'link'        => null,
                'deskripsi'   => 'Identifikasi profil fungsional dan pemetaan kebutuhan belajar mahasiswa sejak registrasi PMB hingga evaluasi akademik.',
                'rincian'     => "Asesmen fungsional & akademik awal\nSinkronisasi data disabilitas PDDikti\nAkomodasi waktu & format soal ujian\nRekomendasi metode ajar inklusif dosen",
                'urutan'      => 2,
                'aktif'       => true,
            ],
            [
                'icon'        => 'bi-laptop-fill',
                'judul'       => 'Teknologi Asistif',
                'dasar_hukum' => 'Standar Aksesibilitas Dikti',
                'link'        => null,
                'deskripsi'   => 'Penyediaan perangkat lunak bantu, alat bantu belajar, dan literatur digital aksesibel untuk kemandirian belajar mahasiswa.',
                'rincian'     => "Perangkat Screen Reader & Magnifier\nKonversi modul digital, audio & Braille\nTranskripsi Speech-to-Text perkuliahan\nAkses perangkat Resource Center PLD",
                'urutan'      => 3,
                'aktif'       => true,
            ],
            [
                'icon'        => 'bi-chat-heart-fill',
                'judul'       => 'Konsultasi dan Pengaduan',
                'dasar_hukum' => 'UU 8/2016 & SOP PLD UIS',
                'link'        => null,
                'deskripsi'   => 'Layanan konseling psikososial, bimbingan karier inklusif, serta kanal resmi advokasi dan pengaduan aksesibilitas kampus.',
                'rincian'     => "Konseling psikologis & adaptasi studi\nBimbingan karier & kesiapan kerja\nKanal pengaduan aksesibilitas kampus\nAdvokasi pemenuhan hak akademik",
                'urutan'      => 4,
                'aktif'       => true,
            ],
        ];

        foreach ($layanans as $l) {
            Layanan::create($l);
        }
    }
}
