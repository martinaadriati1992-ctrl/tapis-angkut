<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::table('kendaraans')
            ->whereNotNull('perusahaan_id')
            ->orderBy('id')
            ->chunkById(100, function ($kendaraans) {
                $perusahaanIds = $kendaraans->pluck('perusahaan_id')->unique();
                $namaPerusahaan = DB::table('perusahaans')
                    ->whereIn('id', $perusahaanIds)
                    ->pluck('nama_perusahaan', 'id');

                foreach ($kendaraans as $kendaraan) {
                    if (isset($namaPerusahaan[$kendaraan->perusahaan_id])) {
                        DB::table('kendaraans')
                            ->where('id', $kendaraan->id)
                            ->update(['nama_perusahaan' => $namaPerusahaan[$kendaraan->perusahaan_id]]);
                    }
                }
            });
    }

    public function down()
    {
        // Existing vehicle company names cannot be safely restored to their previous values.
    }
};
