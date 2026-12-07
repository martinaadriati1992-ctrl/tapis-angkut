<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('kecelakaans')
            ->whereNotNull('korban')
            ->whereNotIn('korban', [0, 4, 8, 10])
            ->exists()) {
            throw new RuntimeException('Nilai korban tidak dikenal; migrasi dihentikan agar data tidak berubah diam-diam.');
        }

        DB::table('kecelakaans')->where('korban', 0)->update(['korban' => 20]);
        DB::table('kecelakaans')->where('korban', 4)->update(['korban' => 22]);
        DB::table('kecelakaans')->where('korban', 8)->update(['korban' => 23]);
        DB::table('kecelakaans')->where('korban', 10)->update(['korban' => 21]);

        DB::table('kecelakaans')->where('korban', 20)->update(['korban' => 10]);
        DB::table('kecelakaans')->where('korban', 21)->update(['korban' => 0]);
        DB::table('kecelakaans')->where('korban', 22)->update(['korban' => 8]);
        DB::table('kecelakaans')->where('korban', 23)->update(['korban' => 4]);
    }

    public function down(): void
    {
        DB::table('kecelakaans')->where('korban', 0)->update(['korban' => 20]);
        DB::table('kecelakaans')->where('korban', 4)->update(['korban' => 22]);
        DB::table('kecelakaans')->where('korban', 8)->update(['korban' => 23]);
        DB::table('kecelakaans')->where('korban', 10)->update(['korban' => 21]);

        DB::table('kecelakaans')->where('korban', 20)->update(['korban' => 10]);
        DB::table('kecelakaans')->where('korban', 21)->update(['korban' => 0]);
        DB::table('kecelakaans')->where('korban', 22)->update(['korban' => 8]);
        DB::table('kecelakaans')->where('korban', 23)->update(['korban' => 4]);
    }
};
