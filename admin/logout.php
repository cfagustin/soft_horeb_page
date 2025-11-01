<?php
session_start();

// Eliminar todas las variables de sesión
$_SESSION = [];

// Destruir la sesión
session_destroy();

// Redirigir al login con parámetro
header("Location: login.php?logout=success");
exit();
?>
