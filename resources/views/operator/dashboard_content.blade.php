    @php
        $nilaiPerusahaanLabels = [
            'no_izin_penyelenggara' => 'No Izin Penyelenggara Angkutan',
            'status_smkpau' => 'Status SMKPAU',
            'jenis_kendaraan' => 'Jenis Kendaraan',
            'umur_kendaraan' => 'Umur Kendaraan',
            'trayek' => 'Trayek/ Wilayah Operasional',
            'status_kps' => 'Status KPS',
            'status_blue' => 'Status Blu-E',
            'service' => 'Service Kendaraan (dalam 1 Tahun)',
            'jarak_tempuh' => 'Jarak Tempuh Kendaraan',
            'sim' => 'Kesesuaian SIM',
            'pendidikan' => 'Pendidikan Terakhir',
            'pelatihan' => 'Pelatihan Pengemudi',
            'sk_jiwa_rohani' => 'Surat Keterangan Sehat Jasmani dan Rohani',
            'temuan' => 'Unsur Temuan',
            'inspeksi' => 'Intensitas Inspeksi Internal',
            'sanksi' => 'Sanksi',
            'peran_dalam_kejadian' => 'Peran Dalam Kejadian',
            'kendaraan_terlibat' => 'Kendaraan yang Terlibat Kecelakaan',
            'status_meninggal_dunia' => 'Status Meninggal Dunia',
            'status_luka_berat' => 'Status Luka Berat',
            'status_luka_ringan' => 'Status Luka Ringan',
            'tingkat_kerusakan_kendaraan' => 'Tingkat Kerusakan Kendaraan',
            'waktu_penyelesaian_kecelakaan' => 'Waktu Penyelesaian Kecelakaan',
            'status_penutupan' => 'Status Penutupan',
        ];
        $nilaiPerusahaanIndikatorLabels = [
            'no_izin_penyelenggara' => 'No Izin Penyelenggara Angkutan',
            'status_smkpau' => 'Status SMKPAU',
            'jenis_kendaraan' => 'Jenis Kendaraan',
            'umur_kendaraan' => 'Umur Kendaraan',
            'trayek' => 'Trayek/ Wilayah Operasional',
            'status_kps' => 'Status KPS',
            'status_blue' => 'Status Blu-E',
            'service' => 'Service Kendaraan (dalam 1 Tahun)',
            'jarak_tempuh' => 'Jarak Tempuh Kendaraan',
            'sim' => 'Kesesuaian SIM',
            'pendidikan' => 'Pendidikan Terakhir',
            'pelatihan' => 'Pelatihan Pengemudi',
            'sk_jiwa_rohani' => 'Surat Keterangan Sehat Jasmani dan Rohani',
            'temuan' => 'Unsur Temuan',
            'inspeksi' => 'Intensitas Inspeksi Internal',
            'sanksi' => 'Sanksi',
            'peran_dalam_kejadian' => 'Peran Dalam Kejadian',
            'kendaraan_terlibat' => 'Kendaraan yang Terlibat Kecelakaan',
            'status_meninggal_dunia' => 'Status Meninggal Dunia',
            'status_luka_berat' => 'Status Luka Berat',
            'status_luka_ringan' => 'Status Luka Ringan',
            'tingkat_kerusakan_kendaraan' => 'Tingkat Kerusakan Kendaraan',
            'waktu_penyelesaian_kecelakaan' => 'Waktu Penyelesaian Kecelakaan',
            'status_penutupan' => 'Status Penutupan',
        ];
        $nilaiPerusahaanIndikatorKeterangan = [
            'status_smkpau' => [0 => 'Lulus', 2 => 'Perbaikan', 4 => 'Belum Mengajukan'],
            'no_izin_penyelenggara' => [0 => 'Terisi', 6 => 'Tidak Terisi'],
            'jenis_kendaraan' => [
                '0.5' => 'Minibus/Truk 1.1',
                1 => 'Medium Bus/Truk 1.2',
                '1.5' => 'Big Bus/Truk 11.2/Truk 1.22',
                '2.5' => 'Tidak Ada / Lainnya',
            ],
            'umur_kendaraan' => [
                0 => '<5 Tahun',
                '1.5' => '5 s.d <10 Tahun',
                '2.5' => '10 s.d <15 Tahun',
                '3.5' => 'Tidak Ada / Lainnya',
            ],
            'trayek' => [1 => 'AKDP', '2.5' => 'AKAP', 4 => 'Tidak Ada / Lainnya'],
            'service' => [4 => 'Tidak Pernah / Lainnya', '3.5' => '1x', 3 => '3x', 2 => '6x', 1 => '9x', 0 => '12x'],
            'inspeksi' => [
                2 => 'Tidak Pernah Inspeksi',
                1 => '< Jadwal Keberangkatan/ Kedatangan atau > Jadwal Keberangkatan/ Kedatangan',
                0 => 'Setiap Keberangkatan/ Kedatangan',
            ],
            'temuan' => [
                7.5 => 'Pelanggaran Berat',
                5 => 'Pelanggaran (2 Unsur)',
                2.5 => 'Pelanggaran (1 Unsur)',
                0 => 'Tidak Ada Pelanggaran',
            ],
            'status_kps' => [
                10 => 'Tidak Ada / >30 hari keterlambatan',
                5 => '>15 hari keterlambatan',
                0 => '0 hari keterlambatan',
            ],
            'status_blue' => [
                10 => 'Tidak Ada / >30 hari keterlambatan',
                5 => '>15 hari keterlambatan',
                0 => '0 hari keterlambatan',
            ],
            'jarak_tempuh' => [
                1 => '<5.475 km',
                '1.5' => '<10.950 km',
                2 => '<21.900 km',
                '2.5' => '<48.800 km',
                3 => '<87.600 km',
                '3.5' => '<131.400 km',
                4 => 'Lainnya',
            ],
            'sim' => [4 => 'Tidak Sesuai', 0 => 'Sesuai'],
            'pendidikan' => [
                2 => 'Tidak Ada',
                '0.5' => 'SD / SMP',
                1 => 'SMA',
                0 => 'Sarjana',
            ],
            'pelatihan' => [3 => 'Tidak Ada', 2 => '1x dalam 1 Tahun', 1 => '2x dalam 1 Tahun', 0 => '>2x dalam 1 Tahun'],
            'sk_jiwa_rohani' => [3 => 'Tidak Ada', '1.5' => 'Baik Salah Satu', 0 => 'Baik Semua'],
            'peran_dalam_kejadian' => [3 => 'Sebagai Penyebab Kecelakaan', 0 => 'Sebagai Korban / Tidak Ada'],
            'kendaraan_terlibat' => [
                '0' => 'Tidak Ada',
                '0.3' => 'Tunggal/ Kelalaian Sendiri',
                '0.6' => 'Tunggal/ Kelalaian Kendaraan Lain',
                '0.9' => 'Tunggal melibatkan Fasilitas Umum',
                '1.2' => 'Melibatkan 1 Kendaraan Lain',
                '1.5' => 'Melibatkan 2 Kendaraan Lain',
                '1.8' => 'Melibatkan s.d 5 Kendaraan Lain',
                '2.25' => 'Melibatkan >6 Kendaraan Lain',
            ],
            'status_meninggal_dunia' => [
                0 => 'Tidak Ada',
                1 => '1 s.d 3 korban',
                2 => '4 s.d 7 korban',
                3 => '>7 korban',
            ],
            'status_luka_berat' => [
                '0' => 'Tidak Ada',
                '0.5' => '1 s.d 3 korban',
                '1' => '4 s.d 7 korban',
                '1.5' => '>7 korban',
            ],
            'status_luka_ringan' => [
                '0' => 'Tidak Ada',
                '0.25' => '1 s.d 3 korban',
                '0.5' => '4 s.d 7 korban',
                '0.75' => '>7 korban',
            ],
            'tingkat_kerusakan_kendaraan' => [
                '0' => 'Tidak Ada',
                '0.3' => 'Body Lecet/ Penyok',
                '0.6' => 'Body Retak/ Patah',
                '0.9' => 'Chasis Terdorong',
                '1.2' => 'Chasis Retak/ Patah',
                '1.5' => 'Kerusakan <30%',
                '1.8' => 'Kerusakan <70%',
                '2.25' => 'Rusak Berat',
            ],
            'waktu_penyelesaian_kecelakaan' => [
                '0' => 'Tidak Ada',
                '0.3' => 'Selesai Ditempat',
                '0.6' => '<7 Hari',
                '0.9' => '<2 Minggu',
                '1.2' => '<1 Bulan',
                '1.5' => '<3 Bulan',
                '1.8' => '<6 Bulan',
                '2.25' => 'Lainnya',
            ],
            'sanksi' => [
                10.5 => 'Tilang dan Dilarang Operasional',
                7.5 => 'Dilarang Operasional',
                5 => 'Peringatan/ Tilang',
                0 => 'Diizinkan Operasional',
            ],
            'status_penutupan' => [
                0 => 'Sudah Terpenuhi',
                '2.5' => 'Sudah Sebagian Terpenuhi',
                5 => 'Belum Terpenuhi',
            ],
        ];
    @endphp

    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif
                    </div>

                    <div class="col-12 pt-2">
                        <div class="card">
                            <div class="card-body">
                                <div class="row mb-0 pt-4 dashboard-summary-row">
                                    <div class="col-12 col-md-6">
                                        <div class="alert alert-secondary mb-0 total-count-alert">
                                            <strong>Total Seluruh Perusahaan : </strong><b> {{ number_format($totalSeluruhPerusahaan, 0, ',', '.') }} Perusahaan</b>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="alert alert-success mb-0 total-kendaraan-alert total-count-alert">
                                            <strong>Total Seluruh Kendaraan : </strong><b> {{ number_format($totalSeluruhKendaraan, 0, ',', '.') }} Kendaraan</b>
                                        </div>
                                    </div>
                                </div>
                                @if ($nilaiPerusahaan->isEmpty())
                                    <div class="alert alert-info mb-0">Belum ada data perusahaan untuk ditampilkan.</div>
                                @else
                                    @php
                                        $perusahaanTertinggi = $nilaiPerusahaanTertinggi;
                                        $perusahaanTerendah = $nilaiPerusahaanTerendah;
                                        $nilaiPerusahaanUrut = $nilaiPerusahaan->sortBy('total_percentage')->values();
                                    @endphp
                                    <div class="row pt-3 mb-3 align-items-stretch dashboard-summary-row">
                                        <div class="col-12 col-md-6 d-flex">
                                            <div class="alert alert-secondary mb-0 total-ranking-alert w-100 h-100">
                                                <strong>Total Tertinggi : </strong> {{ $perusahaanTertinggi['name'] }}
                                                ({{ number_format($perusahaanTertinggi['total_percentage'], 0, ',', '.') }}%)
                                                <br><strong>Status Resiko : </strong>
                                                @if ($perusahaanTertinggi['status_resiko'])
                                                    <span class="d-inline-block px-2 py-1 rounded {{ $perusahaanTertinggi['status_resiko']['class'] }}">{{ $perusahaanTertinggi['status_resiko']['label'] }}</span>
                                                @else
                                                    -
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 d-flex">
                                            <div class="alert alert-success mb-0 total-ranking-alert w-100 h-100">
                                                <strong>Total Terendah : </strong> {{ $perusahaanTerendah['name'] }}
                                                ({{ number_format($perusahaanTerendah['total_percentage'], 0, ',', '.') }}%)
                                                <br><strong>Status Resiko : </strong>
                                                @if ($perusahaanTerendah['status_resiko'])
                                                    <span class="d-inline-block px-2 py-1 rounded {{ $perusahaanTerendah['status_resiko']['class'] }}">{{ $perusahaanTerendah['status_resiko']['label'] }}</span>
                                                @else
                                                    -
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="nilai-perusahaan-chart w-100 rounded p-2 text-white mt-4" style="background-color: hsl(210, 60%, 20%);">
                                        <div style="width: 96%; margin: 0 auto;">
                                            {!! $nilaiPerusahaanChart->container() !!}
                                        </div>
                                    </div>
                                @endif
                                <div id="dashboard-company-search" class="mt-4">
                                    <form method="GET" action="{{ request()->url() }}#dashboard-company-search" class="row g-2 align-items-end mb-3">
                                        <div class="col-12 col-md">
                                            <label for="nama_perusahaan_search" class="form-label">Cari berdasarkan Nama Perusahaan</label>
                                            <input
                                                type="search"
                                                name="nama_perusahaan"
                                                id="nama_perusahaan_search"
                                                class="form-control form-control-lg"
                                                value="{{ request('nama_perusahaan') }}"
                                                placeholder="Masukkan nama perusahaan"
                                            >
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary px-4 w-100">Cari</button>
                                            @if (request()->filled('nama_perusahaan'))
                                                <a href="{{ request()->url() }}" class="btn btn-outline-secondary d-block w-100 mt-2">Reset</a>
                                            @endif
                                        </div>
                                    </form>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped nilai-perusahaan-table">
                                            <thead>
                                                <tr>
                                                    <th class="text-center align-middle">Peringkat</th>
                                                    <th class="text-center align-middle company-name-column">Nama Perusahaan</th>
                                                    @foreach ($nilaiPerusahaanLabels as $key => $label)
                                                        <th class="text-center align-middle">{{ $label }}</th>
                                                    @endforeach
                                                    <th class="text-center align-middle">Total Persentase</th>
                                                    <th class="text-center align-middle">Status Resiko</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($nilaiPerusahaanPaginator as $item)
                                                    <tr>
                                                        <td style="text-align: center; vertical-align: top;">{{ $nilaiPerusahaanPaginator->firstItem() + $loop->index }}</td>
                                                        <td class="company-name-column" style="overflow-wrap: anywhere;">
                                                            <button
                                                                type="button"
                                                                class="btn btn-link p-0 text-start text-decoration-underline company-indicator-trigger"
                                                                data-company-name="{{ $item['name'] }}"
                                                                style="max-width: 100%; white-space: normal; overflow-wrap: anywhere;"
                                                            >{{ $item['name'] }}</button>
                                                        </td>
                                                        @foreach ($nilaiPerusahaanLabels as $key => $label)
                                                            @php
                                                                $nilaiSkor = rtrim(rtrim(number_format($item['scores'][$key], 2, ',', '.'), '0'), ',');
                                                            @endphp
                                                            <td class="text-center">{{ $nilaiSkor }}</td>
                                                        @endforeach
                                                        <td class="text-center font-weight-bold">{{ number_format($item['total_percentage'], 0, ',', '.') }}%</td>
                                                        <td class="text-center font-weight-bold {{ $item['status_resiko']['class'] ?? '' }}">{{ $item['status_resiko']['label'] ?? '-' }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="{{ count($nilaiPerusahaanLabels) + 4 }}" class="text-center">Data tidak ada</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                    {!! $nilaiPerusahaanPaginator->links() !!}
                                </div>
                                @if (!$nilaiPerusahaan->isEmpty())
                                    <div id="nilai-perusahaan-indikator-panel" class="card mt-4 d-none nilai-perusahaan-indikator-panel">
                                        <div class="card-header">
                                            Nama Perusahaan : <strong id="nilai-perusahaan-indikator-title"></strong>
                                        </div>
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col-lg-7">
                                                    <div id="nilai-perusahaan-indikator-chart" aria-label="Grafik polar area 24 indikator perusahaan"></div>
                                                </div>
                                                <div class="col-lg-5 mt-3 mt-lg-0">
                                                    <div class="table-responsive">
                                                        <table class="table table-sm table-bordered mb-0 indikator-legend-table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Indikator</th>
                                                                    <th>Keterangan Nilai</th>
                                                                    <th>Poin</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="nilai-perusahaan-indikator-legend"></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@section('js')
    <script>
        if (window.location.hash === '#dashboard-company-search') {
            const companySearchSection = document.getElementById('dashboard-company-search');
            if (companySearchSection) {
                requestAnimationFrame(function () {
                    companySearchSection.scrollIntoView({ block: 'start' });
                    window.history.replaceState(null, document.title, window.location.pathname + window.location.search);
                });
            }
        }
    </script>
    @if (!$nilaiPerusahaan->isEmpty())
        {{ $nilaiPerusahaanChart->script() }}
        <script>
            const nilaiPerusahaanChartInstance = chart;
            const persentasePerusahaan = @json($nilaiPerusahaanUrut->pluck('total_percentage')->values());
            const perusahaanMemilikiDataResiko = @json($nilaiPerusahaanUrut->pluck('has_risk_data')->values());
            const indikatorLabelsByKey = @json($nilaiPerusahaanIndikatorLabels);
            const indikatorKeteranganByKey = @json($nilaiPerusahaanIndikatorKeterangan);
            const dataIndikatorPerusahaan = @json($nilaiPerusahaanUrut);
            const indikatorKeys = Object.keys(indikatorLabelsByKey);
            const indikatorLabels = indikatorKeys.map(function (key) {
                return indikatorLabelsByKey[key];
            });
            const indikatorColors = [
                '#008FFB', '#00E396', '#FEB019', '#FF4560', '#775DD0',
                '#3F51B5', '#03A9F4', '#4CAF50', '#F9CE1D', '#FF9800', '#546E7A',
                '#E91E63', '#607D8B', '#795548', '#9C27B0', '#009688', '#C62828', '#8E24AA',
                '#3949AB', '#00ACC1', '#7CB342', '#F4511E', '#6D4C41', '#5E35B1'
            ];
            let grafikIndikatorPerusahaan;

            function keteranganNilaiIndikator(key, score) {
                const keteranganByScore = indikatorKeteranganByKey[key] || {};
                return keteranganByScore[String(score)] || '-';
            }

            function tampilkanGrafikIndikatorPerusahaan(index) {
                const perusahaan = dataIndikatorPerusahaan[index];
                if (!perusahaan) {
                    throw new Error('Data nilai indikator perusahaan tidak ditemukan.');
                }

                const nilaiIndikator = indikatorKeys.map(function (key) {
                    const score = Number(perusahaan.scores[key]);
                    return key === 'pelatihan' ? Math.round(score) : score;
                });
                const legendBody = document.getElementById('nilai-perusahaan-indikator-legend');
                legendBody.innerHTML = '';
                indikatorKeys.forEach(function (key, indikatorIndex) {
                    const row = document.createElement('tr');
                    const indicatorCell = document.createElement('td');
                    const marker = document.createElement('span');
                    marker.className = 'indikator-legend-swatch';
                    marker.style.backgroundColor = indikatorColors[indikatorIndex];
                    indicatorCell.appendChild(marker);
                    indicatorCell.appendChild(document.createTextNode(indikatorLabelsByKey[key]));

                    const descriptionCell = document.createElement('td');
                    descriptionCell.textContent = key === 'inspeksi'
                        ? (perusahaan.inspeksi_label || '-')
                        : keteranganNilaiIndikator(key, nilaiIndikator[indikatorIndex]);

                    const scoreCell = document.createElement('td');
                    scoreCell.className = 'text-center';
                    scoreCell.textContent = nilaiIndikator[indikatorIndex].toLocaleString('id-ID', {
                        maximumFractionDigits: 2
                    });

                    row.appendChild(indicatorCell);
                    row.appendChild(descriptionCell);
                    row.appendChild(scoreCell);
                    legendBody.appendChild(row);
                });

                const panel = document.getElementById('nilai-perusahaan-indikator-panel');
                const chartElement = document.getElementById('nilai-perusahaan-indikator-chart');
                document.getElementById('nilai-perusahaan-indikator-title').textContent = perusahaan.name;
                panel.classList.remove('d-none');

                if (!grafikIndikatorPerusahaan) {
                    grafikIndikatorPerusahaan = new ApexCharts(chartElement, {
                        chart: {
                            type: 'polarArea',
                            height: 520,
                            background: 'hsl(210, 60%, 20%)',
                            foreColor: '#ffffff',
                            toolbar: {
                                show: false
                            }
                        },
                        series: nilaiIndikator,
                        labels: indikatorLabels,
                        colors: indikatorColors,
                        stroke: {
                            colors: ['#fff']
                        },
                        fill: {
                            opacity: 0.9
                        },
                        legend: {
                            show: false
                        },
                        tooltip: {
                            theme: 'dark',
                            y: {
                                formatter: function (value, options) {
                                    const key = indikatorKeys[options.seriesIndex];
                                    return keteranganNilaiIndikator(key, Number(value)) + ' (' +
                                        Number(value).toLocaleString('id-ID', {
                                            maximumFractionDigits: 1
                                        }) + ' poin)';
                                }
                            }
                        },
                        responsive: [{
                            breakpoint: 768,
                            options: {
                                chart: {
                                    height: 340
                                }
                            }
                        }]
                    });
                    grafikIndikatorPerusahaan.render();
                } else {
                    grafikIndikatorPerusahaan.updateSeries(nilaiIndikator);
                }

                panel.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }

            function bindCompanyChartLabels() {
                document.querySelectorAll('.nilai-perusahaan-chart .apexcharts-yaxis-label').forEach(function (label, index) {
                    const perusahaan = dataIndikatorPerusahaan[index];
                    if (!perusahaan) {
                        return;
                    }

                    label.style.cursor = 'pointer';
                    label.setAttribute('tabindex', '0');
                    label.setAttribute('role', 'button');
                    label.setAttribute('aria-label', 'Lihat grafik 24 indikator ' + perusahaan.name);
                    label.setAttribute('title', 'Klik untuk melihat grafik 24 indikator');
                    label.onclick = function () {
                        tampilkanGrafikIndikatorPerusahaan(index);
                    };
                    label.onkeydown = function (event) {
                        if (event.key === 'Enter' || event.key === ' ') {
                            event.preventDefault();
                            tampilkanGrafikIndikatorPerusahaan(index);
                        }
                    };
                });
            }

            function bindCompanyTableNames() {
                document.querySelectorAll('.company-indicator-trigger').forEach(function (button) {
                    const companyIndex = dataIndikatorPerusahaan.findIndex(function (company) {
                        return company.name === button.dataset.companyName;
                    });
                    if (companyIndex < 0) {
                        throw new Error('Data nilai indikator perusahaan tidak ditemukan untuk nama perusahaan pada tabel.');
                    }

                    button.setAttribute('aria-label', 'Lihat grafik indikator ' + button.dataset.companyName);
                    button.addEventListener('click', function () {
                        tampilkanGrafikIndikatorPerusahaan(companyIndex);
                    });
                });
            }

            bindCompanyTableNames();

            nilaiPerusahaanChartInstance.updateOptions({
                chart: {
                    width: '100%',
                    events: {
                        mounted: bindCompanyChartLabels,
                        updated: bindCompanyChartLabels
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: true,
                        distributed: true,
                        barHeight: '45%'
                    }
                },
                xaxis: {
                    min: 0,
                    max: 100,
                    tickAmount: 10,
                    labels: {
                        formatter: function (value) {
                            return Number(value).toFixed(0) + '%';
                        }
                    }
                },
                yaxis: {
                    reversed: false,
                    labels: {
                        fontSize: '14px',
                        minWidth: 170,
                        maxWidth: 220
                    }
                },
                tooltip: {
                    theme: 'light',
                    y: {
                        formatter: function (value, options) {
                            const persentase = Number(persentasePerusahaan[options.dataPointIndex]);
                            const persentaseTampilan = Math.round(persentase);
                            let statusPenutupan = '-';
                            if (perusahaanMemilikiDataResiko[options.dataPointIndex]) {
                                statusPenutupan = persentaseTampilan <= 10
                                    ? 'Aman'
                                    : persentaseTampilan <= 55
                                        ? 'Cukup Baik'
                                        : persentaseTampilan <= 85
                                            ? 'Cukup Beresiko'
                                            : 'Sangat Beresiko';
                            }
                            return persentase.toFixed(0) + '% | Status Resiko: ' + statusPenutupan;
                        }
                    }
                }
            }).then(bindCompanyChartLabels);
        </script>
    @endif
    <style>
        @media (min-width: 768px) {
            .dashboard-summary-row {
                margin-left: -8px;
                margin-right: -8px;
            }

            .dashboard-summary-row > [class*="col-"] {
                padding-left: 8px;
                padding-right: 8px;
            }
        }

        .dashboard-summary-row > [class*="col-"] {
            min-width: 0;
        }

        .nilai-perusahaan-table .company-name-column {
            min-width: 180px;
            max-width: 30vw;
        }

        @media (max-width: 767.98px) {
            .dashboard-summary-row > [class*="col-"] {
                padding-left: 0;
                padding-right: 0;
            }
        }

        .total-kendaraan-alert {
            transform: translateY(-2px);
        }

        .total-count-alert {
            font-size: 18px;
        }

        .total-ranking-alert {
            font-size: 18px;
        }

        .nilai-perusahaan-chart .apexcharts-tooltip,
        .nilai-perusahaan-chart .apexcharts-tooltip * {
            color: #000 !important;
        }

        .nilai-perusahaan-chart .apexcharts-yaxis-label {
            cursor: pointer;
            text-decoration: underline;
        }

        .nilai-perusahaan-indikator-panel {
            background-color: hsl(210, 60%, 20%);
            color: #fff;
        }

        .nilai-perusahaan-indikator-panel .card-header {
            background-color: transparent;
            border-color: rgba(255, 255, 255, 0.2);
            color: #fff;
        }

        .nilai-perusahaan-indikator-panel .card-body {
            background-color: transparent;
            color: #fff;
            padding-bottom: 8px;
        }

        .indikator-legend-table {
            color: #fff !important;
        }

        .indikator-legend-table th,
        .indikator-legend-table td {
            border-color: rgba(255, 255, 255, 0.25);
            vertical-align: middle;
        }

        .indikator-legend-table thead th {
            background-color: rgba(255, 255, 255, 0.08);
            color: #fff;
        }

        .indikator-legend-swatch {
            display: inline-block;
            width: 12px;
            height: 12px;
            margin-right: 8px;
            border-radius: 50%;
            vertical-align: middle;
        }
    </style>
@endsection
