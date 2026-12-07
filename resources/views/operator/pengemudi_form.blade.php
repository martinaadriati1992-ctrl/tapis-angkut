@extends('layouts.app_niceadmin')

@section('content')
    @php
        $pendidikanModel = $model->pendidikan_label;
        if ($pendidikanModel === null) {
            $pendidikanModel = [
                '0' => 'SD',
                '1' => 'SMP',
                '2' => 'SMA',
                '3' => 'Sarjana',
            ][(string) $model->pendidikan] ?? null;
        }
        $pendidikanTerpilih = old('pendidikan', $pendidikanModel === null ? [] : [$pendidikanModel]);
        $pendidikanTerpilih = is_array($pendidikanTerpilih) ? array_map('strval', $pendidikanTerpilih) : [(string) $pendidikanTerpilih];

        $simModel = in_array((string) $model->sim, ['0', '4'], true)
            ? (string) $model->sim
            : (in_array((string) $model->sim, ['A Umum', 'B1 Umum', 'B2 Umum'], true)
                ? '0'
                : ((string) $model->sim === '10' ? '4' : null));
        $simTerpilih = old('sim', $simModel !== null ? [$simModel] : []);
        $simTerpilih = is_array($simTerpilih) ? array_map('strval', $simTerpilih) : [(string) $simTerpilih];

        $pelatihanModel = in_array((string) $model->pelatihan, ['0', '1', '2', '3'], true)
            ? (string) $model->pelatihan
            : ((string) $model->pelatihan === '10' ? '3' : null);
        $pelatihanTerpilih = old('pelatihan', $pelatihanModel !== null ? [$pelatihanModel] : []);
        $pelatihanTerpilih = is_array($pelatihanTerpilih) ? array_map('strval', $pelatihanTerpilih) : [(string) $pelatihanTerpilih];

        $suratValue = (string) $model->sk_jiwa_rohani;
        $suratModel = in_array($suratValue, ['0', '0.0', '1.5', '3', '3.0'], true)
            ? (string) (float) $model->sk_jiwa_rohani
            : ($suratValue === 'Tidak Ada' ? '3' : null);
        $suratTerpilih = old('sk_jiwa_rohani', $suratModel !== null ? [$suratModel] : []);
        $suratTerpilih = is_array($suratTerpilih) ? $suratTerpilih : [$suratTerpilih];
    @endphp
    <div class="col-12">
        <div class="card">
            <div class="card-header">{{ $title ?? 'Form Data Pengemudi' }}</div>
            <div class="card-body pt-3">
                {!! Form::model($model, ['route' => $route, 'method' => $method]) !!}
                    <div class="form-group">
                        <label for="kendaraan_id" class="mb-2"><b>Kendaraan</b></label>
                        <select name="kendaraan_id" id="kendaraan_id" class="form-control select2" style="width: 100%;" required autofocus>
                            <option value="">-- Pilih Kendaraan berdasarkan Plat Nomor Kendaraan atau Perusahaan --</option>
                            @foreach ($kendaraan as $item)
                                <option
                                    value="{{ $item->id }}"
                                    {{ (string) old('kendaraan_id', $model->kendaraan_id) === (string) $item->id ? 'selected' : '' }}
                                >
                                    {{ $item->plat_nomor }} - {{ $item->nama_perusahaan }}
                                </option>
                            @endforeach
                        </select>
                        <span class="text-danger">{{ $errors->first('kendaraan_id') }}</span>
                    </div>

                    <div class="form-group mt-3">
                        <label for="nama_pengemudi" class="mb-2"><b>Nama Pengemudi</b></label>
                        {!! Form::text('nama_pengemudi', null, ['id' => 'nama_pengemudi', 'class' => 'form-control']) !!}
                        <span class="text-danger">{{ $errors->first('nama_pengemudi') }}</span>
                    </div>

                    <div class="form-group mt-3">
                        <label class="mb-2"><b>Kesesuaian SIM</b></label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach (['0' => 'Sesuai', '4' => 'Tidak Sesuai'] as $value => $label)
                                <div class="form-check mb-0">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="sim[]"
                                        id="sim_{{ $loop->index }}"
                                        value="{{ $value }}"
                                        {{ in_array((string) $value, $simTerpilih, true) ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="sim_{{ $loop->index }}">{{ $label }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">{{ $errors->first('sim') }}</span>
                    </div>

                    <div class="form-group mt-3">
                        <label class="mb-2"><b>Pendidikan Terakhir</b></label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach (['Tidak Ada', 'SD', 'SMP', 'SMA', 'Sarjana'] as $value)
                                <div class="form-check mb-0">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="pendidikan[]"
                                        id="pendidikan_{{ $loop->index }}"
                                        value="{{ $value }}"
                                        {{ in_array($value, $pendidikanTerpilih, true) ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="pendidikan_{{ $loop->index }}">{{ $value }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">{{ $errors->first('pendidikan') }}</span>
                    </div>

                    <div class="form-group mt-3">
                        <label class="mb-2"><b>Pelatihan Pengemudi</b></label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach ([
                                '3' => 'Tidak Ada',
                                '2' => '1x dalam 1 Tahun',
                                '1' => '2x dalam 1 Tahun',
                                '0' => '>2x dalam 1 Tahun',
                            ] as $value => $label)
                                <div class="form-check mb-0">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="pelatihan[]"
                                        id="pelatihan_{{ $loop->index }}"
                                        value="{{ $value }}"
                                        {{ in_array((string) $value, $pelatihanTerpilih, true) ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="pelatihan_{{ $loop->index }}">{{ $label }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">{{ $errors->first('pelatihan') }}</span>
                    </div>

                    <div class="form-group mt-3">
                        <label class="mb-2"><b>Surat Keterangan Sehat Jiwa dan Rohani</b></label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach ([
                                '3' => 'Tidak Ada',
                                '1.5' => 'Baik Salah Satu',
                                '0' => 'Baik Semua',
                            ] as $value => $label)
                                <div class="form-check mb-0">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="sk_jiwa_rohani[]"
                                        id="sk_jiwa_rohani_{{ $loop->index }}"
                                        value="{{ $value }}"
                                        {{ in_array((string) $value, $suratTerpilih, true) ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="sk_jiwa_rohani_{{ $loop->index }}">{{ $label }}</label>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-danger">{{ $errors->first('sk_jiwa_rohani') }}</span>
                    </div>

                    {!! Form::submit($button, ['class' => 'btn btn-primary mt-3']) !!}
                {!! Form::close() !!}
            </div>
        </div>
    </div>
@endsection
