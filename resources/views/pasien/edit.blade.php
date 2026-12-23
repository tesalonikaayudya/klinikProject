{{-- ! terminal -> composer require --dev laravel-lang/common --}}
{{-- ! terminal -> composer require laracasts/flash --}}

{{-- TODO menambahkan {{ $pasien->id }} di form action, dan method PUT --}}
{{-- TODO menambahkan {{ $pasien->[nama kolom] }} di setiap value input --}}

@extends('layouts.app', ['title'=>'Add Data Pasien']); 
@section('content')
    <div class="card">
        {{-- <img class="card-img-top" src="holder.js/100px180/" alt="Title" /> --}}
        <h3 class="card-header">Edit Data Pasien : {{ $pasien->nama }}</h3><br>
        <div class="card-body">
            <form action="/pasien/{{ $pasien->id }}" method="POST" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="form-group mb-3">
                    <label for="no_pasien">Nomor Pasien</label><br>
                    <input type="text" name="no_pasien" id="no_pasien" class="form-control @error('nama') is-invalid @enderror"
                     value="{{ old('no_pasien') ?? $pasien->no_pasien }}"/>
                    <span class="text-danger">{{ $errors->first('no_pasien') }}</span>
                </div>
                <div class="form-group mb-3">
                    <label for="nama">Nama Pasien</label><br>
                    <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror"
                    value="{{ old('nama') ?? $pasien->nama }}"/>
                </div>
                <div class="form-group mb-3">
                    <label for="umur">Umur</label><br>
                    <input type="number" name="umur" id="umur" class="form-control @error('nama') is-invalid @enderror"
                     value="{{ old('umur') ?? $pasien->umur}}"/>
                    <span class="text-danger">{{ $errors->first('umur') }}</span>
                </div>
                {{-- @error('nama')
                <div class="alert alert-danger mt-2">
                    {{ $message }}
                </div>
                @enderror --}}
                <span class="text-danger">{{ $errors->first('nama') }}</span>
                <div class="mb-3">
                    <label for="jenis_kelamin">Jenis Kelamin</label><br>
                    <div class="form-check form-check-inline">
                        <input
                            class="form-check-input"
                            type="radio"
                            name="jenis_kelamin"
                            id="perempuan"
                            value='perempuan'
                            {{ old('jenis_kelamin') ?? $pasien->jenis_kelamin === 'perempuan' ? 'checked' : ''}}
                        />
                        <label class="form-check-label" for="">Perempuan</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input
                            class="form-check-input"
                            type="radio"
                            name="jenis_kelamin"
                            id="laki-laki"
                            value='laki-laki'
                            {{ old('jenis_kelamin') ?? $pasien->jenis_kelamin === 'laki-laki' ? 'checked' : ''}}
                        />
                        <label class="form-check-label" for="">Laki-laki</label>
                    </div>
                <span class="text-danger">{{ $errors->first('jenis_kelamin') }}</span>
                </div>
                
                <div class="form-group mb-3">
                    <label for="alamat">Alamat</label><br>
                    <input type="text" name="alamat" id="alamat" class="form-control @error('nama') is-invalid @enderror"
                     value="{{ old('alamat') ?? $pasien->alamat }}"/>
                    <span class="text-danger">{{ $errors->first('alamat') }}</span>
                </div>
                <button type="submit" class="btn btn-primary"> Save </button>
            </form>
        </div>
    </div>
    
@endsection