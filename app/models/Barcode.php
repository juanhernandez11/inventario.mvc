<?php

class Barcode {
    
    public static function generate($code, $width = 200, $height = 50) {
        // Generar código de barras simple en SVG
        $bars = self::generateBars($code);
        
        $svg = '<svg width="' . $width . '" height="' . $height . '" xmlns="http://www.w3.org/2000/svg">';
        $svg .= '<rect width="100%" height="100%" fill="white"/>';
        
        $barWidth = $width / strlen($bars);
        $x = 0;
        
        for ($i = 0; $i < strlen($bars); $i++) {
            if ($bars[$i] == '1') {
                $svg .= '<rect x="' . $x . '" y="5" width="' . $barWidth . '" height="' . ($height - 20) . '" fill="black"/>';
            }
            $x += $barWidth;
        }
        
        // Agregar texto del código
        $svg .= '<text x="' . ($width/2) . '" y="' . ($height - 2) . '" text-anchor="middle" font-family="Arial" font-size="10">' . $code . '</text>';
        $svg .= '</svg>';
        
        return $svg;
    }
    
    private static function generateBars($code) {
        // Patrón simple para generar barras basado en el código
        $pattern = '';
        for ($i = 0; $i < strlen($code); $i++) {
            $char = ord($code[$i]);
            $pattern .= str_pad(decbin($char % 16), 4, '0', STR_PAD_LEFT);
        }
        
        // Agregar patrones de inicio y fin
        return '1010' . $pattern . '1010';
    }
    
    public static function generateCode($prefix = 'INV', $id) {
        return $prefix . str_pad($id, 6, '0', STR_PAD_LEFT);
    }
    
    public static function searchByBarcode($barcode) {
        require_once __DIR__ . "/../../config/database.php";
        
        $db = new Database();
        $conn = $db->connect();
        
        $stmt = $conn->prepare("SELECT * FROM products WHERE barcode = ?");
        $stmt->execute([$barcode]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}