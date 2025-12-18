<div class="profile-sidebar">
    <div class="profile-avatar">
        <img src="assets/images/user-avatar.png" alt="Profile Picture" onerror="this.src='https://via.placeholder.com/150'">
        <h3 class="mt-3 mb-0"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?></h3>
    </div>
    
    <nav class="profile-menu">
        <ul>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">
                <a href="profile.php"><i class="fas fa-user"></i> Profil Saya</a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'riwayat_pesanan.php' ? 'active' : ''; ?>">
                <a href="riwayat_pesanan.php"><i class="fas fa-shopping-bag"></i> Pesanan Saya</a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'wishlist.php' ? 'active' : ''; ?>">
                <a href="wishlist.php"><i class="fas fa-heart"></i> Wishlist Saya</a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'addresses.php' ? 'active' : ''; ?>">
                <a href="addresses.php"><i class="fas fa-map-marker-alt"></i> Daftar Alamat</a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'account-settings.php' ? 'active' : ''; ?>">
                <a href="account-settings.php"><i class="fas fa-cog"></i> Pengaturan Akun</a>
            </li>
            <li>
                <a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Keluar</a>
            </li>
        </ul>
    </nav>
</div>

<style>
.profile-sidebar {
    background: #fff;
    border-radius: 8px;
    padding: 30px;
    height: fit-content;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.profile-avatar {
    text-align: center;
    margin-bottom: 30px;
    padding-bottom: 30px;
    border-bottom: 1px solid #eee;
}

.profile-avatar img {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 10px;
    border: 3px solid #f9f9f9;
}

.profile-avatar h3 {
    font-size: 1.2rem;
    font-weight: 600;
}

.profile-menu ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.profile-menu li {
    margin-bottom: 5px;
}

.profile-menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 15px;
    color: #666;
    text-decoration: none;
    border-radius: 6px;
    transition: all 0.2s ease;
    font-weight: 500;
}

.profile-menu a i {
    width: 20px;
    text-align: center;
}

.profile-menu li.active a {
    background: #000;
    color: #fff;
}

.profile-menu a:hover:not(.text-danger) {
    background: #f5f5f5;
    color: #000;
}

.profile-menu li.active a:hover {
    background: #333;
    color: #fff;
}

.profile-menu a.text-danger:hover {
    background: #fff5f5;
}
</style>
