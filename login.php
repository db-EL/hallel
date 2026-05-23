<?php
require_once __DIR__ . '/includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([trim($_POST['email'] ?? '')]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        login_user($user);
        flash('success', 'Login successful.');
        $destination = match ($user['role']) {
            'designer' => '/designer/dashboard.php',
            'admin' => '/admin/dashboard.php',
            default => '/index.php',
        };
        redirect($destination);
    }
    $error = 'Invalid login details.';
}
$pageTitle = 'Login';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container narrow">
    <form class="panel-form" method="POST">
      <h1>Login</h1>
      <?php if (!empty($error)): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" class="btn">Login</button>
    </form>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
