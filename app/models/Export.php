<?php
require_once __DIR__ . "/../../config/database.php";

class Export {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function exportToCSV($data, $filename, $headers) {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // BOM para UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Headers
        fputcsv($output, $headers, ';');
        
        // Data
        foreach ($data as $row) {
            fputcsv($output, $row, ';');
        }
        
        fclose($output);
        exit;
    }

    public function exportProductsToCSV() {
        $stmt = $this->conn->prepare("
            SELECT p.id, p.nombre, p.barcode, c.name as categoria, p.precio, p.stock, p.created_at
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            ORDER BY p.id
        ");
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $data = [];
        foreach ($products as $product) {
            $data[] = [
                $product['id'],
                $product['nombre'],
                $product['barcode'],
                $product['categoria'] ?? 'Sin categoría',
                $product['precio'],
                $product['stock'],
                date('d/m/Y', strtotime($product['created_at']))
            ];
        }
        
        $headers = ['ID', 'Nombre', 'Código', 'Categoría', 'Precio', 'Stock', 'Fecha Creación'];
        $this->exportToCSV($data, 'productos_' . date('Y-m-d'), $headers);
    }

    public function exportSalesToCSV($startDate = null, $endDate = null) {
        $sql = "
            SELECT s.id, p.nombre as producto, s.quantity, s.unit_price, s.total, s.sale_date
            FROM sales s 
            LEFT JOIN products p ON s.product_id = p.id 
        ";
        
        $params = [];
        if ($startDate && $endDate) {
            $sql .= " WHERE DATE(s.sale_date) BETWEEN ? AND ?";
            $params = [$startDate, $endDate];
        }
        
        $sql .= " ORDER BY s.sale_date DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        $sales = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $data = [];
        foreach ($sales as $sale) {
            $data[] = [
                $sale['id'],
                $sale['producto'] ?? 'Producto eliminado',
                $sale['quantity'],
                $sale['unit_price'],
                $sale['total'],
                date('d/m/Y H:i', strtotime($sale['sale_date']))
            ];
        }
        
        $headers = ['ID', 'Producto', 'Cantidad', 'Precio Unit.', 'Total', 'Fecha'];
        $filename = 'ventas_' . ($startDate ? $startDate . '_' . $endDate : date('Y-m-d'));
        $this->exportToCSV($data, $filename, $headers);
    }

    public function backupDatabase() {
        $tables = ['users', 'categories', 'products', 'sales'];
        $backup = "-- Backup de InventarioPro - " . date('Y-m-d H:i:s') . "\n\n";
        
        foreach ($tables as $table) {
            // Estructura de la tabla
            $stmt = $this->conn->prepare("SHOW CREATE TABLE $table");
            $stmt->execute();
            $create = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $backup .= "-- Estructura de tabla $table\n";
            $backup .= "DROP TABLE IF EXISTS `$table`;\n";
            $backup .= $create['Create Table'] . ";\n\n";
            
            // Datos de la tabla
            $stmt = $this->conn->prepare("SELECT * FROM $table");
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (!empty($rows)) {
                $backup .= "-- Datos de tabla $table\n";
                $backup .= "INSERT INTO `$table` VALUES\n";
                
                $values = [];
                foreach ($rows as $row) {
                    $rowValues = [];
                    foreach ($row as $value) {
                        $rowValues[] = $value === null ? 'NULL' : "'" . addslashes($value) . "'";
                    }
                    $values[] = '(' . implode(', ', $rowValues) . ')';
                }
                
                $backup .= implode(",\n", $values) . ";\n\n";
            }
        }
        
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="backup_inventario_' . date('Y-m-d_H-i-s') . '.sql"');
        echo $backup;
        exit;
    }
}