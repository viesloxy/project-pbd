<?php
// File: app/Http/Controllers/BarangController.php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Satuan;
use App\Models\BarangVu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BarangController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!request()->ajax()) {
            return view('master.barang.index');
        }

        // ====================================================================
        $barangs = BarangVu::query();
        // ====================================================================

        return datatables()->of($barangs)
            ->addIndexColumn()
            ->addColumn('harga_format', function($row){
                return 'Rp ' . number_format($row->harga ?? 0, 0, ',', '.');
            })
            ->addColumn('jenis_text', function($row){
                return $row->jenis === 'D' ? 'Dijual' : 'Lainnya';
            })
            ->addColumn('status_badge', function($row){
                $checked = $row->status == 1 ? 'checked' : '';
                return '
                    <div class="form-check form-switch">
                        <input class="form-check-input status-toggle" type="checkbox" 
                               role="switch" data-id="'.$row->idbarang.'" '.$checked.'>
                        <span class="status-text-'.$row->idbarang.'">'.
                            ($row->status == 1 ? 'Tersedia' : 'Nonaktif').
                        '</span>
                    </div>';
            })
            ->addColumn('stok_badge', function($row){
                $stok = $row->stok ?? 0;
                if ($stok < 10) {
                    return '<span class="badge bg-danger">'.$stok.'</span>';
                } elseif ($stok < 50) {
                    return '<span class="badge bg-warning text-dark">'.$stok.'</span>';
                } else {
                    return '<span class="badge bg-success">'.$stok.'</span>';
                }
            })
            ->addColumn('action', function($row){
                $csrfToken = csrf_token();
                $editUrl = route('barang.edit', $row->idbarang);
                $deleteUrl = route('barang.destroy', $row->idbarang);
                
                $btn = '<a href="'.$editUrl.'" class="btn btn-sm btn-primary me-1"><i class="fas fa-edit"></i> Edit</a>';
                $btn .= '<form action="'.$deleteUrl.'" method="POST" style="display:inline;" onsubmit="return confirm(\'Yakin hapus data ini?\')">
                             <input type="hidden" name="_token" value="'.$csrfToken.'">
                             <input type="hidden" name="_method" value="DELETE">
                             <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Hapus</button>
                           </form>';
                return $btn;
            })
            ->rawColumns(['status_badge', 'stok_badge', 'action'])
            ->make(true);
    }

    public function toggleStatus(Request $request, Barang $barang)
    {
        try {
            $newStatus = 1 - $barang->status; // Balik status (1 -> 0, 0 -> 1)
            $barang->update(['status' => $newStatus]);
            
            $newStatusText = $newStatus == 1 ? 'Tersedia' : 'Nonaktif';
            
            return response()->json([
                'success' => true, 
                'message' => 'Status barang berhasil diupdate.',
                'new_status_text' => $newStatusText
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Gagal mengupdate status: ' . $e->getMessage()
            ], 500);
        }
    }

    public function create()
    {
        // 'satuan_aktif_vu
        $satuans = Satuan::aktif()->get(); 
        return view('master.barang.create', compact('satuans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:D,L',
            'nama' => 'required|string|max:45|unique:barang,nama',
            'idsatuan' => 'required|exists:satuan,idsatuan',
            'status' => 'required|integer|in:0,1',
            'harga' => 'required|integer|min:0'
        ]);

        Barang::create($request->all());

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        $satuans = Satuan::aktif()->get();
        return view('master.barang.edit', compact('barang', 'satuans'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'jenis' => 'required|in:D,L',
            'nama' => [
                'required', 'string', 'max:45',
                Rule::unique('barang', 'nama')->ignore($barang->idbarang, 'idbarang')
            ],
            'idsatuan' => 'required|exists:satuan,idsatuan',
            'status' => 'required|integer|in:0,1',
            'harga' => 'required|integer|min:0'
        ]);

        $barang->update($request->all());

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diupdate.');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->detailPengadaan()->count() > 0 || 
            $barang->detailPenjualan()->count() > 0 ||
            $barang->kartuStok()->count() > 0) { 
            
            return redirect()->route('barang.index')
                ->with('error', 'Barang tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}