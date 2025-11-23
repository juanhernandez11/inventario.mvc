<?php
require_once __DIR__ . "/../../config/database.php";

class Product {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
        if (!$this->conn) {
            die("Error: No se pudo conectar a la base de datos");
        }
    }

    public function getAll() {
        // Verificar si existe la tabla categories
        try {
            $stmt = $this->conn->prepare("
                SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                ORDER BY p.id DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // Si no existe categories, usar consulta simple
            $stmt = $this->conn->prepare("SELECT *, 'Sin categoría' as category_name FROM products ORDER BY id DESC");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($name, $price, $stock, $category_id = 1) {
        $stmt = $this->conn->prepare("INSERT INTO products (nombre, precio, stock, category_id) VALUES (?, ?, ?, ?)");
        $result = $stmt->execute([$name, $price, $stock, $category_id]);
        
        if ($result) {
            // Generar código de barras automáticamente
            $productId = $this->conn->lastInsertId();
            $barcode = 'INV' . str_pad($productId, 6, '0', STR_PAD_LEFT);
            $this->conn->prepare("UPDATE products SET barcode = ? WHERE id = ?")->execute([$barcode, $productId]);
        }
        
        return $result;
    }

    public function update($id, $name, $price, $stock, $category_id = 1) {
        $stmt = $this->conn->prepare("UPDATE products SET nombre = ?, precio = ?, stock = ?, category_id = ? WHERE id = ?");
        return $stmt->execute([$name, $price, $stock, $category_id, $id]);
    }
    
    public function getByBarcode($barcode) {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE barcode = ?");
        $stmt->execute([$barcode]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function delete($id) {
        // Verificar si el producto tiene ventas
        $stmt = $this->conn->prepare("SELECT COUNT(*) as sales_count FROM sales WHERE product_id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['sales_count'] > 0) {
            // No eliminar, solo marcar como inactivo o retornar false
            return false;
        }
        
        // Si no tiene ventas, eliminar normalmente
        $stmt = $this->conn->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public function canDelete($id) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as sales_count FROM sales WHERE product_id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['sales_count'] == 0;
    }

    public function getTotalCount() {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM products");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getLowStock($minStock = 5) {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE stock <= ? ORDER BY stock ASC");
        $stmt->execute([$minStock]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTotalInventoryValue() {
        $stmt = $this->conn->prepare("SELECT SUM(precio * stock) as total_value FROM products");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total_value'] ?? 0;
    }

    public function search($search = '', $category = '', $lowStock = false, $orderBy = 'id', $orderDir = 'DESC') {
        $sql = "
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE 1=1
        ";
        
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND p.nombre LIKE ?";
            $params[] = "%$search%";
        }
        
        if (!empty($category)) {
            $sql .= " AND p.category_id = ?";
            $params[] = $category;
        }
        
        if ($lowStock) {
            $sql .= " AND p.stock <= 5";
        }
        
        $sql .= " ORDER BY p.$orderBy $orderDir";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}