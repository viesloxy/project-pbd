<?php

namespace App\Http\Controllers;

use App\Models\Satuan;
use App\Models\SatuanVu;
use Illuminate\Http\Request;

class SatuanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (!request()->ajax()) {
            return view('master.satuan.index');
        }
        
        $satuans = SatuanVu::query(); 

        return datatables()->of($satuans)
            ->addIndexColumn()
            ->addColumn('status_badge', function($row){
                return $row->Status == 1 
                    ? '<span class="badge bg-success">Aktif</span>' 
                    : '<span class="badge bg-danger">Nonaktif</span>';
            })
            ->addColumn('action', function($row){
                $idsatuan = $row->{"ID Satuan"}; 

                $csrfToken = csrf_token();
                $editUrl = route('satuan.edit', $idsatuan);
                $deleteUrl = route('satuan.destroy', $idsatuan);
                
                $btn = '<a href="'.$editUrl.'" class="btn btn-sm btn-primary me-1"><i class="fas fa-edit"></i> Edit</a>';
                $btn .= '<form action="'.$deleteUrl.'" method="POST" style="display:inline;" onsubmit="return confirm(\'Yakin hapus data ini?\')">
                            <input type="hidden" name="_token" value="'.$csrfToken.'">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Hapus</button>
                        </form>';
                return $btn;
            })
            ->rawColumns(['status_badge', 'action'])
            ->make(true);
    }

    public function create()
    {
        return view('master.satuan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_satuan' => 'required|string|max:45|unique:satuan,nama_satuan',
            'status' => 'required|integer|in:0,1'
        ], [
            'nama_satuan.required' => 'Nama satuan harus diisi.',
            'nama_satuan.unique' => 'Nama satuan sudah ada.',
            'status.required' => 'Status harus dipilih.'
        ]);

        Satuan::create($request->all());

        return redirect()->route('satuan.index')
            ->with('success', 'Satuan berhasil ditambahkan.');
    }

    public function edit(Satuan $satuan)
    {
        return view('master.satuan.edit', compact('satuan'));
    }

    public function update(Request $request, Satuan $satuan)
    {
        $request->validate([
            'nama_satuan' => 'required|string|max:45|unique:satuan,nama_satuan,'.$satuan->idsatuan.',idsatuan',
            'status' => 'required|integer|in:0,1'
        ], [
            'nama_satuan.required' => 'Nama satuan harus diisi.',
            'nama_satuan.unique' => 'Nama satuan sudah ada.',
            'status.required' => 'Status harus dipilih.'
        ]);

        $satuan->update($request->all());

        return redirect()->route('satuan.index')
            ->with('success', 'Satuan berhasil diupdate.');
    }

    public function destroy(Satuan $satuan)
    {
        if ($satuan->barang()->count() > 0) {
            return redirect()->route('satuan.index')
                ->with('error', 'Satuan tidak dapat dihapus karena masih digunakan oleh barang.');
        }

        $satuan->delete();

        return redirect()->route('satuan.index')
            ->with('success', 'Satuan berhasil dihapus.');
    }
}
