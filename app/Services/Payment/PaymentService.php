<?php
declare(strict_types=1);

namespace App\Services\Payment;

use App\Repositories\OrderRepository;
use UnexpectedValueException;

final class PaymentService
{
    public function __construct(
        private readonly OrderRepository $orders,
        private readonly PaymentHttpClient $http
    ) {}

    public function checkout(int $userId, int $amount): array
    {
        $order = $this->orders->create($userId, $amount);

        $response = $this->http->post('/payments', [
            'order_id' => $order['order_id'],
            'amount' => $amount,
        ]);

        $paymentUrl = $response['payment_url'] ?? null;
        $virtualAccount = $response['virtual_account'] ?? null;
        $referenceId = $response['reference_id'] ?? null;

        if (!is_string($paymentUrl) || $paymentUrl === '') {
            throw new UnexpectedValueException('Payment URL missing from provider response.');
        }

        if ($virtualAccount !== null && !is_string($virtualAccount)) {
            throw new UnexpectedValueException('Virtual account is invalid in provider response.');
        }

        if ($referenceId !== null && (!is_string($referenceId) || $referenceId === '')) {
            throw new UnexpectedValueException('Reference ID is invalid in provider response.');
        }

        if (is_string($referenceId) && $referenceId !== '') {
            $this->orders->setReferenceIdIfEmpty($order['order_id'], $referenceId);
        }

        return [
            'order_id' => $order['order_id'],
            'payment_url' => $paymentUrl,
            'virtual_account' => $virtualAccount,
            'reference_id' => is_string($referenceId) ? $referenceId : null,
        ];
    }
}
