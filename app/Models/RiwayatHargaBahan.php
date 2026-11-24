<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Implementasi Bab 5.1 butir 1 & Ambiguity A-08: Model Riwayat Perubahan Harga Bahan Baku
class RiwayatHargaBahan extends Model
{
    use HasFactory;

    protected $table = 'riwayat_harga_bahan';
    protected $primaryKey = 'id_riwayat';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_bahan_baku',
        'harga_lama',
        'harga_baru',
        'tanggal_perubahan',
        'id_user',
    ];

    protected $casts = [
        'harga_lama' => 'decimal:2',
        'harga_baru' => 'decimal:2',
        'tanggal_perubahan' => 'datetime',
    ];

    public function bahanBaku(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan_baku', 'id_bahan_baku');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
