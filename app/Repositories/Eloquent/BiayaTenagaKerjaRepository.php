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

    public function getPaginated(int $perPage = 10, ?string $search = null, ?int $bomId = null): LengthAwarePaginator
    {
        $query = $this->model->with(['billOfMaterial.details', 'billOfMaterial.produk']);

        if (!empty($bomId)) {
            $query->where('bill_of_material_id', $bomId);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('pekerja', 'like', "%{$search}%")
                  ->orWhere('peran_pekerja', 'like', "%{$search}%")
                  ->orWhereHas('billOfMaterial', function ($bomQuery) use ($search) {
                      $bomQuery->where('kode_bom', 'like', "%{$search}%")
                               ->orWhere('nama_bom', 'like', "%{$search}%");
                  });
            });
        }

        return $query->orderBy('id_btkl', 'desc')->paginate($perPage)->withQueryString();
    }

    public function getAll(): Collection
    {
        return $this->model->with('billOfMaterial')->orderBy('pekerja', 'asc')->get();
    }

    public function findById(int $id): ?BiayaTenagaKerja
    {
        return $this->model->with(['billOfMaterial.details', 'billOfMaterial.produk'])
            ->where('id_btkl', $id)
            ->orWhere('id_btk', $id)
            ->firstOrFail();
    }

    public function create(array $data): BiayaTenagaKerja
    {
        $tarif = (float) $data['tarif_per_jam'];
        $jamKerja = isset($data['jam_kerja']) && (float) $data['jam_kerja'] > 0 ? (float) $data['jam_kerja'] : 1.00;
        $totalBtkl = $jamKerja * $tarif;

        $item = $this->model->create([
            'bill_of_material_id' => !empty($data['bill_of_material_id']) ? (int) $data['bill_of_material_id'] : null,
            'pekerja'             => $data['pekerja'],
            'peran_pekerja'       => $data['pekerja'],
            'jam_kerja'           => $jamKerja,
            'tarif_per_jam'       => $tarif,
            'total_btkl'          => $totalBtkl,
        ]);

        // Sinkronkan id_btk dengan primary key auto-increment id_btkl
        $item->id_btk = $item->id_btkl;
        $item->save();

        return $item;
    }

    public function update(int $id, array $data): BiayaTenagaKerja
    {
        $item = $this->findById($id);
        $tarif = (float) $data['tarif_per_jam'];
        $jamKerja = isset($data['jam_kerja']) && (float) $data['jam_kerja'] > 0
            ? (float) $data['jam_kerja']
            : ((float) ($item->jam_kerja ?: 1.00));
        $totalBtkl = $jamKerja * $tarif;

        $item->update([
            'bill_of_material_id' => array_key_exists('bill_of_material_id', $data)
                ? (!empty($data['bill_of_material_id']) ? (int) $data['bill_of_material_id'] : null)
                : $item->bill_of_material_id,
            'pekerja'             => $data['pekerja'],
            'peran_pekerja'       => $data['pekerja'],
            'jam_kerja'           => $jamKerja,
            'tarif_per_jam'       => $tarif,
            'total_btkl'          => $totalBtkl,
        ]);
        return $item;
    }

    public function delete(int $id): bool
    {
        $item = $this->findById($id);
        return (bool) $item->delete();
    }
}
