<?php
// Incluir gestión de sesiones
require_once 'sessions.php';

// Solo procesar si es una petición POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

	// Sanitización y validación de entrada
	$fname = trim(htmlspecialchars($_POST['feed_fname'] ?? ''));      // Nombre
	$lname = trim(htmlspecialchars($_POST['feed_lname'] ?? ''));      // Apellido
	$email = filter_var($_POST['feed_email'] ?? '', FILTER_VALIDATE_EMAIL); // Email validado
	$message = trim(htmlspecialchars($_POST['feed_msg'] ?? ''));      // Mensaje de feedback
	$order_id = filter_var($_POST['order_id'] ?? null, FILTER_VALIDATE_INT); // ID de pedido

	// Verificar campos requeridos
	if (empty($fname) || empty($lname) || !$email || empty($message)) {
		// Redirigir con error si faltan datos
		header("Location: ../feedback.php?error=missing_fields");
		exit();
	}

	// Construir nombre completo
	$full_name = $fname . ' ' . $lname;

	// Guardar en base de datos
	require_once 'db_con.php';
	try {
		// Insertar feedback con rating por defecto y status 'new'
		$sql = "INSERT INTO feedback (user_name, order_id, user_email, feed_msg, rating, status)
                VALUES (:name, :order_id, :email, :message, 5, 'pending')";
		$stmt = $conn->prepare($sql);
		$stmt->bindParam(':name', $full_name);
		$stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
		$stmt->bindParam(':email', $email);
		$stmt->bindParam(':message', $message);
		$stmt->execute();

		header("Location: ../feedback.php?success=1");
	} catch (PDOException $e) {
		error_log("Error en feedbackPHP: " . $e->getMessage());
		header("Location: ../feedback.php?error=database");
	}
	$conn = null;
} else {
	header("Location: ../feedback.php");
}
