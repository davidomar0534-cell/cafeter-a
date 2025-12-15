<?php
session_start();
include "conexion.php";

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') {
    header("Location: sesion.php");
    exit();
}

$id          = $_POST['id'];
$nombre      = $_POST['nombre'];
$precio      = $_POST['precio'];
$tipo        = $_POST['tipo'];
$descripcion = $_POST['descripcion'];

$sql = "
UPDATE productos SET
    nombre = '$nombre',
    precio = '$precio',
    tipo = '$tipo',
    descripcion = '$descripcion'
WHERE id = '$id'
";

ejecutar($sql, $server, $db, $usr, $pass);

header("Location: admin.php");
exit;
