<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class NewsCategory extends Model
{
    protected $table = 'news_categories';

    protected $fillable = [
        'name',
        'urutan',
    ];

    public static function ensureTable(): void
    {
        try {
            if (!Schema::hasTable('news_categories')) {
                Schema::create('news_categories', function (Blueprint $table) {
                    $table->id();
                    $table->string('name')->unique();
                    $table->integer('urutan')->default(0);
                    $table->timestamps();
                });

                $defaults = ['Berita', 'Pengumuman', 'Agenda', 'Informasi Akademik Inklusif'];
                foreach ($defaults as $idx => $name) {
                    static::create([
                        'name'   => $name,
                        'urutan' => $idx + 1,
                    ]);
                }
            }
        } catch (\Throwable $e) {
            // Ignore schema errors
        }
    }

    public static function getList(): array
    {
        static::ensureTable();

        try {
            return static::orderBy('urutan')->orderBy('id')->pluck('name')->toArray();
        } catch (\Throwable $e) {
            return ['Berita', 'Pengumuman', 'Agenda', 'Informasi Akademik Inklusif'];
        }
    }
}
