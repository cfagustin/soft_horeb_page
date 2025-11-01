<?php
// 🚨 Seguridad: evitar acceso directo
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    header("HTTP/1.0 403 Forbidden");
    exit("Acceso directo no permitido.");
}

// Configuración de la base de datos
$host = "localhost";     // Servidor
$user = "root";          // Usuario
$pass = "";              // Contraseña
$db   = "ferreteria";    // Nombre de la BD

//$host = 'https://horebguatemala.com/';
//$host = 'localhost';
//$user = 'horexcjk_cfagustin15'; // LOCAL: root
//$pass = 'Ch@rli.2020.'; // LOCAL: ''
//$db   = 'horexcjk_ferreteria';

// Crear conexión segura
$conn = new mysqli($host, $user, $pass, $db);

// Validar conexión
if ($conn->connect_error) {
    error_log("Error de conexión: " . $conn->connect_error);
    die("Error de conexión a la base de datos.");
}

// Forzar UTF-8 para acentos y ñ
$conn->set_charset("utf8mb4");
?>
