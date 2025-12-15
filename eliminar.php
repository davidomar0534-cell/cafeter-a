<?php
    ini_set('display_errors', 1);
    include "conexion.php";

    if (isset($_POST["id"])) {

        $id = $_POST["id"];
        $query = "DELETE FROM productos WHERE id = $id";

        $resultado = ejecutar($query, $server, $db, $user, $pass);

        if ($resultado !== false) {
            echo "<h2 style='color:blue;'>Registro eliminado correctamente</h2>";
        } else {
            echo "<h2 style='color:red;'>Error al eliminar</h2>";
        }

    } else {
        echo "<h2 style='color:red;'>No se recibió el ID</h2>";
    }

    echo "<br><a href='home.php'>Volver</a>";
?>
