<?php
require_once 'includes/config.php';

// Log out the user using the function from config.php
logoutUser();

// Redirect to home page
header('Location: index.php');
exit();
?>

