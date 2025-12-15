<?php

namespace App\Http\Controllers;

use App\Models\MarginPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MarginPenjualanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (!request()->ajax()) {
            return view('master.margin.index');
        }

        $margins = MarginPenjualan::with('user')->select('margin_penjualan.*');
        
        return datatables()->of($margins)
            ->addIndexColumn()
            ->addColumn('persen_format', function($row){
                return number_format($row->persen, 2) . '%';
            })
            ->addColumn('user_name', function($row){
                return $row->user->username ?? '-';
            })
            ->addColumn('created_at_formatted', function($row){
                return $row->created_at ? $row->created_at->format('d/m/Y H:i') : '-';
            })
            ->addColumn('status_badge', function($row){
                return $row->status == 1 
                    ? '<span class="badge bg-success">Aktif</span>' 
                    : '<span class="badge bg-danger">Nonaktif</span>';
            })
            ->addColumn('action', function($row){
                $csrfToken = csrf_token();
                $editUrl = route('margin.edit', $row->idmargin_penjualan);
                $deleteUrl = route('margin.destroy', $row->idmargin_penjualan);
                
                $btn = '<a href="'.$editUrl.'" class="btn btn-sm btn-primary me-1"><i class="fas fa-edit"></i> Edit</a>';
                
                if (!$row->isUsed()) {
                    $btn .= '<form action="'.$deleteUrl.'" method="POST" style="display:inline;" onsubmit="return confirm(\'Yakin hapus data ini?\')">
                                <input type="hidden" name="_token" value="'.$csrfToken.'">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Hapus</button>
                             </form>';
                } else {
                    $btn .= '<button class="btn btn-sm btn-secondary" disabled title="Margin ini sedang digunakan"><i class="fas fa-trash"></i> Hapus</button>';
                }
                return $btn;
            })
            ->rawColumns(['status_badge', 'action'])
            ->make(true);
    }

    public function create()
    {
        return view('master.margin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'persen' => 'required|numeric|min:0|max:100',
            'status' => 'required|integer|in:0,1'
        ], [
            'persen.required' => 'Persen margin harus diisi',
            'persen.numeric' => 'Persen margin harus berupa angka',
            'persen.min' => 'Persen margin minimal 0',
            'persen.max' => 'Persen margin maksimal 100',
            'status.required' => 'Status harus dipilih'
        ]);

        $data = $request->all();
        $data['iduser'] = Auth::id();

        $margin = MarginPenjualan::create($data);

        if ($request->status == 1) {
            DB::statement('CALL sp_set_margin_aktif(?)', [$margin->idmargin_penjualan]);
        }

        return redirect()->route('margin.index')
            ->with('success', 'Margin Penjualan berhasil ditambahkan.');
    }

    public function edit(MarginPenjualan $margin)
    {
        return view('master.margin.edit', compact('margin'));
    }

    public function update(Request $request, MarginPenjualan $margin)
    {
        $request->validate([
            'persen' => 'required|numeric|min:0|max:100',
            'status' => 'required|integer|in:0,1'
        ], [
            'persen.required' => 'Persen margin harus diisi',
            'persen.numeric' => 'Persen margin harus berupa angka',
            'persen.min' => 'Persen margin minimal 0',
            'persen.max' => 'Persen margin maksimal 100',
            'status.required' => 'Status harus dipilih'
        ]);

        $data = $request->all();
        $data['iduser'] = Auth::id();

        $margin->update($data);

        if ($request->status == 1) {
            DB::statement('CALL sp_set_margin_aktif(?)', [$margin->idmargin_penjualan]);
        }

        return redirect()->route('margin.index')
            ->with('success', 'Margin Penjualan berhasil diupdate.');
    }

    public function destroy(MarginPenjualan $margin)
    {
        if ($margin->penjualan()->count() > 0) {
            return redirect()->route('margin.index')
                ->with('error', 'Margin tidak dapat dihapus karena sudah digunakan dalam transaksi penjualan.');
        }

        if ($margin->status == 1) {
            if (MarginPenjualan::count() == 1) {
                return redirect()->route('margin.index')
                    ->with('error', 'Tidak dapat menghapus satu-satunya margin yang aktif.');
            }
        }

        $margin->delete();

        return redirect()->route('margin.index')
            ->with('success', 'Margin Penjualan berhasil dihapus.');
    }
}
