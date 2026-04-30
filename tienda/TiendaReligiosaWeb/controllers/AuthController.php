<?php
require_once "config/database.php";

class AuthController {

    public function login() {
        include "templates/login.php";
    }

    public function validar() {

        $conexion = Database::conectar();

        $usuario = $_POST['usuario'];
        $password = $_POST['password'];

        $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE usuario=? AND password=?");
        $stmt->bind_param("ss", $usuario, $password);
        $stmt->execute();

        $user = $stmt->get_result()->fetch_assoc();

        if ($user) {

            $_SESSION['id_usuario'] = $user['id_usuario'];
            $_SESSION['usuario'] = $user['usuario'];
            $_SESSION['rol'] = $user['rol'];

            header("Location:index.php?controller=dashboard&action=home");
        } else {
            echo "Datos incorrectos";
        }
    }

    public function logout() {
        session_destroy();
        header("Location:index.php");
    }
    public function invitado() {

    $db = new Database();
    $conexion = $db->conectar();

    // Buscar un usuario con rol cliente para usarlo como invitado
    $res = $conexion->query("
        SELECT id_usuario, usuario 
        FROM usuarios 
        WHERE rol = 'cliente' 
        LIMIT 1
    ");

    $user = $res->fetch_assoc();

    if (!$user) {
        die("No hay usuarios cliente registrados en el sistema.");
    }

    $_SESSION['id_usuario'] = $user['id_usuario'];
    $_SESSION['usuario'] = 'Invitado';
    $_SESSION['rol'] = 'cliente';

    header("Location: index.php?controller=venta&action=index");
    exit();
    }
}
?>

