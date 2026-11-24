<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\StoreSaleRequest;
use App\Http\Resources\CashierProductResource;
use App\Models\Produk;
use App\Services\ExpenseService;
use App\Services\SalesService;
use App\Services\VoiceTranscriptParser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

// Implementasi API Kasir Visual & Sinkronisasi Offline (AK-01, AK-04, KF-009 s.d. KF-015)
class PosApiController extends Controller
{
    protected SalesService $salesService;
    protected ExpenseService $expenseService;
    protected VoiceTranscriptParser $voiceParser;

    public function __construct(SalesService $salesService, ExpenseService $expenseService, VoiceTranscriptParser $voiceParser)
    {
        $this->salesService = $salesService;
        $this->expenseService = $expenseService;
        $this->voiceParser = $voiceParser;
    }

    /**
     * Katalog Produk Kasir Visual (AK-01: Load cepat < 1.5 detik, tanpa data sensitif laba/HPP - AK-05)
     */
    public function catalog(Request $request): JsonResponse
    {
        $idUmkm = $request->user()->id_umkm ?? 1;

        $products = Produk::where('id_umkm', $idUmkm)
            ->where('status_aktif', true)
            ->get();

        return response()->json([
            'success' => true,
            'data' => CashierProductResource::collection($products),
        ]);
    }

    /**
     * Simpan Penjualan / Sinkronisasi Offline Tunggal (KF-012, AK-04, ERR-OFF-02)
     */
    public function checkout(StoreSaleRequest $request): JsonResponse
    {
        $user = $request->user();
        $payload = $request->validated();
        $payload['id_umkm'] = $user->id_umkm ?? 1;
        $payload['id_user'] = $user->id_user;

        $sale = $this->salesService->createSale($payload);

        return response()->json([
            'success' => true,
            'message' => 'Transaksi penjualan berhasil disimpan.',
            'data' => [
                'id_penjualan' => $sale->id_penjualan,
                'nomor_transaksi' => $sale->nomor_transaksi,
                'client_uuid' => $sale->client_uuid,
                'tanggal' => $sale->tanggal->toDateString(),
                'total_transaksi' => (float) $sale->total_transaksi,
                'uang_diterima' => (float) $sale->uang_diterima,
                'kembalian' => (float) $sale->kembalian,
                'metode_bayar' => $sale->metode_bayar,
                'status' => $sale->status,
            ],
        ]);
    }

    /**
     * Batch Sinkronisasi Antrean Offline Kasir (AK-04, ERR-OFF-03)
     */
    public function batchSync(Request $request): JsonResponse
    {
        $user = $request->user();
        $transactions = $request->input('transactions', []);

        $results = [];
        foreach ($transactions as $tx) {
            try {
                $tx['id_umkm'] = $user->id_umkm ?? 1;
                $tx['id_user'] = $user->id_user;
                $sale = $this->salesService->createSale($tx);
                $results[] = [
                    'client_uuid' => $tx['client_uuid'] ?? null,
                    'status' => 'synced',
                    'nomor_transaksi' => $sale->nomor_transaksi,
                ];
            } catch (\Throwable $e) {
                $results[] = [
                    'client_uuid' => $tx['client_uuid'] ?? null,
                    'status' => 'error',
                    'message' => $e->getMessage(),
                ];
            }
        }

        return response()->json([
            'success' => true,
            'synced_count' => count(array_filter($results, fn($r) => $r['status'] === 'synced')),
            'results' => $results,
        ]);
    }

    /**
     * Simpan Beban Operasional Cepat (KF-014, KF-015)
     */
    public function storeExpense(StoreExpenseRequest $request): JsonResponse
    {
        $user = $request->user();
        $idUmkm = $user->id_umkm ?? 1;

        $beban = $this->expenseService->recordExpense(
            $idUmkm,
            $request->input('kategori'),
            $request->input('nominal'),
            $request->input('keterangan', ''),
            $request->input('sumber', 'manual'),
            $user,
            $request->input('tanggal')
        );

        return response()->json([
            'success' => true,
            'message' => 'Pengeluaran operasional berhasil dicatat.',
            'data' => $beban,
        ]);
    }

    /**
     * Parser Transkripsi Suara (KF-015, AK-03)
     */
    public function parseVoice(Request $request): JsonResponse
    {
        $transcript = $request->input('transcript', '');
        $parsed = $this->voiceParser->parse($transcript);

        return response()->json([
            'success' => true,
            'data' => $parsed,
        ]);
    }
}
