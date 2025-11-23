<?php

require_once __DIR__ . "/../models/Product.php";
require_once __DIR__ . "/../models/Category.php";
require_once __DIR__ . "/AuthController.php";

class ProductController {

    public function index() {
        AuthController::requireLogin();
        
        $product = new Product();
        $category = new Category();
        
        // Obtener parámetros de búsqueda
        $search = $_GET['search'] ?? '';
        $categoryFilter = $_GET['category'] ?? '';
        $lowStock = isset($_GET['low_stock']);
        $orderBy = $_GET['order_by'] ?? 'id';
        $orderDir = $_GET['order_dir'] ?? 'DESC';
        
        // Usar búsqueda si hay filtros, sino getAll
        if (!empty($search) || !empty($categoryFilter) || $lowStock || $orderBy !== 'id') {
            $products = $product->search($search, $categoryFilter, $lowStock, $orderBy, $orderDir);
        } else {
            $products = $product->getAll();
        }
        
        $categories = $category->getAll();
        require __DIR__ . "/../views/products/index_new.php";
    }

    public function create() {
        AuthController::requireLogin();
        
        if ($_POST) {
            $product = new Product();
            $product->create($_POST['name'], $_POST['price'], $_POST['stock'], $_POST['category_id']);
            header('Location: /inventario-mvc/public/index.php?url=Product/index');
            exit;
        }
        $category = new Category();
        $categories = $category->getAll();
        require __DIR__ . "/../views/products/create.php";
    }

    public function edit() {
        AuthController::requireLogin();
        
        $product = new Product();
        $category = new Category();
        $id = $_GET['id'] ?? null;
        
        if ($_POST) {
            $product->update($id, $_POST['name'], $_POST['price'], $_POST['stock'], $_POST['category_id']);
            header('Location: /inventario-mvc/public/index.php?url=Product/index');
            exit;
        }
        
        $productData = $product->getById($id);
        $categories = $category->getAll();
        require __DIR__ . "/../views/products/edit.php";
    }

    public function delete() {
        AuthController::requireAdmin(); // Solo admins pueden eliminar
        
        $product = new Product();
        $id = $_GET['id'] ?? null;
        
        if (!$product->canDelete($id)) {
            // Redirigir con mensaje de error
            header('Location: /inventario-mvc/public/index.php?url=Product/index&error=cannot_delete');
            exit;
        }
        
        $result = $product->delete($id);
        if ($result) {
            header('Location: /inventario-mvc/public/index.php?url=Product/index&success=deleted');
        } else {
            header('Location: /inventario-mvc/public/index.php?url=Product/index&error=delete_failed');
        }
        exit;
    }
}
