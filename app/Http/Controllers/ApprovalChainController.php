<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\User;
use App\Models\OrganizationalUnit;
use App\Models\Feature;
use Illuminate\Support\Facades\Log;
use App\Models\ApprovalChain;
use App\Models\ApprovalStep;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\ApprovalChainResource;

class ApprovalChainController extends Controller
{
    public function index()
    {
        $approval_chains = ApprovalChain::with([
            'feature' => function ($query) {
                $query->select('uuid', 'name');
            },
            'unit' => function ($query) {
                $query->select('uuid', 'name', 'type');
            }
        ])
            ->whereHas('unit')
            ->orderBy('created_at', 'desc')
            ->get();

        // $approval_chains = collect();

        // dd(ApprovalChainResource::collection($approval_chains)[0]->description);

        return Inertia::render('ApprovalChain', [
            'approval_chains' => ApprovalChainResource::collection($approval_chains)
        ]);
    }

    public function create()
    {
        // $users = User::select('id', 'uuid', 'name')->get();
        // $users = User::select('id', 'uuid', 'name')->get();

        $activeOrgId = session('active_organization_id');

        $tags_config = config('requests');

        // Only get the feature that are requestable
        $features = Feature::whereIn('tag', $tags_config)
            ->orderBy('name')
            ->get(['uuid', 'name']);

        // Get roles ordered by code    
        $roles = Role::orderBy('code', 'desc')
            ->get(['id', 'uuid', 'name', 'code', 'tag']);

        // Used for debugging
        Log::info('CreateApprovalChain: active organization ID', [
            'active_organization_id' => $activeOrgId,
        ]);

        // Only get the units for the active organization
        $units = OrganizationalUnit::where('organization_id', $activeOrgId)
            ->select('id', 'uuid', 'name', 'parent_id')
            ->orderBy('name')
            ->get();


        Log::info('CreateApprovalChain: data loaded', [
            'units_count' => $units->count(),
        ]);

        return Inertia::render('approvalchain/CreateApprovalChain', [
            'features' => $features,
            'units' => $units,
            'roles' => $roles
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'feature_uuid' => ['required'],
            'unit_uuid'    => ['required'],
            'steps'        => ['required', 'array', 'min:1'],
            'steps.*.role_uuid' => ['required', 'exists:roles,uuid'],
            'steps.*.level'     => ['required', 'integer', 'min:1'],
        ]);

        // dd($validated['steps'][1]['level']);

        DB::transaction(function () use ($validated) {

            $feature = Feature::where('uuid', $validated['feature_uuid'])->firstOrFail();
            $unit    = OrganizationalUnit::where('uuid', $validated['unit_uuid'])->firstOrFail();

            //Create approval chain
            $chain = ApprovalChain::create([
                'feature_id'    => $feature->uuid,
                'unit_id'       => $unit->uuid,
                'description'   => $feature->name . ' - ' . $unit->name,
                'is_active'     => true,
                'created_by'    => Auth::user()->uuid,
                'updated_by'    => Auth::user()->uuid
            ]);

            //Create approval steps
            foreach ($validated['steps'] as $step) {
                $role = Role::where('uuid', $step['role_uuid'])->firstOrFail();
                // dd($step['level']);
                ApprovalStep::create([
                    'approval_chain_id' => $chain->uuid,
                    'role_id'           => $role->uuid,
                    'level'             => $step['level']
                ]);
            }
        });

        return redirect()
            ->route('approval_chains')
            ->with('success', 'Approval Chain created successfully.');
    }

    public function destroy(ApprovalChain $approvalChain)
    {
        $approvalChain->delete();
    }

    // public function create()
    // {
    //     // $users = User::select('id', 'uuid', 'name')->get();

    //     $activeOrgId = session('active_organization_id');

    //     $features = Feature::orderBy('name')->get(['uuid', 'name']);

    //     Log::info('CreateApprovalChain: active organization ID', [
    //         'active_organization_id' => $activeOrgId,
    //     ]);

    //     $units = OrganizationalUnit::where('organization_id', $activeOrgId)
    //         ->select('id', 'uuid', 'name', 'parent_id')
    //         ->orderBy('name')
    //         ->get();

    //     Log::info('CreateApprovalChain: data loaded', [
    //         'units_count' => $units->count(),
    //     ]);

    //     return Inertia::render('approvalchain/CreateApprovalChain', [
    //         'features' => $features,
    //         'units' => $units,
    //     ]);
    // }

    // public function index()
    // {
    //     // // Fetch paginated workflows with their steps and the roles assigned to each step
    //     // $approvals = ApprovalWorkflow::with([
    //     //     'steps.role' // load each step's role
    //     // ])
    //     //     ->orderBy('code')
    //     //     ->paginate(15);

    //     // // Fetch all roles that are operational (can be approvers)
    //     // $approverRoles = Role::orderBy('name')
    //     //     ->get(['uuid', 'name', 'code']);

    //     return Inertia::render('ApprovalChain', [
    //         // 'approvals'    => $approvals,
    //         // 'approverRoles' => $approverRoles, // pass to Vue for selection in steps
    //     ]);
    // }
}
