<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Detalle Pedido</title>
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2 class="mb-4 text-center">
Pedido #<?= $pedido['id_pedido'] ?>
</h2>

<table class="table table-bordered">

<tr>
<th>Fecha</th>
<td><?= $pedido['fecha_pedido'] ?></td>
</tr>

<tr>
<th>Estado</th>
<td><?= $pedido['estado'] ?></td>
</tr>

<tr>
<th>Total</th>
<td>$<?= number_format($pedido['total'],2) ?></td>
</tr>

</table>

<h4>Productos</h4>

<table class="table table-striped">

<thead class="table-dark">
<tr>
<th>Producto</th>
<th>Cantidad</th>
<th>Precio</th>
<th>Subtotal</th>
</tr>
</thead>

<tbody>

<?php while($d = $detalle->fetch_assoc()): ?>

<tr>
<td><?= $d['nombre'] ?></td>
<td><?= $d['cantidad'] ?></td>
<td>$<?= number_format($d['precio'],2) ?></td>
<td>$<?= number_format($d['subtotal'],2) ?></td>
</tr>

<?php endwhile; ?>

</tbody>
</table>

<?php if(isset($modo_admin) && $modo_admin): ?>

<a href="index.php?controller=pedido&action=admin" class="btn btn-secondary w-100">
    Volver
</a>

<?php else: ?>

<a href="index.php?controller=pedido&action=index" class="btn btn-primary w-100">
    Nuevo Pedido
</a>

<?php endif; ?>

</div>
</body>
</html>
