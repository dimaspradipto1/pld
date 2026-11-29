<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('layanans')) {
            return;
        }

        Schema::table('layanans', function (Blueprint $table) {
            if (!Schema::hasColumn('layanans', 'image')) {
                $table->string('image')->nullable()->after('rincian');
            }
            if (!Schema::hasColumn('layanans', 'galeri_images')) {
                $table->json('galeri_images')->nullable()->after('image');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('layanans')) {
            return;
        }

        Schema::table('layanans', function (Blueprint $table) {
            if (Schema::hasColumn('layanans', 'galeri_images')) {
                $table->dropColumn('galeri_images');
            }
            if (Schema::hasColumn('layanans', 'image')) {
                $table->dropColumn('image');
            }
        });
    }
};
