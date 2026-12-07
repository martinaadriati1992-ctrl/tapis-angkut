<?php

namespace App\Charts;

use App\Models\Pengemudi;
use App\Models\Perusahaan;
use App\Support\StatusResiko;
use ArielMejiaDev\LarapexCharts\LarapexChart;
use Illuminate\Support\Collection;

class NilaiPerusahaanHorizontalBarChart
{
    private const MAX_SCORES = [
        'no_izin_penyelenggara' => 6,
        'status_smkpau' => 4,
        'jenis_kendaraan' => 2.5,
        'umur_kendaraan' => 3.5,
        'trayek' => 4,
        'status_kps' => 10,
        'status_blue' => 10,
        'service' => 4,
        'jarak_tempuh' => 4,
        'sim' => 4,
        'pendidikan' => 2,
        'pelatihan' => 3,
        'sk_jiwa_rohani' => 3,
        'temuan' => 7.5,
        'inspeksi' => 2,
        'sanksi' => 10.5,
        'peran_dalam_kejadian' => 3,
        'kendaraan_terlibat' => 2.25,
        'status_meninggal_dunia' => 3,
        'status_luka_berat' => 1.5,
        'status_luka_ringan' => 0.75,
        'tingkat_kerusakan_kendaraan' => 2.25,
        'waktu_penyelesaian_kecelakaan' => 2.25,
        'status_penutupan' => 5,
    ];

    protected $chart;

    public function __construct(LarapexChart $chart)
    {
        $this->chart = $chart;
    }

    public function build(): array
    {
        $companies = Perusahaan::with([
            'kendaraan:id,perusahaan_id,jenis_kendaraan,umur_kendaraan,trayek,status_kps,status_blue,service,jarak_tempuh',
            'kecelakaan:id,perusahaan_id,peran_dalam_kejadian,skor_peran_dalam_kejadian,kendaraan_terlibat,status_meninggal_dunia,status_luka_berat,status_luka_ringan,tingkat_kerusakan_kendaraan,skor_tingkat_kerusakan_kendaraan,waktu_penyelesaian_kecelakaan',
            'inspeksi:id,perusahaan_id,sanksi,sanksi_label,inspeksi,inspeksi_label,temuan,temuan_score',
            'pemeriksaan:id,perusahaan_id,status_penutupan',
        ])->orderBy('nama_perusahaan')
            ->get(['id', 'nama_perusahaan', 'no_izin_penyelenggara', 'status_smkpau_perusahaan']);

        $vehicleIds = $companies->flatMap(function (Perusahaan $company) {
            return $company->kendaraan->pluck('id');
        })->unique()->values();

        $driversByVehicle = $vehicleIds->isEmpty()
            ? collect()
            : Pengemudi::whereIn('kendaraan_id', $vehicleIds)
                ->get(['id', 'kendaraan_id', 'sim', 'pendidikan', 'pelatihan', 'sk_jiwa_rohani'])
                ->groupBy('kendaraan_id');

        $companyScores = $companies->map(function (Perusahaan $company) use ($driversByVehicle) {
            $vehicles = $company->kendaraan;
            $drivers = $vehicles->flatMap(function ($vehicle) use ($driversByVehicle) {
                return $driversByVehicle->get($vehicle->id, collect());
            });

            $scores = [
                'no_izin_penyelenggara' => $this->hasPermitNumber($company->no_izin_penyelenggara) ? 0 : 6,
                'status_smkpau' => $this->score($company->status_smkpau_perusahaan, 4),
                'jenis_kendaraan' => $this->maximumScore($vehicles, 'jenis_kendaraan', 2.5),
                'umur_kendaraan' => $this->maximumScore($vehicles, 'umur_kendaraan', 3.5),
                'trayek' => $this->maximumScore($vehicles, 'trayek', 4),
                'status_kps' => $this->maximumScore($vehicles, 'status_kps', 10),
                'status_blue' => $this->maximumScore($vehicles, 'status_blue', 10),
                'service' => $this->maximumScore($vehicles, 'service', 4),
                'jarak_tempuh' => $this->maximumScore($vehicles, 'jarak_tempuh', 4),
                'sim' => $this->maximumScore($drivers, 'sim', 4),
                'pendidikan' => $this->maximumScore($drivers, 'pendidikan', 2),
                'pelatihan' => $this->maximumScore($drivers, 'pelatihan', 3),
                'sk_jiwa_rohani' => $this->maximumScore($drivers, 'sk_jiwa_rohani', 3),
                'temuan' => $this->maximumScore($company->inspeksi, 'temuan_score', 7.5),
                'inspeksi' => $this->maximumScore($company->inspeksi, 'inspeksi', 2),
                'sanksi' => $this->maximumScore($company->inspeksi, 'sanksi', 10.5),
                'peran_dalam_kejadian' => $this->minimumScore($company->kecelakaan, 'skor_peran_dalam_kejadian'),
                'kendaraan_terlibat' => $this->minimumScore($company->kecelakaan, 'kendaraan_terlibat'),
                'status_meninggal_dunia' => $this->minimumScore($company->kecelakaan, 'status_meninggal_dunia'),
                'status_luka_berat' => $this->minimumScore($company->kecelakaan, 'status_luka_berat'),
                'status_luka_ringan' => $this->minimumScore($company->kecelakaan, 'status_luka_ringan'),
                'tingkat_kerusakan_kendaraan' => $this->minimumScore($company->kecelakaan, 'skor_tingkat_kerusakan_kendaraan'),
                'waktu_penyelesaian_kecelakaan' => $this->minimumScore($company->kecelakaan, 'waktu_penyelesaian_kecelakaan'),
                'status_penutupan' => $this->maximumScore($company->pemeriksaan, 'status_penutupan', 5),
            ];

            $inspectionLabelsByScore = [
                '0' => 'Setiap Keberangkatan/ Kedatangan',
                '1' => '< Jadwal Keberangkatan/ Kedatangan atau > Jadwal Keberangkatan/ Kedatangan',
                '2' => 'Tidak Pernah Inspeksi',
            ];
            $highestIntensityInspection = $company->inspeksi->sortByDesc(function ($inspection) {
                return $this->score($inspection->inspeksi, 2);
            })->first();
            $inspectionLabel = $highestIntensityInspection
                ? trim((string) $highestIntensityInspection->inspeksi_label)
                : '';
            if ($inspectionLabel === '' && $company->inspeksi->isNotEmpty()) {
                $inspectionLabel = $inspectionLabelsByScore[(string) $scores['inspeksi']] ?? null;
            }

            $normalizedTotal = 0;
            foreach (self::MAX_SCORES as $metric => $maximum) {
                $normalizedTotal += min(max($scores[$metric], 0), $maximum) / $maximum;
                $scores[$metric] = round($scores[$metric], 2);
            }

            $totalPercentage = round(($normalizedTotal / count(self::MAX_SCORES)) * 100, 1);

            return [
                'name' => $company->nama_perusahaan,
                'inspeksi_label' => $inspectionLabel,
                'scores' => $scores,
                'has_risk_data' => true,
                'status_resiko' => StatusResiko::dariPersentase($totalPercentage),
                'total_percentage' => $totalPercentage,
            ];
        })->sortByDesc('total_percentage')->values();

        $companiesInChartOrder = $companyScores->sortBy('total_percentage')->values();
        $chartData = $companiesInChartOrder->map(function (array $company) {
            return [
                'x' => $company['name'],
                'y' => $company['total_percentage'],
                'fillColor' => $company['status_resiko']['color'] ?? '#6c757d',
            ];
        })->all();

        $chart = $this->chart->horizontalBarChart()
            ->setWidth(1200)
            ->setHeight(max(400, $companyScores->count() * 50))
            ->setTitle('Grafik Status Resiko Perusahaan')
            ->setSubtitle('Silahkan klik Nama Perusahaan untuk melihat detail :')
            ->setFontColor('#ffffff')
            ->setShowLegend(false)
            ->setHorizontal(true)
            ->setDataLabels(false)
            ->addData($chartData, 'Total Persentase');

        return [
            'chart' => $chart,
            'companies' => $companyScores,
            'highest_company' => $companiesInChartOrder->last(),
            'lowest_company' => $companiesInChartOrder->first(),
        ];
    }

    private function maximumScore(Collection $records, string $field, float $missingScore = 0): float
    {
        if ($records->isEmpty()) {
            return $missingScore;
        }

        $score = $records->max(function ($record) use ($field, $missingScore) {
            return $this->score($record->{$field}, $missingScore);
        });

        return $score === null ? 0 : (float) $score;
    }

    private function minimumScore(Collection $records, string $field, float $missingScore = 0): float
    {
        if ($records->isEmpty()) {
            return $missingScore;
        }

        $score = $records->min(function ($record) use ($field, $missingScore) {
            return $this->score($record->{$field}, $missingScore);
        });

        return $score === null ? $missingScore : (float) $score;
    }

    private function score($value, float $missingScore = 0): float
    {
        if ($value === null || (is_string($value) && trim($value) === '')) {
            return $missingScore;
        }

        return is_numeric($value) ? (float) $value : 0;
    }

    private function hasPermitNumber($value): bool
    {
        return is_string($value) && trim($value) !== '';
    }

}
