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
            $query->where(function ($q) use ($search) {
                $q->where('pekerja', 'like', "%{$search}%")
                  ->orWhere('peran_pekerja', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('id_btkl', 'desc')->paginate($perPage)->withQueryString();
    }

    public function getAll(): Collection
    {
        return $this->model->orderBy('pekerja', 'asc')->get();
    }

    public function findById(int $id): ?BiayaTenagaKerja
    {
        return $this->model->where('id_btkl', $id)->orWhere('id_btk', $id)->firstOrFail();
    }

    public function create(array $data): BiayaTenagaKerja
    {
        $tarif = (float) $data['tarif_per_jam'];
        $item = $this->model->create([
            'pekerja'       => $data['pekerja'],
            'peran_pekerja' => $data['pekerja'],
            'jam_kerja'     => 1.00,
            'tarif_per_jam' => $tarif,
            'total_btkl'    => $tarif,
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
        $item->update([
            'pekerja'       => $data['pekerja'],
            'peran_pekerja' => $data['pekerja'],
            'tarif_per_jam' => $tarif,
            'total_btkl'    => $tarif,
        ]);
        return $item;
    }

    public function delete(int $id): bool
    {
        $item = $this->findById($id);
        return (bool) $item->delete();
    }
}
