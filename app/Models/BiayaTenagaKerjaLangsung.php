<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Implementasi Bab 11 PRD & KF-002, AB-01: Model Biaya Tenaga Kerja Langsung (BTKL)
class BiayaTenagaKerjaLangsung extends Model
{
    use HasFactory;

    protected $table = 'biaya_tenaga_kerja_langsung';
    protected $primaryKey = 'id_btkl';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_biaya_produksi',
        'bill_of_material_id',
        'peran_pekerja',
        'pekerja',
        'jam_kerja',
        'tarif_per_jam',
        'total_btkl',
    ];

    protected $casts = [
        'bill_of_material_id' => 'integer',
        'jam_kerja' => 'decimal:2',
        'tarif_per_jam' => 'decimal:2',
        'total_btkl' => 'decimal:2',
    ];

    public function biayaProduksi(): BelongsTo
    {
        return $this->belongsTo(BiayaProduksi::class, 'id_biaya_produksi', 'id_biaya_produksi');
    }

    public function billOfMaterial(): BelongsTo
    {
        return $this->belongsTo(BillOfMaterial::class, 'bill_of_material_id', 'id');
    }
}
