<?php
require_once 'includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Handle remove from wishlist
if (isset($_POST['remove_id'])) {
    $stmt = $db->prepare("DELETE FROM wishlists WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$_SESSION['user_id'], $_POST['remove_id']]);
    header('Location: wishlist.php');
    exit();
}

$pageTitle = 'Wishlist Saya - FLYNIX';
include 'includes/header.php';

// Get wishlist items
$stmt = $db->prepare("
    SELECT p.*, w.created_at as added_at 
    FROM wishlists w 
    JOIN products p ON w.product_id = p.id 
    WHERE w.user_id = ? 
    ORDER BY w.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$wishlist_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
                    <h4 class="mb-4">Wishlist Saya</h4>
                    
                    <?php if (empty($wishlist_items)): ?>
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-heart text-muted" style="font-size: 4rem;"></i>
                            </div>
                            <h3>Wishlist Kosong</h3>
                            <p class="text-muted mb-4">Anda belum menyimpan produk apapun.</p>
                            <a href="katalog.php" class="btn btn-dark">Telusuri Produk</a>
                        </div>
                    <?php else: ?>
                        <div class="row g-4">
                            <?php foreach ($wishlist_items as $item): ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="card h-100 border-0 shadow-sm product-card">
                                        <div class="position-relative">
                                            <img src="assets/images/products/<?php echo htmlspecialchars($item['image']); ?>" class="card-img-top p-3 bg-light" alt="<?php echo htmlspecialchars($item['name']); ?>" style="height: 200px; object-fit: contain;">
                                            <form method="POST" class="position-absolute top-0 end-0 m-2">
                                                <input type="hidden" name="remove_id" value="<?php echo $item['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-white rounded-circle shadow-sm text-danger" title="Hapus">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                        <div class="card-body">
                                            <h5 class="card-title fs-6 mb-1"><?php echo htmlspecialchars($item['name']); ?></h5>
                                            <p class="card-text fw-bold text-danger">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></p>
                                            <a href="katalog.php?id=<?php echo $item['id']; ?>" class="btn btn-outline-dark btn-sm w-100">
                                                <i class="fas fa-shopping-cart me-1"></i> Beli
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
