<?php
require_once "config/Database.php";

class Usuario {

    public static function login($usuario, $password) {

        $conexion = Database::conectar();

        $stmt = $conexion->prepare(
            "SELECT * FROM usuarios WHERE usuario=? AND password=?"
        );

        $stmt->bind_param("ss", $usuario, $password);
        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->fetch_assoc();
    }
}
?>
