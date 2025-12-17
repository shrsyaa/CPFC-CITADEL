<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class kondekturController extends Controller
{
    public function index()
{
    $base = DB::table('lkp')
        ->where('unit_pic', 'PUSDALYAN')
        ->where('jenis', 'LAPORAN');

    $summary = [
        'no_tiket' => (clone $base)->count(),

        'open_tt' => (clone $base)
            ->where('status', 'OPEN')
            ->count(),

        'close_tt' => (clone $base)
            ->where('status', 'CLOSED')
            ->count(),

        'tunggu_respon_tt' => (clone $base)
            ->where('direspon', 'Tidak')
            ->count(),

        'jml_respon_tt' => (clone $base)
            ->where('direspon', 'Ya')
            ->count(),
    ];

    return view('dashboard.kondektur', compact('summary'));
}


    public function data(Request $request)
    {
        // =========================
        // BASE QUERY
        // =========================
        $base = DB::table('lkp')
            ->where('unit_pic', 'PUSDALYAN')
            ->where('jenis', 'LAPORAN');

        // =========================
        // SUMMARY KANAN (CARD)
        // =========================
        $summary = [
            'no_tiket' => (clone $base)->count(),

            'open_tt' => (clone $base)
                ->where('status', 'OPEN')
                ->count(),

            'close_tt' => (clone $base)
                ->where('status', 'CLOSED')
                ->count(),

            'tunggu_respon_tt' => (clone $base)
                ->where('direspon', 'Tidak')
                ->count(),

            'jml_respon_tt' => (clone $base)
                ->where('direspon', 'Ya')
                ->count(),
        ];

        // =========================
        // PIE: Close vs Open
        // =========================
        $pieCloseOpen = [
            'close' => $summary['close_tt'],
            'open'  => $summary['open_tt'],
        ];

        // =========================
        // PIE: Status tiket detail
        // =========================
        $statusDetail = [
            'progress' => (clone $base)->where('kategori', 'progress')->count(),
            'unresponded' => (clone $base)->where('direspon', 'Tidak')->count(),
            'pending' => (clone $base)->where('kategori', 'pending')->count(),
            'assign' => (clone $base)->where('kategori', 'assign')->count(),
            'close' => (clone $base)->where('status', 'CLOSED')->count(),
        ];

        // =========================
        // BAR: Open TT per Daop/Divre
        // =========================
        $openPerDaop = (clone $base)
            ->select('daop_divre', DB::raw('COUNT(*) as total'))
            ->where('status', 'OPEN')
            ->groupBy('daop_divre')
            ->orderBy('total', 'desc')
            ->get();


        // =========================
        // BAR: Kategori Gangguan
        // =========================
        $kategoriGangguan = (clone $base)
            ->select('kategori', DB::raw('COUNT(*) as total'))
            ->groupBy('kategori')
            ->orderBy('total', 'desc')
            ->get();

        // =========================
        // TREND BULANAN (LINE)
        // =========================
        $trend = (clone $base)
            ->selectRaw("
                TO_CHAR(tanggal_kasus, 'Mon YYYY') as bulan,
                COUNT(*) FILTER (WHERE kategori = 'progress') as progress,
                COUNT(*) FILTER (WHERE direspon = 'Tidak') as unresponded,
                COUNT(*) FILTER (WHERE kategori = 'pending') as pending,
                COUNT(*) FILTER (WHERE kategori = 'assign') as assign,
                COUNT(*) FILTER (WHERE status = 'CLOSED') as close
            ")
            ->groupBy('bulan')
            ->orderByRaw("MIN(tanggal_kasus)")
            ->get();

        // =========================
        // TABLE DATA
        // =========================
        $table = (clone $base)
            ->select(
                'tanggal_kasus',
                'ticket',
                'kategori',
                'status',
                'direspon',
                'no_sarana'
            )
            ->orderBy('tanggal_kasus', 'desc')
            ->limit(50)
            ->get();

        // =========================
        // RESPONSE
        // =========================
        return response()->json([
            'summary' => $summary,
            'pie_close_open' => $pieCloseOpen,
            'status_detail' => $statusDetail,
            'open_per_daop' => $openPerDaop,
            'kategori_gangguan' => $kategoriGangguan,
            'trend' => $trend,
            'table' => $table,
        ]);
    }
}
