<?php
// Configuración de conexión a la base de datos MySQL
$servername = "localhost";    // Servidor de base de datos
$username = "root";          // Usuario de MySQL
$password = "";              // Contraseña
$dbname = "shingushop";      // Nombre de la base de datos del proyecto

try {
  // Crear nueva conexión PDO para mayor seguridad
  // PDO permite prepared statements y previene inyección SQL
  $conn = new PDO("mysql:host=$servername; dbname=$dbname", $username, $password);

  // Configurar PDO para lanzar excepciones en caso de errores
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  // En caso de error de conexión, terminar ejecución silenciosamente
  die;
}
