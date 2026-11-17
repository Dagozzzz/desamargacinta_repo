<?php

namespace App\Repositories\Contracts;

use App\Models\BahanBaku;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface BahanBakuRepositoryInterface
{
    public function getPaginated(int $perPage = 10, ?string $search = null): LengthAwarePaginator;
    public function getAll(): Collection;
    public function findById(int $id): ?BahanBaku;
    public function create(array $data): BahanBaku;
    public function update(int $id, array $data): BahanBaku;
    public function delete(int $id): bool;
}
