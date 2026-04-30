<?php ob_start(); ?>

<h2 class="mb-4">Carrito</h2>

<table class="table table-bordered">

<tr>
<th>Producto</th>
<th>Precio</th>
<th>Cantidad</th>
<th>Subtotal</th>
<th></th>
</tr>

<?php foreach($items as $item): ?>

<tr>
<td><?= $item['nombre'] ?></td>
<td>$<?= $item['precio'] ?></td>
<td><?= $item['cantidad'] ?></td>
<td>$<?= $item['subtotal'] ?></td>

<td>
<a href="index.php?controller=venta&action=eliminar&id=<?= $item['id_producto'] ?>" class="btn btn-danger btn-sm">
Quitar
</a>
</td>
</tr>

<?php endforeach; ?>

</table>

<h4>Total: $<?= $total ?></h4>

<a href="index.php?controller=venta&action=index" class="btn btn-secondary">
Seguir comprando
</a>

<a href="index.php?controller=venta&action=formulario" class="btn btn-success">
Finalizar compra
</a>

<?php
$contenido = ob_get_clean();
include __DIR__ . "/base.php";
?>
