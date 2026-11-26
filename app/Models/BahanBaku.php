<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BahanBaku extends Model
{
    use HasFactory;

    protected $table = 'bahan_baku';
    protected $primaryKey = 'id_bahan_baku';
    public $timestamps = false;

    protected $fillable = [
        'id_umkm',
        'id_detail_bom',
        'kode_bahan',
        'nama_bahan_baku',
        'satuan',
        'harga_beli',
        'harga_satuan',
        'stok',
    ];

    protected $casts = [
        'id_detail_bom' => 'integer',
        'harga_beli'    => 'decimal:2',
    ];

    /**
     * Relasi ke Detail BOM
     */
    public function detailBom(): BelongsTo
    {
        return $this->belongsTo(DetailBom::class, 'id_detail_bom', 'id_detail_bom');
    }

    /**
     * Relasi ke komponen BOM Details
     */
    public function bomDetails(): HasMany
    {
        return $this->hasMany(BillOfMaterialDetail::class, 'id_bahan_baku', 'id_bahan_baku');
    }
}
