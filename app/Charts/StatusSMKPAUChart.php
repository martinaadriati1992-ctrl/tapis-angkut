<?php

namespace App\Charts;

use App\Models\Perusahaan;
use ArielMejiaDev\LarapexCharts\LarapexChart;

class StatusSMKPAUChart
{
    protected $chart;

    public function __construct(LarapexChart $chart)
    {
        $this->chart = $chart;
    }

    public function build(): \ArielMejiaDev\LarapexCharts\DonutChart
    {
        $data = [
            Perusahaan::where('status_smkpau_perusahaan', 0)->count(),
            Perusahaan::where('status_smkpau_perusahaan', 2)->count(),
            Perusahaan::where('status_smkpau_perusahaan', 4)->count(),
        ];
        $label = [
            'Lulus',
            'Perbaikan',
            'Belum Mengajukan',
        ];
        return $this->chart->donutChart()
            ->setWidth(390)
            ->setHeight(320)
            ->setTitle('Status SMKPAU')
            ->setSubtitle(date('Y'))
            ->setFontColor('#ffffff')
            ->setColors(['#0d6efd', '#ffc107', '#dc3545'])
            ->setDataLabels(true)
            ->addData($data)
            ->setLabels($label);
    }
}
