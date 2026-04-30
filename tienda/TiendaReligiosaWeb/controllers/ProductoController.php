<?php

class ProductoController {

    private $conexion;

    public function __construct() {

        $this->conexion = new mysqli(
            "localhost",
            "root",
            "",
            "tiendareligiosa"
        );

        if ($this->conexion->connect_error) {
            die("Error de conexion");
        }
    }

    /* =========================
       LISTAR PRODUCTOS
    ========================= */
    public function listar() {

        $productos = $this->conexion->query(
            "SELECT * FROM productos"
        );

        include __DIR__ . "/../templates/ver_productos.php";
    }

    /* =========================
       FORM AGREGAR
    ========================= */
    public function agregar() {
        include __DIR__ . "/../templates/agregar_producto.php";
    }

    /* =========================
       GUARDAR
    ========================= */
    public function guardar() {

        $stmt = $this->conexion->prepare("
            INSERT INTO productos
            (nombre, descripcion, categoria, precio, stock)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "sssdi",
            $_POST['nombre'],
            $_POST['descripcion'],
            $_POST['categoria'],
            $_POST['precio'],
            $_POST['stock']
        );

        $stmt->execute();

        header("Location: index.php?controller=producto&action=listar");
    }

    /* =========================
       EDITAR
    ========================= */
    public function editar() {

        $id = $_GET['id'];

        $stmt = $this->conexion->prepare("
            SELECT * FROM productos
            WHERE id_producto=?
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $producto = $stmt->get_result()->fetch_assoc();

        include __DIR__ . "/../templates/editar_producto.php";
    }

    /* =========================
       ACTUALIZAR
    ========================= */
    public function actualizar() {

        $stmt = $this->conexion->prepare("
            UPDATE productos
            SET nombre=?,
                descripcion=?,
                categoria=?,
                precio=?,
                stock=?
            WHERE id_producto=?
        ");

        $stmt->bind_param(
            "sssdii",
            $_POST['nombre'],
            $_POST['descripcion'],
            $_POST['categoria'],
            $_POST['precio'],
            $_POST['stock'],
            $_POST['id']
        );

        $stmt->execute();

        header("Location: index.php?controller=producto&action=listar");
    }

    /* =========================
       ELIMINAR
    ========================= */
    public function eliminar() {

    $id = (int)$_GET['id'];

    // Verificar si tiene ventas registradas
    $enVentas = $this->conexion->query("
        SELECT COUNT(*) AS total
        FROM detalle_venta
        WHERE id_producto = $id
    ")->fetch_assoc()['total'];

    // Verificar si tiene pedidos registrados
    $enPedidos = $this->conexion->query("
        SELECT COUNT(*) AS total
        FROM detalle_pedido
        WHERE id_producto = $id
    ")->fetch_assoc()['total'];

    if ($enVentas > 0 || $enPedidos > 0) {
        header("Location: index.php?controller=producto&action=listar&error=no_eliminar");
        exit();
    }

    $stmt = $this->conexion->prepare("
        DELETE FROM productos
        WHERE id_producto = ?
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: index.php?controller=producto&action=listar&error=eliminado");
    exit();
    }
    /* =========================
        VER PEDIDOS ADMIN
    ========================= */
    public function admin() {

    if ($_SESSION['rol'] != 'administrador') {
        die("Acceso denegado");
    }

    $pedidos = $this->conexion->query("
        SELECT p.*, u.usuario
        FROM pedidos p
        INNER JOIN usuarios u
        ON p.id_usuario = u.id_usuario
        ORDER BY p.id_pedido DESC
    ");

    include __DIR__ . "/../templates/ver_pedidos.php";
}

/* =========================
   CANCELAR PEDIDO
========================= */
public function cancelar() {

    if ($_SESSION['rol'] != 'administrador') {
        die("Acceso denegado");
    }

    $id = (int)$_GET['id'];

    $pedido = $this->conexion->query("
        SELECT fecha_envio, estado
        FROM pedidos
        WHERE id_pedido = $id
    ")->fetch_assoc();

    if (!$pedido) die("Pedido no existe.");

    if ($pedido['estado'] == 'Cancelado') {
        header("Location:index.php?controller=pedido&action=admin");
        exit();
    }

    $hoy = strtotime(date("Y-m-d"));
    $envio = strtotime($pedido['fecha_envio']);

    $dias = ($envio - $hoy) / 86400;

    if ($dias < 3) {
        die("Solo puede cancelarse con minimo 3 dias antes.");
    }

    // devolver stock
    $detalle = $this->conexion->query("
        SELECT id_producto,cantidad
        FROM detalle_pedido
        WHERE id_pedido = $id
    ");

    while($d = $detalle->fetch_assoc()) {

        $this->conexion->query("
            UPDATE productos
            SET stock = stock + {$d['cantidad']}
            WHERE id_producto = {$d['id_producto']}
        ");
    }

    $this->conexion->query("
        UPDATE pedidos
        SET estado='Cancelado'
        WHERE id_pedido = $id
    ");

    header("Location:index.php?controller=pedido&action=admin");
}

/* =========================
   MARCAR ENVIADO
========================= */
public function enviar() {

    $id = (int)$_GET['id'];

    $this->conexion->query("
        UPDATE pedidos
        SET estado='Enviado'
        WHERE id_pedido = $id
    ");

    header("Location:index.php?controller=pedido&action=admin");
}

/* =========================
   MARCAR ENTREGADO
========================= */
public function entregar() {

    $id = (int)$_GET['id'];

    $this->conexion->query("
        UPDATE pedidos
        SET estado='Entregado'
        WHERE id_pedido = $id
    ");

    header("Location:index.php?controller=pedido&action=admin");
}

}
