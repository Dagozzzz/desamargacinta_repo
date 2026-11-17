<?php

namespace App\Repositories\Contracts;

use App\Models\Produk;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ProdukRepositoryInterface
{
    public function getPaginated(int $perPage = 10, ?string $search = null): LengthAwarePaginator;
    public function getAll(): Collection;
    public function findById(int $id): ?Produk;
    public function create(array $data): Produk;
    public function update(int $id, array $data): Produk;
    public function delete(int $id): bool;
}
