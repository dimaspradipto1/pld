<?php

namespace Database\Seeders;

use App\Models\ProgramKerja;
use Illuminate\Database\Seeder;

class ProgramKerjaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ProgramKerja::truncate();

        $programs = [
            [
                'judul'            => 'Pelatihan Pengajaran & Layanan Inklusif Dosen & Tendik',
                'kategori'         => 'Pelatihan & Kapasitas',
                'deskripsi'        => 'Workshop penguatan kapasitas dosen dan tenaga kependidikan dalam merancang RPS adaptif, metode pengajaran ramah disabilitas, serta pelayanan administrasi aksesibel.',
                'sasaran'          => 'Dosen & Tenaga Kependidikan UIS',
                'target_waktu'     => 'Awal Semester Ganjil & Genap',
                'penanggung_jawab' => 'Bidang Layanan Akademik PLD',
                'status'           => 'Berjalan',
                'urutan'           => 1,
                'is_active'        => true,
            ],
            [
                'judul'            => 'Program Relawan Pendamping Sebaya (Inclusive Buddy & JBI)',
                'kategori'         => 'Pendampingan & Buddy',
                'deskripsi'        => 'Rekrutmen dan sertifikasi relawan mahasiswa pendamping perkuliahan meliputi Notetaker, Reader, Juru Bahasa Isyarat (BISINDO), dan orientasi mobilitas kampus.',
                'sasaran'          => 'Mahasiswa Disabilitas & Relawan UIS',
                'target_waktu'     => 'Sepanjang Tahun Akademik',
                'penanggung_jawab' => 'Bidang Relawan & Pendampingan PLD',
                'status'           => 'Berjalan',
                'urutan'           => 2,
                'is_active'        => true,
            ],
            [
                'judul'            => 'Sosialisasi Kampus Inklusif & Audit Aksesibilitas',
                'kategori'         => 'Sosialisasi & Audit',
                'deskripsi'        => 'Sosialisasi Permendikbudristek 48/2023 serta evaluasi berkala aksesibilitas gedung, guiding block, ramp, toilet disabilitas, dan portal pembelajaran digital.',
                'sasaran'          => 'Seluruh Fakultas & Unit Kerja UIS',
                'target_waktu'     => 'Setiap Semester',
                'penanggung_jawab' => 'Bidang Sarana & Aksesibilitas PLD',
                'status'           => 'Berjalan',
                'urutan'           => 3,
                'is_active'        => true,
            ],
            [
                'judul'            => 'Kemitraan Magang & Karier Inklusif Dunia Industri',
                'kategori'         => 'Kolaborasi & Karier',
                'deskripsi'        => 'Kerja sama strategis dengan Dunia Usaha dan Dunia Industri (DUDI) serta instansi mitra untuk membuka akses magang, pelatihan kesiapan kerja, dan rekrutmen inklusif.',
                'sasaran'          => 'Mahasiswa Tingkat Akhir & Alumni',
                'target_waktu'     => 'Tahun Akademik 2026/2027',
                'penanggung_jawab' => 'Bidang Kerja Sama & Advokasi PLD',
                'status'           => 'Terjadwal',
                'urutan'           => 4,
                'is_active'        => true,
            ],
        ];

        foreach ($programs as $prog) {
            ProgramKerja::create($prog);
        }
    }
}
