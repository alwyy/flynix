<?php
/**
 * AJAX Get Product Details Handler
 * Returns product information for quick view modal
 */
require_once '../includes/config.php';

// Set JSON response header
header('Content-Type: application/json');

// Get product ID
$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($productId <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID produk tidak valid']);
    exit();
}

try {
    // Get product details from database
    $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$productId]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan']);
        exit();
    }
    
    // Get product features based on category/type
    $features = getProductFeatures($product['name']);
    
    // Return product data
    echo json_encode([
        'success' => true,
        'product' => [
            'id' => $product['id'],
            'name' => $product['name'],
            'description' => $product['description'],
            'price' => $product['price'],
            'price_formatted' => number_format($product['price'], 0, ',', '.'),
            'stock' => $product['stock'],
            'image' => $product['image'],
            'features' => $features
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
    ]);
}

/**
 * Get product features based on product name
 */
function getProductFeatures($productName) {
    $productName = strtolower($productName);
    
    if (strpos($productName, 'trail') !== false) {
        return [
            'Desain Kuat untuk Outdoor',
            'Material Tahan Air',
            'Grip Luar Biasa',
            'Bantalan Ekstra',
            'Sol Anti Slip',
            'Dukungan Pergelangan Kaki',
            'Tahan Lama'
        ];
    } elseif (strpos($productName, 'ultra') !== false) {
        return [
            'Desain Aerodinamis',
            'Material Tahan Air',
            'Sirkulasi Udara Optimal',
            'Bantalan Responsif',
            'Outsole Tahan Lama',
            'Nyaman Dipakai Seharian',
            'Gaya Modern'
        ];
    } else {
        return [
            'Desain Aerodinamis',
            'Material Premium',
            'Upper 3D Mesh Bernapas',
            'Bantalan Rebound Foam+',
            'Hybrid Grip Rubber Outsole',
            'Bobot Ringan & Ergonomis',
            'Perawatan Mudah'
        ];
    }
}
?>
