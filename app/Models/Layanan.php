<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Layanan extends Model
{
    protected $table = 'layanans';

    protected $fillable = [
        'icon',
        'judul',
        'dasar_hukum',
        'link',
        'deskripsi',
        'rincian',
        'image',
        'galeri_images',
        'urutan',
        'aktif',
    ];

    protected $casts = [
        'aktif'         => 'boolean',
        'galeri_images' => 'array',
    ];

    public static function ensureColumns(): void
    {
        try {
            if (Schema::hasTable('layanans')) {
                $needsImage  = !Schema::hasColumn('layanans', 'image');
                $needsGaleri = !Schema::hasColumn('layanans', 'galeri_images');
                if ($needsImage || $needsGaleri) {
                    Schema::table('layanans', function (Blueprint $table) use ($needsImage, $needsGaleri) {
                        if ($needsImage) {
                            $table->string('image')->nullable()->after('rincian');
                        }
                        if ($needsGaleri) {
                            $table->json('galeri_images')->nullable()->after('image');
                        }
                    });
                }
            }
        } catch (\Throwable $e) {
            // Abaikan error schema
        }
    }
}
