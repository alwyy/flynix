<?php
require_once 'includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Check if order_id is provided
if (!isset($_GET['order_id'])) {
    header('Location: index.php');
    exit();
}

$orderId = (int)$_GET['order_id'];

// Get order details
$stmt = $db->prepare("
    SELECT o.*, u.name, u.email 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.id = ? AND o.user_id = ?
");
$stmt->execute([$orderId, $_SESSION['user_id']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header('Location: index.php');
    exit();
}

// Get order items
$stmt = $db->prepare("
    SELECT oi.*, p.name, p.image 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$orderId]);
$orderItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Include header
$pageTitle = 'Pesanan Berhasil';
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-5">
                    <div class="text-center mb-5">
                        <div class="bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center rounded-circle mb-4" style="width: 80px; height: 80px;">
                            <i class="fas fa-check-circle text-success" style="font-size: 2.5rem;"></i>
                        </div>
                        <h1 class="mb-3">Pesanan Berhasil Diterima</h1>
                        <p class="lead text-muted mb-4">Terima kasih telah berbelanja di FLYNIX. Pesanan Anda sedang diproses.</p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="katalog.php" class="btn btn-outline-primary">
                                <i class="fas fa-shopping-bag me-2"></i>Lanjutkan Belanja
                            </a>
                            <a href="riwayat_pesanan.php" class="btn btn-primary">
                                <i class="fas fa-clipboard-list me-2"></i>Lihat Pesanan
                            </a>
                        </div>
                    </div>
                    
                    <div class="card border mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Ringkasan Pesanan</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-muted">Nomor Pesanan</h6>
                                    <p class="mb-3">#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></p>
                                    
                                    <h6 class="text-muted">Tanggal Pemesanan</h6>
                                    <p class="mb-3"><?php echo date('d M Y H:i', strtotime($order['created_at'])); ?></p>
                                    
                                    <h6 class="text-muted">Status Pesanan</h6>
                                    <p class="mb-0">
                                        <?php 
                                        $statusClass = [
                                            'pending' => 'warning',
                                            'completed' => 'success',
                                            'cancelled' => 'danger'
                                        ][$order['status']] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?php echo $statusClass; ?>">
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted">Metode Pembayaran</h6>
                                    <p class="mb-3">
                                        <?php echo htmlspecialchars($order['payment_method']); ?>
                                        <?php if (!empty($order['payment_code'])): ?>
                                            <br><strong class="text-primary">Kode Bayar: <?php echo htmlspecialchars($order['payment_code']); ?></strong>
                                        <?php endif; ?>
                                    </p>
                                    
                                    <h6 class="text-muted">Ekspedisi</h6>
                                    <p class="mb-3"><?php echo htmlspecialchars($order['shipping_expedition']); ?></p>
                                    
                                    <h6 class="text-muted">Total Pembayaran</h6>
                                    <h5 class="mb-0">Rp <?php echo number_format($order['total_price'], 0, ',', '.'); ?></h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card border">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Detail Pengiriman</h5>
                        </div>
                        <div class="card-body">
                            <h6 class="mb-2"><?php echo htmlspecialchars($order['name']); ?></h6>
                            <p class="mb-1"><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
                            <?php if (!empty($order['shipping_note'])): ?>
                                <p class="mb-0 mt-2">
                                    <strong>Catatan:</strong> <?php echo htmlspecialchars($order['shipping_note']); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="card border mt-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Daftar Produk</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Produk</th>
                                            <th>Harga</th>
                                            <th>Jumlah</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($orderItems as $item): ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="assets/images/products/<?php echo htmlspecialchars($item['image']); ?>" 
                                                             alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                                             class="img-thumbnail me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                                        <div>
                                                            <h6 class="mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                                                <td><?php echo $item['quantity']; ?></td>
                                                <td>Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="3" class="text-end fw-bold">Subtotal</td>
                                            <td>Rp <?php echo number_format($order['total_price'] - $order['shipping_cost'], 0, ',', '.'); ?></td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-end fw-bold">Ongkos Kirim</td>
                                            <td>Rp <?php echo number_format($order['shipping_cost'], 0, ',', '.'); ?></td>
                                        </tr>
                                        <tr class="table-active">
                                            <td colspan="3" class="text-end fw-bold">Total</td>
                                            <td class="fw-bold">Rp <?php echo number_format($order['total_price'], 0, ',', '.'); ?></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info mt-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle me-3" style="font-size: 1.5rem;"></i>
                            <div>
                                <h5 class="alert-heading mb-1">Informasi Penting</h5>
                                <p class="mb-0">
                                    Silakan lakukan pembayaran sesuai dengan total yang tertera. 
                                    Pesanan Anda akan segera kami proses setelah pembayaran dikonfirmasi.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
