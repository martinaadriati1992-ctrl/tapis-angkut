@extends('layouts.app_niceadmin')

@section('content')
    @php
        $selectedPengemudiId = (string) old('pengemudi_id', $model->pengemudi_id);
        $statusPenutupanModel = in_array((string) $model->status_penutupan, ['0.0', '2.5', '5.0'], true)
            ? (string) $model->status_penutupan
            : null;
        $statusPenutupanTerpilih = old('status_penutupan');
        if ($statusPenutupanTerpilih === null || ($model->exists && $statusPenutupanTerpilih === [])) {
            $statusPenutupanTerpilih = $statusPenutupanModel !== null ? [$statusPenutupanModel] : [];
        }
        $statusPenutupanTerpilih = is_array($statusPenutupanTerpilih) ? array_map('strval', $statusPenutupanTerpilih) : [(string) $statusPenutupanTerpilih];
    @endphp
    <div class="col-12">
        <div class="card">
            <div class="card-header">{{ $title ?? 'Form Data Pemeriksaan' }}</div>
            <div class="card-body pt-3">
                {!! Form::model($model, ['route' => $route, 'method' => $method]) !!}
                    <div class="form-group">
                        <label for="pengemudi_id" class="mb-2"><b>Kendaraan</b></label>
                        <select name="pengemudi_id" id="pengemudi_id" class="form-control select2" style="width: 100%;" required autofocus>
                            <option value="">-- Pilih Kendaraan --</option>
                            @foreach ($kendaraanPengemudi as $item)
                                @php
                                    $kendaraanLabel = optional($item->kendaraan)->plat_nomor ?? 'Kendaraan tidak tersedia';
                                    $pengemudiLabel = $item->nama_pengemudi ?: 'Pengemudi tidak tersedia';
                                    $perusahaanLabel = optional(optional($item->kendaraan)->perusahaan)->nama_perusahaan ?? 'Perusahaan tidak tersedia';
                                    $inspeksiTerbaru = optional($item->kendaraan)->inspeksiTerbaru;
                                    $kecelakaanTerbaru = optional($item->kendaraan)->kecelakaanTerbaru;
                                    $waktuKejadian = optional($kecelakaanTerbaru)->waktu;
                                    $waktuKejadianLabel = $waktuKejadian
                                        ? \Illuminate\Support\Carbon::parse($waktuKejadian)->format('d-m-Y H:i')
                                        : '';
                                @endphp
                                <option
                                    value="{{ $item->id }}"
                                    data-kendaraan-id="{{ optional($item->kendaraan)->id }}"
                                    data-plat-nomor="{{ $kendaraanLabel }}"
                                    data-nama-pengemudi="{{ $pengemudiLabel }}"
                                    data-nama-perusahaan="{{ $perusahaanLabel }}"
                                    data-inspeksi-ada="{{ $inspeksiTerbaru ? '1' : '0' }}"
                                    data-sanksi-label="{{ optional($inspeksiTerbaru)->sanksi_label ?? '' }}"
                                    data-kecelakaan-ada="{{ $kecelakaanTerbaru ? '1' : '0' }}"
                                    data-lokasi-kejadian="{{ optional($kecelakaanTerbaru)->lokasi ?? '' }}"
                                    data-waktu-kejadian="{{ $waktuKejadianLabel }}"
                                    {{ $selectedPengemudiId === (string) $item->id ? 'selected' : '' }}
                                >
                                    {{ $kendaraanLabel }} - {{ $perusahaanLabel }} - {{ $pengemudiLabel }}
                                </option>
                            @endforeach
                        </select>
                        <label for="kendaraan_info_display" class="mt-2 mb-1"><b>Kendaraan</b></label>
                        <input type="text" id="kendaraan_info_display" class="form-control" value="" disabled>
                        <label for="nama_pengemudi_info_display" class="mt-2 mb-1"><b>Pengemudi</b></label>
                        <input type="text" id="nama_pengemudi_info_display" class="form-control" value="" disabled>
                        <span class="text-danger">{{ $errors->first('pengemudi_id') }}</span>
                    </div>

                    <div class="form-group mt-3" id="inspeksi_status_group">
                        <label for="inspeksi_status_display" class="mb-1"><b>Inspeksi</b></label>
                        <input type="text" id="inspeksi_status_display" class="form-control" value="" disabled>
                    </div>
                    <div class="form-group mt-3" id="inspeksi_sanksi_group" style="display: none;">
                        <label for="inspeksi_sanksi_display" class="mb-1"><b>Sanksi</b></label>
                        <input type="text" id="inspeksi_sanksi_display" class="form-control" value="" disabled>
                    </div>
                    <div class="form-group mt-3">
                        <label for="kecelakaan_info_display" class="mb-1"><b>Kecelakaan</b></label>
                        <input type="text" id="kecelakaan_info_display" class="form-control" value="" disabled>
                    </div>

                    <div class="form-group mt-3">
                        <label class="mb-2"><b>Status Penutupan</b></label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach (['0.0' => 'Sudah Terpenuhi', '2.5' => 'Sudah Sebagian Terpenuhi', '5.0' => 'Belum Terpenuhi'] as $value => $label)
                                <div class="form-check mb-0">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="status_penutupan[]"
                                        id="status_penutupan_{{ $loop->index }}"
                                        value="{{ $value }}"
                                        {{ in_array((string) $value, $statusPenutupanTerpilih, true) ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="status_penutupan_{{ $loop->index }}">{{ $label }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">{{ $errors->first('status_penutupan') ?: $errors->first('status_penutupan.0') }}</span>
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
            var $pengemudi = $('#pengemudi_id');

            function updateKendaraanInfo() {
                var $option = $pengemudi.find('option:selected');
                var selected = Boolean($pengemudi.val());

                $('#kendaraan_info_display').val(
                    selected
                        ? $option.attr('data-plat-nomor') + ' - ' + $option.attr('data-nama-perusahaan')
                        : ''
                );
                $('#nama_pengemudi_info_display').val(selected ? $option.attr('data-nama-pengemudi') : '');

                var inspected = selected && $option.attr('data-inspeksi-ada') === '1';
                $('#inspeksi_status_display').val(
                    !selected ? '' : (inspected ? 'Sudah Disurvey (Rampcheck)' : 'Belum Disurvey (RAMPCHECK)')
                );
                $('#inspeksi_sanksi_group').toggle(inspected);
                $('#inspeksi_sanksi_display').val(
                    inspected ? ($option.attr('data-sanksi-label') || '-') : ''
                );

                var hasAccident = selected && $option.attr('data-kecelakaan-ada') === '1';
                var accidentInfo = '';
                if (selected) {
                    accidentInfo = hasAccident
                        ? 'Lokasi: ' + ($option.attr('data-lokasi-kejadian') || '-') +
                            ' | Waktu Kejadian: ' + ($option.attr('data-waktu-kejadian') || '-')
                        : 'Tidak Ada Kecelakaan';
                }
                $('#kecelakaan_info_display').val(accidentInfo);
            }

            $pengemudi.on('change select2:select', updateKendaraanInfo);
            updateKendaraanInfo();
        });
    </script>
@endsection

