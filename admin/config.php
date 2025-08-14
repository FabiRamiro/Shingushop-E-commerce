<?php
// Parámetros de conexión a MySQL
$host = 'localhost';        // Servidor de base de datos
$dbname = 'shingushop';     // Nombre de la base de datos
$username = 'root';         // Usuario de MySQL
$password = '';             // Contraseña (vacía en desarrollo local)

try {
    // Crear conexión PDO para operaciones administrativas
    $db = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

    // Configurar manejo de errores con excepciones
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // En caso de error, mostrar mensaje y terminar ejecución
    echo 'Error al conectarse a la base de datos: ' . $e->getMessage();
    exit;
}
