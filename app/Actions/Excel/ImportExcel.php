<?php

namespace App\Actions\Excel;

use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportExcel
{
    public function handle(string $path): array
    {
        $spreadsheet = IOFactory::load($path);

        $results = [];

        foreach ($spreadsheet->getWorksheetIterator() as $sheet) {
            $results[$sheet->getTitle()] = $sheet->toArray();
        }

        return $results;
    }
}