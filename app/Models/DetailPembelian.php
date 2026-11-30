<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Implementasi Bab 11 PRD: Model Detail Pembelian Bahan Baku
class DetailPembelian extends Model
{
    use HasFactory;

    protected $table = 'detail_pembelian';
    protected $primaryKey = 'id_detail_pembelian';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_pembelian',
        'id_bahan_baku',
        'nama_bahan_baku',
        'satuan',
        'jumlah',
        'harga_beli',
        'subtotal',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'harga_beli' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function pembelian(): BelongsTo
    {
        return $this->belongsTo(Pembelian::class, 'id_pembelian', 'id_pembelian');
    }

    public function bahanBaku(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan_baku', 'id_bahan_baku');
    }
}
