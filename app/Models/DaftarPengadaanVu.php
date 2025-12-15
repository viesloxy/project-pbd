<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DaftarPengadaanVu extends Model
{
    use HasFactory;

    protected $table = 'daftar_pengadaan_vu';
    protected $primaryKey = 'ID Pengadaan'; 
    public $timestamps = false; 
    public $incrementing = false; 

    protected $casts = [
        'Tanggal Pengadaan' => 'datetime',
        'Total Nilai' => 'integer',
    ];

    public function penerimaan(): HasMany
    {
        return $this->hasMany(Penerimaan::class, 'idpengadaan', 'ID Pengadaan');
    }

    public function getStatusBadgeAttribute(): string
    {
        $status = $this->attributes['Status'];

        $statusMap = [
            'D' => '<span class="badge bg-secondary">Draft</span>',
            'S' => '<span class="badge bg-info">Submitted</span>',
            'P' => '<span class="badge bg-warning text-dark">Processing</span>', // Ini yang muncul di Screenshot 1
            'C' => '<span class="badge bg-success">Completed</span>',
            'V' => '<span class="badge bg-danger">Void</span>',
        ];
        return $statusMap[$status] ?? '<span class="badge bg-light text-dark">Unknown</span>';
    }

    public function getTotalNilaiFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->attributes['Total Nilai'], 0, ',', '.');
    }
}