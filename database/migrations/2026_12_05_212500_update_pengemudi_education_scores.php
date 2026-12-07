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
            '0', '0.0', '1', '1.0', '2', '2.0', '3', '3.0', '4', '4.0',
            'sd', 'smp', 'sma', 'smk', 'sma/smk', 's1', 'sarjana', 'lainnya',
            'tidak ada',
        ];
        $placeholders = implode(',', array_fill(0, count($knownValues), '?'));

        if (DB::table('pengemudis')
            ->whereNotNull('pendidikan')
            ->whereRaw("TRIM(pendidikan) <> '' AND LOWER(TRIM(pendidikan)) NOT IN ($placeholders)", $knownValues)
            ->exists()) {
            throw new RuntimeException('Nilai pendidikan lama tidak dikenal; migrasi dihentikan agar data tidak berubah diam-diam.');
        }

        Schema::table('pengemudis', function (Blueprint $table) {
            $table->string('pendidikan_label')->nullable();
        });

        DB::table('pengemudis')->update([
            'pendidikan_label' => DB::raw("CASE
                WHEN LOWER(TRIM(pendidikan)) IN ('0', '0.0', 'sd') THEN 'SD'
                WHEN LOWER(TRIM(pendidikan)) IN ('1', '1.0', 'smp') THEN 'SMP'
                WHEN LOWER(TRIM(pendidikan)) IN ('2', '2.0', 'sma', 'smk', 'sma/smk') THEN 'SMA'
                WHEN LOWER(TRIM(pendidikan)) IN ('3', '3.0', 's1', 'sarjana') THEN 'Sarjana'
                WHEN LOWER(TRIM(pendidikan)) IN ('tidak ada') THEN 'Tidak Ada'
                ELSE NULL
            END"),
        ]);

        DB::table('pengemudis')->update([
            'pendidikan' => DB::raw("CASE
                WHEN LOWER(TRIM(pendidikan)) IN ('0', '0.0', 'sd', '1', '1.0', 'smp') THEN 0.5
                WHEN LOWER(TRIM(pendidikan)) IN ('2', '2.0', 'sma', 'smk', 'sma/smk') THEN 1
                WHEN LOWER(TRIM(pendidikan)) IN ('3', '3.0', 's1', 'sarjana') THEN 0
                WHEN LOWER(TRIM(pendidikan)) IN ('tidak ada') THEN 2
                ELSE NULL
            END"),
        ]);

        Schema::table('pengemudis', function (Blueprint $table) {
            $table->decimal('pendidikan', 2, 1)->nullable()->change();
        });
    }

    public function down()
    {
        DB::table('pengemudis')->update([
            'pendidikan' => DB::raw("CASE pendidikan_label
                WHEN 'Tidak Ada' THEN 4
                WHEN 'SD' THEN 0
                WHEN 'SMP' THEN 1
                WHEN 'SMA' THEN 2
                WHEN 'Sarjana' THEN 3
                ELSE NULL
            END"),
        ]);

        Schema::table('pengemudis', function (Blueprint $table) {
            $table->string('pendidikan')->nullable()->change();
            $table->dropColumn('pendidikan_label');
        });
    }
};
