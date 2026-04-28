<?php

namespace App\Actions\Attendance;

use App\Models\Attendance;

class CreateAttendance
{
    public function handle(array $data)
    {
        return Attendance::create($data);
    }
}
