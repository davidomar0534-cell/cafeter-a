<?php
session_start();
include "conexion.php";

if (!isset($_SESSION['usuario'])) {
    header("Location: sesion.php");
    exit();
}

// ✅ VERIFICAR QUE HAY PRODUCTOS EN EL CARRITO
if (!isset($_SESSION["carrito"]) || count($_SESSION["carrito"]) == 0) {
    header("Location: cajero.php");
    exit();
}

// ✅ RECORRER TODO EL CARRITO Y GUARDAR CADA VENTA
foreach ($_SESSION["carrito"] as $item) {

    $id_producto = $item["id"];
    $cantidad    = $item["cantidad"];
    $precio      = $item["precio"];
    $total       = $precio * $cantidad;

    // ✅ INSERTAR VENTA
    $sql = "INSERT INTO ventas (producto_id, cantidad, total, fecha)
            VALUES ($id_producto, $cantidad, $total, NOW())";

    insertar($sql, $server, $db, $usr, $pass);

    // ✅ ACTUALIZAR STOCK
    $sql2 = "UPDATE productos 
             SET cantidad = cantidad - $cantidad 
             WHERE id = $id_producto";

    ejecutar($sql2, $server, $db, $usr, $pass);
}

// ✅ LIMPIAR CARRITO DESPUÉS DE REGISTRAR LA VENTA
unset($_SESSION["carrito"]);

// ✅ REGRESAR AL CAJERO
header("Location: cajero.php");
exit();
?>
