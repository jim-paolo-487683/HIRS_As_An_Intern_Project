<?php

namespace App\Actions\Employee;

use App\Models\Employee;

class GetEmployeeShift
{
    public function handle($employee)
    {
        $employee_shift = Employee::with([
            'shift' => function ($q) {
                $q->with('shift_schedules');
            }
            ])
            ->find($employee);

        return $employee_shift;
    }
}