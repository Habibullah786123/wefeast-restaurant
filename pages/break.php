<?php
// pages/break.php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/cart_functions.php';

// fetch breakfast items from DB
$cat = 'breakfast';
$stmt = $conn->prepare("SELECT id, name, description, price, image_url FROM menu_items WHERE category = ? AND is_available = 1 ORDER BY name ASC");
$stmt->bind_param('s', $cat);
$stmt->execute();
$res = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>We Feast — Breakfast</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Fonts / icons (unchanged) -->
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- IMPORTANT: assets must be accessible at BASE_URL/assets/... -->
  <link rel="stylesheet" href="<?= rtrim(BASE_URL, '/') ?>/assets/css/style.css">
  <link rel="stylesheet" href="<?= rtrim(BASE_URL, '/') ?>/assets/css/responsive.css">
</head>
<body>
  <div class="header">
    <a href="<?= rtrim(BASE_URL, '/') ?>/pages/index.php" class="logo"><span style="font-size:22px;color:#111;">⬤</span> We Feast</a>

    <!-- Centered nav for laptop/desktop -->
    <div class="center-nav" aria-hidden="false">
      <a href="<?= rtrim(BASE_URL, '/') ?>/pages/break.php" class="active">Breakfast</a>
      <a href="<?= rtrim(BASE_URL, '/') ?>/pages/break.php">Lunch</a>
      <a href="<?= rtrim(BASE_URL, '/') ?>/pages/break.php">Dinner</a>
      <a href="<?= rtrim(BASE_URL, '/') ?>/pages/about.php">About</a>
      <a href="<?= rtrim(BASE_URL, '/') ?>/pages/contact.php">Contact</a>
    </div>

    <!-- Header actions: buttons on the right (kept as original) -->
    <div class="header-actions">
      <a class="online-order-btn" href="<?= rtrim(BASE_URL, '/') ?>/pages/cart.php">Online Order</a>
      <button class="menu-icon" aria-label="Toggle menu" aria-expanded="false" type="button">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>

  <!-- Right-side off-canvas menu -->
  <aside class="side-menu" aria-hidden="true" aria-label="Site menu">
    <button class="close-menu" aria-label="Close menu" type="button">✕</button>
    <nav>
      <a href="<?= rtrim(BASE_URL, '/') ?>/pages/break.php">Breakfast</a>
      <a href="<?= rtrim(BASE_URL, '/') ?>/pages/break.php">Lunch</a>
      <a href="<?= rtrim(BASE_URL, '/') ?>/pages/break.php">Dinner</a>
      <a href="<?= rtrim(BASE_URL, '/') ?>/pages/about.php">About</a>
      <a href="<?= rtrim(BASE_URL, '/') ?>/pages/contact.php">Contact</a>
    </nav>
  </aside>

  <!-- Page label -->
  <div class="page-label">Breakfast Menu</div>

  <div class="menu-section">
    <div class="card-grid">
      <!-- Dynamic menu cards from DB (keeps your original card markup & classes) -->
      <?php while ($row = $res->fetch_assoc()): ?>
        <div class="menu-card" data-product-id="<?= (int)$row['id'] ?>">
          <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
          <div class="card-content">
            <h3><?= htmlspecialchars($row['name']) ?></h3>
            <p><?= nl2br(htmlspecialchars($row['description'])) ?></p>
            <div class="price">Rs <?= number_format($row['price'], 0) ?></div>
          </div>

          <!-- NOTE: button markup unchanged; we add data-* attributes for JS to use -->
          <button
            class="add-bucket"
            data-id="<?= (int)$row['id'] ?>"
            data-name="<?= htmlspecialchars($row['name'], ENT_QUOTES) ?>"
            data-price="<?= htmlspecialchars($row['price'], ENT_QUOTES) ?>"
            data-image="<?= htmlspecialchars($row['image_url'], ENT_QUOTES) ?>">
            + ADD TO BUCKET
          </button>
        </div>
      <?php endwhile; ?>

      <!-- Order details panel (kept exactly as your original UI) -->
      <div class="order-details">
        <div class="order-header">
          <span>Order Details</span>
          <span class="order-bars"></span>
        </div>
        <div class="order-body">
          <img src="<?= rtrim(BASE_URL, '/') ?>/assets/img/order-placeholder.png" alt="Order Bucket" class="order-img">
          <div class="order-empty-msg">You haven’t added any items in bucket yet</div>
        </div>
        <div class="order-footer">
          <span id="order-count">0 Item</span>
          <span>| Rs <span id="order-total">0</span></span>
          <a href="<?= rtrim(BASE_URL, '/') ?>/pages/cart.php" class="view-bucket" style="text-decoration: none;">View Bucket <span>&#8594;</span></a>
        </div>
      </div>
    </div>
  </div>

  <!-- Product Modal Popup (kept intact) -->
  <div id="product-modal" class="product-modal-overlay" style="display:none;">
    <!-- ... your full modal HTML unchanged ... -->
    <div class="product-modal">
      <button class="modal-close-btn" aria-label="Close">&times;</button>
      <div class="modal-content">
        <!-- Left: Dropdowns -->
        <div class="modal-left">
          <div class="modal-dropdown">
            <div class="dropdown-header" tabindex="0">
              Drink <span class="dropdown-required">(Required)</span>
              <span class="dropdown-arrow">&#9650;</span>
            </div>
            <div class="dropdown-body">
              <label class="dropdown-radio">
                <input type="radio" name="drink" checked>
                <span></span> 1.5 LTR Pepsi
              </label>
              <label class="dropdown-radio">
                <input type="radio" name="drink">
                <span></span> 1.5 LTR 7UP
              </label>
              <label class="dropdown-radio">
                <input type="radio" name="drink">
                <span></span> 1.5 LTR Mirinda
              </label>
              <label class="dropdown-radio">
                <input type="radio" name="drink">
                <span></span> 1.5 LTR Mountain Dew
              </label>
            </div>
          </div>
          <div class="modal-dropdown">
            <div class="dropdown-header" tabindex="0">
              Add Ons <span class="dropdown-optional">(Optional)</span>
              <span class="dropdown-arrow">&#9660;</span>
            </div>
            <div class="dropdown-body" style="display:none;">
              <label class="dropdown-checkbox">
                <input type="checkbox">
                <span></span> Extra Cheese
              </label>
              <label class="dropdown-checkbox">
                <input type="checkbox">
                <span></span> Fries
              </label>
            </div>
          </div>
        </div>
        <!-- Right: Product Details -->
        <div class="modal-right">
          <img class="modal-product-img" src="" alt="Product" />
          <div class="modal-product-title">Product title</div>
          <div class="modal-product-desc">Description</div>
          <div class="modal-qty">
            <button class="qty-btn" data-action="dec">−</button>
            <span class="qty-value">1</span>
            <button class="qty-btn" data-action="inc">+</button>
          </div>
          <a href="#" style="text-decoration: none;">
            <button class="modal-add-btn">
              RS <span class="modal-price">0</span> <span>ADD TO BUCKET</span> <span class="modal-add-arrow">&#8594;</span>
            </button>
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Load your project JS (via BASE_URL to avoid 404s) -->
  <script src="<?= rtrim(BASE_URL, '/') ?>/assets/js/javascript.js"></script>

  <!--
    Quick inline helper (only if your javascript.js doesn't already handle add-bucket clicks).
    It uses fetch() to POST to process/update_cart.php and then updates order count/total.
    If you already have JS that handles add-bucket, you can remove this <script> block.
  -->
  <script>
  (function(){
    // minimal handler — safe, won't break your UI
    document.addEventListener('click', function(e){
      const btn = e.target.closest && e.target.closest('.add-bucket');
      if (!btn) return;
      e.preventDefault();

      const id = btn.dataset.id;
      const name = btn.dataset.name;
      const price = parseFloat(btn.dataset.price) || 0;
      const image = btn.dataset.image || '';

      // prepare POST body
      const fd = new FormData();
      fd.append('action','add');
      fd.append('product_id', id);
      fd.append('qty', 1);
      fd.append('name', name);
      fd.append('price', price);
      fd.append('image', image);

      fetch('<?= rtrim(BASE_URL, '/') ?>/process/update_cart.php', {
        method: 'POST',
        body: fd
      })
      .then(r => r.json())
      .then(data => {
        // update order panel counts (keeps your UI)
        const countEl = document.getElementById('order-count');
        const totalEl = document.getElementById('order-total');
        if (countEl) countEl.textContent = (data.count || 0) + ' Item';
        if (totalEl) totalEl.textContent = (data.total || 0);
      })
      .catch(err => {
        console.error('Add to bucket failed', err);
      });
    });
  })();
  </script>
</body>
</html>
