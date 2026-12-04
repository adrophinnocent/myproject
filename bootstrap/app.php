<?php

use App\Http\Controllers\AssetFallbackController;
use App\Http\Middleware\DiscoveryHeaders;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\NegotiateMarkdown;
use App\Http\Middleware\RedirectWww;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // Shared-hosting fallback for a document root that is only a
            // partial copy of public/. These routes are registered outside the
            // web middleware group so static assets do not start a session.
            Route::get('/build/{path}', [AssetFallbackController::class, 'build'])
                ->where('path', '.*')
                ->name('assets.build');

            Route::get('/icons/{path}', [AssetFallbackController::class, 'icon'])
                ->where('path', '.*')
                ->name('assets.icons');

            Route::get('/manifest.json', [AssetFallbackController::class, 'manifest'])
                ->name('assets.manifest');
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->use([
            SecurityHeaders::class,
        ]);
        $middleware->alias([
            'admin' => IsAdmin::class,
        ]);
        $middleware->web(append: [
            RedirectWww::class,
            SetLocale::class,
            NegotiateMarkdown::class,
            DiscoveryHeaders::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
