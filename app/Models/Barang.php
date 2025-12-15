<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';
    protected $primaryKey = 'idbarang';
    public $timestamps = false;

    protected $fillable = [
        'jenis',
        'nama',
        'idsatuan',
        'status',
        'harga'
    ];

    protected $attributes = [
        'status' => 1,
        'jenis' => 'D'
    ];

    protected $casts = [
        'status' => 'integer',
        'harga' => 'integer'
    ];

    public function satuan(): BelongsTo
    {
        return $this->belongsTo(Satuan::class, 'idsatuan', 'idsatuan');
    }

    public function detailPengadaan(): HasMany
    {
        return $this->hasMany(DetailPengadaan::class, 'idbarang', 'idbarang');
    }

    public function detailPenjualan(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class, 'idbarang', 'idbarang');
    }

    public function kartuStok(): HasMany
    {
        return $this->hasMany(KartuStok::class, 'idbarang', 'idbarang');
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 1);
    }

    public function getJenisTextAttribute() { /*...*/ }
    public function getHargaFormatAttribute() { /*...*/ }
    public function getStatusTextAttribute() { /*...*/ }
    public function getNamaLengkapAttribute() { /*...*/ }

    public function getRouteKeyName(): string
    {
        return 'idbarang';
    }
}
