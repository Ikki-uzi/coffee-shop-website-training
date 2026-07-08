<?php
session_start();
require_once 'config.php';

// Jika ada user_id di session
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    
    // Hapus remember token dari database
    $conn->query("UPDATE users SET remember_token = NULL, remember_expiry = NULL WHERE id = $user_id");
}

// Hapus cookies remember
setcookie('remember_token', '', time() - 3600, '/');
setcookie('remember_email', '', time() - 3600, '/');

// Destroy session
session_destroy();

// Redirect ke halaman login
header("Location: index.php");
exit();
?>
