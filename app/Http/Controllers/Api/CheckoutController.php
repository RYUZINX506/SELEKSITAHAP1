<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Requests\CheckoutRequest;
use App\Services\Payment\PaymentService;
use Illuminate\Http\JsonResponse;

final class CheckoutController
{
    public function __construct(
        private readonly PaymentService $paymentService
    ) {}

    public function store(CheckoutRequest $request): JsonResponse
    {
        $payment = $this->paymentService->checkout(
            userId: $request->userId(),
            amount: $request->amount()
        );

        return response()->json([
            'status' => 'success',
            'data' => [
                'order_id' => $payment['order_id'],
                'payment_url' => $payment['payment_url'],
                'virtual_account' => $payment['virtual_account'],
                'reference_id' => $payment['reference_id'] ?? null,
            ],
        ]);
    }
}
