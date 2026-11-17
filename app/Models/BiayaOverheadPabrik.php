<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BiayaOverheadPabrik extends Model
{
    use HasFactory;

    protected $table = 'biaya_overhead_pabrik';
    protected $primaryKey = 'id_bop';
    public $timestamps = false;

    protected $fillable = [
        'komponen_biaya',
        'total_biaya',
    ];

    protected $casts = [
        'total_biaya' => 'decimal:2',
    ];
}
