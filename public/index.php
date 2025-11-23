<?php

// Cargar el Router
require_once "../core/Router.php";

// Verificar si hay sesión activa
session_start();
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;

// Obtener la URL limpia
$url = isset($_GET["url"]) ? explode("/", $_GET["url"]) : ($isLoggedIn ? ["Dashboard", "index"] : ["Auth", "login"]);

// Enviar al Router
Router::route($url);
