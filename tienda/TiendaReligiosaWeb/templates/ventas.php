<?php ob_start(); ?>

<!-- BOTONES SUPERIORES -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">🛍️ Productos Disponibles</h2>
    <div>
        <a href="index.php?controller=venta&action=carrito" class="btn btn-success me-2">
            🛒 Ver carrito
        </a>
        <a href="index.php?controller=auth&action=logout" class="btn btn-danger">
            Cerrar sesión
        </a>
    </div>
</div>

<!-- BUSCADOR -->
<form method="GET" action="index.php" class="d-flex mb-4">
    <input type="hidden" name="controller" value="venta">
    <input type="hidden" name="action" value="index">
    <input type="text"
           name="search"
           class="form-control w-50"
           placeholder="Buscar producto..."
           value="<?= htmlspecialchars($search ?? '') ?>">
    <button class="btn btn-primary ms-2">Buscar</button>
</form>

<!-- SECCIÓN RECOMENDADOS (solo si no hay búsqueda activa) -->
<?php if(empty($search) && $recomendados && $recomendados->num_rows > 0): ?>

<div class="mb-5">
    <h4 class="mb-3">🔥 Más vendidos</h4>
    <div class="row">

        <?php 
        $medallas = ['🥇', '🥈', '🥉'];
        $i = 0;
        while($r = $recomendados->fetch_assoc()): ?>

        <div class="col-md-4 mb-3">
            <div class="card shadow border-warning" style="border-width: 2px; border-radius: 10px;">

                <div class="position-relative">
                    <img src="static/uploads/<?= $r['imagen'] ?>"
                         class="card-img-top"
                         style="height: 180px; object-fit: cover; border-radius: 10px 10px 0 0;">
                    <span class="position-absolute top-0 start-0 m-2 fs-4">
                        <?= $medallas[$i] ?>
                    </span>
                </div>

                <div class="card-body text-center">
                    <h5 class="card-title"><?= htmlspecialchars($r['nombre']) ?></h5>
                    <p class="text-muted small"><?= htmlspecialchars($r['descripcion']) ?></p>
                    <p class="fw-bold text-success fs-5">$<?= number_format($r['precio'], 2) ?></p>
                    <p class="text-secondary small">⭐ <?= $r['total_vendido'] ?> vendidos</p>
                    <a href="index.php?controller=venta&action=agregar&id=<?= $r['id_producto'] ?>"
                       class="btn btn-warning w-100">
                        Agregar al carrito
                    </a>
                </div>

            </div>
        </div>

        <?php $i++; endwhile; ?>

    </div>
    <hr>
</div>

<?php endif; ?>

<!-- TODOS LOS PRODUCTOS -->
<h4 class="mb-3">📦 Todos los productos</h4>

<?php if($productos && $productos->num_rows > 0): ?>
<div class="row">

    <?php while($p = $productos->fetch_assoc()): ?>
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm" style="border-radius: 10px;">

            <img src="static/uploads/<?= $p['imagen'] ?>"
                 class="card-img-top"
                 style="height: 200px; object-fit: cover; border-radius: 10px 10px 0 0;">

            <div class="card-body text-center">
                <h5 class="card-title"><?= htmlspecialchars($p['nombre']) ?></h5>
                <p class="card-text text-muted" style="min-height: 50px;">
                    <?= htmlspecialchars($p['descripcion']) ?>
                </p>
                <p class="fw-bold fs-5 text-success">$<?= number_format($p['precio'], 2) ?></p>
                <p class="text-secondary">Stock: <?= $p['stock'] ?></p>
                <a href="index.php?controller=venta&action=agregar&id=<?= $p['id_producto'] ?>"
                   class="btn btn-primary w-100">
                    Agregar al carrito
                </a>
            </div>

        </div>
    </div>
    <?php endwhile; ?>

</div>

<?php else: ?>
    <div class="alert alert-warning text-center">
        No se encontraron productos con esa búsqueda.
    </div>
<?php endif; ?>

<?php
$contenido = ob_get_clean();
include __DIR__ . "/base.php";
?>