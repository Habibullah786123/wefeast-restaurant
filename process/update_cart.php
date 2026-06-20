<?php
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    $product_id = $_POST['product_id'] ?? 0;
    $quantity = $_POST['quantity'] ?? 1;
    
    switch ($action) {
        case 'add':
            addToCart($product_id, $quantity);
            break;
            
        case 'update':
            updateCartQuantity($product_id, $quantity);
            break;
            
        case 'remove':
            removeFromCart($product_id);
            break;
            
        default:
            // Invalid action
            break;
    }
    
    // Return updated cart info
    echo json_encode([
        'count' => getCartCount(),
        'total' => getCartTotal()
    ]);
}
?>