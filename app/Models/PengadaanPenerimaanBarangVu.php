<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengadaanPenerimaanBarangVu extends Model
{
    use HasFactory;

    protected $table = 'pengadaan_penerimaan_barang_vu';
    
    protected $primaryKey = 'iddetail_penerimaan'; 
    
    public $timestamps = false;
    public $incrementing = false;

    public function getHargaSatuanFormatAttribute()
    {
        return 'Rp ' . number_format($this->harga_satuan_terima, 0, ',', '.');
    }

    public function getSubTotalFormatAttribute()
    {
        return 'Rp ' . number_format($this->sub_total_terima, 0, ',', '.');
    }
}