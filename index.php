<?php 
session_start();
require_once 'config.php';

$errors = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? ''
];
$success = $_SESSION['register_success'] ?? '';
$activeForm = $_SESSION['active_form'] ?? 'login';
session_unset();

// Cek apakah user sudah login dengan session
if (isset($_SESSION['user_id'])) {
    header("Location: page_menu.php");
    exit();
}

// Cek remember token
if (isset($_COOKIE['remember_token']) && isset($_COOKIE['remember_email'])) {
    $token = $_COOKIE['remember_token'];
    $email = $_COOKIE['remember_email'];
    $hashedToken = hash('sha256', $token);
    
    $result = $conn->query("SELECT * FROM users WHERE email = '$email' AND remember_token = '$hashedToken' AND remember_expiry > " . time());
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Set session dari cookie
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['login_time'] = time();
        
        header("Location: page_menu.php");
        exit();
    } else {
        // Token tidak valid atau sudah expired, hapus cookies
        setcookie('remember_token', '', time() - 3600, '/');
        setcookie('remember_email', '', time() - 3600, '/');
    }
}

function showError($error) {
    return !empty($error) ? "<p class='error-message'>{$error}</p>" : '';
}

function showSuccess($success) {
    return !empty($success) ? "<p class='success-message'>Register done!</p>" : '';
}

function isActive($formName, $activeForm) {
    return $formName === $activeForm ? 'active' : '';
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="style.css">
    <title>WELCOME</title>
</head>
<body>
    <nav class ="nav">
            <div class="nav-logo">
                <img src="src/kohi.png" alt="">
            </div>
            <div class="nav-button">
                <button class="btn whiteBtn" id ="loginbtn" onclick="login()">Sign in</button>
                <button class="btn" id ="registerbtn" onclick="register()">Sign up</button>
            </div>
            <div class="nav-menu-btn">
                <i class="bx bx-menu" onclick="myMenuFunction()"></i>
            </div>
        </nav>
    
    <div class="wrapper">
        <div class="form-box">
            <!-----------Login form------------>
            <div class="login-container" <?= isActive('login', $activeForm) ?> id="login">
                <form action="login_register.php" method="post">
                    <?= showSuccess($success) ?>
                    <?= showError($errors['login']) ?>
                    <div class="top">
                        <span>don't have account? <a href="#" onclick="register()">Sign Up</a></span>
                        <header>Login</header>
                    </div>
                    <div class="input-field">
                        <input type="text" name="email" class="input-field" placeholder="Email" required>
                        <i class="bx bx-envelope"></i>
                    </div>
                    <div class="input-field">
                        <input type="password" name="password" class="input-field" placeholder="Password" required>
                        <i class="bx bx-lock-alt"></i>
                    </div>
                    <div class="input-field">
                        <input type="submit" class="submit" name="login" value="Login">
                    </div>
                        <div class="two-col">
                            <div class="one">
                                <input type="checkbox" id="login-check">
                                <label for="login-check">Remember me</label>
                            </div>
                            <div class="two">
                                <label><a href="#">Forgot password?</a></label>
                            </div>
                        </div>
                    </form> 
            </div>
            <!-----------registration form------------>
            <div class="register-container" <?= isActive('register', $activeForm) ?> id="register">
                <form action="login_register.php" method="post">
                    <?= showError($errors['register']) ?>
                    <div class="top">
                        <span>have an account? <a href="#" onclick="login()">Login</a></span>
                        <header>Sign Up</header>
                    </div>
                        <div class="two-forms">
                            <div class="input-field">
                                <input type="text" name="first_name" class="input-field" placeholder="FirstName" required>
                                <i class="bx bx-user"></i>
                            </div>
                            <div class="input-field">
                                <input type="text" name="last_name" class="input-field" placeholder="LastName" required>
                                <i class="bx bx-user"></i>
                            </div>
                        </div>
                        <div class="input-field">
                            <input type="text" name="email" class="input-field" placeholder="Email" required>
                            <i class="bx bx-envelope"></i>
                        </div>
                        <div class="input-field">
                            <input type="password" name="password" class="input-field" placeholder="Password" required>
                            <i class="bx bx-lock-alt"></i>
                        </div>
                        <div class="input-field">
                            <input type="submit" class="submit" name="register" value="register">
                        </div>
                        <div class="two-col">
                            <div class="one">
                                <input type="checkbox" id="register-check">
                                <label for="register-check">Remember me</label>
                            </div>
                            <div class="two">
                                <label><a href="#">Terms & Conditions</a></label>
                            </div>
                        </div>
                </form>
            </div>
        </div>
    </div>

    <script>

        function myMenuFunction(){
            var i = document.getElementById("nav-menu");
            if (i.className === "nav-menu"){
                i.className += " responsive";
            } else {
                i.className = "nav-menu";
            }
        }
    </script>

    <script>
        var x = document.getElementById("login");
        var y = document.getElementById("register");
        var a = document.getElementById("loginbtn");
        var b = document.getElementById("registerbtn");

        function login(){
            x.style.left = "4px";
            y.style.right = "-520px";
            a.className = "btn whiteBtn";
            b.className = "btn";
        }
        function register(){
            x.style.left = "-520px";
            y.style.right = "4px";
            a.className = "btn";
            b.className = "btn whiteBtn";
        }

        // Set form position berdasarkan active form dari PHP
        window.addEventListener('load', function() {
            var activeForm = '<?= $activeForm ?>';
            if (activeForm === 'register') {
                register();
            } else {
                login();
            }
        });
    </script>
</body>
</html>