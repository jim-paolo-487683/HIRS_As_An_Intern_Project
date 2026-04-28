<?php

namespace App\Actions\Attendance;

use App\Actions\Excel\ExcelRowStreamer;
use App\Actions\Attendance\ParseAttendanceRow;

class ImportAttendanceExcel
{
    public function __construct(
        protected ExcelRowStreamer $handler
    ) {}

    /**
     * Import attendance for a specific employee
     * 
     * @param string $file_path Path to Excel file
     * @param int $employee_column_set Which employee report to read (1, 2, or 3)
     * @param string $year_month Year and month in format "2025/11"
     * @param int|null $employee_no Employee number to assign
     */
    public function handle(
        string $file_path,
        int $employee_column_set = 1,
        string $year_month = '2025/11',
        ?int $employee_no = null,
        bool $debug = false
    ): void {
        // Temporary array to store parsed attendance rows
        // Used for batch insertion
        $buffer = [];
        // This object converts raw rows into structured data
        $parser = new ParseAttendanceRow();

        // dd($employee_column_set);

        // Extract employee info if not provided
        if ($employee_no === null) {
            $employee_no = $this->extractEmployeeNumber($file_path, $employee_column_set);
        }


        $row_count = 0;
        $this->handler
            ->handle($file_path, ['1.2.4'])
            ->filter(function ($item) {
                // Start from row 12 (attendance list starts there)
                return $item['row_index'] >= 12;
            })
            ->each(function ($item) use (&$buffer, &$row_count, $parser, $employee_column_set, $year_month, $employee_no, $debug) {

                // Debug first few rows to see the structure
                if ($debug && $row_count < 3) {
                    dump("Row {$item['row_index']}:", $item['row']);
                }

                $attendance = $parser->handle(
                    $item['row'],
                    $employee_column_set,
                    $year_month,
                    $employee_no,
                    $debug && $row_count < 3
                );

                if ($attendance) {
                    $buffer[] = $attendance;
                }

                if (count($buffer) === 500) {
                    (new InsertAttendanceChunk)->handle($buffer);
                    $buffer = [];
                }

                $row_count++;
            });

        dd($buffer);

        if (!empty($buffer)) {
            (new InsertAttendanceChunk)->handle($buffer);
        }
    }

    /**
     * Import all employees from the sheet
     */
    public function handleAllEmployees(string $file_path, string $year_month = '2025/11'): void
    {
        // Get employee info from header rows
        $employees = $this->extractAllEmployeeInfo($file_path);

        foreach ($employees as $employee_column_set => $employee_info) {
            $this->handle(
                $file_path,
                $employee_column_set,
                $year_month,
                $employee_info['no']
            );
        }
    }

    protected function extractEmployeeNumber(string $file_path, int $employee_column_set): ?int
    {
        $parser = new ParseAttendanceRow();

        $employee_row = $this->handler
            ->handle($file_path, ['1.2.4'])
            ->filter(fn($item) => $item['row_index'] === 4)
            ->first();

        if ($employee_row) {
            $info = $parser->extractEmployeeInfo($employee_row['row'], $employee_column_set);
            return $info['no'] ?? null;
        }

        return null;
    }

    protected function extractAllEmployeeInfo(string $file_path): array
    {
        $parser = new ParseAttendanceRow();
        $employees = [];

        $employee_row = $this->handler
            ->handle($file_path, ['11Static.XLS'])
            ->filter(fn($item) => $item['row_index'] === 4)
            ->first();

        if ($employee_row) {
            foreach ([1, 2, 3] as $column_set) {
                $info = $parser->extractEmployeeInfo($employee_row['row'], $column_set);
                if ($info && !empty($info['no'])) {
                    $employees[$column_set] = $info;
                }
            }
        }

        return $employees;
    }
}
