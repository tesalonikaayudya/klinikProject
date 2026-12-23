{{-- ! terminal -> composer require --dev laravel-lang/common untuk ganti bahasa --}}
{{-- ! terminal -> composer require laracasts/flash untuk menambahkan pesan flash--}}



@extends('layouts.app', ['title'=>'Add Data Poli']); 
@section('content')
    <div class="card">
        {{-- <img class="card-img-top" src="holder.js/100px180/" alt="Title" /> --}}
        <h3 class="card-header">Tambah Data Poli</h3><br>
        <div class="card-body">
            <form action="/poli" method="POST">
                @csrf
                <div class="form-group mb-3">
                    <label for="nama">Nama Poli</label><br>
                    <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror"
                     value="{{ old('nama') }}"/>
                    <span class="text-danger">{{ $errors->first('nama') }}</span>
                </div>
                <div class="form-group mb-3">
                    <label for="biaya">Biaya</label><br>
                    <input type="number" name="biaya" id="biaya" class="form-control @error('biaya') is-invalid @enderror"
                    value="{{ old('biaya') }}"/>
                    <span class="text-danger">{{ $errors->first('biaya') }}</span>
                </div>
                <div class="form-group mb-3">
                    <label for="keterangan">Keterangan</label><br>
                    <input type="text" name="keterangan" id="keterangan" class="form-control @error('keterangan') is-invalid @enderror"
                     value="{{ old('keterangan') }}"/>
                    <span class="text-danger">{{ $errors->first('keterangan') }}</span>
                </div>
                <button type="submit" class="btn btn-primary"> Save </button>
            </form>
        </div>
    </div>
    
@endsection