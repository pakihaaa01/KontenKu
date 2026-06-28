<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Register custom middleware
        $middleware->alias([
            'check.user.active' => \App\Http\Middleware\CheckUserActive::class,
            'check.team.hierarchy' => \App\Http\Middleware\CheckTeamHierarchy::class,
            'ngrok.asset.url' => \App\Http\Middleware\NgrokAssetUrl::class,
        ]);

        // Add ngrok middleware to web middleware group
        $middleware->web(append: [
            \App\Http\Middleware\NgrokAssetUrl::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Http\Exceptions\PostTooLargeException $e, \Illuminate\Http\Request $request) {
            return redirect()->back()->with('error', 'File yang Anda upload terlalu besar. Maksimal upload tergantung konfigurasi server (biasanya 2MB - 8MB). Silakan kompress video Anda atau hubungi admin.');
        });
    })->create();
