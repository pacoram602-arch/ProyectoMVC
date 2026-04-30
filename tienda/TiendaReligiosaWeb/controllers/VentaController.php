<?php

require_once __DIR__ . "/../config/Database.php";
class VentaController {

    private $conexion;

    public function __construct() {

        $db = new Database();
        $this->conexion = $db->conectar();

        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }
    }

    /* =========================
       PRODUCTOS
    ========================= */
    public function index() {

    $search = $_GET['search'] ?? '';

    // PRODUCTOS (con o sin búsqueda)
    if (!empty($search)) {
        $s = $this->conexion->real_escape_string($search);
        $productos = $this->conexion->query("
            SELECT * FROM productos
            WHERE nombre LIKE '%$s%'
            AND stock > 0
            ORDER BY nombre ASC
        ");
    } else {
        $productos = $this->conexion->query("
            SELECT * FROM productos
            WHERE stock > 0
            ORDER BY nombre ASC
        ");
    }

    // TOP 3 PRODUCTOS MÁS VENDIDOS
    $recomendados = $this->conexion->query("
        SELECT p.*, SUM(d.cantidad) AS total_vendido
        FROM detalle_venta d
        INNER JOIN productos p ON p.id_producto = d.id_producto
        WHERE p.stock > 0
        GROUP BY p.id_producto
        ORDER BY total_vendido DESC
        LIMIT 3
    ");

    include __DIR__ . "/../templates/ventas.php";
    }

    /* =========================
       AGREGAR AL CARRITO
    ========================= */
    public function agregar() {

        $id = (int)$_GET['id'];

        if (isset($_SESSION['carrito'][$id])) {
            $_SESSION['carrito'][$id]++;
        } else {
            $_SESSION['carrito'][$id] = 1;
        }

        header("Location: index.php?controller=venta&action=index");
        exit();
    }

    /* =========================
       VER CARRITO
    ========================= */
    public function carrito() {

        $items = [];
        $total = 0;

        foreach ($_SESSION['carrito'] as $id => $cantidad) {

            $id = (int)$id;

            $res = $this->conexion->query("
                SELECT *
                FROM productos
                WHERE id_producto = $id
            ");

            $p = $res->fetch_assoc();

            if (!$p) continue;

            $p['cantidad'] = $cantidad;
            $p['subtotal'] = $p['precio'] * $cantidad;

            $total += $p['subtotal'];

            $items[] = $p;
        }

        include __DIR__ . "/../templates/carrito.php";
    }

    /* =========================
       ELIMINAR DEL CARRITO
    ========================= */
    public function eliminar() {

        $id = (int)$_GET['id'];

        unset($_SESSION['carrito'][$id]);

        header("Location: index.php?controller=venta&action=carrito");
        exit();
    }

    /* =========================
       FINALIZAR COMPRA
    ========================= */
    public function finalizar() {

    if (empty($_SESSION['carrito'])) {
        header("Location: index.php?controller=venta&action=index");
        exit();
    }

    $total = 0;

    /* VALIDAR PRODUCTOS */
    foreach ($_SESSION['carrito'] as $id => $cantidad) {

        $id = (int)$id;

        $res = $this->conexion->query("
            SELECT precio, stock
            FROM productos
            WHERE id_producto = $id
        ");

        $p = $res->fetch_assoc();

        if (!$p) {
            die("Producto no encontrado ID: $id");
        }

        if ($p['stock'] < $cantidad) {
            die("Stock insuficiente.");
        }

        $total += $p['precio'] * $cantidad;
    }

    /* USUARIO */
    $id_usuario = (int)$_SESSION['id_usuario'];

    /* INSERTAR CLIENTE */
    $nombre    = $this->conexion->real_escape_string($_POST['nombre'] ?? 'Invitado');
    $telefono  = $this->conexion->real_escape_string($_POST['telefono'] ?? '');
    $email     = $this->conexion->real_escape_string($_POST['email'] ?? '');
    $direccion = $this->conexion->real_escape_string($_POST['direccion'] ?? '');

    $this->conexion->query("
        INSERT INTO clientes (nombre, telefono, email, direccion)
        VALUES ('$nombre', '$telefono', '$email', '$direccion')
    ");

    $id_cliente = (int)$this->conexion->insert_id;

    if ($id_cliente <= 0) {
        die("No se pudo registrar el cliente.");
    }

    /* INSERTAR VENTA */
    $stmt = $this->conexion->prepare("
        INSERT INTO ventas(id_usuario,id_cliente,total,fecha_venta,estado)
        VALUES(?,?,?,NOW(),'Pagado')
    ");

    $stmt->bind_param("iid", $id_usuario, $id_cliente, $total);
    $stmt->execute();

    $idVenta = $this->conexion->insert_id;

    if ($idVenta <= 0) {
        die("No se creó venta.");
    }

    /* INSERTAR DETALLE */
    foreach ($_SESSION['carrito'] as $id => $cantidad) {

        $id = (int)$id;

        $res = $this->conexion->query("
            SELECT precio
            FROM productos
            WHERE id_producto = $id
        ");

        $p = $res->fetch_assoc();

        $precio = $p['precio'];
        $subtotal = $precio * $cantidad;

        $stmt = $this->conexion->prepare("
            INSERT INTO detalle_venta
            (id_venta,id_producto,cantidad,precio,subtotal)
            VALUES(?,?,?,?,?)
        ");

        $stmt->bind_param(
            "iiidd",
            $idVenta,
            $id,
            $cantidad,
            $precio,
            $subtotal
        );

        $stmt->execute();

        /* DESCONTAR STOCK */
        $this->conexion->query("
            UPDATE productos
            SET stock = stock - $cantidad
            WHERE id_producto = $id
        ");
    }

        $_SESSION['carrito'] = [];

        header("Location: index.php?controller=venta&action=ticket&id=$idVenta");
        exit();
    }

    /* =========================
       TICKET NORMAL
    ========================= */
    public function ticket() {

        $id = (int)$_GET['id'];

        $venta = $this->conexion->query("
            SELECT *
            FROM ventas
            WHERE id_venta = $id
        ")->fetch_assoc();

        $detalle = $this->conexion->query("
            SELECT d.*, p.nombre
            FROM detalle_venta d
            INNER JOIN productos p
            ON p.id_producto = d.id_producto
            WHERE d.id_venta = $id
        ");

        $modo_admin = false;

        include __DIR__ . "/../templates/ticket.php";
    }

    /* =========================
       VER VENTAS ADMIN
    ========================= */
    public function admin() {

        if ($_SESSION['rol'] != 'administrador') {
            header("Location:index.php");
            exit();
        }

        $ventas = $this->conexion->query("
            SELECT v.*, u.usuario
            FROM ventas v
            INNER JOIN usuarios u
            ON v.id_usuario = u.id_usuario
            ORDER BY v.id_venta DESC
        ");

        include __DIR__ . "/../templates/ver_ventas.php";
    }

    /* =========================
       VER DETALLE ADMIN
    ========================= */
    public function detalle() {

        $id = (int)$_GET['id'];

        $venta = $this->conexion->query("
            SELECT *
            FROM ventas
            WHERE id_venta = $id
        ")->fetch_assoc();

        $detalle = $this->conexion->query("
            SELECT d.*, p.nombre
            FROM detalle_venta d
            INNER JOIN productos p
            ON p.id_producto = d.id_producto
            WHERE d.id_venta = $id
        ");

        $modo_admin = true;

        include __DIR__ . "/../templates/ticket.php";
    }

    /* =========================
       CANCELAR VENTA
    ========================= */
    public function cancelar() {

        if ($_SESSION['rol'] != 'administrador') {
            die("Acceso denegado");
        }

        $id = (int)$_GET['id'];

        $venta = $this->conexion->query("
            SELECT estado
            FROM ventas
            WHERE id_venta = $id
        ")->fetch_assoc();

        if (!$venta) {
            die("Venta no encontrada.");
        }

        if ($venta['estado'] == 'Cancelada') {
            header("Location: index.php?controller=venta&action=admin");
            exit();
        }

        $detalle = $this->conexion->query("
            SELECT id_producto, cantidad
            FROM detalle_venta
            WHERE id_venta = $id
        ");

        while ($d = $detalle->fetch_assoc()) {

            $this->conexion->query("
                UPDATE productos
                SET stock = stock + {$d['cantidad']}
                WHERE id_producto = {$d['id_producto']}
            ");
        }

        $this->conexion->query("
            UPDATE ventas
            SET estado='Cancelada'
            WHERE id_venta = $id
        ");

        header("Location: index.php?controller=venta&action=admin");
        exit();
    }
    public function vaciar() {
        $_SESSION['carrito'] = [];
        header("Location: index.php?controller=venta&action=index");
    }
    /* =========================
         VER VENTAS EMPLEADO
     ========================= */
    public function listar() {

    if (!isset($_SESSION['rol'])) {
        header("Location: index.php");
        exit();
    }

    $busqueda = $_GET['busqueda'] ?? "";

    if (!empty($busqueda)) {
        $b = $this->conexion->real_escape_string($busqueda);
        $ventas = $this->conexion->query("
            SELECT v.id_venta, v.total, v.fecha_venta, v.estado,
                   u.usuario AS realizado_por
            FROM ventas v
            INNER JOIN usuarios u ON v.id_usuario = u.id_usuario
            WHERE v.id_venta LIKE '%$b%'
               OR v.fecha_venta LIKE '%$b%'
            ORDER BY v.fecha_venta DESC
        ");
    } else {
        $ventas = $this->conexion->query("
            SELECT v.id_venta, v.total, v.fecha_venta, v.estado,
                   u.usuario AS realizado_por
            FROM ventas v
            INNER JOIN usuarios u ON v.id_usuario = u.id_usuario
            ORDER BY v.fecha_venta DESC
        ");
    }

    include __DIR__ . "/../templates/encargado_ventas.php";
    }
    /* =========================
        FORMULARIO CLIENTE
    ========================= */
    public function formulario() {

    if (empty($_SESSION['carrito'])) {
        header("Location: index.php?controller=venta&action=index");
        exit();
    }

    include __DIR__ . "/../templates/formulario_cliente.php";
    }
}
?>

