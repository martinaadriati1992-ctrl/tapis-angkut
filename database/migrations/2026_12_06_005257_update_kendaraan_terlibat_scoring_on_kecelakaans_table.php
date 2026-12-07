<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('kecelakaans')
            ->whereNotNull('kendaraan_terlibat')
            ->whereNotIn('kendaraan_terlibat', [0, 4, 8, 10])
            ->exists()) {
            throw new RuntimeException('Nilai kendaraan terlibat lama tidak dikenal; migrasi dihentikan agar data tidak berubah diam-diam.');
        }

        Schema::table('kecelakaans', function (Blueprint $table) {
            $table->decimal('kendaraan_terlibat', 4, 2)->nullable()->change();
        });

        DB::table('kecelakaans')->update([
            'kendaraan_terlibat' => DB::raw('CASE
                WHEN kendaraan_terlibat = 0 THEN 0.00
                WHEN kendaraan_terlibat = 4 THEN 0.30
                WHEN kendaraan_terlibat = 8 THEN 1.50
                WHEN kendaraan_terlibat = 10 THEN 2.25
                ELSE kendaraan_terlibat
            END'),
        ]);
    }

    public function down(): void
    {
        $newScores = [0, 0.3, 0.6, 0.9, 1.2, 1.5, 1.8, 2.25];
        if (DB::table('kecelakaans')
            ->whereNotNull('kendaraan_terlibat')
            ->whereNotIn('kendaraan_terlibat', $newScores)
            ->exists()) {
            throw new RuntimeException('Nilai kendaraan terlibat baru tidak dikenal; rollback dihentikan agar data tidak berubah diam-diam.');
        }

        DB::table('kecelakaans')->update([
            'kendaraan_terlibat' => DB::raw('CASE
                WHEN kendaraan_terlibat = 0.00 THEN 0
                WHEN kendaraan_terlibat IN (0.30, 0.60, 0.90) THEN 4
                WHEN kendaraan_terlibat IN (1.20, 1.50, 1.80) THEN 8
                WHEN kendaraan_terlibat = 2.25 THEN 10
                ELSE kendaraan_terlibat
            END'),
        ]);

        Schema::table('kecelakaans', function (Blueprint $table) {
            $table->unsignedSmallInteger('kendaraan_terlibat')->nullable()->change();
        });
    }
};
