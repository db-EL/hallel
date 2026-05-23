<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');
verify_csrf();

$workId = (int) ($_POST['work_id'] ?? 0);
if ($workId <= 0) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Invalid work.']);
    exit;
}

$workStmt = db()->prepare('SELECT id, designer_id, title FROM works WHERE id = ? AND status = ? LIMIT 1');
$workStmt->execute([$workId, 'published']);
$work = $workStmt->fetch();
if (!$work) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'message' => 'Work not found.']);
    exit;
}

$userId = current_user()['id'] ?? null;
$ip = client_ip();
$viewer = viewer_token();

if ($userId) {
    $check = db()->prepare('SELECT id FROM likes WHERE work_id = ? AND user_id = ? LIMIT 1');
    $check->execute([$workId, $userId]);
} else {
    $check = db()->prepare('SELECT id FROM likes WHERE work_id = ? AND user_id IS NULL AND viewer_token = ? LIMIT 1');
    $check->execute([$workId, $viewer]);
}

$existing = $check->fetch();
if ($existing) {
    db()->prepare('DELETE FROM likes WHERE id = ?')->execute([$existing['id']]);
    $liked = false;
} else {
    $insert = db()->prepare('INSERT INTO likes (work_id, user_id, ip_address, viewer_token, created_at) VALUES (?, ?, ?, ?, NOW())');
    $insert->execute([$workId, $userId, $ip, $viewer]);
    $liked = true;
    create_notification((int) $work['designer_id'], $workId, 'like', 'Your work “' . $work['title'] . '” received a new like.');
}

echo json_encode([
    'ok' => true,
    'liked' => $liked,
    'count' => likes_count($workId),
]);
