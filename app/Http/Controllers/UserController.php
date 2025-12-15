<?php
// File: app/Http/Controllers/UserController.php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->isSuperAdmin()) {
                return redirect()->route('dashboard')
                    ->with('error', 'Akses ditolak. Hanya Super Administrator yang dapat mengelola data user.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        if (!request()->ajax()) {
            return view('master.user.index');
        }

        $users = User::with('role')->select('user.*');
            
        return datatables()->of($users)
            ->addIndexColumn()
            ->addColumn('role_name', function($row){
                return $row->role->nama_role ?? '<span class="badge bg-secondary">-</span>';
            })
            ->addColumn('status_badge', function($row){
                if ($row->iduser == Auth::id()) {
                    return '<span class="badge bg-info">Current User</span>';
                }
                return '<span class="badge bg-success">Active</span>';
            })
            ->addColumn('action', function($row){
                $csrfToken = csrf_token();
                $editUrl = route('user.edit', $row->iduser);
                $deleteUrl = route('user.destroy', $row->iduser);

                $btn = '<a href="'.$editUrl.'" class="btn btn-sm btn-primary me-1"><i class="fas fa-edit"></i> Edit</a>';
                
                if (Auth::id() != $row->iduser) {
                    $btn .= '<form action="'.$deleteUrl.'" method="POST" style="display:inline;" onsubmit="return confirm(\'Yakin hapus user ini?\')">
                                <input type="hidden" name="_token" value="'.$csrfToken.'">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Hapus</button>
                            </form>';
                }
                return $btn;
            })
            ->rawColumns(['status_badge', 'action', 'role_name'])
            ->make(true);
    }

    public function create()
    {
        $roles = Role::all();
        return view('master.user.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:45|unique:user,username',
            'password' => 'required|string|min:6',
            'idrole' => 'required|exists:role,idrole'
        ], [
            'username.required' => 'Username harus diisi.',
            'username.unique' => 'Username sudah digunakan, pilih yang lain.',
            'username.max' => 'Username maksimal 45 karakter.',
            'password.required' => 'Password harus diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'idrole.required' => 'Role harus dipilih.',
            'idrole.exists' => 'Role tidak valid.'
        ]);

        $data = $request->all();
        User::create($data);

        return redirect()->route('user.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user) // <-- Ganti $id
    {
        $roles = Role::all();
        return view('master.user.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user) // <-- Ganti $id
    {
        $request->validate([
            'username' => [
                'required', 'string', 'max:45',
                Rule::unique('user', 'username')->ignore($user->iduser, 'iduser')
            ],
            'password' => 'nullable|string|min:6',
            'idrole' => 'required|exists:role,idrole'
        ], [
            // ... (pesan error Anda sudah bagus) ...
        ]);

        $data = $request->only(['username', 'idrole']);
        
        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $user->update($data);

        return redirect()->route('user.index')
            ->with('success', 'User berhasil diupdate.');
    }

    public function destroy(User $user)
    {
        if (Auth::id() == $user->iduser) {
            return redirect()->route('user.index')
                ->with('error', 'Tidak dapat menghapus user yang sedang Anda gunakan.');
        }

        // Cek relasi
        if ($user->marginPenjualan()->count() > 0) {
            return redirect()->route('user.index')
                ->with('error', 'User tidak dapat dihapus karena memiliki data margin penjualan.');
        }

        $user->delete();

        return redirect()->route('user.index')
            ->with('success', 'User berhasil dihapus.');
    }

}