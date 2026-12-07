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
            '0', '0.0', '1', '1.0', '2', '2.0', '3', '3.0',
            '4', '4.0', '5', '5.0', '6', '6.0', '7', '7.0',
            'tidak ada',
            '<5.475 km', '< 5.475 km',
            '<10.950 km', '< 10.950 km',
            '<21.900 km', '< 21.900 km',
            '<43.800 km', '< 43.800 km',
            '<48.800 km', '< 48.800 km',
            '<87.600 km', '< 87.600 km',
            '<131.400 km', '< 131.400 km',
            '>131.400 km', '> 131.400 km',
            'lainnya',
        ];
        $unknownValues = DB::table('kendaraans')
            ->whereNotNull('jarak_tempuh')
            ->whereRaw("TRIM(jarak_tempuh) <> ''")
            ->whereRaw(
                'LOWER(TRIM(jarak_tempuh)) NOT IN (' . implode(',', array_fill(0, count($knownValues), '?')) . ')',
                $knownValues
            )
            ->distinct()
            ->pluck('jarak_tempuh');

        if ($unknownValues->isNotEmpty()) {
            throw new RuntimeException(
                'Nilai jarak tempuh tidak dikenal ditemukan: ' . $unknownValues->implode(', ')
            );
        }

        DB::table('kendaraans')
            ->where(function ($query) {
                $query->whereNull('jarak_tempuh')
                    ->orWhereRaw("TRIM(jarak_tempuh) = ''");
            })
            ->update(['jarak_tempuh' => null]);

        $scoreMappings = [
            ['4.0', ['0', '0.0', '7', '7.0', 'tidak ada', 'lainnya', '>131.400 km', '> 131.400 km']],
            ['3.5', ['6', '6.0', '<131.400 km', '< 131.400 km']],
            ['3.0', ['5', '5.0', '<87.600 km', '< 87.600 km']],
            ['2.5', ['4', '4.0', '<43.800 km', '< 43.800 km', '<48.800 km', '< 48.800 km']],
            ['2.0', ['3', '3.0', '<21.900 km', '< 21.900 km']],
            ['1.5', ['2', '2.0', '<10.950 km', '< 10.950 km']],
            ['1.0', ['1', '1.0', '<5.475 km', '< 5.475 km']],
        ];

        foreach ($scoreMappings as [$score, $values]) {
            $placeholders = implode(',', array_fill(0, count($values), '?'));
            DB::table('kendaraans')
                ->whereRaw('LOWER(TRIM(jarak_tempuh)) IN (' . $placeholders . ')', $values)
                ->update(['jarak_tempuh' => $score]);
        }

        Schema::table('kendaraans', function (Blueprint $table) {
            $table->decimal('jarak_tempuh', 2, 1)->nullable()->change();
        });
    }

    public function down(): void
    {
        $legacyValues = [
            ['7', ['4', '4.0', '4.00']],
            ['6', ['3.5', '3.50']],
            ['5', ['3', '3.0', '3.00']],
            ['4', ['2.5', '2.50']],
            ['3', ['2', '2.0', '2.00']],
            ['2', ['1.5', '1.50']],
            ['1', ['1', '1.0', '1.00']],
        ];

        foreach ($legacyValues as [$legacyValue, $scores]) {
            $placeholders = implode(',', array_fill(0, count($scores), '?'));
            DB::table('kendaraans')
                ->whereRaw('LOWER(TRIM(jarak_tempuh)) IN (' . $placeholders . ')', $scores)
                ->update(['jarak_tempuh' => $legacyValue]);
        }

        Schema::table('kendaraans', function (Blueprint $table) {
            $table->string('jarak_tempuh', 15)->nullable()->change();
        });
    }
};
