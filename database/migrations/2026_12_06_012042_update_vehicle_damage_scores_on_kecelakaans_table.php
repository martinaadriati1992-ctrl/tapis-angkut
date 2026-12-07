<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('kecelakaans', function (Blueprint $table) {
            $table->decimal('skor_tingkat_kerusakan_kendaraan', 4, 2)->nullable()->change();
        });

        $categories = [
            'Tidak Ada' => ['Tidak Ada', '0.00'],
            'Body Lecet atau Penyok' => ['Body Lecet/ Penyok', '0.30'],
            'Body Lecet/ Penyok' => ['Body Lecet/ Penyok', '0.30'],
            'Body Retak atau Patah' => ['Body Retak/ Patah', '0.60'],
            'Body Retak/ Patah' => ['Body Retak/ Patah', '0.60'],
            'Chasis Terdorong' => ['Chasis Terdorong', '0.90'],
            'Chasis Retak/Patah' => ['Chasis Retak/ Patah', '1.20'],
            'Chasis Retak/ Patah' => ['Chasis Retak/ Patah', '1.20'],
            'Kerusakan Body < 60%' => ['Kerusakan <70%', '1.80'],
            'Kerusakan <30%' => ['Kerusakan <30%', '1.50'],
            'Kerusakan <70%' => ['Kerusakan <70%', '1.80'],
            'Kerusakan Body > 70%' => ['Rusak Berat', '2.25'],
            'Rusak Parah' => ['Rusak Berat', '2.25'],
            'Rusak Berat' => ['Rusak Berat', '2.25'],
        ];

        foreach ($categories as $oldLabel => [$newLabel, $score]) {
            DB::table('kecelakaans')
                ->where('tingkat_kerusakan_kendaraan', $oldLabel)
                ->update([
                    'tingkat_kerusakan_kendaraan' => $newLabel,
                    'skor_tingkat_kerusakan_kendaraan' => $score,
                ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $categories = [
            'Tidak Ada' => ['Tidak Ada', 0],
            'Body Lecet/ Penyok' => ['Body Lecet atau Penyok', 6],
            'Body Retak/ Patah' => ['Body Retak atau Patah', 6],
            'Chasis Terdorong' => ['Chasis Terdorong', 6],
            'Chasis Retak/ Patah' => ['Chasis Retak/Patah', 6],
            'Kerusakan <30%' => ['Kerusakan Body < 60%', 6],
            'Kerusakan <70%' => ['Kerusakan Body < 60%', 6],
            'Rusak Berat' => ['Rusak Parah', 6],
        ];

        foreach ($categories as $newLabel => [$oldLabel, $score]) {
            DB::table('kecelakaans')
                ->where('tingkat_kerusakan_kendaraan', $newLabel)
                ->update([
                    'tingkat_kerusakan_kendaraan' => $oldLabel,
                    'skor_tingkat_kerusakan_kendaraan' => $score,
                ]);
        }

        Schema::table('kecelakaans', function (Blueprint $table) {
            $table->unsignedSmallInteger('skor_tingkat_kerusakan_kendaraan')->nullable()->change();
        });
    }
};
