<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Implementasi Bab 7.3 KF-012 & ERR-POS-09: Model Penomoran Struk Harian Anti Balapan
class PenomoranTransaksiHarian extends Model
{
    use HasFactory;

    protected $table = 'penomoran_transaksi_harian';
    protected $primaryKey = 'id_penomoran';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_umkm',
        'tanggal',
        'nomor_terakhir',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nomor_terakhir' => 'integer',
    ];

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class, 'id_umkm', 'id_umkm');
    }
}
