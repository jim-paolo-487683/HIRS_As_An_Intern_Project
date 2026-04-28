<?php

namespace App\Actions\Leave;

use App\Models\Leave;
use Illuminate\Support\Facades\DB;

class GetEmployeeLeavesByEmployeeUuid
{
    public function handle($uuid)
    {
        $employee_leaves = DB::table('leaves')
            ->where('employee_uuid', $uuid)
            ->where('status', 'Approved')
            ->get();

        return $employee_leaves;
    }
}
