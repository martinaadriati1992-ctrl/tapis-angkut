<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('kecelakaans')
            ->whereNotNull('kendaraan_terlibat')
            ->whereNotIn('kendaraan_terlibat', [0, 4, 8, 10])
            ->exists()) {
            throw new RuntimeException('Nilai kendaraan terlibat tidak dikenal; migrasi dihentikan agar data tidak berubah diam-diam.');
        }

        DB::table('kecelakaans')->where('kendaraan_terlibat', 0)->update(['kendaraan_terlibat' => 20]);
        DB::table('kecelakaans')->where('kendaraan_terlibat', 4)->update(['kendaraan_terlibat' => 22]);
        DB::table('kecelakaans')->where('kendaraan_terlibat', 8)->update(['kendaraan_terlibat' => 23]);
        DB::table('kecelakaans')->where('kendaraan_terlibat', 10)->update(['kendaraan_terlibat' => 21]);

        DB::table('kecelakaans')->where('kendaraan_terlibat', 20)->update(['kendaraan_terlibat' => 10]);
        DB::table('kecelakaans')->where('kendaraan_terlibat', 21)->update(['kendaraan_terlibat' => 0]);
        DB::table('kecelakaans')->where('kendaraan_terlibat', 22)->update(['kendaraan_terlibat' => 8]);
        DB::table('kecelakaans')->where('kendaraan_terlibat', 23)->update(['kendaraan_terlibat' => 4]);
    }

    public function down(): void
    {
        DB::table('kecelakaans')->where('kendaraan_terlibat', 0)->update(['kendaraan_terlibat' => 20]);
        DB::table('kecelakaans')->where('kendaraan_terlibat', 4)->update(['kendaraan_terlibat' => 22]);
        DB::table('kecelakaans')->where('kendaraan_terlibat', 8)->update(['kendaraan_terlibat' => 23]);
        DB::table('kecelakaans')->where('kendaraan_terlibat', 10)->update(['kendaraan_terlibat' => 21]);

        DB::table('kecelakaans')->where('kendaraan_terlibat', 20)->update(['kendaraan_terlibat' => 10]);
        DB::table('kecelakaans')->where('kendaraan_terlibat', 21)->update(['kendaraan_terlibat' => 0]);
        DB::table('kecelakaans')->where('kendaraan_terlibat', 22)->update(['kendaraan_terlibat' => 8]);
        DB::table('kecelakaans')->where('kendaraan_terlibat', 23)->update(['kendaraan_terlibat' => 4]);
    }
};
