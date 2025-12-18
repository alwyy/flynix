<?php
session_start();

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

function addToCart($productId, $name, $price, $image, $qty = 1, $size = null, $color = null) {
    $item = [
        'id' => $productId,
        'name' => $name,
        'price' => $price,
        'image' => $image,
        'qty' => $qty,
        'size' => $size,
        'color' => $color
    ];
    
    // Check if product already in cart
    $found = false;
    foreach ($_SESSION['cart'] as &$cartItem) {
        if ($cartItem['id'] == $productId && 
            $cartItem['size'] == $size && 
            $cartItem['color'] == $color) {
            $cartItem['qty'] += $qty;
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        $_SESSION['cart'][] = $item;
    }
    
    return true;
}

function getCartCount() {
    $count = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $count += $item['qty'];
        }
    }
    return $count;
}
