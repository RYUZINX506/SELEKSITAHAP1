<?php
declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class VerifyPaymentWebhookSignature
{
    /**
     * @param Closure(Request): Response $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $secret = (string) config('services.payment.webhook_secret', '');

        if ($secret === '') {
            return response()->json([
                'status' => 'error',
                'message' => 'Webhook secret not configured',
            ], 500);
        }

        $providedSignature = (string) $request->header('X-Payment-Signature', '');

        if ($providedSignature === '') {
            return response()->json([
                'status' => 'error',
                'message' => 'Missing signature header',
            ], 401);
        }

        $payload = (string) $request->getContent();
        $expectedSignature = hash_hmac('sha256', $payload, $secret);

        if (!hash_equals($expectedSignature, $providedSignature)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid signature',
            ], 401);
        }

        return $next($request);
    }
}