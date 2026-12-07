<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('kendaraans')->update([
            'service' => DB::raw("CASE
                WHEN service = 0 THEN 15
                WHEN service = 1 THEN 14
                WHEN service = 2 THEN 13
                WHEN service = 3 THEN 12
                WHEN service = 4 THEN 11
                WHEN service = 5 THEN 10
                ELSE service
            END"),
        ]);

        DB::table('kendaraans')->update([
            'service' => DB::raw("CASE
                WHEN service = 15 THEN 5
                WHEN service = 14 THEN 4
                WHEN service = 13 THEN 3
                WHEN service = 12 THEN 2
                WHEN service = 11 THEN 1
                WHEN service = 10 THEN 0
                ELSE service
            END"),
        ]);
    }

    public function down(): void
    {
        DB::table('kendaraans')->update([
            'service' => DB::raw("CASE
                WHEN service = 5 THEN 15
                WHEN service = 4 THEN 14
                WHEN service = 3 THEN 13
                WHEN service = 2 THEN 12
                WHEN service = 1 THEN 11
                WHEN service = 0 THEN 10
                ELSE service
            END"),
        ]);

        DB::table('kendaraans')->update([
            'service' => DB::raw("CASE
                WHEN service = 15 THEN 0
                WHEN service = 14 THEN 1
                WHEN service = 13 THEN 2
                WHEN service = 12 THEN 3
                WHEN service = 11 THEN 4
                WHEN service = 10 THEN 5
                ELSE service
            END"),
        ]);
    }
};
