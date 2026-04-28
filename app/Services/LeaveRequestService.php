<?php

namespace App\Services;

use App\Models\LeaveRequest;
use App\Models\RequestApproval;
use App\Models\RequestRejections;
use App\Models\ApprovalStep;
use App\Models\ApprovalChain;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class LeaveRequestService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function findUserUnitApprovalChain($user_units)
    {
        return ApprovalChain::whereIn('unit_id', $user_units)->pluck('uuid');
    }

    /**
     * Get pending requests - returns Collection (original method)
     * Keep this for backward compatibility if used elsewhere
     */
    public function getPendingRequests($user, $approval_chains_uuid)
    {
        // 1. Fetch all active requests (not rejected)
        $requests = LeaveRequest::with([
            'position.unit',
            'employee',
            'approval_chain.steps',
            'approvals',
            'rejection'
        ])
            ->whereDoesntHave('rejection')
            ->whereIn('approval_chain_id', $approval_chains_uuid)
            ->get();

        return $requests->filter(function ($request) use ($user) {
            $next_step = $request->next_step;

            return $next_step instanceof ApprovalStep
                && $user->roles()
                ->where('uuid', $next_step->role_id)
                ->exists();
        })->values();
    }

    /**
     * Get pending requests query - returns Query Builder
     * Use this for pagination and search
     */
    public function getPendingRequestsQuery($user, $approval_chains_uuid)
    {
        return LeaveRequest::with([
            'position.unit',
            'employee',
            'approval_chain.steps',
            'approvals',
            'rejection'
        ])
            ->whereDoesntHave('rejection')
            ->whereIn('approval_chain_id', $approval_chains_uuid);
    }

    /**
     * Get approved requests - returns Collection (original method)
     */
    public function getApprovedRequests($user, $approval_chains_uuid)
    {
        return LeaveRequest::with([
            'position.unit',
            'employee',
            'approval_chain.steps',
            'approvals'
        ])
            ->whereHas('approvals', function ($query) use ($user) {
                $query->where('approved_by', $user->uuid);
            })
            ->whereIn('approval_chain_id', $approval_chains_uuid)
            ->get();
    }

    /**
     * Get approved requests query - returns Query Builder
     * Use this for pagination and search
     */
    public function getApprovedRequestsQuery($user, $approval_chains_uuid)
    {
        return LeaveRequest::with([
            'position.unit',
            'employee',
            'approval_chain.steps',
            'approvals'
        ])
            ->whereHas('approvals', function ($query) use ($user) {
                $query->where('approved_by', $user->uuid);
            })
            ->whereIn('approval_chain_id', $approval_chains_uuid);
    }

    /**
     * Get rejected requests - returns Collection (original method)
     */
    public function getRejectedRequests($user, $approval_chains_uuid)
    {
        return LeaveRequest::with([
            'position.unit',
            'employee',
            'approval_chain.steps',
            'rejection'
        ])
            ->whereHas('rejection', function ($query) use ($user) {
                $query->where('rejected_by', $user->uuid);
            })
            ->whereIn('approval_chain_id', $approval_chains_uuid)
            ->get();
    }

    /**
     * Get rejected requests query - returns Query Builder
     * Use this for pagination and search
     */
    public function getRejectedRequestsQuery($user, $approval_chains_uuid)
    {
        return LeaveRequest::with([
            'position.unit',
            'employee',
            'approval_chain.steps',
            'rejection'
        ])
            ->whereHas('rejection', function ($query) use ($user) {
                $query->where('rejected_by', $user->uuid);
            })
            ->whereIn('approval_chain_id', $approval_chains_uuid);
    }
    
    public function setLeaveRequestStatus($uuid)
    {
        $leaveRequest = LeaveRequest::with(['approval_chain.steps.role', 'approvals', 'rejection'])
            ->find($uuid);

        if (!$leaveRequest) {
            return [
                'status' => false,
                'message' => 'Leave Request not found.'
            ];
        }

        if ($leaveRequest->rejection) {
            return [
                'status' => true,
                'data' => [
                    'status_label' => 'rejected',
                    'description'  => 'Rejected',
                    'current_step' => null,
                    'required_role' => $leaveRequest->next_step['rejector_role_name']->role->name
                ]
            ];
        }

        $nextStep = $leaveRequest->next_step;
        $last_approver_role_name = $leaveRequest->approval_chain->steps->last()->role->name;

        if ($nextStep === 'completed') {
            return [
                'status' => true,
                'data' => [
                    'status_label' => 'approved',
                    'description'  => 'Fully Approved',
                    'current_step' => null,
                    'required_role' => $last_approver_role_name
                ]
            ];
        }

        $roleName = $nextStep->role ? $nextStep->role->name : 'Unknown Role';

        return [
            'status' => true,
            'data' => [
                'status_label' => 'pending',
                'description'  => 'Waiting for ' . $roleName,
                'current_step' => $nextStep->level,
                'required_role' => $roleName,
            ]
        ];
    }

    public function approve($user, $uuid)
    {
        $request = LeaveRequest::find($uuid);

        if (!$request) {
            return ['status' => false, 'message' => 'Leave Request not found.'];
        }

        $current_step = $request->next_step;

        if (!($current_step instanceof ApprovalStep)) {
            return ['status' => false, 'message' => 'This request is already completed or rejected.'];
        }

        if (!$user->roles()->where('uuid', $current_step->role_id)->exists()) {
            return ['status' => false, 'message' => 'You are not authorized to approve at this level.'];
        }

        RequestApproval::create([
            'approvable_type' => LeaveRequest::class,
            'approvable_id'   => $request->uuid,
            'approved_by'     => $user->uuid,
            'approval_date'   => now(),
            'approval_sign'   => 'digital_sig_' . $user->uuid,
        ]);

        return ['status' => true, 'message' => 'Approved successfully.'];
    }

    public function reject($user, $uuid, $reason)
    {
        $request = LeaveRequest::find($uuid);

        if (!$request) {
            return ['status' => false, 'message' => 'Leave request not found.'];
        }

        if ($request->rejection) {
            return ['status' => false, 'message' => 'Request is already rejected.'];
        }

        RequestRejections::create([
            'rejectable_type' => LeaveRequest::class,
            'rejectable_id'   => $request->uuid,
            'rejected_by'     => $user->uuid,
            'reason'          => $reason,
            'rejection_date'  => now(),
        ]);

        return ['status' => true, 'message' => 'Request rejected successfully.'];
    }
}
