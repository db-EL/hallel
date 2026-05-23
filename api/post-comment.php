<?php
require_once __DIR__ . '/../includes/functions.php';
verify_csrf();
$workId = (int) ($_POST['work_id'] ?? 0);
$body = trim($_POST['body'] ?? '');
$guestName = trim($_POST['guest_name'] ?? 'Guest');
$email = trim($_POST['email'] ?? '');

if (!$workId || !$body) {
    flash('error', 'Please write a comment before submitting.');
    redirect('/work-detail.php?id=' . $workId);
}

if (!is_logged_in() && (!$guestName || !$email)) {
    flash('error', 'Guest name and email are required.');
    redirect('/work-detail.php?id=' . $workId);
}

$workStmt = db()->prepare('SELECT id, allow_comments FROM works WHERE id = ? LIMIT 1');
$workStmt->execute([$workId]);
$work = $workStmt->fetch();
if (!$work || !(int) $work['allow_comments']) {
    flash('error', 'Comments are disabled for this work.');
    redirect('/work-detail.php?id=' . $workId);
}

$stmt = db()->prepare('INSERT INTO comments (work_id, user_id, guest_name, email, body, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())');
$stmt->execute([
    $workId,
    current_user()['id'] ?? null,
    is_logged_in() ? null : $guestName,
    is_logged_in() ? null : $email,
    $body,
    'approved',
]);

$designerStmt = db()->prepare('SELECT designer_id, title FROM works WHERE id = ? LIMIT 1');
$designerStmt->execute([$workId]);
if ($workInfo = $designerStmt->fetch()) {
    create_notification((int) $workInfo['designer_id'], $workId, 'comment', 'A new comment was submitted on “' . $workInfo['title'] . '”.');
}

flash('success', 'Your comment is now visible on this work.');
redirect('/work-detail.php?id=' . $workId);
