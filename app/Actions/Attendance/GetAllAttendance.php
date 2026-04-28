<?php

namespace App\Actions\Attendance;

use App\Models\Attendance;

class GetAllAttendance
{
    public function handle()
    {
        return Attendance::all();
    }
}
