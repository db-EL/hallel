<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
$pageTitle = 'Admin Dashboard';
$totalUsers = (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalWorks = (int) db()->query('SELECT COUNT(*) FROM works')->fetchColumn();
$totalComments = (int) db()->query('SELECT COUNT(*) FROM comments')->fetchColumn();
$totalPayments = (int) db()->query('SELECT COUNT(*) FROM payments')->fetchColumn();
$settingsStmt = db()->query("SELECT setting_key, setting_value FROM settings");
$settings = [];
foreach ($settingsStmt->fetchAll() as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
require_once __DIR__ . '/../includes/header.php';
?>
<section class="dashboard-shell">
  <div class="container dashboard-layout">
    <aside class="dashboard-sidebar">
      <a href="<?= APP_URL ?>/admin/dashboard.php">Platform Overview</a>
      <a href="<?= APP_URL ?>/designer/dashboard.php">Designer Dashboard</a>
      <a href="<?= APP_URL ?>/designer/manage-comments.php">Review Comments</a>
      <a href="<?= APP_URL ?>/logout.php">Log out</a>
    </aside>
    <section class="dashboard-main">
      <div class="dashboard-head">
        <h1>Admin Dashboard</h1>
        <p>Manage the platform bank details, platform fee settings, and private operations from one place.</p>
      </div>

      <div class="stats-grid payment-stats-grid">
        <article class="stat-card"><span>Total Users</span><strong><?= $totalUsers ?></strong></article>
        <article class="stat-card"><span>Total Works</span><strong><?= $totalWorks ?></strong></article>
        <article class="stat-card"><span>Total Comments</span><strong><?= $totalComments ?></strong></article>
        <article class="stat-card"><span>Total Payments</span><strong><?= $totalPayments ?></strong></article>
      </div>

      <div class="panel-form compact-panel">
        <h2>Platform fee and bank details</h2>
        <p class="help-text">Use standard Paystack local transaction charges as the payment baseline, then define your own platform fee if needed.</p>
        <form method="POST" action="<?= APP_URL ?>/api/update-admin-settings.php" class="panel-form slim-form">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <div class="grid-two">
            <input type="text" name="platform_bank_name" value="<?= e($settings['platform_bank_name'] ?? '') ?>" placeholder="Platform bank name">
            <input type="text" name="platform_account_name" value="<?= e($settings['platform_account_name'] ?? '') ?>" placeholder="Platform account name">
          </div>
          <div class="grid-two">
            <input type="text" name="platform_account_number" value="<?= e($settings['platform_account_number'] ?? '') ?>" placeholder="Platform account number">
            <input type="number" step="0.1" name="platform_commission_pct" value="<?= e($settings['platform_commission_pct'] ?? '10') ?>" placeholder="Platform fee (%)">
          </div>
          <div class="grid-two">
            <input type="text" name="standard_local_charge" value="<?= e($settings['standard_local_charge'] ?? '1.5% + ₦100 (waived below ₦2500, capped at ₦2000)') ?>" placeholder="Standard local charge">
            <input type="text" name="standard_international_charge" value="<?= e($settings['standard_international_charge'] ?? '3.9% + ₦100') ?>" placeholder="Standard international charge">
          </div>
          <button class="btn" type="submit">Save Platform Settings</button>
        </form>
      </div>

      <div class="panel compact-panel">
        <h2>Quick links</h2>
        <div class="dashboard-cta-row">
          <a class="btn" href="<?= e(APP_URL) ?>/designer/dashboard.php">Open Designer Dashboard</a>
          <a class="btn btn-outline" href="<?= e(APP_URL) ?>/services.php">Preview Services Page</a>
        </div>
      </div>
    </section>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
