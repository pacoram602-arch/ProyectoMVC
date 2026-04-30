<?php

// CONEXION
$conexion = new mysqli("localhost", "root", "", "tiendareligiosa");

// CONSULTA
$usuarios = $conexion->query("SELECT * FROM usuarios ORDER BY id_usuario DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios Registrados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="text-center mb-4">👤 Usuarios Registrados</h2>

    <table class="table table-bordered table-hover shadow">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Usuario</th>
                <th>Rol</th>
                <th>Fecha de Creación</th>
            </tr>
        </thead>

        <tbody>

        <?php if ($usuarios && $usuarios->num_rows > 0): ?>
            <?php while ($u = $usuarios->fetch_assoc()): ?>
            <tr>
                <td><?= $u['id_usuario'] ?></td>
                <td><?= htmlspecialchars($u['nombre']) ?></td>
                <td><?= htmlspecialchars($u['usuario']) ?></td>
                <td><?= htmlspecialchars($u['rol']) ?></td>
                <td><?= $u['fecha_creacion'] ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center text-muted">
                    No hay usuarios registrados.
                </td>
            </tr>
        <?php endif; ?>

        </tbody>
    </table>

    <div class="text-center">
        <a href="index.php?controller=dashboard&action=home"
            class="btn btn-secondary">
            Volver al panel
        </a>
    </div>

</div>

</body>
</html>

