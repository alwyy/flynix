<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FLYNIX - Run Beyond Your Limit</title>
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
                <li><a href="index.php" class="active">BERANDA</a></li>
                <li><a href="tentang.php">TENTANG</a></li>
                <li><a href="#">FLYNIX</a></li>
                <li><a href="katalog.php">KATALOG</a></li>
                <li><a href="kontak.php">KONTAK</a></li>
            </ul>
            <div class="nav-actions">
                <a href="keranjang.php" class="cart-icon">
                    <i class="fas fa-shopping-bag"></i>
                    <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
                        <span class="cart-count"><?php echo array_sum(array_column($_SESSION['cart'], 'qty')); ?></span>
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

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>RUN BEYOND<br>YOUR LIMIT</h1>
                <p>Sepatu lari dengan desain aerodinamis dan bantalan empuk untuk performa maksimal di setiap langkah.</p>
                <a href="katalog.php" class="btn">VIEW KATALOG</a>
                <div class="social-icons">
                    <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
                <div class="shoe-preview">
                    <div class="preview-item active">
                        <img src="assets/images/shoess.png" alt="FLYNIX Runner Pro">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Rebound Foam Section -->
    <section class="feature-section" id="rebound-foam">
        <div class="container">
            <div class="feature-content">
                <h2 class="section-title">Rebound Foam+ Midsole</h2>
                <p class="section-description">Memberikan daya pantul tinggi yang membuat setiap langkah lebih ringan dan efisien. Teknologi ini membantu mengurangi tekanan pada kaki sehingga tetap stabil di lintasan panjang.</p>
            </div>
            <div class="feature-image">
                <img src="assets/images/midsole.png" alt="Rebound Foam Technology">
            </div>
        </div>
    </section>

    <!-- Hybrid Grip Section -->
    <section class="feature-section" id="hybrid-grip">
        <div class="container">
            <div class="feature-content">
                <h2 class="section-title">Hybrid Grip Rubber Outsole</h2>
                <p class="section-description">Dirancang dengan pola traksi multidireksional untuk menjaga pijakan tetap kuat di berbagai medan. Material karetnya memberikan stabilitas tinggi, baik di permukaan licin maupun berbatu.</p>
            </div>
            <div class="feature-image">
                <img src="assets/images/outsole.png" alt="Hybrid Grip Technology">
            </div>
        </div>
    </section>


    <!-- Testimonials -->
    <section class="testimonials" id="testimonials">
        <div class="container">
            <h2 class="section-title">Testimonial</h2>
            <p class="section-subtitle">Apa kata mereka tentang FLYNIX</p>
            <div class="testimonial-grid">
                <div class="testimonial-card">
                    <div class="rating">
                        <span class="stars">★★★★★</span>
                        <span class="score">5.0</span>
                    </div>
                    <p class="testimonial-text">"Sepatu yang sangat nyaman untuk lari jarak jauh. Solnya empuk dan ringan."</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">A</div>
                        <div class="author-info">
                            <div class="author-name">Aulia</div>
                            <div class="author-location">Medan</div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="rating">
                        <span class="stars">★★★★★</span>
                        <span class="score">5.0</span>
                    </div>
                    <p class="testimonial-text">"Desainnya keren dan sangat ringan. Cocok untuk olahraga sehari-hari."</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">M</div>
                        <div class="author-info">
                            <div class="author-name">Mendoza</div>
                            <div class="author-location">Jakarta</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="newsletter" id="contact">
        <div class="container">
            <div class="newsletter-content">
                <h2>Gabung menjadi bagian dari FLYNIX sekarang !!!</h2>
                <p>Segera bergabung dengan member kami yang lain</p>
                <p class="newsletter-text">Become a FLYNIX member for exclusive discounts, early access to new styles, and personalized recommendations. Sign up today to step up your shoe game!</p>
                <form class="newsletter-form">
                    <input type="email" placeholder="Enter your email" required>
                    <button type="submit" class="btn">Subscribe</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-about">
                    <h3>FLYNIX</h3>
                    <p>FLYNIX adalah sepatu lari berperforma tinggi dengan desain ringan, grip kuat, dan bantalan responsif untuk mendukung kenyamanan serta kecepatan di berbagai medan.</p>
                    <div class="contact-info">
                        <p><i class="fas fa-phone"></i> 0812-3621-6362</p>
                        <p><i class="fas fa-envelope"></i> kontak@flyynixfootwear.id</p>
                        <p><i class="fas fa-map-marker-alt"></i> FLYNIX Headquarters, JKT</p>
                    </div>
                </div>
                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="#">Tentang</a></li>
                        <li><a href="#">Katalog</a></li>
                        <li><a href="#">Sale</a></li>
                        <li><a href="#">Preview</a></li>
                        <li><a href="#">Karir</a></li>
                        <li><a href="#">Blog</a></li>
                    </ul>
                </div>
                <div class="footer-newsletter">
                    <h4>Newsletter</h4>
                    <p>Get information and updates on FLYNIX by entering your email.</p>
                    <form class="footer-newsletter-form">
                        <input type="email" placeholder="Enter your email" required>
                        <button type="submit" class="btn">Subscribe</button>
                    </form>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 FLYNIX Footwear. All rights reserved.</p>
                <div class="legal-links">
                    <a href="#">Terms</a>
                    <a href="#">Privacy</a>
                    <a href="#">Cookies</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>