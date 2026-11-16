<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Implementasi Bab 11 PRD & KF-004: Model Bill of Materials (BOM) Formula Resep Produk
class Bom extends Model
{
    use HasFactory;

    protected $table = 'bom';
    protected $primaryKey = 'id_bom';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_umkm',
        'id_produk',
        'nama_bom',
        'kuantitas_hasil', // batch size (KF-004, ERR-HPP-01)
        'satuan',
    ];

    protected $casts = [
        'kuantitas_hasil' => 'decimal:2',
    ];

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class, 'id_umkm', 'id_umkm');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    public function detailBom(): HasMany
    {
        return $this->hasMany(DetailBom::class, 'id_bom', 'id_bom');
    }

    /**
     * Hitung total biaya bahan baku dari detail BOM
     */
    public function hitungTotalBahanBaku(): string
    {
        $total = '0.00';
        foreach ($this->detailBom as $detail) {
            $total = bcadd($total, (string) $detail->subtotal_biaya, 2);
        }
        return $total;
    }
}
