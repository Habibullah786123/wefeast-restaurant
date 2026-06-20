<?php
// pages/about.php
require_once __DIR__ . '/../includes/config.php';
include __DIR__ . '/../includes/header.php';
?>
<section class="about-page wf-section">
  <div class="wf-container">
    <h1>About We Feast</h1>
    <p>Welcome to We Feast — your neighbourhood late-night pizzeria and online menu. We focus on tasty food, quick delivery, and good vibes.</p>

    <!-- Replace or extend this with your exact about.html markup (keeps IDs & classes) -->
    <div class="about-grid">
      <div class="about-col">
        <h3>Our mission</h3>
        <p>Deliver excellent food and service — every order, every time.</p>
      </div>
      <div class="about-col">
        <h3>Opening hours</h3>
        <p>Daily: 10:00 AM – 11:00 PM</p>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
