<?php

namespace App\Actions\Attendance;

use Illuminate\Support\Facades\DB;

class InsertAttendanceChunk
{
    public function handle(array $rows): void
    {
        DB::table('tester')->insert($rows);
    }
}