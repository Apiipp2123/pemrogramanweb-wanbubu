<?php
// Impor file konfigurasi database dan model Order Anda
require_once '../../config/database.php'; // Sesuaikan path koneksi database proyek Anda
require_once '../models/Order.php';

// Inisialisasi koneksi dan model objek
$db = Database::connect(); // Sesuaikan dengan cara instansiasi DB Anda
$orderModel = new Order($db);

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action === 'update_status' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
    $newStatus = isset($_POST['status']) ? trim($_POST['status']) : '';

    if ($orderId > 0 && !empty($newStatus)) {
        // Panggil method update yang sudah dibuat di Order.php
        $success = $orderModel->updateStatus($orderId, $newStatus);
        
        if ($success) {
            // Berhasil diubah, kembalikan ke halaman view detail admin semula
            header("location: /admin.php?page=orders&view=" . $orderId . "&status=success");
            exit();
        }
    }
    
    // Fallback jika gagal operasi kueri
    header("location: /admin.php?page=orders&status=failed");
    exit();
}