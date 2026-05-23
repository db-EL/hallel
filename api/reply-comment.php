<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('designer');
verify_csrf();
$id = (int) ($_POST['comment_id'] ?? 0);
$reply = trim($_POST['designer_reply'] ?? '');
$designerId = (int) current_user()['id'];

$stmt = db()->prepare('SELECT c.id FROM comments c INNER JOIN works w ON w.id = c.work_id WHERE c.id = ? AND w.designer_id = ? LIMIT 1');
$stmt->execute([$id, $designerId]);
if ($id && $stmt->fetch()) {
    db()->prepare('UPDATE comments SET designer_reply = ? WHERE id = ?')->execute([$reply, $id]);
    flash('success', 'Reply saved successfully.');
}
redirect('/designer/manage-comments.php');
