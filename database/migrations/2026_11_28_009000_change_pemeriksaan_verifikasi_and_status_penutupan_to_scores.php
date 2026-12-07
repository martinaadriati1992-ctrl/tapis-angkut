<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        $verifikasiValues = [
            '0', '0.0', '1', '1.0', '3', '3.0', '5', '5.0',
            'tidak ada', 'belum sesuai', 'sesuai sebagian', 'sudah sesuai', 'sudah sesuai seluruhnya',
        ];
        $verifikasiPlaceholders = implode(',', array_fill(0, count($verifikasiValues), '?'));

        if (DB::table('pemeriksaans')
            ->whereNotNull('verifikasi')
            ->whereRaw("TRIM(verifikasi) <> '' AND LOWER(TRIM(verifikasi)) NOT IN ($verifikasiPlaceholders)", $verifikasiValues)
            ->exists()) {
            throw new RuntimeException('Nilai verifikasi lama tidak dikenal; migrasi dihentikan agar data tidak berubah diam-diam.');
        }

        $statusValues = [
            '0', '0.0', '3', '3.0', '5', '5.0',
            'tidak beresiko', 'cukup beresiko', 'sangat beresiko',
        ];
        $statusPlaceholders = implode(',', array_fill(0, count($statusValues), '?'));

        if (DB::table('pemeriksaans')
            ->whereNotNull('status_penutupan')
            ->whereRaw("TRIM(status_penutupan) <> '' AND LOWER(TRIM(status_penutupan)) NOT IN ($statusPlaceholders)", $statusValues)
            ->exists()) {
            throw new RuntimeException('Nilai status penutupan lama tidak dikenal; migrasi dihentikan agar data tidak berubah diam-diam.');
        }

        DB::table('pemeriksaans')->update([
            'verifikasi' => DB::raw("CASE
                WHEN verifikasi IS NULL OR TRIM(verifikasi) = '' THEN NULL
                WHEN LOWER(TRIM(verifikasi)) IN ('0', '0.0', 'tidak ada') THEN 0
                WHEN LOWER(TRIM(verifikasi)) IN ('1', '1.0', 'belum sesuai') THEN 1
                WHEN LOWER(TRIM(verifikasi)) IN ('3', '3.0', 'sesuai sebagian') THEN 3
                WHEN LOWER(TRIM(verifikasi)) IN ('5', '5.0', 'sudah sesuai', 'sudah sesuai seluruhnya') THEN 5
                ELSE NULL
            END"),
            'status_penutupan' => DB::raw("CASE
                WHEN status_penutupan IS NULL OR TRIM(status_penutupan) = '' THEN NULL
                WHEN LOWER(TRIM(status_penutupan)) IN ('0', '0.0', 'tidak beresiko') THEN 0
                WHEN LOWER(TRIM(status_penutupan)) IN ('3', '3.0', 'cukup beresiko') THEN 3
                WHEN LOWER(TRIM(status_penutupan)) IN ('5', '5.0', 'sangat beresiko') THEN 5
                ELSE NULL
            END"),
        ]);

        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->unsignedSmallInteger('verifikasi')->nullable()->change();
            $table->unsignedSmallInteger('status_penutupan')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->string('verifikasi')->nullable()->change();
            $table->string('status_penutupan')->nullable()->change();
        });

        DB::table('pemeriksaans')->update([
            'verifikasi' => DB::raw("CASE
                WHEN verifikasi = 0 THEN 'Tidak Ada'
                WHEN verifikasi = 1 THEN 'Belum Sesuai'
                WHEN verifikasi = 3 THEN 'Sesuai Sebagian'
                WHEN verifikasi = 5 THEN 'Sudah Sesuai'
                ELSE verifikasi
            END"),
            'status_penutupan' => DB::raw("CASE
                WHEN status_penutupan = 0 THEN 'Tidak Beresiko'
                WHEN status_penutupan = 3 THEN 'Cukup Beresiko'
                WHEN status_penutupan = 5 THEN 'Sangat Beresiko'
                ELSE status_penutupan
            END"),
        ]);
    }
};
