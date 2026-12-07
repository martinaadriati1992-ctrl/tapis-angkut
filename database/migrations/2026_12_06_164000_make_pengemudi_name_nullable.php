<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengemudis', function (Blueprint $table) {
            $table->string('nama_pengemudi')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('pengemudis')
            ->whereNull('nama_pengemudi')
            ->update(['nama_pengemudi' => '']);

        Schema::table('pengemudis', function (Blueprint $table) {
            $table->string('nama_pengemudi')->nullable(false)->change();
        });
    }
};
