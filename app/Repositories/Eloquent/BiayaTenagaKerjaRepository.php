<?php

namespace App\Repositories\Eloquent;

use App\Models\BiayaTenagaKerja; 
use App\Repositories\Contracts\BiayaTenagaKerjaRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class BiayaTenagaKerjaRepository implements BiayaTenagaKerjaRepositoryInterface
{
    protected BiayaTenagaKerja $model;

    public function __construct(BiayaTenagaKerja $model)
    {
        $this->model = $model;
    }

    public function getPaginated(int $perPage = 10, ?string $search = null): LengthAwarePaginator
    {
        $query = $this->model->newQuery();

        if (!empty($search)) {
            $query->where('pekerja', 'like', "%{$search}%");
        }

        return $query->orderBy('id_btk', 'desc')->paginate($perPage)->withQueryString();
    }

    public function getAll(): Collection
    {
        return $this->model->orderBy('pekerja', 'asc')->get();
    }

    public function findById(int $id): ?BiayaTenagaKerja
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): BiayaTenagaKerja
    {
        return $this->model->create([
            'pekerja'       => $data['pekerja'],
            'tarif_per_jam' => $data['tarif_per_jam'],
        ]);
    }

    public function update(int $id, array $data): BiayaTenagaKerja
    {
        $item = $this->findById($id);
        $item->update([
            'pekerja'       => $data['pekerja'],
            'tarif_per_jam' => $data['tarif_per_jam'],
        ]);
        return $item;
    }

    public function delete(int $id): bool
    {
        $item = $this->findById($id);
        return (bool) $item->delete();
    }
}
