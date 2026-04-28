<?php

namespace App\Actions\EmployeeTimeLog;

use Illuminate\Support\Facades\DB;
use App\Actions\EmployeeTimeLog\GetEmployeeLatestTimeLog;
use App\Models\EmployeeTimeLogs;

class GetMostRecentBatchOfEmployeeTimeLogs
{
    public function handle($uuid)
    {
        $latest_time_log = (new GetEmployeeLatestTimeLog)->handle($uuid);

        if (! $latest_time_log) {
            return null;
        }

        // dd($latest_time_log);

        $latest_time_log_created_at = $latest_time_log->created_at;

        $time_log = DB::table('employee_time_logs')
            ->where('created_at', $latest_time_log_created_at)
            ->get();

        return $time_log;
    }
}
