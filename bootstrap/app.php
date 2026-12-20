<?php

use App\Http\Middleware\CheckFeatureFlag;
use App\Http\Middleware\EnsureUserIsApproved;
use App\Http\Middleware\SetPreferredLocale;
use App\Http\Middleware\ShareUnreadConversations;
use App\Http\Middleware\TwoFactorMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
        using: function () {
            $adminSubdomain = config('app.admin_subdomain');
            $baseUrl = config('app.base_url');
            $adminDomain = $adminSubdomain ? "{$adminSubdomain}.{$baseUrl}" : null;

            if ($adminDomain) {
                // Domaine public : laravel.test
                Route::middleware('web')
                    ->domain($baseUrl)
                    ->group(base_path('routes/web.php'));

                // Domaine admin : manager.laravel.test
                Route::middleware('web')
                    ->domain($adminDomain)
                    ->group(base_path('routes/manager.php'));
            } else {
                // Pas de sous-domaine : tout sur le même domaine
                Route::middleware('web')
                    ->group(base_path('routes/web.php'));

                Route::middleware('web')
                    ->group(base_path('routes/manager.php'));
            }

            // Routes API
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Faire confiance à NPM (reverse proxy)
        $middleware->trustProxies(at: '*');

        // Middleware web supplémentaires
        // Les permissions (rôles en base) : Gate::before du paquet socle, plus de middleware.
        $middleware->web(append: [
            SetPreferredLocale::class,
            ShareUnreadConversations::class,
        ]);

        // Alias de middleware
        $middleware->alias([
            'approved' => EnsureUserIsApproved::class,
            'feature' => CheckFeatureFlag::class,
            'two-factor' => TwoFactorMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
