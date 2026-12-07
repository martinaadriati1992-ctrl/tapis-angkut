<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        $knownValues = [
            '0', '0.0', '4', '4.0', '8', '8.0', '10', '10.0',
            'tidak ada', '1 s.d 3', '4 s.d 7', '>7',
        ];
        $placeholders = implode(',', array_fill(0, count($knownValues), '?'));

        if (DB::table('kecelakaans')
            ->whereNotNull('korban')
            ->whereRaw("TRIM(korban) <> '' AND LOWER(TRIM(korban)) NOT IN ($placeholders)", $knownValues)
            ->exists()) {
            throw new RuntimeException('Nilai korban tidak dikenal; migrasi dihentikan agar data tidak berubah diam-diam.');
        }

        DB::table('kecelakaans')->update([
            'korban' => DB::raw("CASE
                WHEN korban IS NULL OR TRIM(korban) = '' OR LOWER(TRIM(korban)) IN ('0', '0.0', 'tidak ada') THEN 0
                WHEN LOWER(TRIM(korban)) IN ('4', '4.0', '1 s.d 3') THEN 4
                WHEN LOWER(TRIM(korban)) IN ('8', '8.0', '4 s.d 7') THEN 8
                ELSE 10
            END"),
        ]);

        Schema::table('kecelakaans', function (Blueprint $table) {
            $table->unsignedSmallInteger('korban')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('kecelakaans', function (Blueprint $table) {
            $table->string('korban')->nullable()->change();
        });

        DB::table('kecelakaans')->update([
            'korban' => DB::raw("CASE
                WHEN korban = 0 THEN 'Tidak Ada'
                WHEN korban = 4 THEN '1 s.d 3'
                WHEN korban = 8 THEN '4 s.d 7'
                WHEN korban = 10 THEN '>7'
                ELSE korban
            END"),
        ]);
    }
};
