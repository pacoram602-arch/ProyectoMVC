<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Religiosa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">

        <a class="navbar-brand" href="#">Tienda Religiosa</a>

        <div class="d-flex">

            <?php if (isset($_SESSION['rol'])): ?>
                <a href="index.php?controller=dashboard&action=home"
                   class="btn btn-outline-light me-2">
                   Panel
                </a>

                <a href="index.php?controller=auth&action=logout"
                   class="btn btn-danger">
                   Cerrar sesión
                </a>
            <?php endif; ?>

        </div>
    </div>
</nav>

<main class="container py-4">
    <?php echo $contenido; ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
