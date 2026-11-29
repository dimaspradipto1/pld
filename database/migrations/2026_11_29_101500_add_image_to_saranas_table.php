<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('saranas')) {
            return;
        }

        Schema::table('saranas', function (Blueprint $table) {
            if (!Schema::hasColumn('saranas', 'image')) {
                $table->string('image')->nullable()->after('deskripsi');
            }
            if (!Schema::hasColumn('saranas', 'galeri_images')) {
                $table->json('galeri_images')->nullable()->after('image');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('saranas')) {
            return;
        }

        Schema::table('saranas', function (Blueprint $table) {
            if (Schema::hasColumn('saranas', 'galeri_images')) {
                $table->dropColumn('galeri_images');
            }
            if (Schema::hasColumn('saranas', 'image')) {
                $table->dropColumn('image');
            }
        });
    }
};
