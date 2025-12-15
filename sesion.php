<?php
session_start();
ini_set('display_errors', 1);

include "conexion.php";

// ✅ SI YA HAY SESIÓN, REDIRIGE SEGÚN EL ROL
if (isset($_SESSION["usuario"]) && isset($_SESSION["rol"])) {

    if ($_SESSION["rol"] == "admin") {
        header("Location: admin.php");
        exit();
    }

    if ($_SESSION["rol"] == "cajero") {
        header("Location: cajero.php");
        exit();
    }
}

// ✅ SI EXISTE COOKIE, BUSCAR EL ROL EN LA BD
if (isset($_COOKIE["usuario"])) {

    $usuario = $_COOKIE["usuario"];

    $query = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
    $resultado = seleccionar($query, $server, $db, $user, $pass);

    if (count($resultado) > 0) {

        $fila = $resultado[0];

        $_SESSION["usuario"] = $fila["usuario"];
        $_SESSION["rol"]     = $fila["rol"];

        if ($fila["rol"] == "admin") {
            header("Location: admin.php");
            exit();
        }

        if ($fila["rol"] == "cajero") {
            header("Location: cajero.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>

    <!-- ✅ Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        
        body {
            background: url("/cafeteria/img/flogin.jpg") no-repeat center center fixed;
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .login-card {
            backdrop-filter: blur(5px);
        }

        .login-title {
            text-align: center;
            color: #4A2A1A;
            margin-bottom: 1.5rem;
        }

        .btn-login {
            background-color: #4B2C20;
            border: none;
        }

        .btn-login:hover {
            background-color:  #C7493A;
        }

        .logo-login {
            max-width: 500px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <div class="login-card">

        <div class="text-center mb-3">
            <img src="/cafeteria/img/logo.jpg" class="logo-login" alt="Logo">
        </div>

        <h3 class="login-title">Iniciar Sesión</h3>

        <form action="inicio.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Usuario</label>
                <input type="text" class="form-control" name="usua" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="password" class="form-control" name="contra" required>
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input" name="recordar">
                <label class="form-check-label">Recuérdame</label>
            </div>

            <button type="submit" class="btn btn-login w-100 text-white">
                Ingresar
            </button>
        </form>

    </div>

</body>
</html>
