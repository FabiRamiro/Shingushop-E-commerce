<?php
require 'config.php';

// Conexión a la base de datos usando PDO para mostrar usuarios
$stmt = $db->query("SELECT * FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($users as $user) {
    echo "ID: " . $user['id'] . "<br>";
    echo "Email: " . $user['email'] . "<br>";
    echo "Name: " . $user['name'] . "<br>";
    // Mostrar los demás campos
    echo "<br>";
}
