<?php

namespace App\Actions\Excel;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReadSheet
{
    public function handle(Worksheet $sheet): array
    {
        return $sheet->toArray(null, true, true, true);
    }
}
