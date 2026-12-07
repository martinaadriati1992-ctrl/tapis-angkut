<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        foreach (['perusahaans', 'kendaraans'] as $table) {
            $column = 'status_smkpau_perusahaan';

            if (DB::table($table)
                ->whereNotNull($column)
                ->whereRaw("LOWER(TRIM($column)) NOT IN ('terdaftar', 'tidak terdaftar', '10', '0')")
                ->exists()) {
                throw new RuntimeException("Data status SMKPAU tidak dikenal ditemukan pada tabel $table.");
            }

            DB::table($table)
                ->whereRaw("LOWER(TRIM($column)) = ?", ['terdaftar'])
                ->update([$column => 10]);

            DB::table($table)
                ->whereRaw("LOWER(TRIM($column)) = ?", ['tidak terdaftar'])
                ->update([$column => 0]);
        }

        Schema::table('perusahaans', function (Blueprint $table) {
            $table->unsignedSmallInteger('status_smkpau_perusahaan')->change();
        });

        Schema::table('kendaraans', function (Blueprint $table) {
            $table->unsignedSmallInteger('status_smkpau_perusahaan')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('perusahaans', function (Blueprint $table) {
            $table->string('status_smkpau_perusahaan', 25)->change();
        });

        Schema::table('kendaraans', function (Blueprint $table) {
            $table->string('status_smkpau_perusahaan', 25)->nullable()->change();
        });

        foreach (['perusahaans', 'kendaraans'] as $table) {
            $column = 'status_smkpau_perusahaan';

            DB::table($table)->where($column, 10)->update([$column => 'Terdaftar']);
            DB::table($table)->where($column, 0)->update([$column => 'Tidak terdaftar']);
        }
    }
};
