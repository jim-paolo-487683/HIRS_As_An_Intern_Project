<?php

use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\SetTenantContext;
use App\Http\Middleware\RoleBasedAccess;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->web(append: [
            SetTenantContext::class, // MUST BE FIRST
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,

        ]);
        // ✅ Route middleware aliases (Laravel 11 replacement for Kernel.php)
        $middleware->alias([
            'permission' => CheckPermission::class,
            'role-based-access' => RoleBasedAccess::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->respond(function (Response $response, Throwable $exception, Request $request) {

            if ($request->header('X-Inertia')) {
                if ($response->getStatusCode() === 403) {
                    return Inertia::render('errors/403', [
                        'status' => 403,
                        'message' => $exception->getMessage() ?: 'You are not authorized to access this resource.',
                    ])
                        ->toResponse($request)
                        ->setStatusCode(403);
                }

                if ($response->getStatusCode() === 419) {
                    dd('The page expired, please try again.');
                    // return Inertia::render('errors/419', [
                    //     'message' => 'The page expired, please try again.'
                    // ])
                    //     ->toResponse($request)
                    //     ->setStatusCode(419);
                }
            }

            return $response;
        });
    })
    ->create();
