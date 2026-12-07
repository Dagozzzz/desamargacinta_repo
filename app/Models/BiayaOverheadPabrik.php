<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BiayaOverheadPabrik extends Model
{
    use HasFactory;

    protected $table = 'biaya_overhead_pabrik';
    protected $primaryKey = 'id_bop';
    public $timestamps = false;

    protected $fillable = [
        'id_biaya_produksi',
        'bill_of_material_id',
        'komponen_biaya',
        'jenis_biaya',
        'nominal',
        'total_biaya',
    ];

    protected $casts = [
        'bill_of_material_id' => 'integer',
        'nominal'             => 'decimal:2',
        'total_biaya'         => 'decimal:2',
    ];

    /**
     * Relasi ke Bill of Material (BOM)
     */
    public function billOfMaterial(): BelongsTo
    {
        return $this->belongsTo(BillOfMaterial::class, 'bill_of_material_id', 'id');
    }

    /**
     * Fallback agar total_biaya tetap terbaca jika data lama hanya mengisi nominal.
     */
    public function getTotalBiayaAttribute($value): string
    {
        $numeric = (float) ($value ?? 0);
        if ($numeric > 0) {
            return number_format($numeric, 2, '.', '');
        }
        $nominal = (float) ($this->attributes['nominal'] ?? 0);
        return number_format($nominal, 2, '.', '');
    }
}
