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
                            <input name="q" type="text" class="form-control" placeholder="Cari berdasarkan Nama Perusahaan.." aria-label="Cari nama perusahaan" aria-describedby="basic-addon2">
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
                    {!! Form::open(['route' => 'perusahaanimport.store', 'method' => 'POST', 'files' => true]) !!}
                        <div class="d-flex flex-nowrap justify-content-start align-items-center gap-3 mb-3">
                            <div class="input-group" style="max-width: 985px;">
                                <input name="template" type="file" class="form-control" id="inputGroupFile04" accept=".xlsx,.xls" required aria-describedby="inpuGrupFileAddon04" aria-label="Upload Template">
                                <button class="btn btn-outline-success btn-md" type="submit" id="inpuGrupFileAddon04">Upload</button>&nbsp;
                                <a href="{{ asset('1. Perusahaan_Template.xlsx') }}" class="btn btn-success btn-md flex-shrink-0" target="_blank"><i class="fas fa-download"></i> &nbsp;Download Template Excel</a>
                            </div>
                        </div>
                    {!! Form::close() !!}
                </div>
            
               <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th width="3%" style="text-align: center; vertical-align: middle;">No</th>
                                <th width ="15%" style="text-align: center; vertical-align: middle;">Nama Perusahaan</th>
                                <th width ="25%" style="text-align: center; vertical-align: middle;">Alamat Perusahaan</th>
                                <th width ="8%" style="text-align: center; vertical-align: middle;">No. Telepon Perusahaan</th>
                                <th width ="10%" style="text-align: center; vertical-align: middle;">Nama Pemilik Perusahaan</th>
                                <th width="10%" style="text-align: center; vertical-align: middle;">Email</th>
                                <th width="10%" style="text-align: center; vertical-align: middle;">No Izin Penyenggara Angkutan</th>
                                <th width="10%" style="text-align: center; vertical-align: middle;">Status SMKPAU</th>
                                <th width="10%x" style="text-align: center; vertical-align: middle;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($models as $item)
                                <tr>
                                    <td style="text-align: center; vertical-align: top;">{{ $models->firstItem() + $loop->index }}</td>
                                    <td style="text-align: left; vertical-align: top;">{{ $item->nama_perusahaan }}</td>
                                    <td style="text-align: left; vertical-align: top;">{{ $item->alamat_perusahaan }}</td>
                                    <td style="text-align: center; vertical-align: top;">{{ $item->nohp_perusahaan }}</td>
                                    <td style="text-align: left; vertical-align: top;">{{ $item->nama_pemilik_perusahaan }}</td>
                                    <td style="text-align: center; vertical-align: top;">{{ $item->email_perusahaan }}</td>
                                    <td style="text-align: center; vertical-align: top;">{{ $item->no_izin_penyelenggara }}</td>
                                    <td style="text-align: center; vertical-align: top;">{{ $item->status_smkpau_label }}</td>
                                    <td style="text-align: center; vertical-align: top;">
                                        <a href="{{ route($routePrefix . '.show', $item->id) }}" class="btn btn-sm btn-info text-white mt-1"><i class="fas fa-eye"></i></a>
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
                                <td colspan="4">Data Tidak ada</td>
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
