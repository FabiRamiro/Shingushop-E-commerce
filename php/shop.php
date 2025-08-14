<?php
// Array para almacenar productos que se mostrarán en la página
$shop_products = array();

// Incluir conexión a base de datos
require_once 'db_con.php';

try {
    // Manejo de categorías y búsqueda
    if ($_GET['cat'] == "search") {

        // Si es la primera búsqueda, procesar término de búsqueda
        if (isset($_POST['first']) && $_POST['first'] == "true") {
            if (isset($_POST['keyword']) && $_POST['keyword'] != '') {
                // Guardar término de búsqueda sanitizado en sesión
                $_SESSION['keyword'] = trim(htmlspecialchars($_POST['keyword']));
                $_GET['pg'] = 1;  // Resetear a página 1 para nueva búsqueda

                // Limpiar búsqueda por imagen si existe
                if (isset($_SESSION['image'])) {
                    unset($_SESSION['image']);
                }
            }
        }

        // Ejecutar búsqueda si hay término guardado
        if (isset($_SESSION['keyword']) && $_SESSION['keyword'] != '') {
            $keyword = $_SESSION['keyword'];
            $offset = ($_GET['pg'] - 1) * 9;  // Calcular offset para paginación (9 productos por página)

            // Consulta de búsqueda
            // Buscar en nombre y descripción, solo productos activos
            // Con límite y offset para paginación
            $sql = "SELECT * FROM `products`
                    WHERE (name LIKE :keyword OR description LIKE :keyword)
                    AND active = 1
                    ORDER BY rank DESC
                    LIMIT :offset, 9;";

            $stmt = $conn->prepare($sql);
            $searchTerm = "%{$keyword}%";  // Wildcards para búsqueda parcial
            $stmt->bindParam(':keyword', $searchTerm, PDO::PARAM_STR);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();

            // Procesar resultados
            $results = $stmt->fetchAll();
            foreach ($results as $result) {
                // Agregar al array: [imagen, id, precio_formateado, nombre_sanitizado]
                array_push($shop_products, array(
                    $result['img'],
                    $result['id'],
                    number_format($result['price'], 2),  // Formatear precio a 2 decimales
                    htmlspecialchars($result['name'])    // Sanitizar nombre para evitar XSS
                ));
            }

            // Contar resultados totales para paginación mediante COUNT usando la keyword
            $sql = "SELECT COUNT(id) AS 'count' FROM products
                    WHERE (name LIKE :keyword OR description LIKE :keyword)
                    AND active = 1;";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':keyword', $searchTerm, PDO::PARAM_STR);
            $stmt->execute();
            $result = $stmt->fetch();
            $page_count = max(1, ceil($result['count'] / 9));
        }
    } else {
        // Limpiar sesiones de búsqueda
        if (isset($_SESSION['keyword'])) {
            unset($_SESSION['keyword']);
        }
        if (isset($_SESSION['image'])) {
            unset($_SESSION['image']);
        }

        $category = filter_input(INPUT_GET, 'cat', FILTER_VALIDATE_INT);
        $page = filter_input(
            INPUT_GET,
            'pg',
            FILTER_VALIDATE_INT,
            array("options" => array("default" => 1, "min_range" => 1))
        );
        $offset = ($page - 1) * 9;

        // Consulta con productos activos y precio opcional
        if (isset($_GET['price']) && is_numeric($_GET['price'])) {
            $maxPrice = floatval($_GET['price']);
            // Productos filtrados por categoría Y precio máximo
            // Selecciona todos los campos de la tabla products
            // Aplica tres filtros simultáneos
            //   - category = :category: productos de la categoría específica
            //   - price <= :maxPrice: precio menor o igual al filtro de precio
            //   - active = 1: solo productos activos (no eliminados/ocultos)
            // ORDER BY: ordenamiento doble
            //   - rank DESC: primero por ranking (productos mejor valorados primero)
            //   - created_at DESC: luego por fecha de creación (más nuevos primero)
            // LIMIT :offset, 9: paginación - salta :offset registros y toma 9
            $sql = "SELECT * FROM `products`
                    WHERE category = :category AND price <= :maxPrice AND active = 1
                    ORDER BY rank DESC, created_at DESC
                    LIMIT :offset, 9;";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':category', $category, PDO::PARAM_INT);
            $stmt->bindParam(':maxPrice', $maxPrice, PDO::PARAM_STR);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        } else {
            // Productos filtrados solo por categoría (sin filtro de precio)
            // WHERE: aplica dos filtros
            //   - category = :category: productos de la categoría específica
            //   - active = 1: solo productos activos
            $sql = "SELECT * FROM `products`
                    WHERE category = :category AND active = 1
                    ORDER BY rank DESC, created_at DESC
                    LIMIT :offset, 9;";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':category', $category, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        }

        $stmt->execute();
        $results = $stmt->fetchAll();

        foreach ($results as $result) {
            array_push($shop_products, array(
                $result['img'],
                $result['id'],
                number_format($result['price'], 2),
                htmlspecialchars($result['name'])
            ));
        }

        // Consultas de conteo para calcular la paginación
        if (isset($_GET['price']) && is_numeric($_GET['price'])) {
            // Contar productos con filtro de categoría Y precio
            // SELECT COUNT(id): cuenta el número total de registros (usando id como referencia)
            // AS 'count': asigna alias 'count' al resultado para facilitar acceso
            // WHERE: aplica los mismos filtros que la consulta principal
            //   - category = :category: productos de la categoría específica
            //   - price <= :maxPrice: precio menor o igual al filtro establecido
            //   - active = 1: solo productos activos (visible para usuarios)
            $sql = "SELECT COUNT(id) AS 'count' FROM products
                    WHERE category = :category AND price <= :maxPrice AND active = 1;";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':category', $category, PDO::PARAM_INT);
            $stmt->bindParam(':maxPrice', $maxPrice, PDO::PARAM_STR);
        } else {
            // CONSULTA SQL COUNT: Contar productos solo con filtro de categoría
            // SELECT COUNT(id): cuenta todos los registros que coincidan
            // WHERE: aplica los mismos filtros que la consulta principal (sin precio)
            //   - category = :category: productos de la categoría específica
            //   - active = 1: solo productos activos
            $sql = "SELECT COUNT(id) AS 'count' FROM products
                    WHERE category = :category AND active = 1;";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':category', $category, PDO::PARAM_INT);
        }

        $stmt->execute();
        $result = $stmt->fetch();
        $page_count = max(1, ceil($result['count'] / 9));
    }
} catch (PDOException $e) {
    error_log("Error en shop.php: " . $e->getMessage());
    $page_count = 1;
}
$conn = null;
