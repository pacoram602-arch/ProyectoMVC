<?php ob_start(); ?>

<h2 class="text-center mb-4">📦 Pedidos Registrados</h2>

<div class="table-responsive">
<table class="table table-bordered table-striped text-center align-middle">

    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Usuario</th>
            <th>Fecha Pedido</th>
            <th>Fecha Entrega</th>
            <th>Subtotal</th>
            <th>IVA</th>
            <th>Envío</th>
            <th>Total</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
    <?php while($p = $pedidos->fetch_assoc()): ?>

        <?php
            // Calcular días restantes para entrega
            $hoy = strtotime(date('Y-m-d'));
            $entrega = $p['fecha_entrega'] ? strtotime($p['fecha_entrega']) : null;
            $diasRestantes = $entrega ? ($entrega - $hoy) / 86400 : null;
            $puedeCancelar = $diasRestantes === null || $diasRestantes > 3;
        ?>

        <tr>
            <td><?= $p['id_pedido'] ?></td>
            <td><?= $p['usuario'] ?></td>
            <td><?= $p['fecha_pedido'] ?? '-' ?></td>
            <td><?= $p['fecha_entrega'] ?? 'Por definir' ?></td>
            <td>$<?= number_format($p['subtotal'], 2) ?></td>
            <td>$<?= number_format($p['iva'], 2) ?></td>
            <td>$<?= number_format($p['costo_envio'], 2) ?></td>
            <td>$<?= number_format($p['total'], 2) ?></td>
            <td><?= $p['estado'] ?></td>
            <td>

                <a href="index.php?controller=pedido&action=detalle&id=<?= $p['id_pedido'] ?>"
                   class="btn btn-primary btn-sm">Ver</a>

                <?php if($p['estado'] == 'Pendiente'): ?>

                    <a href="index.php?controller=pedido&action=enviar&id=<?= $p['id_pedido'] ?>"
                       class="btn btn-warning btn-sm">Enviar</a>

                    <?php if($puedeCancelar): ?>
                        <a href="index.php?controller=pedido&action=cancelar&id=<?= $p['id_pedido'] ?>"
                           class="btn btn-danger btn-sm">Cancelar</a>
                    <?php endif; ?>

                <?php endif; ?>

                <?php if($p['estado'] == 'Enviado'): ?>

                    <?php if($puedeCancelar): ?>
                        <a href="index.php?controller=pedido&action=cancelar&id=<?= $p['id_pedido'] ?>"
                           class="btn btn-danger btn-sm">Cancelar</a>
                    <?php endif; ?>

                <?php endif; ?>

            </td>
        </tr>

    <?php endwhile; ?>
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
