{{-- extend dari file myLayout dan mengirimkan variabel title --}}
@extends('layouts.app', ['title'=>'Data Pendaftaran']); 
@section('content')
    <div class="card">
        <h3 class="card-header">Data Pendaftaran</h3>
        <div class="card-body">
            <div class="row mb-3 mt-3">
                <div class="col-md-6">
                    <a href="/daftar/create" class="btn btn-primary btn-sm">Pendaftaran Pasien</a>
                </div>
            </div>
            <table class="table table-striped text-center">
                <thead>
                    <tr>
                        <th>No  </th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Tanggal Daftar</th>
                        <th>Poli</th>
                        <th class="w-25">Keluhan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($daftar as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->pasien->nama }}</td> 
                        {{-- todo diambil dari tabel pasien karena memakai relasi belongsto --}}
                        <td>{{ $item->pasien->jenis_kelamin }}</td>
                        <td>{{ $item->tanggal_daftar }}</td>
                        <td>{{ $item->poli->nama }}</td>
                        <td class="text-start">{{ $item->keluhan }}</td>
                        <td>
                            <a href="/daftar/{{ $item->id }}/edit" class="btn btn-dark">Edit</a> 
                            <form action="/daftar/{{ $item->id }}" method="POST" class="d-inline">
                                @csrf
                                @method('delete')
                                <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Anda yakin ingin menghapus data ini?')">
                                     Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {{-- pagination (go to AppServiceProvider) --}}
            {!! $daftar -> links() !!}
        </div>
    </div>
@endsection