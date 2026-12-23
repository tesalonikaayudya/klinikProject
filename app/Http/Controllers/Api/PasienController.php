<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pasien;
use Illuminate\Validation\Rule;
use App\Http\Resources\PasienResource;

class PasienController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');  // Menambahkan middleware autentikasi
    }
    
    public function index()
    {
        $pasien = Pasien::latest()->paginate(10);  
        return new PasienResource(true, 'List Data Pasien', $pasien);
    }

    public function store(Request $request)
    {
        $requestData = $request->validate([
            'nama'          => 'required|min:3',
            'no_pasien'     => 'required|min:5',
            'umur'          => 'required',
            'alamat'        => 'nullable',
            'jenis_kelamin' => 'required',
        ]);
    
        $pasien = Pasien::create($requestData);
    
        return new PasienResource(true, 'Data Pasien Berhasil Ditambahkan', $pasien);
    }

    public function show(string $id)
    {
        $pasien = Pasien::findOrFail($id);   
        return new PasienResource(true, 'Detail Data Pasien', $pasien);
    }

    public function edit(string $id)
    {
        $pasien = Pasien::findOrFail($id);
        return new PasienResource(true, 'Data Pasien Berhasil di Edit', $pasien);
    }


    public function update(Request $request, string $id)
    {
        $pasien = Pasien::findOrFail($id);

        $requestData = $request->validate([
            'nama' => [
                'required',
                Rule::unique('pasiens')->ignore($pasien->id),
            ],
            'no_pasien'     => 'required|min:5',
            'umur'          => 'required',
            'alamat'        => 'nullable',
            'jenis_kelamin' => 'required',
        ]);

        $pasien->update($requestData);
        $data['pasien'] = Pasien::create($requestData);
        return new PasienResource(true, 'Data Pasien Berhasil di Update', $pasien);
    }

    public function destroy(string $id)
    {
        $pasien = Pasien::findOrFail($id);

        if ($pasien->daftar()->count() >= 1) {
            return new PasienResource(false, 'Data Tidak Bisa di Hapus!', null);
        }

        $pasien->delete();

        return new PasienResource(true, 'Data Berhasil Dihapus!', null);
    }
}
