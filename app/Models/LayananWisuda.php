<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class LayananWisuda extends Model
{
    protected $table = 'layanan_wisudas';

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
            'hero_judul'          => 'Layanan Wisuda',
            'hero_sorotan'        => 'Fasilitasi Tahap Akhir Studi',
            'judul_utama'         => 'Layanan Wisuda',
            'deskripsi_pengantar' => '<p>Pada tahap akhir studi, PLD memfasilitasi kesiapan hingga pelaksanaan wisuda bagi mahasiswa penyandang disabilitas.</p>',
            'konten_lengkap'      => '<ol class="mb-0">'
                . '<li class="mb-2">Pendampingan administrasi dan konfirmasi kebutuhan akomodasi sejak awal pendaftaran wisuda.</li>'
                . '<li>Akses khusus pada hari pelaksanaan, mencakup jalur masuk, posisi duduk, naik turun panggung, serta bantuan petugas di tingkat Universitas maupun Fakultas.</li>'
                . '</ol>',
            'image'               => null,
            'galeri_images'       => null,
        ];
    }

    public static function ensureTable(): void
    {
        try {
            if (!Schema::hasTable('layanan_wisudas')) {
                Schema::create('layanan_wisudas', function (Blueprint $table) {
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
