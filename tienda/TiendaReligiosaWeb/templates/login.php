<?php

// Si ya está logueado, redirigir
if (isset($_SESSION['usuario'])) {
    header("Location: index.php?accion=dashboard");
    exit();
}

// Mostrar error si existe
$error = $_GET['error'] ?? null;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de sesión - Tienda Religiosa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #b5d3e7, #f7f9fb);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background: #fff;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 380px;
            text-align: center;
        }
        .login-card h2 {
            margin-bottom: 1.5rem;
            color: #333;
        }
        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
        }
        footer {
            text-align: center;
            font-size: 0.85rem;
            color: #666;
            margin-top: 1rem;
        }
    </style>
</head>

<body>

<div class="login-card">
    <h2>🕊️ Tienda Religiosa</h2>

    <!-- FORMULARIO -->
    <form method="POST" action="index.php?controller=auth&action=validar">

        <div class="mb-3">
            <label class="form-label">Usuario</label>
            <input type="text" class="form-control" name="usuario" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" class="form-control" name="password" required>
        </div>

        <!-- ERROR -->
        <?php if ($error): ?>
            <div class="alert alert-danger">
                Usuario o contraseña incorrectos
            </div>
        <?php endif; ?>

        <button type="submit" class="btn btn-primary w-100">
            Ingresar
        </button>

    </form>
    
    <hr class="my-3">

    <a href="index.php?controller=auth&action=invitado"
       class="btn btn-outline-success w-100">
       🛒 Soy Cliente — Entrar a la tienda
    </a>
    
    <footer>
        <p>© 2025 Tienda de Artículos Religiosos</p>
    </footer>
</div>

</body>
</html>
