<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bom extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database
     *
     * @var string
     */
    protected $table = 'bom';

    /**
     * Primary key tabel
     *
     * @var string
     */
    protected $primaryKey = 'id_bom';

    /**
     * Format auto incrementing
     *
     * @var bool
     */
    public $incrementing = true;

    /**
     * Tabel tidak menggunakan kolom created_at dan updated_at
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Atribut yang dapat diisi secara massal
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_detail_bom',
        'nama_item',
        'kuantitas',
        'satuan',
    ];

    /**
     * Casting tipe data atribut
     *
     * @var array<string, string>
     */
    protected $casts = [
        'id_detail_bom' => 'integer',
        'kuantitas' => 'decimal:2',
    ];

    /**
     * Atribut tambahan
     *
     * @var array<int, string>
     */
    protected $appends = [
        'total_biaya',
    ];

    /**
     * Relasi ke Detail BOM (BOM merujuk ke Detail BOM via id_detail_bom)
     */
    public function detailBom()
    {
        return $this->belongsTo(DetailBom::class, 'id_detail_bom', 'id_detail_bom');
    }

    /**
     * Relasi ke Produk (Produk merujuk ke BOM via id_bom)
     */
    public function produk()
    {
        return $this->hasMany(Produk::class, 'id_bom', 'id_bom');
    }

    /**
     * Accessor total biaya bahan baku dari Detail BOM
     */
    public function getTotalBiayaAttribute(): float
    {
        return $this->detailBom ? $this->detailBom->total_biaya_bahan : 0.00;
    }
}
