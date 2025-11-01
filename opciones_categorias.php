<?php
// opciones_categorias.php

if (!isset($conn)) {
    die("La conexión a la base de datos no está definida.");
}

$cat_result = $conn->query("SELECT DISTINCT categoria FROM productos WHERE categoria IS NOT NULL AND categoria<>''");
while ($cat = $cat_result->fetch_assoc()) {
    $selected = (isset($_GET['categoria']) && $_GET['categoria'] == $cat['categoria']) ? 'selected' : '';
    echo "<option value='" . htmlspecialchars($cat['categoria']) . "' $selected>" . htmlspecialchars($cat['categoria']) . "</option>";
}
?>
