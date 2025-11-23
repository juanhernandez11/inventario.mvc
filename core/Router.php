<?php

class Router {

    public static function route($url) {

        // Nombre del controlador
        $controllerName = $url[0] . "Controller";

        // Ruta del controlador desde core/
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
}
