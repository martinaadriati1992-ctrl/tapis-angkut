@extends('layouts.app_niceadmin')

@section('js')
    <script>
        $(document).ready(function () {
            $("#pemeriksaan-import-toggle").on("click", function () {
                $("#pemeriksaan-import-panel").toggle();
                $(this).attr("aria-expanded", $("#pemeriksaan-import-panel").is(":visible"));
            });
        });
    </script>
@endsection

@section('content')
    <style>
        #pemeriksaan-import-panel {
            display: none;
        }

        .examination-table th,
        .examination-table td {
            overflow-wrap: anywhere;
        }

        @media (max-width: 767.98px) {
            .index-actions .input-group,
            .import-actions .input-group {
                max-width: 100% !important;
                width: 100%;
            }

            .import-actions .input-group {
                flex-wrap: wrap;
            }

            .import-actions .form-control {
                min-width: 0;
                flex: 1 1 100%;
            }
        }
    </style>

    <div class="col-12">
        <div class="card">
            <div class="card-header">{{ $title }}</div>
            <div class="card-body pt-3">
                {!! Form::open(['route' => $routePrefix . '.index', 'method' => 'GET']) !!}
                    <div class="index-actions d-flex flex-wrap align-items-center gap-3 mb-3">
                        <a href="{{ route($routePrefix . '.create') }}" class="btn btn-primary btn-md flex-shrink-0">Tambah Data</a>
                        <button type="button" class="btn btn-success btn-md flex-shrink-0" id="pemeriksaan-import-toggle" aria-controls="pemeriksaan-import-panel" aria-expanded="false">Import dari File Excel</button>
                        <div class="input-group" style="max-width: 650px;">
                            <input name="q" type="text" class="form-control" value="{{ request('q') }}" placeholder="Cari berdasarkan Plat Nomor Kendaraan.." aria-label="Cari plat nomor kendaraan">
                            <button class="btn btn-outline-primary btn-md" type="submit" aria-label="Cari"><i class="fas fa-search"></i></button>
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

                <div id="pemeriksaan-import-panel" class="mt-3">
                    <div class="alert alert-info" role="alert">
                        Isi data pada template tanpa mengubah urutan atau nama kolom.                        
                    </div>
                    {!! Form::open(['route' => 'pemeriksaanimport.store', 'method' => 'POST', 'files' => true]) !!}
                        <div class="import-actions d-flex flex-wrap justify-content-start align-items-center gap-3 mb-3">
                            <div class="input-group" style="max-width: 985px;">
                                <input name="template" type="file" class="form-control" id="inputGroupFile04" accept=".xlsx,.xls" required aria-describedby="inpuGrupFileAddon04" aria-label="Upload Template">
                                <button class="btn btn-outline-success btn-md" type="submit" id="inpuGrupFileAddon04">Upload</button>&nbsp;
                                <a href="{{ asset('6. Pemeriksaan_Template_PlatNomor.xlsx') }}?v={{ filemtime(public_path('6. Pemeriksaan_Template_PlatNomor.xlsx')) }}" class="btn btn-success btn-md flex-shrink-0" target="_blank"><i class="fas fa-download"></i> &nbsp;Download Template Excel</a>
                            </div>
                        </div>
                    {!! Form::close() !!}
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped examination-table">
                        <thead>
                            <tr>
                                <th class="text-center align-middle">No</th>
                                <th class="text-center align-middle">Nama Pengemudi</th>
                                <th class="text-center align-middle">Plat Nomor</th>
                                <th class="text-center align-middle">Perusahaan</th>
                                <th class="text-center align-middle">Kecelakaan</th>
                                <th class="text-center align-middle">Status Penutupan</th>
                                <th class="text-center align-middle">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($models as $item)
                                @php
                                    $statusPenutupan = \App\Support\StatusResiko::labelDariSkorPenutupan($item->status_penutupan);
                                @endphp
                                <tr>
                                    <td class="text-center align-middle">{{ $models->firstItem() + $loop->index }}</td>
                                    <td class="-text-left align-middle;">{{ optional($item->pengemudi)->nama_pengemudi ?? '-' }}</td>
                                    <td class="text-center align-middle;">{{ optional($item->kendaraan)->plat_nomor ?? '-' }}</td>
                                    <td class="text-center align-middle;">{{ optional($item->perusahaan)->nama_perusahaan ?? '-' }}</td>
                                    <td class="text-center align-middle;">{{ optional($item->kecelakaan)->lokasi ?? '-' }}</td>
                                    <td class="text-center align-top fw-bold text-uppercase">{{ $statusPenutupan }}</td>
                                    <td class="text-center align-middle">
                                        <a href="{{ route($routePrefix . '.show', $item->id) }}" class="btn btn-sm btn-info text-white mt-1" aria-label="Lihat"><i class="fas fa-eye"></i></a>
                                        <a href="{{ route($routePrefix . '.edit', $item->id) }}" class="btn btn-sm btn-warning text-white mt-1" aria-label="Ubah"><i class="fas fa-edit"></i></a>
                                        <form action="{{ route($routePrefix . '.destroy', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger mt-1" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" aria-label="Hapus"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">Data tidak ada</td>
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
