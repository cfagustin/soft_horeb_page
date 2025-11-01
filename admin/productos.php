<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include("../conexion.php");

$stmt = $conn->prepare("SELECT * FROM productos ORDER BY id DESC");
$stmt->execute();
$result = $stmt->get_result();

$protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];
$base_url = $protocolo . $host;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrar Productos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        :root {
            --primary-color: #040404;
            --danger: #e63946;
            --success: #e88915ff;
            --warning: #e88915ff;
            --bg-light: #f4f4f4;
            --text-dark: #333;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: var(--bg-light);
            margin: 0;
            padding: 0;
            color: var(--text-dark);
        }

        header {
            background: var(--primary-color);
            color: white;
            padding: 20px;
            text-align: center;
            position: relative;
        }

        header .logout {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--danger);
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 20px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            align-items: center;
            margin-bottom: 20px;
        }

        .top-bar h2 {
            margin: 0;
        }

        .btn {
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 14px;
            color: white;
            display: inline-block;
        }

        .btn.agregar {
            background: var(--success);
        }

        .btn.editar {
            background: var(--warning);
        }

        .btn.eliminar {
            background: var(--danger);
        }

        .search-box {
            margin-top: 10px;
        }

        .search-box input {
            padding: 8px 12px;
            width: 100%;
            max-width: 300px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        th {
            background: var(--primary-color);
            color: white;
        }

        tbody tr:hover {
            background-color: #f9f9f9;
        }

        img.producto {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 6px;
        }

        /* Estilo para la descripción */
        td.descripcion {
            max-width: 300px;  /* ancho máximo */
            white-space: nowrap; /* una sola línea */
            overflow: hidden;
            text-overflow: ellipsis; /* puntos suspensivos */
            text-align: left;
        }

        #paginacion button {
            margin: 0 5px;
            padding: 6px 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            cursor: pointer;
            background: #fff;
            color: #000;
        }

        #paginacion button.active {
            background: #004aad;
            color: #fff;
            border-color: #004aad;
        }

        #paginacion button:disabled {
            cursor: default;
            opacity: 0.5;
        }

        @media(max-width: 768px) {
            .top-bar {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .search-box input {
                width: 100%;
            }

            table {
                font-size: 13px;
            }

            img.producto {
                width: 50px;
                height: 50px;
            }

            td.descripcion {
                max-width: 150px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
        }
    </style>
</head>
<body>

    <header>
        <h1>Administrar Productos</h1>
        <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
    </header>

    <div class="container">
        <div class="top-bar">
            <h2>Lista de Productos</h2>
            <a href="agregar_producto.php" class="btn agregar"><i class="fas fa-plus"></i> Agregar Producto</a>
        </div>

        <div class="search-box">
            <input type="text" id="busqueda" placeholder="Buscar por nombre..." onkeyup="filtrarTabla()">
        </div>

        <br>

        <table id="tablaProductos">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Foto</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $imagen_path = __DIR__ . "/../uploads/" . $row['imagen'];
                        $imagen_url = $base_url . "/uploads/" . urlencode($row['imagen']);

                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                        echo "<td>";
                        if (!empty($row['imagen']) && file_exists($imagen_path)) {
                            echo "<img src='$imagen_url' class='producto'>";
                        } else {
                            echo "Sin foto";
                        }
                        echo "</td>";
                        echo "<td>" . htmlspecialchars($row['nombre']) . "</td>";
                        echo "<td class='descripcion' title='" . htmlspecialchars($row['descripcion']) . "'>" . htmlspecialchars($row['descripcion']) . "</td>";
                        echo "<td>Q" . number_format($row['precio'], 2) . "</td>";
                        echo "<td>
                            <a href='editar_producto.php?id={$row['id']}' class='btn editar'><i class='fas fa-edit'></i></a>
                            <a href='eliminar_producto.php?id={$row['id']}' class='btn eliminar' onclick='return confirm(\"¿Eliminar este producto?\")'><i class='fas fa-trash-alt'></i></a>
                        </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No hay productos disponibles</td></tr>";
                }

                $stmt->close();
                $conn->close();
                ?>
            </tbody>
        </table>

        <!-- Controles de paginación -->
        <div id="paginacion" style="text-align:center; margin-top:20px;"></div>
    </div>

    <script>
        const filasOriginales = Array.from(document.querySelectorAll("#tablaProductos tbody tr"));
        const filasPorPagina = 10;
        let paginaActual = 1;
        let filasFiltradas = filasOriginales;

        function mostrarPagina(pagina) {
            paginaActual = pagina;
            const inicio = (pagina - 1) * filasPorPagina;
            const fin = inicio + filasPorPagina;

            filasFiltradas.forEach((fila, index) => {
                fila.style.display = (index >= inicio && index < fin) ? "" : "none";
            });

            renderizarPaginacion();
        }

        function renderizarPaginacion() {
            const paginacion = document.getElementById("paginacion");
            paginacion.innerHTML = "";

            const totalPaginas = Math.ceil(filasFiltradas.length / filasPorPagina);
            if(totalPaginas <= 1) return; // Si hay 1 o menos páginas no mostramos paginación

            // Crear botón
            function crearBoton(texto, pagina, disabled = false, active = false) {
                const btn = document.createElement("button");
                btn.textContent = texto;
                btn.disabled = disabled;
                if(active) btn.classList.add("active");
                btn.addEventListener("click", () => mostrarPagina(pagina));
                return btn;
            }

            // Botón anterior
            paginacion.appendChild(crearBoton("«", paginaActual - 1, paginaActual === 1));

            // Números de página
            for(let i = 1; i <= totalPaginas; i++) {
                paginacion.appendChild(crearBoton(i, i, false, i === paginaActual));
            }

            // Botón siguiente
            paginacion.appendChild(crearBoton("»", paginaActual + 1, paginaActual === totalPaginas));
        }

        function filtrarTabla() {
            const filtro = document.getElementById("busqueda").value.toLowerCase().trim();
            filasFiltradas = [];

            filasOriginales.forEach(fila => {
                const celdaNombre = fila.getElementsByTagName("td")[2];
                if(celdaNombre) {
                    const texto = celdaNombre.textContent.toLowerCase();
                    if(texto.includes(filtro)) {
                        fila.style.display = "";
                        filasFiltradas.push(fila);
                    } else {
                        fila.style.display = "none";
                    }
                }
            });

            paginaActual = 1; // Reset pagina al filtrar
            mostrarPagina(paginaActual);

            // Ocultar paginación si hay filtro activo
            const paginacion = document.getElementById("paginacion");
            paginacion.style.display = filtro.length > 0 ? "none" : "block";
        }

        // Mostrar la primera página al cargar la página
        window.onload = () => {
            mostrarPagina(1);
        };
    </script>

</body>
</html>
