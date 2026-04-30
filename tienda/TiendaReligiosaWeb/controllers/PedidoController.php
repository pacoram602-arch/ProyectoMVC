<?php

require_once __DIR__ . "/../config/Database.php";

class PedidoController {

    private $conexion;

    public function __construct() {

        $db = new Database();
        $this->conexion = $db->conectar();

        if (!isset($_SESSION['pedido'])) {
            $_SESSION['pedido'] = [];
        }
    }

    /* =========================
       MOSTRAR PRODUCTOS
    ========================= */
    public function index() {

        $productos = $this->conexion->query("
            SELECT *
            FROM productos
            WHERE stock > 0
            ORDER BY nombre ASC
        ");

        include __DIR__ . "/../templates/pedidos.php";
    }

    /* =========================
       AGREGAR AL CARRITO
    ========================= */
    public function agregar() {

        $id = (int)$_GET['id'];

        if (isset($_SESSION['pedido'][$id])) {
            $_SESSION['pedido'][$id]++;
        } else {
            $_SESSION['pedido'][$id] = 1;
        }

        header("Location: index.php?controller=pedido&action=index");
        exit();
    }

    /* =========================
       VER CARRITO
    ========================= */
    public function carrito() {

        $items = [];
        $subtotal = 0;

        foreach ($_SESSION['pedido'] as $id => $cantidad) {

            $res = $this->conexion->query("
                SELECT *
                FROM productos
                WHERE id_producto = $id
            ");

            $p = $res->fetch_assoc();

            if (!$p) continue;

            $p['cantidad'] = $cantidad;
            $p['subtotal'] = $p['precio'] * $cantidad;

            $subtotal += $p['subtotal'];

            $items[] = $p;
        }

        $iva = $subtotal * 0.16;
        $envio = 150;
        $total = $subtotal + $iva + $envio;

        include __DIR__ . "/../templates/carrito_pedido.php";
    }

    /* =========================
       ELIMINAR PRODUCTO
    ========================= */
    public function eliminar() {

        $id = (int)$_GET['id'];

        unset($_SESSION['pedido'][$id]);

        header("Location: index.php?controller=pedido&action=carrito");
        exit();
    }

    /* =========================
       FINALIZAR PEDIDO
    ========================= */
    public function finalizar() {

        if (empty($_SESSION['pedido'])) {
            header("Location: index.php?controller=pedido&action=index");
            exit();
        }

        $subtotal = 0;

        foreach ($_SESSION['pedido'] as $id => $cantidad) {

            $res = $this->conexion->query("
                SELECT precio, stock
                FROM productos
                WHERE id_producto = $id
            ");

            $p = $res->fetch_assoc();

            if (!$p) die("Producto inexistente.");

            if ($p['stock'] < $cantidad) {
                die("Stock insuficiente.");
            }

            $subtotal += $p['precio'] * $cantidad;
        }

        $iva = $subtotal * 0.16;
        $envio = 150;
        $total = $subtotal + $iva + $envio;

        $id_usuario = $_SESSION['id_usuario'] ?? 1;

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
         
        $fecha_envio = date('Y-m-d', strtotime('+1 day'));
        $fecha_entrega = date('Y-m-d', strtotime('+7 weekdays'));

        /* GUARDAR PEDIDO */
        $stmt = $this->conexion->prepare("
            INSERT INTO pedidos
            (id_cliente,id_usuario,fecha_envio,fecha_entrega,subtotal,iva,costo_envio,total,estado)
            VALUES(?,?,?,?,?,?,?,?, 'Pendiente')
        ");

        $stmt->bind_param(
            "iissdddd",
            $id_cliente,
            $id_usuario,
            $fecha_envio,
            $fecha_entrega,
            $subtotal,
            $iva,
            $envio,
            $total
        );

        $stmt->execute();

        $idPedido = $this->conexion->insert_id;

        /* DETALLE */
        foreach ($_SESSION['pedido'] as $id => $cantidad) {

            $res = $this->conexion->query("
                SELECT precio
                FROM productos
                WHERE id_producto = $id
            ");

            $p = $res->fetch_assoc();

            $precio = $p['precio'];
            $sub = $precio * $cantidad;

            $stmt = $this->conexion->prepare("
                INSERT INTO detalle_pedido
                (id_pedido,id_producto,cantidad,precio,subtotal)
                VALUES(?,?,?,?,?)
            ");

            $stmt->bind_param(
                "iiidd",
                $idPedido,
                $id,
                $cantidad,
                $precio,
                $sub
            );

            $stmt->execute();

            $this->conexion->query("
                UPDATE productos
                SET stock = stock - $cantidad
                WHERE id_producto = $id
            ");
        }

        $_SESSION['pedido'] = [];

        header("Location: index.php?controller=pedido&action=detalle&id=$idPedido");
        exit();
    }
    public function detalle() {

    $id = (int)$_GET['id'];

    $pedido = $this->conexion->query("
        SELECT *
        FROM pedidos
        WHERE id_pedido = $id
    ")->fetch_assoc();

    $detalle = $this->conexion->query("
        SELECT d.*, p.nombre
        FROM detalle_pedido d
        INNER JOIN productos p
        ON p.id_producto = d.id_producto
        WHERE d.id_pedido = $id
    ");

    $modo_admin = ($_SESSION['rol'] == 'administrador');

    include __DIR__ . "/../templates/detalle_pedido.php";
    }

    /* =========================
        VER PEDIDOS ADMIN
    ========================= */
    public function admin() {

    if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'administrador') {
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
        SELECT estado, fecha_entrega
        FROM pedidos
        WHERE id_pedido = $id
    ")->fetch_assoc();

    if (!$pedido) die("Pedido no encontrado.");

    if ($pedido['estado'] == 'Cancelado') {
        header("Location: index.php?controller=pedido&action=admin");
        exit();
    }

    // Verificar si faltan más de 3 días para la entrega
    $hoy = strtotime(date('Y-m-d'));
    $entrega = strtotime($pedido['fecha_entrega']);
    $diasRestantes = ($entrega - $hoy) / 86400;

    if ($diasRestantes <= 3) {
        die("No se puede cancelar, faltan 3 días o menos para la entrega.");
    }

    // Restaurar stock
    $detalle = $this->conexion->query("
        SELECT id_producto, cantidad
        FROM detalle_pedido
        WHERE id_pedido = $id
    ");

    while ($d = $detalle->fetch_assoc()) {
        $this->conexion->query("
            UPDATE productos
            SET stock = stock + {$d['cantidad']}
            WHERE id_producto = {$d['id_producto']}
        ");
    }

    $this->conexion->query("
        UPDATE pedidos
        SET estado = 'Cancelado'
        WHERE id_pedido = $id
    ");

    header("Location: index.php?controller=pedido&action=admin");
    exit();
    }

    /* =========================
       ENVIAR
    ========================= */
    public function enviar() {

    $id = (int)$_GET['id'];

    // Calcular 7 días hábiles desde hoy
    $diasHabiles = 0;
    $fecha = strtotime('today');

    while ($diasHabiles < 7) {
        $fecha = strtotime('+1 day', $fecha);
        $diaSemana = date('N', $fecha); // 1=Lunes, 7=Domingo
        if ($diaSemana < 6) { // Lunes a Viernes
            $diasHabiles++;
        }
    }

    $fecha_entrega = date('Y-m-d', $fecha);

    $this->conexion->query("
        UPDATE pedidos
        SET estado = 'Enviado',
            fecha_entrega = '$fecha_entrega'
        WHERE id_pedido = $id
    ");

    header("Location: index.php?controller=pedido&action=admin");
    exit();
    }

    /* =========================
       ENTREGAR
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
    /* =========================
        FORMULARIO CLIENTE
    ========================= */
    public function formulario() {

        if (empty($_SESSION['pedido'])) {
            header("Location: index.php?controller=pedido&action=index");
            exit();
        }

    include __DIR__ . "/../templates/formulario_pedido.php";
    }
}
?>


