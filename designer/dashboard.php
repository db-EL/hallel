<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/payments.php';
require_role('designer');
$user = current_user();
$stats = designer_stats((int) $user['id']);
$worksStmt = db()->prepare('SELECT w.*, (SELECT COUNT(*) FROM likes l WHERE l.work_id = w.id) AS like_count FROM works w WHERE designer_id = ? ORDER BY views DESC, created_at DESC LIMIT 5');
$worksStmt->execute([$user['id']]);
$works = $worksStmt->fetchAll();
$notifications = recent_notifications((int) $user['id'], 6);
$unreadNotifications = unread_notifications_count((int) $user['id']);
$recentPayments = recent_payments_for_designer((int) $user['id']);
$pageTitle = 'Designer Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="dashboard-shell">
  <div class="container dashboard-layout">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <section class="dashboard-main">
      <div class="dashboard-head"><h1>Welcome back, <?= e($user['name']) ?></h1><p>Manage your public profile, works, bank details, comments, and audience engagement.</p></div>
      <div class="stats-grid stats-grid-wide payment-stats-grid">
        <div class="stat-card"><span>Total Works</span><strong><?= (int) $stats['works'] ?></strong></div>
        <div class="stat-card"><span>Total Likes</span><strong><?= (int) $stats['likes'] ?></strong></div>
        <div class="stat-card"><span>Work Views</span><strong><?= number_format((int) $stats['views']) ?></strong></div>
        <div class="stat-card"><span>Profile Viewers</span><strong><?= number_format((int) $stats['profile_views']) ?></strong></div>
        <div class="stat-card"><span>Pending Review</span><strong><?= (int) $stats['pending_comments'] ?></strong></div>
        <div class="stat-card"><span>Engagement Rate</span><strong><?= e((string) $stats['engagement_rate']) ?>%</strong></div>
        <div class="stat-card"><span>Successful Payments</span><strong><?= (int) $stats['payments_successful'] ?></strong></div>
        <div class="stat-card"><span>Payment Value</span><strong><?= money($stats['payments_total']) ?></strong></div>
      </div>
      <div class="panel dashboard-cta-row">
        <a href="<?= APP_URL ?>/designer/profile.php" class="btn">Edit Profile</a>
        <a href="<?= APP_URL ?>/designer/manage-works.php" class="btn btn-outline">Manage Works</a>
        <a href="<?= APP_URL ?>/designer/manage-comments.php" class="btn btn-outline">Review Comments</a>
      </div>
      <div class="panel compact-panel">
      <div class="panel-top"><h3>Recent Payments</h3></div>
      <?php if ($recentPayments): ?>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Reference</th><th>Email</th><th>Amount</th><th>Status</th></tr></thead>
            <tbody>
              <?php foreach ($recentPayments as $payment): ?>
                <tr>
                  <td><?= e($payment['reference']) ?></td>
                  <td><?= e($payment['customer_email']) ?></td>
                  <td><?= money($payment['amount']) ?></td>
                  <td><?= e(ucfirst($payment['status'])) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="empty-card">No payments have been recorded yet.</div>
      <?php endif; ?>
    </div>

    <div class="dashboard-two-col">
        <div class="panel">
          <div class="panel-top"><h2>Top performing works</h2><a href="manage-works.php">Open work manager</a></div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Title</th><th>Category</th><th>Likes</th><th>Views</th><th>Status</th></tr></thead>
              <tbody>
                <?php foreach ($works as $work): ?>
                  <tr><td><?= e($work['title']) ?></td><td><?= e(ucfirst($work['category'])) ?></td><td><?= (int) $work['like_count'] ?></td><td><?= (int) $work['views'] ?></td><td><?= e(ucfirst($work['status'])) ?></td></tr>
                <?php endforeach; ?>
                <?php if (!$works): ?><tr><td colspan="5">No works uploaded yet.</td></tr><?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
        <div class="panel">
          <div class="panel-top"><h2>Notifications</h2><span class="notif-badge"><?= $unreadNotifications ?> unread</span></div>
          <form method="POST" action="<?= APP_URL ?>/api/mark-notifications-read.php" class="inline-form spaced-bottom">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <button type="submit" class="btn btn-outline small">Mark all as read</button>
          </form>
          <div class="notification-list">
            <?php foreach ($notifications as $notification): ?>
              <article class="notification-item <?= (int) $notification['is_read'] === 0 ? 'unread' : '' ?>">
                <strong><?= e(ucfirst($notification['type'])) ?></strong>
                <p><?= e($notification['message']) ?></p>
                <span><?= e(time_ago($notification['created_at'])) ?></span>
              </article>
            <?php endforeach; ?>
            <?php if (!$notifications): ?><div class="empty-card">No notifications yet.</div><?php endif; ?>
          </div>
        </div>
      </div>
    </section>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
