<?php
$server = "localhost";
$usr    = "root";          // ✅ AQUÍ ESTABA EL ERROR
$pass   = "Dxec24+34yP";
$db     = "cafeteria";

// ✅ FUNCIÓN EJECUTAR
function ejecutar($query, $server, $base, $usr, $pass) {
    $cnx = mysqli_connect($server, $usr, $pass, $base);
    if (mysqli_connect_errno()) {
        return false;
    }

    $res = mysqli_query($cnx, $query);
    mysqli_close($cnx);

    return $res;
}

// ✅ FUNCIÓN SELECCIONAR
function seleccionar($query, $server, $db, $usr, $pass) {
    $resultados = [];

    $cnx = mysqli_connect($server, $usr, $pass, $db); 
    if (!$cnx) {
        return false;
    }

    $res = mysqli_query($cnx, $query);

    while ($registro = mysqli_fetch_assoc($res)) {
        $resultados[] = $registro;
    }

    mysqli_free_result($res);
    mysqli_close($cnx);

    return $resultados;
}

// ✅ FUNCIÓN INSERTAR
function insertar($query, $server, $db, $usr, $pass) {

    $cnx = mysqli_connect($server, $usr, $pass, $db);

    if (mysqli_connect_errno()) {
        return false;
    }

    mysqli_query($cnx, $query);
    $id = mysqli_insert_id($cnx);

    mysqli_close($cnx);

    return $id;
}
?>
