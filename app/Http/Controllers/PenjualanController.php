<?php

namespace App\Http\Controllers;

use App\Exceptions\SalesTransactionException;
use App\Http\Requests\StoreSaleRequest;
use App\Models\Penjualan;
use App\Models\Umkm;
use App\Models\User;
use App\Services\SalesService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PenjualanController extends Controller
{
    protected SalesService $salesService;

    public function __construct(SalesService $salesService)
    {
        $this->salesService = $salesService;
    }

    /**
     * Menampilkan daftar transaksi penjualan yang berasal dari Kasir Virtual.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $metode = $request->input('metode');

        $query = Penjualan::with(['detailPenjualan.produk', 'user'])
            ->orderBy('id_penjualan', 'desc');

        if (!empty($search)) {
            $query->where('nomor_transaksi', 'like', "%{$search}%");
        }

        if (!empty($metode) && in_array($metode, ['TUNAI', 'QRIS'])) {
            $query->where('metode_bayar', $metode);
        }

        $penjualans = $query->paginate(15)->withQueryString();

        $totalTransaksi = Penjualan::where('status', '!=', 'void')->count();
        $totalOmzet = Penjualan::where('status', '!=', 'void')->sum('total_transaksi');
        $omzetTunai = Penjualan::where('status', '!=', 'void')->where('metode_bayar', 'TUNAI')->sum('total_transaksi');
        $omzetQris = Penjualan::where('status', '!=', 'void')->where('metode_bayar', 'QRIS')->sum('total_transaksi');

        return view('penjualan.index', compact(
            'penjualans',
            'search',
            'metode',
            'totalTransaksi',
            'totalOmzet',
            'omzetTunai',
            'omzetQris'
        ));
    }

    /**
     * Menampilkan detail satu transaksi penjualan.
     */
    public function show($id)
    {
        $penjualan = Penjualan::with(['detailPenjualan.produk', 'user'])->findOrFail($id);

        return view('penjualan.show', compact('penjualan'));
    }

    /**
     * Menyimpan transaksi penjualan dari Kasir Virtual (Web Session).
     */
    public function checkout(StoreSaleRequest $request): JsonResponse
    {
        $idUmkm = Umkm::defaultId();
        $user = Auth::user() ?? User::first();
        if (!$user) {
            $user = User::firstOrCreate(
                ['email' => 'bu_ani@gmail.com'],
                [
                    'id_umkm'       => $idUmkm,
                    'username'      => 'bu_ani@gmail.com',
                    'password_hash' => Hash::make('password123'),
                    'nama_lengkap'  => 'Bu Ani (Pemilik Usaha)',
                    'role'          => 'pemilik',
                ]
            );
        }

        $payload = $request->validated();
        $payload['id_umkm'] = $user->id_umkm ?? $idUmkm;
        $payload['id_user'] = $user->id_user;

        try {
            $sale = $this->salesService->createSale($payload);
        } catch (SalesTransactionException $e) {
            return response()->json([
                'success'    => false,
                'error_code' => $e->getErrorCode(),
                'message'    => $e->getMessage(),
            ], $e->getHttpStatusCode());
        }

        $updatedStocks = $sale->detailPenjualan->mapWithKeys(function ($detail) {
            return [$detail->id_produk => (float) ($detail->produk->stok ?? $detail->produk->jumlah_produk ?? 0)];
        });

        return response()->json([
            'success' => true,
            'message' => 'Transaksi penjualan berhasil disimpan.',
            'data' => [
                'id_penjualan'    => $sale->id_penjualan,
                'nomor_transaksi' => $sale->nomor_transaksi,
                'client_uuid'     => $sale->client_uuid,
                'tanggal'         => $sale->tanggal->toDateString(),
                'total_transaksi' => (float) $sale->total_transaksi,
                'uang_diterima'   => (float) $sale->uang_diterima,
                'kembalian'       => (float) $sale->kembalian,
                'metode_bayar'    => $sale->metode_bayar,
                'status'          => $sale->status,
                'updated_stocks'  => $updatedStocks,
            ],
        ]);
    }
}
