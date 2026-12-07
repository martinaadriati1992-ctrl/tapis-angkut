@extends('layouts.app_niceadmin')

@section('content')
    <div class="col-12">
        <div class="card">
            <div class="card-header">{{ $title }}</div>
            <div class="card-body pt-3">
            
                {!! Form::model($model, ['route' => $route, 'method' => $method]) !!}
                    <div class="form-group">
                        <label for="nama_perusahaan" class="mb-2">Nama Perusahaan</label>
                        {!! Form::text('nama_perusahaan', null, ['class' => 'form-control', 'autofocus', 'required']) !!}
                        <span class="text-danger">{{ $errors->first('nama_perusahaan') }}</span>
                    </div>
                    <div class="form-group mt-3">
                        <label for="alamat_perusahaan" class="mb-2">Alamat Perusahaan</label>
                        {!! Form::text('alamat_perusahaan', null, ['class' => 'form-control']) !!}
                        <span class="text-danger">{{ $errors->first('alamat_perusahaan') }}</span>
                    </div>
                    <div class="form-group mt-3">
                        <label for="nama_pemilik_perusahaan" class="mb-2">Pemilik Perusahaan</label>
                        {!! Form::text('nama_pemilik_perusahaan', null, ['class' => 'form-control']) !!}
                        <span class="text-danger">{{ $errors->first('nama_pemilik_perusahaan') }}</span>
                    </div>
                    <div class="form-group mt-3">
                        <label for="nohp_perusahaan" class="mb-2">No. Telepon Perusahaan</label>
                        {!! Form::text('nohp_perusahaan', null, ['class' => 'form-control']) !!}
                        <span class="text-danger">{{ $errors->first('nohp_perusahaan') }}</span>
                    </div>
                    <div class="form-group mt-3">
                        <label for="email_perusahaan" class="mb-2">Email Perusahaan</label>
                        {!! Form::email('email_perusahaan', null, ['class' => 'form-control']) !!}
                        <span class="text-danger">{{ $errors->first('email_perusahaan') }}</span>
                    </div>
                    <div class="form-group mt-3">
                        <label for="no_izin_penyelenggara" class="mb-2">No Izin Penyelenggaraan Angkutan</label>
                        {!! Form::text('no_izin_penyelenggara', null, ['class' => 'form-control']) !!}
                        <span class="text-danger">{{ $errors->first('no_izin_penyelenggara') }}</span>
                    </div>
                    <div class="form-group mt-3">
                        <label for="status_smkpau_lulus" class="mb-2">Status SMKPAU</label>
                        <div class="d-flex flex-row flex-wrap gap-3">
                            <div class="form-check form-check-inline">
                                <input type="radio" name="status_smkpau_perusahaan" value="0" id="status_smkpau_lulus" class="form-check-input" {{ old('status_smkpau_perusahaan', $model->getRawOriginal('status_smkpau_perusahaan')) == '0' ? 'checked' : '' }}>
                                <label class="form-check-label" for="status_smkpau_lulus">Lulus</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input type="radio" name="status_smkpau_perusahaan" value="2" id="status_smkpau_perbaikan" class="form-check-input" {{ old('status_smkpau_perusahaan', $model->getRawOriginal('status_smkpau_perusahaan')) == '2' ? 'checked' : '' }}>
                                <label class="form-check-label" for="status_smkpau_perbaikan">Perbaikan</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input type="radio" name="status_smkpau_perusahaan" value="4" id="status_smkpau_belum_mengajukan" class="form-check-input" {{ old('status_smkpau_perusahaan', $model->getRawOriginal('status_smkpau_perusahaan')) == '4' ? 'checked' : '' }}>
                                <label class="form-check-label" for="status_smkpau_belum_mengajukan">Belum Mengajukan</label>
                            </div>
                        </div>
                        <span class="text-danger">{{ $errors->first('status_smkpau_perusahaan') }}</span>
                    </div>
                    {!! Form::submit($button, ['class' => 'btn btn-primary mt-3']) !!}
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
@endsection
