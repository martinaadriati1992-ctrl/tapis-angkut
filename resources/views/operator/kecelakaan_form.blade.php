@extends('layouts.app_niceadmin')

@section('content')
    @php
        $selectedPlatNomor = (string) old('plat_nomor', optional($model->kendaraan)->plat_nomor);
        $waktu = old('waktu', $model->waktu ? \Illuminate\Support\Carbon::parse($model->waktu)->format('Y-m-d\TH:i') : '');
        $waktuPenyelesaianValue = old('waktu_penyelesaian_kecelakaan', $model->waktu_penyelesaian_kecelakaan);
        $waktuPenyelesaianTerpilih = $waktuPenyelesaianValue === null || $waktuPenyelesaianValue === ''
            ? ''
            : number_format((float) $waktuPenyelesaianValue, 2, '.', '');
        $peranDalamKejadianTerpilih = old('peran_dalam_kejadian', $model->peran_dalam_kejadian);
        $kendaraanTerlibatValue = old('kendaraan_terlibat', $model->kendaraan_terlibat);
        $kendaraanTerlibatTerpilih = $kendaraanTerlibatValue === null || $kendaraanTerlibatValue === ''
            ? ''
            : number_format((float) $kendaraanTerlibatValue, 2, '.', '');
        $statusMeninggalDuniaTerpilih = (string) old('status_meninggal_dunia', $model->status_meninggal_dunia);
        $statusLukaBeratValue = old('status_luka_berat', $model->status_luka_berat);
        $statusLukaBeratTerpilih = $statusLukaBeratValue === null || $statusLukaBeratValue === ''
            ? ''
            : number_format((float) $statusLukaBeratValue, 1, '.', '');
        $statusLukaRinganValue = old('status_luka_ringan', $model->status_luka_ringan);
        $statusLukaRinganTerpilih = $statusLukaRinganValue === null || $statusLukaRinganValue === ''
            ? ''
            : number_format((float) $statusLukaRinganValue, 2, '.', '');
        $tingkatKerusakanKendaraanTerpilih = (string) old('tingkat_kerusakan_kendaraan', $model->tingkat_kerusakan_kendaraan);
    @endphp
    <div class="col-12">
        <div class="card">
            <div class="card-header">{{ $title ?? 'Form Data Kecelakaan' }}</div>
            <div class="card-body pt-3">
                {!! Form::model($model, ['route' => $route, 'method' => $method]) !!}
                    <div class="form-group">
                        <label for="plat_nomor" class="mb-2"><b>Kendaraan</b></label>
                        <select name="plat_nomor" id="plat_nomor" class="form-control select2" style="width: 100%;" required>
                            <option value="">-- Pilih Kendaraan --</option>
                            @foreach ($kendaraan as $item)
                                @php
                                    $pengemudiTerbaru = $item->pengemudis->first();
                                    $namaPengemudiLabel = optional($pengemudiTerbaru)->nama_pengemudi ?: 'Pengemudi tidak tersedia';
                                    $platNomorKendaraan = $item->plat_nomor ?? 'Plat nomor tidak tersedia';
                                    $namaPerusahaan = optional($item->perusahaan)->nama_perusahaan ?? 'Perusahaan tidak tersedia';
                                @endphp
                                <option
                                    value="{{ $platNomorKendaraan }}"
                                    data-nama-pengemudi="{{ $namaPengemudiLabel }}"
                                    data-plat-nomor="{{ $platNomorKendaraan }}"
                                    data-nama-perusahaan="{{ $namaPerusahaan }}"
                                    {{ $selectedPlatNomor === (string) $platNomorKendaraan ? 'selected' : '' }}
                                >
                                    {{ $platNomorKendaraan }} - {{ $namaPerusahaan }} - {{ $namaPengemudiLabel }}
                                </option>
                            @endforeach
                        </select>
                        <span class="text-danger">{{ $errors->first('plat_nomor') }}</span>
                        <label for="kendaraan_display" class="mt-2 mb-1"><b>Kendaraan</b></label>
                        <input type="text" id="kendaraan_display" class="form-control" value="" disabled>
                        <label for="pengemudi_display" class="mt-2 mb-1"><b>Pengemudi Terbaru</b></label>
                        <input type="text" id="pengemudi_display" class="form-control" value="" disabled>
                    </div>

                    <div class="form-group mt-3">
                        <label for="lokasi" class="mb-2"><b>Lokasi</b></label>
                        <input type="text" name="lokasi" id="lokasi" class="form-control" value="{{ old('lokasi', $model->lokasi) }}">
                        <span class="text-danger">{{ $errors->first('lokasi') }}</span>
                    </div>

                    <div class="form-group mt-3">
                        <label for="waktu" class="mb-2"><b>Waktu Kejadian</b></label>
                        <input type="datetime-local" name="waktu" id="waktu" class="form-control" value="{{ $waktu }}">
                        <span class="text-danger">{{ $errors->first('waktu') }}</span>
                    </div>

                    <div class="form-group mt-3">
                        <label class="mb-2"><b>Peran Dalam Kejadian</b></label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach ([
                                'Sebagai Penyebab Kecelakaan' => 3,
                                'Sebagai Korban' => 0,
                                'Tidak Ada' => 0,
                            ] as $value => $score)
                                <div class="form-check mb-0">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="peran_dalam_kejadian"
                                        id="peran_dalam_kejadian_{{ $loop->index }}"
                                        value="{{ $value }}"
                                        data-score="{{ $score }}"
                                        {{ $value === $peranDalamKejadianTerpilih ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="peran_dalam_kejadian_{{ $loop->index }}">{{ $value }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">{{ $errors->first('peran_dalam_kejadian') }}</span>
                    </div>

                    <div class="form-group mt-3">
                        <label class="mb-2"><b>Kendaraan yang Terlibat Kecelakaan</b></label>
                        <div class="d-flex flex-column gap-2">
                            @foreach ([
                                '2.25' => 'Melibatkan >6 Kendaraan Lain',
                                '1.80' => 'Melibatkan s.d 5 Kendaraan Lain',
                                '1.50' => 'Melibatkan 2 Kendaraan Lain',
                                '1.20' => 'Melibatkan 1 Kendaraan Lain',
                                '0.90' => 'Tunggal melibatkan Fasilitas Umum',
                                '0.60' => 'Tunggal/ Kelalaian Kendaraan Lain',
                                '0.30' => 'Tunggal/ Kelalaian Sendiri',
                                '0.00' => 'Tidak Ada',
                            ] as $value => $label)
                                <div class="form-check mb-0">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="kendaraan_terlibat"
                                        id="kendaraan_terlibat_{{ $loop->index }}"
                                        value="{{ $value }}"
                                        {{ (string) $value === $kendaraanTerlibatTerpilih ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="kendaraan_terlibat_{{ $loop->index }}">{{ $label }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">
                            {{ $errors->first('kendaraan_terlibat') ?: $errors->first('kendaraan_terlibat.0') }}
                        </span>
                    </div>

                    <div class="form-group mt-3">
                        <label class="mb-2"><b>Status Meninggal Dunia</b></label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach ([
                                '0' => 'Tidak Ada',
                                '1' => '1 s.d 3 korban',
                                '2' => '4 s.d 7 korban',
                                '3' => '>7 korban',
                            ] as $value => $label)
                                <div class="form-check mb-0">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="status_meninggal_dunia"
                                        id="status_meninggal_dunia_{{ $loop->index }}"
                                        value="{{ $value }}"
                                        {{ (string) $value === $statusMeninggalDuniaTerpilih ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="status_meninggal_dunia_{{ $loop->index }}">{{ $label }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">{{ $errors->first('status_meninggal_dunia') }}</span>
                    </div>

                    <div class="form-group mt-3">
                        <label class="mb-2"><b>Status Luka Berat</b></label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach ([
                                '0.0' => 'Tidak Ada',
                                '0.5' => '1 s.d 3 korban',
                                '1.0' => '4 s.d 7 korban',
                                '1.5' => '>7 korban',
                            ] as $value => $label)
                                <div class="form-check mb-0">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="status_luka_berat"
                                        id="status_luka_berat_{{ $loop->index }}"
                                        value="{{ $value }}"
                                        {{ (string) $value === $statusLukaBeratTerpilih ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="status_luka_berat_{{ $loop->index }}">{{ $label }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">{{ $errors->first('status_luka_berat') }}</span>
                    </div>

                    <div class="form-group mt-3">
                        <label class="mb-2"><b>Status Luka Ringan</b></label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach ([
                                '0.00' => 'Tidak Ada',
                                '0.25' => '1 s.d 3 korban',
                                '0.50' => '4 s.d 7 korban',
                                '0.75' => '>7 korban',
                            ] as $value => $label)
                                <div class="form-check mb-0">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="status_luka_ringan"
                                        id="status_luka_ringan_{{ $loop->index }}"
                                        value="{{ $value }}"
                                        {{ (string) $value === $statusLukaRinganTerpilih ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="status_luka_ringan_{{ $loop->index }}">{{ $label }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">{{ $errors->first('status_luka_ringan') }}</span>
                    </div>

                    <div class="form-group mt-3">
                        <label class="mb-2"><b>Tingkat Kerusakan Kendaraan</b></label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach ([
                                'Tidak Ada' => '0.00',
                                'Body Lecet/ Penyok' => '0.30',
                                'Body Retak/ Patah' => '0.60',
                                'Chasis Terdorong' => '0.90',
                                'Chasis Retak/ Patah' => '1.20',
                                'Kerusakan <30%' => '1.50',
                                'Kerusakan <70%' => '1.80',
                                'Rusak Berat' => '2.25',
                            ] as $value => $score)
                                <div class="form-check mb-0">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="tingkat_kerusakan_kendaraan"
                                        id="tingkat_kerusakan_kendaraan_{{ $loop->index }}"
                                        value="{{ $value }}"
                                        data-score="{{ $score }}"
                                        {{ $value === $tingkatKerusakanKendaraanTerpilih ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="tingkat_kerusakan_kendaraan_{{ $loop->index }}">{{ $value }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">{{ $errors->first('tingkat_kerusakan_kendaraan') }}</span>
                    </div>

                    <div class="form-group mt-3">
                        <label class="mb-2"><b>Waktu Penyelesaian Kecelakaan</b></label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach ([
                                '0.00' => 'Tidak Ada',
                                '0.30' => 'Selesai Ditempat',
                                '0.60' => '<7 Hari',
                                '0.90' => '<2 Minggu',
                                '1.20' => '<1 Bulan',
                                '1.50' => '<3 Bulan',
                                '1.80' => '<6 Bulan',
                                '2.25' => 'Lainnya',
                            ] as $value => $label)
                                <div class="form-check mb-0">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="waktu_penyelesaian_kecelakaan"
                                        id="waktu_penyelesaian_kecelakaan_{{ $loop->index }}"
                                        value="{{ $value }}"
                                        {{ (string) $value === $waktuPenyelesaianTerpilih ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="waktu_penyelesaian_kecelakaan_{{ $loop->index }}">{{ $label }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">{{ $errors->first('waktu_penyelesaian_kecelakaan') }}</span>
                    </div>

                    {!! Form::submit($button, ['class' => 'btn btn-primary mt-3']) !!}
                {!! Form::close() !!}
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(function () {
            var $kendaraan = $('#plat_nomor');

            function updateRelatedLabels() {
                var $option = $kendaraan.find('option:selected');
                var selected = Boolean($kendaraan.val());

                $('#kendaraan_display').val(
                    selected ? $option.attr('data-plat-nomor') + ' - ' + $option.attr('data-nama-perusahaan') : ''
                );
                $('#pengemudi_display').val(selected ? $option.attr('data-nama-pengemudi') : '');
            }

            $kendaraan.on('change select2:select', updateRelatedLabels);
            updateRelatedLabels();
        });
    </script>
@endsection
