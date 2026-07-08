<?php 

session_start();
require_once 'config.php';

if (isset($_POST['register'])) {
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $name = $first_name . ' ' . $last_name;
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Validasi input
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        $_SESSION['register_error'] = "Semua field harus diisi.";
        $_SESSION['active_form'] = 'register';
        header("Location: index.php");
        exit();
    }

    // Cek email sudah terdaftar
    $checkEmail = $conn->query("SELECT email FROM users WHERE email = '$email'");
    if ($checkEmail->num_rows > 0) {
        $_SESSION['register_error'] = "Email sudah terdaftar.";
        $_SESSION['active_form'] = 'register';
        header("Location: index.php");
        exit();
    }

    // Hash password dan insert ke database
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $result = $conn->query("INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashedPassword')");
    
    if ($result) {
        $_SESSION['register_success'] = "Registrasi berhasil! Silakan login.";
        $_SESSION['active_form'] = 'login';
    } else {
        $_SESSION['register_error'] = "Terjadi kesalahan saat registrasi. Silakan coba lagi.";
        $_SESSION['active_form'] = 'register';
    }
    
    header("Location: index.php");
    exit();
}

if (isset($_POST['login'])) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['login-check']) ? 1 : 0;

    // Validasi input
    if (empty($email) || empty($password)) {
        $_SESSION['login_error'] = "Email dan password harus diisi.";
        $_SESSION['active_form'] = 'login';
        header("Location: index.php");
        exit();
    }

    $result = $conn->query("SELECT * FROM users WHERE email = '$email'");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['login_time'] = time();
            
            // Jika Remember me dicentang
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                $hashedToken = hash('sha256', $token);
                $expiry = time() + (30 * 24 * 60 * 60); // 30 hari
                
                // Simpan token di cookie
                setcookie('remember_token', $token, $expiry, '/', '', false, true);
                setcookie('remember_email', $email, $expiry, '/', '', false, true);
                
                // Simpan token ke database
                $conn->query("UPDATE users SET remember_token = '$hashedToken', remember_expiry = $expiry WHERE id = {$user['id']}");
            }
            
            header("Location: page_menu.php");
            exit();
        } else {
            $_SESSION['login_error'] = "Password salah.";
            $_SESSION['active_form'] = 'login';
        }
    } else {
        $_SESSION['login_error'] = "Email tidak terdaftar.";
        $_SESSION['active_form'] = 'login';
    }
    
    header("Location: index.php");
    exit();
}

?>