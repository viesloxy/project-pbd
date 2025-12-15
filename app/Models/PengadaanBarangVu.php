<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengadaanBarangVu extends Model
{
    use HasFactory;

    protected $table = 'pengadaan_barang_vu';
    protected $primaryKey = 'iddetail_pengadaan'; 
    public $timestamps = false; 

    public function getHargaSatuanFormatAttribute()
    {
        return 'Rp ' . number_format($this->attributes['harga satuan'], 0, ',', '.');
    }

    public function getSubTotalFormatAttribute()
    {
        return 'Rp ' . number_format($this->attributes['subtotal'], 0, ',', '.');
    }
}