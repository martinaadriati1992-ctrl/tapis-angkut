<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('kendaraans')->update([
            'inspeksi' => DB::raw("CASE
                WHEN LOWER(TRIM(COALESCE(inspeksi_label, ''))) = 'tidak pernah' THEN 5
                WHEN LOWER(TRIM(COALESCE(inspeksi_label, ''))) IN ('setiap keberangkatan', 'setiap kedatangan') THEN 3
                WHEN LOWER(TRIM(COALESCE(inspeksi_label, ''))) = 'setiap keberangkatan dan kedatangan' THEN 0
                WHEN inspeksi = 0 THEN 5
                ELSE inspeksi
            END"),
        ]);
    }

    public function down(): void
    {
        DB::table('kendaraans')->update([
            'inspeksi' => DB::raw("CASE
                WHEN LOWER(TRIM(COALESCE(inspeksi_label, ''))) = 'tidak pernah' THEN 0
                WHEN LOWER(TRIM(COALESCE(inspeksi_label, ''))) IN ('setiap keberangkatan', 'setiap kedatangan') THEN 5
                WHEN LOWER(TRIM(COALESCE(inspeksi_label, ''))) = 'setiap keberangkatan dan kedatangan' THEN 5
                ELSE inspeksi
            END"),
        ]);
    }
};
