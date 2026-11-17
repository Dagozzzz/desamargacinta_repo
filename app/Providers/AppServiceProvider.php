<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\BillOfMaterialRepositoryInterface;
use App\Repositories\Eloquent\BillOfMaterialRepository;
use App\Repositories\Contracts\BahanBakuRepositoryInterface;
use App\Repositories\Eloquent\BahanBakuRepository;
use App\Repositories\Contracts\ProdukRepositoryInterface;
use App\Repositories\Eloquent\ProdukRepository;
use App\Repositories\Contracts\BiayaTenagaKerjaRepositoryInterface;
use App\Repositories\Eloquent\BiayaTenagaKerjaRepository;
use App\Repositories\Contracts\BiayaOverheadPabrikRepositoryInterface;
use App\Repositories\Eloquent\BiayaOverheadPabrikRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // 1. Bill of Material (BOM)
        $this->app->bind(BillOfMaterialRepositoryInterface::class, BillOfMaterialRepository::class);

        // 2. Bahan Baku (BBB)
        $this->app->bind(BahanBakuRepositoryInterface::class, BahanBakuRepository::class);

        // 3. Produk Jadi
        $this->app->bind(ProdukRepositoryInterface::class, ProdukRepository::class);

        // 4. Biaya Tenaga Kerja Langsung (BTKL)
        $this->app->bind(BiayaTenagaKerjaRepositoryInterface::class, BiayaTenagaKerjaRepository::class);

        // 5. Biaya Overhead Pabrik (BOP)
        $this->app->bind(BiayaOverheadPabrikRepositoryInterface::class, BiayaOverheadPabrikRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
