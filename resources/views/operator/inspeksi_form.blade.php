@extends('layouts.app_niceadmin')

@section('content')
    @php
        $selectedKendaraanId = (string) old('kendaraan_id', $model->kendaraan_id);
        $sanksiTerpilih = old('sanksi_label', $model->sanksi_label);
        $inspeksiLabelTerpilih = old('inspeksi_label', $model->inspeksi_label);
        $temuanTerpilih = old('temuan', $model->temuan);
    @endphp
    <div class="col-12">
        <div class="card">
            <div class="card-header">{{ $title ?? 'Form Data Inspeksi' }}</div>
            <div class="card-body pt-3">
                {!! Form::model($model, ['route' => $route, 'method' => $method]) !!}
                    <div class="form-group">
                        <label for="kendaraan_id" class="mb-2"><b>Kendaraan</b></label>
                        <select name="kendaraan_id" id="kendaraan_id" class="form-control select2" style="width: 100%;" required autofocus>
                            <option value="">-- Pilih Kendaraan --</option>
                            @foreach ($kendaraan as $item)
                                @php
                                    $pengemudi = $item->pengemudis->first();
                                    $pengemudiLabel = optional($pengemudi)->nama_pengemudi ?: 'Pengemudi tidak tersedia';
                                    $kendaraanLabel = $item->plat_nomor ?? 'Plat nomor tidak tersedia';
                                    $perusahaanLabel = $item->perusahaan->nama_perusahaan ?? 'Perusahaan tidak tersedia';
                                    $isSelectedKendaraan = $selectedKendaraanId === (string) $item->id;
                                @endphp
                                <option
                                    value="{{ $item->id }}"
                                    data-kendaraan-label="{{ $kendaraanLabel }} - {{ $perusahaanLabel }}"
                                    data-pengemudi-label="{{ $pengemudiLabel }}"
                                    {{ $isSelectedKendaraan ? 'selected' : '' }}
                                >
                                    {{ $kendaraanLabel }} - {{ $perusahaanLabel }} - {{ $pengemudiLabel }}
                                </option>
                            @endforeach
                        </select>
                        <span class="text-danger">{{ $errors->first('kendaraan_id') }}</span>
                    </div>

                    <div class="form-group mt-3">
                        <label for="kendaraan_display" class="mb-2"><b>Kendaraan</b></label>
                        <input type="text" id="kendaraan_display" class="form-control" value="" disabled>
                    </div>

                    <div class="form-group mt-3">
                        <label for="pengemudi_display" class="mb-2"><b>Pengemudi</b></label>
                        <input type="text" id="pengemudi_display" class="form-control" value="" disabled>
                    </div>

                    <div class="form-group mt-3">
                        <label class="mb-2"><b>Unsur Temuan</b></label>
                        <div class="d-flex flex-column gap-2">
                            @foreach (array_keys(\App\Models\Inspeksi::TEMUAN_SCORES) as $label)
                                <div class="form-check mb-0">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="temuan"
                                        id="temuan_{{ $loop->index }}"
                                        value="{{ $label }}"
                                        {{ $temuanTerpilih === $label ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="temuan_{{ $loop->index }}">{{ $label }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">{{ $errors->first('temuan') }}</span>
                    </div>

                    <div class="form-group mt-3">
                        <label class="mb-2"><b>Intensitas Inspeksi Internal</b></label>
                        <input type="hidden" name="inspeksi_label" value="">
                        <div class="d-flex flex-wrap gap-3">
                            @foreach ([
                                'Tidak Pernah Inspeksi',
                                '< Jadwal Keberangkatan/ Kedatangan',
                                '> Jadwal Keberangkatan/ Kedatangan',
                                'Setiap Keberangkatan/ Kedatangan',
                            ] as $label)
                                <div class="form-check mb-0">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="inspeksi_label"
                                        id="inspeksi_label_{{ $loop->index }}"
                                        value="{{ $label }}"
                                        {{ $inspeksiLabelTerpilih === $label ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="inspeksi_label_{{ $loop->index }}">{{ $label }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">{{ $errors->first('inspeksi_label') }}</span>
                    </div>

                    <div class="form-group mt-3">
                        <label class="mb-2"><b>Sanksi</b></label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach (array_keys(\App\Models\Inspeksi::SANKSI_SCORES) as $label)
                                <div class="form-check mb-0">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="sanksi_label"
                                        id="sanksi_{{ $loop->index }}"
                                        value="{{ $label }}"
                                        {{ $sanksiTerpilih === $label ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="sanksi_{{ $loop->index }}">{{ $label }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">{{ $errors->first('sanksi_label') }}</span>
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
            var $kendaraan = $('#kendaraan_id');

            function updateRelatedLabels() {
                var option = $kendaraan[0].options[$kendaraan[0].selectedIndex];
                $('#kendaraan_display').val(option && option.value ? option.getAttribute('data-kendaraan-label') : '');
                $('#pengemudi_display').val(option && option.value ? option.getAttribute('data-pengemudi-label') : '');
            }

            $kendaraan.on('change select2:select', updateRelatedLabels);
            updateRelatedLabels();

        });
    </script>
@endsection
