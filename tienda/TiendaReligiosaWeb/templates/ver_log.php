<?php ob_start(); ?>

<h2 class="text-center mb-4">📜 Registro de Actividades</h2>

<!-- BUSCADOR -->
<form method="GET" action="index.php" class="d-flex mb-4">
    <input type="hidden" name="controller" value="usuario">
    <input type="hidden" name="action" value="log">

    <input type="text"
           name="search"
           class="form-control w-50"
           placeholder="Buscar por usuario o ID..."
           value="<?= htmlspecialchars($search ?? '') ?>">

    <button class="btn btn-primary ms-2">Buscar</button>
</form>

<div class="table-responsive">
    <table class="table table-striped table-bordered text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID Log</th>
                <th>Usuario</th>
                <th>Acción</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($logs && $logs->num_rows > 0): ?>
                <?php while ($log = $logs->fetch_assoc()): ?>
                <tr>
                    <td><?= $log['id_log'] ?></td>
                    <td><?= htmlspecialchars($log['nombre_usuario']) ?></td>
                    <td><?= htmlspecialchars($log['accion']) ?></td>
                    <td><?= date("d/m/Y H:i", strtotime($log['fecha'])) ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-muted">No se encontraron registros.</td>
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
