<?php
declare(strict_types=1);

use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\PaymentWebhookController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/checkout', [CheckoutController::class, 'store']);
    Route::post('/payments/webhook', [PaymentWebhookController::class, 'handle'])
        ->middleware('payment.webhook');
});
