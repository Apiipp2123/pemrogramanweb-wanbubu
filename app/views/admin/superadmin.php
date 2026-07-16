<?php
// ==============================================================================
// FILE: app/views/admin/superadmin.php
// Deskripsi: Manajemen Role Semua User dengan Gate Password Keamanan
// ==============================================================================

require_once __DIR__ . '/../../helpers/Session.php';

if (!Session::isAdmin()) {
    header('Location: login.php');
    exit;
}

// Mengambil koneksi database global dari admin.php
global $db;

$successMessage = '';
$errorMessage = '';

// 1. PROSES VERIFIKASI PASSWORD GATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gate_password'])) {
    if ($_POST['gate_password'] === 'admin123') {
        $_SESSION['superadmin_verified'] = true;
    } else {
        $errorMessage = 'Password SuperAdmin salah! Akses ditolak.';
    }
}

// 2. PROSES UPDATE ROLE VIA DROPDOWN (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_role') {
    // Pastikan user sudah terverifikasi password sebelum memproses update
    if (isset($_SESSION['superadmin_verified']) && $_SESSION['superadmin_verified'] === true) {
        $targetUserId = (int)$_POST['user_id'];
        $newRole = trim($_POST['role']);

        if ($targetUserId > 0 && !empty($newRole)) {
            try {
                // Query command ditulis dengan huruf kecil semua
                $query = "update users set role = :role where id = :id";
                $stmt = $db->prepare($query);
                $stmt->execute([
                    ':role' => $newRole,
                    ':id' => $targetUserId
                ]);
                $successMessage = "Role pengguna ID #{$targetUserId} berhasil diubah menjadi " . strtoupper($newRole) . ".";
            } catch (PDOException $e) {
                $errorMessage = "Gagal memperbarui role ke database: " . $e->getMessage();
            }
        }
    } else {
        $errorMessage = "Aksi ilegal. Anda belum memasukkan password gate.";
    }
}

// Cek status verifikasi saat ini
$isVerified = isset($_SESSION['superadmin_verified']) && $_SESSION['superadmin_verified'] === true;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SuperAdmin Control - Wanbubu</title>
    <link rel="stylesheet" href="/assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        .alert-box { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background-color: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; }
        .alert-danger { background-color: #fff5f5; color: #c62828; border: 1px solid #ffcdd2; }
        
        /* Style form password gate */
        .gate-container { max-width: 400px; margin: 80px auto; padding: 30px; background: #fff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); text-align: center; }
        .gate-icon { font-size: 48px; color: #e67e22; margin-bottom: 15px; }
        .input-gate { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 16px; margin-bottom: 15px; box-sizing: border-box; text-align: center; }
        .btn-gate { width: 100%; padding: 12px; background: #4CAF50; color: white; border: none; border-radius: 6px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.2s; }
        .btn-gate:hover { background: #388E3C; }

        /* Dropdown custom */
        .select-role { padding: 6px 12px; border-radius: 6px; border: 1px solid #ccc; background-color: #f9f9f9; font-weight: 500; outline: none; cursor: pointer; }
        .select-role:focus { border-color: #4CAF50; }
        
        .role-badge { display: inline-block; padding: 3px 8px; border-radius: 12px; font-size: 11px; font-weight: bold; text-transform: uppercase; margin-right: 5px; }
        .role-admin { background: #e8f5e9; color: #2e7d32; }
        .role-user { background: #e3f2fd; color: #1976d2; }
    </style>
</head>
<body>
    <div class="admin-container">
        
        <!-- SIDEBAR TETAP DI-LOAD AGAR TIDAK HILANG -->
        <?php 
        $sidebarPath = __DIR__ . '/../layouts/admin-sidebar.php';
        if(file_exists($sidebarPath)) { require_once $sidebarPath; }
        ?>
        
        <main class="main-content">
            <header class="content-header">
                <h1>🛡️ SuperAdmin Workspace</h1>
                <small class="text-muted">Manajemen mutasi tingkatan hak akses/role pengguna global</small>
            </header>

            <!-- Notifikasi Sistem -->
            <?php if (!empty($successMessage)): ?>
                <div class="alert-box alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMessage); ?></div>
            <?php endif; ?>
            <?php if (!empty($errorMessage)): ?>
                <div class="alert-box alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($errorMessage); ?></div>
            <?php endif; ?>

            <!-- ==================================================================
                 KONDISI 1: BELUM MASUKKAN PASSWORD GATE ("admin123")
                 ================================================================== -->
            <?php if (!$isVerified): ?>
                <div class="gate-container">
                    <div class="gate-icon"><i class="fas fa-lock"></i></div>
                    <h3>Area Terproteksi</h3>
                    <p class="text-muted" style="font-size: 13px; margin-bottom: 20px;">Silakan masukkan password rahasia SuperAdmin untuk membuka tabel modifikasi.</p>
                    
                    <form method="POST">
                        <input type="password" name="gate_password" class="input-gate" placeholder="••••••••" required autocomplete="off" autofocus>
                        <button type="submit" class="btn-gate">Buka Kunci Akses</button>
                    </form>
                </div>

            <!-- ==================================================================
                 KONDISI 2: SUDAH VERIFIKASI (TAMPILKAN TABEL DATA ALL USER)
                 ================================================================== -->
            <?php else: ?>
                <div class="card">
                    <div style="margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;">
                        <h3 style="margin: 0;"><i class="fas fa-users-cog"></i> Daftar Akun Terdaftar (Semua Role)</h3>
                        <span style="font-size: 12px; background: #fff3e0; color: #e65100; padding: 4px 10px; border-radius: 4px; font-weight: 600;">
                            Status Sesi: Terverifikasi
                        </span>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Lengkap</th>
                                    <th>Email</th>
                                    <th>Role Saat Ini</th>
                                    <th>Ubah Tingkatan Hak Akses</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                try {
                                    // Query mengambil data seluruh user tanpa memandang role (huruf kecil semua)
                                    $queryUsers = "select id, nama_lengkap, email, role from users order by id desc";
                                    $stmtUsers = $db->prepare($queryUsers);
                                    $stmtUsers->execute();
                                    $allUsers = $stmtUsers->fetchAll(PDO::FETCH_ASSOC);

                                    if (count($allUsers) > 0):
                                        foreach ($allUsers as $u):
                                            $badgeClass = ($u['role'] === 'admin') ? 'role-admin' : 'role-user';
                                ?>
                                            <tr>
                                                <td>#<?php echo $u['id']; ?></td>
                                                <td><strong><?php echo htmlspecialchars($u['nama_lengkap']); ?></strong></td>
                                                <td><?php echo htmlspecialchars($u['email']); ?></td>
                                                <td>
                                                    <span class="role-badge <?php echo $badgeClass; ?>">
                                                        <?php echo htmlspecialchars($u['role']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <!-- Form Dropdown Perubahan Role Otomatis -->
                                                    <form method="POST" style="margin: 0;" onchange="this.submit()">
                                                        <input type="hidden" name="action" value="update_role">
                                                        <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                                        
                                                        <select name="role" class="select-role">
                                                            <option value="user" <?php echo $u['role'] === 'user' ? 'selected' : ''; ?>>User / Pelanggan</option>
                                                            <option value="admin" <?php echo $u['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                                        </select>
                                                    </form>
                                                </td>
                                            </tr>
                                <?php 
                                        endforeach;
                                    else:
                                ?>
                                        <tr>
                                            <td colspan="5" style="text-align: center; color: #999; padding: 20px;">Tidak ada data user yang ditemukan.</td>
                                        </tr>
                                <?php 
                                    endif;
                                } catch (PDOException $e) {
                                    echo '<tr><td colspan="5" style="color:red;">Gagal memuat tabel data: ' . $e->getMessage() . '</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

        </main>
    </div>
</body>
</html>