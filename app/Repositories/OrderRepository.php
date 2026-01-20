<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Exceptions\DuplicatePaymentReferenceException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

final class OrderRepository
{
    public function create(int $userId, int $amount): array
    {
        $orderId = uniqid('ORD-');

        DB::table('orders')->insert([
            'order_id' => $orderId,
            'user_id'  => $userId,
            'amount'   => $amount,
            'is_paid'  => false,
        ]);

        return [
            'order_id' => $orderId,
        ];
    }

    public function setReferenceIdIfEmpty(string $orderId, string $referenceId): void
    {
        $existing = DB::table('orders')
            ->where('reference_id', $referenceId)
            ->first();

        if ($existing !== null && (string) $existing->order_id !== $orderId) {
            throw new DuplicatePaymentReferenceException('reference_id already used for another order.');
        }

        try {
            DB::table('orders')
                ->where('order_id', $orderId)
                ->whereNull('reference_id')
                ->update([
                    'reference_id' => $referenceId,
                ]);
        } catch (UniqueConstraintViolationException $e) {
            throw new DuplicatePaymentReferenceException('reference_id already used for another order.', 0, $e);
        }
    }

    public function lockByOrderId(string $orderId): ?array
    {
        $record = DB::table('orders')
            ->where('order_id', $orderId)
            ->lockForUpdate()
            ->first();

        if ($record === null) {
            return null;
        }

        return (array) $record;
    }

    public function markAsPaid(string $orderId, string $referenceId): void
    {
        $existing = DB::table('orders')
            ->where('reference_id', $referenceId)
            ->first();

        if ($existing !== null && (string) $existing->order_id !== $orderId) {
            throw new DuplicatePaymentReferenceException('reference_id already used for another order.');
        }

        try {
            DB::table('orders')
                ->where('order_id', $orderId)
                ->update([
                    'is_paid' => true,
                    'reference_id' => $referenceId,
                    'paid_at' => now(),
                ]);
        } catch (UniqueConstraintViolationException $e) {
            throw new DuplicatePaymentReferenceException('reference_id already used for another order.', 0, $e);
        }
    }
}
