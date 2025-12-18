<?php
$page_title = 'Login - FLYNIX';
require_once 'includes/login-header.php';
require_once 'includes/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password';
    } else {
        if (loginUser($email, $password)) {
            // Redirect to the page user was trying to access or home page
            $redirect_url = $_SESSION['redirect_url'] ?? 'index.php';
            unset($_SESSION['redirect_url']);
            header('Location: ' . $redirect_url);
            exit();
        } else {
            $error = 'Invalid email or password';
        }
    }
}
?>

<div class="auth-container">
    <div class="auth-box">
        <h2>Login to Your Account</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="login.php" class="auth-form">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Login</button>
            
            <div class="auth-links">
                <a href="register.php">Don't have an account? Register</a>
                <a href="#" onclick="alert('Please contact support to reset your password.'); return false;">Forgot Password?</a>
            </div>
        </form>
    </div>
</div>



    </div>
</div>
</body>
</html>
