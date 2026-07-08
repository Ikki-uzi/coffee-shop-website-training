<?php
session_start();
require_once 'config.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['confirm_delete'])) {
        $user_id = $_SESSION['user_id'];
        
        // Validasi konfirmasi
        if ($_POST['confirm_delete'] !== 'confirm') {
            $_SESSION['error'] = "Konfirmasi penghapusan akun tidak valid.";
            header("Location: page_menu.php#contact");
            exit();
        }

        // Hapus akun dari database
        $query = "DELETE FROM users WHERE id = $user_id";
        
        if ($conn->query($query) === TRUE) {
            // Destroy session dan redirect ke halaman login
            session_destroy();
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['error'] = "Terjadi kesalahan saat menghapus akun. Silakan coba lagi.";
            header("Location: page_menu.php#contact");
            exit();
        }
    }
}
?>
