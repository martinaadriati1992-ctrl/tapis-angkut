@extends('layouts.app_niceadmin')

@section('content')
    @php
        $jenisKendaraanTerpilih = old('jenis_kendaraan', $model->jenis_kendaraan);
        $jenisKendaraanTerpilih = is_numeric($jenisKendaraanTerpilih)
            ? (string) (float) $jenisKendaraanTerpilih
            : null;
        $umurKendaraanTerpilih = old('umur_kendaraan', $model->umur_kendaraan);
        $umurKendaraanTerpilih = is_numeric($umurKendaraanTerpilih)
            ? (string) (float) $umurKendaraanTerpilih
            : null;
        $trayekTerpilih = old('trayek', $model->trayek);
        $trayekTerpilih = is_numeric($trayekTerpilih)
            ? (string) (float) $trayekTerpilih
            : null;
        $serviceTerpilih = old('service', $model->service);
        $serviceTerpilih = is_numeric($serviceTerpilih)
            ? (string) (float) $serviceTerpilih
            : null;
        $jarakTempuhTerpilih = old('jarak_tempuh', $model->jarak_tempuh);
        $jarakTempuhTerpilih = is_numeric($jarakTempuhTerpilih)
            ? (string) (float) $jarakTempuhTerpilih
            : null;
        $tanggalAkhirKpsTerpilih = old(
            'tanggal_akhir_kps',
            $model->tanggal_akhir_kps ? $model->tanggal_akhir_kps->format('Y-m-d') : null
        );
        $tanggalAkhirBlueTerpilih = old(
            'tanggal_akhir_blue',
            $model->tanggal_akhir_blue ? $model->tanggal_akhir_blue->format('Y-m-d') : null
        );
        $statusKpsTerpilih = old('status_kps', $model->status_kps_label);
        $statusBlueTerpilih = old('status_blue', $model->status_blue_label);
    @endphp
    <div class="col-12">
        <div class="card">
            <div class="card-header">{{ $title ?? 'Form Data Kendaraan' }}</div>
            <div class="card-body pt-3">
                {!! Form::model($model, ['route' => $route, 'method' => $method, 'files' => true]) !!}
                    <div class="form-group">
                        <label for="perusahaan_id" class="mb-2"><b>Nama Perusahaan</b></label>
                        <select name="perusahaan_id" id="perusahaan_id" class="form-control select2" style="width: 100%;" autofocus>
                            <option value="">-- Pilih Perusahaan --</option>
                            @foreach ($perusahaan as $item)
                                <option
                                    value="{{ $item->id }}"
                                    data-alamat="{{ $item->alamat_perusahaan }}"
                                    data-status="{{ $item->status_smkpau_label }}"
                                    data-status-value="{{ $item->status_smkpau_perusahaan }}"
                                    {{ (string) old('perusahaan_id', $model->perusahaan_id) === (string) $item->id ? 'selected' : '' }}
                                >
                                    {{ $item->nama_perusahaan }}
                                </option>
                            @endforeach
                        </select>
                        <span class="text-danger">{{ $errors->first('perusahaan_id') }}</span>
                    </div>
                    <div class="form-group mt-3">
                        <label for="alamat_perusahaan" class="mb-2"><b>Alamat Perusahaan</b></label>
                        {!! Form::text('alamat_perusahaan', null, ['id' => 'alamat_perusahaan', 'class' => 'form-control', 'disabled' => true]) !!}
                        <input type="hidden" name="alamat_perusahaan" id="alamat_perusahaan_value">
                    </div>
                    <div class="form-group mt-3">
                        <label for="status_smkpau_perusahaan" class="mb-2"><b>Status SMKPAU Perusahaan</b></label>
                        {!! Form::text('status_smkpau_perusahaan', null, ['id' => 'status_smkpau_perusahaan', 'class' => 'form-control', 'disabled' => true]) !!}
                        <input type="hidden" name="status_smkpau_perusahaan" id="status_smkpau_perusahaan_value">
                    </div>
                    @if($fotoKendaraanUrl)
                        <div class="mt-3">
                            <img src="{{ $fotoKendaraanUrl }}" alt="Foto Kendaraan" width="200" class="img-thumbnail">
                        </div>
                    @endif
                    <div class="form-group mt-3">
                        <label for="foto_kendaraan" class="mb-2"><b>Foto Kendaraan (Format: jpg, jpeg, png,  Uk. Maks. 5MB)</b></label>
                        {!! Form::file('foto_kendaraan', ['class' => 'form-control', 'accept' => 'image/*']) !!}
                        <span class="text-danger">{{ $errors->first('foto_kendaraan') }}</span>
                    </div>
                    <div class="form-group mt-3">
                        <label for="plat_nomor" class="mb-2"><b>Plat No. Kendaraan</b></label>
                        {!! Form::text('plat_nomor', null, ['class' => 'form-control', 'required']) !!}
                        <span class="text-danger">{{ $errors->first('plat_nomor') }}</span>
                    </div>
                    <div class="form-group mt-4">
                        <label for="domisili" class="mb-2"><b>Domisili Kendaraan</b></label>
                        {!! Form::text('domisili', null, ['class' => 'form-control']) !!}
                        <span class="text-danger">{{ $errors->first('domisili') }}</span>
                    </div>
                    <div class="form-group mt-4">
                        <label for="merek_kendaraan" class="mb-2"><b>Merek Kendaraan</b></label>
                        {!! Form::text('merek_kendaraan', null, ['class' => 'form-control']) !!}
                        <span class="text-danger">{{ $errors->first('merek_kendaraan') }}</span>
                    </div>
                    <div class="form-group mt-4">
                        <label for="no_rangka" class="mb-2"><b>No. Rangka</b></label>
                        {!! Form::text('no_rangka', null, ['class' => 'form-control']) !!}
                        <span class="text-danger">{{ $errors->first('no_rangka') }}</span>
                    </div>
                    <div class="form-group mt-4">
                        <label for="no_mesin" class="mb-2"><b>No. Mesin</b></label>
                        {!! Form::text('no_mesin', null, ['class' => 'form-control']) !!}
                        <span class="text-danger">{{ $errors->first('no_mesin') }}</span>
                    </div>
                    <div class="form-group mt-3">
                        <label class="mb-3"><b>Jenis Kendaraan</b></label>
                        <div class="d-flex flex-row flex-wrap gap-3">
                            @foreach ([
                                ['id' => 'tidak_ada', 'value' => '2.5', 'label' => 'Tidak Ada'],
                                ['id' => 'minibus_truk_11', 'value' => '0.5', 'label' => 'Minibus/ Truk 1.1'],
                                ['id' => 'medium_bus_truk_12', 'value' => '1', 'label' => 'Medium Bus/ Truk 1.2'],
                                ['id' => 'big_bus_truk_112_truk_122', 'value' => '1.5', 'label' => 'Big Bus/ Truk 11.2/ Truk 1.22'],
                                ['id' => 'lainnya', 'value' => '2.5', 'label' => 'Lainnya'],
                            ] as $choice)
                                <div class="form-check form-check-inline">
                                    <input type="radio" name="jenis_kendaraan" value="{{ $choice['value'] }}" id="jenis_kendaraan_{{ $choice['id'] }}" class="form-check-input" {{ $jenisKendaraanTerpilih === $choice['value'] && ($choice['value'] !== '2.5' || $loop->last) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="jenis_kendaraan_{{ $choice['id'] }}">{{ $choice['label'] }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">{{ $errors->first('jenis_kendaraan') }}</span>
                    </div>
                    <div class="form-group mt-3">
                        <label class="mb-3"><b>Umur Kendaraan</b></label>
                        <div class="d-flex flex-row flex-wrap gap-3">
                            @foreach ([
                                ['id' => 'tidak_ada', 'value' => '3.5', 'label' => 'Tidak Ada'],
                                ['id' => 'kurang_5_tahun', 'value' => '0', 'label' => '<5 Tahun'],
                                ['id' => '5_sampai_10_tahun', 'value' => '1.5', 'label' => '5 s.d <10 Tahun'],
                                ['id' => '10_sampai_15_tahun', 'value' => '2.5', 'label' => '10 s.d <15 Tahun'],
                                ['id' => 'lainnya', 'value' => '3.5', 'label' => 'Lainnya'],
                            ] as $choice)
                                <div class="form-check form-check-inline">
                                    <input type="radio" name="umur_kendaraan" value="{{ $choice['value'] }}" id="umur_kendaraan_{{ $choice['id'] }}" class="form-check-input" {{ $umurKendaraanTerpilih === $choice['value'] && ($choice['value'] !== '3.5' || $loop->last) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="umur_kendaraan_{{ $choice['id'] }}">{{ $choice['label'] }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">{{ $errors->first('umur_kendaraan') }}</span>
                    </div>
                    <div class="form-group mt-3">
                        <label class="mb-3"><b>Trayek/ Wilayah Operasional</b></label>
                        <div class="d-flex flex-row flex-wrap gap-3">
                            @foreach ([
                                ['id' => 'tidak_ada', 'value' => '4', 'label' => 'Tidak Ada'],
                                ['id' => 'akdp', 'value' => '1', 'label' => 'AKDP'],
                                ['id' => 'akap', 'value' => '2.5', 'label' => 'AKAP'],
                                ['id' => 'lainnya', 'value' => '4', 'label' => 'Lainnya'],
                            ] as $choice)
                                <div class="form-check form-check-inline">
                                    <input type="radio" name="trayek" value="{{ $choice['value'] }}" id="trayek_{{ $choice['id'] }}" class="form-check-input" {{ $trayekTerpilih === $choice['value'] && ($choice['value'] !== '4' || $loop->last) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="trayek_{{ $choice['id'] }}">{{ $choice['label'] }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">{{ $errors->first('trayek') }}</span>
                    </div>
                    <div class="form-group mt-4">
                        <label for="tanggal_akhir_kps" class="mb-2"><b>Tanggal Akhir KPS</b></label>
                        <input
                            type="date"
                            name="tanggal_akhir_kps"
                            id="tanggal_akhir_kps"
                            class="form-control"
                            value="{{ $tanggalAkhirKpsTerpilih }}"
                        >
                        <span class="text-danger">{{ $errors->first('tanggal_akhir_kps') }}</span>
                    </div>
                    <div class="form-group mt-3">
                        <label for="sisa_masa_berlaku_kps" class="mb-2"><b>Sisa Masa Berlaku KPS</b></label>
                        <input
                            type="text"
                            id="sisa_masa_berlaku_kps"
                            class="form-control"
                            value="{{ $model->sisa_masa_berlaku_kps_label }}"
                            disabled
                        >
                    </div>
                    <div class="form-group mt-4">
                        <label class="mb-2"><b>Status KPS</b></label>
                        <div class="d-flex flex-row flex-wrap gap-3">
                            @foreach ([
                                ['id' => 'tidak_ada', 'label' => 'Tidak Ada'],
                                ['id' => 'lebih_30_hari', 'label' => '>30 hari keterlambatan'],
                                ['id' => 'lebih_15_hari', 'label' => '>15 hari keterlambatan'],
                                ['id' => '0_hari', 'label' => '0 hari keterlambatan'],
                            ] as $choice)
                                <div class="form-check form-check-inline">
                                    <input
                                        type="radio"
                                        name="status_kps"
                                        value="{{ $choice['label'] }}"
                                        id="status_kps_{{ $choice['id'] }}"
                                        class="form-check-input"
                                        {{ $statusKpsTerpilih === $choice['label'] ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="status_kps_{{ $choice['id'] }}">{{ $choice['label'] }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">{{ $errors->first('status_kps') }}</span>
                    </div>
                    <div class="form-group mt-4">
                        <label for="tanggal_akhir_blue" class="mb-2"><b>Tanggal Akhir Blu-E</b></label>
                        <input
                            type="date"
                            name="tanggal_akhir_blue"
                            id="tanggal_akhir_blue"
                            class="form-control"
                            value="{{ $tanggalAkhirBlueTerpilih }}"
                        >
                        <span class="text-danger">{{ $errors->first('tanggal_akhir_blue') }}</span>
                    </div>
                    <div class="form-group mt-3">
                        <label for="sisa_masa_berlaku_blue" class="mb-2"><b>Sisa Masa Berlaku Blu-E</b></label>
                        <input
                            type="text"
                            id="sisa_masa_berlaku_blue"
                            class="form-control"
                            value="{{ $model->sisa_masa_berlaku_blue_label }}"
                            disabled
                        >
                    </div>
                    <div class="form-group mt-4">
                        <label class="mb-2"><b>Status Blu-E</b></label>
                        <div class="d-flex flex-row flex-wrap gap-3">
                            @foreach ([
                                ['id' => 'tidak_ada', 'label' => 'Tidak Ada'],
                                ['id' => 'lebih_30_hari', 'label' => '>30 hari keterlambatan'],
                                ['id' => 'lebih_15_hari', 'label' => '>15 hari keterlambatan'],
                                ['id' => '0_hari', 'label' => '0 hari keterlambatan'],
                            ] as $choice)
                                <div class="form-check form-check-inline">
                                    <input
                                        type="radio"
                                        name="status_blue"
                                        value="{{ $choice['label'] }}"
                                        id="status_blue_{{ $choice['id'] }}"
                                        class="form-check-input"
                                        {{ $statusBlueTerpilih === $choice['label'] ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="status_blue_{{ $choice['id'] }}">{{ $choice['label'] }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">{{ $errors->first('status_blue') }}</span>
                    </div>
                    <div class="form-group mt-3">
                        <label class="mb-3"><b>Pemeliharaan/ Service (dalam 1 Tahun)</b></label>
                        <div class="d-flex flex-row flex-wrap gap-3">
                            @foreach ([
                                ['id' => 'tidak_pernah', 'value' => '4', 'label' => 'Tidak Pernah'],
                                ['id' => '12x', 'value' => '0', 'label' => '12x'],
                                ['id' => '9x', 'value' => '1', 'label' => '9x'],
                                ['id' => '6x', 'value' => '2', 'label' => '6x'],
                                ['id' => '3x', 'value' => '3', 'label' => '3x'],
                                ['id' => '1x', 'value' => '3.5', 'label' => '1x'],
                                ['id' => 'lainnya', 'value' => '4', 'label' => 'Lainnya'],
                            ] as $choice)
                                <div class="form-check form-check-inline">
                                    <input type="radio" name="service" value="{{ $choice['value'] }}" id="service_{{ $choice['id'] }}" class="form-check-input" {{ $serviceTerpilih === $choice['value'] && ($choice['value'] !== '4' || $loop->last) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="service_{{ $choice['id'] }}">{{ $choice['label'] }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">{{ $errors->first('service') }}</span>
                    </div>
                    <div class="form-group mt-3">
                        <label class="mb-3"><b>Jarak Tempuh (dalam 1 Tahun)</b></label>
                        <div class="d-flex flex-row flex-wrap gap-3">
                            @foreach ([
                                ['value' => '1', 'label' => '<5.475 km'],
                                ['value' => '1.5', 'label' => '<10.950 km'],
                                ['value' => '2', 'label' => '<21.900 km'],
                                ['value' => '2.5', 'label' => '<48.800 km'],
                                ['value' => '3', 'label' => '<87.600 km'],
                                ['value' => '3.5', 'label' => '<131.400 km'],
                                ['value' => '4', 'label' => 'Lainnya'],
                            ] as $choice)
                                <div class="form-check form-check-inline">
                                    <input type="radio" name="jarak_tempuh" value="{{ $choice['value'] }}" id="jarak_tempuh_{{ $choice['value'] }}" class="form-check-input" {{ $jarakTempuhTerpilih === $choice['value'] ? 'checked' : '' }}>
                                    <label class="form-check-label" for="jarak_tempuh_{{ $choice['value'] }}">{{ $choice['label'] }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">{{ $errors->first('jarak_tempuh') }}</span>
                    </div>
                    {!! Form::submit($button, ['class' => 'btn btn-primary mt-3']) !!}
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const perusahaanSelect = document.getElementById('perusahaan_id');
            const alamatPerusahaan = document.getElementById('alamat_perusahaan');
            const statusSmkpauPerusahaan = document.getElementById('status_smkpau_perusahaan');
            const alamatPerusahaanValue = document.getElementById('alamat_perusahaan_value');
            const statusSmkpauPerusahaanValue = document.getElementById('status_smkpau_perusahaan_value');
            const tanggalAkhirKps = document.getElementById('tanggal_akhir_kps');
            const sisaMasaBerlakuKps = document.getElementById('sisa_masa_berlaku_kps');
            const tanggalAkhirBlue = document.getElementById('tanggal_akhir_blue');
            const sisaMasaBerlakuBlue = document.getElementById('sisa_masa_berlaku_blue');

            function tampilkanDataPerusahaan() {
                const perusahaanTerpilih = perusahaanSelect.options[perusahaanSelect.selectedIndex];
                alamatPerusahaan.value = perusahaanTerpilih ? perusahaanTerpilih.dataset.alamat || '' : '';
                statusSmkpauPerusahaan.value = perusahaanTerpilih ? perusahaanTerpilih.dataset.status || '' : '';
                alamatPerusahaanValue.value = alamatPerusahaan.value;
                statusSmkpauPerusahaanValue.value = perusahaanTerpilih ? perusahaanTerpilih.dataset.statusValue || '' : '';
            }

            $(perusahaanSelect).on('change', tampilkanDataPerusahaan);
            tampilkanDataPerusahaan();

            function pantauSisaMasaBerlaku(tanggalAkhir, sisaMasaBerlaku) {
                function tampilkanSisaMasaBerlaku() {
                    if (!tanggalAkhir.value) {
                        sisaMasaBerlaku.value = '-';
                        return;
                    }

                    const [year, month, day] = tanggalAkhir.value.split('-').map(Number);
                    const tanggalAkhirUtc = Date.UTC(year, month - 1, day);
                    const sekarang = new Date();
                    const hariIniUtc = Date.UTC(sekarang.getFullYear(), sekarang.getMonth(), sekarang.getDate());
                    const sisaHari = Math.round((tanggalAkhirUtc - hariIniUtc) / 86400000);

                    sisaMasaBerlaku.value = sisaHari + ' hari';
                }

                tanggalAkhir.addEventListener('input', tampilkanSisaMasaBerlaku);
                tanggalAkhir.addEventListener('change', tampilkanSisaMasaBerlaku);
                tampilkanSisaMasaBerlaku();
            }

            pantauSisaMasaBerlaku(tanggalAkhirKps, sisaMasaBerlakuKps);
            pantauSisaMasaBerlaku(tanggalAkhirBlue, sisaMasaBerlakuBlue);
        });
    </script>
@endsection
