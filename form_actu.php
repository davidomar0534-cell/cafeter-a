<?php
session_start();
include "conexion.php";

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') {
    header("Location: sesion.php");
    exit();
}

$id = $_POST['id'];

$producto = seleccionar(
    "SELECT * FROM productos WHERE id = '$id'",
    $server, $db, $usr, $pass
);

$p = $producto[0];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Actualizar Producto</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    .btn{
        transition: all 0.3s ease;
    }
    .btn-success:hover{
        background: #4B2C20;
        border-color:#4B2C20;
        transform:scale(1.03);
    }
    .btn-warning:hover{
        background:#D9944E;
        border-color:#D9944E;
        color:#4B2C20;
        transform:scale(1.03);
    }
    .btn-secondary {
        background-color: #C7493A;
    }

    .btn-secondary:hover{
        background:#C7493A;
        border-color:#C7493A;
        transform:scale(1.03);
    }
</style>
</head>

<body style="background:#F5E5C9">

<div class="container mt-5">
<div class="card shadow p-4 mx-auto" style="max-width:500px">

<h3 class="text-center mb-4">✏️ Editar Producto</h3>

<form action="actu_producto.php" method="POST">
    <input type="hidden" name="id" value="<?= $p['id'] ?>">

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input class="form-control" name="nombre" value="<?= $p['nombre'] ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Precio</label>
        <input class="form-control" name="precio" type="number" step="0.01" value="<?= $p['precio'] ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Tipo</label>
        <select class="form-select" name="tipo" required>
            <option <?= $p['tipo']=="Caliente"?"selected":"" ?>>Caliente</option>
            <option <?= $p['tipo']=="Frío"?"selected":"" ?>>Frío</option>
            <option <?= $p['tipo']=="Snack"?"selected":"" ?>>Snack</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea class="form-control" name="descripcion"><?= $p['descripcion'] ?></textarea>
    </div>

    <div class="d-grid gap-2">
        <button class="btn btn-success">💾 Guardar cambios</button>
    </div>
</form>

<hr>

<form action="form_stock.php" method="POST">
    <input type="hidden" name="id" value="<?= $p['id'] ?>">
    <div class="d-grid gap-2">
        <button class="btn btn-warning">📦 Actualizar cantidad</button>
    </div>
</form>

<div class="d-grid gap-2 mt-3">
    <a href="admin.php" class="btn btn-secondary">⬅ Volver</a>
</div>

</div>
</div>

</body>
</html>
