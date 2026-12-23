{{-- ! terminal -> composer require --dev laravel-lang/common untuk ganti bahasa --}}
{{-- ! terminal -> composer require laracasts/flash untuk menambahkan pesan flash--}}

@extends('layouts.app', ['title'=>'Pendaftaran Pasien']); 
@section('content')
    <div class="card">
        {{-- <img class="card-img-top" src="holder.js/100px180/" alt="Title" /> --}}
        <h3 class="card-header">Formulir Pendaftaran Pasien</h3><br>
        <div class="card-body">
            <form action="/daftar" method="POST">
                @csrf
                <div class="form-group mb-3">
                    <label for="tanggal_daftar">Tanggal Daftar</label><br>
                    <input type="date" name="tanggal_daftar" id="tanggal_daftar" class="form-control @error('tanggal_daftar') is-invalid @enderror"
                     value="{{ old('tanggal_daftar') ?? date('Y-m-d') }}"/>
                    <span class="text-danger">{{ $errors->first('tanggal_daftar') }}</span>
                </div>
                <div class="form-group mb-3">
                    <label for="pasien_id">Nama Pasien | <a href="/pasien/create" target="blank" class="nav-link d-inline text-primary">Pasien Baru</a>
                    </label><br>
                    <select name="pasien_id" id="pasien_id" class="form-control">
                        <option value="" selected disabled>- Pilih Pasien -</option>
                        @foreach ($listPasien as $item)
                            <option value="{{ $item->id }}" @selected(old('pasien_id') == $item->id)>
                                {{ $item->nama }}
                            </option>
                        @endforeach
                    </select>
                    <span class="text-danger">{{ $errors->first('pasien_id') }}</span>
                </div>
                <div class="form-group mb-3">
                    <label for="poli_id">Poli Tujuan</label><br>
                    <select name="poli_id" id="poli_id" class="form-control">
                        <option value="" selected disabled>- Pilih Poli Tujuan -</option>
                        @foreach ($listPoli as $itemPoli)
                            <option value="{{ $itemPoli->id }}" @selected(old('poli_id') == $itemPoli->id)>
                                Poli {{ $itemPoli->nama }}
                            </option>
                        @endforeach
                    </select>
                    <span class="text-danger">{{ $errors->first('poli_id') }}</span>
                </div>
                <div class="form-group mb-3">
                    <label for="keluhan">Keluhan</label><br>
                    <input type="text" name="keluhan" id="keluhan" class="form-control @error('keluhan') is-invalid @enderror"
                    <span class="text-danger">{{ $errors->first('keluhan') }}</span>
                </div>
                <button type="submit" class="btn btn-primary"> Save </button>
            </form>
        </div>
    </div>
    
@endsection