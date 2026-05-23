<?php
require_once __DIR__ . '/../includes/functions.php';
verify_csrf();

$serviceId = (int) ($_POST['service_id'] ?? 0);
$body = trim($_POST['body'] ?? '');
$guestName = trim($_POST['guest_name'] ?? 'Guest');
$email = trim($_POST['email'] ?? '');

if (!$serviceId || !$body) {
    flash('error', 'Please write a comment before submitting.');
    redirect('/services.php');
}

if (!is_logged_in() && (!$guestName || !$email)) {
    flash('error', 'Guest name and email are required.');
    redirect('/services.php#service-' . $serviceId);
}

$serviceStmt = db()->prepare('SELECT id, title FROM services WHERE id = ? AND is_active = 1 LIMIT 1');
$serviceStmt->execute([$serviceId]);
$service = $serviceStmt->fetch();
if (!$service) {
    flash('error', 'Service not found.');
    redirect('/services.php');
}

$stmt = db()->prepare('INSERT INTO service_comments (service_id, user_id, guest_name, email, body, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())');
$stmt->execute([
    $serviceId,
    current_user()['id'] ?? null,
    is_logged_in() ? null : $guestName,
    is_logged_in() ? null : $email,
    $body,
    'approved',
]);

flash('success', 'Your comment is now visible on this service.');
redirect('/services.php#service-' . $serviceId);
