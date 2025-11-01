<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include("../conexion.php");

// Contadores
$total_productos = $conn->query("SELECT COUNT(*) as total FROM productos")->fetch_assoc()['total'];
$total_ventas = $conn->query("SELECT COUNT(*) as total FROM ventas")->fetch_assoc()['total'];
$total_ingresos = $conn->query("SELECT SUM(monto) as total FROM ventas")->fetch_assoc()['total'];

// Datos gráfico
$productos = $conn->query("SELECT nombre, COUNT(ventas.id) as vendidos FROM productos LEFT JOIN ventas ON productos.id=ventas.producto_id GROUP BY productos.id");
$labels = [];
$data = [];
while ($row = $productos->fetch_assoc()) {
    $labels[] = $row['nombre'];
    $data[] = $row['vendidos'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #040404;
            --secondary-color: #e8f0fe;
            --card-bg: #e88915ff;
            --text-color: #333333;
            --text-light: #ffffff;
            --danger: #e63946;
            --success: #2a9d8f;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            color: var(--text-color);
        }

        header {
            background-color: var(--primary-color);
            color: var(--text-light);
            padding: 20px;
            text-align: center;
            position: relative;
        }

        header h1 {
            margin: 0;
        }

        .navbar {
            position: absolute;
            top: 20px;
            right: 20px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 14px;
            margin-left: 10px;
            border-radius: 6px;
            font-size: 14px;
            transition: background 0.3s ease;
        }

        .navbar a:hover {
            background: rgba(255, 255, 255, 0.4);
        }

        .container {
            padding: 30px 20px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .dashboard-cards {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            gap: 20px;
            margin-bottom: 50px;
        }

        .card {
            background: var(--card-bg);
            width: 280px;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
        }

        .card h3 {
            margin: 10px 0 5px;
        }

        .card p {
            font-size: 22px;
            font-weight: bold;
            margin: 0;
            color: var(--primary-color);
        }

        .card i {
            font-size: 30px;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        canvas {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
            max-width: 100%;
        }

        @media (max-width: 768px) {
            .dashboard-cards {
                flex-direction: column;
                align-items: center;
            }

            .navbar {
                position: static;
                margin-top: 15px;
                text-align: center;
            }

            .navbar a {
                display: inline-block;
                margin: 5px;
            }
        }
    </style>
</head>
<body>

    <header>
        <h1>Panel Administrativo</h1>
        <div class="navbar">
            <a href="productos.php"><i class="fas fa-box"></i> Productos</a>
            <a href="logout.php" style="background: var(--danger);"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
        </div>
    </header>

    <div class="container">
        <div class="dashboard-cards">
            <div class="card">
                <i class="fas fa-cubes"></i>
                <h3>Total Productos</h3>
                <p><?php echo $total_productos; ?></p>
            </div>
            <!--
            <div class="card">
                <i class="fas fa-shopping-cart"></i>
                <h3>Total Ventas</h3>
                <p><?php echo $total_ventas; ?></p>
            </div>
            <div class="card">
                <i class="fas fa-money-bill-wave"></i>
                <h3>Total Ingresos</h3>
                <p>Q<?php echo number_format($total_ingresos, 2); ?></p>
            </div>
            -->
        </div>
    </div>

    <script>
        const ctx = document.getElementById('graficoProductos').getContext('2d');
        const grafico = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($labels); ?>,
                datasets: [{
                    label: 'Productos vendidos',
                    data: <?php echo json_encode($data); ?>,
                    backgroundColor: 'rgba(0, 74, 173, 0.7)',
                    borderColor: 'rgba(0, 74, 173, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        labels: {
                            font: {
                                size: 14
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
