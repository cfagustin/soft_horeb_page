<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include("../conexion.php");

$id = $_GET['id'] ?? 0;

// Buscar producto antes de eliminar
$stmt = $conn->prepare("SELECT imagen FROM productos WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$producto = $result->fetch_assoc();
$stmt->close();

// Eliminar de la BD
$stmt = $conn->prepare("DELETE FROM productos WHERE id=?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    // Eliminar imagen física
    if ($producto['imagen'] && file_exists("./uploads/" . $producto['imagen'])) {
        unlink("./uploads/" . $producto['imagen']);
    }
}
$stmt->close();

header("Location: productos.php");
exit();
