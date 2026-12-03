<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Implementasi Ambiguity A-03 & KF-021: Model Entitas UMKM Desa Margacinta
class Umkm extends Model
{
    use HasFactory;

    protected $table = 'umkm';
    protected $primaryKey = 'id_umkm';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama_umkm',
        'nama_pemilik',
        'no_telepon',
        'alamat',
        'qris_image_url',
        'status_aktif',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
    ];

    /**
     * Pastikan selalu tersedia minimal 1 record UMKM default agar foreign key id_umkm aman
     * meskipun database baru saja dijalankan migrate:fresh tanpa seeder.
     */
    public static function defaultId(): int
    {
        $existing = static::query()->orderBy('id_umkm')->first();
        if ($existing) {
            return (int) $existing->id_umkm;
        }

        $umkm = static::firstOrCreate(
            ['id_umkm' => 1],
            [
                'nama_umkm'    => 'UMKM Desa Margacinta',
                'nama_pemilik' => 'Bu Ani',
                'no_telepon'   => '081234567890',
                'alamat'       => 'Desa Margacinta',
                'status_aktif' => true,
            ]
        );

        return (int) $umkm->id_umkm;
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'id_umkm', 'id_umkm');
    }

    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'id_umkm', 'id_umkm');
    }

    public function bahanBaku(): HasMany
    {
        return $this->hasMany(BahanBaku::class, 'id_umkm', 'id_umkm');
    }

    public function penjualan(): HasMany
    {
        return $this->hasMany(Penjualan::class, 'id_umkm', 'id_umkm');
    }

    public function pembelian(): HasMany
    {
        return $this->hasMany(Pembelian::class, 'id_umkm', 'id_umkm');
    }

    public function bebanOperasional(): HasMany
    {
        return $this->hasMany(BebanOperasional::class, 'id_umkm', 'id_umkm');
    }

    public function jurnalUmum(): HasMany
    {
        return $this->hasMany(JurnalUmum::class, 'id_umkm', 'id_umkm');
    }

    public function penomoranHarian(): HasMany
    {
        return $this->hasMany(PenomoranTransaksiHarian::class, 'id_umkm', 'id_umkm');
    }
}
