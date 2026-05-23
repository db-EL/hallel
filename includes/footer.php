</main>
<?php
$footerDesignerId = (int) setting('default_designer_id', 1);
$footerDesigner = null;
$footerLinks = [];
try {
    $stmt = db()->prepare('SELECT name, email, profession_title, social_links FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$footerDesignerId]);
    $footerDesigner = $stmt->fetch();
    $footerLinks = json_decode($footerDesigner['social_links'] ?? '{}', true) ?: [];
} catch (Throwable $e) {
    $footerDesigner = [
        'name' => APP_NAME,
        'email' => 'kabash.hallel@outlook.com',
        'profession_title' => 'Graphic Designer, Graduate Architect, Illustrator'
    ];
    $footerLinks = [];
}
$footerInstagram = $footerLinks['instagram'] ?? 'https://www.instagram.com/thehall_elomotayo?igsh=MTJuY3k2Y2pscmM1eA==';
$footerBehance = $footerLinks['behance'] ?? 'https://www.behance.net/hall-ELomotayo-T';
$footerEmail = $footerDesigner['email'] ?? 'kabash.hallel@outlook.com';
?>
<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <h4><?= e($footerDesigner['name'] ?? APP_NAME) ?></h4>
      <p><?= e($footerDesigner['profession_title'] ?? 'Graphic Designer, Graduate Architect, Illustrator') ?> with a clean visual language, bold presentation style, and a refined digital portfolio presence.</p>
    </div>

    <div>
      <h4>Explore</h4>
      <a href="<?= APP_URL ?>/gallery.php">Works</a>
      <a href="<?= APP_URL ?>/services.php">Services</a>
      <a href="<?= APP_URL ?>/contact.php">Contact</a>
      <a href="<?= APP_URL ?>/terms.php">Terms</a>
    </div>

    <div>
      <h4>Connect</h4>
      <div class="hero-socials footer-socials footer-static-socials">
        <a href="<?= e($footerInstagram) ?>" target="_blank" rel="noopener noreferrer" class="social-link instagram footer-static-link">
          <i class="fa-brands fa-instagram"></i><span>Instagram</span>
        </a>
        <a href="<?= e($footerBehance) ?>" target="_blank" rel="noopener noreferrer" class="social-link behance footer-static-link">
          <i class="fa-brands fa-behance"></i><span>Behance</span>
        </a>
        <a href="mailto:<?= e($footerEmail) ?>" class="social-link email footer-static-link">
          <i class="fa-regular fa-envelope"></i><span>Email</span>
        </a>
      </div>
    </div>
  </div>

  <div class="container footer-base">
    © <?= date('Y') ?> <?= e($footerDesigner['name'] ?? APP_NAME) ?> · <?= e($footerDesigner['profession_title'] ?? 'Graphic Designer, Graduate Architect, Illustrator') ?>. All rights reserved.
  </div>
</footer>

<script>window.APP_URL = <?= json_encode(APP_URL) ?>;</script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
