<?php
// CONEXION
$conexion = new mysqli("localhost", "root", "", "tiendareligiosa");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// CONSULTAR LOG (ajusta nombres de tabla/campos si es necesario)
$sql = "SELECT l.id_log, u.usuario AS nombre_usuario, l.accion, l.fecha 
        FROM log_actividad l
        INNER JOIN usuarios u ON l.id_usuario = u.id_usuario
        ORDER BY l.fecha DESC";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Log de actividades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">Log de actividades</h2>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Acción</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>

            <?php while ($log = $resultado->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $log['id_log']; ?></td>
                    <td><?php echo $log['nombre_usuario']; ?></td>
                    <td><?php echo $log['accion']; ?></td>
                    <td><?php echo $log['fecha']; ?></td>
                </tr>
            <?php } ?>

        </tbody>
    </table>

    <div class="text-center mt-3">
        <a href="index.php?controller=dashboard&action=home"
            class="btn btn-secondary">
            Volver al panel
        </a>
    </div>
</div>

</body>
</html>


