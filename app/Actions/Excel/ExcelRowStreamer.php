<?php

namespace App\Actions\Excel;

use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\LazyCollection;

class ExcelRowStreamer
{
    public function handle(string $file_path, array $allowed_sheets, ?int $employee_column_set = null): LazyCollection
    {
        return LazyCollection::make(function () use ($file_path, $allowed_sheets, $employee_column_set) {
            $reader = IOFactory::createReaderForFile($file_path);
            $reader->setReadDataOnly(true);

            // dd($allowed_sheets);

            $sheet_names = $reader->listWorksheetNames($file_path);

            // dd($sheet_names);

            $load_sheets = array_values(array_intersect($sheet_names, $allowed_sheets));

            // dd($load_sheets);
            
            $reader->setLoadSheetsOnly($load_sheets);
            $spreadsheet = $reader->load($file_path);

            // dd($spreadsheet->getWorksheetIterator());
            // Loops through each loaded worksheet.
            foreach ($spreadsheet->getWorksheetIterator() as $sheet) {
                //Loops through rows of a sheet
                foreach ($sheet->getRowIterator() as $row) {
                    $cells = [];
                    //Loops through cells in a row
                    foreach ($row->getCellIterator() as $cell) {
                        $cells[] = trim((string) $cell->getFormattedValue());
                    }

                    yield [
                        'sheet' => $sheet->getTitle(),
                        'row' => $cells,
                        'row_index' => $row->getRowIndex(),
                    ];
                }
            }
        });
    }
}
