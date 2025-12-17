<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PICController extends Controller
{
    public function index()
    {
        return view('dashboard.picKaiService');
    }

    public function data()
    {
        // ===============================
        // BASE QUERY
        // ===============================
        $base = DB::table('lkp')
            ->where('unit_pic', 'PUSDALYAN')
            ->where('jenis', 'LAPORAN');

        // ===============================
        // SUMMARY
        // ===============================
        $summary = [
            'jml_tt' => (clone $base)->count(),

            'jml_kereta' => (clone $base)
                ->whereNotNull('kereta_api')
                ->distinct('kereta_api')
                ->count('kereta_api'),

            'respon_pic' => (clone $base)
                ->where('direspon', 'Ya')
                ->count(),
        ];

        // ===============================
        // TT per DAOP / DIVRE
        // ===============================
        $daop = (clone $base)
            ->whereNotNull('daop_divre')
            ->select(
                'daop_divre as daop',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('daop_divre')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // ===============================
        // KATEGORI (ambil 2 kata terakhir)
        // ===============================
        $kategori = (clone $base)
            ->whereNotNull('kategori')
            ->select('kategori', DB::raw('COUNT(*) as total'))
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->limit(10)
            ->get()
            ->map(function ($row) {
                $parts = preg_split('/[\/\s]+/', trim($row->kategori));
                $row->kategori = implode(' ', array_slice($parts, -2));
                return $row;
            });

        // ===============================
        // NAMA KA (TOP)
        // ===============================
        $nama_ka = (clone $base)
            ->whereNotNull('kereta_api')
            ->select('kereta_api', DB::raw('COUNT(*) as total'))
            ->groupBy('kereta_api')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // ===============================
        // SERI KERETA (pakai STASIUN dulu)
        // ===============================
        $seri_kereta = (clone $base)
            ->whereNotNull('stasiun')
            ->select('stasiun', DB::raw('COUNT(*) as total'))
            ->groupBy('stasiun')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // ===============================
        // TT BULANAN (PostgreSQL)
        // ===============================
        $bulanan = (clone $base)
            ->selectRaw('
                EXTRACT(YEAR FROM tanggal_kasus) as tahun,
                EXTRACT(MONTH FROM tanggal_kasus) as bulan,
                COUNT(*) as total
            ')
            ->groupBy('tahun', 'bulan')
            ->orderBy('tahun')
            ->orderBy('bulan')
            ->get();

        // ===============================
        // RESPONSE
        // ===============================
        return response()->json([
            'summary'     => $summary,
            'daop'        => $daop,
            'kategori'    => $kategori,
            'nama_ka'     => $nama_ka,
            'seri_kereta' => $seri_kereta,
            'bulanan'     => $bulanan,
        ]);
    }
}
