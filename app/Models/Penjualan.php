<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

// Implementasi Bab 11 PRD & KF-012, AB-04, AK-04, G-02: Model Penjualan POS Kasir Visual (Immutable)
class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualan';
    protected $primaryKey = 'id_penjualan';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_umkm',
        'nomor_transaksi',
        'client_uuid',
        'tanggal',
        'total_transaksi',
        'uang_diterima',
        'kembalian',
        'metode_bayar',
        'status',
        'id_pelanggan',
        'id_user',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'total_transaksi' => 'decimal:2',
        'uang_diterima' => 'decimal:2',
        'kembalian' => 'decimal:2',
    ];

    /**
     * Guardrail Kekekalan Data (G-02, AB-04, ERR-POS-07)
     * Dilarang keras menghapus transaksi penjualan atau mengubah nominal jika sudah lunas!
     */
    protected static function booted(): void
    {
        static::deleting(function (Penjualan $penjualan) {
            throw new \LogicException(
                'G-02 & ERR-POS-07: Transaksi penjualan bersifat permanen dan dilarang dihapus. Gunakan alur Retur/Void.'
            );
        });

        static::updating(function (Penjualan $penjualan) {
            if ($penjualan->getOriginal('status') === 'lunas' && $penjualan->isDirty(['total_transaksi', 'nomor_transaksi'])) {
                throw new \LogicException(
                    'G-02 & ERR-POS-07: Transaksi yang sudah lunas tidak bisa diubah nominalnya. Gunakan tombol Batalkan Transaksi (Void).'
                );
            }
        });
    }

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class, 'id_umkm', 'id_umkm');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function detailPenjualan(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class, 'id_penjualan', 'id_penjualan');
    }

    public function voidTransaksi(): HasOne
    {
        return $this->hasOne(VoidTransaksi::class, 'id_penjualan', 'id_penjualan');
    }

    public function scopeLunas(Builder $query): Builder
    {
        return $query->where('status', 'lunas');
    }

    public function scopeVoid(Builder $query): Builder
    {
        return $query->where('status', 'void');
    }
}
