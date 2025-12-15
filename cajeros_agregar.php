<?php
session_start();
include "conexion.php";

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') {
    header("Location: sesion.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Agregar Cajero</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    .btn{
        transition: all 0.3s ease;
    }
    .btn-success:hover{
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

<h3 class="text-center mb-4">👤 Nuevo Cajero</h3>

<form action="guardar_cajero.php" method="POST">
    <div class="mb-3">
        <label class="form-label">Usuario</label>
        <input class="form-control" name="usuario" placeholder="Usuario" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Contraseña</label>
        <input class="form-control" name="password" type="password" placeholder="Contraseña" required>
    </div>

    <div class="d-grid gap-2">
        <button class="btn btn-success">Guardar cajero</button>
    </div>
</form>

<div class="d-grid gap-2 mt-3">
    <a href="admin.php" class="btn btn-secondary">⬅ Volver</a>
</div>

</div>
</div>

</body>
</html>
