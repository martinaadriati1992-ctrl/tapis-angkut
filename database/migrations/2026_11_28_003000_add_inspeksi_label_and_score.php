<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        $mappings = [
            [
                'values' => ['0', '0.0', 'tidak pernah', 'tidak_pernah'],
                'score' => 0,
                'label' => 'Tidak Pernah',
            ],
            [
                'values' => ['1', '1.0', 'setiap keberangkatan', 'setiap_berangkat'],
                'score' => 5,
                'label' => 'Setiap Keberangkatan',
            ],
            [
                'values' => ['2', '2.0', 'setiap kedatangan', 'tiap_kedatangan'],
                'score' => 5,
                'label' => 'Setiap Kedatangan',
            ],
            [
                'values' => ['3', '3.0', 'diatas jadwal', 'di atas jadwal', 'diatas_jadwal'],
                'score' => 5,
                'label' => 'Diatas Jadwal',
            ],
            [
                'values' => [
                    '4',
                    '4.0',
                    'setiap keberangkatan dan kedatangan',
                    'jadwal keberangkatan dan kedatangan',
                    'jadwal_keberangkatan_kedatangan',
                ],
                'score' => 5,
                'label' => 'Setiap Keberangkatan dan Kedatangan',
            ],
        ];

        $knownValues = [];
        foreach ($mappings as $mapping) {
            $knownValues = array_merge($knownValues, $mapping['values']);
        }

        $placeholders = implode(',', array_fill(0, count($knownValues), '?'));
        if (DB::table('kendaraans')
            ->whereNotNull('inspeksi')
            ->whereRaw("LOWER(TRIM(inspeksi)) NOT IN ($placeholders)", $knownValues)
            ->exists()) {
            throw new RuntimeException('Nilai inspeksi lama tidak dikenal; migrasi dihentikan agar data tidak berubah diam-diam.');
        }

        Schema::table('kendaraans', function (Blueprint $table) {
            $table->string('inspeksi_label', 100)->nullable()->after('inspeksi');
        });

        foreach ($mappings as $mapping) {
            $placeholders = implode(',', array_fill(0, count($mapping['values']), '?'));
            DB::table('kendaraans')
                ->whereRaw("LOWER(TRIM(inspeksi)) IN ($placeholders)", $mapping['values'])
                ->update([
                    'inspeksi' => $mapping['score'],
                    'inspeksi_label' => $mapping['label'],
                ]);
        }

        Schema::table('kendaraans', function (Blueprint $table) {
            $table->unsignedSmallInteger('inspeksi')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('kendaraans', function (Blueprint $table) {
            $table->string('inspeksi', 35)->nullable()->change();
        });

        DB::table('kendaraans')->whereNotNull('inspeksi_label')->update([
            'inspeksi' => DB::raw("CASE inspeksi_label
                WHEN 'Tidak Pernah' THEN '0'
                WHEN 'Setiap Keberangkatan' THEN '1'
                WHEN 'Setiap Kedatangan' THEN '2'
                WHEN 'Diatas Jadwal' THEN '3'
                WHEN 'Setiap Keberangkatan dan Kedatangan' THEN '4'
                ELSE inspeksi
            END"),
        ]);

        Schema::table('kendaraans', function (Blueprint $table) {
            $table->dropColumn('inspeksi_label');
        });
    }
};
