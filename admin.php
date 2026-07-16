<?php
// ==============================================================================
// FILE: admin.php (MURNI ROUTER - LAYOUT ASLI SEMULA)
// ==============================================================================

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/app/helpers/Session.php';

// 1. Muat file database bawaan proyek Anda
$dbConfigPath = __DIR__ . '/app/config/Database.php'; 
if (file_exists($dbConfigPath)) {
    require_once $dbConfigPath;
}

$db = null;
// 2. Coba ambil koneksi menggunakan class bawaan
if (class_exists('Database')) {
    try {
        $database = new Database();
        if (method_exists($database, 'connect')) {
            $db = $database->connect();
        } elseif (method_exists($database, 'getConnection')) {
            $db = $database->getConnection();
        } elseif (property_exists($database, 'db')) {
            $db = $database->db;
        } elseif (property_exists($database, 'conn')) {
            $db = $database->conn;
        }
    } catch (Exception $e) {
        // Abaikan error di sini untuk lanjut ke fallback di bawah
    }
}

// 3. FALLBACK: Buat koneksi PDO langsung jika di atas gagal
if ($db === null) {
    $host = 'sql313.infinityfree.com';
    $dbname = 'if0_42398284_wanbubu'; 
    $username = 'if0_42398284';          
    $password = 'YxmB6iNlXB9KT0p';          

    try {
        $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Koneksi Database Gagal: " . $e->getMessage());
    }
}

Session::start();

if(!Session::isAdmin()) {
    header('Location: login.php');
    exit;
}

// Inisialisasi model Order secara global dengan variabel $db
if (file_exists(__DIR__ . '/app/models/Order.php')) {
    require_once __DIR__ . '/app/models/Order.php';
    global $orderModel;
    $orderModel = new Order($db);
}

$page = $_GET['page'] ?? 'dashboard';

// Jalankan sistem switch-case router tanpa modifikasi HTML tambahan
switch($page) {
    case 'products':
        require_once __DIR__ . '/app/controllers/ProductController.php';
        $controller = new ProductController();
        $action = $_GET['action'] ?? 'index';
        if(method_exists($controller, $action)) {
            $controller->$action();
        } else {
            $controller->index();
        }
        break;
        
    case 'orders':
        require_once __DIR__ . '/app/views/admin/orders.php';
        break;
        
    case 'categories':
        require_once __DIR__ . '/app/views/admin/categories.php';
        break;
        
    case 'customers':
        require_once __DIR__ . '/app/views/admin/customers.php';
        break;
        
    case 'reviews':
        require_once __DIR__ . '/app/views/admin/reviews.php';
        break;
        
    case 'settings':
        require_once __DIR__ . '/app/views/admin/settings.php';
        break;
    
    case 'superadmin':
        require_once __DIR__ . '/app/views/admin/superadmin.php';
        break;
        
    default:
        require_once __DIR__ . '/app/views/admin/dashboard.php';
        break;
}