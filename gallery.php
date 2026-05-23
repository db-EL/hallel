<?php
$pageTitle = 'Gallery';
require_once __DIR__ . '/includes/header.php';
$category = $_GET['category'] ?? '';
$params = [];
$sql = "SELECT w.*, u.name AS designer_name,
        (SELECT COUNT(*) FROM likes l WHERE l.work_id = w.id) AS like_count,
        (SELECT COUNT(*) FROM comments c WHERE c.work_id = w.id AND c.status = 'approved') AS comment_count
        FROM works w INNER JOIN users u ON u.id = w.designer_id WHERE w.status='published'";
if (in_array($category, ['architecture', 'graphic', 'motion', 'illustrator'], true)) {
    $sql .= ' AND w.category = ?';
    $params[] = $category;
}
$sql .= ' ORDER BY w.views DESC, w.created_at DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$works = $stmt->fetchAll();
?>
<section class="page-banner">
  <div class="container">
    <span class="section-tag">Hall-EL's Gallery</span>
    <h1>Browse the designer's works</h1>
    <p>Filter works by category and open each work page to view details, likes, visible view counts, and comments.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="filter-row">
      <a class="filter-pill <?= $category === '' ? 'active' : '' ?>" href="gallery.php">All</a>
      <a class="filter-pill <?= $category === 'architecture' ? 'active' : '' ?>" href="gallery.php?category=architecture">Architecture</a>
      <a class="filter-pill <?= $category === 'graphic' ? 'active' : '' ?>" href="gallery.php?category=graphic">Graphic</a>
      <a class="filter-pill <?= $category === 'motion' ? 'active' : '' ?>" href="gallery.php?category=motion">Motion</a>
      <a class="filter-pill <?= $category === 'illustrator' ? 'active' : '' ?>" href="gallery.php?category=illustrator">Illustrator</a>
    </div>
    <div class="card-grid works-grid">
      <?php foreach ($works as $work): ?>
      <article class="work-card">
        <a href="work-detail.php?id=<?= (int) $work['id'] ?>" class="work-thumb fixed-ratio">
          <?= media_html($work['thumbnail_url'], $work['title']) ?>
        </a>
        <div class="work-content">
          <div class="work-meta"><span><?= e(ucfirst($work['category'])) ?></span></div>
          <h3><a href="work-detail.php?id=<?= (int) $work['id'] ?>"><?= e($work['title']) ?></a></h3>
          <p><?= e(mb_strimwidth((string) $work['description'], 0, 110, '...')) ?></p>
          <div class="mini-engagement"><span>♥ <?= (int) $work['like_count'] ?></span><span>👁 <?= (int) $work['views'] ?></span><span>💬 <?= (int) $work['comment_count'] ?></span></div>
        </div>
      </article>
      <?php endforeach; ?>
      <?php if (!$works): ?><div class="empty-card">No works found yet.</div><?php endif; ?>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
