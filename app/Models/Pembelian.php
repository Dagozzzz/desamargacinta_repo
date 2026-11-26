<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembelian extends Model
{
    use HasFactory;

    protected $table = 'pembelian';
    protected $primaryKey = 'id_pembelian';
    public $timestamps = false;

    protected $fillable = [
        'id_supplier',
        'id_bahan_baku',
        'tanggal_pembelian',
        'harga',
    ];

    protected $casts = [
        'tanggal_pembelian' => 'date',
        'harga'             => 'decimal:2',
    ];

    public function bahanBaku(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan_baku', 'id_bahan_baku');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id_supplier');
    }

    /**
     * Accessor untuk nomor pembelian format PBL-XXXX
     */
    public function getNomorPembelianAttribute(): string
    {
        return 'PBL-' . str_pad($this->id_pembelian, 4, '0', STR_PAD_LEFT);
    }
}
