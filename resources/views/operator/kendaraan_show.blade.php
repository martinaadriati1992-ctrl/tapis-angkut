@extends('layouts.app_niceadmin')

@section('content')
    <div class="col-md-12">
        <div class="card">
            <h5 class="card-header">{{ $title }}</h5>
            <div class="card-body pt-3">
                <h5 class="mb-3"><b>DATA KENDARAAN</b></h5>
                <div class="row g-3">
                    <div class="col-lg-6">
                        <h5 class="mb-2"><b>Identitas Kendaraan</b></h5>
                        <div class="table-responsive">
                            <table class="table table-striped table-sm" style="--label-column-width: 250px;">
                                <colgroup>
                                    <col style="width: var(--label-column-width);">
                                    <col style="width: 20px;">
                                </colgroup>
                                <tbody>
                                    <tr>
                                        <td>FOTO KENDARAAN</td>
                                        <td>:</td>
                                        <td>
                                            @if($model->foto_kendaraan)
                                                <button type="button" class="p-0 border-0 bg-transparent" data-bs-toggle="modal" data-bs-target="#fotoKendaraanModal" aria-label="Perbesar foto kendaraan">
                                                    <img src="{{ $fotoKendaraanUrl }}" alt="Foto Kendaraan" class="img-thumbnail" style="max-width: 200px; cursor: zoom-in;">
                                                </button>
                                            @else
                                                <p class="text-muted">Foto tidak tersedia</p>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>NO PLAT KENDARAAN</td>
                                        <td>:</td>
                                        <td>{{ $model->plat_nomor }}</td>
                                    </tr>
                                    <tr>
                                        <td>NO RANGKA KENDARAAN</td>
                                        <td>:</td>
                                        <td>{{ $model->no_rangka }}</td>
                                    </tr>
                                    <tr>
                                        <td>NO MESIN KENDARAAN</td>
                                        <td>:</td>
                                        <td>{{ $model->no_mesin }}</td>
                                    </tr>
                                    <tr>
                                        <td>JENIS KENDARAAN</td>
                                        <td>:</td>
                                        <td>{{ $model->jenis_kendaraan_label }}</td>
                                    </tr>
                                    <tr>
                                        <td>UMUR KENDARAAN</td>
                                        <td>:</td>
                                        <td>{{ $model->umur_kendaraan_label }}</td>
                                    </tr>
                                    <tr>
                                        <td>TRAYEK</td>
                                        <td>:</td>
                                        <td>{{ $model->trayek_label }}</td>
                                    </tr>
                                    <tr>
                                        <td>PEMELIHARAAN/SERVICE (dalam setahun)</td>
                                        <td>:</td>
                                        <td>{{ $model->service_label }}</td>
                                    </tr>
                                    <tr>
                                        <td>JARAK TEMPUH (dalam setahun)</td>
                                        <td>:</td>
                                        <td>{{ $model->jarak_tempuh_label }}</td>
                                    </tr>
                                    <tr>
                                        <td>DOMISILI</td>
                                        <td>:</td>
                                        <td>{{ $model->domisili }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <h5 class="mb-2"><b>Perizinan</b></h5>
                        <div class="table-responsive">
                            <table class="table table-striped table-sm" style="--label-column-width: 250px;">
                                <colgroup>
                                    <col style="width: var(--label-column-width);">
                                    <col style="width: 20px;">
                                </colgroup>
                                <tbody>
                                    <tr>
                                        <td>TANGGAL AKHIR KPS</td>
                                        <td>:</td>
                                        <td>{{ $model->tanggal_akhir_kps ? $model->tanggal_akhir_kps->format('d-m-Y') : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td>SISA MASA BERLAKU KPS</td>
                                        <td>:</td>
                                        <td>{{ $model->sisa_masa_berlaku_kps_label }}</td>
                                    </tr>
                                    <tr>
                                        <td>STATUS KPS</td>
                                        <td>:</td>
                                        <td>{{ $model->status_kps_label }}</td>
                                    </tr>
                                    <tr>
                                        <td>TANGGAL AKHIR BLU-E</td>
                                        <td>:</td>
                                        <td>{{ $model->tanggal_akhir_blue ? $model->tanggal_akhir_blue->format('d-m-Y') : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td>SISA MASA BERLAKU BLU-E</td>
                                        <td>:</td>
                                        <td>{{ $model->sisa_masa_berlaku_blue_label }}</td>
                                    </tr>
                                    <tr>
                                        <td>STATUS BLU-E</td>
                                        <td>:</td>
                                        <td>{{ $model->status_blue_label }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @if($model->foto_kendaraan)
                    <div class="modal fade" id="fotoKendaraanModal" tabindex="-1" aria-labelledby="fotoKendaraanModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" style="width: calc(100% - 2rem); max-width: 1312px;">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="fotoKendaraanModalLabel">Foto Kendaraan</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body text-center">
                                    <img src="{{ $fotoKendaraanUrl }}" alt="Foto Kendaraan" class="img-fluid" style="width: 1280px; height: 720px; max-width: 100%; max-height: calc(100vh - 180px); object-fit: contain;">
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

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
