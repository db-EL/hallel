<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('designer');
verify_csrf();
$id = (int) ($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';
$designerId = (int) current_user()['id'];

if ($id && in_array($action, ['approve', 'hide', 'delete'], true)) {
    $stmt = db()->prepare('SELECT c.id FROM comments c INNER JOIN works w ON w.id = c.work_id WHERE c.id = ? AND w.designer_id = ? LIMIT 1');
    $stmt->execute([$id, $designerId]);
    if ($stmt->fetch()) {
        if ($action === 'approve') {
            db()->prepare("UPDATE comments SET status='approved' WHERE id=?")->execute([$id]);
            flash('success', 'Comment approved.');
        } elseif ($action === 'hide') {
            db()->prepare("UPDATE comments SET status='hidden' WHERE id=?")->execute([$id]);
            flash('success', 'Comment hidden.');
        } elseif ($action === 'delete') {
            db()->prepare('DELETE FROM comments WHERE id=?')->execute([$id]);
            flash('success', 'Comment deleted.');
        }
    }
}
redirect('/designer/manage-comments.php');
