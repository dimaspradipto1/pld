<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class LayananMagangKpm extends Model
{
    protected $table = 'layanan_magang_kpms';

    protected $fillable = [
        'hero_judul',
        'hero_sorotan',
        'judul_utama',
        'deskripsi_pengantar',
        'konten_lengkap',
        'image',
        'galeri_images',
    ];

    protected $casts = [
        'galeri_images' => 'array',
    ];

    public static function defaults(): array
    {
        return [
            'hero_judul'          => 'Layanan Pendampingan Magang dan KPM',
            'hero_sorotan'        => 'Pembelajaran di Masyarakat',
            'judul_utama'         => 'Layanan Pendampingan Magang dan KPM',
            'deskripsi_pengantar' => '<p>Magang dan Kuliah Pengabdian Masyarakat (KPM) merupakan bagian penting dari pembelajaran di masyarakat. Prinsip layanan PLD sebagai berikut.</p>',
            'konten_lengkap'      => '<ol class="mb-0">'
                . '<li class="mb-2">Mahasiswa penyandang disabilitas mengikuti Magang dan KPM secara penuh sebagaimana mahasiswa lain. Tidak ada dispensasi kegiatan, kecuali keputusan akademik yang telah ditetapkan.</li>'
                . '<li class="mb-2">Penempatan tidak diarahkan ke lokasi khusus disabilitas. Penentuan lokasi mempertimbangkan daya dukung dan akses yang ramah bagi kebutuhan individual.</li>'
                . '<li class="mb-2">PLD mendorong partisipasi Magang dan KPM dengan dukungan realistis sesuai kondisi lapangan.</li>'
                . '<li class="mb-2">Pendampingan PLD berfokus pada komunikasi, koordinasi, pemantauan, dan evaluasi bersama panitia KPM.</li>'
                . '<li class="mb-2">Intervensi dan bantuan personal hanya diberikan pada kasus khusus yang terukur dan terbatas.</li>'
                . '<li class="mb-2">PLD menyelenggarakan <strong>FGD Orientasi Magang dan KPM</strong> bagi mahasiswa penyandang disabilitas untuk memetakan kebutuhan saat Magang dan KPM. Hasilnya ditindaklanjuti melalui rapat koordinasi dengan unit penyelenggara pengabdian.</li>'
                . '<li>Koordinasi meliputi pemilihan lokasi berdasarkan aksesibilitas dan jarak, serta pengaturan komposisi kelompok agar tidak terjadi penumpukan mahasiswa penyandang disabilitas di satu lokasi.</li>'
                . '</ol>',
            'image'               => null,
            'galeri_images'       => null,
        ];
    }

    public static function ensureTable(): void
    {
        try {
            if (!Schema::hasTable('layanan_magang_kpms')) {
                Schema::create('layanan_magang_kpms', function (Blueprint $table) {
                    $table->id();
                    $table->string('hero_judul')->nullable();
                    $table->string('hero_sorotan')->nullable();
                    $table->string('judul_utama')->nullable();
                    $table->text('deskripsi_pengantar')->nullable();
                    $table->longText('konten_lengkap')->nullable();
                    $table->string('image')->nullable();
                    $table->json('galeri_images')->nullable();
                    $table->timestamps();
                });
            }
        } catch (\Throwable $e) {
            // Abaikan error schema
        }
    }

    public static function current(): self
    {
        static::ensureTable();

        try {
            $row = static::first();
            if (!$row) {
                $row = static::create(static::defaults());
            }
            return $row;
        } catch (\Throwable $e) {
            return new static(static::defaults());
        }
    }
}
