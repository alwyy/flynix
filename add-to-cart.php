<?php
require_once 'cart-functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = $_POST['product_id'] ?? 0;
    $name = $_POST['name'] ?? '';
    $price = floatval($_POST['price'] ?? 0);
    $image = $_POST['image'] ?? '';
    $qty = intval($_POST['qty'] ?? 1);
    $size = $_POST['size'] ?? null;
    $color = $_POST['color'] ?? null;
    
    if ($productId && $name && $price > 0) {
        addToCart($productId, $name, $price, $image, $qty, $size, $color);
        echo json_encode(['success' => true, 'count' => getCartCount()]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid data']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}
