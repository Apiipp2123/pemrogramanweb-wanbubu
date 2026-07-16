<?php

class Order {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    // Mengambil semua data pesanan untuk halaman list admin
    public function getAll() {
        $query = "select o.*, u.nama_lengkap 
                  from orders o 
                  left join users u on o.user_id = u.id 
                  order by o.created_at desc";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil detail satu pesanan berdasarkan ID
    public function getById($id) {
        $query = "select o.*, u.nama_lengkap, u.email 
                  from orders o 
                  left join users u on o.user_id = u.id 
                  where o.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Memperbarui status pesanan (Aksi Admin)
    public function updateStatus($id, $status) {
        $query = "update orders set status = :status, updated_at = now() where id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':status', strtolower($status), PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Menghitung total seluruh pesanan untuk Dashboard
    public function countAll() {
        $query = "select count(*) as total from orders";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? (int)$row['total'] : 0;
    }

    // Menghitung total pendapatan dari pesanan yang 'selesai' untuk Dashboard
    public function totalRevenue() {
        $query = "select sum(total_harga) as total from orders where status = 'selesai'";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? (float)$row['total'] : 0;
    }

    // Mengambil data pesanan terbaru untuk tabel Dashboard
    public function getRecent($limit = 5) {
        $query = "select o.*, u.nama_lengkap 
                  from orders o 
                  left join users u on o.user_id = u.id 
                  order by o.created_at desc 
                  limit :limit";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil data tren penjualan harian untuk Chart/Grafik Dashboard
    public function getSalesData($days = 30) {
        $query = "select date(created_at) as tgl, sum(total_harga) as total 
                  from orders 
                  where status = 'selesai' 
                    and created_at >= date_sub(curdate(), interval :days day)
                  group by date(created_at)
                  order by tgl asc";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':days', (int)$days, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Menghitung jumlah pesanan per status kelompok untuk Donut/Pie Chart Dashboard
    public function getStatusCounts() {
        $query = "select status, count(*) as jumlah from orders group by status";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $counts = [
            'menunggu' => 0,
            'diproses' => 0,
            'dikirim' => 0,
            'selesai' => 0,
            'dibatalkan' => 0
        ];
        
        foreach ($results as $row) {
            $status = strtolower($row['status']);
            if (array_key_exists($status, $counts)) {
                $counts[$status] = (int)$row['jumlah'];
            }
        }
        return $counts;
    }
}