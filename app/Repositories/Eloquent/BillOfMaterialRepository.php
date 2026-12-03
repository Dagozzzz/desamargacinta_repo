<?php

namespace App\Repositories\Eloquent;

use App\Models\BillOfMaterial;
use App\Models\BillOfMaterialDetail;
use App\Repositories\Contracts\BillOfMaterialRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class BillOfMaterialRepository implements BillOfMaterialRepositoryInterface
{
    protected BillOfMaterial $model;

    public function __construct(BillOfMaterial $model)
    {
        $this->model = $model;
    }

    public function getPaginated(int $perPage = 10, ?string $search = null): LengthAwarePaginator
    {
        $query = $this->model->with(['details', 'produk']);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_bom', 'like', "%{$search}%")
                  ->orWhere('nama_bom', 'like', "%{$search}%")
                  ->orWhere('satuan', 'like', "%{$search}%")
                  ->orWhereHas('produk', function ($sub) use ($search) {
                      $sub->where('nama_produk', 'like', "%{$search}%");
                  })
                  ->orWhereHas('details', function ($sub) use ($search) {
                      $sub->where('nama_bahan_baku', 'like', "%{$search}%");
                  });
            });
        }

        return $query->orderBy('id', 'desc')->paginate($perPage)->withQueryString();
    }

    public function getAll(): Collection
    {
        return $this->model->with(['details', 'produk'])->orderBy('id', 'desc')->get();
    }

    public function findById(int $id): ?BillOfMaterial
    {
        return $this->model->with(['details.bahanBaku', 'produk', 'btklItems', 'bopItems'])->findOrFail($id);
    }

    public function create(array $data): BillOfMaterial
    {
        return DB::transaction(function () use ($data) {
            $bom = $this->model->create([
                'kode_bom'   => $data['kode_bom'] ?? $this->generateKodeBOM(),
                'nama_bom'   => $data['nama_bom'],
                'id_produk'  => !empty($data['id_produk']) ? (int) $data['id_produk'] : null,
                'kuantitas'  => $data['kuantitas'] ?? 1.00,
                'satuan'     => $data['satuan'] ?? 'Unit',
                'status'     => $data['status'] ?? 'aktif',
                'keterangan' => $data['keterangan'] ?? null,
            ]);

            if (!empty($data['components']) && is_array($data['components'])) {
                foreach ($data['components'] as $comp) {
                    $jumlah = (float) ($comp['jumlah_kebutuhan'] ?? 0);
                    $harga  = (float) ($comp['harga_satuan'] ?? 0);
                    $subtotal = $jumlah * $harga;

                    $bom->details()->create([
                        'id_bahan_baku'    => !empty($comp['id_bahan_baku']) ? (int) $comp['id_bahan_baku'] : null,
                        'nama_bahan_baku'  => $comp['nama_bahan_baku'],
                        'jumlah_kebutuhan' => $jumlah,
                        'satuan'           => $comp['satuan'] ?? 'Pcs',
                        'harga_satuan'     => $harga,
                        'subtotal_biaya'   => $subtotal,
                        'keterangan'       => $comp['keterangan'] ?? null,
                    ]);
                }
            }

            return $bom->fresh(['details', 'produk']);
        });
    }

    public function update(int $id, array $data): BillOfMaterial
    {
        return DB::transaction(function () use ($id, $data) {
            $bom = $this->findById($id);

            $bom->update([
                'nama_bom'   => $data['nama_bom'],
                'id_produk'  => !empty($data['id_produk']) ? (int) $data['id_produk'] : null,
                'kuantitas'  => $data['kuantitas'] ?? 1.00,
                'satuan'     => $data['satuan'] ?? 'Unit',
                'status'     => $data['status'] ?? 'aktif',
                'keterangan' => $data['keterangan'] ?? null,
            ]);

            // Hapus detail lama dan ganti dengan detail baru
            $bom->details()->delete();

            if (!empty($data['components']) && is_array($data['components'])) {
                foreach ($data['components'] as $comp) {
                    $jumlah = (float) ($comp['jumlah_kebutuhan'] ?? 0);
                    $harga  = (float) ($comp['harga_satuan'] ?? 0);
                    $subtotal = $jumlah * $harga;

                    $bom->details()->create([
                        'id_bahan_baku'    => !empty($comp['id_bahan_baku']) ? (int) $comp['id_bahan_baku'] : null,
                        'nama_bahan_baku'  => $comp['nama_bahan_baku'],
                        'jumlah_kebutuhan' => $jumlah,
                        'satuan'           => $comp['satuan'] ?? 'Pcs',
                        'harga_satuan'     => $harga,
                        'subtotal_biaya'   => $subtotal,
                        'keterangan'       => $comp['keterangan'] ?? null,
                    ]);
                }
            }

            return $bom->fresh(['details', 'produk']);
        });
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $bom = $this->findById($id);
            // Cascade delete details
            $bom->details()->delete();
            return $bom->delete();
        });
    }

    public function generateKodeBOM(): string
    {
        $lastBom = $this->model->orderBy('id', 'desc')->first();
        $nextNumber = $lastBom ? ($lastBom->id + 1) : 1;
        return 'BOM-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
