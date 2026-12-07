<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('pemeriksaans')
            ->whereNotNull('status_penutupan')
            ->update(['status_penutupan' => null]);

        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->decimal('status_penutupan', 3, 1)->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('pemeriksaans')
            ->where('status_penutupan', 2.5)
            ->update(['status_penutupan' => 56]);
        DB::table('pemeriksaans')
            ->where('status_penutupan', 5)
            ->update(['status_penutupan' => 76]);

        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->unsignedSmallInteger('status_penutupan')->nullable()->change();
        });
    }
};
