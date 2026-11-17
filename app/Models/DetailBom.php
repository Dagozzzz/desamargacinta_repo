<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailBom extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database
     *
     * @var string
     */
    protected $table = 'detail_bom';

    /**
     * Primary key tabel
     *
     * @var string
     */
    protected $primaryKey = 'id_detail_bom';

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
        'jumlah_kebutuhan',
        'satuan',
        'nama_bahan_baku',
        'harga_satuan',
    ];

    /**
     * Casting tipe data atribut
     *
     * @var array<string, string>
     */
    protected $casts = [
        'jumlah_kebutuhan' => 'decimal:2',
        'harga_satuan' => 'decimal:2',
    ];

    /**
     * Atribut tambahan yang otomatis disertakan dalam array / JSON
     *
     * @var array<int, string>
     */
    protected $appends = [
        'total_biaya_bahan',
    ];

    /**
     * Accessor untuk atribut turunan 'Total_Biaya_Bahan' sesuai ERD:
     * Total Biaya Bahan = Jumlah Kebutuhan * Harga Satuan
     *
     * @return float
     */
    public function getTotalBiayaBahanAttribute(): float
    {
        $jumlah = (float) ($this->attributes['jumlah_kebutuhan'] ?? 0);
        $harga  = (float) ($this->attributes['harga_satuan'] ?? 0);

        return round($jumlah * $harga, 2);
    }

    /**
     * Relasi ke BOM (1 Detail BOM dapat dirujuk oleh BOM)
     */
    public function bom()
    {
        return $this->hasMany(Bom::class, 'id_detail_bom', 'id_detail_bom');
    }

    /**
     * Relasi ke Bahan Baku (1 Detail BOM dapat berelasi dengan Bahan Baku)
     */
    public function bahanBaku()
    {
        return $this->hasMany(BahanBaku::class, 'id_detail_bom', 'id_detail_bom');
    }
}
