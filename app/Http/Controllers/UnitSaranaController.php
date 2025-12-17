<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UnitSaranaController extends Controller
{
    /* =========================
     * PAGE
     * ========================= */
    public function index()
    {
        return view('dashboard.unit-sarana');
    }

    /* =========================
     * DATA API
     * ========================= */
    public function data(Request $request)
    {
        $start = $request->start_date;
        $end   = $request->end_date;

        /* =========================
         * BASE QUERY
         * ========================= */
        $base = DB::table('lkp')
            ->where('unit_pic', 'PUSDALYAN')
            ->where('jenis', 'LAPORAN');

        if ($start && $end) {
            $base->whereBetween('tanggal_kasus', [$start, $end]);
        }

        /* =========================
         * SUMMARY
         * ========================= */
        $summary = [
            'no_tt' => (clone $base)->count(),

            'jumlah_kereta' => (clone $base)
                ->whereNotNull('kereta_api')
                ->distinct('kereta_api')
                ->count('kereta_api'),

            'close' => (clone $base)
                ->where('status', 'CLOSED')
                ->count(),

            'open' => (clone $base)
                ->where('status', 'OPEN')
                ->count(),

            'tunggu_pusdal' => (clone $base)
                ->where('direspon', 'Tidak')
                ->count(),

            'tunggu_verif' => (clone $base)
                ->whereNull('status')
                ->count(),
        ];

        /* =========================
         * CHART: NO SARANA
         * ========================= */
        $byNoSarana = (clone $base)
            ->select('no_sarana', DB::raw('COUNT(*) as total'))
            ->where('status', 'OPEN')
            ->whereNotNull('no_sarana')
            ->groupBy('no_sarana')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        /* =========================
         * CHART: DIPO / STASIUN
         * ========================= */
        $byStasiun = (clone $base)
            ->select('stasiun', DB::raw('COUNT(*) as total'))
            ->where('status', 'OPEN')
            ->whereNotNull('stasiun')
            ->groupBy('stasiun')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        /* =========================
         * CHART: KATEGORI
         * ========================= */
        $byKategori = (clone $base)
            ->select('kategori', DB::raw('COUNT(*) as total'))
            ->where('status', 'OPEN')
            ->whereNotNull('kategori')
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        /* =========================
         * CHART: KERETA API
         * ========================= */
        $byKA = (clone $base)
            ->select('kereta_api', DB::raw('COUNT(*) as total'))
            ->where('status', 'OPEN')
            ->whereNotNull('kereta_api')
            ->groupBy('kereta_api')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        /* =========================
         * CHART: DAOP / DRIVE
         * ========================= */
        $byDaop = (clone $base)
            ->select(
                DB::raw('daop_divre as daop_drive'),
                DB::raw('COUNT(*) as total')
            )
            ->where('status', 'OPEN')
            ->whereNotNull('daop_divre')
            ->groupBy('daop_divre')
            ->orderByDesc('total')
            ->limit(5)
            ->get();


        /* =========================
         * DONUT: STATUS RESPON
         * ========================= */
        $respon = (clone $base)
            ->select('direspon', DB::raw('COUNT(*) as total'))
            ->groupBy('direspon')
            ->get();

        /* =========================
         * DONUT: STATUS TT
         * ========================= */
        $statusTT = (clone $base)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        /* =========================
         * TABLE: MONITORING TT
         * ========================= */
        $tableRaw = (clone $base)
        ->select(
            'tanggal_kasus',
            'ticket',
            'kereta_api',
            'stasiun',
            'status',
            'direspon',
            'deskripsi'
        )
        ->orderByDesc('tanggal_kasus')
        ->limit(50)
        ->get();
        $table = $tableRaw->map(function ($r) {
            return [
                'tanggal_kasus' => $r->tanggal_kasus,
                'ticket'        => $r->ticket,
                'kereta_api'    => $r->kereta_api,
                'stasiun'       => $r->stasiun,
                'status'        => $r->status,
                'direspon'      => $r->direspon,
                'deskripsi'     => $this->ringkasRingkasan($r->deskripsi),
            ];
        });



        /* =========================
         * RESPONSE
         * ========================= */
        return response()->json([
            'summary' => $summary,
            'charts' => [
                'no_sarana' => $byNoSarana,
                'stasiun'   => $byStasiun,
                'kategori'  => $byKategori,
                'ka'        => $byKA,
                'daop'      => $byDaop,
            ],
            'donut' => [
                'respon' => $respon,
                'status' => $statusTT,
            ],
            'table' => $table,
        ]);
    }
    private function ringkasRingkasan($text, $limit = 120)
    {
        if (!$text) return '-';

        // hapus garis ======
        $clean = preg_replace('/=+/', ' ', $text);

        // hapus line break
        $clean = preg_replace('/\s+/', ' ', $clean);

        // ambil kalimat pertama
        $sentence = preg_split('/(?<=[.!?])\s+/', trim($clean))[0];

        // potong aman
        if (strlen($sentence) > $limit) {
            return substr($sentence, 0, $limit) . '…';
        }

        return $sentence;
    }

}
