<?php

require_once __DIR__ . "/../models/Export.php";
require_once __DIR__ . "/AuthController.php";

class ExportController {

    public function index() {
        AuthController::requireLogin();
        require __DIR__ . "/../views/export.php";
    }

    public function products() {
        AuthController::requireLogin();
        
        $export = new Export();
        $export->exportProductsToCSV();
    }

    public function sales() {
        AuthController::requireLogin();
        
        $startDate = $_GET['start_date'] ?? null;
        $endDate = $_GET['end_date'] ?? null;
        
        $export = new Export();
        $export->exportSalesToCSV($startDate, $endDate);
    }

    public function backup() {
        AuthController::requireAdmin(); // Solo admins pueden hacer backup
        
        $export = new Export();
        $export->backupDatabase();
    }

    public function pdf() {
        AuthController::requireLogin();
        
        $type = $_GET['type'] ?? 'products';
        
        if ($type === 'products') {
            $this->generateProductsPDF();
        } else {
            $this->generateSalesPDF();
        }
    }

    private function generateProductsPDF() {
        require_once __DIR__ . "/../models/Product.php";
        
        $product = new Product();
        $products = $product->getAll();
        
        // HTML para PDF
        $html = $this->getProductsPDFHTML($products);
        
        header('Content-Type: text/html; charset=utf-8');
        echo $html;
        echo '<script>window.print();</script>';
    }

    private function getProductsPDFHTML($products) {
        $totalValue = array_sum(array_map(function($p) { return $p['precio'] * $p['stock']; }, $products));
        
        return '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>Reporte de Productos</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .header { text-align: center; margin-bottom: 30px; }
                table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                th, td { padding: 8px; text-align: left; border: 1px solid #ddd; }
                th { background-color: #f2f2f2; }
                .total { font-weight: bold; background-color: #e9ecef; }
                .low-stock { background-color: #ffebee; }
                @media print { .no-print { display: none; } }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>📦 InventarioPro</h1>
                <h2>Reporte de Productos</h2>
                <p>Generado el: ' . date('d/m/Y H:i') . '</p>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Código</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Valor Total</th>
                    </tr>
                </thead>
                <tbody>' .
                implode('', array_map(function($p) {
                    $class = $p['stock'] <= 5 ? 'low-stock' : '';
                    return '<tr class="' . $class . '">
                        <td>' . $p['id'] . '</td>
                        <td>' . $p['nombre'] . '</td>
                        <td>' . ($p['barcode'] ?? 'INV' . str_pad($p['id'], 6, '0', STR_PAD_LEFT)) . '</td>
                        <td>' . ($p['category_name'] ?? 'Sin categoría') . '</td>
                        <td>$' . number_format($p['precio'], 2) . '</td>
                        <td>' . $p['stock'] . ($p['stock'] <= 5 ? ' ⚠️' : '') . '</td>
                        <td>$' . number_format($p['precio'] * $p['stock'], 2) . '</td>
                    </tr>';
                }, $products)) . '
                </tbody>
                <tfoot>
                    <tr class="total">
                        <td colspan="6"><strong>VALOR TOTAL DEL INVENTARIO:</strong></td>
                        <td><strong>$' . number_format($totalValue, 2) . '</strong></td>
                    </tr>
                </tfoot>
            </table>
            
            <div class="no-print">
                <button onclick="window.print()">🖨️ Imprimir</button>
                <button onclick="window.close()">❌ Cerrar</button>
            </div>
        </body>
        </html>';
    }
}