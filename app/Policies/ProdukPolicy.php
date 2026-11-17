<?php

namespace App\Policies;

use App\Models\Produk;
use App\Models\User;

// Implementasi Bab 4.1 PRD & AK-05: Policy Perlindungan Resep & Biaya Sensitif
class ProdukPolicy
{
    /**
     * Siapa saja (pemilik, kasir) boleh melihat daftar produk di kasir visual
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Hanya pemilik yang boleh melihat formula resep BOM dan rincian HPP (AK-05, G-04)
     */
    public function viewBom(User $user, Produk $produk): bool
    {
        return $user->isPemilik() && $user->id_umkm === $produk->id_umkm;
    }

    /**
     * Hanya pemilik yang boleh menambah/mengubah produk dan HPP
     */
    public function create(User $user): bool
    {
        return $user->isPemilik();
    }

    public function update(User $user, Produk $produk): bool
    {
        return $user->isPemilik() && $user->id_umkm === $produk->id_umkm;
    }

    public function delete(User $user, Produk $produk): bool
    {
        return $user->isPemilik() && $user->id_umkm === $produk->id_umkm;
    }
}
