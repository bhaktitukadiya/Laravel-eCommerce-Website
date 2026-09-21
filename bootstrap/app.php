<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function ($middleware) {
        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('admin*') ? route('admin.login') : route('login'));

        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );

        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, Request $request) {
            if ($request->is('admin*')) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => '404 - Admin page not found.'], 404);
                }

                if (auth()->check()) {
                    $user = auth()->user();
                    if ($user->hasAdminAccess()) {
                        return redirect()->route('dashboard')
                            ->with('warning', '404 - The requested admin page was not found.')
                            ->with('error', '404 - The requested admin page was not found.');
                    }

                    $previous = url()->previous();
                    $target = ($previous && !str_contains($previous, '/admin') && $previous !== url()->current())
                        ? redirect()->to($previous)
                        : redirect()->route('home');

                    return $target
                        ->with('warning', 'You are not authorise to access')
                        ->with('error', 'You are not authorise to access');
                }

                return redirect()->route('admin.login')
                    ->with('warning', '404 - Page not found. Please log in.')
                    ->with('error', '404 - Page not found. Please log in.');
            }
        });
    })->create();
