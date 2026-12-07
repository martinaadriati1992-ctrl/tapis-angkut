@extends('layouts.app_niceadmin')

@section('content')
    <div class="col-md-12">
        <div class="card">
            <h5 class="card-header">{{ $title }}</h5>
            <div class="card-body pt-3">
            <h5 class="mb-3"><b>Identitas Perusahaan</b></h5>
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
                                <td>{{ $model->nama_perusahaan }}</td>
                            </tr>
                            <tr>
                                <td>ALAMAT PERUSAHAAN</td>
                                <td>:</td>
                                <td>{{ $model->alamat_perusahaan }}</td>
                            </tr>
                            <tr>
                                <td>PEMILIK PERUSAHAAN</td>
                                <td>:</td>
                                <td>{{ $model->nama_pemilik_perusahaan }}</td>
                            </tr>
                            <tr>
                                <td>NO. TELEPON PERUSAHAAN</td>
                                <td>:</td>
                                <td>{{ $model->nohp_perusahaan }}</td>
                            </tr>
                            <tr>
                                <td>EMAIL PERUSAHAAN</td>
                                <td>:</td>
                                <td>{{ $model->email_perusahaan }}</td>
                            </tr>
                            <tr>
                                <td>NO. IZIN PENYELENGGARA ANGKUTAN</td>
                                <td>:</td>
                                <td>{{ $model->no_izin_penyelenggara }}</td>
                            </tr>
                            <tr>
                                <td>STATUS SMKPAU</td>
                                <td>:</td>
                                <td>{{ $model->status_smkpau_label }}</td>
                            </tr>
                        </tbody>
                    </table>
                    <h5 class="mt-5" style="font-weight: bold;">Daftar Kendaraan</h5>
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr>
                                <th width="1%" style="text-align: center; vertical-align: middle;">NO</th>
                                <th width="7%" style="text-align: center; vertical-align: middle;">PLAT NOMOR</th>
                                <th width="7%" style="text-align: center; vertical-align: middle;">MEREK KENDARAAN</th>
                                <th width="7%" style="text-align: center; vertical-align: middle;">TRAYEK</th>
                                <th width="7%" style="text-align: center; vertical-align: middle;">DOMISILI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($model->kendaraan as $item)
                                <tr>
                                    <td style="text-align: center; vertical-align: top;" class="text-left">{{ $loop->iteration }}</td>
                                    <td style="text-align: center; vertical-align: top;">{{ $item->plat_nomor }}</td>
                                    <td style="text-align: center; vertical-align: top;">{{ $item->merek_kendaraan }}</td>
                                    <td style="text-align: center; vertical-align: top;">{{ $item->trayek_label }}</td>
                                    <td style="text-align: center; vertical-align: top;">{{ $item->domisili }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada data kendaraan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
