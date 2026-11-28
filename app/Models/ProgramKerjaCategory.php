<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ProgramKerjaCategory extends Model
{
    protected $table = 'program_kerja_categories';

    protected $fillable = [
        'name',
        'urutan',
    ];

    public static function defaultCategories(): array
    {
        return [
            'Bidang Pendampingan & Inklusi',
            'Bidang Konseling & Advokasi',
            'Bidang Pengembangan Relawan',
            'Bidang Edukasi & Intelek Tuli',
            'Bidang Advokasi & Fasilitas',
            'Bidang Advokasi & Sosialisasi',
        ];
    }

    public static function ensureTable(): void
    {
        try {
            if (!Schema::hasTable('program_kerja_categories')) {
                Schema::create('program_kerja_categories', function (Blueprint $table) {
                    $table->id();
                    $table->string('name')->unique();
                    $table->integer('urutan')->default(0);
                    $table->timestamps();
                });

                $defaults = static::defaultCategories();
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
            $list = static::orderBy('urutan')->orderBy('id')->pluck('name')->toArray();
            return !empty($list) ? $list : static::defaultCategories();
        } catch (\Throwable $e) {
            return static::defaultCategories();
        }
    }
}
