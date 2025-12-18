<?php
require_once 'includes/config.php';
require_once 'includes/Cart.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit();
}

$cart = new Cart($db);
$message = '';

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_cart'])) {
        foreach ($_POST['quantity'] as $productId => $quantity) {
            $result = $cart->updateItem($productId, $quantity);
            if (!$result['success']) {
                $message = $result['message'];
                break;
            }
        }
        if (empty($message)) {
            $message = 'Keranjang berhasil diperbarui';
        }
    } elseif (isset($_POST['remove_item'])) {
        $result = $cart->removeItem($_POST['product_id']);
        $message = $result['message'];
    } elseif (isset($_POST['clear_cart'])) {
        $result = $cart->clear();
        $message = $result['message'];
    }
}

// Get cart items
$cartData = $cart->getItems();
$items = $cartData['items'];
$total = $cartData['total'];
$totalItems = $cartData['total_items'];

// Include header
$pageTitle = 'Keranjang Belanja';
include 'includes/header.php';
?>

<div class="main-content">
<div class="cart-container">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="cart-header">Keranjang Belanja</h1>
                
                <?php if (!empty($message)): ?>
                    <div class="cart-alert cart-alert-info"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>
                
                <?php if (empty($items)): ?>
                    <div class="cart-empty">
                        <div class="cart-empty-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h3>Keranjang Kosong</h3>
                        <p>Keranjang belanja Anda kosong. Mulai belanja sekarang!</p>
                        <a href="katalog.php" class="cart-btn">Lanjutkan Belanja</a>
                    </div>
                <?php else: ?>
                    <form method="post" action="keranjang.php" id="cart-form">
                        <div class="cart-actions-bar">
                            <div class="cart-select-all">
                                <input type="checkbox" id="select-all" checked>
                                <label for="select-all">Pilih Semua</label>
                            </div>
                            <div class="cart-bulk-actions">
                                <button type="button" class="cart-bulk-btn" onclick="updateSelectedItems()">
                                    <i class="fas fa-sync-alt"></i> Perbarui
                                </button>
                                <button type="button" class="cart-bulk-btn" onclick="deleteSelectedItems()">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </div>
                        </div>
                        
                        <div class="cart-items-wrapper">
                            <?php foreach ($items as $index => $item): ?>
                                <div class="cart-item">
                                    <div class="cart-item-checkbox">
                                        <input type="checkbox" name="selected_items[]" value="<?php echo htmlspecialchars($item['variant_key']); ?>" checked>
                                    </div>
                                    <img src="assets/images/products/<?php echo htmlspecialchars($item['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                         class="cart-item-image">
                                    <div class="cart-item-details">
                                        <div class="cart-item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                        <div class="cart-item-variant">Ukuran: <?php echo htmlspecialchars($item['size']); ?> | Warna: <?php echo htmlspecialchars($item['color']); ?></div>
                                        <div class="cart-item-stock">Stok: <?php echo $item['stock']; ?> tersedia</div>
                                        <div class="cart-item-price-row">
                                            <span class="cart-item-price">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></span>
                                            <span class="cart-item-original-price">Rp <?php echo number_format($item['price'] * 1.2, 0, ',', '.'); ?></span>
                                        </div>
                                    </div>
                                    <div class="cart-item-actions">
                                        <div class="cart-quantity-control">
                                            <button type="button" class="cart-quantity-btn" onclick="updateQuantity('<?php echo htmlspecialchars($item['variant_key']); ?>', -1)">-</button>
                                            <input type="number" 
                                                   name="quantity[<?php echo htmlspecialchars($item['variant_key']); ?>]" 
                                                   value="<?php echo $item['quantity']; ?>" 
                                                   min="1" 
                                                   max="<?php echo $item['stock']; ?>" 
                                                   class="cart-quantity-input" 
                                                   id="qty-<?php echo htmlspecialchars($item['variant_key']); ?>"
                                                   onchange="calculateSubtotal('<?php echo htmlspecialchars($item['variant_key']); ?>')">
                                            <button type="button" class="cart-quantity-btn" onclick="updateQuantity('<?php echo htmlspecialchars($item['variant_key']); ?>', 1)">+</button>
                                        </div>
                                        <div class="cart-item-subtotal" id="subtotal-<?php echo htmlspecialchars($item['variant_key']); ?>">
                                            Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>
                                        </div>
                                        <button type="submit" name="remove_item" class="cart-item-remove" 
                                                onclick="return confirm('Hapus produk ini dari keranjang?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                        <input type="hidden" name="variant_key" value="<?php echo htmlspecialchars($item['variant_key']); ?>">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
            
            <?php if (!empty($items)): ?>
            <div class="col-lg-4">
                <div class="cart-summary">
                    <h3 class="cart-summary-title">Ringkasan Belanja</h3>
                    
                    <div class="cart-summary-row">
                        <span>Total Harga (<?php echo count($items); ?> produk)</span>
                        <span id="total-price">Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
                    </div>
                    
                    <div class="cart-summary-row">
                        <span>Total Ongkos Kirim</span>
                        <span>Rp 25.000</span>
                    </div>
                    
                    <div class="cart-summary-total">
                        <span class="cart-summary-total-label">Total</span>
                        <span class="cart-summary-total-amount" id="grand-total">Rp <?php echo number_format($total + 25000, 0, ',', '.'); ?></span>
                    </div>
                    
                    <a href="checkout.php" class="cart-checkout-btn" style="display: block; text-align: center; text-decoration: none;">
                        <i class="fas fa-credit-card"></i> Checkout (<?php echo count($items); ?>)
                    </a>
                    
                    <button type="submit" form="cart-form" name="update_cart" class="cart-update-btn" style="width: 100%; margin-top: 10px;">
                        <i class="fas fa-sync-alt"></i> Update Keranjang
                    </button>
                    
                    <button type="submit" form="cart-form" name="clear_cart" class="cart-bulk-btn" 
                            onclick="return confirm('Apakah Anda yakin ingin mengosongkan keranjang belanja?')"
                            style="width: 100%;">
                        <i class="fas fa-trash"></i> Kosongkan Keranjang
                    </button>
                    
                    <div style="text-align: center; margin-top: 15px;">
                        <a href="katalog.php" style="color: var(--accent-color); text-decoration: none; font-size: 0.9rem;">
                            <i class="fas fa-arrow-left"></i> Lanjutkan Belanja
                        </a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function updateQuantity(productId, change) {
    const input = document.getElementById('qty-' + productId);
    const currentValue = parseInt(input.value);
    const maxValue = parseInt(input.max);
    const newValue = currentValue + change;
    
    if (newValue >= 1 && newValue <= maxValue) {
        input.value = newValue;
        calculateSubtotal(productId);
        updateGrandTotal();
    }
}

function calculateSubtotal(productId) {
    const input = document.getElementById('qty-' + productId);
    const subtotalElement = document.getElementById('subtotal-' + productId);
    
    // Get price from the item price display
    const priceElement = input.closest('.cart-item').querySelector('.cart-item-price');
    const priceText = priceElement.textContent.replace('Rp ', '').replace(/\./g, '');
    const price = parseInt(priceText);
    const quantity = parseInt(input.value);
    const subtotal = price * quantity;
    
    // Update subtotal display
    subtotalElement.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
    
    updateGrandTotal();
}

function updateGrandTotal() {
    let grandTotal = 0;
    const subtotals = document.querySelectorAll('.cart-item-subtotal');
    
    subtotals.forEach(subtotalElement => {
        const subtotalText = subtotalElement.textContent.replace('Rp ', '').replace(/\./g, '');
        grandTotal += parseInt(subtotalText);
    });
    
    // Update grand total display
    const grandTotalElement = document.getElementById('grand-total');
    const totalPriceElement = document.getElementById('total-price');
    
    if (grandTotalElement) {
        grandTotalElement.textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
    }
    if (totalPriceElement) {
        totalPriceElement.textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
    }
}

function updateSelectedItems() {
    document.getElementById('cart-form').submit();
}

function deleteSelectedItems() {
    if (confirm('Hapus produk yang dipilih dari keranjang?')) {
        // Implementation for bulk delete
        document.getElementById('cart-form').submit();
    }
}

// Select all functionality
document.getElementById('select-all').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('input[name="selected_items[]"]');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateGrandTotal();
});
</script>
</div>
</div>
</div>

<?php include 'includes/footer.php'; ?>
