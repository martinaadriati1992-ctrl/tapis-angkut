<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('kecelakaans', function (Blueprint $table) {
            $table->unsignedSmallInteger('skor_jenis_luka_ringan')->nullable()->after('jenis_luka_ringan');
        });
    }

    public function down()
    {
        Schema::table('kecelakaans', function (Blueprint $table) {
            $table->dropColumn('skor_jenis_luka_ringan');
        });
    }
};
