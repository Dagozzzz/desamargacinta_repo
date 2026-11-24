<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Implementasi Bab 11 PRD & KF-005, AB-01: Model Rekapitulasi Biaya Produksi Batch dan HPP Unit
class BiayaProduksi extends Model
{
    use HasFactory;

    protected $table = 'biaya_produksi';
    protected $primaryKey = 'id_biaya_produksi';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_umkm',
        'id_produk',
        'tanggal',
        'jumlah_produksi',
        'total_biaya_bbb',
        'total_biaya_btkl',
        'total_biaya_bop',
        'hpp_per_unit',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah_produksi' => 'decimal:2',
        'total_biaya_bbb' => 'decimal:2',
        'total_biaya_btkl' => 'decimal:2',
        'total_biaya_bop' => 'decimal:2',
        'hpp_per_unit' => 'decimal:2',
    ];

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class, 'id_umkm', 'id_umkm');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    public function btkl(): HasMany
    {
        return $this->hasMany(BiayaTenagaKerjaLangsung::class, 'id_biaya_produksi', 'id_biaya_produksi');
    }

    public function bop(): HasMany
    {
        return $this->hasMany(BiayaOverheadPabrik::class, 'id_biaya_produksi', 'id_biaya_produksi');
    }
}
