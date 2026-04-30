<?php
ob_start();
?>

<div class="container mt-4">

<h2 class="text-center mb-4">Panel del Administrador</h2>

<div class="text-end mb-3">
Bienvenido, <strong><?php echo $_SESSION['usuario']; ?></strong>
</div>

<div class="row">

<div class="col-md-4 mb-3">
<div class="card p-3">
<h5>📦 Productos</h5>
<p>Gestion del inventario.</p>

<a href="index.php?controller=producto&action=listar"
class="btn btn-primary w-100">
Gestionar productos
</a>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="card p-3">
<h5>💰 Ventas</h5>
<p>Consultar ventas realizadas.</p>

<a href="index.php?controller=venta&action=admin"
class="btn btn-primary w-100">
Ver ventas
</a>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="card p-3">
<h5>👥 Usuarios</h5>
<p>Administrar usuarios.</p>

<a href="index.php?controller=usuario&action=listar"
class="btn btn-primary w-100">
Ver usuarios
</a>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="card p-3">
<h5>📋 Log</h5>
<p>Registro de actividades.</p>

<a href="index.php?controller=usuario&action=log"
class="btn btn-primary w-100">
Ver log
</a>
</div>
</div>

<div class="col-md-4 mb-3">
    <div class="card p-3">
        <h5>📦 Pedidos</h5>
        <p>Gestion de pedidos realizados.</p>

        <a href="index.php?controller=pedido&action=admin"
           class="btn btn-primary w-100">
            Gestionar pedidos
        </a>
    </div>
</div>

<div class="col-md-4 mb-3">
    <div class="card p-3">
        <h5>👤 Clientes</h5>
        <p>Consultar clientes registrados.</p>

        <a href="index.php?controller=cliente&action=listar"
           class="btn btn-primary w-100">
            Ver clientes
        </a>
    </div>
</div>

</div>
</div>

<?php
$contenido = ob_get_clean();
include __DIR__ . "/base.php";
?>
