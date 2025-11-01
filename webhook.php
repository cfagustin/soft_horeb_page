<?php
include("conexion.php");
$data = json_decode(file_get_contents("php://input"), true);

// Validar firma NeoLink (si aplica)
$firma = $_SERVER['HTTP_X_NEOLINK_SIGNATURE'] ?? '';
if ($firma !== 'TU_LLAVE_SECRETA') {
    http_response_code(403);
    exit();
}

// Registrar pago
$id_producto = $data['producto_id'];
$monto = $data['monto'];
$cliente = $data['cliente'];

$sql = "INSERT INTO ventas (producto_id, cliente, monto) VALUES ('$id_producto','$cliente','$monto')";
$conn->query($sql);
http_response_code(200);
