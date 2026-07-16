<?php
require_once __DIR__ . '/../app/helpers/Session.php';
require_once __DIR__ . '/../app/models/Product.php';

Session::start();

$productModel = new Product();
$products = $productModel->getAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Produk - Wanbubu</title>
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
    
    <!-- Products -->
    <div class="container">
        <h2>🛍️ Semua Produk</h2>
        <p class="subtitle">Temukan makanan sehat pilihan untuk Anda</p>
        
        <?php if(count($products) > 0): ?>
        <div class="products-grid">
            <?php foreach($products as $p): ?>
            <div class="product-card">
                <div class="product-image">
                    <?php if(!empty($p['gambar']) && $p['gambar'] != 'default-product.jpg'): ?>
                    <img src="../uploads/products/<?php echo htmlspecialchars($p['gambar']); ?>" alt="<?php echo htmlspecialchars($p['nama']); ?>">
                    <?php else: ?>
                    <div class="placeholder">🥬</div>
                    <?php endif; ?>
                </div>
                <div class="product-info">
                    <div class="category"><?php echo htmlspecialchars($p['kategori_nama'] ?? 'Umum'); ?></div>
                    <h3>
                        <a href="product-detail.php?slug=<?php echo $p['slug']; ?>">
                            <?php echo htmlspecialchars($p['nama']); ?>
                        </a>
                    </h3>
                    <div class="price">Rp <?php echo number_format($p['harga'], 0, ',', '.'); ?></div>
                    
                    <?php if($p['rating'] > 0): ?>
                    <div class="rating">⭐ <?php echo $p['rating']; ?> (<?php echo $p['total_rating']; ?>)</div>
                    <?php endif; ?>
                    
                    <div class="stock <?php echo $p['stok'] > 0 ? 'available' : 'empty'; ?>">
                        <?php echo $p['stok'] > 0 ? '✅ Stok: ' . $p['stok'] : '❌ Stok habis'; ?>
                    </div>
                    
                    <div class="btn-group-actions">
                        <?php if($p['stok'] > 0): ?>
                        <button class="btn btn-primary" onclick="addToCart(<?php echo $p['id']; ?>)">
                            <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                        </button>
                        <?php endif; ?>
                        <a href="product-detail.php?slug=<?php echo $p['slug']; ?>" class="btn btn-outline">Lihat Detail</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-box-open"></i>
            <h3>Belum ada produk</h3>
            <p>Produk akan segera hadir!</p>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Footer -->
    <footer>
        <p>&copy; <?php echo date('Y'); ?> Wanbubu - Makanan Sehat. All rights reserved.</p>
    </footer>
    
    <script src="../assets/js/main.js"></script>
</body>
</html>