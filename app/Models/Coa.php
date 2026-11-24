<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Implementasi Bab 11 PRD & KF-019, AB-05: Model Chart of Accounts (COA)
class Coa extends Model
{
    use HasFactory;

    protected $table = 'coa';
    protected $primaryKey = 'kode_akun';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_akun',
        'nama_akun',
        'jenis_akun', // 'Aset', 'Kewajiban', 'Modal', 'Pendapatan', 'Beban'
    ];

    public function jurnalUmum(): HasMany
    {
        return $this->hasMany(JurnalUmum::class, 'kode_akun', 'kode_akun');
    }

    public function bebanOperasional(): HasMany
    {
        return $this->hasMany(BebanOperasional::class, 'kode_akun', 'kode_akun');
    }
}
