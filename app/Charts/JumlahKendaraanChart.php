<?php

namespace App\Charts;

use ArielMejiaDev\LarapexCharts\LarapexChart;

class JumlahKendaraanChart
{
    protected $chart;

    public function __construct(LarapexChart $chart)
    {
        $this->chart = $chart;
    }

    public function build(int $jumlahKendaraan): \ArielMejiaDev\LarapexCharts\PieChart
    {
        return $this->chart->pieChart()
            ->setWidth(300)
            ->setHeight(280)
            ->setTitle('Jumlah Kendaraan')
            ->setSubtitle(date('Y'))
            ->setFontColor('#ffffff')
            ->setColors(['#0d6efd', '#dc3545'])
            ->setDataLabels(false)
            ->setShowLegend(false)
            ->addData([$jumlahKendaraan])
            ->setLabels(['Kendaraan']);
    }
}
