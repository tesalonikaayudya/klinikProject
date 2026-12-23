<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use Illuminate\Validation\Rule;
use App\Http\Resources\RoleResource;

class RoleController extends Controller
{
    public function index()
    {
        $role = Role::latest()->paginate(10);  
        return new RoleResource(true, 'List Data Role', $role);
    }

    // public function store(Request $request)
    // {
    //     $requestData = $request->validate([
    //         'nama'          => 'required|min:3',
    //         'no_Role'     => 'required|min:5',
    //         'umur'          => 'required',
    //         'alamat'        => 'nullable',
    //         'jenis_kelamin' => 'required',
    //     ]);
    
    //     $Role = Role::create($requestData);
    
    //     return new RoleResource(true, 'Data Role Berhasil Ditambahkan', $Role);
    // }

    // public function show(string $id)
    // {
    //     $Role = Role::findOrFail($id);   
    //     return new RoleResource(true, 'Detail Data Role', $Role);
    // }

    // public function edit(string $id)
    // {
    //     $Role = Role::findOrFail($id);
    //     return new RoleResource(true, 'Data Role Berhasil di Edit', $Role);
    // }


    // public function update(Request $request, string $id)
    // {
    //     $Role = Role::findOrFail($id);

    //     $requestData = $request->validate([
    //         'nama' => [
    //             'required',
    //             Rule::unique('Roles')->ignore($Role->id),
    //         ],
    //         'no_Role'     => 'required|min:5',
    //         'umur'          => 'required',
    //         'alamat'        => 'nullable',
    //         'jenis_kelamin' => 'required',
    //     ]);

    //     $Role->update($requestData);
    //     $data['Role'] = Role::create($requestData);
    //     return new RoleResource(true, 'Data Role Berhasil di Update', $Role);
    // }

    // public function destroy(string $id)
    // {
    //     $Role = Role::findOrFail($id);

    //     if ($Role->daftar()->count() >= 1) {
    //         return new RoleResource(false, 'Data Tidak Bisa di Hapus!', null);
    //     }

    //     $Role->delete();

    //     return new RoleResource(true, 'Data Berhasil Dihapus!', null);
    // }
}
