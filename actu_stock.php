<?php
session_start();
include "conexion.php";

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') {
    header("Location: sesion.php");
    exit();
}

$id       = $_POST['id'];
$cantidad = $_POST['cantidad'];

$sql = "UPDATE productos SET cantidad='$cantidad' WHERE id='$id'";

ejecutar($sql, $server, $db, $usr, $pass);

header("Location: admin.php");
exit;
