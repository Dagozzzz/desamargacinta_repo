<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillOfMaterialDetail extends Model
{
    use HasFactory;

    protected $table = 'bill_of_material_details';

    protected $fillable = [
        'bill_of_material_id',
        'id_bahan_baku',
        'nama_bahan_baku',
        'jumlah_kebutuhan',
        'satuan',
        'harga_satuan',
        'subtotal_biaya',
        'keterangan',
    ];

    protected $casts = [
        'bill_of_material_id' => 'integer',
        'id_bahan_baku'       => 'integer',
        'jumlah_kebutuhan'    => 'decimal:2',
        'harga_satuan'        => 'decimal:2',
        'subtotal_biaya'      => 'decimal:2',
    ];

    /**
     * Relasi ke Header BOM
     */
    public function billOfMaterial(): BelongsTo
    {
        return $this->belongsTo(BillOfMaterial::class, 'bill_of_material_id', 'id');
    }

    /**
     * Relasi ke Master Bahan Baku
     */
    public function bahanBaku(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan_baku', 'id_bahan_baku');
    }
}
