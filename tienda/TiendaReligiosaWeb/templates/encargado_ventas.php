<?php ob_start(); ?>

<h2 class="text-center mb-4">Ventas registradas</h2>

<form method="GET" class="d-flex justify-content-center mb-4">
    <input type="hidden" name="controller" value="venta">
    <input type="hidden" name="action" value="listar">

    <input type="text" name="busqueda" class="form-control w-50"
        placeholder="Buscar..."
        value="<?= htmlspecialchars($busqueda ?? '') ?>">

    <button class="btn btn-primary ms-2">Buscar</button>
</form>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Total</th>
            <th>Usuario</th>
            <th>Fecha</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
    <?php if ($ventas && $ventas->num_rows > 0): ?>
        <?php while ($v = $ventas->fetch_assoc()): ?>
            <tr>
                <td><?= $v['id_venta'] ?></td>
                <td>$<?= $v['total'] ?></td>
                <td><?= $v['realizado_por'] ?></td>
                <td><?= $v['fecha_venta'] ?></td>
                <td><?= $v['estado'] ?></td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="5" class="text-center">Sin resultados</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>

<div class="text-center mt-4">
    <a href="index.php?controller=dashboard&action=home" class="btn btn-secondary">
        Volver al panel
    </a>
</div>

<?php
$contenido = ob_get_clean();
include __DIR__ . "/base.php";
?>