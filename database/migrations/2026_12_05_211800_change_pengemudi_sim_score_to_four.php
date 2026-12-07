<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::table('pengemudis')->where('sim', 10)->update(['sim' => 4]);
    }

    public function down()
    {
        DB::table('pengemudis')->where('sim', 4)->update(['sim' => 10]);
    }
};
