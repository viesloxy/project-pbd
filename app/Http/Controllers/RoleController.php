<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $roles = Role::query(); 
            
            return datatables()->of($roles)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<a href="'.route('role.edit', $row->idrole).'" class="btn btn-sm btn-primary me-1">
                                <i class="fas fa-edit"></i> Edit
                            </a> ';
                    
                    $btn .= '<form action="'.route('role.destroy', $row->idrole).'" method="POST" style="display:inline;" onsubmit="return confirm(\'PERINGATAN: Menghapus role dapat menyebabkan error pada user terkait. Yakin hapus data ini?\')">
                                <input type="hidden" name="_token" value="' . csrf_token() . '">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>';
                    
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        return view('master.role.index');
    }

    public function create()
    {
        return view('master.role.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_role' => 'required|string|max:100|unique:role,nama_role'
        ],[
            'nama_role.required' => 'Nama Role harus diisi.',
            'nama_role.unique' => 'Nama Role ini sudah ada.',
        ]);

        Role::create($request->all());

        return redirect()->route('role.index')
            ->with('success', 'Role baru berhasil ditambahkan.');
    }

    public function edit(Role $role)
    {
        return view('master.role.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'nama_role' => 'required|string|max:100|unique:role,nama_role,'.$role->idrole.',idrole'
        ],[
            'nama_role.required' => 'Nama Role harus diisi.',
            'nama_role.unique' => 'Nama Role ini sudah ada.',
        ]);

        $role->update($request->all());

        return redirect()->route('role.index')
            ->with('success', 'Role berhasil diupdate.');
    }

    public function destroy(Role $role)
    {
        if ($role->users()->count() > 0) {
            return redirect()->route('role.index')
                ->with('error', 'Role tidak dapat dihapus karena masih digunakan oleh user.');
        }

        $role->delete();

        return redirect()->route('role.index')
            ->with('success', 'Role berhasil dihapus.');
    }
}
