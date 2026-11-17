<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Implementasi Ambiguity A-04 & KF-014, KF-015: Model Beban Operasional Fleksibel (Ikon & Voice Logger)
class BebanOperasional extends Model
{
    use HasFactory;

    protected $table = 'beban_operasional';
    protected $primaryKey = 'id_beban';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_umkm',
        'tanggal',
        'kategori', // 'Bahan Dapur', 'Gas Elpiji', 'Bensin/Transport', 'Kemasan/Plastik', 'Lain-lain'
        'nominal',
        'keterangan',
        'sumber', // 'ikon', 'suara', 'manual'
        'kode_akun',
        'id_user',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nominal' => 'decimal:2',
    ];

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class, 'id_umkm', 'id_umkm');
    }

    public function coa(): BelongsTo
    {
        return $this->belongsTo(Coa::class, 'kode_akun', 'kode_akun');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
