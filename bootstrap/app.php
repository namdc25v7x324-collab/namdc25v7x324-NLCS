<?php

use App\Http\Middleware\AdminOnly;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['admin' => AdminOnly::class]);
        $middleware->redirectGuestsTo('/login');
        $middleware->trimStrings(except: ['new_password', 'confirm_password']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontFlash(['new_password', 'confirm_password']);

        // Lỗi khi gửi form được hiển thị lại ngay trên trang đang nhập.
        $exceptions->render(function (HttpExceptionInterface $error, Request $request) {
            $isForm = !$request->isMethodSafe() && !$request->is('api/*') && !$request->expectsJson();
            if ($isForm && in_array($error->getStatusCode(), [400, 401, 409, 429], true)) {
                return back()->withErrors(['form' => $error->getMessage()])
                    ->withInput($request->except(['password', 'current_password', 'new_password', 'confirm_password']));
            }
        });
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api', 'api/*') || $request->expectsJson(),
        );
    })
    ->create();
