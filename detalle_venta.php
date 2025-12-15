<?php
session_start();
ini_set('display_errors', 1);
include "conexion.php";

if (!isset($_SESSION["usuario"])) {
    echo "No has iniciado sesión.";
    exit;
}

$usuario = $_SESSION["usuario"];

$q = "SELECT id FROM usuarios WHERE usuario = '$usuario'";
$res = seleccionar($q, $server, $db, $usr, $pass);

if (count($res) == 0) {
    echo "Error: el usuario no existe.";
    exit;
}

$id_usuario = $res[0]["id"];

if (!isset($_SESSION['carrito']) || count($_SESSION['carrito']) == 0) {
    echo "Carrito vacío.";
    exit;
}

$total = 0;
foreach ($_SESSION['carrito'] as $item) {
    $total += $item['precio'] * $item['cantidad'];
}

$fecha = date("Y-m-d H:i:s");

$sql_venta = "INSERT INTO ventas (id_usuario, fecha, total)
              VALUES ($id_usuario, '$fecha', $total)";
ejecutar($sql_venta, $server, $db, $usr, $pass);

$consulta = seleccionar(
    "SELECT MAX(id) AS id FROM ventas",
    $server, $db, $usr, $pass
);
$id_venta = $consulta[0]["id"];

foreach ($_SESSION['carrito'] as $item) {

    $id_producto = $item['id'];
    $cantidad    = $item['cantidad'];

    $stock = seleccionar(
        "SELECT cantidad FROM productos WHERE id = $id_producto",
        $server, $db, $usr, $pass
    );

    if (count($stock) == 0 || $stock[0]['cantidad'] < $cantidad) {
        echo "Stock insuficiente para el producto: {$item['nombre']}";
        exit;
    }

    $sql_detalle = "INSERT INTO detalle_venta 
        (id_venta, id_producto, cantidad, precio)
        VALUES ($id_venta, $id_producto, $cantidad, {$item['precio']})";
    ejecutar($sql_detalle, $server, $db, $usr, $pass);

    $sql_stock = "UPDATE productos
                  SET cantidad = cantidad - $cantidad
                  WHERE id = $id_producto";
    ejecutar($sql_stock, $server, $db, $usr, $pass);
}

$ticket = $_SESSION['carrito'];
unset($_SESSION['carrito']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ticket de Venta</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<style>
body {
    font-family: monospace;
    background: #f0f0f0;
}
.ticket {
    width: 280px;
    background: #fff;
    padding: 10px;
    margin: 20px auto;
    border: 1px dashed #000;
}
.center { text-align: center; }
.right { text-align: right; }
.line {
    border-top: 1px dashed #000;
    margin: 6px 0;
}
table {
    width: 100%;
    font-size: 12px;
}
</style>
</head>

<body>

<!-- 🎫 TICKET -->
<div class="ticket" id="ticket">

    <div class="center">
        <strong>Cafeteria Coffee Cream and Sugar</strong><br>
        TICKET DE VENTA
    </div>

    <div class="line"></div>

    Folio: <?= $id_venta ?><br>
    Fecha: <?= $fecha ?><br>
    Cajero: <?= $usuario ?><br>

    <div class="line"></div>

    <table>
        <?php foreach ($ticket as $item): ?>
        <tr>
            <td><?= $item['nombre'] ?></td>
            <td><?= $item['cantidad'] ?> x $<?= number_format($item['precio'],2) ?></td>
            <td class="right">
                $<?= number_format($item['cantidad'] * $item['precio'],2) ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="line"></div>

    <p class="right">
        <strong>TOTAL: $<?= number_format($total,2) ?></strong>
    </p>

    <div class="line"></div>

    <div class="center">
        ¡Gracias por su compra!
    </div>

</div>

<!-- 🔘 BOTONES (NO SE VAN AL PDF) -->
<div class="container text-center" style="max-width:280px">
    <button class="btn btn-primary w-100 mb-2" onclick="generarPDF()">
        📄 Generar PDF
    </button>

    <a href="cajero.php" class="btn btn-secondary w-100">
        ⬅ Regresar
    </a>
</div>

<script>
function generarPDF() {

    const ticket = document.getElementById("ticket");

    const opciones = {
        margin: 0,
        filename: 'ticket_<?= $id_venta ?>.pdf',
        image: { type: 'jpeg', quality: 1 },
        html2canvas: { scale: 2 },
        jsPDF: {
            unit: 'mm',
            format: [80, 200],
            orientation: 'portrait'
        }
    };

    html2pdf()
        .set(opciones)
        .from(ticket)
        .outputPdf('bloburl')
        .then(url => window.open(url, '_blank'));
}
</script>

</body>
</html>
