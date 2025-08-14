<?php
require 'config.php';

// Obtener la cantidad total de usuarios
$stmt = $db->query("SELECT COUNT(*) AS total FROM users");
$result = $stmt->fetch(PDO::FETCH_ASSOC);
$totalUsers = $result['total'];

// Obtener la cantidad de productos por categoría
$stmt = $db->query("SELECT category, COUNT(*) AS total FROM products GROUP BY category");
$productsData = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener las ganancias totales
$stmt = $db->query("SELECT SUM(total) AS totalGanancias FROM orders WHERE status = 'completed'");
$result = $stmt->fetch(PDO::FETCH_ASSOC);
$totalGanancias = $result['totalGanancias'];

// Crear un array con los datos necesarios para los gráficos
$data = [
    'totalUsers' => $totalUsers,
    'productsData' => $productsData,
    'totalGanancias' => $totalGanancias
];

// Devolver los datos en formato JSON
header('Content-Type: application/json');
echo json_encode($data);
