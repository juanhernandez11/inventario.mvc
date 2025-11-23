<?php

require_once __DIR__ . "/../models/Sale.php";
require_once __DIR__ . "/../models/Product.php";
require_once __DIR__ . "/AuthController.php";

class SaleController {

    public function index() {
        AuthController::requireLogin();
        
        $sale = new Sale();
        $sales = $sale->getAll();
        require __DIR__ . "/../views/sales.php";
    }

    public function create() {
        AuthController::requireLogin();
        
        if ($_POST) {
            $sale = new Sale();
            $product = new Product();
            
            // Registrar venta
            $sale->create($_POST['product_id'], $_POST['quantity'], $_POST['unit_price']);
            
            // Reducir stock
            $productData = $product->getById($_POST['product_id']);
            $newStock = $productData['stock'] - $_POST['quantity'];
            $product->update($_POST['product_id'], $productData['nombre'], $productData['precio'], $newStock, $productData['category_id']);
            
            header('Location: /inventario-mvc/public/index.php?url=Sale/index');
            exit;
        }
        
        $product = new Product();
        $products = $product->getAll();
        require __DIR__ . "/../views/sale_create.php";
    }
}