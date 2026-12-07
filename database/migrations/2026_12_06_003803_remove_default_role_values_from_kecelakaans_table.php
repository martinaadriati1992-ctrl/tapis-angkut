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
        Schema::table('kecelakaans', function (Blueprint $table) {
            $table->string('peran_dalam_kejadian')->nullable()->default(null)->change();
            $table->unsignedSmallInteger('skor_peran_dalam_kejadian')->nullable()->default(null)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('kecelakaans', function (Blueprint $table) {
            $table->string('peran_dalam_kejadian')->default('Tidak Ada')->change();
            $table->unsignedSmallInteger('skor_peran_dalam_kejadian')->default(0)->change();
        });
    }
};
