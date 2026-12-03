<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    public $timestamps = false;

    protected $fillable = [
        'id_umkm',
        'id_bom',
        'nama_produk',
        'kategori',
        'harga_jual',
        'stok',
        'jumlah_produk',
        'satuan',
        'gambar_url',
        'status_aktif',
    ];

    protected $casts = [
        'id_umkm'       => 'integer',
        'id_bom'        => 'integer',
        'harga_jual'    => 'decimal:2',
        'stok'          => 'decimal:2',
        'jumlah_produk' => 'integer',
        'status_aktif'  => 'boolean',
    ];

    /**
     * Relasi ke BOM tradisional (tabel bom)
     */
    public function bom(): BelongsTo
    {
        return $this->belongsTo(Bom::class, 'id_bom', 'id_bom');
    }

    /**
     * Relasi ke Bill of Material (tabel bills_of_material)
     */
    public function billsOfMaterial(): HasMany
    {
        return $this->hasMany(BillOfMaterial::class, 'id_produk', 'id_produk');
    }
}
