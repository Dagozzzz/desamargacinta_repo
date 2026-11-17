<?php

namespace App\Repositories\Contracts;

use App\Models\BillOfMaterial;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface BillOfMaterialRepositoryInterface
{
    /**
     * Mengambil semua BOM dengan pagination dan pencarian
     */
    public function getPaginated(int $perPage = 10, ?string $search = null): LengthAwarePaginator;

    /**
     * Mengambil semua BOM
     */
    public function getAll(): Collection;

    /**
     * Mencari BOM berdasarkan ID
     */
    public function findById(int $id): ?BillOfMaterial;

    /**
     * Membuat data BOM baru beserta detail komponennya
     */
    public function create(array $data): BillOfMaterial;

    /**
     * Memperbarui data BOM beserta detail komponennya
     */
    public function update(int $id, array $data): BillOfMaterial;

    /**
     * Menghapus data BOM beserta rincian detailnya
     */
    public function delete(int $id): bool;

    /**
     * Generate Kode BOM otomatis (misal: BOM-0001)
     */
    public function generateKodeBOM(): string;
}
