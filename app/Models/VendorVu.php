<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorVu extends Model
{
    protected $table = 'vendor_vu';
    protected $primaryKey = 'ID Vendor';
    public $timestamps = false;
    public $incrementing = false;

    public function scopeAktif($query)
    {
        return $query->where('Status', 'A');
    }
}
