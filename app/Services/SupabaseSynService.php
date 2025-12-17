<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class SupabaseSyncService
{
    private string $url;
    private string $key;

    public function __construct()
    {
        $this->url = env('SUPABASE_URL') . '/rest/v1/';
        $this->key = env('SUPABASE_KEY');
    }

    public function upsert(string $table, array $data, string $pk = 'kode')
    {
        foreach ($data as $row) {
            Http::withHeaders([
                'apikey'         => $this->key,
                'Authorization'   => 'Bearer ' . $this->key,
                'Content-Type'    => 'application/json',
                'Prefer'          => 'resolution=merge-duplicates'
            ])->post($this->url . $table, $row);
        }
    }
}
