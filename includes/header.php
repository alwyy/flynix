<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set default page title
$pageTitle = isset($pageTitle) ? $pageTitle : 'FLYNIX - Run Beyond Your Limit';

// Get current page for active nav highlighting
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/main.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">
                <img src="assets/images/logo.png" alt="FLYNIX" class="logo-img">
            </a>
            <ul class="nav-links">
                <li><a href="index.php" class="<?php echo $currentPage == 'index.php' ? 'active' : ''; ?>">BERANDA</a></li>
                <li><a href="tentang.php" class="<?php echo $currentPage == 'tentang.php' ? 'active' : ''; ?>">TENTANG</a></li>
                <li><a href="#">FLYNIX</a></li>
                <li><a href="katalog.php" class="<?php echo $currentPage == 'katalog.php' ? 'active' : ''; ?>">KATALOG</a></li>
                <li><a href="kontak.php" class="<?php echo $currentPage == 'kontak.php' ? 'active' : ''; ?>">KONTAK</a></li>
            </ul>
            <div class="nav-actions">
                <a href="keranjang.php" class="cart-icon">
                    <i class="fas fa-shopping-bag"></i>
                    <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
                        <?php 
                        $cartCount = 0;
                        foreach ($_SESSION['cart'] as $item) {
                            if (is_array($item) && isset($item['quantity'])) {
                                $cartCount += $item['quantity'];
                            }
                        }
                        if ($cartCount > 0):
                        ?>
                            <span class="cart-count"><?php echo $cartCount; ?></span>
                        <?php endif; ?>
                    <?php endif; ?>
                </a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- User is logged in - show profile dropdown -->
                    <div class="user-menu">
                        <a href="profile.php" class="user-icon">
                            <i class="fas fa-user"></i>
                        </a>
                        <div class="user-dropdown">
                            <a href="profile.php"><i class="fas fa-user-circle"></i> Profil Saya</a>
                            <a href="riwayat_pesanan.php"><i class="fas fa-clipboard-list"></i> Lihat Pesanan</a>
                            <a href="keranjang.php"><i class="fas fa-shopping-cart"></i> Keranjang</a>
                            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Keluar</a>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- User is not logged in - show login icon -->
                    <a href="login.php" class="user-icon">
                        <i class="fas fa-user"></i>
                    </a>
                <?php endif; ?>
            </div>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Main Content Container -->
    <div class="main-content">
