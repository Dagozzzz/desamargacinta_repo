<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Implementasi Bab 8 AK-06 & Bab 9 AB-04: Model Pembatalan Transaksi (Void) Read-Only
class VoidTransaksi extends Model
{
    use HasFactory;

    protected $table = 'void_transaksi';
    protected $primaryKey = 'id_void';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_penjualan',
        'nomor_transaksi_rujukan',
        'alasan_void',
        'waktu_void',
        'id_user',
    ];

    protected $casts = [
        'waktu_void' => 'datetime',
    ];

    /**
     * Guardrail Read-Only (AK-06)
     * Catatan pembatalan tidak boleh diubah atau dihapus!
     */
    protected static function booted(): void
    {
        static::deleting(function (VoidTransaksi $model) {
            throw new \LogicException('AK-06: Catatan audit pembatalan transaksi bersifat permanen dan dilarang dihapus.');
        });

        static::updating(function (VoidTransaksi $model) {
            throw new \LogicException('AK-06: Catatan audit pembatalan transaksi bersifat read-only dan dilarang diubah.');
        });
    }

    public function penjualan(): BelongsTo
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan', 'id_penjualan');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
