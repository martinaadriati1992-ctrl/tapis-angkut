<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('pemeriksaans')
            ->whereNotNull('koreksi')
            ->whereNotIn('koreksi', [0, 1, 3, 5])
            ->exists()) {
            throw new RuntimeException('Nilai koreksi tidak dikenal; migrasi dihentikan agar data tidak berubah diam-diam.');
        }

        DB::table('pemeriksaans')->where('koreksi', 0)->update(['koreksi' => 20]);
        DB::table('pemeriksaans')->where('koreksi', 1)->update(['koreksi' => 21]);
        DB::table('pemeriksaans')->where('koreksi', 3)->update(['koreksi' => 22]);
        DB::table('pemeriksaans')->where('koreksi', 5)->update(['koreksi' => 23]);

        DB::table('pemeriksaans')->where('koreksi', 20)->update(['koreksi' => 5]);
        DB::table('pemeriksaans')->where('koreksi', 21)->update(['koreksi' => 3]);
        DB::table('pemeriksaans')->where('koreksi', 22)->update(['koreksi' => 1]);
        DB::table('pemeriksaans')->where('koreksi', 23)->update(['koreksi' => 0]);
    }

    public function down(): void
    {
        DB::table('pemeriksaans')->where('koreksi', 0)->update(['koreksi' => 20]);
        DB::table('pemeriksaans')->where('koreksi', 1)->update(['koreksi' => 21]);
        DB::table('pemeriksaans')->where('koreksi', 3)->update(['koreksi' => 22]);
        DB::table('pemeriksaans')->where('koreksi', 5)->update(['koreksi' => 23]);

        DB::table('pemeriksaans')->where('koreksi', 20)->update(['koreksi' => 5]);
        DB::table('pemeriksaans')->where('koreksi', 21)->update(['koreksi' => 3]);
        DB::table('pemeriksaans')->where('koreksi', 22)->update(['koreksi' => 1]);
        DB::table('pemeriksaans')->where('koreksi', 23)->update(['koreksi' => 0]);
    }
};
