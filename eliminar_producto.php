<?php
session_start();
include "conexion.php";

// 🔐 SOLO ADMIN
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') {
    header("Location: sesion.php");
    exit();
}

// 📌 VALIDAR ID
if (!isset($_POST['id'])) {
    header("Location: admin.php?error=id");
    exit();
}

$id = $_POST['id'];

// 🗑️ ELIMINAR PRODUCTO
$sql = "DELETE FROM productos WHERE id = $id";

// EJECUTAR
$resultado = ejecutar($sql, $server, $db, $usr, $pass);

// 🔁 REGRESAR
header($resultado ? "Location: admin.php?deleted=1" : "Location: admin.php?error=bd");
exit();
