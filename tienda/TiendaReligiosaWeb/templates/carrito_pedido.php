<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Carrito Pedido</title>
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2 class="mb-4 text-center">Carrito de Pedido</h2>

<?php if(empty($items)): ?>

<div class="alert alert-warning text-center">
No hay productos agregados.
</div>

<div class="text-center">
<a href="index.php?controller=pedido&action=index"
class="btn btn-primary">
Volver
</a>
</div>

<?php else: ?>

<table class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
<th>Producto</th>
<th>Precio</th>
<th>Cantidad</th>
<th>Subtotal</th>
<th>Acción</th>
</tr>
</thead>

<tbody>

<?php foreach($items as $p): ?>

<tr>
<td><?= $p['nombre'] ?></td>

<td>$<?= number_format($p['precio'],2) ?></td>

<td><?= $p['cantidad'] ?></td>

<td>$<?= number_format($p['subtotal'],2) ?></td>

<td>
<a href="index.php?controller=pedido&action=eliminar&id=<?= $p['id_producto'] ?>"
class="btn btn-danger btn-sm">
Quitar
</a>
</td>
</tr>

<?php endforeach; ?>

</tbody>
</table>

<div class="card p-4 shadow">

<p><strong>Subtotal:</strong>
$<?= number_format($subtotal,2) ?></p>

<p><strong>IVA:</strong>
$<?= number_format($iva,2) ?></p>

<p><strong>Envío:</strong>
$<?= number_format($envio,2) ?></p>

<h4 class="text-success">
Total:
$<?= number_format($total,2) ?>
</h4>

<div class="mt-3">

<a href="index.php?controller=pedido&action=formulario"
class="btn btn-success w-100 mb-2">
Finalizar Pedido
</a>

<a href="index.php?controller=pedido&action=index"
class="btn btn-secondary w-100">
Seguir agregando
</a>

</div>
</div>

<?php endif; ?>

</div>
</body>
</html>
