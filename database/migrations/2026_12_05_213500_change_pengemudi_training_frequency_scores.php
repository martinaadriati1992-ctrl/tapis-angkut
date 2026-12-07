<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        if (DB::table('pengemudis')
            ->whereNotNull('pelatihan')
            ->whereNotIn('pelatihan', [0, 10])
            ->exists()) {
            throw new RuntimeException('Nilai pelatihan lama tidak dikenal; migrasi dihentikan agar data tidak berubah diam-diam.');
        }

        DB::table('pengemudis')->where('pelatihan', 10)->update(['pelatihan' => 3]);
        // The legacy "Ada" value does not identify a training frequency.
        DB::table('pengemudis')->where('pelatihan', 0)->update(['pelatihan' => null]);
    }

    public function down()
    {
        DB::table('pengemudis')->whereIn('pelatihan', [0, 1, 2])->update(['pelatihan' => 0]);
        DB::table('pengemudis')->where('pelatihan', 3)->update(['pelatihan' => 10]);
    }
};
