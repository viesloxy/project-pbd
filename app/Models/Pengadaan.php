<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengadaan extends Model
{
    use HasFactory;

    protected $table = 'pengadaan';
    protected $primaryKey = 'idpengadaan';
    
    public $timestamps = true;
    const CREATED_AT = 'timestamp';
    const UPDATED_AT = null; 

    protected $fillable = [
        'iduser',
        'status',
        'vendor_idvendor',
        'subtotal_nilai',
        'ppn',
        'total_nilai',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
    ];

    protected $attributes = [
        'status' => 'D', // Default 'D' = Draft
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'iduser', 'iduser');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'vendor_idvendor', 'idvendor');
    }

    public function detailPengadaan(): HasMany
    {
        return $this->hasMany(DetailPengadaan::class, 'idpengadaan', 'idpengadaan');
    }

    public function penerimaan(): HasMany
    {
        return $this->hasMany(Penerimaan::class, 'idpengadaan', 'idpengadaan');
    }

    public function getStatusTextAttribute(): string
    {
        $statusMap = [
            'D' => 'Draft',
            'S' => 'Submitted', 
            'P' => 'Processing',
            'C' => 'Completed',
            'V' => 'Void', 
        ];
        return $statusMap[$this->status] ?? 'Unknown';
    }

    public function getStatusBadgeAttribute(): string
    {
        $statusMap = [
            'D' => '<span class="badge bg-secondary">Draft</span>',
            'S' => '<span class="badge bg-info">Submitted</span>',
            'P' => '<span class="badge bg-warning text-dark">Processing</span>',
            'C' => '<span class="badge bg-success">Completed</span>',
            'V' => '<span class="badge bg-danger">Void</span>',
        ];
        return $statusMap[$this->status] ?? '<span class="badge bg-light text-dark">Unknown</span>';
    }

    public function getRouteKeyName(): string
    {
        return 'idpengadaan';
    }
}