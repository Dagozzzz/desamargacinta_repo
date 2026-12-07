<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BiayaTenagaKerja extends Model
{
    use HasFactory;

    protected $table = 'biaya_tenaga_kerja_langsung';
    protected $primaryKey = 'id_btkl';
    public $timestamps = false;

    protected $fillable = [
        'id_btk',
        'id_biaya_produksi',
        'bill_of_material_id',
        'pekerja',
        'peran_pekerja',
        'jam_kerja',
        'tarif_per_jam',
        'total_btkl',
    ];

    protected $casts = [
        'bill_of_material_id' => 'integer',
        'jam_kerja'           => 'decimal:2',
        'tarif_per_jam'       => 'decimal:2',
        'total_btkl'          => 'decimal:2',
    ];

    /**
     * Relasi ke Bill of Material (BOM)
     */
    public function billOfMaterial(): BelongsTo
    {
        return $this->belongsTo(BillOfMaterial::class, 'bill_of_material_id', 'id');
    }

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

    /**
     * Pastikan total_btkl selalu tersedia meskipun kolom database masih 0/null.
     */
    public function getTotalBtklAttribute($value): string
    {
        $numeric = (float) ($value ?? 0);
        if ($numeric > 0) {
            return number_format($numeric, 2, '.', '');
        }
        $jam = (float) ($this->attributes['jam_kerja'] ?? 1);
        $tarif = (float) ($this->attributes['tarif_per_jam'] ?? 0);
        return number_format($jam * $tarif, 2, '.', '');
    }
}
