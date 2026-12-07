<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('pengemudis')->where('sim', 10)->update(['sim' => 20]);
        DB::table('pengemudis')->where('sim', 0)->update(['sim' => 10]);
        DB::table('pengemudis')->where('sim', 20)->update(['sim' => 0]);
    }

    public function down(): void
    {
        DB::table('pengemudis')->where('sim', 0)->update(['sim' => 20]);
        DB::table('pengemudis')->where('sim', 10)->update(['sim' => 0]);
        DB::table('pengemudis')->where('sim', 20)->update(['sim' => 10]);
    }
};
