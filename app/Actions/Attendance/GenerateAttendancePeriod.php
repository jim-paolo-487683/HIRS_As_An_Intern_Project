<?php

namespace App\Actions\Attendance;

use App\Models\Attendance;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class GenerateAttendancePeriod
{
    public function handle($startDate, int $endOffset)
    {
        $start = Carbon::parse($startDate);
        $end = $start->copy()->addDays($endOffset - 1);

        $period = CarbonPeriod::create($start, $end);

        /** @var Carbon[] $dates */
        $dates = iterator_to_array($period);

        $formattedDates = collect($dates)->map(function ($date) {
            return [
                'date' => $date->format('Y-m-d'),
                'day_of_week' => $date->format('l')
            ];
        });

        return $formattedDates->values()->all();
    }

    // public function handle($startDate, $endDate)
    // {
    //     $start = Carbon::parse($startDate);
    //     $end = Carbon::parse($endDate);

    //     $period = CarbonPeriod::create($start, $end);

    //     /** @var Carbon[] $dates */
    //     $dates = iterator_to_array($period);

    //     $formattedDates = collect($dates)->map(function ($date) {
    //         return [
    //             'date' => $date->format('Y-m-d'),
    //             'day_of_week' => $date->format('l')
    //         ];
    //     });

    //     return $formattedDates->values()->all();
    // }
}
