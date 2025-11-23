# 🛠️ MANUAL DE PROGRAMADOR - InventarioPro

## 📋 INFORMACIÓN GENERAL

**InventarioPro** es un sistema de gestión de inventario desarrollado en PHP con arquitectura MVC, MySQL como base de datos y AdminLTE para la interfaz de usuario.

---

## 🏗️ ARQUITECTURA DEL SISTEMA

### Patrón MVC (Model-View-Controller)
```
📁 inventario-mvc/
├── 📁 app/
│   ├── 📁 controllers/     # Lógica de negocio
│   ├── 📁 models/         # Acceso a datos
│   └── 📁 views/          # Interfaz de usuario
├── 📁 config/             # Configuración
├── 📁 core/               # Router y núcleo
└── 📁 public/             # Punto de entrada
```

### Tecnologías Utilizadas
- **Backend**: PHP 7.4+
- **Base de Datos**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript, jQuery
- **Framework CSS**: AdminLTE 3.2, Bootstrap 4.6
- **Iconos**: Font Awesome 6.0
- **Servidor**: Apache (XAMPP)

---

## 🗄️ BASE DE DATOS

### Estructura de Tablas

#### Tabla: `users`
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'employee') DEFAULT 'employee',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
);
```

#### Tabla: `categories`
```sql
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

#### Tabla: `products`
```sql
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    category_id INT,
    barcode VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);
```

#### Tabla: `sales`
```sql
CREATE TABLE sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    sale_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id)
);
```

### Relaciones
- `products.category_id` → `categories.id` (Many-to-One)
- `sales.product_id` → `products.id` (Many-to-One)

---

## 🔧 CONFIGURACIÓN

### Archivo: `config/database.php`
```php
<?php
class Database {
    private $host = "localhost";
    private $dbname = "inventario_db";
    private $username = "root";
    private $password = "";
    public $conn;

    public function connect() {
        try {
            $this->conn = new PDO(
                "mysql:host=$this->host;dbname=$this->dbname",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conn;
        } catch (PDOException $e) {
            echo "Error de conexión: " . $e->getMessage();
            return null;
        }
    }
}
```

### Configuración de Servidor
- **DocumentRoot**: `/xampp/htdocs/inventario-mvc/public/`
- **URL Rewriting**: Habilitado para rutas amigables
- **PHP Extensions**: PDO, PDO_MySQL

---

## 🛣️ SISTEMA DE RUTAS

### Router: `core/Router.php`
```php
public static function route($url) {
    $controllerName = $url[0] . "Controller";
    $controllerPath = __DIR__ . "/../app/controllers/$controllerName.php";
    
    if (!file_exists($controllerPath)) {
        die("Controlador no encontrado: $controllerPath");
    }
    
    require_once $controllerPath;
    $controller = new $controllerName;
    $method = $url[1] ?? "index";
    
    if (method_exists($controller, $method)) {
        $controller->$method();
    } else {
        die("Método '$method' no existe en $controllerName");
    }
}
```

### Formato de URLs
- **Dashboard**: `?url=Dashboard/index`
- **Productos**: `?url=Product/index`
- **Crear producto**: `?url=Product/create`
- **Editar producto**: `?url=Product/edit&id=1`

---

## 🎮 CONTROLADORES

### Estructura Base
```php
<?php
require_once __DIR__ . "/../models/ModelName.php";
require_once __DIR__ . "/AuthController.php";

class ExampleController {
    
    public function index() {
        AuthController::requireLogin();
        
        $model = new ModelName();
        $data = $model->getAll();
        require __DIR__ . "/../views/example.php";
    }
    
    public function create() {
        AuthController::requireLogin();
        
        if ($_POST) {
            // Procesar formulario
        }
        
        require __DIR__ . "/../views/example_create.php";
    }
}
```

### Controladores Principales

#### `DashboardController.php`
- **index()**: Muestra métricas principales
- **Datos**: Total productos, stock bajo, valor inventario, ventas del día

#### `ProductController.php`
- **index()**: Lista productos con búsqueda/filtros
- **create()**: Crear nuevo producto
- **edit()**: Editar producto existente
- **delete()**: Eliminar producto (solo admins)

#### `SaleController.php`
- **index()**: Historial de ventas
- **create()**: Registrar nueva venta

#### `AuthController.php`
- **login()**: Autenticación de usuarios
- **logout()**: Cerrar sesión
- **changePassword()**: Cambiar contraseña
- **requireLogin()**: Middleware de autenticación
- **requireAdmin()**: Middleware para administradores

---

## 📊 MODELOS

### Estructura Base
```php
<?php
require_once __DIR__ . "/../../config/database.php";

class ExampleModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
        if (!$this->conn) {
            die("Error: No se pudo conectar a la base de datos");
        }
    }
    
    public function getAll() {
        $stmt = $this->conn->prepare("SELECT * FROM table ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
```

### Modelos Principales

#### `Product.php`
- **getAll()**: Obtener todos los productos
- **getById($id)**: Obtener producto por ID
- **create()**: Crear producto (genera código de barras automático)
- **update()**: Actualizar producto
- **delete()**: Eliminar producto (valida ventas)
- **search()**: Búsqueda con filtros
- **getLowStock()**: Productos con stock bajo

#### `Sale.php`
- **getAll()**: Historial de ventas
- **create()**: Registrar venta (reduce stock automáticamente)
- **getTodayTotal()**: Total de ventas del día

#### `User.php`
- **login()**: Autenticación con hash de contraseñas
- **create()**: Crear usuario (encripta contraseña)
- **getAll()**: Lista de usuarios
- **update()**: Actualizar usuario
- **changePassword()**: Cambiar contraseña

---

## 🎨 VISTAS

### Layout Principal
- **header.php**: Navbar, sidebar, inicio de contenido
- **footer.php**: Scripts, cierre de layout, sistema de toasts

### Estructura de Vista
```php
<?php 
$title = 'Título - InventarioPro';
$pageTitle = 'Título de Página';
include __DIR__ . '/header.php'; 
?>

<!-- Contenido de la vista -->

<?php include __DIR__ . '/footer.php'; ?>
```

### Sistema de Notificaciones (Toasts)
```javascript
// Función para mostrar toast
function showToast(message, type = 'info', title = '') {
    // Implementación en footer.php
}

// Conversión automática de alertas a toasts
$('.alert').each(function() {
    // Convierte alertas PHP a toasts JavaScript
});
```

---

## 🔐 SEGURIDAD

### Autenticación
- **Hash de contraseñas**: `password_hash()` con bcrypt
- **Verificación**: `password_verify()`
- **Sesiones seguras**: Regeneración de ID, cookies httponly

### Protección CSRF
```php
// Generar token
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

// Validar token
if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die("Token inválido");
}
```

### Prevención SQL Injection
```php
// ✅ CORRECTO - Prepared Statements
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);

// ❌ INCORRECTO - Concatenación directa
$query = "SELECT * FROM products WHERE id = $id";
```

### Control de Acceso
```php
// Requerir login
AuthController::requireLogin();

// Requerir admin
AuthController::requireAdmin();

// Verificar rol en vistas
<?php if ($_SESSION['role'] === 'admin'): ?>
    <!-- Contenido solo para admins -->
<?php endif; ?>
```

---

## 📦 FUNCIONALIDADES ESPECIALES

### Códigos de Barras
- **Generación automática**: INV + ID con padding
- **Formato SVG**: Escalable y imprimible
- **Búsqueda**: Por código de barras

### Exportación de Datos
- **CSV**: Compatible con Excel
- **PDF**: Para impresión (usando HTML + CSS)
- **SQL**: Backup completo de base de datos

### Sistema de Reportes
- **Métricas básicas**: Dashboard principal
- **Análisis de rentabilidad**: Solo administradores
- **Reportes personalizados**: Por fechas específicas

---

## 🔧 INSTALACIÓN Y CONFIGURACIÓN

### Requisitos del Sistema
- **PHP**: 7.4 o superior
- **MySQL**: 5.7 o superior
- **Apache**: Con mod_rewrite habilitado
- **Extensiones PHP**: PDO, PDO_MySQL

### Proceso de Instalación
1. **Clonar/copiar** archivos al servidor
2. **Crear base de datos** MySQL
3. **Ejecutar scripts SQL** de estructura
4. **Configurar** `config/database.php`
5. **Configurar** permisos de archivos
6. **Acceder** al sistema

### Scripts SQL de Instalación
```sql
-- 1. Crear base de datos
CREATE DATABASE inventario_db;

-- 2. Ejecutar estructura de tablas
-- (Ver sección Base de Datos)

-- 3. Insertar datos iniciales
INSERT INTO categories (name) VALUES ('General');
INSERT INTO users (username, email, password, role) VALUES 
('admin', 'admin@inventario.com', '[hash]', 'admin');
```

---

## 🚀 PERSONALIZACIÓN

### Agregar Nuevos Campos a Productos
1. **Modificar tabla**:
```sql
ALTER TABLE products ADD COLUMN nuevo_campo VARCHAR(100);
```

2. **Actualizar modelo**:
```php
public function create($name, $price, $stock, $nuevo_campo) {
    $stmt = $this->conn->prepare("INSERT INTO products (nombre, precio, stock, nuevo_campo) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$name, $price, $stock, $nuevo_campo]);
}
```

3. **Actualizar vistas**:
```html
<div class="form-group">
    <label for="nuevo_campo">Nuevo Campo:</label>
    <input type="text" name="nuevo_campo" class="form-control">
</div>
```

### Cambiar Tema/Colores
- **Archivo**: `app/views/header.php`
- **Clases AdminLTE**: `sidebar-dark-primary`, `navbar-white`
- **CSS personalizado**: Agregar en header

### Agregar Nuevo Módulo
1. **Crear modelo**: `app/models/NuevoModelo.php`
2. **Crear controlador**: `app/controllers/NuevoController.php`
3. **Crear vistas**: `app/views/nuevo/`
4. **Agregar al menú**: `app/views/header.php`

---

## 🐛 DEBUGGING Y LOGS

### Habilitar Errores PHP
```php
// En desarrollo
ini_set('display_errors', 1);
error_reporting(E_ALL);

// En producción
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', '/path/to/error.log');
```

### Debug de Base de Datos
```php
try {
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
} catch (PDOException $e) {
    echo "Error SQL: " . $e->getMessage();
    echo "Query: " . $sql;
    print_r($params);
}
```

### Logs Personalizados
```php
function logActivity($message) {
    $log = date('Y-m-d H:i:s') . " - " . $message . PHP_EOL;
    file_put_contents('logs/activity.log', $log, FILE_APPEND);
}
```

---

## 📈 OPTIMIZACIÓN

### Base de Datos
- **Índices**: En campos de búsqueda frecuente
- **Consultas optimizadas**: Evitar SELECT *
- **Paginación**: Para tablas grandes

### Frontend
- **Minificación**: CSS y JavaScript
- **Compresión**: Imágenes optimizadas
- **Cache**: Headers apropiados

### Seguridad en Producción
- **HTTPS**: Certificado SSL
- **Firewall**: Restricciones de IP
- **Backups**: Automáticos y regulares
- **Updates**: Mantener sistema actualizado

---

## 📞 SOPORTE Y MANTENIMIENTO

### Tareas de Mantenimiento
- **Backup diario**: Base de datos
- **Logs**: Revisar y limpiar regularmente
- **Updates**: Aplicar parches de seguridad
- **Monitoreo**: Rendimiento y errores

### Contacto Técnico
- **Desarrollador**: [JuanBv]
- **Email**: [Email técnico]
- **Documentación**: Este manual
- **Repositorio**: [URL si aplica]

---

## 📋 CHANGELOG

### v1.0 - [Fecha]
- ✅ Sistema base MVC
- ✅ Gestión de productos
- ✅ Sistema de ventas
- ✅ Reportes básicos
- ✅ Autenticación segura
- ✅ Códigos de barras
- ✅ Exportación de datos
- ✅ Toast notifications

---

*Manual de Programador v1.0 - InventarioPro*
*Desarrollado por: [Juan Bv]*
*Última actualización: [18-11-25]*