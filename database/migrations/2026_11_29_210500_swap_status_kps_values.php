<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('kendaraans')->where('status_kps', 10)->update(['status_kps' => 20]);
        DB::table('kendaraans')->where('status_kps', 0)->update(['status_kps' => 10]);
        DB::table('kendaraans')->where('status_kps', 20)->update(['status_kps' => 0]);
    }

    public function down(): void
    {
        DB::table('kendaraans')->where('status_kps', 0)->update(['status_kps' => 20]);
        DB::table('kendaraans')->where('status_kps', 10)->update(['status_kps' => 0]);
        DB::table('kendaraans')->where('status_kps', 20)->update(['status_kps' => 10]);
    }
};
