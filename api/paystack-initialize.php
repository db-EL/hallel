<?php
require_once __DIR__ . '/../includes/payments.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

verify_csrf();

$workId = (int) ($_POST['work_id'] ?? 0);
$email = trim((string) ($_POST['email'] ?? ''));

if ($workId < 1 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash('error', 'Please provide a valid email before starting payment.');
    redirect('work-detail.php?id=' . $workId);
}

$stmt = db()->prepare("SELECT * FROM works WHERE id = ? AND status = 'published' LIMIT 1");
$stmt->execute([$workId]);
$work = $stmt->fetch();

if (!$work || (float) $work['price'] <= 0) {
    flash('error', 'This work is not available for payment.');
    redirect('gallery.php');
}

if (!payment_gateway_ready()) {
    flash('error', 'Payment gateway keys are not configured yet.');
    redirect('work-detail.php?id=' . $workId);
}

try {
    $payment = create_payment_record($work, $email, current_user()['id'] ?? null);
    $payload = [
        'email' => $email,
        'amount' => (int) round($payment['amount'] * 100),
        'reference' => $payment['reference'],
        'currency' => payment_currency(),
        'callback_url' => APP_URL . '/payment-callback.php?reference=' . rawurlencode($payment['reference']),
        'metadata' => [
            'payment_id' => $payment['id'],
            'work_id' => (int) $work['id'],
            'work_title' => $work['title'],
            'designer_id' => (int) $work['designer_id'],
            'platform_fee' => $payment['platform_fee'],
            'designer_share' => $payment['designer_share'],
            'custom_fields' => [
                ['display_name' => 'Work title', 'variable_name' => 'work_title', 'value' => $work['title']],
                ['display_name' => 'Designer', 'variable_name' => 'designer_id', 'value' => (string) $work['designer_id']],
            ],
        ],
    ];

    $response = initialize_paystack_payment($payload);
    $data = $response['data'] ?? [];
    $meta = ['work_title' => $work['title'], 'access_code' => $data['access_code'] ?? null];
    db()->prepare('UPDATE payments SET gateway_status = ?, gateway_transaction_id = ?, metadata = ? WHERE reference = ?')
        ->execute(['pending_redirect', $data['access_code'] ?? null, json_encode($meta, JSON_UNESCAPED_SLASHES), $payment['reference']]);

    header('Location: ' . ($data['authorization_url'] ?? (APP_URL . '/work-detail.php?id=' . $workId)));
    exit;
} catch (Throwable $e) {
    flash('error', 'Unable to start payment: ' . $e->getMessage());
    redirect('work-detail.php?id=' . $workId);
}
