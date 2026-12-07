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
    }

    public function down(): void
    {
        DB::table('perusahaans')
            ->whereNull('no_izin_penyelenggara')
            ->update(['no_izin_penyelenggara' => '']);

        Schema::table('perusahaans', function (Blueprint $table) {
            $table->string('no_izin_penyelenggara', 20)->nullable(false)->change();
        });
    }
};
