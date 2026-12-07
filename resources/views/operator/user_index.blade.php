@extends('layouts.app_niceadmin')

@section('content')
    <div class="col-12">
        <div class="card">
            <div class="card-header">{{ $title }}</div>

            <div class="card-body pt-3">
            <a href="{{ route($routePrefix . '.create') }}" class="btn btn-primary btn-md mb-3">Tambah Data</a>
               <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th width="3%" style="text-align: center;">No</th>
                                <th width="15%" style="text-align: center;">Nama</th>
                                <th width="5%" style="text-align: center;">No. HP</th>
                                <th width="7%" style="text-align: center;">Email</th>
                                <th width="5%" style="text-align: center;">Akses</th>
                                <th width="5%" style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($models as $item)
                                <tr>
                                    <td style="text-align: center;">{{ $models->firstItem() + $loop->index }}</td>
                                    <td style="text-align: justify;">{{ $item->name }}</td>
                                    <td style="text-align: center;">{{ $item->nohp }}</td>
                                    <td style="text-align: center;">{{ $item->email }}</td>
                                    <td style="text-align: center;">{{ $item->akses === 'operator' ? 'Penguji' : $item->akses }}</td>
                                    <td style="text-align: center;">
                                        <a href="{{ route('user.edit', $item->id) }}" class="btn btn-sm btn-warning text-white"><i class="fas fa-edit"></i></a>
                                        <form action="{{ route('user.destroy', $item->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"><i class="fas fa-trash"></i></button>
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
