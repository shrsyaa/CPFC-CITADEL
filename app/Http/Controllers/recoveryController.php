<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class recoveryController extends Controller
{
    public function index()
{
    return view('dashboard.recovery');
}

    private function supabase()
    {
        return Http::withHeaders([
            'apikey' => env('SUPABASE_KEY'),
            'Authorization' => 'Bearer '.env('SUPABASE_KEY'),
        ]);
    }
    public function getRecoveryData(Request $request)
{
    // =============================
    // AMBIL DATA DARI SUPABASE
    // =============================
    $response = $this->supabase()
        ->get(env('SUPABASE_URL').'/rest/v1/lkp', [
            'select' => 'tanggal_kasus,ticket,unit_pic,stasiun,kereta_api,jenis,status,kategori',
            'kategori' => 'ilike.*service recovery*',
            'order' => 'tanggal_kasus.desc'
        ]);

    $data = collect($response->json());
        // =============================
        // MAP KOMPENSASI DARI KATEGORI
        // =============================
        $data = $data->map(function ($row) {
            $kategori = strtolower($row['kategori'] ?? '');

            $kompensasi = '-';

            if (str_contains($kategori, 'service recovery i')) {
                $kompensasi = 'Minuman';
            } elseif (str_contains($kategori, 'service recovery ii')) {
                $kompensasi = 'Minuman & Snack';
            } elseif (str_contains($kategori, 'service recovery iii')) {
                $kompensasi = 'Makanan Berat';
            } elseif (str_contains($kategori, 'service recovery iv')) {
                $kompensasi = 'Makanan Berat';
            }

            $row['kompensasi'] = $kompensasi;

            return $row;
        });

    // =============================
    // PIE CHART - STATUS
    // =============================
    $statusSummary = $data
        ->filter(fn($r) => !empty($r['status']))
        ->groupBy('status')
        ->map(fn($i) => $i->count());


    // =============================
    // BAR CHART - TOP KA
    // =============================
    $topKa = $data
        ->filter(fn($r) => !empty($r['kereta_api']))
        ->groupBy('kereta_api')
        ->map(fn($i) => $i->count())
        ->sortDesc()
        ->take(5);


    // =============================
    // RINGKASAN TERBARU
    // =============================
   $latest = $data->sortByDesc('tanggal_kasus')->take(5)->values();


    // =============================
    // TABLE UTAMA
    // =============================
    $table = $data->take(1000)->values();


    // =============================
    // RETURN JSON
    // =============================
    return response()->json([
        'summary' => $statusSummary,
        'top_ka'  => $topKa,
        'latest'  => $latest,
        'table'   => $table
    ]);
}

public function sync(Request $request)
{
    // contoh: ambil data dari sumber lain / job / API internal
    // RecoveryService::sync();

    return response()->json([
        'status' => true,
        'message' => 'Sync selesai'
    ]);
}

}
