<?php

namespace App\Http\Controllers;


use App\Models\ApprovalRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ApprovalWorkflow;
use App\Models\Applicant;
use App\Models\LeaveRequest;
use App\Models\OvertimeRequest;
use App\Models\TypeOfLeave;
use App\Services\LeaveRequestService;
use Inertia\Inertia;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\ApprovalChain;


class LeaveRequestController extends Controller
{
    protected $leave_request_service;

    public function __construct(LeaveRequestService $leave_request_service)
    {
        $this->leave_request_service = $leave_request_service;
    }

    /**
     * List all approval requests (paginated, optionally filtered by user or status)
     */
  public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->input('search');

        // Get user units
        $user_units = $user->units()->pluck('uuid');

        $approval_chains_uuid = $this->leave_request_service->findUserUnitApprovalChain($user_units);

        // Get pending leave requests with pagination and search
        // Note: For pending requests, we need to filter by user role after fetching
        // because it depends on the next_step accessor
        $pending_requests_query = $this->leave_request_service
            ->getPendingRequestsQuery($user, $approval_chains_uuid)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('employee', function ($employeeQuery) use ($search) {
                        $employeeQuery->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('middle_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('employee_id', 'like', "%{$search}%");
                    })
                    ->orWhere('purpose_of_leave', 'like', "%{$search}%")
                    ->orWhere('start_date', 'like', "%{$search}%")
                    ->orWhere('end_date', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        // Filter by user role (must be done on collection due to next_step accessor)
        $filtered_pending = $pending_requests_query->filter(function ($request) use ($user) {
            $next_step = $request->next_step;
            return $next_step instanceof \App\Models\ApprovalStep
                && $user->roles()->where('uuid', $next_step->role_id)->exists();
        })->values();

        // Manual pagination of filtered results
        $per_page = 25;
        $current_page = request()->input('page', 1);
        $total = $filtered_pending->count();
        
        $pending_leave_requests = new \Illuminate\Pagination\LengthAwarePaginator(
            $filtered_pending->forPage($current_page, $per_page),
            $total,
            $per_page,
            $current_page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        // Get rejected leave requests with pagination and search
        $rejected_leave_requests = $this->leave_request_service
            ->getRejectedRequestsQuery($user, $approval_chains_uuid)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('employee', function ($employeeQuery) use ($search) {
                        $employeeQuery->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('middle_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('employee_id', 'like', "%{$search}%");
                    })
                    ->orWhere('purpose_of_leave', 'like', "%{$search}%")
                    ->orWhere('start_date', 'like', "%{$search}%")
                    ->orWhere('end_date', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(2)
            ->withQueryString();

        // Get approved leave requests with pagination and search
        $approved_leave_requests = $this->leave_request_service
            ->getApprovedRequestsQuery($user, $approval_chains_uuid)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('employee', function ($employeeQuery) use ($search) {
                        $employeeQuery->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('middle_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('employee_id', 'like', "%{$search}%");
                    })
                    ->orWhere('purpose_of_leave', 'like', "%{$search}%")
                    ->orWhere('start_date', 'like', "%{$search}%")
                    ->orWhere('end_date', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(2)
            ->withQueryString();

        $types_of_leave = TypeOfLeave::all();

        return Inertia::render('LeaveRequests', [
            'pending_leave_requests' => $pending_leave_requests,
            'approved_leave_requests' => $approved_leave_requests,
            'rejected_leave_requests' => $rejected_leave_requests,
            'types_of_leave' => $types_of_leave,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    public function approve_leave_request(Request $request, $uuid)
    {
        // dd($uuid);
        $result = $this->leave_request_service->approve(Auth::user(), $uuid);

        // dd($result);

        if ($result['status']) {
            return back()->with('success', $result['message']);
        }

        return back()->with('error', $result['message']);
    }


    public function reject_leave_request(Request $request, $uuid)
    {
        $validated = $request->validate(['reason' => 'required|string']);

        // dd($validated['reason']);

        // Call the service
        $result = $this->leave_request_service->reject(Auth::user(), $uuid, $validated['reason']);

        if ($result['status']) {
            return back()->with('success', $result['message']);
        }

        return back()->with('error', $result['message']);
    }


    /**
     * Show a specific approval request
     */
    public function show(ApprovalRequest $approvalRequest)
    {
        $approvalRequest->load('workflow.steps.role', 'actions.step.role', 'actions.requester');
        return response()->json($approvalRequest);
    }

    /**
     * Store a new approval request (when a user triggers a workflow)
     */
    public function store(Request $request)
    {
        $request->validate([
            'approval_workflow_uuid' => 'required|exists:approval_workflows,uuid',
            'approvable_type' => 'required|string',
            'approvable_uuid' => 'required|uuid',
        ]);

        $approvalRequest = ApprovalRequest::create([
            'uuid' => Str::uuid(),
            'approval_workflow_uuid' => $request->approval_workflow_uuid,
            'approvable_type' => $request->approvable_type,
            'approvable_uuid' => $request->approvable_uuid,
            'requested_by_user_uuid' => Auth::id(),
            'status' => 'pending',
            'current_step' => 1,
        ]);

        return response()->json($approvalRequest, 201);
    }

    /**
     * Update a request (e.g., status or step progression)
     */
    public function update(Request $request, ApprovalRequest $approvalRequest)
    {
        $request->validate([
            'status' => 'in:pending,approved,rejected',
            'current_step' => 'integer|min:1',
        ]);

        $approvalRequest->update($request->only(['status', 'current_step']));

        return response()->json($approvalRequest);
    }

    /**
     * Delete a request (optional)
     */
    public function destroy(ApprovalRequest $approvalRequest)
    {
        $approvalRequest->delete();
        return response()->noContent();
    }
}

