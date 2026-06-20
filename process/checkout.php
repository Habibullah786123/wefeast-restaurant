<?php
require_once '../includes/config.php';
checkAuth(); // Ensure user is logged in

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get customer details
    $customer_id = $_SESSION['user_id'];
    $customer_name = trim($_POST['name']);
    $customer_email = trim($_POST['email']);
    $customer_phone = trim($_POST['phone']);
    $customer_address = trim($_POST['address']);
    $order_notes = trim($_POST['instructions']);
    
    // Validate inputs
    $errors = [];
    
    if (empty($customer_name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($customer_email) || !filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }
    
    if (empty($customer_phone)) {
        $errors[] = "Phone number is required";
    }
    
    if (empty($customer_address)) {
        $errors[] = "Delivery address is required";
    }
    
    if (empty($_SESSION['cart'])) {
        $errors[] = "Your cart is empty";
    }
    
    if (empty($errors)) {
        // Calculate total amount
        $total_amount = getCartTotal();
        
        // Add delivery fee and tax
        $delivery_fee = 2.99;
        $tax_rate = 0.08; // 8% tax
        $tax_amount = $total_amount * $tax_rate;
        $final_total = $total_amount + $delivery_fee + $tax_amount;
        
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // Insert order
            $stmt = $conn->prepare("INSERT INTO orders (customer_name, customer_email, customer_phone, customer_address, total_amount, order_notes) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssds", $customer_name, $customer_email, $customer_phone, $customer_address, $final_total, $order_notes);
            $stmt->execute();
            $order_id = $conn->insert_id;
            
            // Insert order items
            foreach ($_SESSION['cart'] as $product_id => $item) {
                // Get product price
                $product_stmt = $conn->prepare("SELECT price FROM menu_items WHERE id = ?");
                $product_stmt->bind_param("i", $product_id);
                $product_stmt->execute();
                $product_result = $product_stmt->get_result();
                
                if ($product_result->num_rows == 1) {
                    $product = $product_result->fetch_assoc();
                    $price = $product['price'];
                    
                    $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)");
                    $item_stmt->bind_param("iiid", $order_id, $product_id, $item['quantity'], $price);
                    $item_stmt->execute();
                }
            }
            
            // Commit transaction
            $conn->commit();
            
            // Clear cart
            clearCart();
            
            // Send confirmation email (you'll need to implement this)
            
            // Redirect to confirmation page
            header("Location: " . BASE_URL . "order_confirmation.php?id=" . $order_id);
            exit();
            
        } catch (Exception $e) {
            // Rollback transaction on error
            $conn->rollback();
            $errors[] = "Order failed: " . $e->getMessage();
            $_SESSION['errors'] = $errors;
            header("Location: " . BASE_URL . "cart.php");
            exit();
        }
    } else {
        $_SESSION['errors'] = $errors;
        header("Location: " . BASE_URL . "cart.php");
        exit();
    }
}
?>