<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('struktur_organisasis')) {
            return;
        }

        $needsUrl = !Schema::hasColumn('struktur_organisasis', 'url_struktur');

        Schema::table('struktur_organisasis', function (Blueprint $table) use ($needsUrl) {
            if (!Schema::hasColumn('struktur_organisasis', 'judul')) {
                $table->string('judul')->nullable()->after('id');
            }
            if (!Schema::hasColumn('struktur_organisasis', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('judul');
            }
            if ($needsUrl) {
                $table->string('url_struktur')->nullable()->after('deskripsi');
            }
        });

        if ($needsUrl && Schema::hasColumn('struktur_organisasis', 'url_struktur_organisasi')) {
            DB::table('struktur_organisasis')
                ->whereNotNull('url_struktur_organisasi')
                ->update(['url_struktur' => DB::raw('url_struktur_organisasi')]);
        }
    }

    public function down(): void
    {
        // Kolom dibiarkan agar data tidak hilang
    }
};
