{{-- extend dari file myLayout dan mengirimkan variabel title --}}
@extends('layouts.app', ['title'=>'Data Pasien']); 
@section('content')
    <div class="card">
        <h3 class="card-header">Data Pasien</h3>
        <div class="card-body">
            <div class="row mb-3 mt-3">
                <div class="col-md-6">
                    <a href="/pasien/create" class="btn btn-primary btn-sm">Add Pasien</a>
                </div>
            </div>
            <table class="table table-striped text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No Pasien</th>
                        <th>Nama</th>
                        <th>Umur</th>
                        <th>Jenis Kelamin</th>
                        <th>Update</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pasien as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->no_pasien }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->umur }}</td>
                        <td>{{ $item->jenis_kelamin }}</td>
                        <td>{{ $item->created_at }}</td>
                        <td>
                            <a href="/pasien/{{ $item->id }}/edit" class="btn btn-dark">Edit</a> 
                            <form action="/pasien/{{ $item->id }}" method="POST" class="d-inline">
                                @csrf
                                @method('delete')
                                <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Anda yakin ingin menghapus data ini?')">
                                     Delete
                                </button>
                            </form>
                        </td>
                        {{-- <a href="/pasien/{{ $item->id }}/hapus" class="btn btn-danger">Delete</a> --}}
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {{-- pagination (go to AppServiceProvider) --}}
            {!! $pasien -> links() !!}
        </div>
    </div>
@endsection