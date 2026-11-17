<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Implementasi Bab 11 PRD & KF-019, AB-05, G-02, ERR-ACC-03: Model Jurnal Umum (Double-Entry & Immutable)
class JurnalUmum extends Model
{
    use HasFactory;

    protected $table = 'jurnal_umum';
    protected $primaryKey = 'id_jurnal';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_umkm',
        'tanggal',
        'nomor_bukti',
        'kode_akun',
        'keterangan',
        'debit',
        'kredit',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'debit' => 'decimal:2',
        'kredit' => 'decimal:2',
    ];

    /**
     * Guardrail Kekekalan Jurnal (G-02, ERR-ACC-03, AB-05)
     * Catatan akuntansi dilarang keras dihapus atau disunting! Koreksi hanya dengan jurnal pembalik.
     */
    protected static function booted(): void
    {
        static::deleting(function (JurnalUmum $jurnal) {
            throw new \LogicException(
                'G-02 & ERR-ACC-03: Catatan keuangan pada jurnal umum tidak boleh dihapus. Gunakan jurnal pembalik.'
            );
        });

        static::updating(function (JurnalUmum $jurnal) {
            throw new \LogicException(
                'G-02 & ERR-ACC-03: Catatan keuangan pada jurnal umum bersifat permanen (immutable) dan tidak boleh diubah.'
            );
        });
    }

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class, 'id_umkm', 'id_umkm');
    }

    public function coa(): BelongsTo
    {
        return $this->belongsTo(Coa::class, 'kode_akun', 'kode_akun');
    }

    public function scopeBukti(Builder $query, string $nomorBukti): Builder
    {
        return $query->where('nomor_bukti', $nomorBukti);
    }
}
