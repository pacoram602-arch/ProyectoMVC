<?php
ob_start();

$conexion = new mysqli("localhost", "root", "", "tiendareligiosa");
$resultado = $conexion->query("SELECT * FROM usuarios");
?>

<h2 class="text-center mb-4">Usuarios registrados</h2>

<table class="table table-striped table-bordered shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Usuario</th>
            <th>Rol</th>
        </tr>
    </thead>
    <tbody>

        <?php while ($u = $resultado->fetch_assoc()) { ?>
            <tr>
                <td><?= $u['id_usuario'] ?></td>
                <td><?= $u['nombre'] ?></td>
                <td><?= $u['usuario'] ?></td>
                <td><?= $u['rol'] ?></td>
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

<?php
$contenido = ob_get_clean();
include("base.php");
?>
