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
        Schema::create('perusahaans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_perusahaan', 100)->unique(); 
            $table->string('alamat_perusahaan', 255);
            $table->string('nama_pemilik_perusahaan', 100); 
            $table->string('nohp_perusahaan', 20);
            $table->string('email_perusahaan', 50);
            $table->string('no_izin_penyelenggara', 20);
            $table->string('status_smkpau_perusahaan', 25);    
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
        Schema::dropIfExists('perusahaans');
    }
};
