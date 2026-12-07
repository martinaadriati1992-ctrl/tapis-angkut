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
        Schema::create('kendaraans', function (Blueprint $table) {
            $table->id();
            $table->integer('perusahaan_id')->nullable()->index();
            $table->string('nama_perusahaan', 100)->nullable()->index();
            $table->string('alamat_perusahaan', 255)->nullable();
            $table->string('status_smkpau_perusahaan', 25)->nullable();
            $table->string('plat_nomor', 20)->unique()->nullable();
            $table->string('domisili', 20)->nullable();
            $table->string('merek_kendaraan', 25)->nullable();
            $table->string('no_rangka', 25)->unique()->nullable();
            $table->string('no_mesin', 25)->unique()->nullable();
            $table->string('jenis_kendaraan', 15)->nullable();
            $table->string('jenis_layanan', 20)->nullable();
            $table->string('trayek', 25)->nullable();
            $table->string('no_kps', 20)->unique()->nullable();
            $table->dateTime('tgl_akhir_kps', 6)->nullable();
            $table->string('no_blue', 20)->unique()->nullable();
            $table->dateTime('tgl_akhir_blue', 6)->nullable();
            $table->string('service', 15)->nullable();
            $table->string('jarak_tempuh', 15)->nullable();
            $table->string('inspeksi', 35)->nullable();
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
        Schema::dropIfExists('kendaraans');
    }
};
