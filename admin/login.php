<?php
session_start();
include("../conexion.php");

if (isset($_POST['login'])) {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin'] = $usuario;
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Usuario o contraseña incorrectos";
        }
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        :root {
            --primary-color: #004aad;
            --bg-light: #ffffff;
            --bg-dark: #1e1e1e;
            --text-light: #ffffff;
            --text-dark: #333333;
            --input-bg: #f0f0f0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #4facfe, #00f2fe);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            transition: background 0.3s, color 0.3s;
            padding: 20px;
        }

        .login-container {
            background: var(--bg-light);
            color: var(--text-dark);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 360px;
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
            transition: background 0.3s, color 0.3s;
        }

        body.dark .login-container {
            background: var(--bg-dark);
            color: var(--text-light);
        }

        h1 {
            margin-bottom: 24px;
            font-size: 24px;
        }

        .input-group {
            position: relative;
            margin-bottom: 18px;
        }

        .input-group i {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #888;
            font-size: 16px;
        }

        .input-group input {
            width: 100%;
            padding: 12px 15px 12px 40px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background: var(--input-bg);
            transition: all 0.3s ease;
            font-size: 15px;
        }

        input:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 5px rgba(0, 119, 255, 0.3);
        }

        button {
            background-color: var(--primary-color);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
            width: 100%;
            margin-top: 10px;
        }

        button:hover {
            background-color: #003380;
        }

        .error-message {
            margin-top: 15px;
            color: red;
            font-weight: bold;
            animation: shake 0.3s;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes shake {
            0% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-5px);
            }

            50% {
                transform: translateX(5px);
            }

            75% {
                transform: translateX(-5px);
            }

            100% {
                transform: translateX(0);
            }
        }


        /* Responsivo */
        @media (max-width: 480px) {
            .login-container {
                padding: 30px 20px;
            }

            h1 {
                font-size: 20px;
            }

            .input-group input {
                font-size: 14px;
            }

            .input-group i {
                font-size: 14px;
                left: 10px;
            }

            button {
                font-size: 15px;
            }


        }
    </style>
</head>

<body>
    <div class="login-container">
        <h1>Ingreso al Sistema</h1>
        <form method="post" onsubmit="return validateForm()">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="usuario" id="usuario" placeholder="Usuario" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Contraseña" required>
            </div>
            <button type="submit" name="login">Ingresar</button>
        </form>
        <?php if (isset($error)) echo "<div class='error-message'>$error</div>"; ?>
    </div>

    <script>
        function validateForm() {
            const user = document.getElementById('usuario').value.trim();
            const pass = document.getElementById('password').value.trim();
            if (user.length < 3 || pass.length < 3) {
                alert('Por favor ingresa usuario y contraseña válidos.');
                return false;
            }
            return true;
        }

        function toggleMode() {
            document.body.classList.toggle('dark');
            const icon = document.querySelector('.mode-toggle i');
            if (document.body.classList.contains('dark')) {
                icon.classList.replace('fa-moon', 'fa-sun');
            } else {
                icon.classList.replace('fa-sun', 'fa-moon');
            }
        }
    </script>


    <?php
    // Detectar si viene el parámetro logout=success
    $mostrarLogout = isset($_GET['logout']) && $_GET['logout'] === 'success';
    ?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <!-- Aquí tus meta y estilos -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>

    <body>
        <!-- Aquí tu formulario o contenido de login -->

        <?php if ($mostrarLogout): ?>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Sesión cerrada',
                    text: 'Has cerrado sesión correctamente.',
                    timer: 2500,
                    showConfirmButton: false
                });
            </script>
        <?php endif; ?>
    </body>

    </html>

</body>

</html>