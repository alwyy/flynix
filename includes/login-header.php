<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set default page title
$page_title = isset($page_title) ? $page_title : 'Login - FLYNIX';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="css/main.css" rel="stylesheet">
    <style>
        body {
            padding-top: 0 !important;
        }
        .login-navbar {
            background: white;
            padding: 5px 0;
            border-bottom: 1px solid #eee;
            height: 60px;
            display: flex;
            align-items: center;
        }
        .login-navbar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
            width: 100%;
        }
        .login-navbar .logo {
            display: flex;
            align-items: center;
            height: 50px;
        }
        
        .login-navbar .logo-img {
            height: 45px;
            width: auto;
            max-width: 150px;
            object-fit: contain;
        }
        .login-navbar .nav-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .login-navbar .cart-icon {
            position: relative;
            color: #000;
            text-decoration: none;
            font-size: 1.2rem;
        }
        
        .login-navbar .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #ff0000;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        .login-navbar .back-to-home {
            color: #000;
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .login-navbar .back-to-home:hover {
            color: #e63946;
        }
    </style>
</head>
<body>
    <!-- Simplified Navigation for Login -->
    <nav class="login-navbar">
        <div class="container">
            <a href="index.php" class="logo">
                <img src="assets/images/logo.png" alt="FLYNIX" class="logo-img">
            </a>
            <div class="nav-actions">
                <a href="index.php" class="back-to-home">
                    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </nav>
