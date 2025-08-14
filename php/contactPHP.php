<?php
// Incluir gestión de sesiones
require_once 'sessions.php';

// Solo procesar si es una petición POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

	// Sanitización y validación de entrada
	$name = trim(htmlspecialchars($_POST['cont_name'] ?? ''));        // Nombre del usuario
	$email = filter_var($_POST['cont_email'] ?? '', FILTER_VALIDATE_EMAIL); // Email validado
	$subject = trim(htmlspecialchars($_POST['cont_sub'] ?? ''));      // Asunto del mensaje
	$message = trim(htmlspecialchars($_POST['cont_msg'] ?? ''));      // Contenido del mensaje

	// Verificar que todos los campos requeridos estén completos
	if (empty($name) || !$email || empty($subject) || empty($message)) {
		// Redirigir con error si faltan campos
		header("Location: ../contactUs.php?error=missing_fields");
		exit();
	}

	// Guardar en base de datos
	require_once 'db_con.php';
	try {
		// Insertar mensaje de contacto con status 'new'
		$sql = "INSERT INTO contact (cont_name, cont_email, cont_sub, cont_msg, status)
                VALUES (:name, :email, :subject, :message, 'new')";
		$stmt = $conn->prepare($sql);
		$stmt->bindParam(':name', $name);           // Bind nombre sanitizado
		$stmt->bindParam(':email', $email);
		$stmt->bindParam(':subject', $subject);
		$stmt->bindParam(':message', $message);
		$stmt->execute();

		header("Location: ../contactUs.php?success=1");
	} catch (PDOException $e) {
		error_log("Error en contactPHP: " . $e->getMessage());
		header("Location: ../contactUs.php?error=database");
	}
	$conn = null;
} else {
	header("Location: ../contactUs.php");
}
