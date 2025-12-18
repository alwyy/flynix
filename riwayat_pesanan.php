<?php
require_once 'includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$pageTitle = 'Pesanan Saya - FLYNIX';
include 'includes/header.php';

// Get user orders
$stmt = $db->prepare("
    SELECT * FROM orders 
    WHERE user_id = ? 
    ORDER BY created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

function getStatusLabel($status) {
    switch ($status) {
        case 'pending': return 'Menunggu Konfirmasi';
        case 'processing': return 'Sedang Diproses';
        case 'shipped': return 'Dalam Pengiriman';
        case 'completed': return 'Selesai';
        case 'cancelled': return 'Dibatalkan';
        default: return ucfirst($status);
    }
}

function getStatusBadgeClass($status) {
    switch ($status) {
        case 'pending': return 'bg-warning text-dark';
        case 'processing': return 'bg-info text-dark';
        case 'shipped': return 'bg-primary';
        case 'completed': return 'bg-success';
        case 'cancelled': return 'bg-danger';
        default: return 'bg-secondary';
    }
}
?>

<div class="container py-5">
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-4 fw-bold mb-3" style="font-family: 'Bebas Neue', sans-serif; letter-spacing: 2px;">AKUN SAYA</h1>
        </div>
    </div>

    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3 mb-4">
            <?php include 'includes/profile_sidebar.php'; ?>
        </div>

        <!-- Content -->
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h4 class="mb-4">Riwayat Pesanan</h4>

                    <?php if (empty($orders)): ?>
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-shopping-bag text-muted" style="font-size: 4rem;"></i>
                            </div>
                            <h3>Belum ada pesanan</h3>
                            <p class="text-muted mb-4">Anda belum melakukan pemesanan apapun.</p>
                            <a href="katalog.php" class="btn btn-dark">Mulai Belanja</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="py-3">ID Pesanan</th>
                                        <th class="py-3">Tanggal</th>
                                        <th class="py-3">Total</th>
                                        <th class="py-3">Status</th>
                                        <th class="py-3 text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td class="fw-bold">
                                                #<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?>
                                                <?php if (!empty($order['payment_code'])): ?>
                                                    <div class="small text-muted mt-1">
                                                        Kode: <span class="font-monospace"><?php echo htmlspecialchars($order['payment_code']); ?></span>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                                            <td>Rp <?php echo number_format($order['total_price'], 0, ',', '.'); ?></td>
                                            <td>
                                                <span class="badge rounded-pill <?php echo getStatusBadgeClass($order['status']); ?> px-3 py-2">
                                                    <?php echo getStatusLabel($order['status']); ?>
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <a href="order_confirmation.php?order_id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-dark">
                                                    Detail
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
