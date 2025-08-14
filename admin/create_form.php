<!DOCTYPE html>
<html>

<head>
    <title>Crear Usuario</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
    <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="function.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="container">
        <h1 class="text-center">Crear Usuario</h1>

        <form action="create.php" method="POST" class="custom-form">
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required class="form-control">
            </div>

            <div class="form-group">
                <label>Contraseña:</label>
                <input type="password" name="password" required class="form-control">
            </div>

            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="name" required class="form-control">
            </div>

            <div class="form-group">
                <label>País:</label>
                <input type="text" name="country" required class="form-control">
            </div>

            <div class="form-group">
                <label>Dirección:</label>
                <input type="text" name="address" required class="form-control">
            </div>

            <div class="form-group">
                <label>Código Postal:</label>
                <input type="text" name="postcode" required class="form-control">
            </div>

            <div class="form-group">
                <label>Ciudad:</label>
                <input type="text" name="city" required class="form-control">
            </div>

            <div class="form-group">
                <label>Provincia:</label>
                <input type="text" name="province" required class="form-control">
            </div>

            <div class="form-group">
                <label>Teléfono:</label>
                <input type="tel" name="phone" required class="form-control">
            </div>

            <div class="form-group text-center">
                <input type="submit" value="Crear" class="btn btn-success">
                <a class="btn btn-secondary" onclick='return showConfirmation()'>Cancelar</a>
            </div>
        </form>
    </div>
</body>

</html>