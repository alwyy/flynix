<?php
require_once 'includes/config.php';
require_once 'includes/Cart.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit();
}

$cart = new Cart($db);
$cartData = $cart->getItems();
$items = $cartData['items'];
$total = $cartData['total'];
$totalItems = $cartData['total_items'];

// Redirect if cart is empty
if (empty($items)) {
    header('Location: keranjang.php');
    exit();
}

$message = '';
$messageType = '';
$shippingCost = 25000; // Default shipping cost
$grandTotal = $total + $shippingCost;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shippingAddress = trim($_POST['shipping_address'] ?? '');
    $shippingNote = trim($_POST['shipping_note'] ?? '');
    $shippingExpedition = trim($_POST['shipping_expedition'] ?? '');
    $paymentMethod = trim($_POST['payment_method'] ?? '');
    $recipientName = trim($_POST['recipient_name'] ?? '');
    $recipientPhone = trim($_POST['recipient_phone'] ?? '');
    
    // Basic validation
    if (empty($recipientName)) {
        $message = 'Nama penerima harus diisi';
        $messageType = 'error';
    } elseif (empty($recipientPhone)) {
        $message = 'Nomor telepon harus diisi';
        $messageType = 'error';
    } elseif (empty($shippingAddress)) {
        $message = 'Alamat pengiriman harus diisi';
        $messageType = 'error';
    } elseif (empty($shippingExpedition)) {
        $message = 'Pilih ekspedisi pengiriman';
        $messageType = 'error';
    } elseif (empty($paymentMethod)) {
        $message = 'Pilih metode pembayaran';
        $messageType = 'error';
    } else {
        // Process checkout
        $fullAddress = $recipientName . "\n" . $recipientPhone . "\n" . $shippingAddress;
        $result = $cart->checkout(
            $_SESSION['user_id'],
            $fullAddress,
            $shippingNote,
            $shippingExpedition,
            $shippingCost,
            $paymentMethod
        );
        
        if ($result['success']) {
            header('Location: order_confirmation.php?order_id=' . $result['order_id']);
            exit();
        } else {
            $message = $result['message'];
            $messageType = 'error';
        }
    }
}

// Get user data
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$pageTitle = 'Checkout - FLYNIX';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
                <li><a href="index.php">BERANDA</a></li>
                <li><a href="tentang.php">TENTANG</a></li>
                <li><a href="#">FLYNIX</a></li>
                <li><a href="katalog.php">KATALOG</a></li>
                <li><a href="kontak.php">KONTAK</a></li>
            </ul>
            <div class="nav-actions">
                <a href="keranjang.php" class="cart-icon">
                    <i class="fas fa-shopping-bag"></i>
                </a>
                <a href="profile.php" class="user-icon">
                    <i class="fas fa-user"></i>
                </a>
            </div>
        </div>
    </nav>

    <div class="checkout-page">
        <!-- Progress Steps -->
        <div class="checkout-progress">
            <div class="progress-step completed">
                <div class="step-icon"><i class="fas fa-shopping-cart"></i></div>
                <span>Keranjang</span>
            </div>
            <div class="progress-line completed"></div>
            <div class="progress-step active">
                <div class="step-icon"><i class="fas fa-truck"></i></div>
                <span>Pengiriman</span>
            </div>
            <div class="progress-line"></div>
            <div class="progress-step">
                <div class="step-icon"><i class="fas fa-credit-card"></i></div>
                <span>Pembayaran</span>
            </div>
            <div class="progress-line"></div>
            <div class="progress-step">
                <div class="step-icon"><i class="fas fa-check"></i></div>
                <span>Selesai</span>
            </div>
        </div>

        <div class="checkout-container">
            <div class="checkout-header">
                <h1><i class="fas fa-shopping-bag"></i> Checkout</h1>
                <p>Lengkapi informasi pengiriman untuk melanjutkan pesanan Anda</p>
            </div>

            <?php if (!empty($message)): ?>
                <div class="checkout-alert <?php echo $messageType; ?>">
                    <i class="fas fa-<?php echo $messageType === 'error' ? 'exclamation-circle' : 'check-circle'; ?>"></i>
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <div class="checkout-content">
                <!-- Left Column - Form -->
                <div class="checkout-form-section">
                    <form method="post" action="checkout.php" id="checkoutForm">
                        <!-- Shipping Information -->
                        <div class="checkout-card">
                            <div class="card-header">
                                <div class="card-icon"><i class="fas fa-map-marker-alt"></i></div>
                                <div>
                                    <h3>Alamat Pengiriman</h3>
                                    <p>Masukkan alamat lengkap untuk pengiriman</p>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="recipient_name">
                                            <i class="fas fa-user"></i> Nama Penerima
                                        </label>
                                        <input type="text" id="recipient_name" name="recipient_name" 
                                               value="<?php echo htmlspecialchars($_POST['recipient_name'] ?? $user['name']); ?>" 
                                               placeholder="Masukkan nama lengkap" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="recipient_phone">
                                            <i class="fas fa-phone"></i> Nomor Telepon
                                        </label>
                                        <input type="tel" id="recipient_phone" name="recipient_phone" 
                                               value="<?php echo htmlspecialchars($_POST['recipient_phone'] ?? ''); ?>" 
                                               placeholder="08xx xxxx xxxx" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="shipping_address">
                                        <i class="fas fa-home"></i> Alamat Lengkap
                                    </label>
                                    <textarea id="shipping_address" name="shipping_address" rows="3" 
                                              placeholder="Jl. Contoh No. 123, Kelurahan, Kecamatan, Kota, Provinsi, Kode Pos" 
                                              required><?php echo htmlspecialchars($_POST['shipping_address'] ?? ''); ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="shipping_note">
                                        <i class="fas fa-sticky-note"></i> Catatan untuk Kurir (Opsional)
                                    </label>
                                    <textarea id="shipping_note" name="shipping_note" rows="2" 
                                              placeholder="Contoh: Rumah warna biru, pagar hitam"><?php echo htmlspecialchars($_POST['shipping_note'] ?? ''); ?></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Shipping Method -->
                        <div class="checkout-card">
                            <div class="card-header">
                                <div class="card-icon"><i class="fas fa-truck"></i></div>
                                <div>
                                    <h3>Metode Pengiriman</h3>
                                    <p>Pilih jasa pengiriman yang Anda inginkan</p>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="shipping-options">
                                    <label class="shipping-option">
                                        <input type="radio" name="shipping_expedition" value="JNE REG" 
                                               <?php echo (isset($_POST['shipping_expedition']) && $_POST['shipping_expedition'] === 'JNE REG') ? 'checked' : ''; ?>>
                                        <div class="option-content">
                                            <div class="option-logo">
                                                <span class="courier-badge">JNE</span>
                                            </div>
                                            <div class="option-details">
                                                <strong>JNE Reguler</strong>
                                                <span>Estimasi 3-5 hari kerja</span>
                                            </div>
                                            <div class="option-price">Rp 25.000</div>
                                        </div>
                                    </label>
                                    <label class="shipping-option">
                                        <input type="radio" name="shipping_expedition" value="JNE YES" 
                                               <?php echo (isset($_POST['shipping_expedition']) && $_POST['shipping_expedition'] === 'JNE YES') ? 'checked' : ''; ?>>
                                        <div class="option-content">
                                            <div class="option-logo">
                                                <span class="courier-badge express">JNE</span>
                                            </div>
                                            <div class="option-details">
                                                <strong>JNE YES (Express)</strong>
                                                <span>Estimasi 1-2 hari kerja</span>
                                            </div>
                                            <div class="option-price">Rp 35.000</div>
                                        </div>
                                    </label>
                                    <label class="shipping-option">
                                        <input type="radio" name="shipping_expedition" value="SICEPAT" 
                                               <?php echo (isset($_POST['shipping_expedition']) && $_POST['shipping_expedition'] === 'SICEPAT') ? 'checked' : ''; ?>>
                                        <div class="option-content">
                                            <div class="option-logo">
                                                <span class="courier-badge sicepat">SICEPAT</span>
                                            </div>
                                            <div class="option-details">
                                                <strong>SiCepat Regular</strong>
                                                <span>Estimasi 2-4 hari kerja</span>
                                            </div>
                                            <div class="option-price">Rp 22.000</div>
                                        </div>
                                    </label>
                                    <label class="shipping-option">
                                        <input type="radio" name="shipping_expedition" value="ANTERAJA" 
                                               <?php echo (isset($_POST['shipping_expedition']) && $_POST['shipping_expedition'] === 'ANTERAJA') ? 'checked' : ''; ?>>
                                        <div class="option-content">
                                            <div class="option-logo">
                                                <span class="courier-badge anteraja">ANTERAJA</span>
                                            </div>
                                            <div class="option-details">
                                                <strong>AnterAja Regular</strong>
                                                <span>Estimasi 3-5 hari kerja</span>
                                            </div>
                                            <div class="option-price">Rp 20.000</div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="checkout-card">
                            <div class="card-header">
                                <div class="card-icon"><i class="fas fa-credit-card"></i></div>
                                <div>
                                    <h3>Metode Pembayaran</h3>
                                    <p>Pilih cara pembayaran yang Anda inginkan</p>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="payment-options">
                                    <!-- Bank Transfer with Dropdown -->
                                    <div class="payment-group">
                                        <div class="payment-group-header" onclick="toggleBankOptions()">
                                            <div class="group-icon"><i class="fas fa-university"></i></div>
                                            <div class="group-details">
                                                <strong>Transfer Bank</strong>
                                                <span>Pilih bank untuk transfer manual</span>
                                            </div>
                                            <i class="fas fa-chevron-down group-arrow" id="bankArrow"></i>
                                        </div>
                                        <div class="bank-options" id="bankOptions">
                                            <label class="bank-option">
                                                <input type="radio" name="payment_method" value="Bank Transfer - BCA" 
                                                       <?php echo (!isset($_POST['payment_method']) || $_POST['payment_method'] === 'Bank Transfer - BCA') ? 'checked' : ''; ?>>
                                                <div class="bank-content">
                                                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5c/Bank_Central_Asia.svg/120px-Bank_Central_Asia.svg.png" alt="BCA" class="bank-logo">
                                                    <div class="bank-info">
                                                        <strong>Bank BCA</strong>
                                                        <span>a.n. FLYNIX Store</span>
                                                    </div>
                                                </div>
                                            </label>
                                            <label class="bank-option">
                                                <input type="radio" name="payment_method" value="Bank Transfer - Mandiri" 
                                                       <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] === 'Bank Transfer - Mandiri') ? 'checked' : ''; ?>>
                                                <div class="bank-content">
                                                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/ad/Bank_Mandiri_logo_2016.svg/120px-Bank_Mandiri_logo_2016.svg.png" alt="Mandiri" class="bank-logo">
                                                    <div class="bank-info">
                                                        <strong>Bank Mandiri</strong>
                                                    </div>
                                                </div>
                                            </label>
                                            <label class="bank-option">
                                                <input type="radio" name="payment_method" value="Bank Transfer - BRI" 
                                                       <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] === 'Bank Transfer - BRI') ? 'checked' : ''; ?>>
                                                <div class="bank-content">
                                                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/6/68/BANK_BRI_logo.svg/120px-BANK_BRI_logo.svg.png" alt="BRI" class="bank-logo">
                                                    <div class="bank-info">
                                                        <strong>Bank BRI</strong>
                                                        <span>a.n. FLYNIX Store</span>
                                                    </div>
                                                </div>
                                            </label>
                                            <label class="bank-option">
                                                <input type="radio" name="payment_method" value="Bank Transfer - BSI" 
                                                       <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] === 'Bank Transfer - BSI') ? 'checked' : ''; ?>>
                                                <div class="bank-content">
                                                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a0/Bank_Syariah_Indonesia.svg/120px-Bank_Syariah_Indonesia.svg.png" alt="BSI" class="bank-logo">
                                                    <div class="bank-info">
                                                        <strong>Bank BSI</strong>
                                                        <span>a.n. FLYNIX Store</span>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Virtual Account -->
                                    <label class="payment-option">
                                        <input type="radio" name="payment_method" value="Virtual Account" 
                                               <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] === 'Virtual Account') ? 'checked' : ''; ?>>
                                        <div class="option-content">
                                            <div class="payment-icon"><i class="fas fa-mobile-alt"></i></div>
                                            <div class="option-details">
                                                <strong>Virtual Account</strong>
                                                <span>Bayar dengan nomor VA otomatis</span>
                                            </div>
                                        </div>
                                    </label>

                                    <!-- E-Wallet -->
                                    <label class="payment-option">
                                        <input type="radio" name="payment_method" value="E-Wallet (DANA/OVO/GoPay)" 
                                               <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] === 'E-Wallet (DANA/OVO/GoPay)') ? 'checked' : ''; ?>>
                                        <div class="option-content">
                                            <div class="payment-icon"><i class="fas fa-wallet"></i></div>
                                            <div class="option-details">
                                                <strong>E-Wallet</strong>
                                                <span>DANA, OVO, GoPay, ShopeePay</span>
                                            </div>
                                        </div>
                                    </label>

                                    <!-- COD -->
                                    <label class="payment-option">
                                        <input type="radio" name="payment_method" value="COD (Bayar di Tempat)" 
                                               <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] === 'COD (Bayar di Tempat)') ? 'checked' : ''; ?>>
                                        <div class="option-content">
                                            <div class="payment-icon"><i class="fas fa-money-bill-wave"></i></div>
                                            <div class="option-details">
                                                <strong>COD (Bayar di Tempat)</strong>
                                                <span>Bayar saat barang diterima</span>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Right Column - Order Summary -->
                <div class="checkout-summary-section">
                    <!-- Order Items -->
                    <div class="checkout-card summary-card">
                        <div class="card-header">
                            <div class="card-icon"><i class="fas fa-shopping-bag"></i></div>
                            <div>
                                <h3>Ringkasan Pesanan</h3>
                                <p><?php echo $totalItems; ?> produk</p>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="order-items">
                                <?php foreach ($items as $item): ?>
                                    <div class="order-item">
                                        <div class="item-image">
                                            <img src="assets/images/products/<?php echo htmlspecialchars($item['image']); ?>" 
                                                 alt="<?php echo htmlspecialchars($item['name']); ?>">
                                            <span class="item-qty"><?php echo $item['quantity']; ?></span>
                                        </div>
                                        <div class="item-details">
                                            <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                            <p class="item-variant">
                                                Ukuran: <?php echo htmlspecialchars($item['size']); ?> | 
                                                Warna: <?php echo htmlspecialchars($item['color']); ?>
                                            </p>
                                            <p class="item-price">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></p>
                                        </div>
                                        <div class="item-subtotal">
                                            Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="order-summary">
                                <div class="summary-row">
                                    <span>Subtotal</span>
                                    <span>Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
                                </div>
                                <div class="summary-row">
                                    <span>Ongkos Kirim</span>
                                    <span id="shippingCostDisplay">Rp <?php echo number_format($shippingCost, 0, ',', '.'); ?></span>
                                </div>
                                <div class="summary-row discount">
                                    <span><i class="fas fa-tag"></i> Diskon</span>
                                    <span class="text-success">- Rp 0</span>
                                </div>
                                <div class="summary-divider"></div>
                                <div class="summary-row total">
                                    <span>Total Pembayaran</span>
                                    <span id="grandTotalDisplay">Rp <?php echo number_format($grandTotal, 0, ',', '.'); ?></span>
                                </div>
                            </div>

                            <!-- Promo Code -->
                            <div class="promo-section">
                                <div class="promo-input">
                                    <input type="text" placeholder="Masukkan kode promo">
                                    <button type="button">Terapkan</button>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" form="checkoutForm" class="checkout-submit-btn">
                                <span>Bayar Sekarang</span>
                                <span class="btn-price">Rp <?php echo number_format($grandTotal, 0, ',', '.'); ?></span>
                            </button>

                            <!-- Security Badge -->
                            <div class="security-badges">
                                <div class="badge-item">
                                    <i class="fas fa-shield-alt"></i>
                                    <span>Pembayaran Aman</span>
                                </div>
                                <div class="badge-item">
                                    <i class="fas fa-undo"></i>
                                    <span>Garansi 7 Hari</span>
                                </div>
                                <div class="badge-item">
                                    <i class="fas fa-headset"></i>
                                    <span>Support 24/7</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Back to Cart -->
                    <a href="keranjang.php" class="back-to-cart">
                        <i class="fas fa-arrow-left"></i> Kembali ke Keranjang
                    </a>
                </div>
            </div>
        </div>
    </div>

    <style>
    /* Checkout Page Styles */
    .checkout-page {
        background: linear-gradient(135deg, #f5f7fa 0%, #e4e8ec 100%);
        min-height: 100vh;
        padding: 100px 0 50px;
    }

    .checkout-progress {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
        margin-bottom: 30px;
    }

    .progress-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }

    .step-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: #e0e0e0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #999;
        transition: all 0.3s;
    }

    .progress-step.completed .step-icon {
        background: #28a745;
        color: white;
    }

    .progress-step.active .step-icon {
        background: #000;
        color: white;
        box-shadow: 0 0 0 4px rgba(0,0,0,0.1);
    }

    .progress-step span {
        font-size: 13px;
        color: #666;
        font-weight: 500;
    }

    .progress-line {
        width: 80px;
        height: 3px;
        background: #e0e0e0;
        margin: 0 10px;
        margin-bottom: 25px;
    }

    .progress-line.completed {
        background: #28a745;
    }

    .checkout-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .checkout-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .checkout-header h1 {
        font-family: 'Bebas Neue', sans-serif;
        font-size: 2.5rem;
        color: #000;
        margin: 0 0 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
    }

    .checkout-header p {
        color: #666;
        font-size: 1rem;
    }

    .checkout-alert {
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .checkout-alert.error {
        background: #fee2e2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    .checkout-content {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 30px;
        align-items: start;
    }

    .checkout-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.05);
        margin-bottom: 20px;
        overflow: hidden;
    }

    .checkout-card .card-header {
        padding: 20px 25px;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .card-icon {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #000 0%, #333 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 18px;
    }

    .card-header h3 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 600;
    }

    .card-header p {
        margin: 2px 0 0;
        font-size: 0.85rem;
        color: #888;
    }

    .card-body {
        padding: 25px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #333;
        font-size: 14px;
    }

    .form-group label i {
        margin-right: 6px;
        color: #666;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e8e8e8;
        border-radius: 8px;
        font-size: 15px;
        transition: all 0.3s;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #000;
        box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
    }

    .form-group textarea {
        resize: vertical;
        min-height: 80px;
    }

    /* Shipping Options */
    .shipping-options,
    .payment-options {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .shipping-option,
    .payment-option {
        cursor: pointer;
    }

    .shipping-option input,
    .payment-option input {
        display: none;
    }

    .option-content {
        display: flex;
        align-items: center;
        padding: 15px 20px;
        border: 2px solid #e8e8e8;
        border-radius: 10px;
        transition: all 0.3s;
        gap: 15px;
    }

    .shipping-option input:checked + .option-content,
    .payment-option input:checked + .option-content {
        border-color: #000;
        background: #fafafa;
    }

    .option-content:hover {
        border-color: #ccc;
    }

    .courier-badge {
        padding: 8px 12px;
        background: #e63946;
        color: white;
        font-size: 11px;
        font-weight: 700;
        border-radius: 4px;
    }

    .courier-badge.express {
        background: #ffc107;
        color: #000;
    }

    .courier-badge.sicepat {
        background: #f97316;
    }

    .courier-badge.anteraja {
        background: #10b981;
    }

    .payment-icon {
        width: 45px;
        height: 45px;
        background: #f5f5f5;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #666;
    }

    .option-details {
        flex: 1;
    }

    .option-details strong {
        display: block;
        font-size: 14px;
        margin-bottom: 2px;
    }

    .option-details span {
        font-size: 12px;
        color: #888;
    }

    .option-price {
        font-weight: 700;
        color: #e63946;
    }

    /* Order Summary */
    .summary-card .card-body {
        padding: 20px;
    }

    .order-items {
        max-height: 300px;
        overflow-y: auto;
        margin-bottom: 20px;
    }

    .order-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .order-item:last-child {
        border-bottom: none;
    }

    .item-image {
        position: relative;
        width: 60px;
        height: 60px;
        background: #f5f5f5;
        border-radius: 8px;
        overflow: hidden;
    }

    .item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .item-qty {
        position: absolute;
        top: -5px;
        right: -5px;
        width: 20px;
        height: 20px;
        background: #000;
        color: white;
        font-size: 11px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .item-details {
        flex: 1;
    }

    .item-details h4 {
        font-size: 13px;
        margin: 0 0 4px;
    }

    .item-variant {
        font-size: 11px;
        color: #888;
        margin: 0 0 4px;
    }

    .item-price {
        font-size: 12px;
        color: #666;
        margin: 0;
    }

    .item-subtotal {
        font-weight: 600;
        font-size: 14px;
    }

    .order-summary {
        background: #fafafa;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 15px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        font-size: 14px;
    }

    .summary-row.discount {
        color: #28a745;
    }

    .summary-divider {
        height: 1px;
        background: #e0e0e0;
        margin: 10px 0;
    }

    .summary-row.total {
        font-size: 18px;
        font-weight: 700;
    }

    .summary-row.total span:last-child {
        color: #e63946;
    }

    .promo-section {
        margin-bottom: 20px;
    }

    .promo-input {
        display: flex;
        gap: 10px;
    }

    .promo-input input {
        flex: 1;
        padding: 12px 15px;
        border: 2px solid #e8e8e8;
        border-radius: 8px;
        font-size: 14px;
    }

    .promo-input button {
        padding: 12px 20px;
        background: #f5f5f5;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .promo-input button:hover {
        background: #e0e0e0;
    }

    .checkout-submit-btn {
        width: 100%;
        padding: 18px 25px;
        background: linear-gradient(135deg, #e63946 0%, #c1121f 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(230, 57, 70, 0.3);
    }

    .checkout-submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(230, 57, 70, 0.4);
    }

    .checkout-submit-btn .btn-price {
        background: rgba(255,255,255,0.2);
        padding: 5px 12px;
        border-radius: 5px;
        margin-left: 10px;
    }

    .security-badges {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #f0f0f0;
    }

    .badge-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        color: #666;
    }

    .badge-item i {
        color: #28a745;
    }

    .back-to-cart {
        display: block;
        text-align: center;
        color: #666;
        text-decoration: none;
        margin-top: 15px;
        font-size: 14px;
        transition: color 0.3s;
    }

    .back-to-cart:hover {
        color: #000;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .checkout-content {
            grid-template-columns: 1fr;
        }

        .checkout-summary-section {
            order: -1;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .checkout-progress {
            overflow-x: auto;
            justify-content: flex-start;
            padding: 20px 10px;
        }

        .progress-line {
            width: 40px;
        }
    }

    @media (max-width: 576px) {
        .checkout-header h1 {
            font-size: 1.8rem;
        }

        .security-badges {
            flex-wrap: wrap;
        }
    }

    /* Bank Transfer Dropdown */
    .payment-group {
        border: 2px solid #e8e8e8;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 12px;
    }

    .payment-group-header {
        display: flex;
        align-items: center;
        padding: 15px 20px;
        cursor: pointer;
        background: #fff;
        transition: all 0.3s;
        gap: 15px;
    }

    .payment-group-header:hover {
        background: #f9f9f9;
    }

    .group-icon {
        width: 45px;
        height: 45px;
        background: #f5f5f5;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #666;
    }

    .group-details {
        flex: 1;
    }

    .group-details strong {
        display: block;
        font-size: 14px;
        margin-bottom: 2px;
    }

    .group-details span {
        font-size: 12px;
        color: #888;
    }

    .group-arrow {
        color: #666;
        transition: transform 0.3s;
    }

    .group-arrow.rotated {
        transform: rotate(180deg);
    }

    .bank-options {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
        background: #f9f9f9;
    }

    .bank-options.open {
        max-height: 500px;
    }

    .bank-option {
        display: block;
        cursor: pointer;
    }

    .bank-option input {
        display: none;
    }

    .bank-content {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        gap: 15px;
        border-top: 1px solid #eee;
        transition: all 0.3s;
    }

    .bank-option:hover .bank-content {
        background: #f0f0f0;
    }

    .bank-option input:checked + .bank-content {
        background: #e8f5e9;
        border-left: 3px solid #28a745;
    }

    .bank-logo {
        width: 60px;
        height: 30px;
        object-fit: contain;
    }

    .bank-info {
        flex: 1;
    }

    .bank-info strong {
        display: block;
        font-size: 13px;
        color: #333;
    }

    .bank-info span {
        font-size: 11px;
        color: #888;
    }
    </style>

    <script>
    // Update shipping cost based on selection
    document.querySelectorAll('input[name="shipping_expedition"]').forEach(radio => {
        radio.addEventListener('change', function() {
            let cost = 25000;
            switch(this.value) {
                case 'JNE YES': cost = 35000; break;
                case 'SICEPAT': cost = 22000; break;
                case 'ANTERAJA': cost = 20000; break;
                default: cost = 25000;
            }
            
            const subtotal = <?php echo $total; ?>;
            const grandTotal = subtotal + cost;
            
            document.getElementById('shippingCostDisplay').textContent = 'Rp ' + cost.toLocaleString('id-ID');
            document.getElementById('grandTotalDisplay').textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
            document.querySelector('.btn-price').textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
        });
    });

    // Toggle bank options dropdown
    function toggleBankOptions() {
        const bankOptions = document.getElementById('bankOptions');
        const bankArrow = document.getElementById('bankArrow');
        
        bankOptions.classList.toggle('open');
        bankArrow.classList.toggle('rotated');
    }

    // Auto open if bank is selected
    document.addEventListener('DOMContentLoaded', function() {
        const bankRadios = document.querySelectorAll('.bank-option input[type="radio"]');
        bankRadios.forEach(radio => {
            if (radio.checked) {
                document.getElementById('bankOptions').classList.add('open');
                document.getElementById('bankArrow').classList.add('rotated');
            }
        });
    });
    </script>

<?php include 'includes/footer.php'; ?>
