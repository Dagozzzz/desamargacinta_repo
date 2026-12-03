<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BillOfMaterial extends Model
{
    use HasFactory;

    protected $table = 'bills_of_material';

    protected $fillable = [
        'kode_bom',
        'nama_bom',
        'id_produk',
        'kuantitas',
        'satuan',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'kuantitas' => 'decimal:2',
        'id_produk' => 'integer',
    ];

    protected $appends = [
        'total_biaya',
    ];

    /**
     * Relasi ke Detail BOM (Daftar Komponen / Bahan Baku)
     */
    public function details(): HasMany
    {
        return $this->hasMany(BillOfMaterialDetail::class, 'bill_of_material_id', 'id');
    }

    /**
     * Relasi ke Produk Jadi
     */
    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    /**
     * Relasi ke Master BTKL terkait BOM ini
     */
    public function btklItems(): HasMany
    {
        return $this->hasMany(BiayaTenagaKerja::class, 'bill_of_material_id', 'id');
    }

    /**
     * Relasi ke Master BOP terkait BOM ini
     */
    public function bopItems(): HasMany
    {
        return $this->hasMany(BiayaOverheadPabrik::class, 'bill_of_material_id', 'id');
    }

    /**
     * Total biaya seluruh komponen dalam BOM ini
     */
    public function getTotalBiayaAttribute(): float
    {
        return (float) $this->details->sum('subtotal_biaya');
    }
}
