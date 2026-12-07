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
            $table->string('peran_dalam_kejadian')->default('Tidak Ada')->after('waktu');
            $table->unsignedSmallInteger('skor_peran_dalam_kejadian')->default(0)->after('peran_dalam_kejadian');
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
            $table->dropColumn(['peran_dalam_kejadian', 'skor_peran_dalam_kejadian']);
        });
    }
};
