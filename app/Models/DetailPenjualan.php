<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Implementasi Bab 11 PRD & Ambiguity A-10, G-02: Detail Item Penjualan
class DetailPenjualan extends Model
{
    use HasFactory;

    protected $table = 'detail_penjualan';
    protected $primaryKey = 'id_detail_penjualan';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_penjualan',
        'id_produk',
        'jumlah_produk',
        'harga_satuan',
        'hpp_satuan', // Snapshot HPP riil saat transaksi (A-10)
        'subtotal',
    ];

    protected $casts = [
        'jumlah_produk' => 'decimal:2',
        'harga_satuan' => 'decimal:2',
        'hpp_satuan' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    /**
     * Guardrail Kekekalan Data (G-02)
     */
    protected static function booted(): void
    {
        static::deleting(function (DetailPenjualan $detail) {
            throw new \LogicException('G-02: Detail transaksi penjualan dilarang dihapus.');
        });
    }

    public function penjualan(): BelongsTo
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan', 'id_penjualan');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}
