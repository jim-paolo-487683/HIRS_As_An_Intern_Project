<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use App\Models\LeaveRequest;
use App\Models\OvertimeRequest;
use App\Models\TypeOfLeave;
use App\Models\ApprovalChain;
use App\Services\LeaveRequestService;

class MyRequestController extends Controller
{
    /**
     * Display a listing of the employee's leave requests.
     */
    protected $leave_request_service;

    public function __construct(LeaveRequestService $leave_request_service)
    {
        $this->leave_request_service = $leave_request_service;
    }

    //so is it possible that one controller have 2 post?
    public function index()
    {
        $user = Auth::user()->load([
            'employee',
            'employee.positions.unit',
            'employee.shift'
        ]);

        // dd($user);

        if (! $user->employee) {
            abort(403, 'You have no employee record in the organization');
        }

        $employee_uuid = $user->employee->uuid;
        $employee_positions = $user->employee->positions;

        // dd($employee_positions);

        // Fetch Leave Requests
        $leave_requests = LeaveRequest::where('employee_id', $employee_uuid)
            ->with([
                'type_of_leave',
                'approval_chain.steps.role', // approval order
                'approvals.user',            // who approved
                'rejection.user'             // who rejected
            ])
            ->latest()
            ->get();

        // dd($leave_requests[0]->approvals[0]->user);    
        // dd($leave_requests);    

        // dd($this->leave_request_service->setLeaveRequestStatus($leave_requests[0]->uuid)['data']['current_step']);

        $types_of_leave = TypeOfLeave::all();

        // Apply approval status per request
        $leave_requests = $leave_requests->map(function ($leave) {
            $statusData = $this->leave_request_service
                ->setLeaveRequestStatus($leave->uuid);

            $leave->current_step = $statusData['data']['current_step'] ?? null;
            $leave->status_label = $statusData['data']['status_label'] ?? null;
            $leave->role_name = $statusData['data']['required_role'] ?? null;

            return $leave;
        });

        // dd($leave_requests);

        return Inertia::render('MyRequest', [
            'user' => $user,
            'leave_requests' => $leave_requests,
            'types_of_leave' => $types_of_leave,
            'employee_positions' => $employee_positions
            // 'overtimeRequests' => $overtimeRequests,

        ]);
    }

    public function leave_request_create() {}


    public function leave_request_store(Request $request)
    {
        $validated = $request->validate([
            'leave_type_uuid' => ['required', 'exists:type_of_leaves,uuid'],
            'employee_position_uuid' => ['required', 'exists:positions,uuid'],
            'date_from'       => ['required', 'date'],
            'date_to'         => ['required', 'date', 'after_or_equal:date_from'],
            'reason'          => ['nullable', 'string'] ?? null,
        ]);

        // dd($validated['reason']);

        $user = Auth::user()->load([
            'employee',
        ]);

        $employee_uuid = $user->employee->uuid;

        // Get the approval chain of the request
        $approval_chain = ApprovalChain::whereHas('unit.positions', function ($q) use ($validated) {
            $q->where('uuid', $validated['employee_position_uuid']);
        })
            ->with([
                'unit.positions' => fn($q) =>
                $q->where('uuid', $validated['employee_position_uuid'])
            ])
            ->first();

        // if (is_null($approval_chain)) {
        //     // This will tell you exactly what position UUID failed to find a chain
        //     dd("Search failed for Position UUID: " . $validated['employee_position_uuid']);
        // }

        LeaveRequest::create([
            'employee_id' => $employee_uuid,
            'approval_chain_id' => $approval_chain->uuid,
            'type_of_leave_id' => $validated['leave_type_uuid'],
            'position_id' => $validated['employee_position_uuid'],
            'purpose_of_leave' => $validated['reason'],
            'start_date' => $validated['date_from'],
            'end_date' => $validated['date_to'],
            'date_filed' => now()
        ]);

        return redirect()
            ->route('myrequest')
            ->with('success', 'Leave Request Create Successfully.');
    }

    // public function leave_request_store(Request $request)
    // {
    //     $user = Auth::user();

    //     if (!$user || !$user->employee) {
    //         abort(403, 'Employee record not found.');
    //     }

    //     $employeeUuid = $user->employee->uuid;

    //     $validated = $request->validate([
    //         'leave_type_code' => 'required|in:VL,SL,EL',
    //         'date_from'       => 'required|date',
    //         'date_to'         => 'required|date|after_or_equal:date_from',
    //         'reason'          => 'nullable|string',
    //     ]);

    //     $leaveRequest = LeaveRequest::create([
    //         ...$validated,
    //         'employee_id' => $employeeUuid,
    //         'status'        => 'Pending',
    //         'submitted_at'  => now(),
    //     ]);

    //     return redirect()
    //         ->route('myrequest')
    //         ->with('success', 'Leave Request Create Successfully.');
    // }

    public function store_overtime(Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->employee) {
            abort(403, 'Employee record not found.');
        }

        $employeeUuid = $user->employee->uuid;

        $validated = $request->validate([
            'ot_date'   => 'required|date',
            'time_from' => 'required|date_format:H:i',
            'time_to'   => 'required|date_format:H:i|after_or_equal:time_from',
            'reason'    => 'nullable|string',
        ]);

        $overtimeRequest = OvertimeRequest::create([
            ...$validated,
            'employee_id' => $employeeUuid,
            'status'        => 'Pending',
            'submitted_at'  => now(),
        ]);

        return redirect()
            ->route('myrequest')
            ->with('success', 'Overtime Request Created Successfully.');
    }

    public function leave_request_destroy(LeaveRequest $leave_request)
    {
        $leave_request->delete();
    }
}
