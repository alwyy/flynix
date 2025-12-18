<?php
/**
 * Hosting Configuration Template
 * Copy this file and rename to config.php in the includes folder when deploying to hosting
 * Update the database credentials with your hosting provider's details
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database configuration - UPDATE THESE VALUES FOR YOUR HOSTING
define('DB_HOST', '127.0.0.1');  // Or your hosting's database host (e.g., 'localhost', 'mysql.yourdomain.com')
define('DB_USER', 'your_db_username');  // Your hosting database username
define('DB_PASS', 'your_db_password');  // Your hosting database password
define('DB_NAME', 'your_db_name');      // Your hosting database name

/**
 * Get MySQLi database connection
 * @return mysqli
 */
function getDBConnection() {
    static $conn = null;
    
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($conn->connect_error) {
            // For production, log error instead of displaying it
            error_log("Database Connection Error: " . $conn->connect_error);
            die("Unable to connect to database. Please try again later.");
        }
        
        // Set charset to utf8mb4
        $conn->set_charset("utf8mb4");
    }
    
    return $conn;
}

/**
 * Get PDO database connection
 * @return PDO
 */
function getPDOConnection() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
        } catch (PDOException $e) {
            // For production, log error instead of displaying it
            error_log("Database Connection Error: " . $e->getMessage());
            die("Unable to connect to database. Please try again later.");
        }
    }
    
    return $pdo;
}

// Create a PDO connection instance for use in files that expect $db variable
$db = getPDOConnection();

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Require user to be logged in, redirect to login if not
 */
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        header('Location: login.php');
        exit();
    }
}

/**
 * Register a new user
 * @param string $name
 * @param string $email
 * @param string $password
 * @return int|false User ID on success, false on failure
 */
function registerUser($name, $email, $password) {
    $conn = getDBConnection();
    // Hash password using default algorithm (currently bcrypt)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $hashed_password);
    
    if ($stmt->execute()) {
        return $conn->insert_id;
    }
    
    return false;
}

/**
 * Verify user credentials
 * @param string $email
 * @param string $password
 * @return array|false User data on success, false on failure
 */
function verifyUser($email, $password) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verify hashed password
        if (password_verify($password, $user['password'])) {
            unset($user['password']);
            return $user;
        }
        // Fallback for plain text passwords (temporary for migration support)
        // Remove this block when all users are migrated
        else if ($password === $user['password']) {
            // Optional: Re-hash password here if needed, but for now just allow login
            unset($user['password']);
            return $user;
        }
    }
    
    return false;
}

/**
 * Login a user
 * @param string $email
 * @param string $password
 * @return bool
 */
function loginUser($email, $password) {
    $user = verifyUser($email, $password);
    
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        
        session_regenerate_id(true);
        
        return true;
    }
    
    return false;
}

/**
 * Logout the current user
 */
function logoutUser() {
    $_SESSION = array();
    
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    session_destroy();
}
?>
