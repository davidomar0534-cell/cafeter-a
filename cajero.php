<?php
session_start();
include "conexion.php";

// ✅ SOLO CAJERO
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'cajero') {
    header("Location: sesion.php");
    exit();
}

// ✅ INICIALIZAR CARRITO
if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

// ✅ OBTENER PRODUCTOS SOLO CON STOCK
$calientes = seleccionar("SELECT * FROM productos WHERE tipo = 'Caliente' AND cantidad > 0", $server, $db, $usr, $pass);
$frias     = seleccionar("SELECT * FROM productos WHERE tipo = 'Fria' AND cantidad > 0", $server, $db, $usr, $pass);
$snacks    = seleccionar("SELECT * FROM productos WHERE tipo = 'Snack' AND cantidad > 0", $server, $db, $usr, $pass);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Cajero</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #F5E5C9;
        }

        .navbar {
            background-color: #4B2C20;
        }

        .navbar-brand,
        .nav-link {
            color: #F5E5C9 !important;
        }

        .btn-principal {
            background-color: #4B2C20;
            color: #fff;
        }

        .btn-principal:hover {
            background-color: #D9944E;
        }

        .btn-danger-custom {
            background-color: #C7493A;
            color: #fff;
        }

        .precio {
            color: #D9944E;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .card-producto {
            border-radius: 15px;
        }

        .titulo-seccion {
            color: #4B2C20;
            font-weight: bold;
        }

        .table thead {
            background-color: #4B2C20;
            color: #fff;
        }
        .btn-danger-custom:hover {
            background-color: #F5E5C9 ; 
            color: #4B2C20 ;
        }

    </style>
</head>

<body>

<!-- ================== NAVBAR ================== -->
<nav class="navbar navbar-expand-lg mb-4">
    <div class="container">
        <span class="navbar-brand fw-bold">☕ Coffe Cream and Sugar | Cajero</span>
        <span class="navbar-brand fw-bold">☕ Panel del Cajero</span>

        <div class="d-flex gap-2">
            <a href="reporte_ventas.php" class="btn btn-warning">📊 Reporte</a>
            <a href="cerrarsesion.php" class="btn btn-danger-custom">🚪 Salir</a>
        </div>
    </div>
</nav>

<div class="container">

<!-- ================== CARRITO ================== -->
<div class="card shadow p-4 mb-4">
    <h4 class="titulo-seccion mb-3">🛒 Venta Actual</h4>

    <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>

            <?php
            $total = 0;

            if (count($_SESSION["carrito"]) > 0) {
                foreach ($_SESSION["carrito"] as $item) {
                    $subtotal = $item["precio"] * $item["cantidad"];
                    $total += $subtotal;
            ?>
                <tr>
                    <td><?= $item["nombre"] ?></td>
                    <td>$<?= number_format($item["precio"],2) ?></td>
                    <td><?= $item["cantidad"] ?></td>
                    <td>$<?= number_format($subtotal,2) ?></td>
                    <td>
                        <form action="eliminar_carrito.php" method="POST">
                            <input type="hidden" name="id_producto" value="<?= $item['id'] ?>">
                            <button class="btn btn-danger-custom btn-sm">🗑️</button>
                        </form>
                    </td>
                </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='5'>No hay productos en la venta</td></tr>";
            }
            ?>
            </tbody>

            <tfoot>
                <tr>
                    <th colspan="3">TOTAL</th>
                    <th colspan="2">$<?= number_format($total,2) ?></th>
                </tr>
            </tfoot>
        </table>
    </div>

    <form action="detalle_venta.php" method="POST">
        <button class="btn btn-principal w-100 mt-2">✅ Registrar Venta</button>
    </form>
</div>

<!-- ================== PRODUCTOS ================== -->
<div class="card shadow p-4 mb-5">
    <h4 class="titulo-seccion text-center mb-4">📦 Productos Disponibles</h4>

    <!-- CALIENTES -->
    <h5 class="titulo-seccion">🥵 Bebidas Calientes</h5>
    <div class="row">
        <?php foreach ($calientes as $p) { ?>
        <div class="col-md-4 mb-3">
            <div class="card card-producto shadow-sm h-100">
                <div class="card-body text-center">
                    <h5><?= $p['nombre'] ?></h5>
                    <p class="precio">$<?= number_format($p['precio'],2) ?></p>
                    <p>Stock: <?= $p['cantidad'] ?></p>

                    <form action="agregar_carrito.php" method="POST">
                        <input type="hidden" name="id_producto" value="<?= $p['id'] ?>">
                        <div class="d-flex gap-2">
                            <input type="number" name="cantidad" class="form-control" min="1" max="<?= $p['cantidad'] ?>" value="1" required>
                            <button class="btn btn-principal">➕</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>

    <!-- FRÍAS -->
    <h5 class="titulo-seccion mt-4">🧊 Bebidas Frías</h5>
    <div class="row">
        <?php foreach ($frias as $p) { ?>
        <div class="col-md-4 mb-3">
            <div class="card card-producto shadow-sm h-100">
                <div class="card-body text-center">
                    <h5><?= $p['nombre'] ?></h5>
                    <p class="precio">$<?= number_format($p['precio'],2) ?></p>
                    <p>Stock: <?= $p['cantidad'] ?></p>

                    <form action="agregar_carrito.php" method="POST">
                        <input type="hidden" name="id_producto" value="<?= $p['id'] ?>">
                        <div class="d-flex gap-2">
                            <input type="number" name="cantidad" class="form-control" min="1" max="<?= $p['cantidad'] ?>" value="1" required>
                            <button class="btn btn-principal">➕</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>

    <!-- SNACKS -->
    <h5 class="titulo-seccion mt-4">🍪 Snacks</h5>
    <div class="row">
        <?php foreach ($snacks as $p) { ?>
        <div class="col-md-4 mb-3">
            <div class="card card-producto shadow-sm h-100">
                <div class="card-body text-center">
                    <h5><?= $p['nombre'] ?></h5>
                    <p class="precio">$<?= number_format($p['precio'],2) ?></p>
                    <p>Stock: <?= $p['cantidad'] ?></p>

                    <form action="agregar_carrito.php" method="POST">
                        <input type="hidden" name="id_producto" value="<?= $p['id'] ?>">
                        <div class="d-flex gap-2">
                            <input type="number" name="cantidad" class="form-control" min="1" max="<?= $p['cantidad'] ?>" value="1" required>
                            <button class="btn btn-principal">➕</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

</div>
</body>
</html>
