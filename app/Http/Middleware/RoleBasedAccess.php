<?php

namespace App\Http\Middleware;

use App\Models\Permission;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleBasedAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $feature_tag, string $permission_slug): Response
    {
        $user = $request->user();

        // dd($user->user());

        if (! $user) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized'], 401);
            }

            return redirect()->route('login');
        }

        $permission = Permission::query()->where('tag', $permission_slug)->first();

        if (! $permission) {
            // if ($request->expectsJson()) {
            //     return response()->json(['message' => 'Forbidden: Invalid Permission'], 403);
            // }
            abort(403, 'Security configuration error: Permission not found.');
        }

        $featureTags = explode('|', $feature_tag);

        // dd($featureTags);

        $hasAccess = $user->roles()
            ->whereHas('app_features', function ($query) use ($featureTags, $permission) {
                $query->whereIn('tag', $featureTags)
                    ->where('role_feature_permissions.permission_id', $permission->uuid);
            })
            ->exists();

        // dd($hasAccess);    

        if (! $hasAccess && $user->roles()->where('code', '>', 999)->exists()) {
            $hasAccess = true;
        }

        if (! $hasAccess) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'You are not authorized to access this resource.',
                ], 403);
            }

            abort(403, 'You are not authorized to access this page.');
        }

        return $next($request);
    }
}