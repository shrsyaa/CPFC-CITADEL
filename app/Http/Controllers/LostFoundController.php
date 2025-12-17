<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LostFoundController extends Controller
{
    public function index()
    {
        return view('dashboard.lost-and-found');
    }

    public function data()
    {
        $base = DB::table('lkp')
            ->where('jenis', 'LAPORAN')
            ->where(function ($q) {
                $q->where('kategori', 'ILIKE', '%Lost%')
                ->orWhere('kategori', 'ILIKE', '%Found%');
            });

        /* =========================
        REKAP TAHUNAN
        (Temuan / Kehilangan / Di KA / Tertinggal)
        ========================= */
        $rekapTahunan = (clone $base)
            ->selectRaw("
                EXTRACT(YEAR FROM tanggal_kasus) AS tahun,
                COUNT(*) FILTER (WHERE kategori ILIKE '%Temuan%')              AS temuan,
                COUNT(*) FILTER (WHERE kategori ILIKE '%Kehilangan%')          AS kehilangan,
                COUNT(*) FILTER (WHERE kategori ILIKE '%Kereta%')              AS di_kereta,
                COUNT(*) FILTER (WHERE kategori ILIKE '%Tertinggal%')          AS tertinggal
            ")
            ->groupBy('tahun')
            ->orderBy('tahun')
            ->get();

        /* =========================
        TREND HARIAN (BULAN AKTIF)
        ========================= */
        $trendHarian = (clone $base)
            ->selectRaw("
                DATE(tanggal_kasus) AS tanggal,
                COUNT(*) AS total
            ")
            ->whereRaw("
                DATE_TRUNC('month', tanggal_kasus)
                = DATE_TRUNC('month', CURRENT_DATE)
            ")
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        /* =========================
        TOP 10 KA LOST & FOUND
        ========================= */
        $topKa = (clone $base)
            ->select('kereta_api', DB::raw('COUNT(*) AS total'))
            ->whereNotNull('kereta_api')
            ->groupBy('kereta_api')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        /* =========================
        TOTAL PENEMUAN DI ATAS KA
        ========================= */
        $penemuanDiKa = (clone $base)
            ->where('kategori', 'ILIKE', '%Temuan%')
            ->whereNotNull('kereta_api')
            ->count();



        /* =========================
        TREND BULANAN
        (tahun ini vs tahun lalu)
        ========================= */
        $tahunIni = now()->year;
        $tahunLalu = now()->year - 1;

        $trendBulanan = [
            'current' => (clone $base)
                ->selectRaw("
                    EXTRACT(MONTH FROM tanggal_kasus) AS bulan,
                    COUNT(*) AS total
                ")
                ->whereYear('tanggal_kasus', $tahunIni)
                ->groupBy('bulan')
                ->orderBy('bulan')
                ->get(),

            'previous' => (clone $base)
                ->selectRaw("
                    EXTRACT(MONTH FROM tanggal_kasus) AS bulan,
                    COUNT(*) AS total
                ")
                ->whereYear('tanggal_kasus', $tahunLalu)
                ->groupBy('bulan')
                ->orderBy('bulan')
                ->get(),
        ];

        return response()->json([
            'rekap_tahunan'   => $rekapTahunan,
            'trend_harian'    => $trendHarian,
            'top_ka'          => $topKa,
            'penemuan_di_ka'  => $penemuanDiKa,
            'trend_bulanan'   => $trendBulanan
        ]);
    }

}
