<?php
session_start();
include "conexion.php";

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') {
    header("Location: sesion.php");
    exit();
}

$id = $_POST['id'];

$producto = seleccionar(
    "SELECT id, nombre, cantidad FROM productos WHERE id = '$id'",
    $server, $db, $usr, $pass
);

$p = $producto[0];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Actualizar Stock</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    .btn{
        transition: all 0.3s ease;
    }
    .btn-primary:hover{
        background:#4B2C20;
        border-color:#4B2C20;
        transform:scale(1.03);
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
<div class="card shadow p-4 mx-auto" style="max-width:400px">

<h4 class="text-center mb-3">📦 Stock de <?= $p['nombre'] ?></h4>

<form action="actu_stock.php" method="POST">
    <input type="hidden" name="id" value="<?= $p['id'] ?>">

    <div class="mb-3">
        <label class="form-label">Cantidad</label>
        <input class="form-control" name="cantidad" type="number" min="0"
               value="<?= $p['cantidad'] ?>" required>
    </div>

    <div class="d-grid gap-2">
        <button class="btn btn-primary">Actualizar stock</button>
    </div>
</form>

<div class="d-grid gap-2 mt-3">
    <a href="admin.php" class="btn btn-secondary">⬅ Volver</a>
</div>

</div>
</div>

</body>
</html>
