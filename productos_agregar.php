<?php
session_start();

// SOLO ADMIN
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') {
    header("Location: sesion.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Agregar Producto</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body { background-color: #F5E5C9; }
    .card { border-radius: 15px; }
    h3 { color: #4B2C20; }
    .btn-custom {
        background-color: #D9944E;
        border: none;
        font-weight: bold;
        color: #fff;
    }
    .btn-custom:hover {
        background-color: #C7493A;
        color: #fff;
    }
</style>
</head>

<body>

<div class="container mt-5">
    <div class="card shadow p-4 mx-auto" style="max-width: 500px;">

        <h3 class="text-center mb-4">➕ Agregar Producto</h3>

        <form action="guardar_producto.php" method="POST">

            <div class="mb-3">
                <label class="form-label">Nombre del producto</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Precio</label>
                <input type="number" step="0.01" name="precio" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Cantidad</label>
                <input type="number" name="cantidad" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tipo</label>
                <select name="tipo" class="form-control" required>
                    <option value="">Seleccione</option>
                    <option value="Caliente">Caliente</option>
                    <option value="Frío">Frío</option>
                    <option value="Snack">Snack</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="3" required></textarea>
            </div>

            <button type="submit" class="btn btn-custom w-100">
                Guardar Producto
            </button>
        </form>

        <a href="admin.php" class="btn btn-secondary w-100 mt-3">
            ⬅ Volver
        </a>

    </div>
</div>

</body>
</html>
