<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Implementasi Bab 8 AK-06 & Ambiguity A-08, ERR-GRD-01: Model Audit Trail Keamanan
class AuditLog extends Model
{
    use HasFactory;

    protected $table = 'audit_log';
    protected $primaryKey = 'id_audit';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_umkm',
        'id_user',
        'aksi',
        'rincian',
        'ip_address',
    ];

    protected $casts = [
        'rincian' => 'array',
    ];

    /**
     * Audit log bersifat permanen (AK-06)
     */
    protected static function booted(): void
    {
        static::deleting(function (AuditLog $log) {
            throw new \LogicException('AK-06: Catatan audit trail sistem dilarang dihapus.');
        });

        static::updating(function (AuditLog $log) {
            throw new \LogicException('AK-06: Catatan audit trail sistem bersifat read-only.');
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
}
