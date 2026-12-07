<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->dropIndex(['inspeksi_id']);
            $table->dropColumn('inspeksi_id');
        });
    }

    public function down(): void
    {
        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->integer('inspeksi_id')->nullable();
            $table->index('inspeksi_id');
        });
    }
};
