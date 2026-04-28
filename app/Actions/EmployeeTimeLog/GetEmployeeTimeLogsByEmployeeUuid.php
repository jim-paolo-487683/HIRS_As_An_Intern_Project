<?php

namespace App\Actions\EmployeeTimeLog;

use Illuminate\Support\Facades\DB;

use Carbon\Carbon;

class GetEmployeeTimeLogsByEmployeeUuid
{
    public function handle($uuid)
    {
        $employee_time_logs = DB::table('employee_time_logs')
            ->where('employee_uuid', $uuid)
            ->get();


        // $evaluated_employee_logs = $employee_time_logs->map(function ($date) {

        //     return (object) [
        //         'date' => $date->date,
        //         'status' => $date->type_of_leave
        //     ];
        // });

        $evaluated_employee_logs = collect([]);

        foreach ($employee_time_logs as $date) {
            $status = '';

            if ($date->is_rest_day) {
                $status = 'Restday';
            } elseif ($date->type_of_leave) {
                $status = $date->type_of_leave;
            } elseif ($date->required_am_time_in !== null) {
                if ($date->am_time_in === null) {
                    $status = 'Absent';
                } elseif (Carbon::parse($date->am_time_in) > Carbon::parse($date->required_am_time_in)->addMinutes($date->grace_period_minutes)) {
                    $status = 'Late';
                } elseif (Carbon::parse($date->am_time_in) <= Carbon::parse($date->required_am_time_in)->addMinutes($date->grace_period_minutes)) {
                    $status = 'Present';
                }
            } elseif ($date->required_pm_time_in !== null) {
                if ($date->pm_time_in === null) {
                    $status = 'Absent';
                } elseif (Carbon::parse($date->pm_time_in) > Carbon::parse($date->required_pm_time_in)->addMinutes($date->grace_period_minutes)) {
                    $status = 'Late';
                } elseif (Carbon::parse($date->pm_time_in) <= Carbon::parse($date->required_pm_time_in)->addMinutes($date->grace_period_minutes)) {
                    $status = 'Present';
                }
            }



            $evaluated_employee_logs[] = (object) [
                'date' => $date->date,
                'day' => Carbon::today()->dayOfWeek($date->day_of_week)->format('l'),
                'status' => $status

            ];
        }

        dd($evaluated_employee_logs);
        return $evaluated_employee_logs;
    }
}
