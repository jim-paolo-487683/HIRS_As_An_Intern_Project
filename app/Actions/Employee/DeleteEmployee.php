<?php

namespace App\Actions\Employee;

use App\Models\Employee;

class DeleteEmployee
{
    public function handle($id): void
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();
    }
}
