<?php
require_once '../includes/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit();
}

// Get order details
$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($orderId === 0) {
    header('Location: orders.php');
    exit();
}

try {
    // Get order
    $stmt = $db->prepare("SELECT o.*, u.name as user_name, u.email as user_email 
                          FROM orders o 
                          LEFT JOIN users u ON o.user_id = u.id 
                          WHERE o.id = ?");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        header('Location: orders.php');
        exit();
    }
    
    // Get order items
    $stmt = $db->prepare("SELECT oi.*, p.name as product_name, p.image as product_image 
                          FROM order_items oi 
                          LEFT JOIN products p ON oi.product_id = p.id 
                          WHERE oi.order_id = ?");
    $stmt->execute([$orderId]);
    $orderItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    header('Location: orders.php');
    exit();
}

// Get pending orders count for sidebar
$stmt = $db->query("SELECT COUNT(*) as total FROM orders WHERE status = 'pending'");
$pendingOrders = $stmt->fetch()['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #<?php echo $orderId; ?> - Admin FLYNIX</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
    <style>
        .order-detail-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }
        
        .detail-section {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .detail-section h3 {
            font-size: 1rem;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .detail-section h3 i {
            color: #e63946;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f5f5f5;
        }
        
        .detail-row:last-child {
            border-bottom: none;
        }
        
        .detail-label {
            color: #666;
            font-size: 14px;
        }
        
        .detail-value {
            font-weight: 500;
            text-align: right;
        }
        
        .item-card {
            display: flex;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #f5f5f5;
        }
        
        .item-card:last-child {
            border-bottom: none;
        }
        
        .item-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            background: #f5f5f5;
        }
        
        .item-info {
            flex: 1;
        }
        
        .item-name {
            font-weight: 500;
            margin-bottom: 5px;
        }
        
        .item-meta {
            font-size: 13px;
            color: #888;
        }
        
        .item-price {
            text-align: right;
        }
        
        .item-total {
            font-weight: 600;
            color: #e63946;
        }
        
        .total-section {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
        }
        
        .total-row.grand {
            font-size: 1.2rem;
            font-weight: 700;
            border-top: 2px solid #ddd;
            padding-top: 15px;
            margin-top: 10px;
        }
        
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #666;
            text-decoration: none;
            margin-bottom: 20px;
        }
        
        .back-btn:hover {
            color: #e63946;
        }
        
        @media (max-width: 992px) {
            .order-detail-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'includes/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <a href="orders.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pesanan
            </a>
            
            <header class="content-header">
                <div class="header-left">
                    <h1>Detail Pesanan #<?php echo $orderId; ?></h1>
                    <p>Dibuat pada <?php echo date('d F Y, H:i', strtotime($order['created_at'])); ?></p>
                </div>
                <div class="header-right">
                    <span class="status-badge <?php echo $order['status']; ?>">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                </div>
            </header>

            <div class="order-detail-grid">
                <!-- Left Column -->
                <div>
                    <!-- Order Items -->
                    <div class="detail-section">
                        <h3><i class="fas fa-box"></i> Item Pesanan</h3>
                        <?php foreach ($orderItems as $item): ?>
                            <div class="item-card">
                                <img src="../assets/images/products/<?php echo htmlspecialchars($item['product_image'] ?? ''); ?>" 
                                     alt="" class="item-image"
                                     onerror="this.src='https://via.placeholder.com/60'">
                                <div class="item-info">
                                    <div class="item-name"><?php echo htmlspecialchars($item['product_name'] ?? 'Produk'); ?></div>
                                    <div class="item-meta">Qty: <?php echo $item['quantity']; ?></div>
                                </div>
                                <div class="item-price">
                                    <div class="item-meta">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></div>
                                    <div class="item-total">Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <div class="total-section">
                            <div class="total-row">
                                <span>Subtotal</span>
                                <span>Rp <?php echo number_format($order['total_price'] - ($order['shipping_cost'] ?? 0), 0, ',', '.'); ?></span>
                            </div>
                            <div class="total-row">
                                <span>Ongkos Kirim</span>
                                <span>Rp <?php echo number_format($order['shipping_cost'] ?? 0, 0, ',', '.'); ?></span>
                            </div>
                            <div class="total-row grand">
                                <span>Total</span>
                                <span>Rp <?php echo number_format($order['total_price'], 0, ',', '.'); ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div>
                    <!-- Customer Info -->
                    <div class="detail-section">
                        <h3><i class="fas fa-user"></i> Informasi Pelanggan</h3>
                        <div class="detail-row">
                            <span class="detail-label">Nama</span>
                            <span class="detail-value"><?php echo htmlspecialchars($order['user_name'] ?? 'Guest'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Email</span>
                            <span class="detail-value"><?php echo htmlspecialchars($order['user_email'] ?? '-'); ?></span>
                        </div>
                    </div>

                    <!-- Shipping Info -->
                    <div class="detail-section">
                        <h3><i class="fas fa-truck"></i> Informasi Pengiriman</h3>
                        <div class="detail-row">
                            <span class="detail-label">Ekspedisi</span>
                            <span class="detail-value"><?php echo htmlspecialchars($order['shipping_expedition'] ?? '-'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Alamat</span>
                            <span class="detail-value"><?php echo htmlspecialchars($order['shipping_address'] ?? '-'); ?></span>
                        </div>
                        <?php if (!empty($order['shipping_note'])): ?>
                            <div class="detail-row">
                                <span class="detail-label">Catatan</span>
                                <span class="detail-value"><?php echo htmlspecialchars($order['shipping_note']); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Payment Info -->
                    <div class="detail-section">
                        <h3><i class="fas fa-credit-card"></i> Informasi Pembayaran</h3>
                        <div class="detail-row">
                            <span class="detail-label">Metode</span>
                            <span class="detail-value"><?php echo htmlspecialchars($order['payment_method'] ?? '-'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Status</span>
                            <span class="detail-value">
                                <span class="status-badge <?php echo $order['status']; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
