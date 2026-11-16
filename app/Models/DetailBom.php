<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Implementasi Bab 11 PRD & KF-004: Model Detail Bahan Baku Resep BOM
class DetailBom extends Model
{
    use HasFactory;

    protected $table = 'detail_bom';
    protected $primaryKey = 'id_detail_bom';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_bom',
        'id_bahan_baku',
        'jumlah_kebutuhan',
        'subtotal_biaya',
    ];

    protected $casts = [
        'jumlah_kebutuhan' => 'decimal:2',
        'subtotal_biaya' => 'decimal:2',
    ];

    public function bom(): BelongsTo
    {
        return $this->belongsTo(Bom::class, 'id_bom', 'id_bom');
    }

    public function bahanBaku(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan_baku', 'id_bahan_baku');
    }
}
