<?php

namespace App\Http\Controllers;


use App\Models\Daftar;
use App\Models\Poli;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use App\Http\Controllers\PoliController;
use App\Models\Pasien;
use GuzzleHttp\Client;

class DaftarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['daftar'] = Daftar::with('pasien', 'poli')->latest()->paginate(5);
        return view('daftar.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //membuat data list pasien (hanya nama dan id) dari models Pasien
        $data['listPasien'] = Pasien::orderBy('nama', 'asc')->get();
        $data['listPoli'] = Poli::orderBy('nama', 'asc')->get();
        
        return view('daftar.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $requestData = $request->validate([
            'tanggal_daftar'=> 'required',
            'pasien_id'     => 'required',
            'poli'          => 'required',
            'keluhan'       => 'required',
        ]);

        $model = new Daftar();
        $model->fill($requestData);
        $model->save();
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
        $data['daftar'] = Daftar::findOrFail($id);
        return view('daftar.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
