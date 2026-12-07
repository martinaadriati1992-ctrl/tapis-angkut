<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pemeriksaans', function (Blueprint $table) {
            if (!Schema::hasColumn('pemeriksaans', 'pengemudi_id')) {
                $table->integer('pengemudi_id')->nullable();
            }

            if (!Schema::hasColumn('pemeriksaans', 'kecelakaan_id')) {
                $table->integer('kecelakaan_id')->nullable();
            }

            if (!Schema::hasColumn('pemeriksaans', 'inspeksi_id')) {
                $table->integer('inspeksi_id')->nullable();
            }

            $table->index('pengemudi_id');
            $table->index('kecelakaan_id');
            $table->index('inspeksi_id');
        });
    }

    public function down()
    {
        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->dropIndex(['pengemudi_id']);
            $table->dropIndex(['kecelakaan_id']);
            $table->dropIndex(['inspeksi_id']);
            $table->dropColumn(['pengemudi_id', 'kecelakaan_id', 'inspeksi_id']);
        });
    }
};
