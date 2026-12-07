<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        $simValues = [
            '0', '0.0', '10', '10.0', 'sesuai', 'tidak sesuai',
            'a umum', 'aumum', 'b1 umum', 'b1umum', 'b2 umum', 'b2umum',
        ];
        $trainingValues = ['0', '0.0', '10', '10.0', 'ada', 'tidak ada'];

        $simPlaceholders = implode(',', array_fill(0, count($simValues), '?'));
        if (DB::table('pengemudis')
            ->whereNotNull('sim')
            ->whereRaw("TRIM(sim) <> '' AND LOWER(TRIM(sim)) NOT IN ($simPlaceholders)", $simValues)
            ->exists()) {
            throw new RuntimeException('Nilai SIM lama tidak dikenal; migrasi dihentikan agar data tidak berubah diam-diam.');
        }

        $trainingPlaceholders = implode(',', array_fill(0, count($trainingValues), '?'));
        if (DB::table('pengemudis')
            ->whereNotNull('pelatihan')
            ->whereRaw("TRIM(pelatihan) <> '' AND LOWER(TRIM(pelatihan)) NOT IN ($trainingPlaceholders)", $trainingValues)
            ->exists()) {
            throw new RuntimeException('Nilai pelatihan lama tidak dikenal; migrasi dihentikan agar data tidak berubah diam-diam.');
        }

        DB::table('pengemudis')->update([
            'sim' => DB::raw("CASE
                WHEN sim IS NULL OR TRIM(sim) = '' OR LOWER(TRIM(sim)) IN ('0', '0.0', 'tidak sesuai') THEN 0
                ELSE 10
            END"),
            'pelatihan' => DB::raw("CASE
                WHEN pelatihan IS NULL OR TRIM(pelatihan) = ''
                    OR LOWER(TRIM(pelatihan)) IN ('0', '0.0', 'tidak ada') THEN 0
                ELSE 10
            END"),
        ]);

        Schema::table('pengemudis', function (Blueprint $table) {
            $table->unsignedSmallInteger('sim')->nullable()->change();
            $table->unsignedSmallInteger('pelatihan')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('pengemudis', function (Blueprint $table) {
            $table->string('sim')->nullable()->change();
            $table->string('pelatihan')->nullable()->change();
        });

        DB::table('pengemudis')->update([
            'sim' => DB::raw("CASE
                WHEN sim = 10 THEN 'Sesuai'
                WHEN sim = 0 THEN 'Tidak Sesuai'
                ELSE sim
            END"),
            'pelatihan' => DB::raw("CASE
                WHEN pelatihan = 10 THEN 'Ada'
                WHEN pelatihan = 0 THEN 'Tidak Ada'
                ELSE pelatihan
            END"),
        ]);
    }
};
