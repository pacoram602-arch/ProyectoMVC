<?php
ob_start();
?>

<h2 class="text-center mb-4">Editar Producto</h2>

<form method="POST"
      action="index.php?controller=producto&action=actualizar"
      class="card p-4 shadow-lg">

    <input type="hidden"
           name="id"
           value="<?= $producto['id_producto']; ?>">

    <div class="mb-3">
        <label class="form-label">Nombre:</label>
        <input type="text"
               name="nombre"
               class="form-control"
               value="<?= htmlspecialchars($producto['nombre']); ?>"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Descripcion:</label>
        <textarea name="descripcion"
                  class="form-control"
                  required><?= htmlspecialchars($producto['descripcion']); ?></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Categoria:</label>
        <input type="text"
               name="categoria"
               class="form-control"
               value="<?= htmlspecialchars($producto['categoria']); ?>"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Precio:</label>
        <input type="number"
               step="0.01"
               name="precio"
               class="form-control"
               value="<?= $producto['precio']; ?>"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Stock:</label>
        <input type="number"
               name="stock"
               class="form-control"
               value="<?= $producto['stock']; ?>"
               required>
    </div>

    <div class="d-flex justify-content-between">

        <a href="index.php?controller=producto&action=listar"
           class="btn btn-secondary">
            Volver
        </a>

        <button type="submit"
                class="btn btn-success">
            Guardar cambios
        </button>

    </div>

</form>

<?php
$contenido = ob_get_clean();
include __DIR__ . "/base.php";
?>
