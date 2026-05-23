<?php
require_once __DIR__ . '/../includes/payments.php';

$payload = file_get_contents('php://input') ?: '';
$signature = $_SERVER['HTTP_X_PAYSTACK_SIGNATURE'] ?? '';
$secret = payment_secret_key();
$hash = hash_hmac('sha512', $payload, $secret);

if (!$signature || !hash_equals($hash, $signature)) {
    http_response_code(401);
    exit('Invalid signature');
}

$event = json_decode($payload, true);
if (!is_array($event)) {
    http_response_code(400);
    exit('Invalid payload');
}

http_response_code(200);

if (($event['event'] ?? '') !== 'charge.success') {
    exit('ignored');
}

$data = $event['data'] ?? [];
$reference = (string) ($data['reference'] ?? '');
if ($reference === '') {
    exit('missing reference');
}

try {
    update_payment_after_verify($reference, $data);
} catch (Throwable $e) {
    error_log('Paystack webhook error: ' . $e->getMessage());
}
