<?php
require_once 'includes/config.php';

// Fetch products from database
try {
    $stmt = $db->query("SELECT * FROM products ORDER BY id ASC");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $products = [];
}

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FLYNIX - Katalog Produk</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="./css/main.css" rel="stylesheet">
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
                <li><a href="katalog.php" class="active">KATALOG</a></li>
                <li><a href="kontak.php">KONTAK</a></li>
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
                            <span class="cart-count" id="cartCount"><?php echo $cartCount; ?></span>
                        <?php endif; ?>
                    <?php endif; ?>
                </a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="user-menu">
                        <a href="profile.php" class="user-icon">
                            <i class="fas fa-user"></i>
                        </a>
                        <div class="user-dropdown">
                            <a href="profile.php">Profil Saya</a>
                            <a href="keranjang.php">Keranjang</a>
                            <a href="logout.php">Keluar</a>
                        </div>
                    </div>
                <?php else: ?>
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

<div class="catalog-container">
    <div class="catalog-header">
        <div class="container">
            <h1>KATALOG</h1>
            <div class="catalog-controls">
                <div class="filter-toggle">
                    <i class="fas fa-sliders-h"></i>
                    <span>FILTER</span>
                </div>
                <div class="sort-options">
                    <span>Urutkan</span>
                    <select id="sortProducts">
                        <option value="newest">Terbaru</option>
                        <option value="price_low">Harga Terendah</option>
                        <option value="price_high">Harga Tertinggi</option>
                        <option value="name_asc">Nama A-Z</option>
                        <option value="name_desc">Nama Z-A</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="catalog-content">
        <div class="container">
            <!-- Sidebar Filter -->
            <aside class="catalog-sidebar" id="filterSidebar">
                <div class="sidebar-header">
                    <h3>FILTER</h3>
                    <button class="close-sidebar" id="closeFilter">×</button>
                </div>
                
                <div class="filter-section">
                    <div class="filter-title">Kategori</div>
                    <div class="filter-options">
                        <label class="filter-option">
                            <input type="radio" name="category" value="all" checked>
                            <span class="checkmark"></span>
                            Semua Kategori
                        </label>
                        <label class="filter-option">
                            <input type="radio" name="category" value="running">
                            <span class="checkmark"></span>
                            Running
                        </label>
                        <label class="filter-option">
                            <input type="radio" name="category" value="trail">
                            <span class="checkmark"></span>
                            Trail
                        </label>
                        <label class="filter-option">
                            <input type="radio" name="category" value="casual">
                            <span class="checkmark"></span>
                            Casual
                        </label>
                    </div>
                </div>

                <div class="filter-section">
                    <div class="filter-title">Rentang Harga</div>
                    <div class="price-range">
                        <div class="price-inputs">
                            <input type="number" id="minPrice" placeholder="Min" value="0">
                            <span>-</span>
                            <input type="number" id="maxPrice" placeholder="Max" value="2000000">
                        </div>
                    </div>
                </div>

                <div class="filter-section">
                    <div class="filter-title">Ukuran</div>
                    <div class="size-options" id="sizeFilter">
                        <button class="size-option" data-size="36">36</button>
                        <button class="size-option" data-size="37">37</button>
                        <button class="size-option" data-size="38">38</button>
                        <button class="size-option" data-size="39">39</button>
                        <button class="size-option" data-size="40">40</button>
                        <button class="size-option" data-size="41">41</button>
                        <button class="size-option" data-size="42">42</button>
                        <button class="size-option" data-size="43">43</button>
                        <button class="size-option" data-size="44">44</button>
                        <button class="size-option" data-size="45">45</button>
                    </div>
                </div>

                <div class="filter-section">
                    <div class="filter-title">Warna</div>
                    <div class="color-options" id="colorFilter">
                        <button class="color-option" data-color="white" style="background: #fff; border: 1px solid #ddd;" title="Putih"></button>
                        <button class="color-option" data-color="black" style="background: #000;" title="Hitam"></button>
                        <button class="color-option" data-color="blue" style="background: #1E40AF;" title="Biru"></button>
                        <button class="color-option" data-color="yellow" style="background: #FCD34D;" title="Kuning"></button>
                    </div>
                </div>

                <div class="filter-actions">
                    <button class="btn-reset" id="resetFilters">Reset</button>
                    <button class="btn-apply" id="applyFilters">Terapkan</button>
                </div>

                <div class="filter-result-count">
                    <span id="productCount"><?php echo count($products); ?></span> produk ditemukan
                </div>
            </aside>

            <!-- Product Grid -->
            <div class="product-grid">
                <?php if (empty($products)): ?>
                    <div class="no-products">
                        <p>Tidak ada produk yang tersedia.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <?php
                        // Check if product image exists
                        $imagePath = 'assets/images/products/' . $product['image'];
                        if (!file_exists($imagePath) || empty($product['image'])) {
                            continue; // Skip products without images
                        }
                        
                        // Determine badge type based on product name
                        $badge = 'NEW';
                        if (stripos($product['name'], 'ZEBRA') !== false) {
                            $badge = 'LIMITED';
                        } elseif (stripos($product['name'], 'BLACK') !== false || stripos($product['name'], 'YELLOW') !== false) {
                            $badge = 'SALE';
                        }
                        
                        // Determine category
                        $category = 'running';
                        $categoryDisplay = 'RUNNING';
                        if (stripos($product['name'], 'TRAIL') !== false) {
                            $category = 'trail';
                            $categoryDisplay = 'TRAIL';
                        } elseif (stripos($product['name'], 'CLASSIC BLACK') !== false) {
                            $category = 'casual';
                            $categoryDisplay = 'CASUAL';
                        }
                        
                        // Determine color from product name
                        $color = 'black';
                        if (stripos($product['name'], 'WHITE') !== false) {
                            $color = 'white';
                        } elseif (stripos($product['name'], 'BLUE') !== false) {
                            $color = 'blue';
                        } elseif (stripos($product['name'], 'YELLOW') !== false) {
                            $color = 'yellow';
                        }
                        ?>
                        <div class="product-card" 
                             data-product-id="<?php echo $product['id']; ?>"
                             data-category="<?php echo $category; ?>"
                             data-price="<?php echo $product['price']; ?>"
                             data-color="<?php echo $color; ?>"
                             data-name="<?php echo htmlspecialchars(strtolower($product['name'])); ?>">
                            <div class="product-badge"><?php echo $badge; ?></div>
                            <div class="product-image">
                                <img src="assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <div class="product-actions">
                                    <button class="btn-wishlist"><i class="far fa-heart"></i></button>
                                    <button class="btn-quickview" data-id="<?php echo $product['id']; ?>">QUICK VIEW</button>
                                </div>
                            </div>
                            <div class="product-details">
                                <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="product-category"><?php echo $categoryDisplay; ?></p>
                                <div class="product-price">
                                    <span class="current-price">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Quick View Modal -->
<div id="quickViewModal" class="quickview-modal">
    <div class="quickview-content">
        <span class="quickview-close">&times;</span>
        <div class="quickview-container">
            <div class="quickview-gallery">
                <div class="quickview-main-image">
                    <img id="quickviewMainImage" src="" alt="Product Image">
                </div>
            </div>
            <div class="quickview-details">
                <input type="hidden" id="quickviewProductId" value="">
                <h1 class="quickview-title" id="quickviewTitle">Product Title</h1>
                <div class="quickview-price">Rp <span id="quickviewPrice">0</span></div>
                <div class="quickview-stock" id="quickviewStock">Stok: 0</div>
                
                <div class="quickview-section">
                    <h4>PILIH UKURAN</h4>
                    <div class="quickview-sizes" id="quickviewSizes">
                        <button class="quickview-size" data-size="36">36</button>
                        <button class="quickview-size" data-size="37">37</button>
                        <button class="quickview-size" data-size="38">38</button>
                        <button class="quickview-size" data-size="39">39</button>
                        <button class="quickview-size" data-size="40">40</button>
                        <button class="quickview-size" data-size="41">41</button>
                        <button class="quickview-size active" data-size="42">42</button>
                        <button class="quickview-size" data-size="43">43</button>
                        <button class="quickview-size" data-size="44">44</button>
                        <button class="quickview-size" data-size="45">45</button>
                    </div>
                </div>
                
                <div class="quickview-section">
                    <h4>PILIH WARNA</h4>
                    <div class="quickview-colors">
                        <div class="quickview-color active" style="background-color: #000;" data-color="Black"></div>
                        <div class="quickview-color" style="background-color: #1E40AF;" data-color="Blue"></div>
                        <div class="quickview-color" style="background-color: #FCD34D;" data-color="Yellow"></div>
                        <div class="quickview-color" style="background-color: #F3F4F6; border: 1px solid #ddd;" data-color="White"></div>
                    </div>
                </div>
                
                <div class="quickview-section">
                    <h4>JUMLAH</h4>
                    <div class="quickview-quantity">
                        <button class="qty-btn qty-minus">-</button>
                        <input type="number" id="quickviewQuantity" value="1" min="1" max="10">
                        <button class="qty-btn qty-plus">+</button>
                    </div>
                </div>
                
                <div class="quickview-actions">
                    <button class="quickview-buy" id="btnBuyNow">
                        <i class="fas fa-bolt"></i> BELI SEKARANG
                    </button>
                    <button class="quickview-cart" id="btnAddToCart">
                        <i class="fas fa-shopping-cart"></i>
                        <span>TAMBAH KE KERANJANG</span>
                    </button>
                </div>
                
                <div class="quickview-description">
                    <h3>DESKRIPSI</h3>
                    <p id="quickviewDescription">Deskripsi produk akan muncul di sini.</p>
                    <ul class="quickview-features" id="quickviewFeatures">
                        <!-- Features will be added by JavaScript -->
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Login Required Modal -->
<div id="loginModal" class="login-modal">
    <div class="login-modal-content">
        <span class="login-modal-close">&times;</span>
        <div class="login-modal-icon">
            <i class="fas fa-user-lock"></i>
        </div>
        <h2>Login Diperlukan</h2>
        <p>Silakan login terlebih dahulu untuk menambahkan produk ke keranjang.</p>
        <div class="login-modal-actions">
            <a href="login.php" class="btn-login">LOGIN</a>
            <a href="register.php" class="btn-register">DAFTAR</a>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div id="toast" class="toast">
    <div class="toast-content">
        <i class="fas fa-check-circle toast-icon"></i>
        <span class="toast-message">Produk berhasil ditambahkan ke keranjang!</span>
    </div>
</div>

<script>
// Variables
const modal = document.getElementById('quickViewModal');
const loginModal = document.getElementById('loginModal');
const toast = document.getElementById('toast');
const isLoggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;

let selectedSize = '42';
let selectedColor = 'Black';
let currentProductId = null;

// Quick View Modal Functionality
document.addEventListener('DOMContentLoaded', function() {
    const closeBtn = document.querySelector('.quickview-close');
    const loginCloseBtn = document.querySelector('.login-modal-close');
    const quickviewButtons = document.querySelectorAll('.btn-quickview');
    
    // Open quick view modal
    quickviewButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.id;
            openQuickView(productId);
        });
    });
    
    // Close modals
    closeBtn.addEventListener('click', closeQuickView);
    loginCloseBtn.addEventListener('click', closeLoginModal);
    
    window.addEventListener('click', function(event) {
        if (event.target === modal) closeQuickView();
        if (event.target === loginModal) closeLoginModal();
    });
    
    // Size selection
    document.querySelectorAll('.quickview-size').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.quickview-size').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            selectedSize = this.dataset.size;
        });
    });
    
    // Color selection
    document.querySelectorAll('.quickview-color').forEach(color => {
        color.addEventListener('click', function() {
            document.querySelectorAll('.quickview-color').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            selectedColor = this.dataset.color;
        });
    });
    
    // Quantity controls
    document.querySelector('.qty-minus').addEventListener('click', function() {
        const input = document.getElementById('quickviewQuantity');
        if (parseInt(input.value) > 1) {
            input.value = parseInt(input.value) - 1;
        }
    });
    
    document.querySelector('.qty-plus').addEventListener('click', function() {
        const input = document.getElementById('quickviewQuantity');
        if (parseInt(input.value) < 10) {
            input.value = parseInt(input.value) + 1;
        }
    });
    
    // Add to cart button
    document.getElementById('btnAddToCart').addEventListener('click', function() {
        addToCart(false);
    });
    
    // Buy now button
    document.getElementById('btnBuyNow').addEventListener('click', function() {
        addToCart(true);
    });
});

// Open Quick View
function openQuickView(productId) {
    currentProductId = productId;
    
    // Fetch product details
    fetch('ajax/get_product.php?id=' + productId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const product = data.product;
                
                document.getElementById('quickviewProductId').value = product.id;
                document.getElementById('quickviewTitle').textContent = product.name;
                document.getElementById('quickviewPrice').textContent = product.price_formatted;
                document.getElementById('quickviewStock').textContent = 'Stok: ' + product.stock + ' tersedia';
                document.getElementById('quickviewDescription').textContent = product.description;
                document.getElementById('quickviewMainImage').src = 'assets/images/products/' + product.image;
                
                // Update features
                const featuresContainer = document.getElementById('quickviewFeatures');
                featuresContainer.innerHTML = product.features.map(f => `<li>${f}</li>`).join('');
                
                // Show modal
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            } else {
                showToast(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Gagal memuat data produk', 'error');
        });
}

// Close Quick View
function closeQuickView() {
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Close Login Modal
function closeLoginModal() {
    loginModal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Add to Cart
function addToCart(buyNow) {
    if (!isLoggedIn) {
        // Show login modal
        closeQuickView();
        loginModal.style.display = 'block';
        document.body.style.overflow = 'hidden';
        return;
    }
    
    const productId = document.getElementById('quickviewProductId').value;
    const quantity = document.getElementById('quickviewQuantity').value;
    
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);
    formData.append('size', selectedSize);
    formData.append('color', selectedColor);
    
    fetch('ajax/add_to_cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update cart count in header
            updateCartCount(data.cart_count);
            
            // Close modal
            closeQuickView();
            
            // Show success toast
            showToast(data.message, 'success');
            
            // If buy now, redirect to cart
            if (buyNow) {
                setTimeout(() => {
                    window.location.href = 'keranjang.php';
                }, 500);
            }
        } else if (data.require_login) {
            closeQuickView();
            loginModal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        } else {
            showToast(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Terjadi kesalahan', 'error');
    });
}

// Update cart count in header
function updateCartCount(count) {
    let cartCountEl = document.getElementById('cartCount');
    if (!cartCountEl) {
        const cartIcon = document.querySelector('.cart-icon');
        cartCountEl = document.createElement('span');
        cartCountEl.className = 'cart-count';
        cartCountEl.id = 'cartCount';
        cartIcon.appendChild(cartCountEl);
    }
    cartCountEl.textContent = count;
    cartCountEl.style.display = count > 0 ? 'flex' : 'none';
}

// Show toast notification
function showToast(message, type = 'success') {
    const toastIcon = toast.querySelector('.toast-icon');
    const toastMessage = toast.querySelector('.toast-message');
    
    toastMessage.textContent = message;
    
    if (type === 'success') {
        toastIcon.className = 'fas fa-check-circle toast-icon';
        toast.className = 'toast toast-success';
    } else {
        toastIcon.className = 'fas fa-exclamation-circle toast-icon';
        toast.className = 'toast toast-error';
    }
    
    toast.classList.add('show');
    
    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

// ==================== FILTER & SORT FUNCTIONALITY ====================

// Filter state
let activeFilters = {
    category: 'all',
    minPrice: 0,
    maxPrice: 2000000,
    sizes: [],
    colors: []
};

// Get all product cards
const productCards = document.querySelectorAll('.product-card');

// Filter toggle for mobile
document.querySelector('.filter-toggle').addEventListener('click', function() {
    document.getElementById('filterSidebar').classList.toggle('active');
});

document.getElementById('closeFilter').addEventListener('click', function() {
    document.getElementById('filterSidebar').classList.remove('active');
});

// Category filter
document.querySelectorAll('input[name="category"]').forEach(radio => {
    radio.addEventListener('change', function() {
        activeFilters.category = this.value;
    });
});

// Price filter inputs
document.getElementById('minPrice').addEventListener('change', function() {
    activeFilters.minPrice = parseInt(this.value) || 0;
});

document.getElementById('maxPrice').addEventListener('change', function() {
    activeFilters.maxPrice = parseInt(this.value) || 2000000;
});

// Size filter
document.querySelectorAll('#sizeFilter .size-option').forEach(btn => {
    btn.addEventListener('click', function() {
        this.classList.toggle('active');
        const size = this.dataset.size;
        if (this.classList.contains('active')) {
            if (!activeFilters.sizes.includes(size)) {
                activeFilters.sizes.push(size);
            }
        } else {
            activeFilters.sizes = activeFilters.sizes.filter(s => s !== size);
        }
    });
});

// Color filter
document.querySelectorAll('#colorFilter .color-option').forEach(btn => {
    btn.addEventListener('click', function() {
        this.classList.toggle('active');
        const color = this.dataset.color;
        if (this.classList.contains('active')) {
            if (!activeFilters.colors.includes(color)) {
                activeFilters.colors.push(color);
            }
        } else {
            activeFilters.colors = activeFilters.colors.filter(c => c !== color);
        }
    });
});

// Apply filters
document.getElementById('applyFilters').addEventListener('click', function() {
    applyFilters();
    document.getElementById('filterSidebar').classList.remove('active');
});

// Reset filters
document.getElementById('resetFilters').addEventListener('click', function() {
    // Reset state
    activeFilters = {
        category: 'all',
        minPrice: 0,
        maxPrice: 2000000,
        sizes: [],
        colors: []
    };
    
    // Reset UI
    document.querySelector('input[name="category"][value="all"]').checked = true;
    document.getElementById('minPrice').value = 0;
    document.getElementById('maxPrice').value = 2000000;
    document.getElementById('priceSlider').value = 2000000;
    document.querySelectorAll('.size-option.active').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.color-option.active').forEach(btn => btn.classList.remove('active'));
    
    // Show all products
    productCards.forEach(card => {
        card.classList.remove('hidden');
    });
    
    updateProductCount();
});

// Apply filters function
function applyFilters() {
    let visibleCount = 0;
    
    productCards.forEach(card => {
        const category = card.dataset.category;
        const price = parseInt(card.dataset.price);
        const color = card.dataset.color;
        
        let show = true;
        
        // Category filter
        if (activeFilters.category !== 'all' && category !== activeFilters.category) {
            show = false;
        }
        
        // Price filter
        if (price < activeFilters.minPrice || price > activeFilters.maxPrice) {
            show = false;
        }
        
        // Color filter (if any selected)
        if (activeFilters.colors.length > 0 && !activeFilters.colors.includes(color)) {
            show = false;
        }
        
        // Size filter is visual only since all products have all sizes
        
        if (show) {
            card.classList.remove('hidden');
            visibleCount++;
        } else {
            card.classList.add('hidden');
        }
    });
    
    document.getElementById('productCount').textContent = visibleCount;
    showToast(`${visibleCount} produk ditemukan`, 'success');
}

function updateProductCount() {
    let count = 0;
    productCards.forEach(card => {
        if (!card.classList.contains('hidden')) count++;
    });
    document.getElementById('productCount').textContent = count;
}

// Sort functionality
document.getElementById('sortProducts').addEventListener('change', function() {
    const sortBy = this.value;
    const grid = document.querySelector('.product-grid');
    const cards = Array.from(productCards);
    
    cards.sort((a, b) => {
        switch(sortBy) {
            case 'price_low':
                return parseInt(a.dataset.price) - parseInt(b.dataset.price);
            case 'price_high':
                return parseInt(b.dataset.price) - parseInt(a.dataset.price);
            case 'name_asc':
                return a.dataset.name.localeCompare(b.dataset.name);
            case 'name_desc':
                return b.dataset.name.localeCompare(a.dataset.name);
            default:
                return 0;
        }
    });
    
    cards.forEach(card => grid.appendChild(card));
    showToast('Produk berhasil diurutkan', 'success');
});
</script>

<style>
/* Quick View Modal Styles */
.quickview-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7);
    z-index: 1000;
    overflow-y: auto;
    padding: 20px 0;
}

.quickview-content {
    position: relative;
    background-color: #fff;
    margin: 40px auto;
    max-width: 1000px;
    width: 90%;
    border-radius: 8px;
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
    overflow: hidden;
}

.quickview-close {
    position: absolute;
    top: 15px;
    right: 20px;
    font-size: 30px;
    color: #666;
    cursor: pointer;
    z-index: 10;
    background: rgba(255, 255, 255, 0.8);
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.quickview-close:hover {
    color: #000;
    background: rgba(255, 255, 255, 1);
}

.quickview-container {
    display: flex;
    flex-wrap: wrap;
}

.quickview-gallery {
    flex: 1;
    min-width: 300px;
    padding: 30px;
    background: #f9f9f9;
}

.quickview-main-image {
    text-align: center;
}

.quickview-main-image img {
    max-width: 100%;
    height: auto;
    max-height: 400px;
    object-fit: contain;
}

.quickview-details {
    flex: 1;
    min-width: 300px;
    padding: 30px;
}

.quickview-title {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 28px;
    margin: 0 0 10px;
    color: #000;
    letter-spacing: 1px;
}

.quickview-price {
    font-size: 24px;
    font-weight: 600;
    color: #e63946;
    margin-bottom: 10px;
}

.quickview-stock {
    font-size: 14px;
    color: #28a745;
    margin-bottom: 20px;
}

.quickview-section {
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.quickview-section h4 {
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin: 0 0 12px;
    color: #666;
}

.quickview-sizes {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.quickview-size {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #ddd;
    background: #fff;
    cursor: pointer;
    font-size: 14px;
    transition: all 0.3s ease;
}

.quickview-size:hover,
.quickview-size.active {
    background: #000;
    color: #fff;
    border-color: #000;
}

.quickview-colors {
    display: flex;
    gap: 12px;
}

.quickview-color {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    cursor: pointer;
    position: relative;
    transition: transform 0.3s ease;
}

.quickview-color:after {
    content: '';
    position: absolute;
    top: -4px;
    left: -4px;
    right: -4px;
    bottom: -4px;
    border: 2px solid transparent;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.quickview-color.active:after {
    border-color: #000;
}

.quickview-quantity {
    display: flex;
    align-items: center;
    gap: 10px;
}

.qty-btn {
    width: 36px;
    height: 36px;
    border: 1px solid #ddd;
    background: #fff;
    font-size: 18px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
}

.qty-btn:hover {
    background: #000;
    color: #fff;
    border-color: #000;
}

.quickview-quantity input {
    width: 60px;
    height: 36px;
    text-align: center;
    border: 1px solid #ddd;
    font-size: 16px;
}

.quickview-actions {
    display: flex;
    gap: 15px;
    margin: 25px 0;
}

.quickview-buy {
    flex: 1;
    height: 48px;
    background-color: #e63946;
    color: white;
    border: none;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.quickview-buy:hover {
    background-color: #c1121f;
}

.quickview-cart {
    flex: 1;
    height: 48px;
    background-color: #000;
    color: white;
    border: none;
    border-radius: 4px;
    font-size: 13px; /* Reduced from 14px */
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px; /* Reduced from 1px */
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px; /* Reduced from 8px */
    transition: all 0.3s ease;
    white-space: nowrap; /* Prevent wrapping */
    overflow: hidden;
    text-overflow: ellipsis;
    padding: 0 10px; /* Ensure padding */
}

.quickview-cart:hover {
    background-color: #333;
}

@media (max-width: 480px) {
    .quickview-actions {
        flex-direction: column;
    }
    .quickview-cart, .quickview-buy {
        width: 100%;
    }
}

.quickview-description {
    margin-top: 20px;
}

.quickview-description h3 {
    font-size: 16px;
    margin: 0 0 10px;
    color: #000;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.quickview-description p {
    color: #666;
    line-height: 1.6;
    margin-bottom: 10px;
    font-size: 14px;
}

.quickview-features {
    list-style: none;
    padding: 0;
    margin: 0;
}

.quickview-features li {
    position: relative;
    padding-left: 20px;
    margin-bottom: 6px;
    color: #666;
    font-size: 13px;
}

.quickview-features li:before {
    content: '✓';
    position: absolute;
    left: 0;
    color: #28a745;
}

/* Login Modal */
.login-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7);
    z-index: 1001;
    overflow-y: auto;
}

.login-modal-content {
    background: #fff;
    max-width: 400px;
    margin: 100px auto;
    padding: 40px;
    border-radius: 8px;
    text-align: center;
    position: relative;
}

.login-modal-close {
    position: absolute;
    top: 15px;
    right: 20px;
    font-size: 24px;
    cursor: pointer;
    color: #666;
}

.login-modal-icon {
    font-size: 60px;
    color: #e63946;
    margin-bottom: 20px;
}

.login-modal-content h2 {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 28px;
    margin-bottom: 10px;
}

.login-modal-content p {
    color: #666;
    margin-bottom: 25px;
}

.login-modal-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
}

.btn-login {
    padding: 12px 30px;
    background: #000;
    color: #fff;
    text-decoration: none;
    border-radius: 4px;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-login:hover {
    background: #333;
}

.btn-register {
    padding: 12px 30px;
    background: #fff;
    color: #000;
    text-decoration: none;
    border-radius: 4px;
    font-weight: 600;
    border: 1px solid #000;
    transition: all 0.3s;
}

.btn-register:hover {
    background: #f5f5f5;
}

/* Toast Notification */
.toast {
    position: fixed;
    top: 100px;
    right: 20px;
    background: #fff;
    padding: 15px 25px;
    border-radius: 8px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    z-index: 1002;
    transform: translateX(400px);
    transition: transform 0.3s ease;
}

.toast.show {
    transform: translateX(0);
}

.toast-content {
    display: flex;
    align-items: center;
    gap: 12px;
}

.toast-success .toast-icon {
    color: #28a745;
    font-size: 20px;
}

.toast-error .toast-icon {
    color: #e63946;
    font-size: 20px;
}

.toast-message {
    font-size: 14px;
    color: #333;
}

/* Catalog Styles */
.catalog-container {
    padding-top: 80px;
}

.catalog-header {
    background-color: #fff;
    padding: 30px 0 20px;
    border-bottom: 1px solid #eee;
}

.catalog-header h1 {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 2.5rem;
    color: #000;
    margin: 0 0 20px;
    text-align: center;
    letter-spacing: 2px;
}

.catalog-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

.filter-toggle {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    padding: 8px 15px;
    background: #000;
    color: white;
    border-radius: 4px;
}

.sort-options {
    display: flex;
    align-items: center;
    gap: 10px;
}

.sort-options select {
    padding: 8px 15px;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.catalog-content {
    padding: 30px 15px;
}

.catalog-content .container {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    gap: 30px;
}

.catalog-sidebar {
    width: 250px;
    flex-shrink: 0;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    height: fit-content;
}

.product-grid {
    flex: 1;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 20px;
    align-content: start;
}

.product-card {
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    position: relative;
}

.product-card.hidden {
    display: none !important;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.product-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: #e63946;
    color: #fff;
    padding: 4px 10px;
    font-size: 11px;
    font-weight: 600;
    border-radius: 3px;
    z-index: 2;
}

.product-image {
    position: relative;
    padding: 15px;
    background: #f9f9f9;
    text-align: center;
}

.product-image img {
    max-width: 100%;
    height: 140px;
    object-fit: contain;
}

.product-actions {
    position: absolute;
    bottom: 15px;
    left: 0;
    right: 0;
    display: flex;
    justify-content: center;
    gap: 10px;
    opacity: 0;
    transition: all 0.3s ease;
}

.product-card:hover .product-actions {
    opacity: 1;
}

.btn-wishlist {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: none;
    background: #fff;
    cursor: pointer;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.btn-quickview {
    padding: 10px 20px;
    border: none;
    background: #000;
    color: #fff;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    border-radius: 4px;
}

.product-details {
    padding: 12px;
}

.product-name {
    font-size: 13px;
    font-weight: 600;
    margin: 0 0 4px;
}

.product-category {
    font-size: 11px;
    color: #999;
    margin: 0 0 6px;
}

.current-price {
    font-size: 14px;
    font-weight: 700;
    color: #e63946;
}

/* Filter Styles */
.filter-section {
    margin-bottom: 25px;
}

.filter-title {
    font-weight: 600;
    margin-bottom: 15px;
    font-size: 14px;
}

.filter-option {
    display: block;
    margin-bottom: 10px;
    cursor: pointer;
    font-size: 14px;
}

.size-options {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.size-option {
    width: 36px;
    height: 36px;
    border: 1px solid #ddd;
    background: #fff;
    cursor: pointer;
    font-size: 13px;
}

.size-option:hover,
.size-option.active {
    background: #000;
    color: #fff;
    border-color: #000;
}

.filter-actions {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.btn-reset,
.btn-apply {
    flex: 1;
    padding: 12px;
    border: none;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    border-radius: 6px;
    transition: all 0.3s;
}

.btn-reset {
    background: #f5f5f5;
}

.btn-reset:hover {
    background: #e0e0e0;
}

.btn-apply {
    background: #000;
    color: #fff;
}

.btn-apply:hover {
    background: #333;
}

/* Price Range */
.price-range {
    padding: 5px 0;
}

.price-inputs {
    display: flex;
    align-items: center;
    gap: 8px;
}

.price-inputs input {
    width: 80px;
    padding: 8px 6px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 12px;
    text-align: center;
}

.price-inputs input:focus {
    outline: none;
    border-color: #000;
}

.price-inputs span {
    color: #999;
    font-size: 14px;
}

#priceSlider {
    width: 100%;
    height: 6px;
    border-radius: 3px;
    -webkit-appearance: none;
    background: linear-gradient(to right, #000 0%, #000 100%);
    background-color: #ddd;
    outline: none;
}

#priceSlider::-webkit-slider-thumb {
    -webkit-appearance: none;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #000;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

.price-labels {
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    color: #999;
    margin-top: 8px;
}

/* Color Options */
.color-options {
    display: flex;
    gap: 10px;
    padding: 10px 0;
}

.color-option {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    cursor: pointer;
    position: relative;
    transition: transform 0.3s;
    border: 2px solid transparent;
}

.color-option:hover {
    transform: scale(1.1);
}

.color-option.active {
    border-color: #000;
    box-shadow: 0 0 0 2px #fff, 0 0 0 4px #000;
}

/* Filter Result Count */
.filter-result-count {
    text-align: center;
    padding: 15px 0;
    font-size: 13px;
    color: #666;
    border-top: 1px solid #eee;
    margin-top: 20px;
}

.filter-result-count span {
    font-weight: 700;
    color: #000;
}

/* Filter Section Title */
.filter-section {
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #f0f0f0;
}

.filter-title {
    font-weight: 600;
    margin-bottom: 12px;
    font-size: 14px;
    color: #333;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.filter-option {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
    cursor: pointer;
    font-size: 14px;
    color: #555;
    transition: color 0.3s;
}

.filter-option:hover {
    color: #000;
}

.filter-option input[type="radio"] {
    width: 16px;
    height: 16px;
    accent-color: #000;
}

/* Sidebar Header */
.sidebar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #000;
}

.sidebar-header h3 {
    margin: 0;
    font-family: 'Bebas Neue', sans-serif;
    font-size: 1.3rem;
    letter-spacing: 1px;
}

.close-sidebar {
    display: none;
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
    color: #666;
}

/* Mobile Sidebar */
@media (max-width: 992px) {
    .catalog-sidebar {
        position: fixed;
        top: 0;
        left: -100%;
        width: 300px;
        height: 100vh;
        z-index: 1000;
        transition: left 0.3s ease;
        overflow-y: auto;
        border-radius: 0;
    }
    
    .catalog-sidebar.active {
        left: 0;
    }
    
    .close-sidebar {
        display: block;
    }
}

/* Responsive */
@media (max-width: 768px) {
    .quickview-container {
        flex-direction: column;
    }
    
    .quickview-actions {
        flex-direction: column;
    }
    
    .catalog-content .container {
        flex-direction: column;
    }
    
    .catalog-sidebar {
        width: 100%;
    }
    
    .catalog-controls {
        flex-direction: column;
        gap: 15px;
    }
    
    .sort-options {
        width: 100%;
    }
    
    .sort-options select {
        width: 100%;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
