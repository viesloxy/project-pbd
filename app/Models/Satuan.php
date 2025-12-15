<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Satuan extends Model
{
    use HasFactory;

    protected $table = 'satuan';
    protected $primaryKey = 'idsatuan';
    public $timestamps = false;

    protected $fillable = [
        'nama_satuan',
        'status'
    ];

    protected $attributes = [
        'status' => 1
    ];

    protected $casts = [
        'status' => 'integer'
    ];

    public function scopeAktif($query)
    {
        return $query->where('status', 1);
    }

    public function getStatusTextAttribute()
    {
        return $this->status == 1 ? 'Aktif' : 'Nonaktif';
    }

    public function barang(): HasMany
    {
        return $this->hasMany(Barang::class, 'idsatuan', 'idsatuan');
    }

    public function getRouteKeyName(): string
    {
        return 'idsatuan';
    }
}
