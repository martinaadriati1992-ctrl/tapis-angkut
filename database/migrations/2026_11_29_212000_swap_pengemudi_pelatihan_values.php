<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('pengemudis')->where('pelatihan', 10)->update(['pelatihan' => 20]);
        DB::table('pengemudis')->where('pelatihan', 0)->update(['pelatihan' => 10]);
        DB::table('pengemudis')->where('pelatihan', 20)->update(['pelatihan' => 0]);
    }

    public function down(): void
    {
        DB::table('pengemudis')->where('pelatihan', 0)->update(['pelatihan' => 20]);
        DB::table('pengemudis')->where('pelatihan', 10)->update(['pelatihan' => 0]);
        DB::table('pengemudis')->where('pelatihan', 20)->update(['pelatihan' => 10]);
    }
};
