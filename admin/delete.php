<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];

    // Preparar y ejecutar la consulta de eliminación
    $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);

    // Redirigir a una página después de eliminar el registro
    header("Location: index.php");
    exit();
}
