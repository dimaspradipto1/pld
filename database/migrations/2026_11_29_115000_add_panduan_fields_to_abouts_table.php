<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('abouts')) {
            return;
        }

        Schema::table('abouts', function (Blueprint $table) {
            if (!Schema::hasColumn('abouts', 'judul_landasan_hukum')) {
                $table->string('judul_landasan_hukum')->nullable()->after('deskripsi_profil_2');
            }
            if (!Schema::hasColumn('abouts', 'deskripsi_landasan_hukum')) {
                $table->text('deskripsi_landasan_hukum')->nullable()->after('judul_landasan_hukum');
            }
            if (!Schema::hasColumn('abouts', 'label_tombol_panduan')) {
                $table->string('label_tombol_panduan', 100)->nullable()->after('deskripsi_landasan_hukum');
            }
            if (!Schema::hasColumn('abouts', 'file_panduan')) {
                $table->string('file_panduan')->nullable()->after('label_tombol_panduan');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('abouts')) {
            return;
        }

        Schema::table('abouts', function (Blueprint $table) {
            foreach (['file_panduan', 'label_tombol_panduan', 'deskripsi_landasan_hukum', 'judul_landasan_hukum'] as $col) {
                if (Schema::hasColumn('abouts', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
