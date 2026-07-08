<?php
session_start();
require_once 'config.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validasi input
    if (empty($name) || empty($email)) {
        $_SESSION['error'] = "Nama dan email harus diisi.";
        header("Location: page_menu.php#contact");
        exit();
    }

    // Cek apakah email sudah digunakan oleh user lain
    $checkEmail = $conn->query("SELECT id FROM users WHERE email = '$email' AND id != $user_id");
    if ($checkEmail->num_rows > 0) {
        $_SESSION['error'] = "Email sudah digunakan oleh user lain.";
        header("Location: page_menu.php#contact");
        exit();
    }

    // Update nama dan email
    $query = "UPDATE users SET name = '$name', email = '$email'";

    // Jika password diisi, validasi dan update
    if (!empty($password)) {
        if (strlen($password) < 6) {
            $_SESSION['error'] = "Password minimal 6 karakter.";
            header("Location: page_menu.php#contact");
            exit();
        }

        if ($password !== $confirm_password) {
            $_SESSION['error'] = "Password dan konfirmasi password tidak sesuai.";
            header("Location: page_menu.php#contact");
            exit();
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $query .= ", password = '$hashedPassword'";
    }

    $query .= " WHERE id = $user_id";

    if ($conn->query($query) === TRUE) {
        // Update session
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;
        $_SESSION['success'] = "Profil berhasil diperbarui!";
    } else {
        $_SESSION['error'] = "Terjadi kesalahan saat memperbarui profil. Silakan coba lagi.";
    }

    header("Location: page_menu.php#contact");
    exit();
}
?>
