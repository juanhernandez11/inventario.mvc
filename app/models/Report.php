<?php
require_once __DIR__ . "/../../config/database.php";

class Report {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
        if (!$this->conn) {
            die("Error: No se pudo conectar a la base de datos");
        }
    }

    public function getSalesByDate($startDate, $endDate) {
        $stmt = $this->conn->prepare("
            SELECT DATE(sale_date) as date, SUM(total) as daily_total, COUNT(*) as sales_count
            FROM sales 
            WHERE DATE(sale_date) BETWEEN ? AND ?
            GROUP BY DATE(sale_date)
            ORDER BY date DESC
        ");
        $stmt->execute([$startDate, $endDate]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTopProducts($limit = 10) {
        $stmt = $this->conn->prepare("
            SELECT p.nombre, SUM(s.quantity) as total_sold, SUM(s.total) as revenue
            FROM sales s
            JOIN products p ON s.product_id = p.id
            GROUP BY s.product_id, p.nombre
            ORDER BY total_sold DESC
            LIMIT " . (int)$limit
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMonthlyRevenue() {
        $stmt = $this->conn->prepare("
            SELECT 
                YEAR(sale_date) as year,
                MONTH(sale_date) as month,
                MONTHNAME(sale_date) as month_name,
                SUM(total) as monthly_total,
                COUNT(*) as sales_count
            FROM sales 
            WHERE sale_date >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY YEAR(sale_date), MONTH(sale_date)
            ORDER BY year DESC, month DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProfitAnalysis() {
        $stmt = $this->conn->prepare("
            SELECT 
                p.nombre,
                p.precio as cost_price,
                AVG(s.unit_price) as avg_sell_price,
                SUM(s.quantity) as units_sold,
                SUM(s.total) as total_revenue,
                SUM(s.quantity * p.precio) as total_cost,
                SUM(s.total) - SUM(s.quantity * p.precio) as profit
            FROM sales s
            JOIN products p ON s.product_id = p.id
            GROUP BY s.product_id, p.nombre, p.precio
            ORDER BY profit DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}