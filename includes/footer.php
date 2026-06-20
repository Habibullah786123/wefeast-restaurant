<?php
// includes/footer.php
?>
  </main>
  <footer class="wf-footer">
    <div class="wf-container">
      <div class="wf-footer-left">
        <strong>We Feast</strong><br>
        &copy; <?= date('Y') ?> We Feast. All rights reserved.
      </div>
      <div class="wf-footer-right">
        <a href="<?= BASE_URL ?>pages/about.php">About</a> |
        <a href="<?= BASE_URL ?>pages/contact.php">Contact</a>
      </div>
    </div>
  </footer>

  <!-- Put your existing JS files here (don't change them) -->
  <script src="<?= rtrim(BASE_URL, '/') ?>/assets/app.js"></script>
</body>
</html>
