<?php ob_start(); ?>

<h2 class="text-center mb-4">Gestión de Productos</h2>

<?php if(isset($_GET['error'])): ?>
    <?php if($_GET['error'] == 'no_eliminar'): ?>
        <div class="alert alert-danger">
            ⚠️ No se puede eliminar este producto porque tiene ventas o pedidos registrados.
        </div>
    <?php elseif($_GET['error'] == 'eliminado'): ?>
        <div class="alert alert-success">
            ✅ Producto eliminado correctamente.
        </div>
    <?php endif; ?>
<?php endif; ?>

<div class="d-flex justify-content-between mb-3">

    <a href="index.php?controller=dashboard&action=home"
       class="btn btn-secondary">
       Volver al panel
    </a>

    <a href="index.php?controller=producto&action=agregar"
       class="btn btn-success">
       ➕ Agregar producto
    </a>

</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>

    <?php while($producto = $productos->fetch_assoc()): ?>

        <tr>
            <td><?= $producto['id_producto'] ?></td>
            <td><?= $producto['nombre'] ?></td>
            <td><?= $producto['descripcion'] ?></td>
            <td><?= $producto['categoria'] ?></td>
            <td>$<?= $producto['precio'] ?></td>
            <td><?= $producto['stock'] ?></td>

            <td>

                <a href="index.php?controller=producto&action=editar&id=<?= $producto['id_producto'] ?>"
                   class="btn btn-warning btn-sm">
                   Editar
                </a>

                <a href="index.php?controller=producto&action=eliminar&id=<?= $producto['id_producto'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('¿Eliminar producto?')">
                   Eliminar
                </a>

            </td>
        </tr>

    <?php endwhile; ?>

    </tbody>
</table>

<?php
$contenido = ob_get_clean();
include __DIR__ . "/base.php";
?>
