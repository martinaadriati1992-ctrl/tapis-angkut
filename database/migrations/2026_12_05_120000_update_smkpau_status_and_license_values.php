<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('perusahaans')
            ->where(function ($query) {
                $query->whereNull('no_izin_penyelenggara')
                    ->orWhereRaw("TRIM(no_izin_penyelenggara) = ''");
            })
            ->update(['no_izin_penyelenggara' => null]);

        Schema::table('perusahaans', function (Blueprint $table) {
            $table->string('no_izin_penyelenggara', 20)->nullable()->change();
        });

        foreach (['perusahaans', 'kendaraans'] as $table) {
            DB::table($table)
                ->where('status_smkpau_perusahaan', 10)
                ->update(['status_smkpau_perusahaan' => 4]);
        }
    }

    public function down(): void
    {
        foreach (['perusahaans', 'kendaraans'] as $table) {
            DB::table($table)
                ->where('status_smkpau_perusahaan', 4)
                ->update(['status_smkpau_perusahaan' => 10]);
        }

        DB::table('perusahaans')
            ->whereNull('no_izin_penyelenggara')
            ->update(['no_izin_penyelenggara' => '']);

        Schema::table('perusahaans', function (Blueprint $table) {
            $table->string('no_izin_penyelenggara', 20)->nullable(false)->change();
        });
    }
};
