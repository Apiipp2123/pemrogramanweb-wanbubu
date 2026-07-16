<?php
require_once __DIR__ . '/../app/helpers/Session.php';
Session::start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang - Wanbubu</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <a href="../index.php" class="logo">🥗 Wanbubu</a>
        <button class="menu-toggle">
            <i class="fas fa-bars"></i>
        </button>
        <div class="nav-links">
            <a href="../index.php">Beranda</a>
            <a href="products.php">Produk</a>
            <a href="about.php">Tentang</a>
            <a href="contact.php">Kontak</a>
            <?php if(Session::isLoggedIn()): ?>
                <a href="orders.php">📋 Pesanan Saya</a>
                <a href="cart.php">🛒 Keranjang</a>
                <span>👋 <?php echo htmlspecialchars(Session::get('username')); ?></span>
                <?php if(Session::isAdmin()): ?>
                    <a href="../admin.php">⚙️ Admin</a>
                <?php endif; ?>
                <a href="../logout.php">Keluar</a>
            <?php else: ?>
                <a href="../login.php">Login</a>
                <a href="../register.php" class="btn btn-primary" style="color: white !important;">Daftar</a>
            <?php endif; ?>
        </div>
    </nav>
    
    <div class="container">
        <div class="hero">
            <i class="fas fa-heart"></i>
            <h1>Tentang Wanbubu</h1>
            <p>Misi kami adalah menyediakan makanan sehat organik berkualitas tinggi untuk gaya hidup yang lebih baik.</p>
        </div>
        
        <div class="card">
            <h3>🌱 Cerita Kami</h3>
            <p>Wanbubu didirikan dengan semangat untuk membuat makanan sehat lebih mudah diakses oleh semua orang. Kami bekerja sama langsung dengan petani lokal untuk memastikan setiap produk yang kami jual segar, organik, dan berkualitas tinggi.</p>
        </div>
        
        <div class="features">
            <div class="feature">
                <i class="fas fa-leaf"></i>
                <h4>100% Organik</h4>
                <p>Semua produk bersertifikat organik</p>
            </div>
            <div class="feature">
                <i class="fas fa-truck"></i>
                <h4>Pengiriman Cepat</h4>
                <p>Pesanan sampai dalam 24 jam</p>
            </div>
            <div class="feature">
                <i class="fas fa-shield-alt"></i>
                <h4>Jaminan Kualitas</h4>
                <p>Garansi uang kembali</p>
            </div>
        </div>
    </div>
    
    <footer>
        <p>&copy; <?php echo date('Y'); ?> Wanbubu - Makanan Sehat. All rights reserved.</p>
    </footer>
    
    <script src="../assets/js/main.js"></script>
</body>
</html>