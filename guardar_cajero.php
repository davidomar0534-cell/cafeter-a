<?php
include "conexion.php";

// DATOS DEL FORM
$usuario     = $_POST['usuario'];
$contrasena  = $_POST['password']; // viene del input
$rol         = "cajero";

// INSERT CORRECTO (nota los backticks)
$sql = "
INSERT INTO usuarios (usuario, `contraseña`, rol)
VALUES ('$usuario', '$contrasena', '$rol')
";

// EJECUTAR
insertar($sql, $server, $db, $usr, $pass);

// REGRESAR
header("Location: admin.php");
exit;

?>