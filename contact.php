<?php
$pageTitle = 'Contact';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-banner">
  <div class="container">
    <span class="section-tag">Contact</span>
    <h1>Send a project brief</h1>
    <p>Use this form to book Hall-EL Omotayo for a project, request a quote, or ask about any work in the portfolio.</p>
    <div class="hero-socials compact-socials">
      <a href="https://www.instagram.com/thehall_elomotayo?igsh=MTJuY3k2Y2pscmM1eA==" target="_blank" rel="noopener noreferrer" class="social-link instagram"><i class="fa-brands fa-instagram"></i><span>Instagram</span></a>
      <a href="https://www.behance.net/hall-ELomotayo-T" target="_blank" rel="noopener noreferrer" class="social-link behance"><i class="fa-brands fa-behance"></i><span>Behance</span></a>
      <a href="mailto:kabash.hallel@outlook.com" class="social-link email"><i class="fa-regular fa-envelope"></i><span>kabash.hallel@outlook.com</span></a>
    </div>
  </div>
</section>
<section class="section">
  <div class="container narrow">
    <form class="panel-form" method="POST" action="api/save-contact.php" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div class="grid-two">
        <input type="text" name="name" placeholder="Full name" required>
        <input type="email" name="email" placeholder="Email address" required>
      </div>
      <div class="grid-two">
        <input type="text" name="project_type" placeholder="Project type">
        <input type="number" step="0.01" name="budget" placeholder="Budget">
      </div>
      <input type="date" name="deadline">
      <textarea name="description" placeholder="Describe your project" required></textarea>
      <input type="file" name="attachment">
      <button class="btn" type="submit">Send Brief</button>
    </form>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
