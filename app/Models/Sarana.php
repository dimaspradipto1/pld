<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Sarana extends Model
{
    protected $table = 'saranas';

    protected $fillable = [
        'icon',
        'nama',
        'deskripsi',
        'image',
        'galeri_images',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active'     => 'boolean',
        'urutan'        => 'integer',
        'galeri_images' => 'array',
    ];

    /**
     * Pastikan kolom image & galeri_images tersedia agar tidak terjadi error sebelum migrasi dijalankan.
     */
    public static function ensureColumns(): void
    {
        try {
            if (Schema::hasTable('saranas')) {
                $needsImage  = !Schema::hasColumn('saranas', 'image');
                $needsGaleri = !Schema::hasColumn('saranas', 'galeri_images');
                if ($needsImage || $needsGaleri) {
                    Schema::table('saranas', function (Blueprint $table) use ($needsImage, $needsGaleri) {
                        if ($needsImage) {
                            $table->string('image')->nullable()->after('deskripsi');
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

    /**
     * Scope: hanya data aktif, urut tampil.
     */
    public function scopeAktif($query)
    {
        return $query->where('is_active', true)->orderBy('urutan');
    }
}
