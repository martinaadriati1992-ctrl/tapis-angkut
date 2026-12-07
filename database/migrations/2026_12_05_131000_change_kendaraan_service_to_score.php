<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $knownValues = [
            '0', '0.0', '1', '1.0', '2', '2.0', '3', '3.0', '3.5', '3.50',
            '4', '4.0', '5', '5.0',
            'tidak pernah', '1x', '3x', '6x', '9x', '12x', 'lainnya',
        ];
        $unknownValues = DB::table('kendaraans')
            ->whereNotNull('service')
            ->whereRaw("TRIM(service) <> ''")
            ->whereRaw(
                'LOWER(TRIM(service)) NOT IN (' . implode(',', array_fill(0, count($knownValues), '?')) . ')',
                $knownValues
            )
            ->distinct()
            ->pluck('service');

        if ($unknownValues->isNotEmpty()) {
            throw new RuntimeException(
                'Nilai service tidak dikenal ditemukan: ' . $unknownValues->implode(', ')
            );
        }

        DB::table('kendaraans')
            ->where(function ($query) {
                $query->whereNull('service')
                    ->orWhereRaw("TRIM(service) = ''");
            })
            ->update(['service' => null]);

        $scoreMappings = [
            ['4.0', ['5', '5.0', 'tidak pernah', 'lainnya']],
            ['3.5', ['4', '4.0', '3.5', '3.50', '1x']],
            ['3.0', ['3', '3.0', '3x']],
            ['2.0', ['2', '2.0', '6x']],
            ['1.0', ['1', '1.0', '9x']],
            ['0.0', ['0', '0.0', '12x']],
        ];

        foreach ($scoreMappings as [$score, $values]) {
            $placeholders = implode(',', array_fill(0, count($values), '?'));
            DB::table('kendaraans')
                ->whereRaw('LOWER(TRIM(service)) IN (' . $placeholders . ')', $values)
                ->update(['service' => $score]);
        }

        Schema::table('kendaraans', function (Blueprint $table) {
            $table->decimal('service', 2, 1)->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('kendaraans')
            ->whereRaw('LOWER(TRIM(service)) IN (?, ?, ?)', ['4', '4.0', '4.00'])
            ->update(['service' => '5']);
        DB::table('kendaraans')
            ->whereRaw('LOWER(TRIM(service)) IN (?, ?)', ['3.5', '3.50'])
            ->update(['service' => '4']);

        Schema::table('kendaraans', function (Blueprint $table) {
            $table->string('service', 15)->nullable()->change();
        });
    }
};
