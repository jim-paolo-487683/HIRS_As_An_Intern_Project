<?php

namespace App\Http\Controllers;

use App\Actions\Employee\GetEmployeeShift;
use App\Models\Department;
use App\Models\Employee;
use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Http\Requests\GenerateDateRequest;
use App\Actions\Leave\RessolveEmployeeLeaveDates;
use App\Actions\Employee\GetEmployeeShiftScheduleByEmployeeUuid;
use App\Actions\Leave\GetEmployeeLeavesByEmployeeUuid;
use App\Actions\Shift\GetShiftByEmployeeUuid;
use App\Actions\EmployeeTimeLog\GetEmployeeLatestTimeLog;
use App\Actions\EmployeeTimeLog\GetMostRecentBatchOfEmployeeTimeLogs;
use App\Actions\Excel\ImportExcel;
use App\Actions\Attendance\ImportAttendanceExcel;
use App\Actions\Excel\ExcelRowStreamer;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Models\EmployeeTimeLogs;

class AttendanceController extends Controller
{
    public function index()
    {
        $employees = Employee::with(['departments', 'shift'])
            ->latest()
            ->paginate(10);

        // dd($employees);

        return Inertia::render('Attendance', compact('employees'));
    }

    public function importExcelFile(Request $request)
    {
        $file = $request->file('excel_file');
        $file_path = $file->getRealPath();

        // dd($file);
        // // $sheets = (new ImportExcel)->handle($path);
        // $reader = IOFactory::createReaderForFile($path);

        // $sheetInfo = $reader->listWorksheetInfo($path);

        // dd($sheetInfo);

        $importer = new ImportAttendanceExcel(new ExcelRowStreamer());

        $importer->handle(
            file_path: $file_path,
            employee_column_set: 2,
            year_month: '2025/11',
            employee_no: 1,
            // debug: true
        );

        dd("done");
    }

    public function createAttendance(
        Employee $employee,
        GetEmployeeShiftScheduleByEmployeeUuid $getEmployeeShiftScheduleByEmployeeUuid,
        GetEmployeeShift $getEmployeeShift,
        GetEmployeeLatestTimeLog $getEmployeeLatestTimeLog,
        GetMostRecentBatchOfEmployeeTimeLogs $getMostRecentBatchOfEmployeeTimeLogs
    ) {
        
        $latest_batch = $getMostRecentBatchOfEmployeeTimeLogs->handle($employee->uuid);

        // $lates_batch_date = collect($latest_batch)->pluck('date');

        // dd($latest_batch);

        // Get employee shift
        $employee_shift = $getEmployeeShift->handle($employee->uuid);

        // Get emoloyee last time log
        $employee_latest_time_log = $getEmployeeLatestTimeLog->handle($employee->uuid);

        // dd($employee_latest_time_log);

        // return Inertia::render('attendance/Create', [
        //     'employee' => $employee,
        //     'employee_shift' => $employee_shift,
        //     'employee_latest_time_log' => $employee_latest_time_log,
        //     'employee_latest_time_log_batch' => $latest_batch
        // ]);

        return Inertia::render('attendance/ImportExcelFile', [

        ]);
    }

    public function generateDates(
        GenerateDateRequest $generateDateRequest,
        GetEmployeeShift $getEmployeeShift,
        GetEmployeeLatestTimeLog $getEmployeeLatestTimeLog
    ) {
        // $uuid = $request->query('uuid');
        // $first_name = $request->query('first_name');
        // $middle_name = $request->query('middle_name');
        // $last_name = $request->query('last_name');
        // $start = $request->query('start_date');
        // $number_of_days = $request->query('number_of_days');

        $data = $generateDateRequest->validated();

        // dd($data);

        // dd($request->query('start_date'));

        // $Employee dates resolver
        $dates = (new RessolveEmployeeLeaveDates)->handle($data['uuid'], $data['start_date'], $data['number_of_days']);

        $dates = $dates->map(fn($date) => [
            'date' => Carbon::parse($date['date'])->toDateString(), //must convert to string for serialization to frontend
            'day_of_week' => $date['day_of_week'],
            'on_leave' => $date['on_leave'],
            'type_of_leave' => $date['type_of_leave'],
            'required_am_time_in' => $date['required_am_time_in'],
            'required_am_time_out' => $date['required_am_time_out'],
            'required_pm_time_in' => $date['required_pm_time_in'],
            'required_pm_time_out' => $date['required_pm_time_out'],
            'break_minutes' => $date['break_minutes'],
            'grace_period_minutes' => $date['grace_period_minutes'],
            'required_hours_per_day' => $date['required_hours_per_day'],
            'is_rest_day' => $date['is_rest_day'],
            'is_flexi' => $date['is_flexi'],
            'flexi_time_from' => $date['flexi_time_from'],
            'flexi_time_to' => $date['flexi_time_to'],
            'cross_midnight' => $date['cross_midnight']
        ]);

        // Get employee shift
        $employee_shift = $getEmployeeShift->handle($data['uuid']);

        // Get emoloyee last time log
        $employee_latest_time_log = $getEmployeeLatestTimeLog->handle($data['uuid']);

        // dd($employee_latest_time_log->am_time_out);

        // dd($dates);
        return Inertia::render('attendance/Create', [
            'employee' => [
                'uuid' => $data['uuid'],
                'first_name' => $data['first_name'],
                'middle_name' => $data['middle_name'],
                'last_name' => $data['last_name']
            ],
            'dates' => $dates,
            'employee_shift' => $employee_shift,
            'employee_latest_time_log' => $employee_latest_time_log
        ]);
    }

    public function storeEmployeeTimeLogs(
        Request $request,
        GetEmployeeLatestTimeLog $getEmployeeLatestTimeLog,
    ) {
        // $data = $generateDateRequest->validated();

        // // Get employee shift
        // $employee_shift = $getEmployeeShift->handle($data['uuid']);

        // // Get emoloyee last time log
        // $employee_latest_time_log = $getEmployeeLatestTimeLog->handle($data['uuid']);

        $validator = Validator::make($request->all(), [
            'attendance' => 'required|array',
            'attendance.*.employee_uuid' => 'required|string|uuid',
            'attendance.*.date' => 'required|date',
            'attendance.*.day_of_week' => 'required|integer|min:0|max:6',
            'attendance.*.on_leave' => 'boolean',
            'attendance.*.type_of_leave' => 'nullable|string',
            'attendance.*.required_am_time_in' => 'nullable',
            'attendance.*.required_am_time_out' => 'nullable',
            'attendance.*.required_pm_time_in' => 'nullable',
            'attendance.*.required_pm_time_out' => 'nullable',
            'attendance.*.break_minutes' => 'required|integer|min:0',
            'attendance.*.grace_period_minutes' => 'required|integer|min:0',
            'attendance.*.required_hours_per_day' => 'required|numeric|min:0',
            'attendance.*.is_rest_day' => 'required|boolean',
            'attendance.*.is_flexi' => 'required|boolean',
            'attendance.*.flexi_time_from' => 'nullable',
            'attendance.*.flexi_time_to' => 'nullable',
            'attendance.*.cross_midnight' => 'required|boolean',
            'attendance.*.am_time_in' => 'nullable',
            'attendance.*.am_time_out' => 'nullable',
            'attendance.*.pm_time_in' => 'nullable',
            'attendance.*.pm_time_out' => 'nullable',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // dd($request->attendance[0]);

        try {
            DB::transaction(function () use ($request, $getEmployeeLatestTimeLog) {
                $attendance = $request->attendance;

                if (empty($attendance)) {
                    return;
                }

                // Get the first row to check if we need to update previous time log
                $firstRow = $attendance[0];
                $employee_uuid = $firstRow['employee_uuid'];
                $shouldSkipFirstRow = false;

                // STEP 1: Update previous time log if cross_midnight is true
                if ($firstRow['cross_midnight']) {
                    $latestTimeLog = $getEmployeeLatestTimeLog->handle($employee_uuid);

                    if ($latestTimeLog) {
                        $updateData = [];

                        // Update AM time in if it exists in the first row
                        if (!empty($firstRow['am_time_in'])) {
                            $updateData['am_time_in'] = $firstRow['am_time_in'];
                        }

                        // Update PM time in if it exists in the first row
                        if (!empty($firstRow['pm_time_in'])) {
                            $updateData['pm_time_in'] = $firstRow['pm_time_in'];
                        }

                        // Only update if there's data to update
                        if (!empty($updateData)) {
                            EmployeeTimeLogs::where('uuid', $latestTimeLog->uuid)
                                ->update($updateData);

                            // Mark to skip first row in creation
                            $shouldSkipFirstRow = true;
                        }
                    }
                }

                // STEP 2: Insert new attendance records (skip first row if it was used for update)
                foreach ($attendance as $index => $item) {
                    // Skip first row if it was used to update previous time log
                    if ($index === 0 && $shouldSkipFirstRow) {
                        continue;
                    }

                    EmployeeTimeLogs::create([
                        // Core Identifiers
                        'employee_uuid' => $item['employee_uuid'],
                        'date' => $item['date'],
                        'day_of_week' => $item['day_of_week'],

                        // Leave Information
                        'on_leave' => $item['on_leave'],
                        'type_of_leave' => $item['type_of_leave'],

                        // Required/Scheduled Times
                        'required_am_time_in' => $item['required_am_time_in'],
                        'required_am_time_out' => $item['required_am_time_out'],
                        'required_pm_time_in' => $item['required_pm_time_in'],
                        'required_pm_time_out' => $item['required_pm_time_out'],

                        // Schedule Parameters
                        'break_minutes' => $item['break_minutes'],
                        'grace_period_minutes' => $item['grace_period_minutes'],
                        'required_hours_per_day' => $item['required_hours_per_day'],
                        'is_rest_day' => $item['is_rest_day'],
                        'is_flexi' => $item['is_flexi'],
                        'flexi_time_from' => $item['flexi_time_from'],
                        'flexi_time_to' => $item['flexi_time_to'],
                        'cross_midnight' => $item['cross_midnight'],

                        // Actual Time Logs (Clock In/Out)
                        'am_time_in' => $item['am_time_in'],
                        'am_time_out' => $item['am_time_out'],
                        'pm_time_in' => $item['pm_time_in'],
                        'pm_time_out' => $item['pm_time_out'],
                    ]);
                }
            });
            // dd($validator);
            return redirect()
                ->route('create_attendance')
                ->with('success', 'Attendance saved successfully!');

            // return Inertia::render('attendance/Create', [
            //     'employee' => [
            //         'uuid' => $data['uuid'],
            //         'first_name' => $data['first_name'],
            //         'middle_name' => $data['middle_name'],
            //         'last_name' => $data['last_name']
            //     ],
            //     // 'dates' => $dates,
            //     'employee_shift' => $employee_shift,
            //     'employee_latest_time_log' => $employee_latest_time_log
            // ]);    
        } catch (\Exception $e) {
            Log::error('Failed to save attendance: ' . $e->getMessage());

            return back()
                ->with('error', 'Failed to save attendance. Please try again.')
                ->withInput();
        }
    }
}
