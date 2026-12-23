{{-- extend dari file myLayout dan mengirimkan variabel title --}}
@extends('layouts.app', ['title'=>'Data Poli']); 
@section('content')
    <div class="card">
        <h3 class="card-header">Data Poli</h3>
        <div class="card-body">
            <div class="row mb-3 mt-3">
                <div class="col-md-6">
                    <a href="/poli/create" class="btn btn-primary btn-sm">Tambah Data Poli</a>
                </div>
            </div>
            <table class="table table-striped text-center">
                <thead>
                    <tr>
                        <th>No  </th>
                        <th>Nama Poli</th>
                        <th>Biaya</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($poli as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->biaya }}</td>
                        <td class="text-start">{{ $item->keterangan }}</td>
                        <td>
                            <a href="/poli/{{ $item->id }}/edit" class="btn btn-dark">Edit</a> 
                            <form action="/poli/{{ $item->id }}" method="POST" class="d-inline">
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
            {!! $poli -> links() !!}
        </div>
    </div>
@endsection