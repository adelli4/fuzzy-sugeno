<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

register_shutdown_function(function () {
    $e = error_get_last();
    if ($e) {
        error_log('CEK FATAL: '.$e['message'].' di '.$e['file'].':'.$e['line']);
    }
});

error_log('CEK vendor: '.(file_exists(__DIR__.'/../vendor/autoload.php') ? 'ADA' : 'TIDAK ADA'));
error_log('CEK APP_KEY: '.(getenv('APP_KEY') ? 'ADA' : 'TIDAK ADA'));

require __DIR__.'/../vendor/autoload.php';

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Illuminate\Foundation\Configuration\Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('hitung.index'));
    })
    ->withExceptions(function (Illuminate\Foundation\Configuration\Exceptions $exceptions): void {
        $exceptions->report(function (Throwable $e) {
            error_log('CEK ERROR: '.get_class($e).': '.$e->getMessage().' di '.$e->getFile().':'.$e->getLine());
        });
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })
    ->create();

$app->handleRequest(Request::capture());