<?php
session_start();
include "conexion.php";

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') {
    header("Location: sesion.php");
    exit();
}

$datos = seleccionar("SELECT * FROM productos", $server, $db, $usr, $pass);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#F5E5C9">

<nav class="navbar shadow mb-4" style="background:#4B2C20">
    <div class="container-fluid">
        <span class="navbar-brand text-light fw-bold">
            ☕ Coffee Cream and Sugar | Admin
        </span>
        <span class="text-light fw-bold">
            Bienvenido <?= $_SESSION['usuario'] ?>
        </span>
        <div>
            <a href="productos_agregar.php" class="btn btn-warning me-2">➕ Producto</a>
            <a href="cajeros_agregar.php" class="btn btn-warning me-2">👤 Cajero</a>
            <a href="cerrarsesion.php" class="btn btn-danger">Salir</a>
        </div>
    </div>
</nav>

<div class="container">

<h2 class="text-center mb-4">📦 Inventario</h2>

<div class="card shadow p-4">
<table class="table table-bordered text-center align-middle">
    <thead style="background:#4B2C20;color:#F5E5C9">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Tipo</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
    <?php foreach ($datos as $d): ?>
        <tr>
            <td><?= $d['id'] ?></td>
            <td><?= $d['nombre'] ?></td>
            <td>$<?= number_format($d['precio'],2) ?></td>
            <td><?= $d['cantidad'] ?></td>
            <td><?= $d['tipo'] ?></td>

            <td class="d-flex justify-content-center gap-2">

                <!-- ✏️ Editar datos (SIN cantidad) -->
                <form action="form_actu.php" method="POST">
                    <input type="hidden" name="id" value="<?= $d['id'] ?>">
                    <button class="btn btn-warning btn-sm" title="Editar producto">
                        ✏️
                    </button>
                </form>

                <!-- 📦 Editar stock -->
                <form action="form_stock.php" method="POST">
                    <input type="hidden" name="id" value="<?= $d['id'] ?>">
                    <button class="btn btn-primary btn-sm" title="Actualizar stock">
                        📦
                    </button>
                </form>

                <!-- 🗑️ Eliminar -->
                <form action="eliminar_producto.php" method="POST" 
                      onsubmit="return confirm('¿Eliminar este producto?')">
                    <input type="hidden" name="id" value="<?= $d['id'] ?>">
                    <button class="btn btn-danger btn-sm" title="Eliminar">
                        🗑️
                    </button>
                </form>

            </td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
</div>
</div>

</body>
</html>
