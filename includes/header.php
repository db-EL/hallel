<?php require_once __DIR__ . '/functions.php'; $user = current_user(); $flash = get_flash(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? APP_NAME) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
<div class="scroll-progress" aria-hidden="true"><span class="scroll-progress-bar"></span></div>
<header class="site-header">
  <div class="aurora-bar"></div>
  <div class="container nav-wrap">
    <a href="<?= APP_URL ?>/index.php" class="logo brand-animated">Hall-EL <span>Omotayo</span></a>
    <button class="nav-toggle" aria-label="Toggle menu" aria-expanded="false"><span></span><span></span><span></span></button>
    <nav class="site-nav">
      <a href="<?= APP_URL ?>/index.php">Home</a>
      <a href="<?= APP_URL ?>/gallery.php">Works</a>
      <a href="<?= APP_URL ?>/services.php">Services</a>
      <a href="<?= APP_URL ?>/contact.php">Contact</a>
      <?php if ($user && $user['role'] === 'designer'): ?>
        <a href="<?= APP_URL ?>/designer/dashboard.php">Dashboard</a>
      <?php endif; ?>
      <?php if ($user): ?>
        <a href="<?= APP_URL ?>/logout.php" class="btn btn-outline small">Logout</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main>
<?php if ($flash): ?>
  <div class="container flash-wrap">
    <div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
  </div>
<?php endif; ?>
