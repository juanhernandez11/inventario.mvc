<?php
require_once __DIR__ . "/../../config/database.php";

class Sale {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
        if (!$this->conn) {
            die("Error: No se pudo conectar a la base de datos");
        }
    }

    public function create($product_id, $quantity, $unit_price) {
        $total = $quantity * $unit_price;
        $stmt = $this->conn->prepare("INSERT INTO sales (product_id, quantity, unit_price, total, sale_date) VALUES (?, ?, ?, ?, NOW())");
        return $stmt->execute([$product_id, $quantity, $unit_price, $total]);
    }

    public function getAll() {
        $stmt = $this->conn->prepare("
            SELECT s.*, p.nombre as product_name 
            FROM sales s 
            LEFT JOIN products p ON s.product_id = p.id 
            ORDER BY s.sale_date DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTodayTotal() {
        $stmt = $this->conn->prepare("SELECT SUM(total) as today_total FROM sales WHERE DATE(sale_date) = CURDATE()");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['today_total'] ?? 0;
    }
}