<?php
session_start();
include "conexion.php";

// ✅ VALIDAR DATOS
if (!isset($_POST["id_producto"]) || !isset($_POST["cantidad"])) {
    header("Location: cajero.php");
    exit;
}

$id = $_POST["id_producto"];
$cantidad = $_POST["cantidad"];

// ❌ CANTIDAD INVÁLIDA
if ($cantidad <= 0) {
    header("Location: cajero.php?error=cantidad");
    exit;
}

// 🔍 CONSULTAR PRODUCTO
$query = "SELECT id, nombre, precio, cantidad FROM productos WHERE id = $id";
$resultado = seleccionar($query, $server, $db, $usr, $pass);

if (count($resultado) == 0) {
    header("Location: cajero.php?error=producto");
    exit;
}

$producto = $resultado[0];

// 🛑 VALIDAR STOCK
if ($producto["cantidad"] < $cantidad) {
    header("Location: cajero.php?error=sin_stock");
    exit;
}

// ✅ INICIALIZAR CARRITO
if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

// ✅ AGREGAR AL CARRITO
$_SESSION["carrito"][] = [
    "id"       => $producto["id"],
    "nombre"   => $producto["nombre"],
    "precio"   => $producto["precio"],
    "cantidad" => $cantidad
];

// 🔁 REGRESAR AL CAJERO
header("Location: cajero.php");
exit;
