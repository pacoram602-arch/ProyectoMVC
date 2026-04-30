<?php ob_start(); ?>

<h2 class="text-center mb-4">👤 Clientes Registrados</h2>

<!-- BUSCADOR -->
<form method="GET" action="index.php" class="d-flex mb-4">
    <input type="hidden" name="controller" value="cliente">
    <input type="hidden" name="action" value="listar">

    <input type="text"
           name="busqueda"
           class="form-control w-50"
           placeholder="Buscar por nombre, teléfono, email..."
           value="<?= htmlspecialchars($busqueda ?? '') ?>">

    <button class="btn btn-primary ms-2">Buscar</button>
</form>

<div class="table-responsive">
<table class="table table-bordered table-striped text-center align-middle">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th>Dirección</th>
            <th>Fecha registro</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($clientes && $clientes->num_rows > 0): ?>
            <?php while ($c = $clientes->fetch_assoc()): ?>
            <tr>
                <td><?= $c['id_cliente'] ?></td>
                <td><?= htmlspecialchars($c['nombre']) ?></td>
                <td><?= htmlspecialchars($c['telefono']) ?></td>
                <td><?= htmlspecialchars($c['email']) ?></td>
                <td><?= htmlspecialchars($c['direccion']) ?></td>
                <td><?= date("d/m/Y H:i", strtotime($c['fecha_registro'])) ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-muted">No se encontraron clientes.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
</div>

<div class="text-center mt-3">
    <a href="index.php?controller=dashboard&action=home" class="btn btn-secondary">
        Volver al panel
    </a>
</div>

<?php
$contenido = ob_get_clean();
include __DIR__ . "/base.php";
?>