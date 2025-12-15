<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DaftarPenerimaanVu extends Model
{
    protected $table = 'daftar_penerimaan_vu';
    public $timestamps = false;
    public $incrementing = false;
    
    protected $primaryKey = 'ID Penerimaan';

    public function getStatusBadgeAttribute()
    {
        $status = $this->Status; 
        
        if ($status == 'P') {
            return '<span class="badge bg-warning text-dark">Pending</span>';
        } elseif ($status == 'C') {
            return '<span class="badge bg-success">Stok Masuk</span>';
        } else {
            return '<span class="badge bg-secondary">Unknown</span>';
        }
    }
}