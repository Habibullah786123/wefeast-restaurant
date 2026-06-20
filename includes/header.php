<?php
// includes/header.php
require_once __DIR__ . '/config.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>We Feast</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <!-- Link your CSS here (keep existing classes/IDs) -->
       <link rel="stylesheet" href="<?= rtrim(BASE_URL, '/') ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= rtrim(BASE_URL, '/') ?>/assets/css/responsive.css">

</head>
<body>
  <header class="wf-header">
    <div class="wf-container">
      <a class="wf-logo" href="<?= BASE_URL ?>pages/index.php">We Feast</a>

      <nav class="wf-nav">
        <a href="<?= BASE_URL ?>pages/break.php">Menu</a>
        <a href="<?= BASE_URL ?>pages/about.php">About</a>
        <a href="<?= BASE_URL ?>pages/contact.php">Contact</a>
      </nav>

      <div class="wf-actions">
        <?php if (function_exists('getCartCount')): ?>
          <a class="wf-cart" href="<?= BASE_URL ?>pages/cart.php">Bucket (<?= getCartCount() ?>)</a>
        <?php else: ?>
          <a class="wf-cart" href="<?= BASE_URL ?>pages/cart.php">Bucket</a>
        <?php endif; ?>

        <?php if (function_exists('isLoggedIn') && isLoggedIn()): ?>
          <span class="wf-welcome">Hi, <?= htmlspecialchars($_SESSION['user_name'] ?? '') ?></span>
          <a class="wf-logout" href="<?= BASE_URL ?>process/logout.php">Logout</a>
        <?php else: ?>
          <a class="wf-login" href="<?= BASE_URL ?>pages/login.php">Login</a>
          <a class="wf-register" href="<?= BASE_URL ?>pages/register.php">Register</a>
        <?php endif; ?>
      </div>
    </div>
  </header>
  <main>
