<?php
// File: app/Models/SatuanVu.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SatuanVu extends Model
{
    protected $table = 'satuan_vu';

    protected $primaryKey = 'ID Satuan';

    public $timestamps = false;

    public $incrementing = false;

    public function scopeAktif($query)
    {
        return $query->where('Status', 1);
    }
}