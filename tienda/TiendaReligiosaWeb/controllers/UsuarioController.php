<?php

require_once __DIR__ . "/../config/Database.php";

class UsuarioController {

    private $conexion;

    public function __construct() {
        $db = new Database();
        $this->conexion = $db->conectar();
    }

    /* =========================
       VER USUARIOS
    ========================= */
    public function listar() {
    $usuarios = $this->conexion->query("
        SELECT id_usuario, nombre, usuario, rol, fecha_creacion
        FROM usuarios
        ORDER BY usuario ASC
    ");

    include __DIR__ . "/../templates/ver_usuarios.php";
    }

    /* =========================
       VER LOG
    ========================= */
    public function log() {

        $search = $_GET['search'] ?? '';

        if (!empty($search)) {
            $s = $this->conexion->real_escape_string($search);
            $logs = $this->conexion->query("
                SELECT l.id_log, u.usuario AS nombre_usuario, l.accion, l.fecha
                FROM log_actividad l
                JOIN usuarios u ON l.id_usuario = u.id_usuario
                WHERE u.usuario LIKE '%$s%'
                    OR l.id_log   LIKE '%$s%'
                ORDER BY l.fecha DESC
            ");
        } else {
            $logs = $this->conexion->query("
                SELECT l.id_log, u.usuario AS nombre_usuario, l.accion, l.fecha
                FROM log_actividad l
                JOIN usuarios u ON l.id_usuario = u.id_usuario
                ORDER BY l.fecha DESC
            ");
        }

        include __DIR__ . "/../templates/ver_log.php";
    }
}
?>