<?php

require_once __DIR__ . "/../models/User.php";

class AuthController {

    public function __construct() {
        // Iniciar sesión segura
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
            
            // Configuración de seguridad de sesión
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_only_cookies', 1);
            ini_set('session.cookie_secure', 0); // Cambiar a 1 en HTTPS
        }
    }

    public function login() {
        // Generar token CSRF si no existe
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        
        if ($_POST) {
            // Validar token CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                $error = "Token de seguridad inválido. Intenta nuevamente.";
                require __DIR__ . "/../views/login.php";
                return;
            }
            
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            // Validar campos requeridos
            if (empty($username) || empty($password)) {
                $error = "Usuario y contraseña son requeridos";
                require __DIR__ . "/../views/login.php";
                return;
            }
            
            $user = new User();
            $userData = $user->login($username, $password);
            
            if ($userData) {
                // Regenerar ID de sesión para prevenir session fixation
                session_regenerate_id(true);
                
                // Guardar datos de usuario en sesión
                $_SESSION['user_id'] = $userData['id'];
                $_SESSION['username'] = $userData['username'];
                $_SESSION['role'] = $userData['role'];
                $_SESSION['logged_in'] = true;
                
                // Generar token CSRF
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                
                header('Location: /inventario-mvc/public/index.php?url=Dashboard/index');
                exit;
            } else {
                $error = "Usuario o contraseña incorrectos";
            }
        }
        
        require __DIR__ . "/../views/login.php";
    }

    public function logout() {
        session_start();
        
        // Limpiar todas las variables de sesión
        $_SESSION = array();
        
        // Destruir cookie de sesión
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Destruir sesión
        session_destroy();
        
        header('Location: /inventario-mvc/public/index.php?url=Auth/login');
        exit;
    }

    public static function requireLogin() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            header('Location: /inventario-mvc/public/index.php?url=Auth/login');
            exit;
        }
    }

    public static function requireAdmin() {
        self::requireLogin();
        
        if ($_SESSION['role'] !== 'admin') {
            // Mostrar página de acceso denegado más amigable
            $title = 'Acceso Denegado - InventarioPro';
            $pageTitle = 'Acceso Restringido';
            include __DIR__ . '/../views/header.php';
            ?>
            <div class="row">
              <div class="col-12">
                <div class="error-page">
                  <h2 class="headline text-warning">403</h2>
                  <div class="error-content">
                    <h3><i class="fas fa-exclamation-triangle text-warning"></i> Acceso Denegado</h3>
                    <p>
                      Esta función está disponible solo para <strong>Administradores</strong>.<br>
                      Tu rol actual es: <span class="badge badge-info"><?= ucfirst($_SESSION['role']) ?></span>
                    </p>
                    <p>
                      Si necesitas acceso a esta función, contacta a tu administrador.
                    </p>
                    <div class="mt-4">
                      <a href="?url=Dashboard/index" class="btn btn-primary">
                        <i class="fas fa-home"></i> Volver al Dashboard
                      </a>
                      <a href="?url=Report/index" class="btn btn-secondary">
                        <i class="fas fa-chart-bar"></i> Reportes Básicos
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <?php
            include __DIR__ . '/../views/footer.php';
            exit;
        }
    }

    public function changePassword() {
        self::requireLogin();
        
        // Generar token CSRF
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        
        if ($_POST) {
            // Validar CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                $error = "Token de seguridad inválido";
                require __DIR__ . "/../views/change_password.php";
                return;
            }
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            
            if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
                $error = "Todos los campos son requeridos";
            } elseif ($newPassword !== $confirmPassword) {
                $error = "Las contraseñas no coinciden";
            } elseif (strlen($newPassword) < 6) {
                $error = "La contraseña debe tener al menos 6 caracteres";
            } else {
                $user = new User();
                $result = $user->changePassword($_SESSION['user_id'], $currentPassword, $newPassword);
                
                if ($result) {
                    $success = "Contraseña cambiada exitosamente";
                } else {
                    $error = "Contraseña actual incorrecta";
                }
            }
        }
        
        require __DIR__ . "/../views/change_password.php";
    }

    public static function getCurrentUser() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        return [
            'id' => $_SESSION['user_id'] ?? null,
            'username' => $_SESSION['username'] ?? null,
            'role' => $_SESSION['role'] ?? null
        ];
    }
}