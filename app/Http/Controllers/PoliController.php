<?php

namespace App\Http\Controllers;
use App\Models\Poli;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

class PoliController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['poli'] = Poli::latest()->paginate(10);
        return view('poli.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('poli.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $requestData = $request->validate([
            'nama'          => 'required|min:3',
            'biaya'         => 'required|min:1',
            'keteraangan'   => 'nullable',
        ]);

        $poli = new Poli();
        $poli->fill($requestData);
        $poli->save();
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
        $data['poli'] = Poli::findOrFail($id);
        return view('poli.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $requestData = $request->validate([
            'nama' => [
                'required',
                Rule::unique('polis')->ignore($id),
            ],
            'biaya' => 'required|min:5',
            'keterangan' => 'required',
        ]);
        
        $poli = Poli::findOrFail($id); // Finding data based on ID
        $poli->fill($requestData);
        $poli->save();
        // flash('Data Berhasil Disimpan!')->success();
        // return back();
        return redirect('/poli')->with('pesan', 'Data Berhasil Di Update!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $poli = Poli::findOrfail($id);
        // if($poli->daftar->count()>= 1){
        //     return back()->with('danger', 'Data Tidak Bisa di Hapus!');
        // }
        $poli->delete();
        return back()->with('pesan', 'Data Berhasil DI Hapus!');    }
}
