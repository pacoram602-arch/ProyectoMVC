<?php
$search = $_GET['search'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Pedidos</title>
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-4">

<div class="d-flex justify-content-between mb-3">
    <h2>Pedidos</h2>

    <div>
        <a href="index.php?controller=pedido&action=carrito"
        class="btn btn-success">
        Ver carrito
        </a>

        <a href="index.php?controller=dashboard&action=home"
        class="btn btn-secondary">
        Volver
        </a>
    </div>
</div>

<div class="row">

<?php while($p = $productos->fetch_assoc()): ?>

<div class="col-md-4 mb-4">

<div class="card shadow">

<img src="static/uploads/<?= $p['imagen'] ?>"
style="height:220px; object-fit:cover;">

<div class="card-body text-center">

<h5><?= $p['nombre'] ?></h5>

<p><?= $p['descripcion'] ?></p>

<p class="text-success fw-bold">
$<?= number_format($p['precio'],2) ?>
</p>

<p>Stock: <?= $p['stock'] ?></p>

<a href="index.php?controller=pedido&action=agregar&id=<?= $p['id_producto'] ?>"
class="btn btn-primary">
Agregar
</a>

</div>
</div>
</div>

<?php endwhile; ?>

</div>
</div>
</body>
</html>
