<?php

namespace App\Actions\Employee;

use App\Models\Employee;

class GetEmployeeShiftScheduleByEmployeeUuid
{
    public function handle($employee)
    {
        // Returns an collection of array
        $employee_shift = Employee::with([
            'shift'
        ])
            ->findOrFail($employee)
            ->shift
            ->shift_schedules
            ->map(fn($model) => $model->toArray());

        return $employee_shift;

        // Returns a collection of object
        // $employee_shift = Employee::with([
        //     'shift'
        // ])
        //     ->findOrFail($employee)
        //     ->shift
        //     ->shift_schedules
        //     ->map(fn($model) => (object) $model->toArray());

        // return $employee_shift;

    }
}
