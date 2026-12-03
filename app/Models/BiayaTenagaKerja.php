<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BiayaTenagaKerja extends Model
{
    use HasFactory;

    protected $table = 'biaya_tenaga_kerja_langsung';
    protected $primaryKey = 'id_btkl';
    public $timestamps = false;

    protected $fillable = [
        'id_btk',
        'id_biaya_produksi',
        'pekerja',
        'peran_pekerja',
        'jam_kerja',
        'tarif_per_jam',
        'total_btkl',
    ];

    protected $casts = [
        'jam_kerja'     => 'decimal:2',
        'tarif_per_jam' => 'decimal:2',
        'total_btkl'    => 'decimal:2',
    ];

    /**
     * Fallback kompatibilitas jika view/kode lama mengakses $item->id_btk.
     */
    public function getIdBtkAttribute(): ?int
    {
        $val = $this->attributes['id_btk'] ?? $this->attributes['id_btkl'] ?? null;
        return $val !== null ? (int) $val : null;
    }

    /**
     * Fallback kompatibilitas jika row hanya memiliki peran_pekerja.
     */
    public function getPekerjaAttribute(): ?string
    {
        return $this->attributes['pekerja'] ?? $this->attributes['peran_pekerja'] ?? null;
    }
}
