<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class StrukturOrganisasi extends Model
{
    protected $table = 'struktur_organisasis';

    protected $fillable = [
        'judul',
        'deskripsi',
        'url_struktur',
    ];

    public static function current(): self
    {
        try {
            if (Schema::hasTable('struktur_organisasis')) {
                $needsUrlColumn = !Schema::hasColumn('struktur_organisasis', 'url_struktur');

                Schema::table('struktur_organisasis', function (Blueprint $table) use ($needsUrlColumn) {
                    if (!Schema::hasColumn('struktur_organisasis', 'judul')) {
                        $table->string('judul')->nullable()->after('id');
                    }
                    if (!Schema::hasColumn('struktur_organisasis', 'deskripsi')) {
                        $table->text('deskripsi')->nullable()->after('judul');
                    }
                    if ($needsUrlColumn) {
                        $table->string('url_struktur')->nullable()->after('deskripsi');
                    }
                });

                // Saat kolom baru dibuat, salin data lama dari kolom migrasi awal (url_struktur_organisasi)
                if ($needsUrlColumn && Schema::hasColumn('struktur_organisasis', 'url_struktur_organisasi')) {
                    static::query()
                        ->whereNotNull('url_struktur_organisasi')
                        ->update(['url_struktur' => \Illuminate\Support\Facades\DB::raw('url_struktur_organisasi')]);
                }
            }
        } catch (\Throwable $e) {
            // Ignore schema errors
        }

        $struktur = static::first();
        if (!$struktur) {
            $struktur = static::create([
                'judul' => 'Bagan Kepemimpinan & Organisasi PLD UIS',
                'deskripsi' => 'Sinergi pimpinan PLD bersama koordinator layanan akademik, teknologi adaptif, konseling & advokasi, serta relawan mahasiswa (Inclusive Buddy) dalam tata kelola yang profesional dan akuntabel.',
                'url_struktur' => null,
            ]);
        } elseif ((empty($struktur->judul) && empty($struktur->deskripsi)) || str_contains((string) $struktur->judul, 'ULD')) {
            $struktur->update([
                'judul' => 'Bagan Kepemimpinan & Organisasi PLD UIS',
                'deskripsi' => 'Sinergi pimpinan PLD bersama koordinator layanan akademik, teknologi adaptif, konseling & advokasi, serta relawan mahasiswa (Inclusive Buddy) dalam tata kelola yang profesional dan akuntabel.',
            ]);
        }

        return $struktur;
    }
}
