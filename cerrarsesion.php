<?php
session_start();

// BORRAR TODAS LAS VARIABLES DE SESIÓN
session_unset();

// DESTRUIR LA SESIÓN
session_destroy();

// BORRAR COOKIE SI EXISTE
if (isset($_COOKIE["usuario"])) {
    setcookie("usuario", "", time() - 3600, "/");
}

// REGRESAR AL LOGIN
header("Location: sesion.php");
exit();
?>
