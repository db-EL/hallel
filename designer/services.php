<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('designer');
$services = service_items();
$pageTitle = 'Services';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="dashboard-shell">
  <div class="container dashboard-layout">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <section class="dashboard-main">
      <div class="dashboard-head">
        <h1>Services</h1>
        <p>Create editable service offers with delivery time, concepts, revisions, offer details, why clients should choose you, and attached images, PDFs, or videos.</p>
      </div>

      <div class="panel-form compact-panel">
        <h2>Add service</h2>
        <form method="POST" action="<?= APP_URL ?>/api/save-service.php" enctype="multipart/form-data" class="panel-form slim-form">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <div class="grid-two">
            <input type="text" name="title" placeholder="Service title" required>
            <input type="number" step="0.01" name="price" placeholder="Starting price">
          </div>
          <div class="grid-two">
            <input type="text" name="delivery_time" placeholder="Delivery time, e.g. 3-5 days">
            <input type="number" name="concepts_count" placeholder="Number of concepts">
          </div>
          <div class="grid-two">
            <input type="number" name="revisions_count" placeholder="Number of revisions">
            <input type="number" name="sort_order" placeholder="Display order" value="0">
          </div>
          <textarea name="about_service" placeholder="About the service" required></textarea>
          <textarea name="offer_contents" placeholder="What is included in the offer" required></textarea>
          <textarea name="why_choose_me" placeholder="Why choose me" required></textarea>
          <div class="grid-two align-center">
            <div><label>Main cover (image, PDF preview image, or video)</label><input type="file" name="cover_media"></div>
            <div><label>Additional files (images, PDFs, videos)</label><input type="file" name="service_files[]" multiple></div>
          </div>
          <label class="checkbox inline-checkbox"><input type="checkbox" name="is_active" value="1" checked> Show on public services page</label>
          <button type="submit" class="btn">Save Service</button>
        </form>
      </div>

      <div class="works-admin-list">
        <?php foreach ($services as $service): ?>
          <?php $assets = service_assets((int) $service['id']); ?>
          <article class="admin-work-card">
            <div class="admin-work-thumb">
              <?= media_html($service['cover_media'] ?: 'assets/img/placeholder-work.svg', $service['title']) ?>
            </div>
            <div class="admin-work-content">
              <form method="POST" action="<?= APP_URL ?>/api/save-service.php" enctype="multipart/form-data" class="panel-form slim-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="service_id" value="<?= (int) $service['id'] ?>">
                <div class="grid-two">
                  <input type="text" name="title" value="<?= e($service['title']) ?>" required>
                  <input type="number" step="0.01" name="price" value="<?= e((string) $service['price']) ?>" placeholder="Starting price">
                </div>
                <div class="grid-two">
                  <input type="text" name="delivery_time" value="<?= e($service['delivery_time']) ?>" placeholder="Delivery time">
                  <input type="number" name="concepts_count" value="<?= e((string) $service['concepts_count']) ?>" placeholder="Concepts">
                </div>
                <div class="grid-two">
                  <input type="number" name="revisions_count" value="<?= e((string) $service['revisions_count']) ?>" placeholder="Revisions">
                  <input type="number" name="sort_order" value="<?= e((string) $service['sort_order']) ?>" placeholder="Display order">
                </div>
                <textarea name="about_service" required><?= e($service['about_service']) ?></textarea>
                <textarea name="offer_contents" required><?= e($service['offer_contents']) ?></textarea>
                <textarea name="why_choose_me" required><?= e($service['why_choose_me']) ?></textarea>
                <div class="grid-two align-center">
                  <div><label>Replace cover media</label><input type="file" name="cover_media"></div>
                  <div><label>Add files</label><input type="file" name="service_files[]" multiple></div>
                </div>
                <label class="checkbox inline-checkbox"><input type="checkbox" name="is_active" value="1" <?= (int) $service['is_active'] ? 'checked' : '' ?>> Show on public services page</label>
                <div class="admin-work-actions"><button type="submit" class="btn">Update Service</button></div>
              </form>
              <?php if ($assets): ?>
                <div class="mini-engagement">
                  <?php foreach ($assets as $asset): ?>
                    <span><?= e(strtoupper(pathinfo((string) $asset['file_url'], PATHINFO_EXTENSION))) ?></span>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
        <?php if (!$services): ?><div class="empty-card">No services yet. Add your first service above.</div><?php endif; ?>
      </div>
    </section>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
