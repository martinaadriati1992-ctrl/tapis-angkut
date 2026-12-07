<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        $hasStatusKps = Schema::hasColumn('kendaraans', 'status_kps');
        $hasStatusBlue = Schema::hasColumn('kendaraans', 'status_blue');
        $hasNoKps = Schema::hasColumn('kendaraans', 'no_kps');
        $hasNoBlue = Schema::hasColumn('kendaraans', 'no_blue');

        if (! $hasStatusKps) {
            Schema::table('kendaraans', function (Blueprint $table) {
                $table->unsignedSmallInteger('status_kps')->default(0)->after('trayek');
            });
        }

        if (! $hasStatusBlue) {
            Schema::table('kendaraans', function (Blueprint $table) {
                $table->unsignedSmallInteger('status_blue')->default(0)->after('status_kps');
            });
        }

        $indexesToDrop = [];
        foreach (DB::select('SHOW INDEX FROM kendaraans') as $index) {
            if (
                (int) $index->Non_unique === 0
                && in_array($index->Column_name, ['status_kps', 'status_blue', 'no_kps', 'no_blue'], true)
            ) {
                $indexesToDrop[$index->Key_name] = true;
            }
        }

        foreach (array_keys($indexesToDrop) as $indexName) {
            Schema::table('kendaraans', function (Blueprint $table) use ($indexName) {
                $table->dropUnique($indexName);
            });
        }

        $kpsFallback = $hasNoKps
            ? "CASE WHEN no_kps IS NOT NULL AND TRIM(no_kps) <> '' THEN 10 ELSE 0 END"
            : '0';
        $blueFallback = $hasNoBlue
            ? "CASE WHEN no_blue IS NOT NULL AND TRIM(no_blue) <> '' THEN 10 ELSE 0 END"
            : '0';

        DB::table('kendaraans')->update([
            'status_kps' => DB::raw($hasStatusKps
                ? "CASE
                    WHEN status_kps IS NULL OR TRIM(status_kps) = '' THEN $kpsFallback
                    WHEN LOWER(TRIM(status_kps)) IN ('0', 'tidak terdaftar') THEN 0
                    ELSE 10
                END"
                : $kpsFallback),
            'status_blue' => DB::raw($hasStatusBlue
                ? "CASE
                    WHEN status_blue IS NULL OR TRIM(status_blue) = '' THEN $blueFallback
                    WHEN LOWER(TRIM(status_blue)) IN ('0', 'tidak terdaftar') THEN 0
                    ELSE 10
                END"
                : $blueFallback),
        ]);

        DB::statement('ALTER TABLE `kendaraans` MODIFY `status_kps` SMALLINT UNSIGNED NOT NULL DEFAULT 0');
        DB::statement('ALTER TABLE `kendaraans` MODIFY `status_blue` SMALLINT UNSIGNED NOT NULL DEFAULT 0');

        $legacyColumns = array_values(array_filter([
            'no_kps',
            'tgl_akhir_kps',
            'no_blue',
            'tgl_akhir_blue',
        ], function ($column) {
            return Schema::hasColumn('kendaraans', $column);
        }));

        if ($legacyColumns !== []) {
            Schema::table('kendaraans', function (Blueprint $table) use ($legacyColumns) {
                $table->dropColumn($legacyColumns);
            });
        }
    }

    public function down()
    {
        Schema::table('kendaraans', function (Blueprint $table) {
            $table->string('no_kps', 20)->nullable()->unique();
            $table->dateTime('tgl_akhir_kps', 6)->nullable();
            $table->string('no_blue', 20)->nullable()->unique();
            $table->dateTime('tgl_akhir_blue', 6)->nullable();
        });

        Schema::table('kendaraans', function (Blueprint $table) {
            $table->dropColumn(['status_kps', 'status_blue']);
        });
    }
};
