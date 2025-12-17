<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory;

class SheetSyncController extends Controller
{
    public function uploadExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:20480',
        ]);

        $file = $request->file('file');

        if (!$file || !$file->isValid()) {
            return response()->json([
                'ok' => false,
                'message' => 'Upload error: ' . ($file ? $file->getErrorMessage() : 'File tidak terkirim.'),
            ], 422);
        }

        $filePath = $file->getRealPath();

        try {
            $spreadsheet = IOFactory::load($filePath);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
                'originalName' => $file->getClientOriginalName(),
                'mime' => $file->getMimeType(),
            ], 500);
        }

        $sheet = $spreadsheet->getActiveSheet();
        $rows  = $sheet->toArray(null, true, true, true);

        if (count($rows) < 2) {
            return response()->json(['ok' => false, 'message' => 'File kosong / tidak ada data.'], 422);
        }

        $normalizeHeader = function ($v) {
            $s = strtoupper(trim((string)$v));
            $s = preg_replace('/[^\pL\pN]+/u', ' ', $s);
            $s = preg_replace('/\s+/', ' ', $s);
            return trim($s);
        };

        $headerRow = array_map($normalizeHeader, array_values($rows[1]));
        $colIndexByHeader = [];

        foreach ($headerRow as $i => $h) {
            if ($h !== '') $colIndexByHeader[$h] = $i;
        }

        $get = function(array $rowValues, string $header) use ($colIndexByHeader, $normalizeHeader) {
            $key = $normalizeHeader($header);
            if (!isset($colIndexByHeader[$key])) return null;
            $idx = $colIndexByHeader[$key];
            return $rowValues[$idx] ?? null;
        };

        $payload = [];
        $skipped = 0;

        $totalRows = count($rows);
        for ($r = 2; $r <= $totalRows; $r++) {
            $rowAssoc = $rows[$r] ?? null;
            if (!$rowAssoc) continue;

            $values = array_values($rowAssoc);

            // ✅ di DB: kolomnya "ticket" (unique, not null)
            $ticket = trim((string)$get($values, 'NO TIKET'));
            if ($ticket === '') { $skipped++; continue; }

            $rawTanggal   = $get($values, 'TANGGAL KASUS');
            $tanggalKasus = $this->parseTanggalKasus($rawTanggal);

            $rawDirespon = $get($values, 'DIRESPON');
            $direspon    = $this->normalizeDirespon($rawDirespon);

            $rawStatus = strtoupper(trim((string)$get($values, 'STATUS')));

            $tempatKejadian = trim((string)$get($values, 'TEMPAT KEJADIAN'));
            $daopDivre      = trim((string)$get($values, 'DAOP-DIVRE'));

            $payload[] = [
                'ticket'          => $ticket,
                'dibuat_oleh'     => trim((string)$get($values, 'DIBUAT OLEH')),
                'tanggal_kasus'   => $tanggalKasus,
                'status'          => $rawStatus !== '' ? $rawStatus : null,
                'direspon'        => $direspon,

                // DB kamu punya dua: tempat(varchar) & tempat_kejadian(text)
                'tempat'          => $tempatKejadian !== '' ? $tempatKejadian : null,
                'tempat_kejadian' => $tempatKejadian !== '' ? $tempatKejadian : null,

                'jenis'           => trim((string)$get($values, 'JENIS')),
                'kategori'        => trim((string)$get($values, 'TOPIK/KATEGORI')),
                'deskripsi'       => trim((string)$get($values, 'DISKRIPSI')),
                'unit_pic'        => trim((string)$get($values, 'UNIT PIC')),

                // DB kamu punya dua: daop(varchar) & daop_divre(text)
                'daop'            => $daopDivre !== '' ? $daopDivre : null,
                'daop_divre'      => $daopDivre !== '' ? $daopDivre : null,

                'stasiun'         => trim((string)$get($values, 'STASIUN')),
                'kereta_api'      => trim((string)$get($values, 'KERETA API')),
                'no_sarana'       => trim((string)$get($values, 'NO SARANA')),

                'updated_at'      => now(),
                'created_at'      => now(),
            ];
        }

        if (empty($payload)) {
            return response()->json([
                'ok' => false,
                'message' => 'Tidak ada baris valid untuk diimport. Cek header file.',
                'headers_detected' => $headerRow,
            ], 422);
        }

        // ✅ upsert by "ticket" (karena unique di DB)
        $updateCols = [
            'dibuat_oleh',
            'tanggal_kasus',
            'status',
            'direspon',
            'tempat',
            'tempat_kejadian',
            'jenis',
            'kategori',
            'deskripsi',
            'unit_pic',
            'daop',
            'daop_divre',
            'stasiun',
            'kereta_api',
            'no_sarana',
            'updated_at',
        ];

        DB::table('lkp')->upsert(
            $payload,
            ['ticket'],
            $updateCols
        );

        return response()->json([
            'ok' => true,
            'inserted_or_updated' => count($payload),
            'skipped' => $skipped,
        ]);
    }

    private function normalizeDirespon($v): ?string
    {
        $s = strtolower(trim((string)$v));
        if ($s === '') return null;

        if (in_array($s, ['ya','y','yes','1','true','iya'], true)) return 'Ya';
        if (in_array($s, ['tidak','t','no','0','false'], true)) return 'Tidak';

        return ucfirst($s);
    }

    private function parseTanggalKasus($v): ?string
    {
        if ($v === null || trim((string)$v) === '') return null;

        if (is_numeric($v)) {
            try {
                $date = Carbon::create(1899, 12, 30)->addDays((int)$v);
                return $date->format('Y-m-d');
            } catch (\Throwable $e) {
                return null;
            }
        }

        $s = trim((string)$v);

        try {
            return Carbon::createFromFormat('d/m/Y', $s)->format('Y-m-d');
        } catch (\Throwable $e) {
            try {
                return Carbon::parse($s)->format('Y-m-d');
            } catch (\Throwable $e2) {
                return null;
            }
        }
    }
}