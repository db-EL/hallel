<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('designer');
$user = current_user();
$status = $_GET['status'] ?? '';
$sql = "SELECT c.*, w.title AS work_title, u.name AS user_name FROM comments c INNER JOIN works w ON w.id = c.work_id LEFT JOIN users u ON u.id = c.user_id WHERE w.designer_id = ?";
$params = [$user['id']];
if (in_array($status, comment_statuses(), true)) {
    $sql .= ' AND c.status = ?';
    $params[] = $status;
}
$sql .= ' ORDER BY c.created_at DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$comments = $stmt->fetchAll();
$pageTitle = 'Manage Comments';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="dashboard-shell">
  <div class="container dashboard-layout">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <section class="dashboard-main">
      <div class="dashboard-head"><h1>Manage comments</h1><p>Approve, hide, delete, or reply to viewer comments.</p></div>
      <div class="filter-row">
        <a class="filter-pill <?= $status === '' ? 'active' : '' ?>" href="manage-comments.php">All</a>
        <a class="filter-pill <?= $status === 'pending' ? 'active' : '' ?>" href="manage-comments.php?status=pending">Pending</a>
        <a class="filter-pill <?= $status === 'approved' ? 'active' : '' ?>" href="manage-comments.php?status=approved">Approved</a>
        <a class="filter-pill <?= $status === 'hidden' ? 'active' : '' ?>" href="manage-comments.php?status=hidden">Hidden</a>
      </div>
      <?php foreach ($comments as $comment): ?>
        <article class="comment-card admin-comment-card">
          <div class="comment-avatar"><?= e(strtoupper(substr($comment['user_name'] ?: $comment['guest_name'] ?: 'G', 0, 1))) ?></div>
          <div class="comment-body">
            <div class="comment-top">
              <h4><?= e($comment['user_name'] ?: $comment['guest_name'] ?: 'Guest') ?> on <?= e($comment['work_title']) ?></h4>
              <span><?= e(ucfirst($comment['status'])) ?></span>
            </div>
            <p><?= nl2br(e($comment['body'])) ?></p>
            <div class="comment-actions">
              <?php foreach (['approve' => 'Approve', 'hide' => 'Hide', 'delete' => 'Delete'] as $actionKey => $label): ?>
                <form method="POST" action="<?= APP_URL ?>/api/comment-action.php" class="inline-form" <?= $actionKey === 'delete' ? 'onsubmit="return confirm(\'Delete this comment permanently?\');"' : '' ?>>
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="id" value="<?= (int) $comment['id'] ?>">
                  <input type="hidden" name="action" value="<?= e($actionKey) ?>">
                  <button class="filter-pill button-pill" type="submit"><?= e($label) ?></button>
                </form>
              <?php endforeach; ?>
            </div>
            <form class="reply-form" method="POST" action="<?= APP_URL ?>/api/reply-comment.php">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="comment_id" value="<?= (int) $comment['id'] ?>">
              <textarea name="designer_reply" placeholder="Write a reply..."><?= e($comment['designer_reply']) ?></textarea>
              <button type="submit" class="btn btn-outline">Save Reply</button>
            </form>
          </div>
        </article>
      <?php endforeach; ?>
      <?php if (!$comments): ?><div class="empty-card">No comments found for this filter.</div><?php endif; ?>
    </section>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
