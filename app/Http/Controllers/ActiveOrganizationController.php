<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ActiveOrganizationController extends Controller
{


    /**
     * Switch the active organization context.
     */
    public function update(Request $request, string $uuid)
    {
        $user = Auth::user();

        // 🛡️ SECURITY CHECK: The Ternary Path
        // We check if there is ANY unit belonging to the TARGET organization 
        // that is assigned to this user in the user_role_unit table.
        $hasAccess = DB::table('user_role_unit')
            ->join('organizational_units', 'user_role_unit.unit_id', '=', 'organizational_units.uuid')
            ->where('user_role_unit.user_id', $user->uuid)
            ->where('organizational_units.organization_id', $uuid)
            ->exists();

        if (!$hasAccess) {
            Log::warning('[Controller] Unauthorized switch attempt', [
                'user_id' => $user->uuid,
                'attempted_org' => $uuid
            ]);
            return back()->with('error', 'You do not have access to this organization.');
        }

        // ✅ SUCCESS: Update the session only.
        // No need to touch the users table.
        $request->session()->put('active_organization_id', $uuid);

        Log::info('[Controller] Organization Switched', [
            'user' => $user->email,
            'new_org' => $uuid
        ]);

        return back()->with('message', 'Switched successfully.');
    }
}
