<?php
// File: app/Models/BarangVu.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangVu extends Model
{
    protected $table = 'barang_vu';

    protected $primaryKey = 'idbarang';

    public $timestamps = false;

    public $incrementing = false;

    public function scopeAktif($query)
    {
        return $query->where('status', 1);
    }
}