<?php
ob_start();
?>

<div class="text-end p-3">
    <a href="?accion=ventas" class="btn btn-danger">Regresar al Menu Ventas</a>
</div>

<div class="container mt-4">

    <h2 class="text-center mb-4">Realizar Compra</h2>

    <div class="row justify-content-center">
        <div class="col-md-6">

            <!-- TARJETA DEL PRODUCTO -->
            <div class="card shadow-sm mb-4">
                <img src="static/uploads/<?php echo $producto['imagen']; ?>"
                     class="card-img-top"
                     style="height: 260px; object-fit: cover;">

                <div class="card-body text-center">
                    <h4 class="card-title"><?php echo $producto['nombre']; ?></h4>

                    <p class="text-muted"><?php echo $producto['descripcion']; ?></p>

                    <p class="fw-bold fs-5">
                        Precio normal: $<?php echo $producto['precio']; ?>
                    </p>

                    <p class="fw-bold text-success">
                        Precio con IVA: $<?php echo number_format($precio_final, 2); ?>
                    </p>

                    <p class="text-secondary">
                        Stock disponible: <?php echo $producto['stock']; ?>
                    </p>
                </div>
            </div>

            <!-- FORMULARIO DE COMPRA -->
            <div class="card shadow-sm p-4">

                <form action="?accion=realizar_venta&id=<?php echo $producto['id_producto']; ?>" method="POST">

                    <!-- DATOS DEL CLIENTE -->
                    <h5 class="mb-3">Datos del Cliente</h5>

                    <label class="form-label">Nombre:</label>
                    <input type="text" name="nombre" class="form-control mb-2" required>

                    <label class="form-label">Teléfono:</label>
                    <input type="text" 
                           name="telefono" 
                           class="form-control mb-2"
                           required
                           pattern="[0-9]{10}"
                           maxlength="10"
                           minlength="10"
                           title="El número telefónico debe contener exactamente 10 dígitos numéricos">

                    <label class="form-label">Correo electrónico:</label>
                    <input type="email" name="email" class="form-control mb-2" required>

                    <label class="form-label">Dirección:</label>
                    <input type="text" name="direccion" class="form-control mb-3" required>

                    <!-- DATOS DEL PRODUCTO -->
                    <h5 class="mb-3">Detalles de Compra</h5>

                    <label class="form-label">Cantidad:</label>
                    <input type="number" 
                           name="cantidad" 
                           class="form-control mb-3"
                           min="1" max="<?php echo $producto['stock']; ?>" 
                           required>

                    <!-- ID OCULTO -->
                    <input type="hidden" name="id_producto" value="<?php echo $producto['id_producto']; ?>">

                    <button class="btn btn-primary w-100">
                        Realizar Compra
                    </button>

                </form>

            </div>

        </div>
    </div>

</div>

<?php
$contenido = ob_get_clean();
include("base.php");
?>
