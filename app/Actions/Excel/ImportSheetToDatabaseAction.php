<?php

namespace App\Actions\Excel;

use Illuminate\Support\Facades\DB;

class ImportSheetToDatabaseAction
{
    public function handle(string $sheetName, array $rows): void
    {
        // remove header
        $header = array_shift($rows);

        foreach ($rows as $row) {
            DB::table('time_logs')->insert([
                'employee_id' => $row['A'],
                'time_in'     => $row['B'],
                'time_out'    => $row['C'],
                'sheet_name'  => $sheetName,
            ]);
        }
    }
}
