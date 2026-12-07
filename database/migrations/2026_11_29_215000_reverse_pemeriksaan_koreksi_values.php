<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('pemeriksaans')->update([
            'koreksi' => DB::raw("CASE
                WHEN koreksi = 0 THEN 10
                WHEN koreksi = 1 THEN 11
                WHEN koreksi = 3 THEN 12
                WHEN koreksi = 5 THEN 13
                ELSE koreksi
            END"),
        ]);

        DB::table('pemeriksaans')->update([
            'koreksi' => DB::raw("CASE
                WHEN koreksi = 10 THEN 5
                WHEN koreksi = 11 THEN 3
                WHEN koreksi = 12 THEN 1
                WHEN koreksi = 13 THEN 0
                ELSE koreksi
            END"),
        ]);
    }

    public function down(): void
    {
        DB::table('pemeriksaans')->update([
            'koreksi' => DB::raw("CASE
                WHEN koreksi = 5 THEN 10
                WHEN koreksi = 3 THEN 11
                WHEN koreksi = 1 THEN 12
                WHEN koreksi = 0 THEN 13
                ELSE koreksi
            END"),
        ]);

        DB::table('pemeriksaans')->update([
            'koreksi' => DB::raw("CASE
                WHEN koreksi = 10 THEN 0
                WHEN koreksi = 11 THEN 1
                WHEN koreksi = 12 THEN 3
                WHEN koreksi = 13 THEN 5
                ELSE koreksi
            END"),
        ]);
    }
};
