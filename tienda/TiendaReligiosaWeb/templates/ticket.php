<?php
if (!isset($venta) || !isset($detalle)) {
    die("Error al generar ticket");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ticket de Compra</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<style>
.ticket{
    max-width:600px;
    margin:auto;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 0 15px rgba(0,0,0,.15);
}
</style>

</head>
<body class="bg-light">

<div class="ticket mt-5">

    <h2 class="text-center">🧾 Ticket de Compra</h2>
    <hr>

    <p><strong>Venta #:</strong> <?= $venta['id_venta'] ?></p>
    <p><strong>Fecha:</strong> <?= $venta['fecha_venta'] ?></p>
    <p><strong>Estado:</strong> <?= $venta['estado'] ?></p>

    <hr>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Producto</th>
                <th>Cant.</th>
                <th>Precio</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>

        <?php while($fila = $detalle->fetch_assoc()): ?>

        <tr>
            <td><?= $fila['nombre'] ?></td>
            <td><?= $fila['cantidad'] ?></td>
            <td>$<?= number_format($fila['precio'],2) ?></td>
            <td>$<?= number_format($fila['subtotal'],2) ?></td>
        </tr>

        <?php endwhile; ?>

        </tbody>
    </table>

    <h4 class="text-end">
        Total: $<?= number_format($venta['total'],2) ?>
    </h4>

    <hr>

    <div class="text-center mt-3">

    <?php if(isset($modo_admin) && $modo_admin): ?>

        <a href="index.php?controller=venta&action=admin"
            class="btn btn-secondary w-100">
            Volver a ventas
        </a>

    <?php else: ?>

        <button onclick="window.print()" class="btn btn-secondary w-100 mb-2">
            Imprimir Ticket
        </button>

        <a href="index.php?controller=venta&action=index"
            class="btn btn-primary w-100 mb-2">
            Seguir comprando
        </a>

        <a href="index.php?controller=auth&action=logout"
            class="btn btn-danger w-100">
            Cerrar sesión
        </a>

    <?php endif; ?>

</div>
</div>

</body>
</html>
