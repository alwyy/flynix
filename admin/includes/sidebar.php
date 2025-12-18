<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-header">
        <img src="../assets/images/logo.png" alt="FLYNIX" class="sidebar-logo">
        <span>Admin Panel</span>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
        <a href="products.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'products.php' ? 'active' : ''; ?>">
            <i class="fas fa-box"></i>
            <span>Produk</span>
        </a>
        <a href="orders.php" class="nav-item <?php echo in_array(basename($_SERVER['PHP_SELF']), ['orders.php', 'order-detail.php']) ? 'active' : ''; ?>">
            <i class="fas fa-shopping-cart"></i>
            <span>Pesanan</span>
            <?php if (isset($pendingOrders) && $pendingOrders > 0): ?>
                <span class="badge"><?php echo $pendingOrders; ?></span>
            <?php endif; ?>
        </a>
        <a href="users.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'users.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i>
            <span>Pengguna</span>
        </a>
    </nav>
    <div class="sidebar-footer">
        <a href="logout.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>
