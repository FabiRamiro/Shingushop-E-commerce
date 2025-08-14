<!DOCTYPE html>
<html>

<head>
    <title>Modificar Usuario</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
    <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="container">
        <h1 class="text-center">Modificar Usuario</h1>

        <?php
        require 'config.php';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];

            // Obtener los datos del usuario
            $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Mostrar el formulario de modificación con los datos prellenados
                echo "<form action='update.php' method='POST' class='custom-form'>";
                echo "<input type='hidden' name='id' value='" . $user['id'] . "'>";
                echo "<div class='form-group'>";
                echo "<label>Email:</label>";
                echo "<input type='email' name='email' value='" . $user['email'] . "' required class='form-control'>";
                echo "</div>";
                echo "<div class='form-group'>";
                echo "<label>Contraseña:</label>";
                echo "<input type='password' name='password' required class='form-control'>";
                echo "</div>";
                echo "<div class='form-group'>";
                echo "<label>Nombre:</label>";
                echo "<input type='text' name='name' value='" . $user['name'] . "' required class='form-control'>";
                echo "</div>";
                echo "<div class='form-group'>";
                echo "<label>País:</label>";
                echo "<input type='text' name='country' value='" . $user['country'] . "' required class='form-control'>";
                echo "</div>";
                echo "<div class='form-group'>";
                echo "<label>Dirección:</label>";
                echo "<input type='text' name='address' value='" . $user['address'] . "' required class='form-control'>";
                echo "</div>";
                echo "<div class='form-group'>";
                echo "<label>Código Postal:</label>";
                echo "<input type='text' name='postcode' value='" . $user['postcode'] . "' required class='form-control'>";
                echo "</div>";
                echo "<div class='form-group'>";
                echo "<label>Ciudad:</label>";
                echo "<input type='text' name='city' value='" . $user['city'] . "' required class='form-control'>";
                echo "</div>";
                echo "<div class='form-group'>";
                echo "<label>Provincia:</label>";
                echo "<input type='text' name='province' value='" . $user['province'] . "' required class='form-control'>";
                echo "</div>";
                echo "<div class='form-group'>";
                echo "<label>Teléfono:</label>";
                echo "<input type='tel' name='phone' value='" . $user['phone'] . "' required class='form-control'>";
                echo "</div>";
                echo "<div class='form-group text-center'>";
                echo "<input type='submit' value='Modificar' class='btn btn-success'>";
                echo "<a class='btn btn-secondary' onclick='return showConfirmation()'>Cancelar</a>";
                echo "</div>";
                echo "</form>";
            } else {
                echo "<p class='text-center'>Usuario no encontrado.</p>";
            }
        }
        ?>
    </div>
    <script src="function.js"></script>
</body>

</html>