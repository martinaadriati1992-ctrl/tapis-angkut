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
            $table->string('status_kps_label')->nullable()->after('status_kps');
        });

        DB::table('kendaraans')->where('status_kps', 0)->update([
            'status_kps_label' => '0 hari keterlambatan',
        ]);
        DB::table('kendaraans')->where('status_kps', 5)->update([
            'status_kps_label' => '>15 hari keterlambatan',
        ]);
        DB::table('kendaraans')->where('status_kps', 10)->update([
            'status_kps_label' => 'Tidak Ada',
        ]);
    }

    public function down()
    {
        DB::table('kendaraans')->where('status_kps', 5)->update([
            'status_kps' => 10,
        ]);

        Schema::table('kendaraans', function (Blueprint $table) {
            $table->dropColumn('status_kps_label');
        });
    }
};
