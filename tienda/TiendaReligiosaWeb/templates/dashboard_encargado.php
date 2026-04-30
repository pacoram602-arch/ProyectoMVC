<?php
ob_start();
?>

<div class="container mt-4">

<h2 class="text-center mb-4">Panel del Encargado</h2>

<div class="text-end mb-3">
Bienvenido, <strong><?php echo $_SESSION['usuario']; ?></strong>
</div>

<div class="row">

<div class="col-md-4 mb-3">
<div class="card p-3">
<h5>🧾 Ventas</h5>
<p>Consultar ventas.</p>

<a href="index.php?controller=venta&action=listar"
class="btn btn-primary w-100">
Ver ventas
</a>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="card p-3">
<h5>👥 Usuarios</h5>
<p>Consultar usuarios.</p>

<a href="index.php?controller=usuario&action=listar"
class="btn btn-primary w-100">
Ver usuarios
</a>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="card p-3">
<h5>📋 Log</h5>
<p>Historial del sistema.</p>

<a href="index.php?controller=usuario&action=log"
class="btn btn-primary w-100">
Ver log
</a>

</div>
</div>

<div class="col-md-4 mb-3">
    <div class="card p-3">
        <h5>📦 Pedidos</h5>
        <p>Realizar pedidos.</p>

        <a href="index.php?controller=pedido&action=index"
           class="btn btn-primary w-100">
            Realizar pedido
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
