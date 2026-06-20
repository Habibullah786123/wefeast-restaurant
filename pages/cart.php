<?php
require_once 'includes/config.php';
checkAuth(); // Ensure user is logged in

// Get cart items with details
$cart_items = [];
$total = 0;

foreach ($_SESSION['cart'] as $product_id => $item) {
    $stmt = $conn->prepare("SELECT * FROM menu_items WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $product = $result->fetch_assoc();
        $product['quantity'] = $item['quantity'];
        $product['subtotal'] = $product['price'] * $item['quantity'];
        $cart_items[] = $product;
        $total += $product['subtotal'];
    }
}

// Calculate delivery and tax
$delivery_fee = 2.99;
$tax_rate = 0.08;
$tax_amount = $total * $tax_rate;
$final_total = $total + $delivery_fee + $tax_amount;

// Display errors if any
$errors = [];
if (isset($_SESSION['errors'])) {
    $errors = $_SESSION['errors'];
    unset($_SESSION['errors']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Cart - We Feast</title>
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="responsive.css">
</head>
<body>
  <!-- Header and navigation code from cart.html -->

  <div class="page-container">
    <div class="page-header">
      <h1>Your Order</h1>
      <p>Review your items and proceed to checkout</p>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <ul>
        <?php foreach ($errors as $error): ?>
        <li><?php echo $error; ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>

    <div class="cart-container">
      <div class="cart-items">
        <?php foreach ($cart_items as $item): ?>
        <div class="cart-item">
          <div class="item-image">
            <img src="<?php echo $item['image_url']; ?>" alt="<?php echo $item['name']; ?>">
          </div>
          <div class="item-details">
            <h3><?php echo $item['name']; ?></h3>
            <p><?php echo $item['description']; ?></p>
            <div class="item-price">$<?php echo number_format($item['price'], 2); ?></div>
          </div>
          <div class="item-quantity">
            <button class="qty-btn" data-action="dec" data-id="<?php echo $item['id']; ?>">-</button>
            <span class="qty-value"><?php echo $item['quantity']; ?></span>
            <button class="qty-btn" data-action="inc" data-id="<?php echo $item['id']; ?>">+</button>
          </div>
          <div class="item-total">$<?php echo number_format($item['subtotal'], 2); ?></div>
          <button class="remove-item" data-id="<?php echo $item['id']; ?>"><i class="fas fa-trash"></i></button>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="cart-summary">
        <div class="delivery-info">
          <h3>Delivery Information</h3>
          <form class="delivery-form" method="POST" action="process/checkout.php">
            <?php
            // Get customer details if logged in
            $customer = [];
            if (isLoggedIn()) {
                $stmt = $conn->prepare("SELECT name, email, phone, address FROM customers WHERE id = ?");
                $stmt->bind_param("i", $_SESSION['user_id']);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows == 1) {
                    $customer = $result->fetch_assoc();
                }
            }
            ?>
            <div class="form-group">
              <label for="name">Full Name</label>
              <input type="text" id="name" name="name" value="<?php echo $customer['name'] ?? ''; ?>" required>
            </div>
            <div class="form-group">
              <label for="email">Email</label>
              <input type="email" id="email" name="email" value="<?php echo $customer['email'] ?? ''; ?>" required>
            </div>
            <div class="form-group">
              <label for="phone">Phone Number</label>
              <input type="tel" id="phone" name="phone" value="<?php echo $customer['phone'] ?? ''; ?>" required>
            </div>
            <div class="form-group">
              <label for="address">Delivery Address</label>
              <textarea id="address" name="address" rows="3" required><?php echo $customer['address'] ?? ''; ?></textarea>
            </div>
            <div class="form-group">
              <label for="instructions">Delivery Instructions</label>
              <textarea id="instructions" name="instructions" rows="2" placeholder="Any special instructions?"></textarea>
            </div>
            
            <div class="summary-card">
              <h2>Order Summary</h2>
              <div class="summary-row">
                <span>Subtotal</span>
                <span>$<?php echo number_format($total, 2); ?></span>
              </div>
              <div class="summary-row">
                <span>Delivery Fee</span>
                <span>$<?php echo number_format($delivery_fee, 2); ?></span>
              </div>
              <div class="summary-row">
                <span>Tax</span>
                <span>$<?php echo number_format($tax_amount, 2); ?></span>
              </div>
              <div class="summary-row total">
                <span>Total</span>
                <span>$<?php echo number_format($final_total, 2); ?></span>
              </div>
              <button type="submit" class="checkout-btn">Proceed to Checkout</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer code from cart.html -->

  <script>
  // JavaScript for updating cart quantities
  document.querySelectorAll('.qty-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      const action = this.dataset.action;
      const productId = this.dataset.id;
      const qtyElement = this.parentElement.querySelector('.qty-value');
      let qty = parseInt(qtyElement.textContent);
      
      if (action === 'inc') {
        qty++;
      } else if (action === 'dec' && qty > 1) {
        qty--;
      }
      
      // Update via AJAX
      const formData = new FormData();
      formData.append('action', 'update');
      formData.append('product_id', productId);
      formData.append('quantity', qty);
      
      fetch('process/update_cart.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        qtyElement.textContent = qty;
        // Update totals
        document.querySelector('.item-total').textContent = '$' + (qty * parseFloat(<?php echo $item['price']; ?>)).toFixed(2);
        // Update cart summary
        document.querySelector('.summary-row:nth-child(1) span:nth-child(2)').textContent = '$' + data.total.toFixed(2);
        // You'll need to update tax and final total as well
      });
    });
  });
  
  // JavaScript for removing items
  document.querySelectorAll('.remove-item').forEach(btn => {
    btn.addEventListener('click', function() {
      const productId = this.dataset.id;
      
      // Remove via AJAX
      const formData = new FormData();
      formData.append('action', 'remove');
      formData.append('product_id', productId);
      
      fetch('process/update_cart.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        // Remove the item from the DOM
        this.closest('.cart-item').remove();
        // Update cart summary
        document.querySelector('.summary-row:nth-child(1) span:nth-child(2)').textContent = '$' + data.total.toFixed(2);
        // You'll need to update tax and final total as well
      });
    });
  });
  </script>
</body>
</html>