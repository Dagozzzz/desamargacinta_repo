<?php

namespace App\Http\Controllers;

use App\Models\Coa;
use App\Models\JurnalUmum;
use Illuminate\Http\Request;

class JurnalController extends Controller
{
    /**
     * Menampilkan Jurnal Umum & Buku Besar dari transaksi Penjualan (INV) dan Pembelian (PBL).
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $sumber = $request->input('sumber'); // 'penjualan', 'pembelian', atau semua

        $query = JurnalUmum::with('coa')
            ->orderBy('tanggal', 'desc')
            ->orderBy('id_jurnal', 'desc');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_bukti', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%")
                  ->orWhere('kode_akun', 'like', "%{$search}%");
            });
        }

        if ($sumber === 'penjualan') {
            $query->where(function ($q) {
                $q->where('nomor_bukti', 'like', 'INV-%')
                  ->orWhere('nomor_bukti', 'like', 'TRX-%');
            });
        } elseif ($sumber === 'pembelian') {
            $query->where('nomor_bukti', 'like', 'PBL-%');
        }

        $jurnals = $query->paginate(20)->withQueryString();

        $totalDebit = JurnalUmum::sum('debit');
        $totalKredit = JurnalUmum::sum('kredit');

        return view('jurnal.index', compact(
            'jurnals',
            'search',
            'sumber',
            'totalDebit',
            'totalKredit'
        ));
    }

    /**
     * Menampilkan Buku Besar per Akun (COA) lengkap dengan Saldo Berjalan.
     */
    public function bukuBesar(Request $request)
    {
        $kodeAkun = $request->input('kode_akun');
        $daftarAkun = Coa::orderBy('kode_akun', 'asc')->get();

        $selectedAkun = $kodeAkun
            ? $daftarAkun->firstWhere('kode_akun', $kodeAkun)
            : $daftarAkun->first();

        $entries = collect();
        $saldoAkhir = 0;

        if ($selectedAkun) {
            $rawEntries = JurnalUmum::where('kode_akun', $selectedAkun->kode_akun)
                ->orderBy('tanggal', 'asc')
                ->orderBy('id_jurnal', 'asc')
                ->get();

            $runningBalance = 0;
            $isDebitNormal = ($selectedAkun->posisi_normal ?? 'debit') === 'debit';

            $entries = $rawEntries->map(function ($row) use (&$runningBalance, $isDebitNormal) {
                $debit = (float) $row->debit;
                $kredit = (float) $row->kredit;

                if ($isDebitNormal) {
                    $runningBalance += ($debit - $kredit);
                } else {
                    $runningBalance += ($kredit - $debit);
                }

                $row->saldo_berjalan = $runningBalance;
                return $row;
            });

            $saldoAkhir = $runningBalance;
        }

        return view('jurnal.buku_besar', compact(
            'daftarAkun',
            'selectedAkun',
            'entries',
            'saldoAkhir'
        ));
    }
}
