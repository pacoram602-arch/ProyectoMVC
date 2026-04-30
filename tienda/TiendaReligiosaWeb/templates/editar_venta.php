<?php
// CONEXION
$conexion = new mysqli("localhost", "root", "", "tiendareligiosa");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// OBTENER ID
$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID de venta no especificado");
}

// OBTENER DATOS DE LA VENTA
$stmt = $conexion->prepare("
    SELECT v.*, p.nombre AS producto, u.usuario
    FROM ventas v
    JOIN productos p ON v.id_producto = p.id_producto
    JOIN usuarios u ON v.id_usuario = u.id_usuario
    WHERE v.id_venta = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$venta = $stmt->get_result()->fetch_assoc();

if (!$venta) {
    die("Venta no encontrada");
}

// ACTUALIZAR
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cantidad = $_POST['cantidad'];
    $total = $_POST['total'];

    $stmt = $conexion->prepare("UPDATE ventas SET cantidad=?, total=? WHERE id_venta=?");
    $stmt->bind_param("idi", $cantidad, $total, $id);
    $stmt->execute();

    header("Location: index.php?accion=ventas");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">Editar venta</h2>

    <div class="card p-4 shadow-lg">

        <!-- INFO NO EDITABLE -->
        <div class="mb-3">
            <label class="form-label fw-bold">Producto:</label>
            <input type="text" class="form-control" value="<?php echo $venta['producto']; ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Usuario que realizó la venta:</label>
            <input type="text" class="form-control" value="<?php echo $venta['usuario']; ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Fecha:</label>
            <input type="text" class="form-control" value="<?php echo $venta['fecha_venta']; ?>" readonly>
        </div>

        <!-- FORMULARIO -->
        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Cantidad:</label>
                <input type="number" class="form-control" name="cantidad"
                       value="<?php echo $venta['cantidad']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Total:</label>
                <input type="number" step="0.01" class="form-control" name="total"
                       value="<?php echo $venta['total']; ?>" required>
            </div>

            <button type="submit" class="btn btn-success w-100 mt-2">
                Guardar cambios
            </button>

        </form>

    </div>

    <div class="text-center mt-4">
        <a href="index.php?accion=ventas" class="btn btn-secondary">Volver</a>
    </div>
</div>

</body>
</html>
