<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengalihanPenumpangController extends Controller
{
    public function index()
    {
        return view('dashboard.pengalihan-penumpang');
    }

    public function data(Request $request)
    {
        /*
         * =========================
         * FILTER OPSIONAL
         * =========================
         */
        $start  = $request->start_date;
        $end    = $request->end_date;
        $search = $request->search;

        /*
         * =========================
         * BASE QUERY (WAJIB)
         * =========================
         */
        $base = DB::table('lkp')
            ->where('unit_pic', 'PUSDALYAN')
            ->where('jenis', 'LAPORAN');

        if ($start && $end) {
            $base->whereBetween('tanggal_kasus', [$start, $end]);
        }

        if ($search) {
            $base->where('kategori', 'ILIKE', "%{$search}%");
        }

        /*
         * =========================
         * SUMMARY CARD
         * =========================
         */
        $summary = [
            'total' => (clone $base)->count(),
            'closed' => (clone $base)->where('status', 'CLOSED')->count(),
            'open' => (clone $base)->where('status', 'OPEN')->count(),
            'belum_direspon' => (clone $base)->where('direspon', 'Tidak')->count(),
        ];

        /*
         * =========================
         * ALASAN PENGALIHAN PENUMPANG
         * =========================
         * Format kategori:
         * Pusdalyn/Service Recovery/Service Recovery Penumpang/ALASAN
         */
        $alasan = (clone $base)
            ->select(
                DB::raw("
                    TRIM(
                    REGEXP_REPLACE(kategori, '^(.*/)', '')
                    ) as alasan
                "),
                DB::raw("COUNT(*) as total")
            )
            ->whereNotNull('kategori')
            ->groupBy(DB::raw("
                TRIM(
                REGEXP_REPLACE(kategori, '^(.*/)', '')
                )
            "))
            ->orderByDesc('total')
            ->limit(10)
            ->get();


        /*
         * =========================
         * STASIUN DENGAN PENGALIHAN TERBANYAK
         * =========================
         */
        $stasiun = (clone $base)
            ->select('stasiun', DB::raw('COUNT(*) as total'))
            ->whereNotNull('stasiun')
            ->where('stasiun', '!=', 'EMPTY')
            ->groupBy('stasiun')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        /*
         * =========================
         * NOMOR KA DENGAN PENGALIHAN TERBANYAK
         * =========================
         */
        $kereta = (clone $base)
            ->select('kereta_api', DB::raw('COUNT(*) as total'))
            ->whereNotNull('kereta_api')
            ->where('kereta_api', '!=', 'EMPTY')
            ->groupBy('kereta_api')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        /*
         * =========================
         * GRAFIK JUMLAH KEJADIAN PER BULAN
         * =========================
         */
        $bulanan_now = (clone $base)
            ->select(
                DB::raw("EXTRACT(MONTH FROM tanggal_kasus) as bulan"),
                DB::raw("COUNT(*) as total")
            )
            ->whereYear('tanggal_kasus', date('Y'))
            ->groupBy(DB::raw("EXTRACT(MONTH FROM tanggal_kasus)"))
            ->orderBy('bulan')
            ->get();

        $bulanan_prev = (clone $base)
            ->select(
                DB::raw("EXTRACT(MONTH FROM tanggal_kasus) as bulan"),
                DB::raw("COUNT(*) as total")
            )
            ->whereYear('tanggal_kasus', date('Y') - 1)
            ->groupBy(DB::raw("EXTRACT(MONTH FROM tanggal_kasus)"))
            ->orderBy('bulan')
            ->get();


        /*
         * =========================
         * RESPONSE JSON
         * =========================
         */
        return response()->json([
            'summary' => $summary,
            'alasan'  => $alasan,
            'stasiun' => $stasiun,
            'kereta'  => $kereta,
            'bulanan_now'  => $bulanan_now,
            'bulanan_prev' => $bulanan_prev

        ]);
    }
}
