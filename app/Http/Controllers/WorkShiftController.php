<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Actions\WorkShift\GetAllWorkShifts;
use App\Actions\WorkShift\CreateWorkShift;
use Inertia\Inertia;

class WorkShiftController
{
    public function index(GetAllWorkShifts $getAllWorkShifts)
    {

        $workShifts = $getAllWorkShifts->handle()->map(function ($item) {
            return [
                'employee_id' => $item->employee_id,
                'weekday' => $item->day_of_week,
                'day_sched' => [
                    'start_time' => $item->start_time,
                    'end_time' => $item->end_time
                ]
            ];
        });

        return Inertia::render('Attendance', [
            'workingdays' => $workShifts
        ]);
    }

    // public function GetWorkingDayByEmployeeId(GetWorkingDaysByEmployeeId $getWorkingDayByEmployeeId, $id)
    // {

    //     $workingDays = $getWorkingDayByEmployeeId->handle($id)->map(function ($item) {
    //         return [
    //             'employee_id' => $item->employee_id,
    //             'weekday' => $item->day_of_week,
    //             'day_sched' => [
    //                 'start_time' => $item->start_time,
    //                 'end_time' => $item->end_time
    //             ],
    //         ];
    //     });

    //     // dd($workingDays);
    //     return Inertia::render('Attendance', [
    //         'workingdays' => $workingDays
    //     ]);
    // }

    public function create()
    {
        //
    }

    public function store(
        Request $request,
        CreateWorkShift $createWorkShift,
        GetAllWorkShifts $getAllWorkShifts
    ) {
        $createWorkShift->handle($request->all());

        // return response()->json($getAllEmployeeWorkingDays->handle());
    }

    public function show() {}

    public function edit() {}

    public function update() {}

    public function delete() {}
}
