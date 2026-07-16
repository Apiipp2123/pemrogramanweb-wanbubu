<?php
// ==============================================================================
// FILE: app/views/admin/orders.php
// Deskripsi: Halaman Manajemen Pesanan dengan Template Asli Ber-sidebar
// ==============================================================================

require_once __DIR__ . '/../../helpers/Session.php';
require_once __DIR__ . '/../../models/Order.php';

// Proteksi keamanan di tingkat view
if(!Session::isAdmin()) {
    header('Location: login.php');
    exit;
}

$successMessage = '';
$errorMessage = '';

// SISTEM HANDLER: Memproses Aksi Perubahan Status (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $orderId = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
    $newStatus = isset($_POST['status']) ? trim($_POST['status']) : '';

    if ($orderId > 0 && !empty($newStatus)) {
        // Gunakan method model Order yang sudah di-load
        $isUpdated = $orderModel->updateStatus($orderId, $newStatus);
        
        if ($isUpdated) {
            $successMessage = "Status pesanan #{$orderId} berhasil diperbarui menjadi " . strtoupper($newStatus) . "!";
        } else {
            $errorMessage = "Gagal memperbarui status pesanan ke database.";
        }
    } else {
        $errorMessage = "Data parameter input tidak valid.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - Admin Wanbubu</title>
    <!-- CSS Bawaan Template Wanbubu -->
    <link rel="stylesheet" href="/assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Tambahan Style Khusus Elemen Pesanan agar Menyatu dengan Tema Hijau -->
    <style>
        .alert-box { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background-color: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; }
        .alert-danger { background-color: #fff5f5; color: #c62828; border: 1px solid #ffcdd2; }
        
        .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; text-transform: uppercase; display: inline-block; }
        .status-menunggu { background: #fff3e0; color: #f57c00; }
        .status-diproses { background: #e3f2fd; color: #1976d2; }
        .status-dikirim { background: #f3e5f5; color: #7b1fa2; }
        .status-selesai { background: #e8f5e9; color: #388e3c; }
        .status-dibatalkan { background: #ffebee; color: #d32f2f; }
        
        .btn-view { padding: 6px 12px; background: transparent; color: #4CAF50; border: 1px solid #4CAF50; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; transition: 0.2s; }
        .btn-view:hover { background: #4CAF50; color: white; }
        
        .btn-save-status { padding: 8px 16px; background: #4CAF50; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; }
        .btn-save-status:hover { background: #388E3C; }
        
        .select-status { padding: 8px 12px; border-radius: 6px; border: 1px solid #ccc; font-size: 14px; outline: none; }
        .detail-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .detail-table td { padding: 10px; border-bottom: 1px solid #eee; }
    </style>
</head>
<body>
    <div class="admin-container">
        
        <!-- MEMANGGIL SIDEBAR TEMPLATE ASLI WANBUBU -->
        <?php require_once __DIR__ . '/../layouts/admin-sidebar.php'; ?>
        
        <main class="main-content">
            <header class="content-header">
                <h1>📦 Kelola Pesanan Masuk</h1>
                <small class="text-muted">Proses & update status pesanan pelanggan</small>
            </header>
            
            <!-- Alert Notifikasi Sistem -->
            <?php if (!empty($successMessage)): ?>
                <div class="alert-box alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMessage); ?></div>
            <?php endif; ?>

            <?php if (!empty($errorMessage)): ?>
                <div class="alert-box alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($errorMessage); ?></div>
            <?php endif; ?>

            <!-- ==================================================================
                 VIEW DETAIL TRANSAKSI (JIKA TOMBOL LIHAT DIKLIK)
                 ================================================================== -->
            <?php if (isset($_GET['view'])): ?>
                <?php 
                $viewId = (int)$_GET['view'];
                $order = $orderModel->getById($viewId);
                ?>
                
                <?php if ($order): ?>
                    <div class="card" style="margin-bottom: 30px; border-left: 4px solid #4CAF50;">
                        <h3 style="margin-bottom: 15px;"><i class="fas fa-receipt"></i> Detail Pesanan #<?php echo $order['id']; ?></h3>
                        
                        <table class="detail-table">
                            <tr>
                                <td style="width: 20%; font-weight: bold;">Nama Pelanggan</td>
                                <td>: <?php echo htmlspecialchars($order['nama_lengkap']); ?></td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold;">Total Belanja</td>
                                <td style="color: #388e3c; font-weight: bold;">: Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold;">Waktu Masuk</td>
                                <td>: <?php echo htmlspecialchars($order['created_at']); ?></td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold;">Status Saat Ini</td>
                                <td>: <span class="status-badge status-<?php echo strtolower($order['status']); ?>"><?php echo htmlspecialchars($order['status']); ?></span></td>
                            </tr>
                        </table>

                        <!-- Form Update Status Singel Terintegrasi -->
                        <form method="POST" style="background: #fdfdfd; padding: 15px; border-radius: 8px; display: flex; align-items: center; gap: 10px;">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                            
                            <strong>Ubah Status Ke:</strong>
                            <select name="status" class="select-status">
                                <option value="menunggu" <?php echo $order['status'] == 'menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                                <option value="diproses" <?php echo $order['status'] == 'diproses' ? 'selected' : ''; ?>>Diproses</option>
                                <option value="dikirim" <?php echo $order['status'] == 'dikirim' ? 'selected' : ''; ?>>Dikirim</option>
                                <option value="selesai" <?php echo $order['status'] == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                                <option value="dibatalkan" <?php echo $order['status'] == 'dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                            </select>
                            
                            <button type="submit" class="btn-save-status">Simpan Perubahan</button>
                            <a href="admin.php?page=orders" style="margin-left: auto; color: #666; text-decoration: none;">Tutup Detail ×</a>
                        </form>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- ==================================================================
                 TABEL UTAMA DATA ORDERS
                 ================================================================== -->
            <div class="card">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Total Pembayaran</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $allOrders = $orderModel->getAll();
                            if (count($allOrders) > 0):
                                foreach ($allOrders as $row): 
                                ?>
                                    <tr>
                                        <td><strong>#<?php echo $row['id']; ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                        <td><strong>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></strong></td>
                                        <td>
                                            <span class="status-badge status-<?php echo strtolower($row['status']); ?>">
                                                <?php echo htmlspecialchars($row['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                                        <td style="text-align: center;">
                                            <a href="admin.php?page=orders&view=<?php echo $row['id']; ?>" class="btn-view">
                                                <i class="fas fa-eye"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                <?php 
                                endforeach;
                            else: 
                            ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; color: #999; padding: 30px;">
                                        Belum ada data transaksi masuk.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
        </main>
    </div>
</body>
</html>