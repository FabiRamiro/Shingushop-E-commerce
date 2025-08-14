<?php
// Obtener y validar ID del producto desde URL
$product_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$product_id) {
    // ID inválido o faltante - redirigir al inicio
    header("Location: index.php");
    exit();
}

// Consultar base de datos
require_once 'db_con.php';
try {
    // Configurar PDO para lanzar excepciones
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Consulta con JOIN para obtener producto y categoría, solo activos
    $sql = "SELECT p.category, p.name, p.price, p.qty, p.rank, p.description, p.shipping, c.name AS cat_name
            FROM `products` p
            INNER JOIN `categories` c ON p.category = c.id
            WHERE p.id = :product_id AND p.active = 1;";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
    $stmt->execute();

    $result = $stmt->fetch();

    // Verificar que el producto existe y está activo
    if (!$result) {
        // Producto no encontrado o inactivo - redirigir
        header("Location: index.php");
        exit();
    }

    // Preparar datos del producto para display
    $product_cat = $result['cat_name'];                 // Nombre de categoría
    $product_cat_no = $result['category'];              // ID numérico de categoría
    $product_name = htmlspecialchars($result['name']);  // Nombre sanitizado del producto
    $product_price = number_format($result['price'], 2); // Precio formateado
    $product_availability = $result['qty'] > 0 ? $result['qty'] . ' en stock' : 'Agotado'; // Disponibilidad
    $product_qty = $result['qty'];                      // Cantidad en inventario
    $product_rank = $result['rank'];                     // Ranking del producto
    $product_info = htmlspecialchars($result['description']); // Descripción sanitizada
    $product_shipping = htmlspecialchars($result['shipping']); // Información de envío

    // Obtener imágenes del producto
    $product_imgs = array();
    // Consulta para obtener todas las imágenes del producto, ordenando la primaria primero
    $sql = "SELECT path, alt_text FROM `img` WHERE prod_id = :product_id ORDER BY is_primary DESC;";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
    $stmt->execute();
    $results = $stmt->fetchAll();

    foreach ($results as $result) {
        array_push($product_imgs, $result['path']);
    }

    // Si no hay imágenes, usar imagen por defecto
    if (empty($product_imgs)) {
        $product_imgs[] = 'default.webp';
    }

    // Productos similares
    $similar_products = array();
    // Obtener hasta 7 productos similares en la misma categoría, excluyendo el actual
    $sql = "SELECT img, id, price, name FROM `products`
            WHERE category = :category AND id != :product_id AND active = 1
            ORDER BY rank DESC LIMIT 7;";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':category', $product_cat_no, PDO::PARAM_INT);
    $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
    $stmt->execute();
    $results = $stmt->fetchAll();

    foreach ($results as $result) {
        array_push($similar_products, array(
            $result['img'],
            $result['id'],
            number_format($result['price'], 2),
            htmlspecialchars($result['name'])
        ));
    }
} catch (PDOException $e) {
    error_log("Error en product.php: " . $e->getMessage());
    header("Location: index.php");
    exit();
}
$conn = null;
