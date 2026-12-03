<?php

namespace App\Repositories\Eloquent;

use App\Models\BiayaOverheadPabrik;
use App\Repositories\Contracts\BiayaOverheadPabrikRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class BiayaOverheadPabrikRepository implements BiayaOverheadPabrikRepositoryInterface
{
    protected BiayaOverheadPabrik $model;

    public function __construct(BiayaOverheadPabrik $model)
    {
        $this->model = $model;
    }

    public function getPaginated(int $perPage = 10, ?string $search = null): LengthAwarePaginator
    {
        $query = $this->model->newQuery();

        if (!empty($search)) {
            $query->where('komponen_biaya', 'like', "%{$search}%");
        }

        return $query->orderBy('id_bop', 'desc')->paginate($perPage)->withQueryString();
    }

    public function getAll(): Collection
    {
        return $this->model->orderBy('komponen_biaya', 'asc')->get();
    }

    public function findById(int $id): ?BiayaOverheadPabrik
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): BiayaOverheadPabrik
    {
        $nominal = $data['total_biaya'] ?? $data['nominal'] ?? 0.00;
        return $this->model->create([
            'komponen_biaya' => $data['komponen_biaya'],
            'total_biaya'    => $nominal,
            'nominal'        => $nominal,
            'jenis_biaya'    => $data['jenis_biaya'] ?? 'variabel',
        ]);
    }

    public function update(int $id, array $data): BiayaOverheadPabrik
    {
        $item = $this->findById($id);
        $nominal = $data['total_biaya'] ?? $data['nominal'] ?? 0.00;
        $item->update([
            'komponen_biaya' => $data['komponen_biaya'],
            'total_biaya'    => $nominal,
            'nominal'        => $nominal,
        ]);
        return $item;
    }

    public function delete(int $id): bool
    {
        $item = $this->findById($id);
        return (bool) $item->delete();
    }
}
