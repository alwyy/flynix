<?php
/**
 * AJAX Add to Cart Handler
 * Handles adding items to cart from catalog quick view
 */
require_once '../includes/config.php';
require_once '../includes/Cart.php';

// Set JSON response header
header('Content-Type: application/json');

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false, 
        'message' => 'Silakan login terlebih dahulu',
        'redirect' => 'login.php',
        'require_login' => true
    ]);
    exit();
}

// Get POST data
$productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
$size = isset($_POST['size']) ? $_POST['size'] : '42';
$color = isset($_POST['color']) ? $_POST['color'] : 'default';

// Validate product ID
if ($productId <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID produk tidak valid']);
    exit();
}

// Validate quantity
if ($quantity <= 0) {
    $quantity = 1;
}

try {
    // Initialize cart with PDO connection
    $cart = new Cart($db);
    
    // Add item to cart
    $result = $cart->addItem($productId, $quantity, $size, $color);
    
    // Get updated cart count
    $cartCount = $cart->getTotalItems();
    
    // Return response
    echo json_encode([
        'success' => $result['success'],
        'message' => $result['message'],
        'cart_count' => $cartCount
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
    ]);
}
?>
