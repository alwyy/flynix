<?php
require_once '../includes/config.php';

// Clear admin session
unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);

// Redirect to login
header('Location: index.php');
exit();
