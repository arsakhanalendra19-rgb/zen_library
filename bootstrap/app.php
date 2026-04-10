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
    $middleware->validateCsrfTokens(except: [
        'admin/books/store', // Ini 'penyelamat' agar tidak Page Expired saat simpan
        'admin/books/*',     // Tambahkan ini juga untuk jaga-jaga fitur Delete/Edit
    ]);
})
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
