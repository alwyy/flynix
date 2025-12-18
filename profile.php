<?php
require_once 'includes/config.php';

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$success_msg = '';
$error_msg = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    
    if (empty($name)) {
        $error_msg = 'Nama tidak boleh kosong.';
    } else {
        try {
            $stmt = $db->prepare("UPDATE users SET name = ?, phone = ? WHERE id = ?");
            $stmt->execute([$name, $phone, $_SESSION['user_id']]);
            
            $_SESSION['user_name'] = $name; // Update session
            $success_msg = 'Profil berhasil diperbarui.';
        } catch (Exception $e) {
            $error_msg = 'Terjadi kesalahan saat memperbarui profil.';
        }
    }
}

// Get user data
$stmt = $db->prepare("SELECT id, name, email, phone FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$pageTitle = 'Profil Saya - FLYNIX';
include 'includes/header.php';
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
                    <h4 class="mb-4">Informasi Pribadi</h4>
                    
                    <?php if ($success_msg): ?>
                        <div class="alert alert-success"><?php echo htmlspecialchars($success_msg); ?></div>
                    <?php endif; ?>
                    
                    <?php if ($error_msg): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error_msg); ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label text-muted">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-muted">Email</label>
                            <input type="email" class="form-control bg-light" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                            <small class="text-muted">Email tidak dapat diubah.</small>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label text-muted">Nomor Telepon</label>
                            <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="Contoh: 08123456789">
                        </div>
                        
                        <button type="submit" class="btn btn-dark px-4 py-2">
                            SIMPAN PERUBAHAN
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">Alamat Utama</h4>
                        <a href="addresses.php" class="btn btn-outline-dark btn-sm">Kelola Alamat</a>
                    </div>
                    
                    <?php
                    // Get default address
                    $stmt = $db->prepare("SELECT * FROM user_addresses WHERE user_id = ? AND is_default = 1 LIMIT 1");
                    $stmt->execute([$_SESSION['user_id']]);
                    $defaultAddress = $stmt->fetch(PDO::FETCH_ASSOC);
                    ?>
                    
                    <?php if ($defaultAddress): ?>
                        <div class="border rounded p-3">
                            <div class="fw-bold mb-1"><?php echo htmlspecialchars($defaultAddress['label']); ?> <span class="badge bg-secondary ms-2">Utama</span></div>
                            <div class="mb-1"><?php echo htmlspecialchars($defaultAddress['recipient_name']); ?></div>
                            <div class="mb-1"><?php echo htmlspecialchars($defaultAddress['phone']); ?></div>
                            <div class="text-muted"><?php echo nl2br(htmlspecialchars($defaultAddress['address'])); ?></div>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4 bg-light rounded">
                            <p class="text-muted mb-3">Belum ada alamat utama yang diatur.</p>
                            <a href="addresses.php" class="btn btn-primary btn-sm">Tambah Alamat</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
