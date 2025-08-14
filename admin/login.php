<?php
// Incluir el archivo de configuración de la base de datos
require_once 'config.php';

// Función para validar el inicio de sesión
function validarInicioSesion($username, $password)
{
    global $db;

    // Consulta preparada para evitar inyección SQL y verificar credenciales
    $sql = "SELECT * FROM admin WHERE username = :username AND password = :password";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':password', $password);
    $stmt->execute();

    if ($stmt->rowCount() == 1) {
        return true;
    } else {
        return false;
    }
}

// Procesar el formulario de inicio de sesión
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (validarInicioSesion($username, $password)) {
        // Inicio de sesión exitoso, establecer variable de sesión y redirigir a index.php
        session_start();
        $_SESSION['loggedin'] = true;
        header('Location: index.php');
        exit();
    } else {
        // Las credenciales son incorrectas, mostrar un mensaje de error
        $mensajeError = "Credenciales inválidas. Por favor, intenta nuevamente.";
    }
}

// Verificar si el usuario ha iniciado sesión
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    // Redirigir a index.php si la sesión ya está iniciada
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Iniciar sesión</title>
    <!-- Incluir los estilos de Bootstrap -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <!-- Incluir el archivo de estilo personalizado -->
    <link rel="stylesheet" href="login_style.css">
</head>

<body>
    <div class="container">
        <h2 class="text-center">Iniciar sesión</h2>
        <?php if (isset($mensajeError)) : ?>
            <p class="text-center error-message"><?php echo $mensajeError; ?></p>
        <?php endif; ?>
        <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>" class="login-form">
            <div class="form-group">
                <label for="username">Usuario:</label>
                <input type="text" id="username" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <div class="text-center">
                <input type="submit" value="Iniciar sesión" class="btn btn-primary">
            </div>
        </form>
    </div>

    <!-- Incluir los scripts de Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
</body>

</html>