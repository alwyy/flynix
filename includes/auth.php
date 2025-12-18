<?php
require_once __DIR__ . '/config.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        header('Location: /landing/login.php');
        exit();
    }
}

function loginUser($email, $password) {
    $conn = getDBConnection();
    $email = $conn->real_escape_string($email);
    
    $sql = "SELECT id, name, password FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            return true;
        }
    }
    
    return false;
}

function registerUser($name, $email, $password) {
    $conn = getDBConnection();
    $name = $conn->real_escape_string($name);
    $email = $conn->real_escape_string($email);
    $hashed_password = $password;
    
    $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $email, $hashed_password);
    
    if ($stmt->execute()) {
        return $conn->insert_id;
    }
    
    return false;
}

function logoutUser() {
    session_destroy();
    header('Location: /landing/');
    exit();
}
?>
