<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        $knownValues = ['ada', 'tidak ada'];
        $placeholders = implode(',', array_fill(0, count($knownValues), '?'));

        if (DB::table('pengemudis')
            ->whereNotNull('sk_jiwa_rohani')
            ->whereRaw(
                "TRIM(sk_jiwa_rohani) <> '' AND LOWER(TRIM(sk_jiwa_rohani)) NOT IN ($placeholders)",
                $knownValues
            )
            ->exists()) {
            throw new RuntimeException('Nilai surat keterangan lama tidak dikenal; migrasi dihentikan agar data tidak berubah diam-diam.');
        }

        DB::table('pengemudis')->update([
            'sk_jiwa_rohani' => DB::raw("CASE
                WHEN LOWER(TRIM(sk_jiwa_rohani)) = 'tidak ada' THEN 3
                ELSE NULL
            END"),
        ]);

        Schema::table('pengemudis', function (Blueprint $table) {
            $table->decimal('sk_jiwa_rohani', 2, 1)->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('pengemudis', function (Blueprint $table) {
            $table->string('sk_jiwa_rohani')->nullable()->change();
        });

        DB::table('pengemudis')->update([
            'sk_jiwa_rohani' => DB::raw("CASE
                WHEN sk_jiwa_rohani = 3 THEN 'Tidak Ada'
                WHEN sk_jiwa_rohani IN (0, 1.5) THEN 'Ada'
                ELSE NULL
            END"),
        ]);
    }
};
