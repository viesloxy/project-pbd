<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\DaftarPenjualanVu;
use App\Models\Barang;
use App\Models\MarginPenjualan;
use App\Models\KartuStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (!request()->ajax()) {
            return view('transaksi.penjualan.index');
        }

        $data = DaftarPenjualanVu::query();

        return datatables()->of($data)
            ->addIndexColumn()
            ->addColumn('id_format', function($row){
                return 'TRX-' . str_pad($row->{"ID Penjualan"}, 6, '0', STR_PAD_LEFT);
            })
            ->addColumn('tanggal', function($row){
                return $row->{"Tanggal Penjualan"} ? $row->{"Tanggal Penjualan"}->format('d/m/Y H:i') : '-';
            })
            ->addColumn('total_format', function($row){
                return $row->total_format;
            })
            ->addColumn('action', function($row){
                $csrfToken = csrf_token();
                $id = $row->{"ID Penjualan"};
                $showUrl = route('penjualan.show', $id);
                $deleteUrl = route('penjualan.destroy', $id);

                $btn = '<a href="'.$showUrl.'" class="btn btn-sm btn-info me-1" title="Detail"><i class="fas fa-eye"></i></a>';
                
                $btn .= '<form action="'.$deleteUrl.'" method="POST" style="display:inline;" onsubmit="return confirm(\'Hapus transaksi ini? Stok barang akan dikembalikan.\')">
                            <input type="hidden" name="_token" value="'.$csrfToken.'">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                         </form>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        $marginAktif = MarginPenjualan::where('status', 1)->first();
        if (!$marginAktif) {
            return redirect()->route('penjualan.index')
                ->with('error', 'Tidak ada Margin Penjualan yang aktif. Silakan atur Master Margin terlebih dahulu.');
        }

        return view('transaksi.penjualan.create', compact('marginAktif'));
    }

    public function getBarangList(Request $request)
    {
        $search = $request->input('q');
        
        $barangs = Barang::with('satuan')
            ->where('status', 1)
            ->where(function($query) use ($search) {
                $query->where('nama', 'LIKE', "%{$search}%");
            })
            ->select([
                'barang.*',
                DB::raw('fn_harga_jual(idbarang) as harga_jual_final'),
                DB::raw('fn_stok_barang(idbarang) as stok_tersedia')
            ])
            ->having('stok_tersedia', '>', 0)
            ->limit(10)
            ->get();

        $response = $barangs->map(function($barang) {
            return [
                'id' => $barang->idbarang,
                'text' => $barang->nama . ' (Stok: ' . $barang->stok_tersedia . ' ' . ($barang->satuan->nama_satuan ?? '') . ')',
                'harga_jual' => $barang->harga_jual_final,
                'stok_max' => $barang->stok_tersedia,
                'satuan' => $barang->satuan->nama_satuan ?? ''
            ];
        });

        return response()->json(['results' => $response]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.idbarang' => 'required|exists:barang,idbarang',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        $marginAktif = MarginPenjualan::where('status', 1)->first();
        if (!$marginAktif) {
            return back()->with('error', 'Margin Penjualan tidak ditemukan.');
        }

        DB::beginTransaction();
        try {
            $penjualan = Penjualan::create([
                'iduser' => Auth::id(),
                'idmargin_penjualan' => $marginAktif->idmargin_penjualan,
                'subtotal_nilai' => 0,
                'ppn' => 0,
                'total_nilai' => 0,
            ]);

            $subtotalGlobal = 0;

            foreach ($request->items as $item) {
                $stokDb = DB::select('SELECT fn_stok_barang(?) as stok', [$item['idbarang']]);
                $stokTersedia = $stokDb[0]->stok;

                if ($item['jumlah'] > $stokTersedia) {
                    throw new \Exception("Stok barang ID {$item['idbarang']} tidak mencukupi. Tersedia: $stokTersedia");
                }

                $hargaDb = DB::select('SELECT fn_harga_jual(?) as harga', [$item['idbarang']]);
                $hargaSatuan = $hargaDb[0]->harga;
                $subtotalItem = $hargaSatuan * $item['jumlah'];

                DetailPenjualan::create([
                    'penjualan_idpenjualan' => $penjualan->idpenjualan,
                    'idbarang' => $item['idbarang'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $hargaSatuan,
                    'subtotal' => $subtotalItem
                ]);

                $subtotalGlobal += $subtotalItem;
            }

            $ppn = $subtotalGlobal * 0.10;
            $total = $subtotalGlobal + $ppn;

            $penjualan->update([
                'subtotal_nilai' => $subtotalGlobal,
                'ppn' => $ppn,
                'total_nilai' => $total
            ]);

            DB::commit();
            return redirect()->route('penjualan.index')
                ->with('success', 'Transaksi Penjualan Berhasil.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan transaksi: ' . $e->getMessage());
        }
    }

    public function show(Penjualan $penjualan)
    {
        $penjualan->load(['user', 'marginPenjualan', 'detailPenjualan.barang.satuan']);
        return view('transaksi.penjualan.show', compact('penjualan'));
    }

    public function destroy(Penjualan $penjualan)
    {
        DB::beginTransaction();
        try {
            $penjualan->load('detailPenjualan');
            
            foreach ($penjualan->detailPenjualan as $detail) {
                $stokNow = DB::select('SELECT fn_stok_barang(?) as stok', [$detail->idbarang])[0]->stok;
                
                KartuStok::create([
                    'jenis_transaksi' => 'M',
                    'masuk' => $detail->jumlah,
                    'keluar' => 0,
                    'stok' => $stokNow + $detail->jumlah,
                    'idtransaksi' => $detail->iddetail_penjualan,
                    'idbarang' => $detail->idbarang,
                ]);
                
                $detail->delete();
            }

            $penjualan->delete();
            DB::commit();

            return redirect()->route('penjualan.index')->with('success', 'Transaksi dibatalkan, stok dikembalikan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal hapus: ' . $e->getMessage());
        }
    }
}
