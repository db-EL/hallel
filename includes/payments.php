<?php
require_once __DIR__ . '/functions.php';

function payment_public_key(): string
{
    return (string) setting('paystack_public_key', PAYSTACK_PUBLIC_KEY);
}

function payment_secret_key(): string
{
    return (string) setting('paystack_secret_key', PAYSTACK_SECRET_KEY);
}

function payment_webhook_secret(): string
{
    return (string) setting('paystack_webhook_secret', PAYSTACK_WEBHOOK_SECRET);
}

function payment_currency(): string
{
    return strtoupper((string) setting('payment_currency', PAYMENT_CURRENCY));
}

function payment_gateway_ready(): bool
{
    $public = payment_public_key();
    $secret = payment_secret_key();
    return $public !== '' && $secret !== '' && strpos($public, 'replace_me') === false && strpos($secret, 'replace_me') === false;
}

function generate_payment_reference(): string
{
    return 'HEL_' . date('YmdHis') . '_' . bin2hex(random_bytes(4));
}

function paystack_headers(): array
{
    return [
        'Authorization: Bearer ' . payment_secret_key(),
        'Content-Type: application/json',
        'Cache-Control: no-cache',
    ];
}

function paystack_request(string $method, string $endpoint, array $payload = []): array
{
    if (!payment_gateway_ready()) {
        throw new RuntimeException('Payment gateway keys are not configured yet.');
    }

    if (!function_exists('curl_init')) {
        throw new RuntimeException('cURL is required for payment requests.');
    }

    $ch = curl_init('https://api.paystack.co' . $endpoint);
    $options = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => strtoupper($method),
        CURLOPT_HTTPHEADER => paystack_headers(),
        CURLOPT_TIMEOUT => 45,
    ];

    if (strtoupper($method) !== 'GET') {
        $options[CURLOPT_POSTFIELDS] = json_encode($payload, JSON_UNESCAPED_SLASHES);
    }

    curl_setopt_array($ch, $options);
    $raw = curl_exec($ch);
    $errno = curl_errno($ch);
    $error = curl_error($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($errno) {
        throw new RuntimeException('Payment request failed: ' . $error);
    }

    $data = json_decode((string) $raw, true);
    if (!is_array($data)) {
        throw new RuntimeException('Unexpected payment gateway response.');
    }

    if ($status >= 400 || empty($data['status'])) {
        $message = $data['message'] ?? 'Payment gateway rejected the request.';
        throw new RuntimeException($message);
    }

    return $data;
}

function initialize_paystack_payment(array $payload): array
{
    return paystack_request('POST', '/transaction/initialize', $payload);
}

function verify_paystack_transaction(string $reference): array
{
    return paystack_request('GET', '/transaction/verify/' . rawurlencode($reference));
}

function create_payment_record(array $work, string $email, ?int $userId = null): array
{
    $pdo = db();
    $reference = generate_payment_reference();
    $amount = (float) $work['price'];
    $commissionPct = (float) setting('platform_commission_pct', 10);
    $platformFee = round($amount * ($commissionPct / 100), 2);
    $designerShare = round($amount - $platformFee, 2);
    $stmt = $pdo->prepare('INSERT INTO payments (reference, work_id, designer_id, user_id, customer_email, amount, currency, gateway, status, gateway_status, platform_fee, designer_share, metadata, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())');
    $stmt->execute([
        $reference,
        (int) $work['id'],
        (int) $work['designer_id'],
        $userId,
        $email,
        $amount,
        payment_currency(),
        'paystack',
        'pending',
        'initialized',
        $platformFee,
        $designerShare,
        json_encode(['work_title' => $work['title']], JSON_UNESCAPED_SLASHES),
    ]);

    return [
        'id' => (int) $pdo->lastInsertId(),
        'reference' => $reference,
        'amount' => $amount,
        'platform_fee' => $platformFee,
        'designer_share' => $designerShare,
    ];
}

function find_payment_by_reference(string $reference): ?array
{
    $stmt = db()->prepare('SELECT p.*, w.title AS work_title, w.thumbnail_url, u.name AS designer_name FROM payments p INNER JOIN works w ON w.id = p.work_id INNER JOIN users u ON u.id = p.designer_id WHERE p.reference = ? LIMIT 1');
    $stmt->execute([$reference]);
    return $stmt->fetch() ?: null;
}

function update_payment_after_verify(string $reference, array $gatewayData): array
{
    $payment = find_payment_by_reference($reference);
    if (!$payment) {
        throw new RuntimeException('Payment record not found.');
    }

    $status = strtolower((string) ($gatewayData['status'] ?? 'pending'));
    $gatewayId = (string) ($gatewayData['id'] ?? '');
    $paidAt = !empty($gatewayData['paid_at']) ? date('Y-m-d H:i:s', strtotime($gatewayData['paid_at'])) : null;

    $localStatus = match ($status) {
        'success' => 'success',
        'abandoned' => 'abandoned',
        'failed' => 'failed',
        default => 'pending',
    };

    $stmt = db()->prepare('UPDATE payments SET gateway_transaction_id = ?, gateway_status = ?, status = ?, paid_at = ?, metadata = ? WHERE reference = ?');
    $metadata = $payment['metadata'];
    $decoded = json_decode((string) $metadata, true);
    if (!is_array($decoded)) {
        $decoded = [];
    }
    $decoded['gateway_payload'] = $gatewayData;
    $stmt->execute([
        $gatewayId,
        $status,
        $localStatus,
        $paidAt,
        json_encode($decoded, JSON_UNESCAPED_SLASHES),
        $reference,
    ]);

    if ($localStatus === 'success') {
        $purchase = db()->prepare('INSERT IGNORE INTO purchases (payment_id, work_id, user_id, customer_email, reference, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
        $purchase->execute([(int) $payment['id'], (int) $payment['work_id'], $payment['user_id'] ?: null, $payment['customer_email'], $reference]);
        create_notification((int) $payment['designer_id'], (int) $payment['work_id'], 'payment', 'A new payment was completed for “' . $payment['work_title'] . '”.');
    }

    return find_payment_by_reference($reference) ?: $payment;
}

function recent_payments_for_designer(int $designerId, int $limit = 5): array
{
    $stmt = db()->prepare('SELECT * FROM payments WHERE designer_id = ? ORDER BY created_at DESC LIMIT ' . (int) $limit);
    $stmt->execute([$designerId]);
    return $stmt->fetchAll();
}


function estimate_paystack_local_fee(float $amount): float
{
    $fee = ($amount * 0.015);
    if ($amount >= 2500) {
        $fee += 100;
    }
    return min($fee, 2000);
}
