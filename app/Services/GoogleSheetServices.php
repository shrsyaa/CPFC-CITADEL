<?php

namespace App\Services;

use Revolution\Google\Sheets\Facades\Sheets;

class GoogleSheetService
{
    public function fetch(string $sheetId, string $sheetName): array
    {
        $rows = Sheets::spreadsheet($sheetId)
                     ->sheet($sheetName)
                     ->get()
                     ->toArray();

        // Pisahkan header dan rows
        $header = array_shift($rows);

        // Mapping row -> associative array
        return array_map(fn($r) => array_combine($header, $r), $rows);
    }
}
