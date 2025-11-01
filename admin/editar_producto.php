<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include("../conexion.php");

$id = $_GET['id'] ?? 0;

// Obtener producto actual
$stmt = $conn->prepare("SELECT * FROM productos WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows != 1) {
    die("Producto no encontrado");
}
$producto = $result->fetch_assoc();
$stmt->close();

$error = "";
$mostrarAlerta = false;

if (isset($_POST['guardar'])) {
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = $_POST['precio'];

    if ($nombre === "") {
        $error = "El nombre es obligatorio.";
    } elseif (!is_numeric($precio) || $precio < 0) {
        $error = "El precio debe ser un número positivo.";
    }

    $imagen = $producto['imagen'];

    if ($error === "") {
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
            $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
            $nuevaImagen = uniqid() . "." . $ext;

            $uploadDir = __DIR__ . "/../uploads/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $uploadDir . $nuevaImagen)) {
                if ($producto['imagen'] && file_exists($uploadDir . $producto['imagen'])) {
                    unlink($uploadDir . $producto['imagen']);
                }
                $imagen = $nuevaImagen;
            } else {
                $error = "Error al subir la imagen.";
            }
        }

        if ($error === "") {
            $stmt = $conn->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, imagen=? WHERE id=?");
            $stmt->bind_param("ssdsi", $nombre, $descripcion, $precio, $imagen, $id);
            if ($stmt->execute()) {
                $mostrarAlerta = true; // Éxito
            } else {
                $error = "Error al actualizar producto: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <title>Editar Producto</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        /* Tu CSS original */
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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg-light);
            margin: 0;
            padding: 0;
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding: 40px 20px;
        }

        h1 {
            color: var(--primary-color);
            margin-bottom: 30px;
            text-align: center;
            width: 100%;
            max-width: 600px;
        }

        form {
            background: var(--white);
            padding: 30px 25px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--primary-color);
        }

        input[type="text"],
        input[type="number"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 20px;
            border: 1.5px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        textarea:focus,
        input[type="file"]:focus {
            border-color: var(--primary-color);
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        button {
            background: var(--primary-color);
            color: var(--white);
            font-size: 16px;
            font-weight: 600;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        button:hover {
            background: #222;
        }

        .error {
            color: var(--danger);
            margin-top: -15px;
            margin-bottom: 20px;
            font-weight: 600;
            text-align: center;
        }

        .btn-regresar {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--success);
            color: var(--white);
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 25px;
            transition: background-color 0.3s;
            max-width: 600px;
            width: 100%;
            box-sizing: border-box;
        }

        .btn-regresar:hover {
            background: #c47000;
            color: white;
        }

        #preview {
            display: block;
            margin: 0 auto 20px auto;
            max-width: 100%;
            max-height: 250px;
            border-radius: 12px;
            object-fit: contain;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
        }

        @media (max-width: 480px) {
            form {
                padding: 20px 15px;
            }

            h1 {
                font-size: 1.6rem;
            }

            .btn-regresar {
                font-size: 13px;
                padding: 8px 14px;
            }
        }
    </style>
</head>

<body>
    <a href="productos.php" class="btn-regresar"><i class="fas fa-arrow-left"></i> Regresar al Dashboard</a>

    <h1><i class="fas fa-edit"></i> Editar Producto</h1>

    <form method="post" enctype="multipart/form-data" novalidate id="formProducto">
        <label for="nombre">Nombre <span style="color: var(--danger)">*</span></label>
        <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($producto['nombre']) ?>" required />

        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion"><?= htmlspecialchars($producto['descripcion']) ?></textarea>

        <label for="precio">Precio (Q) <span style="color: var(--danger)">*</span></label>
        <input type="number" step="0.01" id="precio" name="precio" value="<?= htmlspecialchars($producto['precio']) ?>" required min="0" />

        <label for="imagen">Imagen (opcional)</label>
        <input type="file" id="imagen" name="imagen" accept="image/*" />

        <!-- Imagen actual -->
        <?php if ($producto['imagen']) : ?>
            <img id="preview" src="../uploads/<?= htmlspecialchars($producto['imagen']) ?>" alt="Imagen actual" />
        <?php else : ?>
            <img id="preview" src="#" style="display: none;" />
        <?php endif; ?>

        <button type="submit" name="guardar"><i class="fas fa-save"></i> Actualizar</button>

        <!-- Mostrar error tradicional, opcional (puedes eliminar si usas SweetAlert para errores) -->
        <?php if (!empty($error)) : ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
    </form>

    <script>
        const inputImagen = document.getElementById('imagen');
        const preview = document.getElementById('preview');
        const form = document.getElementById('formProducto');

        inputImagen.addEventListener('change', () => {
            const file = inputImagen.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });

        form.addEventListener('submit', e => {
            const nombre = document.getElementById('nombre').value.trim();
            const precio = document.getElementById('precio').value;

            let errores = [];

            if (nombre === '') {
                errores.push('El nombre es obligatorio.');
            }
            if (precio === '' || isNaN(precio) || Number(precio) < 0) {
                errores.push('El precio debe ser un número positivo.');
            }

            if (errores.length > 0) {
                e.preventDefault();
                alert(errores.join('\n'));
            }
        });
    </script>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php if (!empty($mostrarAlerta)) : ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Producto actualizado',
                text: 'El producto se actualizó correctamente.',
                confirmButtonText: 'Aceptar'
            }).then(() => {
                window.location.href = 'productos.php';
            });
        </script>
    <?php endif; ?>

    <?php if (!empty($error)) : ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: <?= json_encode($error) ?>,
                confirmButtonText: 'Aceptar'
            });
        </script>
    <?php endif; ?>
</body>

</html>
