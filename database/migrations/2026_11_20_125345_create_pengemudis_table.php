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
        Schema::create('pengemudis', function (Blueprint $table) {
            $table->id();
            $table->integer('kendaraan_id')->nullable()->index();
            $table->string('perusahaan_id', 100)->nullable()->index();
            $table->string('nama_pengemudi');
            $table->string('sim')->nullable();
            $table->string('pendidikan')->nullable();
            $table->string('pelatihan')->nullable();
            $table->string('sk_jiwa_rohani')->nullable();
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
        Schema::dropIfExists('pengemudis');
    }
};
