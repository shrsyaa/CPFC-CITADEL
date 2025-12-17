<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SyncLkp extends Command
{
    protected $signature = 'sync:lkp';
    protected $description = 'Sync LKP data from Google Sheets CSV to Supabase';

    public function handle()
    {
        $url = env('SPREADSHEET_CSV_URL');
        if (!$url) {
            $this->error("SPREADSHEET_CSV_URL not set");
            return 1;
        }

        $this->info("Downloading CSV via stream...");

        $handle = @fopen($url, 'r');
        if ($handle === false) {
            $this->error("Cannot open CSV URL.");
            return 1;
        }

        $header = fgetcsv($handle);
        if (!$header) {
            $this->error("Header not found.");
            return 1;
        }

        $header = array_map('trim', $header);

        $supabase = rtrim(env('SUPABASE_URL'), '/') . '/rest/v1/lkp?on_conflict=ticket';
        $key = env('SUPABASE_KEY');

        $batch = [];
        $batchSize = 200; // aman tanpa timeout
        $total = 0;

        $this->info("Processing rows with bulk insert...");

        while (($row = fgetcsv($handle)) !== false) {

            if (count($row) !== count($header)) continue;

            $data = array_combine($header, $row);

            $batch[] = [
                "ticket"          => $data["NO. TIKET"] ?? null,
                "dibuat_oleh"     => $data["DIBUAT OLEH"] ?? null,
                "tanggal_kasus"   => $data["TANGGAL KASUS"] ?? null,
                "status"          => $data["STATUS"] ?? null,
                "direspon"        => $data["DIRESPON"] ?? null,
                "tempat_kejadian" => $data["TEMPAT KEJADIAN"] ?? null,
                "jenis"           => $data["JENIS"] ?? null,
                "kategori"        => $data["TOPIK/KATEGORI"] ?? null,
                "deskripsi"       => $data["Deskripsi"] ?? null,
                "unit_pic"        => $data["UNIT PIC"] ?? null,
                "daop_divre"      => $data["DAOP - DIVRE"] ?? null,
                "stasiun"         => $data["STASIUN"] ?? null,
                "kereta_api"      => $data["KERETA API"] ?? null,
                "no_sarana"       => $data["NO SARANA"] ?? null,
            ];

            $total++;

            // jika batch sudah penuh → kirim ke Supabase
            if (count($batch) >= $batchSize) {

                Http::withHeaders([
                    'apikey' => $key,
                    'Authorization' => 'Bearer '.$key,
                    'Content-Type' => 'application/json',
                    'Prefer' => 'resolution=merge-duplicates'
                ])->post($supabase, $batch);

                $batch = []; // reset batch

                $this->info("Inserted $total rows...");
            }
        }

        // kirim batch sisa
        if (!empty($batch)) {

            Http::withHeaders([
                'apikey' => $key,
                'Authorization' => 'Bearer '.$key,
                'Content-Type' => 'application/json',
                'Prefer' => 'resolution=merge-duplicates'
            ])->post($supabase, $batch);

            $this->info("Inserted final batch...");
        }

        fclose($handle);

        $this->info("=== DONE ===");
        $this->info("Total processed rows: $total");

        return 0;
        dd([
   'url' => $supabase,
   'key' => env('SUPABASE_SERVICE_KEY'),
]);

    }
}
