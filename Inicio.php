<?php

    session_start();
    ini_set('display_errors', 1);

    include "conexion.php";

$usuario  = $_POST['usua'];
$contra   = $_POST['contra'];
$recordar = isset($_POST['recordar']);

$query = "SELECT * FROM usuarios 
          WHERE usuario = '$usuario' 
          AND contraseña = '$contra'";

$resultado = seleccionar($query, $server, $db, $usr, $pass);

if (count($resultado) > 0) {

    $fila = $resultado[0];

    $_SESSION['usuario'] = $fila['usuario'];
    $_SESSION['rol']     = $fila['rol'];

    if ($recordar) {
        setcookie("usuario", $fila['usuario'], time() + (86400 * 30), "/");
    }

    if ($fila['rol'] == 'admin') {
        header("Location: admin.php");
        exit();
    } else if ($fila['rol'] == 'cajero') {
        header("Location: cajero.php");
        exit();
    }

} else {
    header("Location: error.php");
    exit();
}
?>
