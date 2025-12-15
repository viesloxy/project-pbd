<?php
// File: app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Vendor;
use App\Models\User;
// use App\Models\BarangSatuanStokVu;
use App\Models\BarangVu;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stokRendah = BarangVu::aktif()
                        ->where('stok', '<', 20)
                        ->orderBy('stok', 'asc')
                        ->limit(5)
                        ->get();

        $data = [
            'total_barang' => Barang::aktif()->count(),
            'total_vendor' => Vendor::aktif()->count(),
            'total_user' => User::count(),
            'barang_stok_rendah' => $stokRendah
        ];

        return view('dashboard', $data);
    }
}