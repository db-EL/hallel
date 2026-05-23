<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('designer');
verify_csrf();
$user = current_user();
$workId = (int) ($_POST['work_id'] ?? 0);
if ($workId > 0) {
    db()->prepare('DELETE FROM works WHERE id = ? AND designer_id = ?')->execute([$workId, $user['id']]);
    flash('success', 'Work deleted successfully.');
}
redirect('/designer/manage-works.php');
