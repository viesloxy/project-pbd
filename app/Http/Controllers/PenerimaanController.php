<?php

namespace App\Http\Controllers;

use App\Models\Penerimaan;
use App\Models\DetailPenerimaan;
use App\Models\Pengadaan;
use App\Models\PengadaanPenerimaanBarangVu;
use App\Models\DaftarPenerimaanVu;
use App\Models\KartuStok; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (!request()->ajax()) {
            return view('transaksi.penerimaan.index');
        }

        $penerimaans = DaftarPenerimaanVu::query();

        return datatables()->of($penerimaans)
            ->addIndexColumn()
            ->addColumn('idpenerimaan_format', function($row){
                return 'RCV-' . str_pad($row->{"ID Penerimaan"}, 6, '0', STR_PAD_LEFT);
            })
            ->addColumn('tanggal_terima', function($row){
                return $row->{"Tanggal Terima"}; 
            })
            ->addColumn('status_badge', function($row){
                $status = $row->{"Status"};
                if ($status == 'P') return '<span class="badge bg-warning text-dark">Processing</span>';
                if ($status == 'C') return '<span class="badge bg-success">Completed</span>';
                return '<span class="badge bg-secondary">Unknown</span>';
            })
            ->addColumn('action', function($row){
                $csrfToken = csrf_token();
                $idPenerimaan = $row->{"ID Penerimaan"};
                $showUrl = route('penerimaan.show', $idPenerimaan);
                $deleteUrl = route('penerimaan.destroy', $idPenerimaan);

                $btn = '<a href="'.$showUrl.'" class="btn btn-sm btn-info me-1" title="Detail"><i class="fas fa-eye"></i></a>';
                
                $btn .= '<form action="'.$deleteUrl.'" method="POST" style="display:inline;" onsubmit="return confirm(\'YAKIN HAPUS PENERIMAAN INI? Stok barang akan dikembalikan (dibatalkan).\')">
                            <input type="hidden" name="_token" value="'.$csrfToken.'">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus/Batalkan"><i class="fas fa-trash"></i></button>
                         </form>';
                
                return $btn;
            })
            ->rawColumns(['status_badge', 'action'])
            ->make(true);
    }

    public function create()
    {
        $pengadaans = Pengadaan::whereIn('status', ['S', 'P'])
                            ->with('vendor')
                            ->get();
                            
        return view('transaksi.penerimaan.create', compact('pengadaans'));
    }

    public function getPengadaanDetails(Pengadaan $pengadaan)
    {
        $pengadaan->load('detailPengadaan.barang.satuan');
        $pengadaan->load('penerimaan.detailPenerimaan');

        foreach ($pengadaan->detailPengadaan as $detail) {
            $sudahDiterima = 0;
            
            foreach ($pengadaan->penerimaan as $terima) {
                $itemTerima = $terima->detailPenerimaan->where('idbarang', $detail->idbarang)->first();
                if ($itemTerima) {
                    $sudahDiterima += $itemTerima->jumlah_terima;
                }
            }
            
            $detail->sisa_qty = max(0, $detail->jumlah - $sudahDiterima);
        }
        
        return response()->json($pengadaan);
    }

    public function store(Request $request)
    {
        $request->validate([
            'idpengadaan' => 'required|exists:pengadaan,idpengadaan',
            'items' => 'required|array|min:1',
            'items.*.idbarang' => 'required|exists:barang,idbarang',
            'items.*.harga_satuan_terima' => 'required|integer|min:0',
            'items.*.jumlah_terima' => 'required|integer|min:0',
            'items.*.sub_total_terima' => 'required|integer|min:0',
        ]);

        DB::beginTransaction();
        try {
            $pengadaan = Pengadaan::with('detailPengadaan')->findOrFail($request->idpengadaan);
            
            $isComplete = true; 
            $pengadaan->load('penerimaan.detailPenerimaan');

            foreach ($pengadaan->detailPengadaan as $detailPO) {
                $qtySudah = 0;
                foreach ($pengadaan->penerimaan as $histori) {
                    $itemHistori = $histori->detailPenerimaan->where('idbarang', $detailPO->idbarang)->first();
                    if ($itemHistori) $qtySudah += $itemHistori->jumlah_terima;
                }

                $qtyBaru = 0;
                foreach ($request->items as $itemRequest) {
                    if ($itemRequest['idbarang'] == $detailPO->idbarang) {
                        $qtyBaru += $itemRequest['jumlah_terima'];
                    }
                }

                $totalDiterima = $qtySudah + $qtyBaru;

                if ($totalDiterima > $detailPO->jumlah) {
                    throw new \Exception("Barang {$detailPO->barang->nama} kelebihan terima. Pesan: {$detailPO->jumlah}, Sudah: {$qtySudah}, Baru: {$qtyBaru}.");
                }

                if ($totalDiterima < $detailPO->jumlah) {
                    $isComplete = false;
                }
            }

            $penerimaan = Penerimaan::create([
                'idpengadaan' => $request->idpengadaan,
                'iduser' => Auth::id(),
                'status' => 'C', 
            ]);

            foreach ($request->items as $item) {
                if ($item['jumlah_terima'] > 0) {
                    DetailPenerimaan::create([
                        'idpenerimaan' => $penerimaan->idpenerimaan,
                        'idbarang' => $item['idbarang'],
                        'jumlah_terima' => $item['jumlah_terima'],
                        'harga_satuan_terima' => $item['harga_satuan_terima'],
                        'sub_total_terima' => $item['sub_total_terima'],
                    ]);
                }
            }

            $statusPO = $isComplete ? 'C' : 'P';
            $pengadaan->update(['status' => $statusPO]);

            DB::commit();

            $msg = $isComplete ? 'PO Selesai (Full).' : 'Penerimaan Parsial berhasil. PO masih Processing.';
            return redirect()->route('penerimaan.index')
                ->with('success', 'Data Penerimaan berhasil disimpan. ' . $msg);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(Penerimaan $penerimaan)
    {
        $detailItems = PengadaanPenerimaanBarangVu::where('idpenerimaan', $penerimaan->idpenerimaan)->get();
        $penerimaan->load('user', 'pengadaan.vendor');
        return view('transaksi.penerimaan.show', compact('penerimaan', 'detailItems'));
    }

    public function destroy(Penerimaan $penerimaan)
    {
        DB::beginTransaction();
        try {
            $penerimaan->load('detailPenerimaan');

            foreach ($penerimaan->detailPenerimaan as $item) {
                $stok_sekarang = KartuStok::where('idbarang', $item->idbarang)
                                        ->orderBy('idkartu_stok', 'desc')
                                        ->first()->stok ?? 0;
                
                $stok_baru = $stok_sekarang - $item->jumlah_terima;

                KartuStok::create([
                    'jenis_transaksi' => 'K', 
                    'masuk' => 0,
                    'keluar' => $item->jumlah_terima,
                    'stok' => $stok_baru,
                    'idtransaksi' => $item->iddetail_penerimaan, 
                    'idbarang' => $item->idbarang,
                ]);
            }

            $idPengadaan = $penerimaan->idpengadaan;
            $penerimaan->detailPenerimaan()->delete();
            $penerimaan->delete();
            
            $pengadaan = Pengadaan::find($idPengadaan);
            if ($pengadaan) {
                if ($pengadaan->penerimaan()->count() == 0) {
                    $pengadaan->update(['status' => 'S']);
                } else {
                    $pengadaan->update(['status' => 'P']);
                }
            }

            DB::commit();

            return redirect()->route('penerimaan.index')
                ->with('success', 'Data Penerimaan berhasil dihapus/dibatalkan. Stok dikembalikan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('penerimaan.index')
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
