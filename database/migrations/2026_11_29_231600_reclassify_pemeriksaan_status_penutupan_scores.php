<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('pemeriksaans')
            ->where('status_penutupan', 3)
            ->update(['status_penutupan' => 56]);

        DB::table('pemeriksaans')
            ->where('status_penutupan', 5)
            ->update(['status_penutupan' => 76]);
    }

    public function down(): void
    {
        DB::table('pemeriksaans')
            ->where('status_penutupan', 56)
            ->update(['status_penutupan' => 3]);

        DB::table('pemeriksaans')
            ->where('status_penutupan', 76)
            ->update(['status_penutupan' => 5]);
    }
};
