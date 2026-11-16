<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Implementasi Bab 11 PRD & KF-001: Model Bahan Baku Produksi UMKM
class BahanBaku extends Model
{
    use HasFactory;

    protected $table = 'bahan_baku';
    protected $primaryKey = 'id_bahan_baku';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_umkm',
        'kode_bahan',
        'nama_bahan_baku',
        'satuan',
        'harga_satuan',
        'stok',
    ];

    protected $casts = [
        'harga_satuan' => 'decimal:2',
        'stok' => 'decimal:2',
    ];

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class, 'id_umkm', 'id_umkm');
    }

    public function detailBom(): HasMany
    {
        return $this->hasMany(DetailBom::class, 'id_bahan_baku', 'id_bahan_baku');
    }

    public function detailPembelian(): HasMany
    {
        return $this->hasMany(DetailPembelian::class, 'id_bahan_baku', 'id_bahan_baku');
    }

    public function riwayatHarga(): HasMany
    {
        return $this->hasMany(RiwayatHargaBahan::class, 'id_bahan_baku', 'id_bahan_baku');
    }
}
