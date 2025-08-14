<?php
// Iniciar sesión administrativa
session_start();

// Verificar si el administrador ha iniciado sesión
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // No autenticado - redirigir al login administrativo
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Página principal</title>
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/material-design-icons/3.0.1/iconfont/material-icons.min.css">
    <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="styles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <nav class="navbar navbar-dark bg-primary">
        <span class="navbar-brand mb-0 h1">ShinguShop | Admin Panel</span>
        <div class="navbar-text dropdown">
            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="material-icons">account_circle</i> Admin
            </a>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuLink">
                <a class="dropdown-item text-purple" href="logout.php">Cerrar sesión</a>
            </div>
        </div>

    </nav>

    <div class="container mt-4">
        <div class="text-center">
            <h1 class="text-primary">Usuarios</h1>
        </div>
    </div>
    <div class="text-center">
        <a href="create_form.php" class="btn btn-primary mt-3">Crear usuario</a>
    </div>
    <div class="row mt-3">
        <div class="col-md-12">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Nombre</th>
                        <th>País</th>
                        <th>Dirección</th>
                        <th>Código Postal</th>
                        <th>Ciudad</th>
                        <th>Provincia</th>
                        <th>Teléfono</th>
                        <th>Opciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    require 'config.php';

                    // Conexión a la base de datos usando PDO para mostrar usuarios
                    $stmt = $db->query("SELECT * FROM users");
                    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    foreach ($users as $user) {
                        // Mostrar cada usuario en una fila de la tabla
                        echo "<tr>";
                        echo "<td>" . $user['id'] . "</td>";
                        echo "<td>" . $user['email'] . "</td>";
                        echo "<td>" . $user['name'] . "</td>";
                        echo "<td>" . $user['country'] . "</td>";
                        echo "<td>" . $user['address'] . "</td>";
                        echo "<td>" . $user['postcode'] . "</td>";
                        echo "<td>" . $user['city'] . "</td>";
                        echo "<td>" . $user['province'] . "</td>";
                        echo "<td>" . $user['phone'] . "</td>";
                        echo "<td>";
                        echo "<form action='update_form.php' method='POST' style='display:inline;'>";
                        echo "<input type='hidden' name='id' value='" . $user['id'] . "'>";
                        echo "<input type='submit' value='Modificar' class='btn btn-primary btn-sm'>";
                        echo "</form>";
                        echo "<form action='delete.php' method='POST' style='display:inline;' id='deleteForm'>";
                        echo "<input type='hidden' name='id' value='" . $user['id'] . "'>";
                        echo "<input type='submit' value='Eliminar' class='btn btn-danger btn-sm' onclick='showConfirmation2(event)'>";
                        echo "</form>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>

            </table>
        </div>
    </div>

    <div class="chart-container">
        <div class="text-center">
            <h2 class="text-purple">Gráfica Usuarios</h2>
            <!-- Elemento canvas para el gráfico de usuarios -->
            <canvas id="chartUsuarios"></canvas>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-md-6">
            <!-- Elemento canvas para el gráfico de productos y categorías -->
            <div class="chart-container-sm">
                <h2 class="text-purple">Productos</h2>
                <canvas id="chartProductos"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <!-- Elemento canvas para el gráfico de ganancias -->
            <div class="chart-container-sm">
                <h2 class="text-purple">Ganancias</h2>
                <canvas id="chartGanancias"></canvas>
            </div>
        </div>
    </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="chart.js"></script>
    <script src="function.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>