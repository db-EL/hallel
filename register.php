<?php
require_once __DIR__ . '/includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? 'client';
    $password = $_POST['password'] ?? '';

    if (!$name || !$email || !$password) {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            $stmt = db()->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), in_array($role, ['designer','client'], true) ? $role : 'client']);
            flash('success', 'Account created successfully. You can now log in.');
            redirect('/login.php');
        } catch (Throwable $e) {
            $error = 'That email address is already in use.';
        }
    }
}
$pageTitle = 'Register';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container narrow">
    <form class="panel-form" method="POST">
      <h1>Create account</h1>
      <?php if (!empty($error)): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <input type="text" name="name" placeholder="Full name" required>
      <input type="email" name="email" placeholder="Email address" required>
      <select name="role">
        <option value="client">Client</option>
        <option value="designer">Designer</option>
      </select>
      <input type="password" name="password" placeholder="Password" required>
      <label class="checkbox"><input type="checkbox" required> I agree to the terms of service and platform commission policy.</label>
      <button type="submit" class="btn">Register</button>
    </form>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
