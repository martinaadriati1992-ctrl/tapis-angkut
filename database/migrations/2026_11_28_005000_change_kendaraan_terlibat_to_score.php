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
            'tidak ada',
            'tunggal',
            'tunggal kelalaian sendiri',
            'tunggal kelalaian pengendara lain',
            'tunggal melibatkan fasilitas umum',
            'melibatkan 1 kendaraan lain',
            'melibatkan 2 kendaraan lain',
            'melibatkan s.d 5 kendaraan lain',
            'melibatkan >5 kendaraan lain',
        ];
        $placeholders = implode(',', array_fill(0, count($knownValues), '?'));

        if (DB::table('kecelakaans')
            ->whereNotNull('kendaraan_terlibat')
            ->whereRaw("TRIM(kendaraan_terlibat) <> '' AND LOWER(TRIM(kendaraan_terlibat)) NOT IN ($placeholders)", $knownValues)
            ->exists()) {
            throw new RuntimeException('Nilai kendaraan terlibat tidak dikenal; migrasi dihentikan agar data tidak berubah diam-diam.');
        }

        DB::table('kecelakaans')->update([
            'kendaraan_terlibat' => DB::raw("CASE
                WHEN kendaraan_terlibat IS NULL OR TRIM(kendaraan_terlibat) = ''
                    OR LOWER(TRIM(kendaraan_terlibat)) IN ('0', '0.0', 'tidak ada') THEN 0
                WHEN LOWER(TRIM(kendaraan_terlibat)) IN (
                    '4', '4.0', 'tunggal', 'tunggal kelalaian sendiri',
                    'tunggal kelalaian pengendara lain', 'tunggal melibatkan fasilitas umum'
                ) THEN 4
                WHEN LOWER(TRIM(kendaraan_terlibat)) IN (
                    '8', '8.0', 'melibatkan 1 kendaraan lain', 'melibatkan 2 kendaraan lain',
                    'melibatkan s.d 5 kendaraan lain'
                ) THEN 8
                ELSE 10
            END"),
        ]);

        Schema::table('kecelakaans', function (Blueprint $table) {
            $table->unsignedSmallInteger('kendaraan_terlibat')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('kecelakaans', function (Blueprint $table) {
            $table->string('kendaraan_terlibat')->nullable()->change();
        });

        DB::table('kecelakaans')->update([
            'kendaraan_terlibat' => DB::raw("CASE
                WHEN kendaraan_terlibat = 0 THEN 'Tidak Ada'
                WHEN kendaraan_terlibat = 4 THEN 'Tunggal'
                WHEN kendaraan_terlibat = 8 THEN 'Melibatkan 2 Kendaraan Lain'
                WHEN kendaraan_terlibat = 10 THEN 'Melibatkan >5 Kendaraan Lain'
                ELSE kendaraan_terlibat
            END"),
        ]);
    }
};
