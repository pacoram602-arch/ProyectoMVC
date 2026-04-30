<?php

class DashboardController {

    public function home() {

        if (!isset($_SESSION['rol'])) {
            header("Location: index.php");
            exit();
        }

        if ($_SESSION['rol'] == 'administrador') {
            include __DIR__ . "/../templates/dashboard_admin.php";
        } elseif ($_SESSION['rol'] == 'encargado') {
            include __DIR__ . "/../templates/dashboard_encargado.php";
        } else {
            header("Location: index.php?controller=venta&action=index");
            exit();
        }

    }

}
?>
