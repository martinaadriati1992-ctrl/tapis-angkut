<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kecelakaans', function (Blueprint $table) {
            $table->dropColumn([
                'korban',
                'jenis_luka_berat',
                'skor_jenis_luka_berat',
                'jml_luka_berat',
                'jenis_luka_ringan',
                'skor_jenis_luka_ringan',
                'jml_luka_ringan',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('kecelakaans', function (Blueprint $table) {
            $table->unsignedSmallInteger('korban')->nullable();
            $table->string('jenis_luka_berat')->nullable();
            $table->unsignedSmallInteger('skor_jenis_luka_berat')->nullable();
            $table->string('jml_luka_berat')->nullable();
            $table->string('jenis_luka_ringan')->nullable();
            $table->unsignedSmallInteger('skor_jenis_luka_ringan')->nullable();
            $table->string('jml_luka_ringan')->nullable();
        });
    }
};
