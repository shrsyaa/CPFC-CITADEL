<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KursiRodaController extends Controller
{
    public function index()
    {
        // =========================
        // DATA TERAKHIR (TABLE)
        // =========================
        $latest = DB::table('lkp')
            ->where('kategori', 'LIKE', '%Kursi Roda%')
            ->orderBy('tanggal_kasus', 'desc')
            ->limit(10)
            ->get([
                'tanggal_kasus',
                'kereta_api',
                'stasiun',
                'kategori'
            ]);

        return view('dashboard.kursi-roda', compact('latest'));
    }
    
    public function data(Request $request)
    {
        // =========================
        // FILTER OPTIONAL
        // =========================
        $start = $request->start_date;
        $end   = $request->end_date;

        $base = DB::table('lkp')
            ->where('jenis', 'LAPORAN')
            ->where('kategori', 'ILIKE', '%Kursi Roda%');

        if ($start && $end) {
            $base->whereBetween('tanggal_kasus', [$start, $end]);
        }

        // =========================
        // TOP 10 STASIUN
        // =========================
        $topStasiun = (clone $base)
            ->select('stasiun', DB::raw('COUNT(*) as total'))
            ->groupBy('stasiun')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // =========================
        // TOP 10 KA
        // =========================
        $topKA = (clone $base)
            ->select('kereta_api', DB::raw('COUNT(*) as total'))
            ->groupBy('kereta_api')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // =========================
        // TOTAL PER TAHUN
        // =========================
        $perTahun = (clone $base)
            ->select(
                DB::raw('EXTRACT(YEAR FROM tanggal_kasus) as tahun'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('tahun')
            ->orderBy('tahun')
            ->get();

        // =========================
        // TREND BULANAN (2 TAHUN)
        // =========================
        $yearNow  = now()->year;
        $yearPrev = $yearNow - 1;

        $trend = function ($year) use ($base) {
            return (clone $base)
                ->select(
                    DB::raw('EXTRACT(MONTH FROM tanggal_kasus) as bulan'),
                    DB::raw('COUNT(*) as total')
                )
                ->whereYear('tanggal_kasus', $year)
                ->groupBy('bulan')
                ->orderBy('bulan')
                ->get();
        };

        // =========================
        // TABLE TERAKHIR
        // =========================
          $latest = DB::table('lkp')
            ->where('unit_pic', 'PUSDALYAN')
            ->where('jenis', 'LAPORAN')
            ->orderBy('tanggal_kasus', 'desc')
            ->limit(10)
            ->get([
                'tanggal_kasus',
                'kereta_api',
                'stasiun',
                'kategori'
            ]);


        return response()->json([
            'top_stasiun' => $topStasiun,
            'top_ka'      => $topKA,
            'per_tahun'   => $perTahun,
            'trend' => [
                'current'  => $trend($yearNow),
                'previous' => $trend($yearPrev),
            ],
            'latest' => $latest
        ]);
    }
}

