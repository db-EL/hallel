<?php
$pageTitle = 'Services';
require_once __DIR__ . '/includes/header.php';
$services = service_items();
foreach ($services as &$service) {
    track_service_view((int) $service['id']);
    $service['assets'] = service_assets((int) $service['id']);
    $service['like_count'] = service_likes_count((int) $service['id']);
    $service['liked_by_viewer'] = viewer_liked_service((int) $service['id']);
    $service['comments'] = service_comments((int) $service['id']);
}
unset($service);
$links = platform_social_links();
$instagramUrl = $links['instagram'] ?? 'https://www.instagram.com/thehall_elomotayo?igsh=MTJuY3k2Y2pscmM1eA==';
$behanceUrl = $links['behance'] ?? 'https://www.behance.net/hall-ELomotayo-T';
$email = platform_email();
?>
<section class="page-banner">
  <div class="container">
    <span class="section-tag">Services</span>
    <h1>What Hall-EL Omotayo offers</h1>
    <p>Explore service packages, delivery timelines, concepts, revisions, what is included, and why clients choose this designer.</p>
  </div>
</section>
<section class="section">
  <div class="container services-list card-grid">
    <?php foreach ($services as $service): ?>
      <?php $slides = array_merge([['file_url' => $service['cover_media'] ?: 'assets/img/placeholder-work.svg']], $service['assets']); ?>
      <article class="service-card reveal-on-scroll" id="service-<?= (int) $service['id'] ?>">
        <div class="media-stack media-stack-instagram">
          <div class="service-media fixed-ratio owl-carousel media-owl" data-owl-role="service">
            <?php foreach ($slides as $index => $item): ?>
              <div class="media-slide">
                <?php $isActive = $index === 0; ?>
                <?php if (is_video_path($item['file_url'])): ?>
                  <div class="video-shell">
                    <?= media_html($item['file_url'], $service['title'], 'service-cover-media media-autoplay-target', true, 'contain', '50% 50%', $isActive ? 'eager' : 'lazy', $isActive ? 'metadata' : 'none') ?>
                  </div>
                <?php else: ?>
                  <?= media_html($item['file_url'], $service['title'], 'service-cover-media', false, 'contain', '50% 50%', $isActive ? 'eager' : 'lazy') ?>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="media-engagement-row compact">
            <button class="instagram-like service-like-btn <?= !empty($service['liked_by_viewer']) ? 'liked' : '' ?>" data-service-id="<?= (int) $service['id'] ?>" data-csrf-token="<?= e(csrf_token()) ?>" type="button" aria-label="Like this service">
              <i class="fa-heart <?= !empty($service['liked_by_viewer']) ? 'fa-solid' : 'fa-regular' ?>"></i>
              <span class="count"><?= (int) $service['like_count'] ?></span>
            </button>
            <a href="#service-comments-<?= (int) $service['id'] ?>" class="engagement-pill"><i class="fa-regular fa-comment"></i><span class="count"><?= count($service['comments'] ?? []) ?></span></a>
            <span class="engagement-pill is-static"><i class="fa-regular fa-eye"></i><span class="count"><?= (int) ($service['views'] ?? 0) ?></span></span>
          </div>
        </div>
        <div class="service-body">
          <div class="work-meta"><span>Service</span><span><?= money($service['price']) ?></span></div>
          <h2><?= e($service['title']) ?></h2>
          <p><?= nl2br(e($service['about_service'])) ?></p>
          <div class="service-specs">
            <div class="engagement-stat"><strong><?= e($service['delivery_time'] ?: 'Flexible') ?></strong><span>Delivery time</span></div>
            <div class="engagement-stat"><strong><?= (int) $service['concepts_count'] ?></strong><span>Concepts</span></div>
            <div class="engagement-stat"><strong><?= (int) $service['revisions_count'] ?></strong><span>Revisions</span></div>
          </div>
          <div class="service-columns">
            <div class="panel"><h3>What is included</h3><p><?= nl2br(e($service['offer_contents'])) ?></p></div>
            <div class="panel"><h3>Why choose me</h3><p><?= nl2br(e($service['why_choose_me'])) ?></p></div>
          </div>
          <div class="hero-socials compact-socials">
            <a href="<?= e($instagramUrl) ?>" target="_blank" rel="noopener noreferrer" class="social-link instagram"><i class="fa-brands fa-instagram"></i><span>Instagram</span></a>
            <a href="<?= e($behanceUrl) ?>" target="_blank" rel="noopener noreferrer" class="social-link behance"><i class="fa-brands fa-behance"></i><span>Behance</span></a>
            <a href="mailto:<?= e($email) ?>" class="social-link email"><i class="fa-regular fa-envelope"></i><span>Email</span></a>
          </div>
          <div class="comments-section service-comments" id="service-comments-<?= (int) $service['id'] ?>">
            <div class="comments-head"><h3>Comments</h3></div>
            <form class="comment-form instagram-comment-form" method="POST" action="<?= APP_URL ?>/api/post-service-comment.php">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="service_id" value="<?= (int) $service['id'] ?>">
              <?php if (!is_logged_in()): ?>
                <input type="text" name="guest_name" placeholder="Your name" required>
                <input type="email" name="email" placeholder="Your email" required>
              <?php endif; ?>
              <div class="instagram-comment-row">
                <textarea name="body" placeholder="Add a comment..." required></textarea>
                <button type="submit" class="btn animated-btn">Post</button>
              </div>
            </form>
            <div class="comment-list instagram-comment-list">
              <?php foreach ($service['comments'] as $comment): ?>
                <article class="comment-card instagram-comment-card">
                  <div class="comment-avatar"><?= e(strtoupper(substr($comment['user_name'] ?: $comment['guest_name'] ?: 'G', 0, 1))) ?></div>
                  <div class="comment-body">
                    <div class="comment-top"><h4><?= e($comment['user_name'] ?: $comment['guest_name'] ?: 'Guest') ?></h4><span><?= e(time_ago($comment['created_at'])) ?></span></div>
                    <p><?= nl2br(e($comment['body'])) ?></p>
                  </div>
                </article>
              <?php endforeach; ?>
              <?php if (!$service['comments']): ?><div class="empty-card compact-empty">No comments yet. Start the conversation.</div><?php endif; ?>
            </div>
          </div>
          <form class="panel-form slim-form spaced-bottom" method="POST" action="<?= APP_URL ?>/api/save-contact.php" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="project_type" value="<?= e($service['title']) ?>">
            <div class="grid-two"><input type="text" name="name" placeholder="Your name" required><input type="email" name="email" placeholder="Your email" required></div>
            <input type="number" step="0.01" name="budget" placeholder="Budget">
            <textarea name="description" placeholder="Tell me about your project and what you need from this service." required></textarea>
            <input type="file" name="attachment">
            <button class="btn" type="submit">Send Message</button>
          </form>
        </div>
      </article>
    <?php endforeach; ?>
    <?php if (!$services): ?><div class="empty-card">Services will appear here after they are added from the dashboard.</div><?php endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
