<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DaftarPenjualanVu extends Model
{
    use HasFactory;

    protected $table = 'daftar_penjualan_vu';
    protected $primaryKey = 'ID Penjualan';
    public $timestamps = false;
    public $incrementing = false;

    protected $casts = [
        'Tanggal Penjualan' => 'datetime',
        'Subtotal' => 'integer',
        'PPN' => 'integer',
        'Total Nilai' => 'integer',
    ];

    public function getTotalFormatAttribute()
    {
        return 'Rp ' . number_format($this->attributes['Total Nilai'], 0, ',', '.');
    }
}