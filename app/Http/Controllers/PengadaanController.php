<?php

namespace App\Http\Controllers;

use App\Models\Pengadaan;
use App\Models\DetailPengadaan;
use App\Models\DaftarPengadaanVu;
use App\Models\PengadaanBarangVu;
use App\Models\Vendor;
use App\Models\Barang;
use App\Models\Penerimaan; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; 

class PengadaanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (!request()->ajax()) {
            return view('transaksi.pengadaan.index');
        }

        $pengadaans = DaftarPengadaanVu::query();

        return datatables()->of($pengadaans)
            ->addIndexColumn()
            ->addColumn('idpengadaan_format', function($row){
                return 'PO-' . str_pad($row->{"ID Pengadaan"}, 6, '0', STR_PAD_LEFT);
            })
            ->addColumn('tanggal_pengadaan', function($row){
                return $row->{"Tanggal Pengadaan"} ? $row->{"Tanggal Pengadaan"}->format('d/m/Y H:i') : '-';
            })
            ->addColumn('total_nilai_format', function($row){
                return 'Rp ' . number_format($row->{"Total Nilai"}, 0, ',', '.');
            })
            ->addColumn('status_badge', function($row){
                return $row->status_badge;
            })
            ->addColumn('action', function($row){
                $csrfToken = csrf_token();
                $idPengadaan = $row->{"ID Pengadaan"};
                $status = $row->{"Status"};
                
                $showUrl = route('pengadaan.show', $idPengadaan);
                $deleteUrl = route('pengadaan.destroy', $idPengadaan);
                $submitUrl = route('pengadaan.submit', $idPengadaan);

                $btn = '<a href="'.$showUrl.'" class="btn btn-sm btn-info me-1" title="Detail"><i class="fas fa-eye"></i></a>';
                
                if ($status === 'D') {
                    
                    $btn .= '<form action="'.$submitUrl.'" method="POST" style="display:inline;" onsubmit="return confirm(\'Anda yakin ingin submit PO ini? PO yang sudah disubmit tidak bisa diubah.\')">
                                <input type="hidden" name="_token" value="'.$csrfToken.'">
                                <button type="submit" class="btn btn-sm btn-info me-1" title="Submit PO">
                                    <i class="fas fa-rocket"></i>
                                </button>
                             </form>';

                    $btn .= '<form action="'.$deleteUrl.'" method="POST" style="display:inline;" onsubmit="return confirm(\'Yakin hapus data pengadaan ini?\')">
                                <input type="hidden" name="_token" value="'.$csrfToken.'">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                             </form>';
                }
                return $btn;
            })
            ->rawColumns(['status_badge', 'action'])
            ->make(true);
    }

    public function create()
    {
        $vendors = Vendor::aktif()->get();
        return view('transaksi.pengadaan.create', compact('vendors'));
    }

    public function getBarangList(Request $request)
    {
        $search = $request->input('q');
        $barangs = Barang::with('satuan')
                            ->where('status', 1) 
                            ->where(function($query) use ($search) {
                                $query->where('nama', 'LIKE', "%{$search}%")
                                      ->orWhere('idbarang', 'LIKE', "%{$search}%");
                            })
                            ->limit(10)
                            ->get();

        $response = $barangs->map(function($barang) {
            return [
                'id' => $barang->idbarang,
                'text' => $barang->nama . ' (' . ($barang->satuan->nama_satuan ?? 'N/A') . ')',
                'harga' => $barang->harga, 
                'satuan' => $barang->satuan->nama_satuan ?? 'N/A'
            ];
        });

        return response()->json(['results' => $response]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'vendor_idvendor' => 'required|exists:vendor,idvendor',
            'items' => 'required|array|min:1',
            'items.*.idbarang' => 'required|exists:barang,idbarang',
            'items.*.jumlah' => 'required|integer|min:1',
            'items.*.harga_satuan' => 'required|integer|min:0',
            'items.*.sub_total' => 'required|integer|min:0',
            'action' => 'required|in:draft,submit',
        ], [
            'vendor_idvendor.required' => 'Vendor harus dipilih.',
            'items.required' => 'Minimal harus ada 1 barang dalam pengadaan.',
            'items.min' => 'Minimal harus ada 1 barang dalam pengadaan.',
        ]);

        DB::beginTransaction();
        try {
            $subtotal_nilai = 0;
            foreach ($request->items as $item) {
                $subtotal_nilai += $item['sub_total'];
            }
            // PPN 10%
            $ppn = $subtotal_nilai * 0.10;
            $total_nilai = $subtotal_nilai + $ppn;

            $status = ($request->action == 'submit') ? 'S' : 'D';

            $pengadaan = Pengadaan::create([
                'iduser' => Auth::id(),
                'vendor_idvendor' => $request->vendor_idvendor,
                'status' => $status, // Status dinamis
                'subtotal_nilai' => $subtotal_nilai,
                'ppn' => $ppn,
                'total_nilai' => $total_nilai,
            ]);

            foreach ($request->items as $item) {
                DetailPengadaan::create([
                    'idpengadaan' => $pengadaan->idpengadaan,
                    'idbarang' => $item['idbarang'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'sub_total' => $item['sub_total'],
                ]);
            }

            DB::commit();

            return redirect()->route('pengadaan.index')
                ->with('success', 'Data Pengadaan (PO-'.str_pad($pengadaan->idpengadaan, 6, '0', STR_PAD_LEFT).') berhasil disimpan sebagai '.$pengadaan->status_text.'.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menyimpan data pengadaan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(Pengadaan $pengadaan)
    {
        $detailItems = PengadaanBarangVu::where('idpengadaan', $pengadaan->idpengadaan)->get();
        $pengadaan->load('user', 'vendor');
        return view('transaksi.pengadaan.show', compact('pengadaan', 'detailItems'));
    }

    public function submit(Request $request, Pengadaan $pengadaan)
    {
        if ($pengadaan->status !== 'D') {
             return redirect()->route('pengadaan.index')
                ->with('error', 'Hanya pengadaan berstatus DRAFT yang bisa di-submit.');
        }

        try {
            $pengadaan->update(['status' => 'S']);
            return redirect()->route('pengadaan.index')
                ->with('success', 'PO-'.str_pad($pengadaan->idpengadaan, 6, '0', STR_PAD_LEFT).' berhasil di-submit.');
        } catch (\Exception $e) {
            return redirect()->route('pengadaan.index')
                ->with('error', 'Gagal submit PO: ' . $e->getMessage());
        }
    }

    public function destroy(Pengadaan $pengadaan)
    {
        if ($pengadaan->status !== 'D') {
             return redirect()->route('pengadaan.index')
                ->with('error', 'Hanya pengadaan berstatus DRAFT yang bisa dihapus.');
        }

        if ($pengadaan->penerimaan()->count() > 0) {
            return redirect()->route('pengadaan.index')
                ->with('error', 'Data pengadaan tidak bisa dihapus karena sudah memiliki data Penerimaan.');
        }

        DB::beginTransaction();
        try {
            $pengadaan->detailPengadaan()->delete();
            $pengadaan->delete();
            DB::commit();

            return redirect()->route('pengadaan.index')
                ->with('success', 'Data Pengadaan berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('pengadaan.index')
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}