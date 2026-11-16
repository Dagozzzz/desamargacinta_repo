<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Implementasi Bab 11 PRD & KF-003, AB-01: Model Biaya Overhead Pabrik (BOP) Tetap & Variabel
class BiayaOverheadPabrik extends Model
{
    use HasFactory;

    protected $table = 'biaya_overhead_pabrik';
    protected $primaryKey = 'id_bop';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_biaya_produksi',
        'komponen_biaya',
        'jenis_biaya',
        'nominal',
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
    ];

    public function biayaProduksi(): BelongsTo
    {
        return $this->belongsTo(BiayaProduksi::class, 'id_biaya_produksi', 'id_biaya_produksi');
    }
}
