<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Contact extends Model
{
    protected $table = 'contacts';

    protected $fillable = [
        'latitude',
        'longitude',
        'map',
        'no_wa',
        'email',
        'alamat',
        'jam_operasional',
    ];

    public static function ensureSchema(): void
    {
        try {
            if (Schema::hasTable('contacts') && !Schema::hasColumn('contacts', 'jam_operasional')) {
                Schema::table('contacts', function (Blueprint $table) {
                    $table->text('jam_operasional')->nullable()->after('alamat');
                });
            }
        } catch (\Throwable $e) {
            // Ignore schema modification errors
        }
    }
}
