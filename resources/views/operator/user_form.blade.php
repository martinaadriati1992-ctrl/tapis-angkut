@extends('layouts.app_niceadmin')

@section('content')
    <div class="col-12">
        <div class="card">
            <div class="card-header">{{ $title }}</div>

            <div class="card-body pt-3">
                {!! Form::model($model, ['route' => $route, 'method' => $method]) !!}
                    <div class="form-group">
                        <label for="name" class="mb-2">Nama</label>
                        {!! Form::text('name', null, ['class' => 'form-control', 'autofocus']) !!}
                        <span class="text-danger">{{ $errors->first('name') }}</span>
                    </div>
                    <div class="form-group mt-3">
                        <label for="email" class="mb-2">Email</label>
                        {!! Form::text('email', null, ['class' => 'form-control']) !!}
                        <span class="text-danger">{{ $errors->first('email') }}</span>
                    </div>
                    <div class="form-group mt-3">
                        <label for="nohp" class="mb-2">No HP</label>
                        {!! Form::text('nohp', null, ['class' => 'form-control']) !!}
                        <span class="text-danger">{{ $errors->first('nohp') }}</span>
                    </div>
                    <div class="form-group mt-3">
                        <label for="akses " class="mb-2">Hak Akses</label>
                        {!! Form::select(
                            'akses', 
                            [
                                'operator' => 'Penguji', 
                            ], 
                            null, 
                            ['class' => 'form-control']
                        ) !!}
                        <span class="text-danger">{{ $errors->first('akses') }}</span>
                    </div>
                    <div class="form-group mt-3">
                        <label for="password" class="mb-2">Password</label>
                        {!! Form::password('password', ['class' => 'form-control']) !!}
                        <span class="text-danger">{{ $errors->first('password') }}</span>
                    </div>
                    {!! Form::submit($button, ['class' => 'btn btn-primary mt-3']) !!}
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
@endsection
