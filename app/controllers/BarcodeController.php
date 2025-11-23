<?php

require_once __DIR__ . "/../models/Product.php";
require_once __DIR__ . "/../models/Barcode.php";
require_once __DIR__ . "/AuthController.php";

class BarcodeController {

    public function generate() {
        AuthController::requireLogin();
        
        $id = $_GET['id'] ?? null;
        if (!$id) {
            die("ID de producto requerido");
        }
        
        $product = new Product();
        $productData = $product->getById($id);
        
        if (!$productData) {
            die("Producto no encontrado");
        }
        
        // Si no tiene código de barras, generarlo
        if (empty($productData['barcode'])) {
            $barcode = Barcode::generateCode('INV', $id);
            $product->conn->prepare("UPDATE products SET barcode = ? WHERE id = ?")->execute([$barcode, $id]);
            $productData['barcode'] = $barcode;
        }
        
        header('Content-Type: image/svg+xml');
        echo Barcode::generate($productData['barcode']);
    }
    
    public function search() {
        AuthController::requireLogin();
        
        if ($_POST) {
            $barcode = trim($_POST['barcode']);
            $product = new Product();
            $productData = $product->getByBarcode($barcode);
            
            if ($productData) {
                // Redirigir a editar producto
                header("Location: /inventario-mvc/public/index.php?url=Product/edit&id=" . $productData['id']);
                exit;
            } else {
                $error = "Producto no encontrado con código: $barcode";
            }
        }
        
        require __DIR__ . "/../views/barcode_search.php";
    }
    
    public function quickSale() {
        AuthController::requireLogin();
        
        if ($_POST) {
            $barcode = trim($_POST['barcode']);
            $quantity = (int)($_POST['quantity'] ?? 1);
            
            $product = new Product();
            $productData = $product->getByBarcode($barcode);
            
            if ($productData && $productData['stock'] >= $quantity) {
                // Redirigir a crear venta con datos prellenados
                $url = "/inventario-mvc/public/index.php?url=Sale/create&product_id=" . $productData['id'] . "&quantity=$quantity";
                header("Location: $url");
                exit;
            } else {
                $error = $productData ? "Stock insuficiente" : "Producto no encontrado";
            }
        }
        
        require __DIR__ . "/../views/quick_sale.php";
    }
}