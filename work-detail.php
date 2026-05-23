<?php
$pageTitle = 'Work Details';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/payments.php';
$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT w.*, u.name AS designer_name, u.avatar_url, u.profession_title FROM works w INNER JOIN users u ON u.id = w.designer_id WHERE w.id = ? LIMIT 1");
$stmt->execute([$id]);
$work = $stmt->fetch();
if (!$work) {
    http_response_code(404);
    echo '<section class="section"><div class="container"><div class="empty-card">Work not found.</div></div></section>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}
track_work_view((int) $work['id']);
$stmt->execute([$id]);
$work = $stmt->fetch();
$commentsStmt = db()->prepare("SELECT c.*, u.name AS user_name FROM comments c LEFT JOIN users u ON u.id = c.user_id WHERE c.work_id = ? AND c.status = 'approved' ORDER BY c.created_at DESC");
$commentsStmt->execute([$id]);
$comments = $commentsStmt->fetchAll();
$likeCount = likes_count((int) $work['id']);
$likedByViewer = viewer_liked_work((int) $work['id']);
$paymentReady = payment_gateway_ready();
$alreadyPurchased = viewer_has_purchased_work((int) $work['id']);
$checkoutEmail = current_user()['email'] ?? '';
$mediaItems = work_media_items((int) $work['id']);
if (!$mediaItems) $mediaItems = [['file_url' => $work['thumbnail_url'] ?: 'assets/img/placeholder-work.svg']];
$commentCount = count($comments);
$viewCount = (int)$work['views'];
?>
<section class="page-banner work-banner">
  <div class="container">
    <span class="section-tag"><?= e(ucfirst($work['category'])) ?></span>
    <h1><?= e($work['title']) ?></h1>
    <p><?= e($work['description']) ?></p>
  </div>
</section>
<section class="section">
  <div class="container detail-grid">
    <div>
      <div class="media-stack media-stack-instagram">
        <div class="work-media-wrap detail-media owl-carousel media-owl" data-owl-role="work">
          <?php foreach ($mediaItems as $index => $item): ?>
            <div class="media-slide">
              <?php if (is_video_path($item['file_url'])): ?>
                <div class="video-shell"><?= media_html($item['file_url'], $work['title'], 'work-cover-media media-autoplay-target', true, 'contain', '50% 50%', $index === 0 ? 'eager' : 'lazy', $index === 0 ? 'metadata' : 'none') ?></div>
              <?php else: ?>
                <?= media_html($item['file_url'], $work['title'], 'work-cover-media', false, 'contain', '50% 50%', $index === 0 ? 'eager' : 'lazy') ?>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="media-engagement-row compact">
          <button class="instagram-like work-like-btn <?= !empty($likedByViewer) ? 'liked' : '' ?>" data-work-id="<?= (int) $work['id'] ?>" data-csrf-token="<?= e(csrf_token()) ?>" type="button" aria-label="Like this work">
            <i class="fa-heart <?= !empty($likedByViewer) ? 'fa-solid' : 'fa-regular' ?>"></i>
            <span class="count"><?= (int) $likeCount ?></span>
          </button>
          <a href="#comments" class="engagement-pill"><i class="fa-regular fa-comment"></i><span class="count"><?= (int) $commentCount ?></span></a>
          <span class="engagement-pill is-static"><i class="fa-regular fa-eye"></i><span class="count"><?= (int) $viewCount ?></span></span>
        </div>
      </div>
      <div class="comments-section" id="comments">
        <div class="comments-head"><h2>Comments (<?= count($comments) ?>)</h2></div>
        <form class="comment-form instagram-comment-form" method="POST" action="api/post-comment.php">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="work_id" value="<?= (int) $work['id'] ?>">
          <?php if (!is_logged_in()): ?>
            <input type="text" name="guest_name" placeholder="Your name" required>
            <input type="email" name="email" placeholder="Your email" required>
          <?php endif; ?>
          <div class="instagram-comment-row"><textarea name="body" placeholder="Add a comment..." required></textarea><button type="submit" class="btn animated-btn">Post</button></div>
          <small class="help-text">Comments appear instantly so other viewers can join the conversation.</small>
        </form>
        <div class="comment-list instagram-comment-list">
          <?php foreach ($comments as $comment): ?>
            <article class="comment-card instagram-comment-card">
              <div class="comment-avatar"><?= e(strtoupper(substr($comment['user_name'] ?: $comment['guest_name'] ?: 'G', 0, 1))) ?></div>
              <div class="comment-body">
                <div class="comment-top"><h4><?= e($comment['user_name'] ?: $comment['guest_name'] ?: 'Guest') ?></h4><span><?= e(time_ago($comment['created_at'])) ?></span></div>
                <p><?= nl2br(e($comment['body'])) ?></p>
                <?php if (!empty($comment['designer_reply'])): ?><div class="designer-reply"><strong>Designer reply:</strong> <?= nl2br(e($comment['designer_reply'])) ?></div><?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
          <?php if (!$comments): ?><div class="empty-card">No approved comments yet. Be the first to leave one.</div><?php endif; ?>
        </div>
      </div>
    </div>
    <aside class="detail-sidebar">
      <div class="sidebar-card designer-card"><img src="<?= e($work['avatar_url'] ?: 'assets/img/avatar-placeholder.svg') ?>" alt="Designer" class="designer-avatar"><h3><?= e($work['designer_name']) ?></h3><p><?= e($work['profession_title'] ?: 'Creative Designer') ?></p></div>
      <div class="sidebar-card">
        <div class="meta-item"><span>Status</span><strong><?= e(ucfirst($work['status'])) ?></strong></div>
        <div class="meta-item"><span>Likes</span><strong><?= $likeCount ?></strong></div>
        <div class="meta-item"><span>Views</span><strong><?= (int) $work['views'] ?></strong></div>
        <div class="meta-item"><span>Comments</span><strong><?= count($comments) ?></strong></div>
        <a href="contact.php" class="btn btn-outline full animated-btn interactive-book-btn"><span>Book the Designer</span><i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </aside>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
