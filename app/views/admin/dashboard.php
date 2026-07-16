<?php
require_once __DIR__ . '/../../../app/models/Product.php';
require_once __DIR__ . '/../../../app/models/Order.php';
require_once __DIR__ . '/../../../app/models/User.php';
require_once __DIR__ . '/../../../app/helpers/Session.php';

// Pastikan Session tidak di-start ganda jika sudah aktif
if (session_status() === PHP_SESSION_NONE) {
    Session::start();
}
Session::requireAdmin();

// Mengambil variabel $db global dari file admin.php
global $db;

// Inisialisasi model dengan melemparkan koneksi database $db secara valid
$productModel = new Product($db);
$orderModel = new Order($db);
$userModel = new User($db);

$totalProducts = method_exists($productModel, 'countAll') ? $productModel->countAll() : 0;
$totalOrders   = method_exists($orderModel, 'countAll') ? $orderModel->countAll() : 0;
$totalRevenue  = method_exists($orderModel, 'totalRevenue') ? $orderModel->totalRevenue() : 0;
$totalUsers    = method_exists($userModel, 'countUsers') ? $userModel->countUsers() : 0;
$recentOrders  = method_exists($orderModel, 'getRecent') ? $orderModel->getRecent(5) : [];
$salesData     = method_exists($orderModel, 'getSalesData') ? $orderModel->getSalesData(30) : [];

$statusCounts = method_exists($orderModel, 'getStatusCounts') ? $orderModel->getStatusCounts() : [
    'menunggu' => 0, 'diproses' => 0, 'dikirim' => 0, 'selesai' => 0, 'dibatalkan' => 0
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Wanbubu</title>
    <link class="styles" rel="stylesheet" href="/assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="admin-container">
        <?php 
        $sidebarPath = __DIR__ . '/../layouts/admin-sidebar.php';
        if(file_exists($sidebarPath)) {
            require_once $sidebarPath;
        } else {
            echo '<div style="background:red;color:white;padding:20px;">File sidebar tidak ditemukan!</div>';
        }
        ?>
        <main class="main-content">
            <header class="content-header">
                <div>
                    <h1>📊 Dashboard</h1>
                    <p class="text-muted">Selamat datang, <?php echo htmlspecialchars(Session::get('nama_lengkap') ?? 'Admin'); ?></p>
                </div>
                <div>
                    <span class="text-muted"><?php echo date('d M Y'); ?></span>
                </div>
            </header>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-shopping-cart"></i></div>
                    <div class="stat-info">
                        <h3><?php echo htmlspecialchars($totalOrders); ?></h3>
                        <p>Total Pesanan</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange"><i class="fas fa-money-bill-wave"></i></div>
                    <div class="stat-info">
                        <h3>Rp <?php echo number_format($totalRevenue, 0, ',', '.'); ?></h3>
                        <p>Total Pendapatan</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="fas fa-box"></i></div>
                    <div class="stat-info">
                        <h3><?php echo htmlspecialchars($totalProducts); ?></h3>
                        <p>Total Produk</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple"><i class="fas fa-users"></i></div>
                    <div class="stat-info">
                        <h3><?php echo htmlspecialchars($totalUsers); ?></h3>
                        <p>Pelanggan</p>
                    </div>
                </div>
            </div>
            
            <div class="charts-grid">
                <div class="chart-card">
                    <h3>📈 Penjualan (30 Hari Terakhir)</h3>
                    <div style="position: relative; height:280px; width: 100%;">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
                <div class="chart-card">
                    <h3>📋 Status Pesanan</h3>
                    <div style="position: relative; height:280px; width: 100%;">
                        <canvas id="orderChart"></canvas>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3>🛒 Pesanan Terbaru</h3>
                    <a href="/admin.php?page=orders" class="btn btn-primary btn-sm">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>No. Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(is_array($recentOrders) && count($recentOrders) > 0): ?>
                                <?php foreach($recentOrders as $o): 
                                    $statusLabels = [
                                        'menunggu'   => ['Menunggu', 'badge-warning'],
                                        'diproses'   => ['Diproses', 'badge-info'],
                                        'dikirim'    => ['Dikirim', 'badge-primary'],
                                        'selesai'    => ['Selesai', 'badge-success'],
                                        'dibatalkan' => ['Dibatalkan', 'badge-danger']
                                    ];
                                    $s = $statusLabels[$o['status'] ?? ''] ?? ['-', ''];
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($o['order_number'] ?? ''); ?></strong></td>
                                    <td><?php echo htmlspecialchars($o['nama_lengkap'] ?? 'Tamu'); ?></td>
                                    <td>Rp <?php echo number_format($o['total_harga'] ?? 0, 0, ',', '.'); ?></td>
                                    <td><span class="badge <?php echo htmlspecialchars($s[1]); ?>"><?php echo htmlspecialchars($s[0]); ?></span></td>
                                    <td><?php echo !empty($o['created_at']) ? date('d M Y', strtotime($o['created_at'])) : '-'; ?></td>
                                    <td>
                                        <a href="/admin.php?page=orders&view=<?php echo htmlspecialchars($o['id'] ?? ''); ?>" class="btn btn-info btn-sm">Lihat</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state" style="text-align:center; padding:20px;">
                                            <i class="fas fa-inbox" style="font-size:40px; color:#ccc;"></i>
                                            <h4>Belum ada pesanan</h4>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    
    <script>
    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: [<?php 
                $labels = []; $totals = [];
                if(is_array($salesData) && count($salesData) > 0) {
                    foreach($salesData as $d) {
                        if (!empty($d['tgl'])) {
                            $labels[] = "'" . date('d M', strtotime($d['tgl'])) . "'";
                            $totals[] = (float)$d['total'];
                        }
                    }
                }
                if (empty($labels)) {
                    $labels = ["'Belum ada data'"]; $totals = [0]; 
                }
                echo implode(',', $labels);
            ?>],
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: [<?php echo implode(',', $totals); ?>],
                borderColor: '#4CAF50',
                backgroundColor: 'rgba(76, 175, 80, 0.1)',
                tension: 0.4, fill: true, borderWidth: 2
            }]
        },
        options: {
            responsive: true, 
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
    
    new Chart(document.getElementById('orderChart'), {
        type: 'doughnut',
        data: {
            labels: ['Menunggu', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'],
            datasets: [{
                data: [
                    <?php echo (int)($statusCounts['menunggu'] ?? 0); ?>, 
                    <?php echo (int)($statusCounts['diproses'] ?? 0); ?>, 
                    <?php echo (int)($statusCounts['dikirim'] ?? 0); ?>, 
                    <?php echo (int)($statusCounts['selesai'] ?? 0); ?>, 
                    <?php echo (int)($statusCounts['dibatalkan'] ?? 0); ?>
                ],
                backgroundColor: ['#ffc107', '#17a2b8', '#007bff', '#28a745', '#dc3545'],
                borderWidth: 2, 
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true, 
            maintainAspectRatio: false,
            plugins: { 
                legend: { 
                    position: 'bottom',
                    labels: { boxWidth: 12, padding: 10 }
                } 
            }
        }
    });
    </script>
</body>
</html>