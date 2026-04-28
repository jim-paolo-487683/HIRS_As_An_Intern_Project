<?php

namespace App\Actions\EmployeeTimeLog;

use App\Models\EmployeeTimeLogs;

class GetEmployeeLatestTimeLog
{
    public function handle($uuid)
    {
        $time_log = EmployeeTimeLogs::where('employee_uuid', $uuid)
            ->orderByDesc('date')
            ->first();

        return $time_log;    
    }
}