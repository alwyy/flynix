<?php
require_once '../includes/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit();
}

$message = '';
$messageType = '';

// Handle status update
if (isset($_GET['status']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['status'];
    
    if (in_array($status, ['pending', 'completed', 'cancelled'])) {
        try {
            $stmt = $db->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
            $message = 'Status pesanan berhasil diperbarui!';
            $messageType = 'success';
        } catch (Exception $e) {
            $message = 'Gagal memperbarui status: ' . $e->getMessage();
            $messageType = 'error';
        }
    }
}

// Get filter
$statusFilter = isset($_GET['filter']) ? $_GET['filter'] : '';

// Get all orders
try {
    $sql = "SELECT o.*, u.name as user_name, u.email as user_email 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id";
    
    if (!empty($statusFilter)) {
        $sql .= " WHERE o.status = :status";
    }
    
    $sql .= " ORDER BY o.created_at DESC";
    
    $stmt = $db->prepare($sql);
    
    if (!empty($statusFilter)) {
        $stmt->execute(['status' => $statusFilter]);
    } else {
        $stmt->execute();
    }
    
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $orders = [];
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
    <title>Pesanan - Admin FLYNIX</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
    <style>
        .filter-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .filter-tab {
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
            background: #f5f5f5;
            color: #666;
        }
        
        .filter-tab:hover {
            background: #e8e8e8;
        }
        
        .filter-tab.active {
            background: #1a1a2e;
            color: #fff;
        }
        
        .order-info {
            font-size: 12px;
            color: #888;
        }
        
        .status-select {
            padding: 6px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'includes/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <header class="content-header">
                <div class="header-left">
                    <h1>Manajemen Pesanan</h1>
                    <p>Kelola pesanan pelanggan</p>
                </div>
            </header>

            <?php if (!empty($message)): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Filter Tabs -->
            <div class="filter-tabs">
                <a href="orders.php" class="filter-tab <?php echo empty($statusFilter) ? 'active' : ''; ?>">
                    Semua
                </a>
                <a href="orders.php?filter=pending" class="filter-tab <?php echo $statusFilter === 'pending' ? 'active' : ''; ?>">
                    <i class="fas fa-clock"></i> Pending
                </a>
                <a href="orders.php?filter=completed" class="filter-tab <?php echo $statusFilter === 'completed' ? 'active' : ''; ?>">
                    <i class="fas fa-check"></i> Selesai
                </a>
                <a href="orders.php?filter=cancelled" class="filter-tab <?php echo $statusFilter === 'cancelled' ? 'active' : ''; ?>">
                    <i class="fas fa-times"></i> Dibatalkan
                </a>
            </div>

            <div class="content-card">
                <div class="card-header">
                    <h2><i class="fas fa-shopping-cart"></i> Daftar Pesanan (<?php echo count($orders); ?>)</h2>
                </div>
                <div class="card-body">
                    <?php if (empty($orders)): ?>
                        <p class="no-data">Belum ada pesanan.</p>
                    <?php else: ?>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Pelanggan</th>
                                    <th>Total</th>
                                    <th>Pembayaran</th>
                                    <th>Ekspedisi</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td>#<?php echo $order['id']; ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($order['user_name'] ?? 'Guest'); ?></strong>
                                            <div class="order-info"><?php echo htmlspecialchars($order['user_email'] ?? ''); ?></div>
                                        </td>
                                        <td>Rp <?php echo number_format($order['total_price'], 0, ',', '.'); ?></td>
                                        <td><?php echo htmlspecialchars($order['payment_method'] ?? '-'); ?></td>
                                        <td><?php echo htmlspecialchars($order['shipping_expedition'] ?? '-'); ?></td>
                                        <td>
                                            <select class="status-select" onchange="updateStatus(<?php echo $order['id']; ?>, this.value)">
                                                <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="completed" <?php echo $order['status'] === 'completed' ? 'selected' : ''; ?>>Selesai</option>
                                                <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Dibatalkan</option>
                                            </select>
                                        </td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                                        <td>
                                            <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="btn-action view">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script>
    function updateStatus(orderId, status) {
        window.location.href = `orders.php?id=${orderId}&status=${status}`;
    }
    </script>
</body>
</html>
