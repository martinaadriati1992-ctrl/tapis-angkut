<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('inspeksis')->where('sanksi', 0)->update(['sanksi' => 20]);
        DB::table('inspeksis')->where('sanksi', 15)->update(['sanksi' => 0]);
        DB::table('inspeksis')->where('sanksi', 20)->update(['sanksi' => 15]);
    }

    public function down(): void
    {
        DB::table('inspeksis')->where('sanksi', 15)->update(['sanksi' => 20]);
        DB::table('inspeksis')->where('sanksi', 0)->update(['sanksi' => 15]);
        DB::table('inspeksis')->where('sanksi', 20)->update(['sanksi' => 0]);
    }
};
