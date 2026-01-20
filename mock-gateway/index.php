<?php
declare(strict_types=1);

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if ($method === 'POST' && $path === '/payments') {
    $raw = file_get_contents('php://input') ?: '';
    $payload = json_decode($raw, true);

    if (!is_array($payload)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid JSON']);
        exit;
    }

    $orderId = (string)($payload['order_id'] ?? '');
    $amount = (int)($payload['amount'] ?? 0);

    if ($orderId === '' || $amount <= 0) {
        http_response_code(422);
        echo json_encode([
            'status' => 'error',
            'message' => 'order_id and amount are required',
        ]);
        exit;
    }

    echo json_encode([
        'status' => 'success',
        'order_id' => $orderId,
        'amount' => $amount,
        'reference_id' => 'REF-' . bin2hex(random_bytes(6)),
        'payment_url' => sprintf('http://127.0.0.1:9001/pay/%s', rawurlencode($orderId)),
        'virtual_account' => (string)random_int(1000000000, 9999999999),
    ]);
    exit;
}

http_response_code(404);
echo json_encode(['status' => 'error', 'message' => 'Not found']);
