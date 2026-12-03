<?php

namespace App\Repositories\Eloquent;

use App\Models\Produk;
use App\Models\Bom;
use App\Models\Umkm;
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

        return $query->orderBy('id_produk', 'asc')->paginate($perPage)->withQueryString();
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

            // Jika id_bom kosong tapi ada BOM di database, hubungkan ke BOM pertama (opsional)
            if (empty($idBom)) {
                $firstBom = Bom::first();
                $idBom = $firstBom ? $firstBom->id_bom : null;
            }

            $jumlah = (int) ($data['jumlah_produk'] ?? $data['stok'] ?? 0);

            return $this->model->create([
                'id_umkm'       => Umkm::defaultId(),
                'id_bom'        => $idBom,
                'nama_produk'   => $data['nama_produk'],
                'kategori'      => $data['kategori'] ?? 'pangan',
                'harga_jual'    => $data['harga_jual'] ?? 0.00,
                'stok'          => $jumlah,
                'jumlah_produk' => $jumlah,
                'satuan'        => $data['satuan'] ?? 'unit',
                'status_aktif'  => $data['status_aktif'] ?? true,
            ]);
        });
    }

    public function update(int $id, array $data): Produk
    {
        $item = $this->findById($id);
        $jumlah = (int) ($data['jumlah_produk'] ?? $data['stok'] ?? $item->jumlah_produk);
        $item->update([
            'id_bom'        => array_key_exists('id_bom', $data) ? $data['id_bom'] : $item->id_bom,
            'nama_produk'   => $data['nama_produk'],
            'kategori'      => $data['kategori'] ?? $item->kategori ?? 'pangan',
            'harga_jual'    => array_key_exists('harga_jual', $data) ? (float) ($data['harga_jual'] ?? 0) : $item->harga_jual,
            'stok'          => $jumlah,
            'jumlah_produk' => $jumlah,
            'satuan'        => $data['satuan'] ?? $item->satuan ?? 'unit',
        ]);
        return $item;
    }

    public function delete(int $id): bool
    {
        $item = $this->findById($id);
        return (bool) $item->delete();
    }
}
