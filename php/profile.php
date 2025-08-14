<?php
// Verificar que el usuario esté logueado
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
// Obtener y validar ID del usuario desde la sesión
$u_id = filter_var($_SESSION['user'], FILTER_VALIDATE_INT);
if (!$u_id) {
    // ID inválido - destruir sesión y redirigir
    session_destroy();
    header("Location: login.php");
    exit();
}

require_once 'db_con.php';
try {
    // Validar que el usuario existe y está activo
    // Para obtener información completa del usuario activo
    $sql = "SELECT `email`, `name`, `country`, `address`, `postcode`, `city`, `province`, `phone`
            FROM `users` WHERE id = :id AND active = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $u_id);
    $stmt->execute();

    $result = $stmt->fetch();

    // Verificar que el usuario existe y está activo
    if (!$result) {
        // Usuario no encontrado o inactivo - limpiar sesión
        session_destroy();
        header("Location: login.php");
        exit();
    }

    // Preparar variables para mostrar en formularios
    $u_name = htmlspecialchars($result['name']);        // Nombre completo
    $u_num = htmlspecialchars($result['phone']);        // Teléfono
    $u_email = htmlspecialchars($result['email']);      // Email
    $u_addr = htmlspecialchars($result['address']);      // Dirección
    $u_postcode = htmlspecialchars($result['postcode']); // Código Postal
    $u_city = htmlspecialchars($result['city']);         // Ciudad
    $u_province = htmlspecialchars($result['province']); // Provincia
    $u_country = htmlspecialchars($result['country']);   // País

    $names = explode(" ", $u_name, 2);
    $f_name = $names[0];
    $l_name = isset($names[1]) ? $names[1] : '';
} catch (PDOException $e) {
    error_log("Error en profile.php: " . $e->getMessage());
    session_destroy();
    header("Location: login.php");
    exit();
}
$conn = null;
