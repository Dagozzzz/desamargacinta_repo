<?php

namespace App\Repositories\Contracts;

use App\Models\BiayaOverheadPabrik;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface BiayaOverheadPabrikRepositoryInterface
{
    public function getPaginated(int $perPage = 10, ?string $search = null, ?int $bomId = null): LengthAwarePaginator;
    public function getAll(): Collection;
    public function findById(int $id): ?BiayaOverheadPabrik;
    public function create(array $data): BiayaOverheadPabrik;
    public function update(int $id, array $data): BiayaOverheadPabrik;
    public function delete(int $id): bool;
}
