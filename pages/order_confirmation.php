<?php
// pages/order_confirmation.php
require_once __DIR__ . '/../includes/config.php';

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
if ($order_id <= 0) {
    header('Location: ' . BASE_URL . 'pages/index.php');
    exit;
}

// Fetch order
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $order_id);
$stmt->execute();
$orderRes = $stmt->get_result();

if ($orderRes->num_rows !== 1) {
    header('Location: ' . BASE_URL . 'pages/index.php');
    exit;
}
$order = $orderRes->fetch_assoc();

// Fetch items
$itSt = $conn->prepare("SELECT oi.*, mi.name, mi.image_url FROM order_items oi LEFT JOIN menu_items mi ON oi.menu_item_id = mi.id WHERE oi.order_id = ?");
$itSt->bind_param('i', $order_id);
$itSt->execute();
$items = $itSt->get_result();

include __DIR__ . '/../includes/header.php';
?>
<section class="order-confirm wf-section">
  <div class="wf-container">
    <h1>Thanks — your order is confirmed</h1>
    <p>Order #: <strong><?= htmlspecialchars($order['id']) ?></strong></p>
    <p>Placed: <?= htmlspecialchars($order['created_at'] ?? $order['order_date'] ?? '') ?></p>

    <h3>Items</h3>
    <ul class="order-items">
      <?php while ($row = $items->fetch_assoc()): ?>
        <li class="order-item">
          <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['name']) ?>" width="64" height="64">
          <div class="oi-info">
            <strong><?= htmlspecialchars($row['name'] ?? 'Item') ?></strong>
            <div>Qty: <?= (int)$row['quantity'] ?> × Rs <?= number_format($row['price'], 2) ?></div>
          </div>
          <div class="oi-sub">Rs <?= number_format($row['quantity'] * $row['price'], 2) ?></div>
        </li>
      <?php endwhile; ?>
    </ul>

    <div class="order-summary">
      <div>Subtotal: Rs <?= number_format($order['subtotal'] ?? $order['total_amount'], 2) ?></div>
      <?php if (!empty($order['delivery_fee'])): ?>
        <div>Delivery: Rs <?= number_format($order['delivery_fee'], 2) ?></div>
      <?php endif; ?>
      <div><strong>Total: Rs <?= number_format($order['total_amount'], 2) ?></strong></div>
    </div>

    <p>We sent a confirmation to: <strong><?= htmlspecialchars($order['customer_email'] ?? '') ?></strong></p>

    <a class="btn" href="<?= BASE_URL ?>pages/index.php">Back to Home</a>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
