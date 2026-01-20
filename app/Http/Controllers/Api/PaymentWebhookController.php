<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Payment\ProcessPaymentSuccessAction;
use App\Http\Requests\PaymentWebhookRequest;
use Illuminate\Http\JsonResponse;

final class PaymentWebhookController
{
    public function __construct(
        private readonly ProcessPaymentSuccessAction $action
    ) {}

    public function handle(PaymentWebhookRequest $request): JsonResponse
    {
        if ($request->status() === 'SUCCESS') {
            $result = $this->action->execute(
                orderId: $request->orderId(),
                referenceId: $request->referenceId()
            );

            if ($result === 'order_not_found') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Order not found',
                ], 404);
            }

            if ($result === 'reference_mismatch') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Reference ID mismatch',
                ], 409);
            }
        }

        return response()->json(['status' => 'success']);
    }
}
