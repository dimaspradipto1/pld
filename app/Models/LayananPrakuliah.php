<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class LayananPrakuliah extends Model
{
    protected $table = 'layanan_prakuliah';

    protected $fillable = [
        'hero_judul',
        'hero_sorotan',
        'badge_label',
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
            'hero_judul'          => 'Layanan Pendampingan Prakuliah',
            'hero_sorotan'        => 'Orientasi Kampus Inklusif',
            'badge_label'         => 'Bab III.B · Persiapan PKKMB UIS',
            'judul_utama'         => 'Layanan Pendampingan Prakuliah',
            'deskripsi_pengantar' => '<p>Untuk membantu adaptasi mahasiswa baru penyandang disabilitas terhadap lingkungan kampus, PLD menyelenggarakan <strong>Orientasi Kampus Inklusif</strong>. Kegiatan ini dilaksanakan menjelang program pengenalan kehidupan kampus atau <strong>PKKMB UIS</strong>.</p>',
            'konten_lengkap'      => '<p><strong>Materi Orientasi Kampus Inklusif meliputi:</strong></p>'
                . '<ol>'
                . '<li class="mb-2"><strong>Pengenalan Hak dan Prosedur Layanan:</strong> Penjelasan hak mahasiswa penyandang disabilitas serta alur layanan resmi Pusat Layanan Disabilitas (PLD) Universitas Ibnu Sina.</li>'
                . '<li class="mb-2"><strong>Rute Aksesibel Kampus:</strong> Pengenalan jalur ramah disabilitas, ramp (tangga landai), lift disabilitas Gedung C &amp; F, toilet aksesibel, serta titik kumpul evakuasi.</li>'
                . '<li class="mb-2"><strong>Tata Cara Permohonan Akomodasi:</strong> Panduan praktis mengajukan kebutuhan akomodasi perkuliahan, evaluasi akademik, maupun pendampingan selama studi.</li>'
                . '<li class="mb-2"><strong>Simulasi Situasi Kelas:</strong> Pengenalan pola interaksi perkuliahan inklusif bersama dosen dan teman sebaya.</li>'
                . '</ol>'
                . '<p class="mb-0"><strong>Kesiapan Tim Pendamping:</strong> Tim Pendamping Prakuliah disiapkan paling lambat <strong>satu hari (H-1)</strong> sebelum kegiatan pengenalan kehidupan kampus (PKKMB) dimulai.</p>',
            'image'               => null,
            'galeri_images'       => null,
        ];
    }

    public static function ensureTable(): void
    {
        try {
            if (!Schema::hasTable('layanan_prakuliah')) {
                Schema::create('layanan_prakuliah', function (Blueprint $table) {
                    $table->id();
                    $table->string('hero_judul')->nullable();
                    $table->string('hero_sorotan')->nullable();
                    $table->string('badge_label')->nullable();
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
