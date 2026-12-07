<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kecelakaans', function (Blueprint $table) {
            $table->id();
            $table->integer('perusahaan_id')->nullable()->index();
            $table->integer('kendaraan_id')->nullable()->index();
            $table->integer('pengemudi_id')->nullable()->index();
            $table->string('lokasi')->nullable();
            $table->dateTime('waktu')->nullable();
            $table->string('kendaraan_terlibat')->nullable();
            $table->string('korban')->nullable();
            $table->string('jenis_luka_berat')->nullable();
            $table->string('jml_luka_berat')->nullable();
            $table->string('jenis_luka_ringan')->nullable();
            $table->string('jml_luka_ringan')->nullable();
            $table->string('tingkat_kerusakan_kendaraan')->nullable();
            $table->dateTime('bts_waktu')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('kecelakaans');
    }
};
