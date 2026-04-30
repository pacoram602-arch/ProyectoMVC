<?php
session_start();

$controller = $_GET['controller'] ?? 'auth';
$action     = $_GET['action'] ?? 'login';

$nombreControlador = ucfirst($controller) . "Controller";
$archivo = "controllers/" . $nombreControlador . ".php";

if (file_exists($archivo)) {

    require_once $archivo;

    $objeto = new $nombreControlador();

    if (method_exists($objeto, $action)) {
        $objeto->$action();
    } else {
        echo "Accion no encontrada";
    }

} else {
    echo "Controlador no encontrado";
}
?>
