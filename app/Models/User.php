<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Implementasi Bab 11 PRD & AK-05: Model Pengguna dengan Pemetaan Password Hash & Role
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_umkm',
        'email',
        'username',
        'password_hash',
        'nama_lengkap',
        'role',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    protected $casts = [
        'role' => 'string',
    ];

    /**
     * Override otentikasi default Laravel untuk menggunakan kolom password_hash
     */
    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function isPemilik(): bool
    {
        return $this->role === 'pemilik';
    }

    public function isKasir(): bool
    {
        return $this->role === 'kasir';
    }

    public function isAdminDesa(): bool
    {
        return $this->role === 'admin_desa';
    }

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class, 'id_umkm', 'id_umkm');
    }

    public function penjualan(): HasMany
    {
        return $this->hasMany(Penjualan::class, 'id_user', 'id_user');
    }

    public function bebanOperasional(): HasMany
    {
        return $this->hasMany(BebanOperasional::class, 'id_user', 'id_user');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'id_user', 'id_user');
    }
}
