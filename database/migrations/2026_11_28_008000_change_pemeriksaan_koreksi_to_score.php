<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        $allowedValues = [
            '0', '0.0', '1', '1.0', '3', '3.0', '5', '5.0',
            'tidak ada', 'belum terpenuhi', 'sudah sebagian terpenuhi', 'sudah terpenuhi',
        ];
        $placeholders = implode(',', array_fill(0, count($allowedValues), '?'));

        if (DB::table('pemeriksaans')
            ->whereNotNull('koreksi')
            ->whereRaw("TRIM(koreksi) <> '' AND LOWER(TRIM(koreksi)) NOT IN ($placeholders)", $allowedValues)
            ->exists()) {
            throw new RuntimeException('Nilai koreksi lama tidak dikenal; migrasi dihentikan agar data tidak berubah diam-diam.');
        }

        DB::table('pemeriksaans')->update([
            'koreksi' => DB::raw("CASE
                WHEN koreksi IS NULL OR TRIM(koreksi) = '' THEN NULL
                WHEN LOWER(TRIM(koreksi)) IN ('0', '0.0', 'tidak ada') THEN 0
                WHEN LOWER(TRIM(koreksi)) IN ('1', '1.0', 'belum terpenuhi') THEN 1
                WHEN LOWER(TRIM(koreksi)) IN ('3', '3.0', 'sudah sebagian terpenuhi') THEN 3
                WHEN LOWER(TRIM(koreksi)) IN ('5', '5.0', 'sudah terpenuhi') THEN 5
                ELSE NULL
            END"),
        ]);

        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->unsignedSmallInteger('koreksi')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->string('koreksi')->nullable()->change();
        });

        DB::table('pemeriksaans')->update([
            'koreksi' => DB::raw("CASE
                WHEN koreksi = 0 THEN 'Tidak Ada'
                WHEN koreksi = 1 THEN 'Belum Terpenuhi'
                WHEN koreksi = 3 THEN 'Sudah Sebagian Terpenuhi'
                WHEN koreksi = 5 THEN 'Sudah Terpenuhi'
                ELSE koreksi
            END"),
        ]);
    }
};
