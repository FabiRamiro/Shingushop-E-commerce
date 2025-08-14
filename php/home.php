<?php
// Array para almacenar productos destacados
$home_products = array();

require_once 'db_con.php';
try {
    // Configurar manejo de errores PDO
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Obtener productos activos ordenados por ranking y fecha de creación
    // LIMIT 9 para mostrar en grid 3x3 en la página principal
    $sql = "SELECT * FROM `products` WHERE active = 1 ORDER BY rank DESC, created_at DESC LIMIT 9;";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

    // Procesamiento de resultados
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($results as $result) {
        // Estructura del array: [clase_css, imagen, id, precio_formateado, nombre]
        array_push($home_products, array(
            'cat' . $result['id'],                      // Clase CSS única para el producto
            $result['img'],                             // Nombre del archivo de imagen
            $result['id'],                              // ID del producto para enlaces
            number_format($result['price'], 2),         // Precio formateado a 2 decimales
            $result['name']                             // Nombre del producto
        ));
    }
} catch (PDOException $e) {
    // Loggear error sin exponer detalles sensibles al usuario
    error_log("Error en home.php: " . $e->getMessage());
}

// Cerrar conexión
$conn = null;
