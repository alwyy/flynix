<?php
require_once 'includes/config.php';
require_once 'includes/Cart.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit();
}

// Initialize cart - $db is already provided by config.php as PDO connection
$cart = new Cart($db);
$message = '';
$error = '';

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    $size = isset($_POST['size']) ? $_POST['size'] : '42';
    $color = isset($_POST['color']) ? $_POST['color'] : 'default';
    
    // Validate product exists
    $stmt = $db->prepare("SELECT * FROM products WHERE id = ? AND stock >= ?");
    $stmt->execute([$product_id, $quantity]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$product) {
        $error = "Produk tidak tersedia atau stok tidak mencukupi.";
    } else {
        // Add to cart
        $result = $cart->addItem($product_id, $quantity, $size, $color);
        
        if ($result['success']) {
            $message = $result['message'];
            // Redirect to cart or show success
            if (isset($_POST['redirect_to_cart']) && $_POST['redirect_to_cart'] === 'true') {
                header('Location: keranjang.php?success=added');
                exit();
            }
        } else {
            $error = $result['message'];
        }
    }
}

// Get product details if product_id is provided
$product = null;
if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];
    $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
}

$pageTitle = 'Tambah ke Keranjang';
include 'includes/header.php';
?>

<div class="main-content">
<div class="cart-container">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h1 class="cart-header">Tambah ke Keranjang</h1>
                
                <?php if (!empty($message)): ?>
                    <div class="cart-alert cart-alert-info">
                        <i class="fas fa-check-circle"></i>
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($error)): ?>
                    <div class="cart-alert" style="background: #ffebee; color: #c62828; border-left: 4px solid #c62828;">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($product): ?>
                    <form method="post" action="add_to_cart.php" class="cart-add-form">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        
                        <div class="cart-items-wrapper">
                            <div class="cart-item">
                                <div class="cart-item-checkbox">
                                    <input type="checkbox" checked disabled>
                                </div>
                                <img src="assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     class="cart-item-image">
                                <div class="cart-item-details">
                                    <div class="cart-item-name"><?php echo htmlspecialchars($product['name']); ?></div>
                                    <div class="cart-item-stock">Stok: <?php echo $product['stock']; ?> tersedia</div>
                                    <div class="cart-item-price-row">
                                        <span class="cart-item-price">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></span>
                                    </div>
                                </div>
                                <div class="cart-item-actions">
                                    <div class="cart-quantity-control">
                                        <button type="button" class="cart-quantity-btn" onclick="updateQuantity(-1)">-</button>
                                        <input type="number" 
                                               name="quantity" 
                                               value="1" 
                                               min="1" 
                                               max="<?php echo $product['stock']; ?>" 
                                               class="cart-quantity-input" 
                                               id="quantity-input">
                                        <button type="button" class="cart-quantity-btn" onclick="updateQuantity(1)">+</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Size and Color Selection -->
                        <div class="cart-options">
                            <div class="cart-option-group">
                                <label class="cart-option-label">Pilih Ukuran:</label>
                                <div class="size-options">
                                    <?php 
                                    $sizes = ['36', '37', '38', '39', '40', '41', '42', '43', '44', '45'];
                                    foreach ($sizes as $size_option): 
                                    ?>
                                        <button type="button" class="size-option" onclick="selectSize(this, '<?php echo $size_option; ?>')">
                                            <?php echo $size_option; ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                                <input type="hidden" name="size" id="selected-size" value="42">
                            </div>
                            
                            <div class="cart-option-group">
                                <label class="cart-option-label">Pilih Warna:</label>
                                <div class="color-options">
                                    <button type="button" class="color-option active" style="background-color: #000;" onclick="selectColor(this, 'default')"></button>
                                    <button type="button" class="color-option" style="background-color: #fff; border: 1px solid #ddd;" onclick="selectColor(this, 'white')"></button>
                                    <button type="button" class="color-option" style="background-color: #E63946;" onclick="selectColor(this, 'red')"></button>
                                    <button type="button" class="color-option" style="background-color: #457B9D;" onclick="selectColor(this, 'blue')"></button>
                                </div>
                                <input type="hidden" name="color" id="selected-color" value="default">
                            </div>
                        </div>
                        
                        <div class="cart-actions">
                            <a href="katalog.php" class="cart-btn">
                                <i class="fas fa-arrow-left"></i>
                                Kembali ke Katalog
                            </a>
                            <div>
                                <button type="submit" name="add_to_cart" class="cart-btn cart-btn-primary">
                                    <i class="fas fa-shopping-cart"></i>
                                    Tambah ke Keranjang
                                </button>
                                <button type="submit" name="add_to_cart" value="redirect" class="cart-btn cart-btn-primary">
                                    <i class="fas fa-credit-card"></i>
                                    Beli Sekarang
                                </button>
                            </div>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="cart-empty">
                        <div class="cart-empty-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <h3>Produk Tidak Ditemukan</h3>
                        <p>Produk yang Anda cari tidak tersedia.</p>
                        <a href="katalog.php" class="cart-btn">Lihat Katalog</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</div>

<script>
function updateQuantity(change) {
    const input = document.getElementById('quantity-input');
    const currentValue = parseInt(input.value);
    const maxValue = parseInt(input.max);
    const newValue = currentValue + change;
    
    if (newValue >= 1 && newValue <= maxValue) {
        input.value = newValue;
    }
}

function selectSize(button, size) {
    // Remove active class from all size buttons
    document.querySelectorAll('.size-option').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Add active class to selected button
    button.classList.add('active');
    
    // Update hidden input
    document.getElementById('selected-size').value = size;
}

function selectColor(button, color) {
    // Remove active class from all color buttons
    document.querySelectorAll('.color-option').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Add active class to selected button
    button.classList.add('active');
    
    // Update hidden input
    document.getElementById('selected-color').value = color;
}

// Initialize default selections
document.addEventListener('DOMContentLoaded', function() {
    // Select default size
    const defaultSizeButton = document.querySelector('.size-option:nth-child(7)'); // Size 42
    if (defaultSizeButton) {
        selectSize(defaultSizeButton, '42');
    }
});
</script>

<style>
.cart-add-form {
    margin-top: 20px;
}

.cart-options {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
}

.cart-option-group {
    margin-bottom: 20px;
}

.cart-option-label {
    display: block;
    font-family: 'Bebas Neue', sans-serif;
    font-size: 1.1rem;
    color: #000;
    margin-bottom: 10px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.size-options {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.size-option {
    padding: 10px 15px;
    border: 2px solid #e0e0e0;
    background: #fff;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-family: 'Roboto', sans-serif;
    font-weight: 500;
}

.size-option:hover {
    border-color: var(--accent-color);
}

.size-option.active {
    border-color: var(--accent-color);
    background: var(--accent-color);
    color: #fff;
}

.color-options {
    display: flex;
    gap: 10px;
}

.color-option {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 3px solid transparent;
    cursor: pointer;
    transition: all 0.3s ease;
}

.color-option:hover {
    transform: scale(1.1);
}

.color-option.active {
    border-color: var(--accent-color);
    box-shadow: 0 0 0 2px #fff, 0 0 0 4px var(--accent-color);
}
</style>

<?php include 'includes/footer.php'; ?>
