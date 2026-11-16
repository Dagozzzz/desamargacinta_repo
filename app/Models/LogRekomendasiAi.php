<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Implementasi Bab 7.5 KF-016..KF-018, ERR-AI-05 & Ambiguity A-08: Model Jejak Rekomendasi AI Smart Pricing
class LogRekomendasiAi extends Model
{
    use HasFactory;

    protected $table = 'log_rekomendasi_ai';
    protected $primaryKey = 'id_log';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_umkm',
        'id_produk',
        'input_data',
        'output_rekomendasi',
        'sumber', // 'ai' atau 'rumus' (ERR-AI-01)
        'harga_diterapkan',
        'id_user',
    ];

    protected $casts = [
        'input_data' => 'array',
        'output_rekomendasi' => 'array',
        'harga_diterapkan' => 'decimal:2',
    ];

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class, 'id_umkm', 'id_umkm');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
