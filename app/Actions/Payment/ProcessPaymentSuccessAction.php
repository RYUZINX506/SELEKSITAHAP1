<?php
declare(strict_types=1);

namespace App\Actions\Payment;

use App\Repositories\OrderRepository;
use Illuminate\Support\Facades\DB;

final class ProcessPaymentSuccessAction
{
    public function __construct(
        private readonly OrderRepository $orders
    ) {}

    public function execute(string $orderId, string $referenceId): string
    {
        return DB::transaction(function () use ($orderId, $referenceId): string {
            $order = $this->orders->lockByOrderId($orderId);

            if ($order === null) {
                return 'order_not_found';
            }

            if (($order['is_paid'] ?? false) === true) {
                return 'already_paid';
            }

            $expectedReferenceId = $order['reference_id'] ?? null;
            if (is_string($expectedReferenceId) && $expectedReferenceId !== '' && $expectedReferenceId !== $referenceId) {
                return 'reference_mismatch';
            }

            $this->orders->markAsPaid($orderId, $referenceId);
            return 'processed';
        });
    }
}