<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class SetTenantContext
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {


        /**
         * This block runs on every request handled by the SetTenantContext middleware.
         * It ensures that the 'active_organization_id' is always present in the session
         * so that the 'BelongsToOrganization' trait can filter database queries correctly.
         */
        if (Auth::check()) {
            // 1. Attempt to retrieve the currently stored Organization UUID from the session.
            // This value determines which company's data the user is currently looking at.
            $sessionId = $request->session()->get('active_organization_id');

            // 2. LOGGING FOR TRACEABILITY: 
            // This is vital in a multi-tenant setup. If a user sees the wrong data or "No Data," 
            // you can check the logs to see if the session was correctly identified.
            Log::info('[Middleware] Checking Session', [
                'user_id' => Auth::user()->uuid,
                'session_exists' => $request->session()->has('active_organization_id'),
                'current_session_value' => $sessionId ?? 'NULL' // Useful for debugging empty sessions
            ]);

            // 3. THE "FIRST-LOGIN" OR "LOST SESSION" PROTECTION:
            // If the user just logged in (session is empty) or their session expired, we need to set a default.
            if (!$request->session()->has('active_organization_id')) {

                // 4. AUTO-DISCOVERY VIA TERNARY LINKS:
                // We look at the 'organizations' relationship on the User model.
                // This traverses: User -> UserRoleUnit -> OrganizationalUnit -> Organization.
                // It finds the first organization where this user has an assigned role.
                $firstOrg = Auth::user()->organizations()->first();

                if ($firstOrg) {
                    // 5. INITIALIZE THE CONTEXT:
                    // We save the found Organization UUID into the session.
                    // From this point forward, every query in the request will be filtered by this ID.
                    $request->session()->put('active_organization_id', $firstOrg->uuid);

                    Log::info('[Middleware] Session Initialized', ['org_uuid' => $firstOrg->uuid]);
                } else {
                    // 6. ERROR PREVENTION:
                    // If the user is logged in but has no links to ANY organization units,
                    // they are essentially a "homeless" user. We log a warning because this user
                    // will likely see an empty dashboard or encounter authorization errors.
                    Log::warning('[Middleware] No organizations found for user');
                }
            }
        }
        return $next($request);
    }
}
