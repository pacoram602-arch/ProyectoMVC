<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Agregar Nuevo Producto</h2>

    <form method="POST"
          action="index.php?controller=producto&action=guardar"
          class="card p-4 shadow-lg">

        <div class="mb-3">
            <label class="form-label">Nombre del producto:</label>
            <input type="text"
                   class="form-control"
                   name="nombre"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Descripcion:</label>
            <textarea class="form-control"
                      name="descripcion"
                      required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Categoria:</label>
            <input type="text"
                   class="form-control"
                   name="categoria"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Precio:</label>
            <input type="number"
                   step="0.01"
                   class="form-control"
                   name="precio"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Cantidad en stock:</label>
            <input type="number"
                   class="form-control"
                   name="stock"
                   required>
        </div>

        <div class="d-flex justify-content-between">

            <a href="index.php?controller=producto&action=listar"
               class="btn btn-secondary">
                Volver
            </a>

            <button type="submit"
                    class="btn btn-success">
                Agregar producto
            </button>

        </div>

    </form>
</div>

<?php
$contenido = ob_get_clean();
include __DIR__ . "/base.php";
?>
