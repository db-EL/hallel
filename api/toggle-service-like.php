<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');
verify_csrf();

$serviceId = (int) ($_POST['service_id'] ?? 0);
if ($serviceId <= 0) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Invalid service.']);
    exit;
}

$serviceStmt = db()->prepare('SELECT id, title FROM services WHERE id = ? AND is_active = 1 LIMIT 1');
$serviceStmt->execute([$serviceId]);
$service = $serviceStmt->fetch();
if (!$service) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'message' => 'Service not found.']);
    exit;
}

$userId = current_user()['id'] ?? null;
$ip = client_ip();
$viewer = viewer_token();

if ($userId) {
    $check = db()->prepare('SELECT id FROM service_likes WHERE service_id = ? AND user_id = ? LIMIT 1');
    $check->execute([$serviceId, $userId]);
} else {
    $check = db()->prepare('SELECT id FROM service_likes WHERE service_id = ? AND user_id IS NULL AND viewer_token = ? LIMIT 1');
    $check->execute([$serviceId, $viewer]);
}

$existing = $check->fetch();
if ($existing) {
    db()->prepare('DELETE FROM service_likes WHERE id = ?')->execute([$existing['id']]);
    $liked = false;
} else {
    $insert = db()->prepare('INSERT INTO service_likes (service_id, user_id, ip_address, viewer_token, created_at) VALUES (?, ?, ?, ?, NOW())');
    $insert->execute([$serviceId, $userId, $ip, $viewer]);
    $liked = true;
}

echo json_encode([
    'ok' => true,
    'liked' => $liked,
    'count' => service_likes_count($serviceId),
]);
