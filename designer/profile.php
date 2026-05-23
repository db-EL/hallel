<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('designer');
$user = current_user();
$pageTitle = 'Profile Settings';
require_once __DIR__ . '/../includes/header.php';
$links = json_decode($user['social_links'] ?? '{}', true) ?: [];
?>
<section class="dashboard-shell">
  <div class="container dashboard-layout">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <section class="dashboard-main">
      <div class="dashboard-head"><h1>Profile settings</h1><p>Edit what viewers see on your public profile and work pages.</p></div>
      <form class="panel-form" method="POST" action="<?= APP_URL ?>/api/update-profile.php" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="grid-two">
          <input type="text" name="name" value="<?= e($user['name']) ?>" placeholder="Full name">
          <input type="text" name="profession_title" value="<?= e($user['profession_title']) ?>" placeholder="Profession title">
        </div>
        <div class="grid-two">
          <input type="email" name="email" value="<?= e($user['email']) ?>" placeholder="Email address">
          <input type="text" name="phone" value="<?= e($user['phone']) ?>" placeholder="Phone number">
        </div>
        <textarea name="bio" placeholder="Short bio"><?= e($user['bio']) ?></textarea>
        <div>
          <label>About Designer (Home page section)</label>
          <textarea name="about_designer" rows="5" placeholder="Write the About Designer text shown on the homepage."><?= e($user['about_designer'] ?? '') ?></textarea>
        </div>
        <h3>Bank details</h3>
        <div class="grid-two">
          <input type="text" name="bank_name" value="<?= e($user['bank_name']) ?>" placeholder="Bank name">
          <input type="text" name="account_name" value="<?= e($user['account_name']) ?>" placeholder="Account name">
        </div>
        <input type="text" name="account_number" value="<?= e($user['account_number']) ?>" placeholder="Account number">
        <h3>Social links</h3>
        <div class="grid-two">
          <input type="url" name="instagram" value="<?= e($links['instagram'] ?? '') ?>" placeholder="Instagram profile link">
          <input type="url" name="behance" value="<?= e($links['behance'] ?? '') ?>" placeholder="Behance portfolio link">
        </div>
        <div class="grid-two">
          <div>
            <label>Profile picture</label>
            <div class="upload-preview-shell"><div class="upload-preview-circle neon-frame"><img src="<?= e($user['avatar_url'] ?: APP_URL . '/assets/img/avatar-placeholder.svg') ?>" alt="Profile preview" class="live-image-preview" data-preview-target="avatar" style="object-position: <?= e($user['avatar_position'] ?? '50% 50%') ?>; transform: scale(<?= e(((float)($user['avatar_zoom'] ?? 100))/100) ?>);"></div></div>
            <input type="file" name="avatar" accept="image/*" data-preview-input="avatar">
            <label>Profile image position</label>
            <div class="grid-two compact-grid">
              <input type="range" name="avatar_x" data-position-control="avatar" data-axis="x" min="0" max="100" value="<?= (int) explode(' ', $user['avatar_position'] ?? '50% 50%')[0] ?>">
              <input type="range" name="avatar_y" data-position-control="avatar" data-axis="y" min="0" max="100" value="<?= (int) str_replace('%','', explode(' ', $user['avatar_position'] ?? '50% 50%')[1] ?? '50') ?>">
              <input type="range" name="avatar_zoom" data-position-control="avatar" data-axis="zoom" min="80" max="180" value="<?= (int) ($user['avatar_zoom'] ?? 100) ?>">
            </div>
            <small class="help-text">Use left-right, up-down, and zoom to fit the profile photo cleanly inside the circular frame.</small>
          </div>
          <div>
            <label>Cover picture</label>
            <div class="upload-preview-shell"><div class="upload-preview-circle cover-preview-circle neon-frame"><img src="<?= e($user['cover_image_url'] ?: APP_URL . '/assets/img/placeholder-portrait.svg') ?>" alt="Cover preview" class="live-image-preview" data-preview-target="cover" style="object-position: <?= e($user['cover_position'] ?? '50% 50%') ?>; transform: scale(<?= e(((float)($user['cover_zoom'] ?? 100))/100) ?>);"></div></div>
            <input type="file" name="cover_image" accept="image/*" data-preview-input="cover">
            <label>Cover image position</label>
            <div class="grid-two compact-grid">
              <input type="range" name="cover_x" data-position-control="cover" data-axis="x" min="0" max="100" value="<?= (int) explode(' ', $user['cover_position'] ?? '50% 50%')[0] ?>">
              <input type="range" name="cover_y" data-position-control="cover" data-axis="y" min="0" max="100" value="<?= (int) str_replace('%','', explode(' ', $user['cover_position'] ?? '50% 50%')[1] ?? '50') ?>">
              <input type="range" name="cover_zoom" data-position-control="cover" data-axis="zoom" min="80" max="180" value="<?= (int) ($user['cover_zoom'] ?? 100) ?>">
            </div>
            <small class="help-text">Use left-right, up-down, and zoom to place the main focus of the cover image before saving it. This circular preview matches the dashboard editor view while the saved picture still reflects correctly on the homepage.</small>
          </div>
        </div>
        <button type="submit" class="btn">Save Changes</button>
      </form>
    </section>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
