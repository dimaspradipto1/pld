<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Sarana extends Model
{
    protected $table = 'saranas';

    protected $fillable = [
        'icon',
        'nama',
        'slug',
        'deskripsi',
        'konten',
        'gambar',
        'galeri',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan'    => 'integer',
        'galeri'    => 'array',
    ];

    protected static function booted(): void
    {
        static::saving(function (Sarana $sarana) {
            if (empty($sarana->slug) || $sarana->isDirty('nama')) {
                $sarana->slug = static::uniqueSlug($sarana->nama, $sarana->id);
            }
        });
    }

    public static function uniqueSlug(?string $nama, $ignoreId = null): string
    {
        $base = Str::slug((string) $nama) ?: 'fasilitas';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    /**
     * Pastikan kolom detail (slug, konten, gambar, galeri) tersedia,
     * termasuk di server yang belum menjalankan migrasi terbaru.
     */
    public static function ensureColumns(): void
    {
        try {
            if (!Schema::hasTable('saranas')) {
                return;
            }

            $needsSlug = !Schema::hasColumn('saranas', 'slug');

            Schema::table('saranas', function (Blueprint $table) use ($needsSlug) {
                if ($needsSlug) {
                    $table->string('slug')->nullable()->after('nama');
                }
                if (!Schema::hasColumn('saranas', 'konten')) {
                    $table->longText('konten')->nullable()->after('deskripsi');
                }
                if (!Schema::hasColumn('saranas', 'gambar')) {
                    $table->string('gambar')->nullable()->after('konten');
                }
                if (!Schema::hasColumn('saranas', 'galeri')) {
                    $table->json('galeri')->nullable()->after('gambar');
                }
            });

            // Isi slug untuk data lama yang belum punya slug
            static::whereNull('slug')->orWhere('slug', '')->get()->each(function (Sarana $s) {
                $s->slug = static::uniqueSlug($s->nama, $s->id);
                $s->saveQuietly();
            });
        } catch (\Throwable $e) {
            // Ignore schema errors
        }
    }

    public function getRouteKeyName(): string
    {
        return 'id';
    }

    public function getGaleriListAttribute(): array
    {
        return array_values(array_filter((array) ($this->galeri ?? [])));
    }

    /**
     * Scope: hanya data aktif, urut tampil.
     */
    public function scopeAktif($query)
    {
        return $query->where('is_active', true)->orderBy('urutan');
    }
}
