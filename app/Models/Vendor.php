<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendor extends Model
{
    use HasFactory;

    protected $table = 'vendor';
    protected $primaryKey = 'idvendor';
    public $timestamps = false;

    protected $fillable = [
        'nama_vendor',
        'badan_hukum',
        'status'
    ];

    protected $attributes = [
        'status' => 'A'
    ];

    public function scopeAktif($query)
    {
        return $query->where('status', 'A');
    }

    public function getBadanHukumTextAttribute()
    {
        $types = [
            'P' => 'PT (Perseroan Terbatas)',
            'C' => 'CV (Commanditaire Vennootschap)',
            'T' => 'UD/Toko (Usaha Dagang)'
        ];
        return $types[$this->badan_hukum] ?? '-';
    }

    public function getStatusTextAttribute()
    {
        return $this->status === 'A' ? 'Aktif' : 'Nonaktif';
    }

    public function pengadaan(): HasMany
    {
        return $this->hasMany(Pengadaan::class, 'vendor_idvendor', 'idvendor');
    }

    public function getRouteKeyName(): string
    {
        return 'idvendor';
    }
}
