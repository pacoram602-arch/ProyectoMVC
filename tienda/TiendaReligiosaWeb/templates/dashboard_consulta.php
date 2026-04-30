<?php
ob_start();
?>

<style>
    .panel {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }

    .card-custom {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        text-align: center;
        transition: 0.3s;
    }

    .card-custom:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.2);
    }

    .card-custom a {
        text-decoration: none;
        color: #283593;
        font-weight: bold;
        display: block;
        margin-top: 10px;
    }
</style>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>📋 Panel de Consulta</h2>
        <div>
            👤 <strong><?php echo $_SESSION['usuario']; ?></strong>
        </div>
    </div>

    <p>Desde aquí puedes consultar información general del sistema sin modificar los datos.</p>

    <div class="panel">

        <div class="card-custom">
            <h5>📦 Ver Productos</h5>
            <a href="?accion=productos">Consultar</a>
        </div>

        <div class="card-custom">
            <h5>💰 Ver Ventas</h5>
            <a href="?accion=ver_ventas">Ver Ventas</a>
        </div>

        <div class="card-custom">
            <h5>🚚 Ver Proveedores</h5>
            <a href="?accion=ver_proveedores">Consultar</a>
        </div>

        <div class="card-custom">
            <h5>👥 Ver Clientes</h5>
            <a href="?accion=ver_clientes">Consultar</a>
        </div>

        <div class="card-custom">
            <h5>📜 Registro de Operaciones</h5>
            <a href="?accion=ver_log">Consultar</a>
        </div>

    </div>

</div>

<footer class="text-center mt-4 text-muted">
    <p>Sistema de Gestión - Tienda Religiosa © 2025</p>
</footer>

<?php
$contenido = ob_get_clean();
include("base.php");
?>


