<?php ob_start(); ?>

<h2 class="text-center mb-4">Ventas Registradas</h2>

<a href="index.php?controller=dashboard&action=home"
class="btn btn-secondary mb-3">
⬅ Volver
</a>

<table class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
<th>ID</th>
<th>Fecha</th>
<th>Total</th>
<th>Estado</th>
<th>Usuario</th>
<th>Acción</th>
</tr>
</thead>

<tbody>

<?php while($v = $ventas->fetch_assoc()): ?>

<tr>
<td><?= $v['id_venta'] ?></td>
<td><?= $v['fecha_venta'] ?></td>
<td>$<?= number_format($v['total'],2) ?></td>
<td><?= $v['estado'] ?></td>
<td><?= $v['usuario'] ?></td>

<td>
<a href="index.php?controller=venta&action=detalle&id=<?= $v['id_venta'] ?>"
class="btn btn-info btn-sm">
Ver detalle
</a>

<?php if($v['estado'] != 'Cancelada'): ?>

<a href="index.php?controller=venta&action=cancelar&id=<?= $v['id_venta'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('¿Cancelar esta venta?');">
Cancelar
</a>

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

</tbody>
</table>

<?php
$contenido = ob_get_clean();
include("base.php");
?>
