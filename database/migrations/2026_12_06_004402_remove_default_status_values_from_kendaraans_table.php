<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('ALTER TABLE `kendaraans` MODIFY `status_kps` SMALLINT UNSIGNED NULL DEFAULT NULL');
        DB::statement('ALTER TABLE `kendaraans` MODIFY `status_blue` SMALLINT UNSIGNED NULL DEFAULT NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('kendaraans')->whereNull('status_kps')->update(['status_kps' => 0]);
        DB::table('kendaraans')->whereNull('status_blue')->update(['status_blue' => 0]);

        DB::statement('ALTER TABLE `kendaraans` MODIFY `status_kps` SMALLINT UNSIGNED NOT NULL DEFAULT 0');
        DB::statement('ALTER TABLE `kendaraans` MODIFY `status_blue` SMALLINT UNSIGNED NOT NULL DEFAULT 0');
    }
};
