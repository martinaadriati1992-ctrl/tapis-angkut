@extends('layouts.app_niceadmin')

@section('content')
    <div class="col-md-12">
        <div class="card">
            <h5 class="card-header">{{ $title }}</h5>
            <div class="card-body pt-3">
                <h5 class="mb-4"><b>DATA INSPEKSI</b></h5>
                <div class="row g-2">
                    <div class="">
                        <h5 class="mb-2 mt-3 ml-2"><b>Informasi Inspeksi</b></h5>
                        <div class="table-responsive">
                        <table class="table table-striped table-sm" style="--label-column-width: 250px;">
                        <colgroup>
                            <col style="width: var(--label-column-width);">
                            <col style="width: 20px;">
                        </colgroup>
                                <tbody>
                                    <tr>
                                        <td>UNSUR TEMUAN</td>
                                        <td>:</td>
                                        <td>
                                            {{ $model->temuan ?: '-' }}
                                            @if ($model->temuan_score !== null)
                                                ({{ number_format($model->temuan_score, (float) $model->temuan_score == (int) $model->temuan_score ? 0 : 1, ',', '.') }} poin)
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>INTENSITAS INSPEKSI INTERNAL</td>
                                        <td>:</td>
                                        <td>{{ $model->inspeksi_label ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td>SANKSI</td>
                                        <td>:</td>
                                        <td>{{ $model->sanksi_label ?? '-' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <h5 class="mt-4 mb-3"><b>Identitas Pengemudi</b></h5>
                <div class="table-responsive">
                    <table class="table table-striped table-sm" style="--label-column-width: 250px;">
                        <colgroup>
                            <col style="width: var(--label-column-width);">
                            <col style="width: 20px;">
                        </colgroup>
                        <tbody>
                            <tr>
                                <td>NAMA PENGEMUDI</td>
                                <td>:</td>
                                <td>{{ optional($model->pengemudi)->nama_pengemudi ?: '-' }}</td>
                            </tr>
                            <tr>
                                <td>SIM PENGEMUDI</td>
                                <td>:</td>
                                <td>{{ ['4' => 'Tidak Sesuai', '0' => 'Sesuai'][(string) optional($model->pengemudi)->sim] ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>PENDIDIKAN TERAKHIR</td>
                                <td>:</td>
                                <td>{{ optional($model->pengemudi)->pendidikan_label ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>PELATIHAN DALAM 1 TAHUN</td>
                                <td>:</td>
                                <td>{{ ['3' => 'Tidak Ada', '2' => '1x dalam 1 Tahun', '1' => '2x dalam 1 Tahun', '0' => '>2x dalam 1 Tahun'][(string) optional($model->pengemudi)->pelatihan] ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>SURAT KETERANGAN SEHAT JIWA DAN ROHANI</td>
                                <td>:</td>
                                <td>{{ ['3' => 'Tidak Ada', '3.0' => 'Tidak Ada', '1.5' => 'Baik Salah Satu', '0' => 'Baik Semua', '0.0' => 'Baik Semua'][(string) optional($model->pengemudi)->sk_jiwa_rohani] ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h5 class="mt-4 mb-3"><b>Identitas Kendaraan</b></h5>
                <div class="table-responsive">
                    <table class="table table-striped table-sm" style="--label-column-width: 250px;">
                        <colgroup>
                            <col style="width: var(--label-column-width);">
                            <col style="width: 20px;">
                        </colgroup>
                        <tbody>
                            <tr>
                                <td>NO PLAT KENDARAAN</td>
                                <td>:</td>
                                <td>{{ $model->kendaraan->plat_nomor }}</td>
                            </tr>
                            <tr>
                                <td>JENIS KENDARAAN</td>
                                <td>:</td>
                                <td>{{ $model->kendaraan->jenis_kendaraan_label }}</td>
                            </tr>
                            <tr>
                                <td>UMUR KENDARAAN</td>
                                <td>:</td>
                                <td>{{ $model->kendaraan->umur_kendaraan_label }}</td>
                            </tr>
                            <tr>
                                <td>STATUS KPS</td>
                                <td>:</td>
                                <td>{{ $model->kendaraan->status_kps_label }}</td>
                            </tr>
                            <tr>
                                <td>STATUS BLU-E</td>
                                <td>:</td>
                                <td>{{ $model->kendaraan->status_blue_label }}</td>
                            </tr>
                            <tr>
                                <td>DOMISILI</td>
                                <td>:</td>
                                <td>{{ $model->kendaraan->domisili }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h5 class="mt-4 mb-3"><b>Identitas Perusahaan</b></h5>
                <div class="table-responsive">
                    <table class="table table-striped table-sm" style="--label-column-width: 250px;">
                        <colgroup>
                            <col style="width: var(--label-column-width);">
                            <col style="width: 20px;">
                        </colgroup>
                        <tbody>
                            <tr>
                                <td>NAMA PERUSAHAAN</td>
                                <td>:</td>
                                <td>{{ $model->perusahaan->nama_perusahaan }}</td>
                            </tr>
                            <tr>
                                <td>ALAMAT PERUSAHAAN</td>
                                <td>:</td>
                                <td>{{ $model->perusahaan->alamat_perusahaan }}</td>
                            </tr>
                            <tr>
                                <td>STATUS SMKPAU</td>
                                <td>:</td>
                                <td>{{ $model->perusahaan->status_smkpau_label }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
