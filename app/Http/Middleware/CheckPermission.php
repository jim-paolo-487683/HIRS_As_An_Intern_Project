<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(
        Request $request,
        Closure $next,
        string $module,
        string $action
    ): Response {
        $user = $request->user(); // ✅ correct for Laravel 11

        if (! $user || ! $user->hasPermission($module, $action)) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
