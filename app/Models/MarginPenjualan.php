<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MarginPenjualan extends Model
{
    use HasFactory;

    protected $table = 'margin_penjualan';
    protected $primaryKey = 'idmargin_penjualan';
    
    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'persen',
        'status',
        'iduser'
    ];

    protected $attributes = [
        'status' => 1
    ];

    protected $casts = [
        'persen' => 'decimal:2',
        'status' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'iduser', 'iduser');
    }

    public function penjualan(): HasMany
    {
        return $this->hasMany(Penjualan::class, 'idmargin_penjualan', 'idmargin_penjualan');
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 1);
    }

    public function getPersenFormatAttribute()
    {
        return number_format($this->persen, 2) . '%';
    }

    public function getStatusTextAttribute()
    {
        return $this->status == 1 ? 'Aktif' : 'Nonaktif';
    }

    public function isAktif()
    {
        return $this->status == 1;
    }

    public function hitungHargaJual($hargaBeli)
    {
        return $hargaBeli + ($hargaBeli * $this->persen / 100);
    }

    public function isUsed()
    {
        return $this->penjualan()->count() > 0;
    }

    public function getRouteKeyName(): string
    {
        return 'idmargin_penjualan';
    }
}
