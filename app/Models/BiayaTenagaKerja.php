<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BiayaTenagaKerja extends Model
{
    use HasFactory;

    protected $table = 'biaya_tenaga_kerja_langsung';
    protected $primaryKey = 'id_btk';
    public $timestamps = false;

    protected $fillable = [
        'pekerja',
        'tarif_per_jam',
    ];

    protected $casts = [
        'tarif_per_jam' => 'decimal:2',
    ];
}
