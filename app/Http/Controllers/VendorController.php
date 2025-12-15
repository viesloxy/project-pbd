<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\VendorVu;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (!request()->ajax()) {
            return view('master.vendor.index');
        }
        
        $vendors = VendorVu::query();

        return datatables()->of($vendors)
            ->addIndexColumn()
            ->addColumn('badan_hukum_text', function($row){
                return $row->{"Badan Hukum"}; 
            })
            ->addColumn('status_badge', function($row){
                 return $row->Status === 'A'
                     ? '<span class="badge bg-success">Aktif</span>' 
                     : '<span class="badge bg-danger">Nonaktif</span>';
            })
            ->addColumn('action', function($row){
                $idvendor = $row->{"ID Vendor"}; 

                $csrfToken = csrf_token();
                $editUrl = route('vendor.edit', $idvendor);
                $deleteUrl = route('vendor.destroy', $idvendor);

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
        return view('master.vendor.create');
    }

    public function store(Request $request)
    {
        $request->validate([]);
        Vendor::create($request->all());
        return redirect()->route('vendor.index')->with('success', 'Vendor berhasil ditambahkan.');
    }

    public function edit(Vendor $vendor)
    {
        return view('master.vendor.edit', compact('vendor'));
    }

    public function update(Request $request, Vendor $vendor)
    {
        $request->validate([]);
        $vendor->update($request->all());
        return redirect()->route('vendor.index')->with('success', 'Vendor berhasil diupdate.');
    }

    public function destroy(Vendor $vendor)
    {
        if ($vendor->pengadaan()->count() > 0) {
            return redirect()->route('vendor.index')->with('error', 'Vendor tidak dapat dihapus...');
        }

        $vendor->delete();
        return redirect()->route('vendor.index')->with('success', 'Vendor berhasil dihapus.');
    }
}
