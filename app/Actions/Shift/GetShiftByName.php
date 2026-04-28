<?php

namespace App\Actions\Shift;

use Illuminate\Support\Facades\DB;
use App\Models\Shift;

class GetShiftByName
{
    public function handle($shift_name)
    {
        $shift = Shift::with([
            'shift_schedules' => function ($q) {
                $q->where('required_hours_per_day', '>', 7.00);
            }
        ])
        ->where('shift_name', $shift_name)
        ->first();

        return $shift ? $shift->shift_schedules : 'No Records Found';
    }
}