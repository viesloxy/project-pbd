<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KartuStokVu extends Model
{
    use HasFactory;

    protected $table = 'kartu_stok_vu';
    protected $primaryKey = 'idkartu_stok';
    public $timestamps = false;

    protected $casts = [
        'Tanggal' => 'datetime',
        'masuk' => 'integer',
        'keluar' => 'integer',
        'Sisa Stok' => 'integer',
    ];

    public function getJenisBadgeAttribute()
    {
        if ($this->jenis_transaksi == 'M') {
            return '<span class="badge bg-success"><i class="fas fa-arrow-down"></i> Masuk</span>';
        } elseif ($this->jenis_transaksi == 'K') {
            return '<span class="badge bg-danger"><i class="fas fa-arrow-up"></i> Keluar</span>';
        }
        return '<span class="badge bg-secondary">Lainnya</span>';
    }
}