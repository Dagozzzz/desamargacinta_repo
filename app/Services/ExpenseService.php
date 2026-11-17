<?php

namespace App\Services;

use App\Models\BebanOperasional;
use App\Models\User;
use App\Support\Rupiah;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

// Implementasi KF-014, KF-015, AB-05 & Ambiguity A-04: Layanan Pencatatan Beban Operasional Fleksibel
class ExpenseService
{
    protected JournalService $journalService;

    // Pemetaan kategori ke COA beban standar (KF-014)
    public const KATEGORI_COA = [
        'Bahan Dapur' => '6101',
        'Gas Elpiji' => '6102',
        'Bensin/Transport' => '6103',
        'Kemasan/Plastik' => '6104',
        'Lain-lain' => '6199',
    ];

    public function __construct(JournalService $journalService)
    {
        $this->journalService = $journalService;
    }

    /**
     * Catat beban operasional harian + jurnal kas otomatis
     */
    public function recordExpense(
        int $idUmkm,
        string $kategori,
        string|int|float $nominal,
        string $keterangan,
        string $sumber = 'manual',
        ?User $user = null,
        ?string $tanggal = null
    ): BebanOperasional {
        if (!array_key_exists($kategori, self::KATEGORI_COA)) {
            $kategori = 'Lain-lain';
        }

        $cleanNominal = Rupiah::parse($nominal);
        if (Rupiah::compare($cleanNominal, '0') <= 0) {
            throw new InvalidArgumentException('Nominal pengeluaran harus lebih besar dari Rp0.');
        }

        // ERR-VOI-06: Peringatan jika melebihi ambang batas wajar harian
        $threshold = config('app.expense_confirmation_threshold', 10000000);
        if ((float) $cleanNominal > $threshold) {
            // Ditangani di request/UI konfirmasi ganda
        }

        $tgl = $tanggal ? Carbon::parse($tanggal)->toDateString() : Carbon::now()->toDateString();
        $kodeAkun = self::KATEGORI_COA[$kategori];
        $idUser = $user ? $user->id_user : 1;

        return DB::transaction(function () use ($idUmkm, $kategori, $cleanNominal, $keterangan, $sumber, $tgl, $kodeAkun, $idUser) {
            $beban = BebanOperasional::create([
                'id_umkm' => $idUmkm,
                'tanggal' => $tgl,
                'kategori' => $kategori,
                'nominal' => $cleanNominal,
                'keterangan' => $keterangan ?: "Beban {$kategori}",
                'sumber' => $sumber,
                'kode_akun' => $kodeAkun,
                'id_user' => $idUser,
            ]);

            $nomorBukti = 'BBN-' . Carbon::parse($tgl)->format('Ymd') . '-' . str_pad((string) $beban->id_beban, 4, '0', STR_PAD_LEFT);

            // Jurnal Beban: Debit 6xxx Beban Terkait, Kredit 1101 Kas (AB-05)
            $this->journalService->recordExpenseJournal(
                $idUmkm,
                $nomorBukti,
                $tgl,
                $kodeAkun,
                $cleanNominal,
                $beban->keterangan
            );

            return $beban;
        }, 3);
    }
}
