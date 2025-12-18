<?php
require_once 'includes/config.php';
$page_title = 'Kontak - FLYNIX';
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
                    <li><a href="tentang.php">TENTANG</a></li>
                    <li><a href="#">FLYNIX</a></li>
                    <li><a href="katalog.php">KATALOG</a></li>
                    <li><a href="kontak.php" class="active">KONTAK</a></li>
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
            </div>
        </nav>

        <div class="contact-container">
    <div class="contact-header">
        <div class="container">
            <h1>HUBUNGI KAMI</h1>
            <p>Punya pertanyaan atau butuh bantuan? Tim kami siap membantu Anda.</p>
        </div>
    </div>

    <div class="contact-content">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-info">
                    <div class="info-box">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-content">
                            <h3>Alamat</h3>
                            <p>Jl. Contoh No. 123<br>Kota Bandung, Jawa Barat<br>Indonesia 40123</p>
                        </div>
                    </div>

                    <div class="info-box">
                        <div class="info-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="info-content">
                            <h3>Telepon</h3>
                            <p>+62 123 4567 890</p>
                            <p>Senin - Jumat: 09.00 - 17.00 WIB</p>
                        </div>
                    </div>

                    <div class="info-box">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-content">
                            <h3>Email</h3>
                            <p>info@flynix.com</p>
                            <p>cs@flynix.com</p>
                        </div>
                    </div>
                </div>

                <div class="contact-form">
                    <h2>Kirim Pesan</h2>
                    <form id="contactForm" method="POST">
                        <div class="form-group">
                            <label for="name">Nama Lengkap</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Nomor Telepon</label>
                                <input type="tel" id="phone" name="phone">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="subject">Subjek</label>
                            <input type="text" id="subject" name="subject" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Pesan</label>
                            <textarea id="message" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn-send">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
        </div>
    </main>

    <style>
/* Contact Page Styles */
.contact-header {
    background-color: #f8f9fa;
    padding: 60px 0 30px;
    text-align: center;
}

.contact-header h1 {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 2.5rem;
    color: #000;
    margin-bottom: 15px;
    letter-spacing: 2px;
}

.contact-header p {
    color: #666;
    font-size: 1.1rem;
    max-width: 600px;
    margin: 0 auto;
}

.contact-content {
    padding: 60px 0;
}

.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 50px;
    max-width: 1200px;
    margin: 0 auto;
}

.contact-info {
    display: flex;
    flex-direction: column;
    gap: 30px;
}

.info-box {
    display: flex;
    gap: 20px;
    padding: 25px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.info-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.info-icon {
    width: 50px;
    height: 50px;
    background: #f8f9fa;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.info-icon i {
    font-size: 1.2rem;
    color: #000;
}

.info-content h3 {
    font-size: 1.2rem;
    margin-bottom: 10px;
    color: #000;
}

.info-content p {
    color: #666;
    line-height: 1.6;
    margin: 5px 0;
}

.contact-form {
    background: #fff;
    padding: 40px;
    border-radius: 8px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
}

.contact-form h2 {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 2rem;
    margin-bottom: 25px;
    color: #000;
    letter-spacing: 1px;
}

.form-group {
    margin-bottom: 20px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #333;
}

input[type="text"],
input[type="email"],
input[type="tel"],
textarea {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}

input[type="text"]:focus,
input[type="email"]:focus,
input[type="tel"]:focus,
textarea:focus {
    outline: none;
    border-color: #000;
}

textarea {
    resize: vertical;
    min-height: 120px;
}

.btn-send {
    background: #000;
    color: white;
    border: none;
    padding: 12px 30px;
    font-size: 1rem;
    font-weight: 500;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    width: 100%;
}

.btn-send:hover {
    background: #333;
}

/* Responsive */
@media (max-width: 992px) {
    .contact-grid {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .contact-form {
        order: -1;
    }
}

@media (max-width: 576px) {
    .form-row {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .contact-header {
        padding: 40px 0 20px;
    }
    
    .contact-header h1 {
        font-size: 2rem;
    }
    
    .contact-form {
        padding: 25px;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
