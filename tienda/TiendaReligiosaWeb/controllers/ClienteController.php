<?php

require_once __DIR__ . "/../config/Database.php";

class ClienteController {

    private $conexion;

    public function __construct() {
        $db = new Database();
        $this->conexion = $db->conectar();
    }

    public function listar() {

        if (!isset($_SESSION['rol']) || 
            ($_SESSION['rol'] != 'administrador' && $_SESSION['rol'] != 'encargado')) {
            header("Location: index.php");
            exit();
        }

        $busqueda = $_GET['busqueda'] ?? '';

        if (!empty($busqueda)) {
            $b = $this->conexion->real_escape_string($busqueda);
            $clientes = $this->conexion->query("
                SELECT *
                FROM clientes
                WHERE nombre    LIKE '%$b%'
                ORDER BY id_cliente DESC
            ");
        } else {
            $clientes = $this->conexion->query("
                SELECT *
                FROM clientes
                ORDER BY id_cliente DESC
            ");
        }

        include __DIR__ . "/../templates/ver_clientes.php";
    }
}
?>