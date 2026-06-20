<?php
// pages/contact.php
require_once __DIR__ . '/../includes/config.php';

$errors = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? null;
unset($_SESSION['errors'], $_SESSION['success']);

include __DIR__ . '/../includes/header.php';
?>
<section class="contact-page wf-section">
  <div class="wf-container">
    <h1>Contact Us</h1>

    <?php if ($success): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul>
          <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form id="contactForm" method="post" action="<?= BASE_URL ?>process/contact.php" class="wf-form">
      <div class="form-row">
        <label for="name">Name</label>
        <input id="name" name="name" required>
      </div>
      <div class="form-row">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required>
      </div>
      <div class="form-row">
        <label for="subject">Subject</label>
        <input id="subject" name="subject" required>
      </div>
      <div class="form-row">
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="5" required></textarea>
      </div>
      <div class="form-row">
        <button type="submit" class="btn">Send Message</button>
      </div>
    </form>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
