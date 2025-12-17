<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class kesehatanController extends Controller
{
    public function index() {
        return view('dashboard.kesehatan');
    }
    public function data(Request $request)
    {
        $tahun = $request->get('tahun', date('Y'));

        /**
         * =========================
         * TOP 10 STASIUN (KIRI)
         * =========================
         */
        $topStasiun = DB::table('lkp')
            ->select('stasiun', DB::raw('COUNT(*) as total'))
            ->where('kategori', 'ILIKE', '%kesehatan%')
            ->groupBy('stasiun')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        /**
         * =========================
         * TOP 10 KA (TENGAH)
         * =========================
         */
        $topKA = DB::table('lkp')
            ->select('kereta_api', DB::raw('COUNT(*) as total'))
            ->where('kategori', 'ILIKE', '%kesehatan%')
            ->whereNotNull('kereta_api')
            ->groupBy('kereta_api')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        /**
         * =========================
         * DAFTAR KA & STASIUN (KANAN)
         * =========================
         */
        $listKA = DB::table('lkp')
            ->select('tanggal_kasus', 'kereta_api', 'stasiun')
            ->where('kategori', 'ILIKE', '%kesehatan%')
            ->orderByDesc('tanggal_kasus')
            ->limit(10)
            ->get();

        /**
         * =========================
         * TREND BULANAN
         * =========================
         */
        $bulanan = DB::table('lkp')
            ->selectRaw('
                EXTRACT(YEAR FROM tanggal_kasus) AS tahun,
                EXTRACT(MONTH FROM tanggal_kasus) AS bulan,
                COUNT(*) AS total
            ')
            ->where('kategori', 'ILIKE', '%kesehatan%')
            ->whereIn(DB::raw('EXTRACT(YEAR FROM tanggal_kasus)'), [
                now()->year,
                now()->year - 1
            ])
            ->groupByRaw('tahun, bulan')
            ->orderByRaw('tahun, bulan')
            ->get();


        /**
         * =========================
         * TOTAL PER TAHUN
         * =========================
         */
        $tahunan = DB::table('lkp')
            ->select(
                DB::raw('EXTRACT(YEAR FROM tanggal_kasus) as tahun'),
                DB::raw('COUNT(*) as total')
            )
            ->where('kategori', 'ILIKE', '%kesehatan%')
            ->groupBy(DB::raw('EXTRACT(YEAR FROM tanggal_kasus)'))
            ->orderBy('tahun')
            ->get();
            
        $list = DB::table('lkp')
            ->select(
                'tanggal_kasus',
                'kereta_api',
                'stasiun'
            )
            ->where('kategori', 'ILIKE', '%kesehatan%')
            ->orderBy('tanggal_kasus', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'top_stasiun' => $topStasiun,
            'top_ka'      => $topKA,
            'list_ka'     => $listKA,
            'list'        => $list,
            'bulanan'     => $bulanan,
            'tahunan'     => $tahunan,
        ]);
    }
}
