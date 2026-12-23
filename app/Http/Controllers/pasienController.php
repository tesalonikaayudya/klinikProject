<?php

namespace App\Http\Controllers;
use Illuminate\Validation\Rule; //!for update
use Illuminate\Http\Request;
use App\Models\Pasien;
use GuzzleHttp\Client;


class pasienController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //inisialisasi data pada tabel 'pasien' diambil dari model Pasien
        //serta menambahkan paginate
        $data['pasien'] = Pasien::latest()->paginate(10);  
        
        //return pasien/index dan data yang sudah diambil
        return view('pasien.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pasien.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $requestData = $request->validate([
            'nama'          => 'required|min:3',
            'no_pasien'     => 'required|min:5',
            'umur'          => 'required',
            'alamat'        => 'nullable',
            'jenis_kelamin' => 'required',
        ]);

        $pasien = new Pasien();
        $pasien->fill($requestData);
        $pasien->save();
        // flash('Data Berhasil Disimpan!')->success();
        return back()->with('pesan', 'Data Berhasil Disimpan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['pasien'] = Pasien::findOrFail($id);
        return view('pasien.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $requestData = $request->validate([
            'nama' => [
                'required',
                Rule::unique('pasiens')->ignore($id),
            ],
            'no_pasien' => 'required|min:5',
            'umur' => 'required',
            'alamat' => 'nullable',
            'jenis_kelamin' => 'required',
        ]);
        
        $pasien = Pasien::findOrFail($id); // Finding data based on ID
        $pasien->fill($requestData);
        $pasien->save();
        // flash('Data Berhasil Disimpan!')->success();
        // return back();
        return redirect('/pasien')->with('pesan', 'Data Berhasil Di Update!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pasien = Pasien::findOrfail($id);
        if($pasien->daftar->count()>= 1){
            return back()->with('danger', 'Data Tidak Bisa di Hapus!');
        }
        $pasien->delete();
        return back()->with('pesan', 'Data Berhasil DI Hapus!');
    }
}
