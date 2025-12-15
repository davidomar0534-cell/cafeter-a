<?php
session_start();
include "conexion.php";

// SOLO ADMIN
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') {
    header("Location: sesion.php");
    exit;
}

// VALIDAR DATOS
if (!isset($_POST['nombre'], $_POST['precio'], $_POST['cantidad'], $_POST['tipo'])) {
    header("Location: productos_agregar.php?error=datos");
    exit;
}

// CONEXIÓN SOLO PARA ESCAPAR
$cnx = mysqli_connect($server, $usr, $pass, $db);

$nombre      = mysqli_real_escape_string($cnx, $_POST['nombre']);
$precio      = $_POST['precio'];
$cantidad    = $_POST['cantidad'];
$tipo        = mysqli_real_escape_string($cnx, $_POST['tipo']);
$descripcion = mysqli_real_escape_string($cnx, $_POST['descripcion'] ?? '');

mysqli_close($cnx);

// VALIDACIONES
if (
    $nombre == "" ||
    $precio == "" ||
    $cantidad == "" ||
    $tipo == "" ||
    !is_numeric($precio) ||
    !is_numeric($cantidad)
) {
    header("Location: productos_agregar.php?error=vacios");
    exit;
}

// INSERTAR
$sql = "
INSERT INTO productos (nombre, precio, cantidad, tipo, descripcion)
VALUES ('$nombre', '$precio', '$cantidad', '$tipo', '$descripcion')
";

$resultado = ejecutar($sql, $server, $db, $usr, $pass);

// RESPUESTA
header(
    $resultado
    ? "Location: productos_agregar.php?ok=1"
    : "Location: productos_agregar.php?error=bd"
);
exit;
?>