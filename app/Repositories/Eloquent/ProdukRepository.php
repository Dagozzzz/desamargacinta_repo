<?php

namespace App\Repositories\Eloquent;

use App\Models\Produk;
use App\Models\Bom;
use App\Repositories\Contracts\ProdukRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ProdukRepository implements ProdukRepositoryInterface
{
    protected Produk $model;

    public function __construct(Produk $model)
    {
        $this->model = $model;
    }

    public function getPaginated(int $perPage = 10, ?string $search = null): LengthAwarePaginator
    {
        $query = $this->model->with(['bom', 'billsOfMaterial']);

        if (!empty($search)) {
            $query->where('nama_produk', 'like', "%{$search}%");
        }

        return $query->orderBy('id_produk', 'desc')->paginate($perPage)->withQueryString();
    }

    public function getAll(): Collection
    {
        return $this->model->orderBy('nama_produk', 'asc')->get();
    }

    public function findById(int $id): ?Produk
    {
        return $this->model->with(['bom', 'billsOfMaterial.details'])->findOrFail($id);
    }

    public function create(array $data): Produk
    {
        return DB::transaction(function () use ($data) {
            $idBom = $data['id_bom'] ?? null;

            // Jika id_bom kosong tapi ada BOM di database, hubungkan ke BOM pertama
            if (empty($idBom)) {
                $firstBom = Bom::first();
                $idBom = $firstBom ? $firstBom->id_bom : 1;
            }

            return $this->model->create([
                'id_umkm'       => 1,
                'id_bom'        => $idBom,
                'nama_produk'   => $data['nama_produk'],
                'jumlah_produk' => (int) ($data['jumlah_produk'] ?? 0),
                'kategori'      => $data['kategori'] ?? 'pangan',
                'harga_jual'    => $data['harga_jual'] ?? 0.00,
                'stok'          => (float) ($data['jumlah_produk'] ?? $data['stok'] ?? 0.00),
                'satuan'        => $data['satuan'] ?? 'buah',
                'status_aktif'  => true,
            ]);
        });
    }

    public function update(int $id, array $data): Produk
    {
        $item = $this->findById($id);
        $item->update([
            'id_bom'        => $data['id_bom'] ?? $item->id_bom,
            'nama_produk'   => $data['nama_produk'],
            'jumlah_produk' => (int) ($data['jumlah_produk'] ?? $item->jumlah_produk),
        ]);
        return $item;
    }

    public function delete(int $id): bool
    {
        $item = $this->findById($id);
        return (bool) $item->delete();
    }
}
