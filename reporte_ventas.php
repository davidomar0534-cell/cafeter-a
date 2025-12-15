<?php
session_start();
include "conexion.php";

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'cajero') {
    header("Location: sesion.php");
    exit();
}

$registros = seleccionar(
    "SELECT * FROM detalle_venta ORDER BY id ASC",
    $server, $db, $usr, $pass
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #F5E5C9;
        }

        /* NAVBAR */
        .navbar-custom {
            background-color: #4B2C20;
        }

        /* CARD PRINCIPAL */
        .card-custom {
            border-radius: 15px;
            border: none;
        }

        /* TITULOS */
        .titulo {
            color: #4B2C20;
            font-weight: bold;
        }

        /* TABLA */
        .table thead {
            background-color: #4B2C20;
            color: #F5E5C9;
        }

        .table tbody tr:hover {
            background-color: #F5E5C9;
        }

        /* BADGE SUBTOTAL */
        .badge-subtotal {
            background-color: #C7493A;
            font-size: 0.9rem;
        }

        /* BOTONES */
        .btn-volver {
            background-color: #D9944E;
            color: #4B2C20;
            font-weight: bold;
            border-radius: 10px;
            border: none;
        }

        .btn-volver:hover {
            background-color: #C7493A;
            color: #fff;
        }
    </style>
</head>

<body>

<!-- NAVBAR SUPERIOR -->
<nav class="navbar navbar-custom navbar-dark shadow mb-4">
    <div class="container-fluid px-4">
        <span class="navbar-brand fw-bold">☕ Coffe Cream and Sugar | Cajero</span>  
        <span class="navbar-brand fw-bold">
            📄 Reporte de Ventas
        </span>

        <a href="cajero.php" class="btn btn-volver">
            ⬅ Volver al Cajero
        </a>
    </div>
</nav>

<div class="container mb-5">

    <!-- CARD -->
    <div class="card card-custom shadow p-4">
        
        <h4 class="text-center titulo mb-4">
            📊 Detalle de Ventas Registradas
        </h4>

        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead>
                    <tr>
                        <th>ID Detalle</th>
                        <th>ID Venta</th>
                        <th>ID Producto</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>

                <?php if ($registros && count($registros) > 0) { ?>
                    <?php foreach ($registros as $fila) { ?>
                        <tr>
                            <td><?= $fila['id'] ?></td>
                            <td><?= $fila['id_venta'] ?></td>
                            <td><?= $fila['id_producto'] ?></td>
                            <td><?= $fila['cantidad'] ?></td>
                            <td>$<?= number_format($fila['precio'], 2) ?></td>
                            <td>
                                <span class="badge badge-subtotal p-2">
                                    $<?= number_format($fila['cantidad'] * $fila['precio'], 2) ?>
                                </span>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="6" class="fw-bold text-danger">
                            No hay ventas registradas
                        </td>
                    </tr>
                <?php } ?>  

                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>

