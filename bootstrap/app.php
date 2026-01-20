<?php
declare(strict_types=1);

use App\Exceptions\PaymentGatewayException;
use App\Exceptions\DuplicatePaymentReferenceException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'payment.webhook' => App\Http\Middleware\VerifyPaymentWebhookSignature::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (PaymentGatewayException $e, Request $request) {
            if (!$request->expectsJson()) {
                return null;
            }

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 502);
        });

        $exceptions->render(function (DuplicatePaymentReferenceException $e, Request $request) {
            if (!$request->expectsJson()) {
                return null;
            }

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 409);
        });
    })->create();
