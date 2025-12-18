<?php
// Include config for session and database
require_once 'includes/config.php';

// Set page title
$page_title = 'Tentang Kami - FLYNIX';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="./css/main.css" rel="stylesheet">
    <style>
        .about-hero {
            padding: 100px 0;
            background-color: #f9f9f9;
            text-align: center;
        }
        
        .about-hero h1 {
            font-size: 3.5rem;
            margin-bottom: 30px;
            color: #000;
        }
        
        .about-content {
            max-width: 800px;
            margin: 0 auto 60px;
            font-size: 1.1rem;
            line-height: 1.8;
            color: #333;
        }
        
        .team-section {
            padding: 80px 0;
            background-color: #fff;
            text-align: center;
        }
        
        .team-title {
            font-size: 2.5rem;
            margin-bottom: 60px;
            color: #000;
        }
        
        .team-container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: 40px;
            margin-bottom: 60px;
        }
        
        .team-arrow {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 150px;
            height: 150px;
            background-color: #e63946;
            color: white;
            font-size: 1.2rem;
            text-transform: uppercase;
            cursor: pointer;
        }
        
        .team-arrow i {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .team-member {
            max-width: 400px;
            text-align: left;
        }
        
        .team-member h3 {
            font-size: 1.8rem;
            margin-bottom: 20px;
            color: #000;
        }
        
        .team-member p {
            font-size: 1rem;
            line-height: 1.6;
            color: #333;
        }
    </style>
</head>
<body>
    <main>
            <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">
                <img src="assets/images/logo.png" alt="FLYNIX" class="logo-img">
            </a>
            <ul class="nav-links">
                <li><a href="index.php">BERANDA</a></li>
                <li><a href="tentang.php" class="active">TENTANG</a></li>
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

    <!-- About Hero Section -->
    <section class="about-hero">
        <div class="container">
            <h1>FLYNNIX FOOTWEAR</h1>
            <div class="about-content">
                <p>Didirikan pada tahun 2025, FLYNIX telah menjadi produsen terkemuka di industri alas kaki selama lebih dari tiga dekade. Komitmen kami terhadap kualitas dan inovasi mendorong kami untuk menciptakan sepatu luar biasa yang memadukan kenyamanan dengan gaya. Di FLYNIX, kami bangga dengan ketelitian pengerjaan dan dedikasi kami dalam menciptakan alas kaki yang memenuhi standar tertinggi. Dengan sejarah yang kaya dan semangat untuk mencapai keunggulan, kami terus menetapkan standar kualitas di setiap sepatu yang kami produksi.</p>
            </div>
            <img src="assets/images/flynixtema.png" alt="FLYNIX Team" style="max-width: 100%; height: auto;">
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <h2 class="team-title">TEAM KAMI</h2>
            <div class="team-container">
                <div class="team-arrow">
                    <i class="fas fa-chevron-left"></i>
                    <span>Marketing</span>
                </div>
                <div class="team-member">
                    <h3>HELLO! I Am ALDI W. HRP as FOUNDER</h3>
                    <p>My name is ALDI WINANDAR HARAHAP software engineer student in State of Polytechnic Medan. I'm 22 y.o wanna be a millionaire.</p>
                </div>
                <div class="team-arrow">
                    <i class="fas fa-chevron-right"></i>
                    <span>Designer</span>
                </div>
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
                        <li><a href="tentang.php">Tentang</a></li>
                        <li><a href="catalog.php">Katalog</a></li>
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
