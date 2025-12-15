<?php

namespace App\Http\Controllers;

use App\Models\KartuStokVu;
use Illuminate\Http\Request;

class KartuStokController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = KartuStokVu::query();

            if ($request->has('barang') && $request->barang != '') {
                $query->where('Nama Barang', 'LIKE', "%{$request->barang}%");
            }

            return datatables()->of($query)
                ->addIndexColumn()
                ->addColumn('tanggal_format', function($row){
                    return $row->Tanggal ? $row->Tanggal->format('d/m/Y H:i') : '-';
                })
                ->addColumn('jenis_badge', function($row){
                    return $row->jenis_badge; // Panggil accessor
                })
                ->addColumn('masuk_format', function($row){
                    return $row->masuk > 0 ? '<span class="text-success fw-bold">+'.number_format($row->masuk).'</span>' : '-';
                })
                ->addColumn('keluar_format', function($row){
                    return $row->keluar > 0 ? '<span class="text-danger fw-bold">-'.number_format($row->keluar).'</span>' : '-';
                })
                ->addColumn('sisa_stok_format', function($row){
                    return number_format($row->{'Sisa Stok'});
                })
                ->rawColumns(['jenis_badge', 'masuk_format', 'keluar_format'])
                ->make(true);
        }

        return view('transaksi.kartu-stok.index');
    }
}