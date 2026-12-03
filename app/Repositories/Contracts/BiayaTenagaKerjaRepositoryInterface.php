<?php

namespace App\Repositories\Contracts;

use App\Models\BiayaTenagaKerja;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface BiayaTenagaKerjaRepositoryInterface
{
    public function getPaginated(int $perPage = 10, ?string $search = null, ?int $bomId = null): LengthAwarePaginator;
    public function getAll(): Collection;
    public function findById(int $id): ?BiayaTenagaKerja;
    public function create(array $data): BiayaTenagaKerja;
    public function update(int $id, array $data): BiayaTenagaKerja;
    public function delete(int $id): bool;
}
