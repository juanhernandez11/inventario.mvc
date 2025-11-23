<?php

require_once __DIR__ . "/../models/Product.php";
require_once __DIR__ . "/../models/Sale.php";
require_once __DIR__ . "/AuthController.php";

class DashboardController {

    public function index() {
        AuthController::requireLogin();
        
        $product = new Product();
        $sale = new Sale();
        
        // Estadísticas básicas
        $totalProducts = $product->getTotalCount();
        $lowStockProducts = $product->getLowStock();
        $totalValue = $product->getTotalInventoryValue();
        $todaySales = $sale->getTodayTotal();
        
        require __DIR__ . "/../views/dashboard.php";
    }
}