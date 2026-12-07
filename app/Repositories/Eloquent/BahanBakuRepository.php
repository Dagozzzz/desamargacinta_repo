<?php

namespace App\Repositories\Eloquent;

use App\Models\BahanBaku;
use App\Models\DetailBom;
use App\Models\Umkm;
use App\Repositories\Contracts\BahanBakuRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class BahanBakuRepository implements BahanBakuRepositoryInterface
{
    protected BahanBaku $model;

    public function __construct(BahanBaku $model)
    {
        $this->model = $model;
    }

    public function getPaginated(int $perPage = 10, ?string $search = null): LengthAwarePaginator
    {
        $query = $this->model->newQuery();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_bahan_baku', 'like', "%{$search}%")
                  ->orWhere('satuan', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('id_bahan_baku', 'desc')->paginate($perPage)->withQueryString();
    }

    public function getAll(): Collection
    {
        return $this->model->orderBy('nama_bahan_baku', 'asc')->get();
    }

    public function findById(int $id): ?BahanBaku
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): BahanBaku
    {
        return DB::transaction(function () use ($data) {
            // Jika id_detail_bom belum ditentukan, buatkan record detail_bom default agar aman bagi foreign key
            $idDetailBom = $data['id_detail_bom'] ?? null;

            if (empty($idDetailBom)) {
                $detailBom = DetailBom::create([
                    'nama_bahan_baku'  => $data['nama_bahan_baku'],
                    'jumlah_kebutuhan' => 1.00,
                    'satuan'           => $data['satuan'],
                    'harga_satuan'     => $data['harga_beli'] ?? 0.00,
                ]);
                $idDetailBom = $detailBom->id_detail_bom;
            }

            return $this->model->create([
                'id_umkm'         => Umkm::defaultId(),
                'kode_bahan'      => 'BB-' . strtoupper(substr(uniqid(), -6)),
                'id_detail_bom'   => $idDetailBom,
                'nama_bahan_baku' => $data['nama_bahan_baku'],
                'satuan'          => $data['satuan'],
                'harga_beli'      => $data['harga_beli'] ?? 0.00,
                'harga_satuan'    => $data['harga_beli'] ?? 0.00,
                'stok'            => $data['stok'] ?? 0.00,
            ]);
        });
    }

    public function update(int $id, array $data): BahanBaku
    {
        $item = $this->findById($id);
        $item->update([
            'nama_bahan_baku' => $data['nama_bahan_baku'],
            'satuan'          => $data['satuan'],
            'harga_beli'      => $data['harga_beli'] ?? 0.00,
        ]);
        return $item;
    }

    public function delete(int $id): bool
    {
        $item = $this->findById($id);
        return (bool) $item->delete();
    }
}
