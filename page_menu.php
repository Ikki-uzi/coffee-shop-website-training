<?php
session_start();
require_once 'config.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Session timeout - 30 menit
$timeout = 30 * 60; // 30 menit dalam detik
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > $timeout)) {
    // Session expired
    setcookie('remember_token', '', time() - 3600, '/');
    setcookie('remember_email', '', time() - 3600, '/');
    session_destroy();
    header("Location: index.php");
    exit();
} else {
    // Update login time setiap page load
    $_SESSION['login_time'] = time();
}

// Handle logout
if (isset($_GET['logout'])) {
    header("Location: logout.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>coffee Shop</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <!-- bootstrap links -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- bootstrap links -->
    <!-- fonts links -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@500&display=swap" rel="stylesheet">
    <!-- fonts links -->
    <style>
        html {
            background: var(--bg-primary) !important;
        }
        body {
            background: transparent !important;
        }
    </style>
</head>
<body>
  <div class="all-content">
   
  <!-- navbar -->
  <nav class="navbar navbar-expand-lg" id="navbar">
    <div class="container-fluid">
      <a class="navbar-brand" href="#" id="logo"><img src="./src/kohi.png" alt="" style="max-width: 50px; height: auto;"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span><i class="fa-solid fa-bars" style="color: white; font-size: 23px;"></i></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#about">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#menu">Menu</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#product">Product</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#gallary">Gallary</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#contact">Contact</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#contact">Profile</a>
          </li>
         
         
         
        </ul>
        <div style="margin-left: 15px; color: white; display: flex; align-items: center; gap: 10px;">
          <span id="usernameDisplay"><?php echo htmlspecialchars($_SESSION['name']); ?></span>
          <a href="?logout=true" style="text-decoration: none; color: white; background: black; padding: 8px 12px; border-radius: 5px; font-size: 14px;">Logout</a>
        </div>
      </div>
    </div>
  </nav>
  <!-- navbar -->

<!-- home section -->
   <section id="home">
    <div class="content">
      <h3>Mulai harimu dengan <br> Secangkir kopi</h3>
      <p>agar hari mu lebih bersemangat
         <br>dan produktif
      </p>
      <button id="btn" onclick="document.getElementById('menu').scrollIntoView({behavior: 'smooth'});">Shop Now</button>
    </div>
   </section>

<!-- home section -->



<!-- about section -->
<div class="about" id="about">
  <div class="container">
  <div class="heading">About <span>Us</span></div>
    <div class="row">
      <div class="col-md-6">
        <div class="card">
          <img src="./images/about.png" alt="">
        </div>
      </div>
      <div class="col-md-6">
        <h3>Apa yang membuat kopi kami Special?</h3>
        <p>kami membuat kopi dengan penuh cinta dan dedikasi untuk memberikan pengalaman terbaik bagi para pecinta kopi. Kami hanya menggunakan biji kopi pilihan yang dipanggang dengan sempurna untuk menghasilkan cita rasa yang kaya dan aroma yang menggoda.
          Setiap cangkir kopi yang kami sajikan adalah hasil dari proses yang teliti, mulai dari pemilihan biji kopi hingga penyeduhan yang tepat. Kami percaya bahwa kopi bukan hanya sekadar minuman, tetapi juga seni yang memerlukan perhatian terhadap detail.
         </p>
      </div>
    </div>
  </div>
</div>
<!-- about section -->


   



<!-- top cards -->
<section class="top-cards">
  <div class="heading2">Top <span>Categories</span></div>
  <div class="container">
    <div class="row">
      <div class="col-md-4 py-3 py-md-0">
        <div class="card">
          <img src="./images/c1.png" alt="">
          
        </div>
      </div>
      <div class="col-md-4 py-3 py-md-0">
        <div class="card">
          <img src="./images/c2.png" alt="">
          
        </div>
      </div>
      <div class="col-md-4 py-3 py-md-0">
        <div class="card">
          <img src="./images/c3.png" alt="">
          
        </div>
      </div>
    </div>
  </div>
</section>
<!-- top cards -->






<!-- menu -->
<section class="menu" id="menu">
  <div class="container">
  <div class="heading3">Menu</div>
</div>
  <div class="container" id="container2">
  <div class="row">
    <div class="col-md-3 py-3 py-md-0">
      <div class="card" data-product-id="m1">
        <img src="./images/m1.png" alt="">
        <div class="card-body">
          <div class="star text-center">
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
          </div>
          <h3>Coffee Latte</h3>
          <p>Rp 45.000 <strike>Rp50.000</strike> <span><i class="fa-solid fa-cart-shopping"></i></span></p>
          <div class="quantity-control">
            <button class="qty-btn minus-btn">−</button>
            <input type="number" class="qty-input" value="0" min="1">
            <button class="qty-btn plus-btn">+</button>
          </div>
          <button class="delete-btn">Hapus</button>
        </div>
      </div>
    </div>
    <div class="col-md-3 py-3 py-md-0">
      <div class="card" data-product-id="m2">
        <img src="./images/m2.png" alt="">
        <div class="card-body">
          <div class="star text-center">
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
          </div>
          <h3>Creamy latte</h3>
          <p>Rp 30.000 <strike>Rp60.000</strike> <span><i class="fa-solid fa-cart-shopping"></i></span></p>
          <div class="quantity-control">
            <button class="qty-btn minus-btn">−</button>
            <input type="number" class="qty-input" value="0" min="1">
            <button class="qty-btn plus-btn">+</button>
          </div>
          <button class="delete-btn">Hapus</button>
        </div>
      </div>
    </div>
    <div class="col-md-3 py-3 py-md-0">
      <div class="card" data-product-id="m3">
        <img src="./images/m3.png" alt="">
        <div class="card-body">
          <div class="star text-center">
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
          </div>
          <h3>latte Art</h3>
          <p>Rp 55.000 <strike>Rp80.000</strike> <span><i class="fa-solid fa-cart-shopping"></i></span></p>
          <div class="quantity-control">
            <button class="qty-btn minus-btn">−</button>
            <input type="number" class="qty-input" value="0" min="1">
            <button class="qty-btn plus-btn">+</button>
          </div>
          <button class="delete-btn">Hapus</button>
        </div>
      </div>
    </div>
    <div class="col-md-3 py-3 py-md-0">
      <div class="card" data-product-id="m4">
        <img src="./images/m4.png" alt="">
        <div class="card-body">
          <div class="star text-center">
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
          </div>
          <h3>Choco Coffee</h3>
          <p>Rp 35.000 <strike>Rp45.000</strike> <span><i class="fa-solid fa-cart-shopping"></i></span></p>
          <div class="quantity-control">
            <button class="qty-btn minus-btn">−</button>
            <input type="number" class="qty-input" value="0" min="1">
            <button class="qty-btn plus-btn">+</button>
          </div>
          <button class="delete-btn">Hapus</button>
        </div>
      </div>
    </div>
  </div>

  <div class="row" style="margin-top: 50px;">
    <div class="col-md-3 py-3 py-md-0">
      <div class="card" data-product-id="m5">
        <img src="./images/m5.png" alt="">
        <div class="card-body">
          <div class="star text-center">
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
          </div>
          <h3>Chocolate</h3>
          <p>Rp 30.000 <strike>Rp40.000</strike> <span><i class="fa-solid fa-cart-shopping"></i></span></p>
          <div class="quantity-control">
            <button class="qty-btn minus-btn">−</button>
            <input type="number" class="qty-input" value="0" min="1">
            <button class="qty-btn plus-btn">+</button>
          </div>
          <button class="delete-btn">Hapus</button>
        </div>
      </div>
    </div>
    <div class="col-md-3 py-3 py-md-0">
      <div class="card" data-product-id="m6">
        <img src="./images/m6.png" alt="">
        <div class="card-body">
          <div class="star text-center">
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
          </div>
          <h3>oneshot black Coffee</h3>
          <p>Rp 15.000 <strike>Rp 20.000</strike> <span><i class="fa-solid fa-cart-shopping"></i></span></p>
          <div class="quantity-control">
            <button class="qty-btn minus-btn">−</button>
            <input type="number" class="qty-input" value="0" min="1">
            <button class="qty-btn plus-btn">+</button>
          </div>
          <button class="delete-btn">Hapus</button>
        </div>
      </div>
    </div>
    <div class="col-md-3 py-3 py-md-0">
      <div class="card" data-product-id="m7">
        <img src="./images/m7.png" alt="">
        <div class="card-body">
          <div class="star text-center">
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
          </div>
          <h3>Creamy Coffee</h3>
          <p>Rp 25.000 <strike>Rp30.000</strike> <span><i class="fa-solid fa-cart-shopping"></i></span></p>
          <div class="quantity-control">
            <button class="qty-btn minus-btn">−</button>
            <input type="number" class="qty-input" value="0" min="1">
            <button class="qty-btn plus-btn">+</button>
          </div>
          <button class="delete-btn">Hapus</button>
        </div>
      </div>
    </div>
    <div class="col-md-3 py-3 py-md-0">
      <div class="card" data-product-id="m8">
        <img src="./images/m8.png" alt="">
        <div class="card-body">
          <div class="star text-center">
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
            <i class="fa-regular fa-star"></i>
          </div>
          <h3>twoshot black Coffee</h3>
          <p>Rp30.000 <strike>Rp40.000</strike> <span><i class="fa-solid fa-cart-shopping"></i></span></p>
          <div class="quantity-control">
            <button class="qty-btn minus-btn">−</button>
            <input type="number" class="qty-input" value="0" min="1">
            <button class="qty-btn plus-btn">+</button>
          </div>
          <button class="delete-btn">Hapus</button>
        </div>
      </div>
    </div>
  </div>
  </div>
</section>
<!-- menu -->








<!-- product -->
<section id="product" class="product">
  <div class="container">
  <div class="heading4">Products</div>
</div>
  <div class="container" id="container3">

    <div class="row">
      <div class="col-md-3 py-3 py-md-0">
        <div class="card" data-product-id="p1">
          <img src="./images/arabica coffee.png" alt="">
          <div class="card-body">
            <h3>Arabic Coffee</h3>
          <p>Rp 120.000 <strike>Rp 150.000</strike> <span><i class="fa-solid fa-cart-shopping"></i></span></p>
          <div class="quantity-control">
            <button class="qty-btn minus-btn">−</button>
            <input type="number" class="qty-input" value="0" min="1">
            <button class="qty-btn plus-btn">+</button>
          </div>
          <button class="delete-btn">Hapus</button>
          </div>
        </div>
      </div>
      <div class="col-md-3 py-3 py-md-0">
        <div class="card" data-product-id="p2">
          <img src="./images/Cappuccino coffee.png" alt="">
          <div class="card-body">
            <h3>Cappuccino Coffee</h3>
          <p>Rp 250.000 <strike>Rp 350.000</strike> <span><i class="fa-solid fa-cart-shopping"></i></span></p>
          <div class="quantity-control">
            <button class="qty-btn minus-btn">−</button>
            <input type="number" class="qty-input" value="0" min="1">
            <button class="qty-btn plus-btn">+</button>
          </div>
          <button class="delete-btn">Hapus</button>
          </div>
        </div>
      </div>
      <div class="col-md-3 py-3 py-md-0">
        <div class="card" data-product-id="p3">
          <img src="./images/Black Coffee.png" alt="">
          <div class="card-body">
            <h3>Black Coffee</h3>
          <p>Rp 130.000 <strike>Rp 150.000</strike> <span><i class="fa-solid fa-cart-shopping"></i></span></p>
          <div class="quantity-control">
            <button class="qty-btn minus-btn">−</button>
            <input type="number" class="qty-input" value="0" min="1">
            <button class="qty-btn plus-btn">+</button>
          </div>
          <button class="delete-btn">Hapus</button>
          </div>
        </div>
      </div>
      <div class="col-md-3 py-3 py-md-0">
        <div class="card" data-product-id="p4">
          <img src="./images/Decaf caffee.png" alt="">
          <div class="card-body">
            <h3>Decaf Coffee</h3>
          <p>Rp 120.000 <strike>Rp 150.000</strike> <span><i class="fa-solid fa-cart-shopping"></i></span></p>
          <div class="quantity-control">
            <button class="qty-btn minus-btn">−</button>
            <input type="number" class="qty-input" value="0" min="1">
            <button class="qty-btn plus-btn">+</button>
          </div>
          <button class="delete-btn">Hapus</button>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>
<!-- product -->




<!-- our gallary -->
<div class="container" id="gallary">
  <h1>Our <span>Gallary</span></h1>
  <div class="row" style="margin-top: 30px;">
    <div class="col-md-4 py-3 py-md-0">
      <div class="card">
        <img src="./images/image1.png" alt="">
      </div>
    </div>
    <div class="col-md-4 py-3 py-md-0">
      <div class="card">
        <img src="./images/image2.png" alt="">
      </div>
    </div>
    <div class="col-md-4 py-3 py-md-0">
      <div class="card">
        <img src="./images/image3.png" alt="">
      </div>
    </div>
  </div>
  <div class="row" style="margin-top: 30px;">
    <div class="col-md-4 py-3 py-md-0">
      <div class="card">
        <img src="./images/image4.png" alt="">
      </div>
    </div>
    <div class="col-md-4 py-3 py-md-0">
      <div class="card">
        <img src="./images/image5.png" alt="">
      </div>
    </div>
    <div class="col-md-4 py-3 py-md-0">
      <div class="card">
        <img src="./images/image6.png" alt="">
      </div>
    </div>
  </div>
</div>
<!-- our gallary -->




<!-- contact -->
<section class="contact" id="contact">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
       <div class="heading6">Update <span>Profile</span></div>

       <?php 
       if (isset($_SESSION['success'])) {
           echo "<div style='background: #d4edda; color: #155724; padding: 12px; border-radius: 6px; margin-bottom: 20px;'>" . htmlspecialchars($_SESSION['success']) . "</div>";
           unset($_SESSION['success']);
       }
       if (isset($_SESSION['error'])) {
           echo "<div style='background: #f8d7da; color: #a42834; padding: 12px; border-radius: 6px; margin-bottom: 20px;'>" . htmlspecialchars($_SESSION['error']) . "</div>";
           unset($_SESSION['error']);
       }
       ?>

       <form method="POST" action="update_profile.php" style="background: rgba(255, 255, 255, 0.95); padding: 30px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);">
         <div class="input-field" style="margin-bottom: 20px;">
           <label for="name" style="color: #2c1810; font-weight: 700; display: block; margin-bottom: 8px; font-size: 15px; letter-spacing: 0.5px;">Nama Lengkap</label>
           <input type="text" id="name" name="name" class="form-control" placeholder="Masukkan nama lengkap" value="<?php echo htmlspecialchars($_SESSION['name']); ?>" required style="border: 2px solid #d4a574; border-radius: 6px; padding: 12px 15px; font-size: 14px; background-color: #fef9f5; transition: all 0.3s ease;" onFocus="this.style.borderColor='#8b6f47'; this.style.backgroundColor='#ffffff';" onBlur="this.style.borderColor='#d4a574'; this.style.backgroundColor='#fef9f5';">
         </div>

         <div class="input-field" style="margin-bottom: 20px;">
           <label for="email" style="color: #2c1810; font-weight: 700; display: block; margin-bottom: 8px; font-size: 15px; letter-spacing: 0.5px;">Email</label>
           <input type="email" id="email" name="email" class="form-control" placeholder="Masukkan email" value="<?php echo htmlspecialchars($_SESSION['email']); ?>" required style="border: 2px solid #d4a574; border-radius: 6px; padding: 12px 15px; font-size: 14px; background-color: #fef9f5; transition: all 0.3s ease;" onFocus="this.style.borderColor='#8b6f47'; this.style.backgroundColor='#ffffff';" onBlur="this.style.borderColor='#d4a574'; this.style.backgroundColor='#fef9f5';">
         </div>

         <div class="input-field" style="margin-bottom: 20px;">
           <label for="password" style="color: #2c1810; font-weight: 700; display: block; margin-bottom: 8px; font-size: 15px; letter-spacing: 0.5px;">Password Baru <span style="color: #8b6f47; font-size: 13px;">(Kosongkan jika tidak ingin mengubah)</span></label>
           <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password baru" style="border: 2px solid #d4a574; border-radius: 6px; padding: 12px 15px; font-size: 14px; background-color: #fef9f5; transition: all 0.3s ease;" onFocus="this.style.borderColor='#8b6f47'; this.style.backgroundColor='#ffffff';" onBlur="this.style.borderColor='#d4a574'; this.style.backgroundColor='#fef9f5';">
         </div>

         <div class="input-field" style="margin-bottom: 25px;">
           <label for="confirm_password" style="color: #2c1810; font-weight: 700; display: block; margin-bottom: 8px; font-size: 15px; letter-spacing: 0.5px;">Konfirmasi Password</label>
           <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Konfirmasi password baru" style="border: 2px solid #d4a574; border-radius: 6px; padding: 12px 15px; font-size: 14px; background-color: #fef9f5; transition: all 0.3s ease;" onFocus="this.style.borderColor='#8b6f47'; this.style.backgroundColor='#ffffff';" onBlur="this.style.borderColor='#d4a574'; this.style.backgroundColor='#fef9f5';">
         </div>

         <button type="submit" id="contact-btn" style="background: linear-gradient(135deg, #8b6f47 0%, #6b5337 100%); color: white; border: none; padding: 14px 40px; font-size: 16px; font-weight: 700; border-radius: 8px; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(139, 111, 71, 0.3); letter-spacing: 0.5px; width: 100%; margin-bottom: 15px;" onMouseOver="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(139, 111, 71, 0.4)';" onMouseOut="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(139, 111, 71, 0.3)';">Simpan Perubahan</button>
         <button type="button" id="delete-account-btn" style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); color: white; border: none; padding: 14px 40px; font-size: 16px; font-weight: 700; border-radius: 8px; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3); letter-spacing: 0.5px; width: 100%;" onMouseOver="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(231, 76, 60, 0.4)';" onMouseOut="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(231, 76, 60, 0.3)';" onclick="openDeleteModal();">Hapus Akun</button>
       </form>
      </div>
      <div class="col-md-5" id="col" style="background: linear-gradient(135deg, rgba(139, 111, 71, 0.08) 0%, rgba(212, 165, 116, 0.08) 100%); padding: 30px; border-radius: 12px; border-left: 5px solid #8b6f47;">
        <h1 style="color: #2c1810; margin-bottom: 20px; font-weight: 700;">Informasi Akun</h1>
        <p style="color: #444; font-size: 15px; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;"><i class="fa-regular fa-user" style="color: #8b6f47; font-size: 18px;"></i> <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong></p>
        <p style="color: #444; font-size: 15px; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;"><i class="fa-regular fa-envelope" style="color: #8b6f47; font-size: 18px;"></i> <strong><?php echo htmlspecialchars($_SESSION['email']); ?></strong></p>
        <div style="border-top: 1px solid rgba(139, 111, 71, 0.2); padding-top: 20px;">
          <p style="margin-top: 0; font-size: 14px; color: #555; line-height: 1.6;"><i class="fa-solid fa-info-circle" style="color: #8b6f47; margin-right: 8px;"></i>Gunakan form di samping untuk mengubah informasi profil Anda, termasuk nama dan password.</p>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- contact -->


   <!-- Delete Account Modal -->
   <div class="delete-modal" id="deleteModal">
     <div class="delete-modal-content">
       <div class="delete-modal-header">
         <h2>Hapus Akun</h2>
         <button class="close-delete-modal" onclick="closeDeleteModal()">&times;</button>
       </div>
       <div class="delete-modal-body">
         <p style="font-size: 16px; color: #333; margin-bottom: 15px;"><strong>⚠️ Peringatan!</strong></p>
         <p style="font-size: 14px; color: #555; margin-bottom: 20px; line-height: 1.6;">Anda akan menghapus akun secara permanen. Tindakan ini tidak dapat dibatalkan dan semua data Anda akan hilang selamanya.</p>
         <p style="font-size: 13px; color: #888; margin-bottom: 20px;">Ketik <strong>"confirm"</strong> di bawah ini untuk memastikan Anda ingin menghapus akun:</p>
         <input type="text" id="confirmDeleteInput" placeholder='Ketik "confirm"' style="width: 100%; padding: 12px; border: 2px solid #e74c3c; border-radius: 6px; font-size: 14px; margin-bottom: 20px;">
       </div>
       <div class="delete-modal-footer">
         <button class="btn-cancel" onclick="closeDeleteModal()" style="background: #95a5a6; color: white; border: none; padding: 12px 30px; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 600; margin-right: 10px; transition: all 0.3s ease;" onMouseOver="this.style.background='#7f8c8d';" onMouseOut="this.style.background='#95a5a6';">Batal</button>
         <button class="btn-confirm-delete" onclick="confirmDeleteAccount()" style="background: #e74c3c; color: white; border: none; padding: 12px 30px; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 600; transition: all 0.3s ease;" onMouseOver="this.style.background='#c0392b';" onMouseOut="this.style.background='#e74c3c';">Hapus Akun Saya</button>
       </div>
     </div>
   </div>

   <footer id="footer">
    <div class="footer-logo text-center"><img src="./src/kohi.png" alt="" style="max-width: 80px; height: auto;"></div>
    <div class="socail-links text-center">
      <i class="fa-brands fa-twitter"></i>
      <i class="fa-brands fa-facebook-f"></i>
      <i class="fa-brands fa-instagram"></i>
      <i class="fa-brands fa-youtube"></i>
      <i class="fa-brands fa-pinterest-p"></i>
    </div>
    <div class="credite text-center">
        Designed By <a href="#"> Rizki Fauzi</a>
    </div>
    <div class="copyright text-center">
      &copy; Copyright <strong><span>Coffee Shop</span></strong>. All Rights Reserved
  </div>
</footer>
   <!-- footer -->

  

   <!-- Floating Cart Button -->
   <div class="floating-cart" id="floatingCart">
     <i class="fa-solid fa-shopping-cart"></i>
     <span class="cart-count" id="cartCount">0</span>
   </div>

   <!-- Order List Modal -->
   <div class="order-modal" id="orderModal">
     <div class="order-modal-content">
       <div class="order-modal-header">
         <h2>Pesanan Anda</h2>
         <button class="close-modal" id="closeModal">&times;</button>
       </div>
       <div class="order-modal-body" id="orderList">
         <p class="empty-order">Belum ada pesanan</p>
       </div>
       <div class="order-modal-footer">
         <button class="btn-checkout" id="checkoutBtn">Checkout</button>
       </div>
     </div>
   </div>

  </div>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
   <script src="script.js"></script>
   
   <!-- Delete Account Functions -->
   <script>
     function openDeleteModal() {
       document.getElementById('deleteModal').style.display = 'flex';
       document.getElementById('confirmDeleteInput').value = '';
       document.getElementById('confirmDeleteInput').focus();
     }

     function closeDeleteModal() {
       document.getElementById('deleteModal').style.display = 'none';
       document.getElementById('confirmDeleteInput').value = '';
     }

     function confirmDeleteAccount() {
       const confirmInput = document.getElementById('confirmDeleteInput').value;
       
       if (confirmInput !== 'confirm') {
         alert('Silakan ketik "confirm" untuk melanjutkan penghapusan akun.');
         return;
       }

       // Create dan submit form
       const form = document.createElement('form');
       form.method = 'POST';
       form.action = 'delete_account.php';
       
       const input = document.createElement('input');
       input.type = 'hidden';
       input.name = 'confirm_delete';
       input.value = 'confirm';
       
       form.appendChild(input);
       document.body.appendChild(form);
       form.submit();
     }

     // Close modal jika user klik di luar modal
     window.onclick = function(event) {
       const deleteModal = document.getElementById('deleteModal');
       if (event.target == deleteModal) {
         closeDeleteModal();
       }
     }
   </script>

</body>
</html>