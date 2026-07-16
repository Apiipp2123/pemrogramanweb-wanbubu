<?php
require_once __DIR__ . '/../app/helpers/Session.php';
Session::start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - Wanbubu</title>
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
        <h2> Hubungi Kami</h2>
        <p class="subtitle">Kami siap membantu dan menjawab pertanyaan Anda</p>
        
        <div class="contact-grid">
            <div class="contact-card">
                <i class="fas fa-envelope"></i>
                <div>
                    <h4>Email</h4>
                    <p>halo@wanbubu.com</p>
                </div>
            </div>
            <div class="contact-card">
                <i class="fas fa-phone"></i>
                <div>
                    <h4>Telepon</h4>
                    <p>0812-3456-7890</p>
                </div>
            </div>
            <div class="contact-card">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <h4>Alamat</h4>
                    <p>Jl. Sehat Bahagia No. 123, Jakarta Selatan</p>
                </div>
            </div>
            <div class="contact-card">
                <i class="fas fa-clock"></i>
                <div>
                    <h4>Jam Operasional</h4>
                    <p>Senin - Sabtu: 08:00 - 20:00 WIB</p>
                </div>
            </div>
        </div>
    </div>
    
    <footer>
        <p>&copy; <?php echo date('Y'); ?> Wanbubu - Makanan Sehat. All rights reserved.</p>
    </footer>
    
    <script src="../assets/js/main.js"></script>
</body>
</html>