<?php
include("../conexion.php");

$usuario = "admin";      // Cambia esto
$pass = "admin123";      // Cambia esto

$password_hash = password_hash($pass, PASSWORD_DEFAULT);

$sql = "INSERT INTO admin (usuario, password) VALUES ('$usuario', '$password_hash')";

if ($conn->query($sql) === TRUE) {
    echo "Administrador creado correctamente";
} else {
    echo "Error: " . $conn->error;
}
