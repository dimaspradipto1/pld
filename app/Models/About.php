<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class About extends Model
{
    protected $table = 'abouts';

    protected $fillable = [
        'judul_profil',
        'deskripsi_profil_1',
        'deskripsi_profil_2',
        'judul_landasan_hukum',
        'deskripsi_landasan_hukum',
        'label_tombol_panduan',
        'file_panduan',
        'visi',
        'visi_judul',
        'visi_icon',
        'misi',
        'misi_judul',
        'misi_icon',
        'judul_nilai',
        'deskripsi_nilai',
        'nilai_1_judul',
        'nilai_1_deskripsi',
        'nilai_1_icon',
        'nilai_2_judul',
        'nilai_2_deskripsi',
        'nilai_2_icon',
        'nilai_3_judul',
        'nilai_3_deskripsi',
        'nilai_3_icon',
        'nilai_4_judul',
        'nilai_4_deskripsi',
        'nilai_4_icon',
    ];

    public static function ensurePanduanColumns(): void
    {
        try {
            if (Schema::hasTable('abouts')) {
                $cols = [
                    'judul_landasan_hukum',
                    'deskripsi_landasan_hukum',
                    'label_tombol_panduan',
                    'file_panduan',
                ];
                $missing = array_filter($cols, fn ($c) => !Schema::hasColumn('abouts', $c));
                if (!empty($missing)) {
                    Schema::table('abouts', function (Blueprint $table) use ($missing) {
                        if (in_array('judul_landasan_hukum', $missing, true)) {
                            $table->string('judul_landasan_hukum')->nullable()->after('deskripsi_profil_2');
                        }
                        if (in_array('deskripsi_landasan_hukum', $missing, true)) {
                            $table->text('deskripsi_landasan_hukum')->nullable()->after('judul_landasan_hukum');
                        }
                        if (in_array('label_tombol_panduan', $missing, true)) {
                            $table->string('label_tombol_panduan', 100)->nullable()->after('deskripsi_landasan_hukum');
                        }
                        if (in_array('file_panduan', $missing, true)) {
                            $table->string('file_panduan')->nullable()->after('label_tombol_panduan');
                        }
                    });
                }
            }
        } catch (\Throwable $e) {
            // Abaikan error schema
        }
    }

    public function getPanduanUrlAttribute(): ?string
    {
        if (!empty($this->file_panduan)) {
            return asset($this->file_panduan);
        }

        if (file_exists(public_path('assets/docs/PANDUAN-DISABILITAS-UIS-2025.pdf'))) {
            return asset('assets/docs/PANDUAN-DISABILITAS-UIS-2025.pdf');
        }

        return null;
    }
}
