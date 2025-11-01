<?php
include("conexion.php");

// Construir base URL segura
$protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];
$base_url = $protocolo . $host;

// ==============================
// VALIDAR Y SANEAR INPUTS
// ==============================
$buscar = trim($_GET['buscar'] ?? '');
$categoria = trim($_GET['categoria'] ?? '');

$buscar = filter_var($buscar, FILTER_SANITIZE_STRING);
$categoria = filter_var($categoria, FILTER_SANITIZE_STRING);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ferretería - Catálogo</title>
    <link href="./assets/css/styles.css" rel="stylesheet">
    <style>
        /* --- Estilos de catálogo y tarjetas --- */
        .catalogo {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            padding: 30px 20px;
            background-color: #f7f7f7;
        }

        .card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 260px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s, box-shadow 0.3s;
            padding: 10px;
            box-sizing: border-box;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .card-image {
            width: 100%;
            height: 200px;
            overflow: hidden;
            background-color: #fff;
            border-radius: 8px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
            transition: transform 0.4s ease;
        }

        .card:hover .card-image img {
            transform: scale(1.05);
        }

        .card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .card-body h4 {
            font-size: 1.1rem;
            margin: 8px 0;
            color: #333;
        }

        .card-body h5 {
            font-size: 0.9rem;
            color: #666;
            margin: 0 0 10px;
            flex-grow: 0;
        }

        .card-body p.price {
            font-size: 1.1rem;
            font-weight: bold;
            color: #f15e28ff;
            margin: 6px 0;
        }

        .card-body p.category {
            font-size: 0.85rem;
            color: #777;
            margin: 4px 0;
        }

        .card-body button {
            margin-top: auto;
            background-color: #f15e28ff;
            border: none;
            color: #fff;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .card-body button:hover {
            background-color: #d44e1f;
        }

        @media (max-width: 600px) {
            .card {
                width: 100%;
                max-width: 400px;
            }
        }
    </style>
</head>

<body>
    <?php include("header.php"); ?>

    <h1 id="catalogo">Catálogo de Productos</h1>

    <form class="form-filtro" method="get">
        <input type="text" name="buscar" placeholder="Buscar por nombre…"
            value="<?= htmlspecialchars($buscar) ?>">
        <select name="categoria">
            <option value="">Todas las categorías</option>
            <?php include 'opciones_categorias.php'; ?>
        </select>
        <button type="submit">Buscar</button>
    </form>

    <div class="catalogo">
        <?php
        // ==============================
        // CONSULTA SEGURA CON PREPARE
        // ==============================
        $sql = "SELECT * FROM productos WHERE 1=1";
        $params = [];
        $types = '';

        if ($buscar !== '') {
            $sql .= " AND nombre LIKE ?";
            $params[] = "%$buscar%";
            $types .= 's';
        }
        if ($categoria !== '') {
            $sql .= " AND categoria = ?";
            $params[] = $categoria;
            $types .= 's';
        }

        $sql .= " ORDER BY id DESC";

        $stmt = $conn->prepare($sql);
        if ($stmt === false) {
            die("Error en la preparación de la consulta: " . $conn->error);
        }

        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        // ==============================
        // MOSTRAR RESULTADOS
        // ==============================
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $imagen_path = __DIR__ . "/uploads/" . $row['imagen'];
                $imagen_url = (!empty($row['imagen']) && file_exists($imagen_path))
                    ? $base_url . "/uploads/" . urlencode($row['imagen'])
                    : $base_url . "/uploads/default.png";

                echo "<div class='card'>";
                echo "<div class='card-image'><img src='" . htmlspecialchars($imagen_url) . "' alt='Imagen de " . htmlspecialchars($row['nombre']) . "'></div>";
                echo "<div class='card-body'>";
                echo "<h4>" . htmlspecialchars($row['nombre']) . "</h4>";
                echo "<h5>" . htmlspecialchars($row['descripcion']) . "</h5>";
                echo "<p class='price'>Q" . number_format($row['precio'], 2) . "</p>";
                if (!empty($row['categoria'])) {
                    echo "<p class='category'>" . htmlspecialchars($row['categoria']) . "</p>";
                }
                echo "</div></div>";
            }
        } else {
            echo "<p>No hay productos disponibles.</p>";
        }

        $stmt->close();
        $conn->close();
        ?>
    </div>

    <!-- Resto del contenido: sección de beneficios, marcas, WhatsApp, footer, etc. -->
    <section style="padding: 40px 20px; text-align: center; background:#ffffff;" id="inicio">
        <h2 style="color:#f15e28ff; margin-bottom: 30px;">¿Por qué elegirnos?</h2>
        <div style="
            display: flex; 
            justify-content: center; 
            flex-wrap: wrap; 
            max-width: 1000px; 
            margin: auto; 
            gap: 20px;
        ">
            <div style="
                flex: 1; 
                min-width: 250px; 
                background-color: #f5f5f5; 
                padding: 20px; 
                border-radius: 12px; 
                box-shadow: 0 4px 10px rgba(0,0,0,0.08);
                transition: transform 0.2s;
            " onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                <h3 style="margin-bottom: 10px;">✅ Productos de calidad</h3>
                <p>Solo trabajamos con marcas reconocidas y duraderas.</p>
            </div>

            <div style="
                flex: 1; 
                min-width: 250px; 
                background-color: #f5f5f5; 
                padding: 20px; 
                border-radius: 12px; 
                box-shadow: 0 4px 10px rgba(0,0,0,0.08);
                transition: transform 0.2s;
            " onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                <h3 style="margin-bottom: 10px;">🚚 Envío rápido</h3>
                <p>Recibe tus productos en tiempo récord a cualquier parte del país.</p>
            </div>

            <div style="
                flex: 1; 
                min-width: 250px; 
                background-color: #f5f5f5; 
                padding: 20px; 
                border-radius: 12px; 
                box-shadow: 0 4px 10px rgba(0,0,0,0.08);
                transition: transform 0.2s;
            " onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                <h3 style="margin-bottom: 10px;">💵 Pago contra entrega</h3>
                <p>Recibe tu producto y paga al momento de recibirlo, sin riesgos.</p>
            </div>
        </div>
    </section>

    <section style="padding: 40px 20px; background-color: #f9f9f9; text-align: center;">
        <h2 style="color: #f15e28ff; margin-bottom: 30px;">Marcas Asociadas</h2>
        <div class="marcas-container" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 30px;">
            <img src="<?= $base_url ?>/assets/images/marcas_truper.png" alt="Truper" style="height: 80px;">
            <img src="<?= $base_url ?>/assets/images/marcas_honda.png" alt="Stihl" style="height: 80px;">
            <img src="<?= $base_url ?>/assets/images/marcas_hasa.png" alt="DeWalt" style="height: 80px;">
            <img src="<?= $base_url ?>/assets/images/marcas_freedom.png" alt="Freedom" style="height: 80px;">
        </div>
    </section>

    <a href="https://wa.me/50251514848?text=Hola%20Ferretería%20Horeb,%20quiero%20m%C3%A1s%20informaci%C3%B3n"
        target="_blank"
        id="whatsapp-float"
        aria-label="WhatsApp">
        <img src="assets/iconos/WhatsApp.png" alt="WhatsApp">
        <div class="czm-button-content">
            <div class="czm-button-content-title">¿Necesitas Asesoría?</div>
            <div class="czm-button-content-description">Ferretería Horeb</div>
            <div class="czm-button-content-online-offline-text">Escríbenos</div>
        </div>
    </a>

    <?php include("footer.php"); ?>
</body>

</html>