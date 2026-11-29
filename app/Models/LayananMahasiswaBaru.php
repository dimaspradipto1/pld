<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class LayananMahasiswaBaru extends Model
{
    protected $table = 'layanan_mahasiswa_barus';

    protected $fillable = [
        'hero_judul',
        'hero_sorotan',
        'badge_label',
        'judul_utama',
        'deskripsi_pengantar',
        'konten_lengkap',
        'link_pmb',
        'image',
        'galeri_images',
    ];

    protected $casts = [
        'galeri_images' => 'array',
    ];

    public static function defaults(): array
    {
        return [
            'hero_judul'          => 'Layanan Mahasiswa Baru',
            'hero_sorotan'        => 'Jalur Disabilitas TA 2026/2027',
            'badge_label'         => 'PMB Inklusif Universitas Ibnu Sina',
            'judul_utama'         => 'Layanan Mahasiswa Baru Penyandang Disabilitas',
            'deskripsi_pengantar' => '<p>Pada tahun akademik <strong>2026/2027</strong>, Universitas Ibnu Sina (UIS) untuk pertama kalinya membuka penerimaan mahasiswa baru melalui <strong>jalur disabilitas</strong>. Terlepas dari jalur seleksi yang ditempuh, setiap calon mahasiswa penyandang disabilitas berhak mendapatkan bantuan teknis serta akomodasi yang layak agar dapat mengikuti seluruh proses seleksi dan perkuliahan secara setara.</p>',
            'konten_lengkap'      => '<p><strong>Bentuk layanan mencakup:</strong></p>'
                . '<ol>'
                . '<li class="mb-3">Bila diperlukan, PLD mendampingi proses pendaftaran langkah demi langkah. Mulai dari pembayaran biaya seleksi hingga pengisian formulir admisi daring.</li>'
                . '<li class="mb-3"><strong>Kebutuhan pendamping tes disesuaikan dengan ragam disabilitas:</strong>'
                . '<ol type="a" class="mt-2">'
                . '<li class="mb-2"><strong>Tuna Rungu</strong><br>Individu yang mengalami kekurangan atau kehilangan indera pendengaran sehingga tidak mampu menangkap rangsangan bunyi.</li>'
                . '<li class="mb-2"><strong>Tuna Daksa</strong><br>Kondisi seseorang dengan tubuh tidak sempurna sehingga membatasi fungsi fisik, pergerakan atau ketangkasan.</li>'
                . '<li class="mb-2"><strong>Tuna Grahita</strong><br>Kondisi ketika seseorang memiliki kemampuan intelektual dan kognitif di bawah rata-rata.</li>'
                . '</ol></li>'
                . '<li>Pada hari pelaksanaan tes TPA, Wawancara dan Kesehatan, PLD menyelenggarakan <strong>Asesmen Dukungan Keluarga</strong> yang wajib dihadiri wali atau anggota keluarga yang mewakili. Asesmen ini memetakan kebutuhan awal dan dukungan rumah tangga selama studi.</li>'
                . '</ol>',
            'link_pmb'            => 'https://pmb.uis.ac.id/',
            'image'               => null,
            'galeri_images'       => null,
        ];
    }

    public static function ensureTable(): void
    {
        try {
            if (!Schema::hasTable('layanan_mahasiswa_barus')) {
                Schema::create('layanan_mahasiswa_barus', function (Blueprint $table) {
                    $table->id();
                    $table->string('hero_judul')->nullable();
                    $table->string('hero_sorotan')->nullable();
                    $table->string('badge_label')->nullable();
                    $table->string('judul_utama')->nullable();
                    $table->text('deskripsi_pengantar')->nullable();
                    $table->longText('konten_lengkap')->nullable();
                    $table->string('link_pmb', 500)->nullable();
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
