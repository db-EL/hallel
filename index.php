<?php
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';
$pdo = db();
$designerId = (int) setting('default_designer_id', 1);
track_profile_view($designerId);
$works = [];
$trending = [];
$designer = null;
$socialLinks = [];
try {
    $worksStmt = $pdo->query("SELECT w.*, u.name AS designer_name,
        (SELECT COUNT(*) FROM likes l WHERE l.work_id = w.id) AS like_count,
        (SELECT COUNT(*) FROM comments c WHERE c.work_id = w.id AND c.status = 'approved') AS comment_count
        FROM works w
        INNER JOIN users u ON u.id = w.designer_id
        WHERE w.status='published'
        ORDER BY w.is_featured DESC, w.created_at DESC LIMIT 6");
    $works = $worksStmt->fetchAll();
    $trending = trending_works(3);
} catch (Throwable $e) {
    $works = [];
    $trending = [];
}
try {
    $designerStmt = $pdo->prepare("SELECT name, email, profession_title, bio, about_designer, avatar_url, cover_image_url, avatar_position, cover_position, avatar_zoom, cover_zoom, social_links FROM users WHERE id = ? LIMIT 1");
    $designerStmt->execute([$designerId]);
    $designer = $designerStmt->fetch();
    $socialLinks = json_decode($designer['social_links'] ?? '{}', true) ?: [];
} catch (Throwable $e) {
    $designer = null;
    $socialLinks = [];
}
$instagramUrl = $socialLinks['instagram'] ?? 'https://www.instagram.com/thehall_elomotayo?igsh=MTJuY3k2Y2pscmM1eA==';
$behanceUrl = $socialLinks['behance'] ?? 'https://www.behance.net/hall-ELomotayo-T';
$designerEmail = $designer['email'] ?? 'kabash.hallel@outlook.com';
$designerName = $designer['name'] ?? 'Hall-EL Omotayo';
$designerTitle = $designer['profession_title'] ?? 'Graphic Designer, Graduate Architect, Illustrator';
$designerBio = $designer['bio'] ?? 'Graphic designer focused on polished brand visuals, clear storytelling, and premium presentation across digital and print touchpoints.';
$aboutDesigner = $designer['about_designer'] ?? 'Every section is designed to keep the work, the designer identity, and the contact pathways clear. The result is a cleaner portfolio experience that feels modern, focused, and professionally branded.';
$designerAvatar = $designer['avatar_url'] ?: 'assets/img/avatar-placeholder.svg';
$designerCover = $designer['cover_image_url'] ?: ($designer['avatar_url'] ?: 'assets/img/placeholder-portrait.svg');
$designerAvatarPos = $designer['avatar_position'] ?? '50% 50%';
$designerCoverPos = $designer['cover_position'] ?? '50% 50%';
$designerAvatarZoom = ((float)($designer['avatar_zoom'] ?? 100))/100;
$designerCoverZoom = ((float)($designer['cover_zoom'] ?? 100))/100;
?>
<section class="hero-section">
  <div class="container hero-grid">
    <div class="hero-copy">
      <span class="eyebrow">Creative Portfolio</span>
      <h1><?= e($designerName) ?></h1>
      <h2 class="hero-subtitle"><?= e($designerTitle) ?></h2>
      <p><?= e($designerBio) ?></p>
      <div class="hero-actions">
        <a href="gallery.php" class="btn">View Works</a>
        <a href="contact.php" class="btn btn-outline">Start a Project</a>
      </div>
      <div class="hero-socials">
        <a href="<?= e($instagramUrl) ?>" target="_blank" rel="noopener noreferrer" class="social-link instagram"><i class="fa-brands fa-instagram"></i><span>Instagram</span></a>
        <a href="<?= e($behanceUrl) ?>" target="_blank" rel="noopener noreferrer" class="social-link behance"><i class="fa-brands fa-behance"></i><span>Behance</span></a>
        <a href="mailto:<?= e($designerEmail) ?>" class="social-link email"><i class="fa-regular fa-envelope"></i><span>Email</span></a>
      </div>
    </div>
    <div class="hero-visual">
      <div class="portrait-shell neon-frame">
        <div class="portrait-glow"></div>
        <img src="<?= e($designerCover) ?>" alt="<?= e($designerName) ?> cover portrait" class="portrait-image" style="object-position: <?= e($designerCoverPos) ?>; transform: scale(<?= e($designerCoverZoom) ?>);">
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container split-feature">
    <div class="feature-card">
      <span class="section-tag">About the Designer</span>
      <h2>A premium presentation space for bold visual storytelling.</h2>
      <p><?= e($aboutDesigner) ?></p>
    </div>
    <div class="feature-image-card circle-about-shell neon-frame">
      <img src="<?= e($designerAvatar) ?>" alt="<?= e($designerName) ?> showcase portrait" class="about-circle-image" style="object-position: <?= e($designerAvatarPos) ?>; transform: scale(<?= e($designerAvatarZoom) ?>);">
    </div>
  </div>
</section>

<section class="section section-dark">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-tag">Trending Works</span>
        <h2>Most active pieces right now</h2>
      </div>
    </div>
    <div class="card-grid works-grid">
      <?php foreach ($trending as $work): ?>
        <article class="work-card">
          <a href="work-detail.php?id=<?= (int) $work['id'] ?>" class="work-thumb">
            <?= media_html($work['thumbnail_url'], $work['title']) ?>
          </a>
          <div class="work-content">
            <div class="work-meta"><span><?= e(ucfirst($work['category'])) ?></span><span>Trend score: <?= (int) $work['trend_score'] ?></span></div>
            <h3><a href="work-detail.php?id=<?= (int) $work['id'] ?>"><?= e($work['title']) ?></a></h3>
            <div class="mini-engagement"><span>♥ <?= (int) $work['like_count'] ?></span><span>👁 <?= (int) $work['views'] ?></span><span>💬 <?= (int) ($work['comment_count'] ?? 0) ?></span></div>
          </div>
        </article>
      <?php endforeach; ?>
      <?php if (!$trending): ?><div class="empty-card">Trending works will appear here after the first interactions start coming in.</div><?php endif; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="section-tag">Featured Works</span>
      <h2>Latest portfolio pieces</h2>
    </div>
    <div class="card-grid works-grid">
      <?php foreach ($works as $work): ?>
        <article class="work-card">
          <a href="work-detail.php?id=<?= (int) $work['id'] ?>" class="work-thumb">
            <?= media_html($work['thumbnail_url'], $work['title']) ?>
          </a>
          <div class="work-content">
            <div class="work-meta"><span><?= e(ucfirst($work['category'])) ?></span><span>Featured</span></div>
            <h3><a href="work-detail.php?id=<?= (int) $work['id'] ?>"><?= e($work['title']) ?></a></h3>
            <p><?= e(mb_strimwidth((string) $work['description'], 0, 100, '...')) ?></p>
            <div class="mini-engagement"><span>♥ <?= (int) $work['like_count'] ?></span><span>👁 <?= (int) $work['views'] ?></span><span>💬 <?= (int) ($work['comment_count'] ?? 0) ?></span></div>
          </div>
        </article>
      <?php endforeach; ?>
      <?php if (!$works): ?>
        <div class="empty-card">Import the SQL file to start seeing sample works here.</div>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
