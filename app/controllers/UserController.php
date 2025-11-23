<?php

require_once __DIR__ . "/../models/User.php";
require_once __DIR__ . "/AuthController.php";

class UserController {

    public function index() {
        AuthController::requireAdmin();
        
        $user = new User();
        $users = $user->getAll();
        require __DIR__ . "/../views/users.php";
    }

    public function create() {
        AuthController::requireAdmin();
        
        // Generar token CSRF
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        
        if ($_POST) {
            // Validar CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                $error = "Token de seguridad inválido";
                require __DIR__ . "/../views/user_create.php";
                return;
            }
            $user = new User();
            $result = $user->create($_POST['username'], $_POST['email'], $_POST['password'], $_POST['role']);
            
            if ($result) {
                header('Location: /inventario-mvc/public/index.php?url=User/index');
                exit;
            } else {
                $error = "Error al crear usuario. Posiblemente ya existe.";
            }
        }
        
        require __DIR__ . "/../views/user_create.php";
    }

    public function edit() {
        AuthController::requireAdmin();
        
        // Generar token CSRF
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        
        $user = new User();
        $id = $_GET['id'] ?? null;
        
        if ($_POST) {
            // Validar CSRF
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                $error = "Token de seguridad inválido";
                $userData = $user->getById($id);
                require __DIR__ . "/../views/user_edit.php";
                return;
            }
            $result = $user->update($id, $_POST['username'], $_POST['email'], $_POST['role']);
            if ($result) {
                header('Location: /inventario-mvc/public/index.php?url=User/index');
                exit;
            } else {
                $error = "Error al actualizar usuario";
            }
        }
        
        $userData = $user->getById($id);
        require __DIR__ . "/../views/user_edit.php";
    }

    public function delete() {
        AuthController::requireAdmin();
        
        $user = new User();
        $id = $_GET['id'] ?? null;
        
        // No permitir eliminar el propio usuario
        if ($id == $_SESSION['user_id']) {
            die("No puedes eliminar tu propio usuario");
        }
        
        $user->delete($id);
        header('Location: /inventario-mvc/public/index.php?url=User/index');
        exit;
    }
}