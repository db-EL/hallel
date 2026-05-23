<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('designer');
$user = current_user();
$stmt = db()->prepare('SELECT * FROM works WHERE designer_id = ? ORDER BY created_at DESC');
$stmt->execute([$user['id']]);
$works = $stmt->fetchAll();
$pageTitle = 'Manage Works';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="dashboard-shell">
  <div class="container dashboard-layout">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <section class="dashboard-main">
      <div class="dashboard-head"><h1>Manage works</h1><p>Create, update, and remove portfolio posts from one place.</p></div>
      <div class="panel-form compact-panel">
        <h2>Add new work</h2>
        <form method="POST" action="<?= APP_URL ?>/api/save-work.php" enctype="multipart/form-data">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <div class="grid-two">
            <input type="text" name="title" placeholder="Work title" required>
            <select name="category" required>
              <?php foreach (work_categories() as $category): ?>
                <option value="<?= e($category) ?>"><?= e(ucfirst($category)) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="grid-two">
            <div class="help-text inline-help">Works do not use public pricing.</div>
            <select name="status">
              <option value="published">Published</option>
              <option value="draft">Draft</option>
              <option value="archived">Archived</option>
            </select>
          </div>
          <textarea name="description" placeholder="Work description" required></textarea>
          <div class="grid-two">
            <div><label>Cover image, video, or PDF</label><input type="file" name="cover_media"></div>
            <label class="checkbox inline-checkbox"><input type="checkbox" name="allow_comments" value="1" checked> Allow comments</label>
          </div>
          <div><label>Additional files (up to 25 total)</label><input type="file" name="media_files[]" multiple></div>
          <button type="submit" class="btn">Save Work</button>
        </form>
      </div>
      <div class="works-admin-list">
        <?php foreach ($works as $work): ?>
          <article class="admin-work-card">
            <div class="admin-work-thumb"><img src="<?= e($work['thumbnail_url'] ?: APP_URL . '/assets/img/placeholder-work.svg') ?>" alt="<?= e($work['title']) ?>"></div>
            <div class="admin-work-content">
              <form method="POST" action="<?= APP_URL ?>/api/save-work.php" enctype="multipart/form-data" class="panel-form slim-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="work_id" value="<?= (int) $work['id'] ?>">
                <div class="grid-two">
                  <input type="text" name="title" value="<?= e($work['title']) ?>" required>
                  <select name="category" required>
                    <?php foreach (work_categories() as $category): ?>
                      <option value="<?= e($category) ?>" <?= $work['category'] === $category ? 'selected' : '' ?>><?= e(ucfirst($category)) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="grid-two">
                  <div class="help-text inline-help">Works do not use public pricing.</div>
                  <select name="status">
                    <option value="published" <?= $work['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= $work['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="archived" <?= $work['status'] === 'archived' ? 'selected' : '' ?>>Archived</option>
                  </select>
                </div>
                <textarea name="description" required><?= e($work['description']) ?></textarea>
                <div class="grid-two align-center">
                  <div><label>Replace cover image, video, or PDF</label><input type="file" name="cover_media"></div>
                  <label class="checkbox inline-checkbox"><input type="checkbox" name="allow_comments" value="1" <?= (int) $work['allow_comments'] ? 'checked' : '' ?>> Allow comments</label>
                </div>
                <div><label>Add media files (up to 25 total)</label><input type="file" name="media_files[]" multiple></div>
                <div class="admin-work-actions">
                  <button type="submit" class="btn">Update</button>
                </div>
              </form>
              <form method="POST" action="<?= APP_URL ?>/api/delete-work.php" onsubmit="return confirm('Delete this work permanently?');">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="work_id" value="<?= (int) $work['id'] ?>">
                <button type="submit" class="btn btn-outline danger">Delete Work</button>
              </form>
            </div>
          </article>
        <?php endforeach; ?>
        <?php if (!$works): ?><div class="empty-card">No works yet. Add your first portfolio item above.</div><?php endif; ?>
      </div>
    </section>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
