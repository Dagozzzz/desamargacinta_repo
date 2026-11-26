<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

// Implementasi Bab 11 PRD & Ambiguity A-05: Model Produk Jadi UMKM
class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_umkm',
        'id_bom',
        'nama_produk',
        'jumlah_produk',
        'kategori', // 'pangan' atau 'kriya' (A-05, AB-02)
        'harga_jual',
        'stok',
        'satuan',
        'gambar_url',
        'status_aktif',
    ];

    protected $casts = [
        'harga_jual' => 'decimal:2',
        'stok' => 'decimal:2',
        'status_aktif' => 'boolean',
    ];

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class, 'id_umkm', 'id_umkm');
    }

    public function bom(): HasOne
    {
        return $this->hasOne(Bom::class, 'id_produk', 'id_produk');
    }

    /**
     * Relasi ke Bill of Material (tabel bills_of_material)
     */
    public function billsOfMaterial(): HasMany
    {
        return $this->hasMany(BillOfMaterial::class, 'id_produk', 'id_produk');
    }

    public function biayaProduksi(): HasMany
    {
        return $this->hasMany(BiayaProduksi::class, 'id_produk', 'id_produk');
    }

    public function latestBiayaProduksi(): HasOne
    {
        return $this->hasOne(BiayaProduksi::class, 'id_produk', 'id_produk')->latestOfMany('id_biaya_produksi');
    }

    public function detailPenjualan(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class, 'id_produk', 'id_produk');
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status_aktif', true);
    }

    public function scopePangan(Builder $query): Builder
    {
        return $query->where('kategori', 'pangan');
    }

    public function scopeKriya(Builder $query): Builder
    {
        return $query->where('kategori', 'kriya');
    }

    /**
     * Helper accessor untuk mengambil HPP per unit terkini dari baris biaya_produksi terbaru
     */
    public function getHppTerakhirAttribute(): string
    {
        $latest = $this->latestBiayaProduksi;
        return $latest ? (string) $latest->hpp_per_unit : '0.00';
    }
}
