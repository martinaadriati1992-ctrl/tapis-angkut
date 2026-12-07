@extends('layouts.app_niceadmin')

@section('js')
    <script>
        $(document).ready(function () {
            $("#btn-div").on("click", function () {
                $("#div-import").toggle();
                $(this).attr("aria-expanded", $("#div-import").is(":visible"));
            });
        });
    </script>
@endsection

@section('content')
    <style>
        #div-import {
            display: none;
        }

        .company-table th,
        .company-table td {
            overflow-wrap: anywhere;
        }
    </style>  

    <div class="col-12">
        <div class="card">
            <div class="card-header">{{ $title }}</div>
            <div class="card-body pt-3">

                {!! Form::open(['route' => $routePrefix . '.index', 'method' => 'GET']) !!}
                    <div class="d-flex flex-nowrap align-items-center gap-3 mb-3">
                        <a href="{{ route($routePrefix . '.create') }}" class="btn btn-primary btn-md flex-shrink-0">Tambah Data</a>
                        <button type="button" class="btn btn-success btn-md flex-shrink-0" id="btn-div" aria-controls="div-import" aria-expanded="false">Import dari File Excel</button>
                        <div class="input-group" style="max-width: 650px;">
                            <input name="q" type="text" class="form-control" placeholder="Cari berdasarkan Nama Pengemudi.." aria-label="Cari berdasarkan nama pengemudi.." aria-describedby="basic-addon2">
                            <button class="btn btn-outline-primary btn-md" type="submit" id="basic-addon2"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                {!! Form::close() !!}

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div id="div-import" class="mt-3">
                    <div class="alert alert-info" role="alert">
                        Isi data pada template tanpa mengubah urutan atau nama kolom.
                    </div>
                    {!! Form::open(['route' => 'pengemudiimport.store', 'method' => 'POST', 'files' => true]) !!}
                        <div class="d-flex flex-nowrap justify-content-start align-items-center gap-3 mb-3">
                            <div class="input-group" style="max-width: 985px;">
                                <input name="template" type="file" class="form-control" id="inputGroupFile04" accept=".xlsx,.xls" required aria-describedby="inpuGrupFileAddon04" aria-label="Upload Template">
                                <button class="btn btn-outline-success btn-md" type="submit" id="inpuGrupFileAddon04">Upload</button>&nbsp;
                                <a href="{{ asset('3. Pengemudi_Template.xlsx') }}" class="btn btn-success btn-md flex-shrink-0" target="_blank"><i class="fas fa-download"></i> &nbsp;Download Template Excel</a>
                            </div>
                        </div>
                    {!! Form::close() !!}
                </div>

               <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th width="3%" style="text-align: center; vertical-align: middle;">No</th>
                                <th width="12%" style="text-align: center; vertical-align: middle;">Nama Pengemudi</th>
                                <th width="7%" style="text-align: center; vertical-align: middle;">Plat Nomor Kendaraan</th>
                                <th width="7%" style="text-align: center; vertical-align: middle;">Perusahaan</th>
                                <th width="7%" style="text-align: center; vertical-align: middle;">SIM Pengemudi</th>
                                <th width="7%" style="text-align: center; vertical-align: middle;">Pendidikan Terakhir</th>
                                <th width="7%" style="text-align: center; vertical-align: middle;">Pelatihan dalam 1 Tahun</th>
                                <th width="7%" style="text-align: center; vertical-align: middle;">Surat Keterangan Sehat Jiwa dan Rohani</th>
                                <th width="8%" style="text-align: center; vertical-align: middle;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($models as $item)
                                <tr>
                                    <td style="text-align: center; vertical-align: top;">{{ $models->firstItem() + $loop->index }}</td>
                                    <td style="text-align: left; vertical-align: top;">{{ $item->nama_pengemudi ?: '-' }}</td>
                                    <td style="text-align: center; vertical-align: top;">{{ optional($item->kendaraan)->plat_nomor ?? '-' }}</td>
                                    <td style="text-align: left; vertical-align: top;">{{ optional($item->kendaraan)->nama_perusahaan ?? '-' }}</td>
                                    <td style="text-align: center; vertical-align: top;">{{ ['4' => 'Tidak Sesuai', '0' => 'Sesuai'][$item->sim] ?? $item->sim }}</td>
                                    <td style="text-align: center; vertical-align: top;">{{ $item->pendidikan_label ?? '-' }}</td>
                                    <td style="text-align: center; vertical-align: top;">{{ ['3' => 'Tidak Ada', '2' => '1x dalam 1 Tahun', '1' => '2x dalam 1 Tahun', '0' => '>2x dalam 1 Tahun'][(string) $item->pelatihan] ?? '-' }}</td>
                                    <td style="text-align: center; vertical-align: top;">{{ ['3' => 'Tidak Ada', '3.0' => 'Tidak Ada', '1.5' => 'Baik Salah Satu', '0' => 'Baik Semua', '0.0' => 'Baik Semua'][(string) $item->sk_jiwa_rohani] ?? '-' }}</td>
                                    <td style="text-align: center;">
                                        <a href="{{ route('pengemudi.show', $item->id) }}" class="btn btn-sm btn-info text-white mt-1"><i class="fas fa-eye"></i></a>
                                        <a href="{{ route($routePrefix . '.edit', $item->id) }}" class="btn btn-sm btn-warning text-white mt-1"><i class="fas fa-edit"></i></a>
                                        <form action="{{ route($routePrefix . '.destroy', $item->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger mt-1" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">Data Tidak ada</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {!! $models->links() !!}
                </div>
            </div>
        </div>
    </div>
@endsection
