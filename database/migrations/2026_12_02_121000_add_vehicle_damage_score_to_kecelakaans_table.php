<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('kecelakaans', function (Blueprint $table) {
            $table->unsignedSmallInteger('skor_tingkat_kerusakan_kendaraan')->nullable()->after('tingkat_kerusakan_kendaraan');
        });
    }

    public function down()
    {
        Schema::table('kecelakaans', function (Blueprint $table) {
            $table->dropColumn('skor_tingkat_kerusakan_kendaraan');
        });
    }
};
