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

    public function getPaginated(int $perPage = 10, ?string $search = null, ?int $bomId = null): LengthAwarePaginator
    {
        $query = $this->model->with(['billOfMaterial.details', 'billOfMaterial.produk']);

        if (!empty($bomId)) {
            $query->where('bill_of_material_id', $bomId);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('komponen_biaya', 'like', "%{$search}%")
                  ->orWhereHas('billOfMaterial', function ($bomQuery) use ($search) {
                      $bomQuery->where('kode_bom', 'like', "%{$search}%")
                               ->orWhere('nama_bom', 'like', "%{$search}%");
                  });
            });
        }

        return $query->orderBy('id_bop', 'desc')->paginate($perPage)->withQueryString();
    }

    public function getAll(): Collection
    {
        return $this->model->with('billOfMaterial')->orderBy('komponen_biaya', 'asc')->get();
    }

    public function findById(int $id): ?BiayaOverheadPabrik
    {
        return $this->model->with(['billOfMaterial.details', 'billOfMaterial.produk'])->findOrFail($id);
    }

    public function create(array $data): BiayaOverheadPabrik
    {
        $nominal = $data['total_biaya'] ?? $data['nominal'] ?? 0.00;
        return $this->model->create([
            'bill_of_material_id' => !empty($data['bill_of_material_id']) ? (int) $data['bill_of_material_id'] : null,
            'komponen_biaya'      => $data['komponen_biaya'],
            'total_biaya'         => $nominal,
            'nominal'             => $nominal,
            'jenis_biaya'         => $data['jenis_biaya'] ?? 'variabel',
        ]);
    }

    public function update(int $id, array $data): BiayaOverheadPabrik
    {
        $item = $this->findById($id);
        $nominal = $data['total_biaya'] ?? $data['nominal'] ?? 0.00;
        $item->update([
            'bill_of_material_id' => array_key_exists('bill_of_material_id', $data)
                ? (!empty($data['bill_of_material_id']) ? (int) $data['bill_of_material_id'] : null)
                : $item->bill_of_material_id,
            'komponen_biaya'      => $data['komponen_biaya'],
            'jenis_biaya'         => $data['jenis_biaya'] ?? $item->jenis_biaya ?? 'variabel',
            'total_biaya'         => $nominal,
            'nominal'             => $nominal,
        ]);
        return $item;
    }

    public function delete(int $id): bool
    {
        $item = $this->findById($id);
        return (bool) $item->delete();
    }
}
