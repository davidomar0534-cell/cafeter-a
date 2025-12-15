<?php
session_start();
include "conexion.php";

if (!isset($_POST["id_producto"])) {
    header("Location: cajero.php");
    exit();
}

$id = $_POST["id_producto"];

// RECORRER EL CARRITO Y ELIMINAR EL PRODUCTO
for ($i = 0; $i < count($_SESSION["carrito"]); $i++) {
    if ($_SESSION["carrito"][$i]["id"] == $id) {
        unset($_SESSION["carrito"][$i]);
        break;
    }
}

header("Location: cajero.php");
exit();
