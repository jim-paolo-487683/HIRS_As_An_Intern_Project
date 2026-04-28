<?php

namespace App\Actions\Attendance;

use Carbon\Carbon;

class ParseAttendanceRow
{
    // These offsets are 0-based array indexes
    // Adjust based on actual Excel column positions
    private array $columnOffsets = [
        1 => ['date' => 0, 'am_in' => 1, 'am_out' => 3, 'pm_in' => 6, 'pm_out' => 8], // First employee (maricel)
        2 => ['date' => 15, 'am_in' => 16, 'am_out' => 18, 'pm_in' => 21, 'pm_out' => 23], // Second employee (Palban)
        3 => ['date' => 30, 'am_in' => 31, 'am_out' => 32, 'pm_in' => 33, 'pm_out' => 34], // Third employee (Dennis)
    ];

    public function handle(array $row, int $employee_column_set, string $year_month, ?int $employee_no = null, bool $debug = false): ?array
    {
        $offsets = $this->columnOffsets[$employee_column_set] ?? null;

        if (!$offsets) {
            return null;
        }

        // Debug: dump the row to see what we're getting
        if ($debug) {
            dump([
                'row_data' => $row,
                'offsets' => $offsets,
                'date_col' => $row[$offsets['date']] ?? 'MISSING',
                'am_in_col' => $row[$offsets['am_in']] ?? 'MISSING',
                'am_out_col' => $row[$offsets['am_out']] ?? 'MISSING',
                'pm_in_col' => $row[$offsets['pm_in']] ?? 'MISSING',
                'pm_out_col' => $row[$offsets['pm_out']] ?? 'MISSING',
            ]);
        }

        $date_string = $row[$offsets['date']] ?? '';

        // dd($date_string);

        if (empty($date_string)) {
            return null;
        }

        // Skip non-date rows (headers, empty rows, etc.)
        if (!preg_match('/^\d{1,2}\s+[A-Za-z]{2}/', $date_string)) {
            return null;
        }

        // Parse date (format: "16 Su", "17 Mo", etc.)
        $day = (int) substr($date_string, 0, 2);
        $date = Carbon::createFromFormat('Y/m/d', $year_month . '/' . str_pad($day, 2, '0', STR_PAD_LEFT));

        // Get attendance values
        $am_in = $row[$offsets['am_in']] ?? null;
        $am_out = $row[$offsets['am_out']] ?? null;
        $pm_in = $row[$offsets['pm_in']] ?? null;
        $pm_out = $row[$offsets['pm_out']] ?? null;

        // Handle "Absence" entries - check both AM columns
        if (strtolower(trim($am_in ?? '')) === 'absence' || strtolower(trim($am_out ?? '')) === 'absence') {
            $am_in = null;
            $am_out = null;
            $pm_in = null;
            $pm_out = null;
        }

        return [
            'employee_no' => $employee_no,
            'date'        => $date->toDateString(),
            'am_in'       => $this->cleanTimeValue($am_in),
            'am_out'      => $this->cleanTimeValue($am_out),
            'pm_in'       => $this->cleanTimeValue($pm_in),
            'pm_out'      => $this->cleanTimeValue($pm_out),
        ];
    }

    protected function cleanTimeValue(?string $value): ?string
    {
        if (empty($value) || strtolower(trim($value)) === 'absence') {
            return null;
        }

        return trim($value);
    }

    public function extractEmployeeInfo(array $row, int $employee_column_set): ?array
    {
        // Row 4 contains employee names and numbers
        // Adjust these based on actual column positions
        $name_columns = [
            1 => 2, // maricel name column
            2 => 8, // Palban name column  
            3 => 15, // Dennis name column
        ];

        $no_columns = [
            1 => 3, // maricel No. column
            2 => 9, // Palban No. column
            3 => 16, // Dennis No. column
        ];

        $name_col = $name_columns[$employee_column_set] ?? null;
        $no_col = $no_columns[$employee_column_set] ?? null;

        if ($name_col === null || $no_col === null) {
            return null;
        }

        return [
            'name' => $row[$name_col] ?? null,
            'no' => (int)($row[$no_col] ?? 0),
        ];
    }

    /**
     * Helper method to determine correct column offsets
     * Call this once with a sample row to find the right columns
     */
    public function debugRow(array $row): void
    {
        dump('Full row data with indexes:', array_map(function ($value, $index) {
            return "[$index] => '$value'";
        }, $row, array_keys($row)));
    }
}
