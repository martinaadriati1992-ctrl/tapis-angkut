<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('kendaraans', function (Blueprint $table) {
            $table->string('status_blue_label')->nullable()->after('status_blue');
        });

        DB::table('kendaraans')->where('status_blue', 0)->update([
            'status_blue_label' => '0 hari keterlambatan',
        ]);
        DB::table('kendaraans')->where('status_blue', 5)->update([
            'status_blue_label' => '>15 hari keterlambatan',
        ]);
        DB::table('kendaraans')->where('status_blue', 10)->update([
            'status_blue_label' => 'Tidak Ada',
        ]);
    }

    public function down()
    {
        DB::table('kendaraans')->where('status_blue', 5)->update([
            'status_blue' => 10,
        ]);

        Schema::table('kendaraans', function (Blueprint $table) {
            $table->dropColumn('status_blue_label');
        });
    }
};
