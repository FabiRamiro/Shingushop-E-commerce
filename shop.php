<?php
// Incluir gestión de sesiones
include_once 'php/sessions.php';

// Verificar que se especificó una categoría, sino redirigir al inicio
if (!isset($_GET['cat'])) {
    header("Location: index.php");
    exit();
}

// Si no se especifica página, usar página 1 por defecto
if (!isset($_GET['pg'])) {
    $_GET['pg'] = 1;
}

// Incluir lógica para cargar productos del catálogo
include_once 'php/shop.php';

// Si es búsqueda pero no hay términos guardados, redirigir a categoría 1
if ($_GET['cat'] == "search" && (!isset($_SESSION['keyword']) || !isset($_SESSION['image']))) {
    $_GET['pg'] = 1;        // Resetear a página 1
    $_GET['cat'] = 1;       // Cambiar a categoría "Pines"
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Titulo  -->
    <title>ShinguShop | Tienda</title>

    <!-- Favicon  -->
    <link rel="icon" href="img/core-img/favicon.png">

    <!-- Core Style CSS -->
    <link rel="stylesheet" href="css/core-style.css">
    <link rel="stylesheet" href="css/style.css">

    <!-- Responsive CSS -->
    <link href="css/responsive.css" rel="stylesheet">
    <link rel="stylesheet" href="bot/css/chat.css">

</head>

<body>
    <?php include_once 'php/header.php'; ?>
    <section class="shop_grid_area section_padding_100">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-4 col-lg-3">
                    <div class="shop_sidebar_area">
                        <div class="widget catagory mb-50">
                            <!--  Side Nav  -->
                            <div class="nav-side-menu">
                                <h6 class="mb-0">Buscar</h6>
                                <div class="menu-list">
                                    <form method="POST" action="shop.php?pg=1&cat=search" enctype="multipart/form-data">
                                        <ul id="" class="">
                                            <li>
                                                <!-- Input para términos de búsqueda que mantiene el valor después de buscar -->
                                                <input id="search_keyword" type="text" name="keyword" value="<?php
                                                                                                                // Mantener término de búsqueda visible después de buscar
                                                                                                                // Verificar si existe un término de búsqueda guardado en la sesión
                                                                                                                if (isset($_SESSION['keyword'])) {
                                                                                                                    // Si existe, mostrar el término anterior para que el usuario vea qué buscó
                                                                                                                    // Esto mejora la UX al mantener visible la búsqueda activa
                                                                                                                    echo $_SESSION['keyword'];
                                                                                                                }
                                                                                                                // Si no hay término guardado, el campo aparece vacío
                                                                                                                ?>"></input>
                                            </li>
                                            <li>
                                                <br>
                                                <input type="hidden" value="true" name="first"></input>
                                                <button style="background-color: #BF83FC; border: none; color: white; padding: 5px 10px; text-align: center; text-decoration: none; display: inline-block; font-size: 16px;" onclick="search();">Search</button>
                                            </li>
                                        </ul>
                                    </form>
                                </div>
                                <br><br>
                                <h6 class="mb-0">Catagorias</h6>
                                <div class="menu-list">
                                    <ul id="menu-content2" class="menu-content collapse out">
                                        <li class="<?php
                                                    // Aplicar clase CSS dinámicamente según categoría activa
                                                    // Verificar si la categoría actual (URL) coincide con Pines (ID=1)
                                                    if ($_GET['cat'] == 1) {
                                                        // Si estamos en categoría Pines, aplicar clase 'collaps' (activo/expandido)
                                                        echo 'collaps';
                                                    } else {
                                                        // Si estamos en otra categoría, aplicar clase 'collapsed' (inactivo/contraído)
                                                        echo 'collapsed';
                                                    }
                                                    // Esto crea un efecto visual que resalta la categoría actual
                                                    ?>">
                                            <!-- Enlace a la categoría Pines (ID=1), página 1 -->
                                            <a href="shop.php?pg=1&cat=1">Pines</a>
                                        </li>
                                        <!-- Single Item -->
                                        <li class="<?php if ($_GET['cat'] == 2) {
                                                        echo 'collaps';
                                                    } else {
                                                        echo 'collapsed';
                                                    } ?>">
                                            <a href="shop.php?pg=1&cat=2">Figuras</a>
                                        </li>
                                        <!-- Single Item -->
                                        <li class="<?php if ($_GET['cat'] == 3) {
                                                        echo 'collaps';
                                                    } else {
                                                        echo 'collapsed';
                                                    } ?>">
                                            <a href="shop.php?pg=1&cat=3">Stickers</a>
                                        </li>
                                        <!-- Single Item -->
                                        <li class="<?php if ($_GET['cat'] == 4) {
                                                        echo 'collaps';
                                                    } else {
                                                        echo 'collapsed';
                                                    } ?>">
                                            <a href="shop.php?pg=1&cat=4">Posters</a>
                                        </li>
                                        <!-- Single Item -->
                                        <li class="<?php if ($_GET['cat'] == 5) {
                                                        echo 'collaps';
                                                    } else {
                                                        echo 'collapsed';
                                                    } ?>">
                                            <a href="shop.php?pg=1&cat=5">Peluches</a>
                                        </li>
                                        <!-- Single Item -->
                                        <li class="<?php if ($_GET['cat'] == 6) {
                                                        echo 'collaps';
                                                    } else {
                                                        echo 'collapsed';
                                                    } ?>">
                                            <a href="shop.php?pg=1&cat=6">Llaveros</a>
                                        </li>
                                        <!-- Single Item -->
                                        <li class="<?php if ($_GET['cat'] == 7) {
                                                        echo 'collaps';
                                                    } else {
                                                        echo 'collapsed';
                                                    } ?>">
                                            <a href="shop.php?pg=1&cat=7">otros</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-8 col-lg-9">
                    <div class="shop_grid_product_area">
                        <div class="row">
                            <?php
                            // Generar dinámicamente las tarjetas de productos
                            // Iterar a través de todos los productos obtenidos de la base de datos
                            for ($x = 0; $x < count($shop_products); $x++) {
                                // $shop_products viene del archivo php/shop.php y contiene:
                                // [0] = imagen, [1] = id, [2] = precio, [3] = nombre
                                // Este bucle crea una tarjeta HTML por cada producto encontrado
                            ?>
                                <!-- Producto Individual -->
                                <div class="col-12 col-sm-6 col-md-4 single_gallery_item wow fadeInUpBig" data-wow-delay="<?php
                                                                                                                            // Crear efecto de animación escalonada
                                                                                                                            // Calcular delay de animación basado en posición del producto
                                                                                                                            echo '0.' . ($x % 3) . 's';
                                                                                                                            // $x % 3 da 0, 1, 2, 0, 1, 2... creando delays de 0.0s, 0.1s, 0.2s
                                                                                                                            // Esto hace que los productos aparezcan en cascada por filas
                                                                                                                            ?>">
                                    <!-- Imagen del producto -->
                                    <div class="product-img">
                                        <!-- Mostrar imagen del producto desde la base de datos -->
                                        <img src="<?php
                                                    // Construir ruta de imagen dinámicamente
                                                    // Concatenar ruta de carpeta + nombre de archivo desde BD
                                                    echo "img/product-img/" . $shop_products[$x][0];
                                                    // $shop_products[$x][0] contiene el nombre del archivo de imagen
                                                    ?>" alt="">
                                        <div class="product-quicview">
                                            <!-- Enlace a página de detalles del producto -->
                                            <a href="product.php?id=<?php
                                                                    // Crear enlace dinámico a detalles
                                                                    // Pasar ID del producto para mostrar información completa
                                                                    echo $shop_products[$x][1];
                                                                    // $shop_products[$x][1] contiene el ID único del producto
                                                                    ?>"><i class="ti-plus"></i></a>
                                        </div>
                                    </div>
                                    <!-- Información del producto -->
                                    <div class="product-description">
                                        <!-- Mostrar precio formateado -->
                                        <h4 class="product-price">$<?php
                                                                    // Mostrar precio desde la base de datos
                                                                    echo $shop_products[$x][2];
                                                                    // $shop_products[$x][2] contiene el precio ya formateado a 2 decimales
                                                                    ?></h4>
                                        <!-- Mostrar nombre del producto -->
                                        <p><?php
                                            // Mostrar nombre sanitizado del producto
                                            echo $shop_products[$x][3];
                                            // $shop_products[$x][3] contiene el nombre del producto (ya sanitizado)
                                            ?></p>
                                        <!-- Boton agregar al carrito -->
                                        <a href="#" class="add-to-cart-btn" onclick="add_to_cart('<?php
                                                                                                    // Pasar datos del producto a JavaScript
                                                                                                    // Parámetro 1: imagen del producto
                                                                                                    echo $shop_products[$x][0];
                                                                                                    ?>', '<?php
                                                                                                            // Parámetro 2: nombre del producto
                                                                                                            echo $shop_products[$x][3];
                                                                                                            ?>', 1, '<?php
                                                                                                                        // Parámetro 3: cantidad (fija en 1), Parámetro 4: precio
                                                                                                                        echo $shop_products[$x][2];
                                                                                                                        ?>', '<?php
                                                                                                                                // Parámetro 5: ID del producto para identificarlo en el carrito
                                                                                                                                echo $shop_products[$x][1];
                                                                                                                                // Estos datos se envían a functions.php para procesamiento
                                                                                                                                ?>');">AGREGAR AL CARRITO</a>
                                    </div>
                                </div>
                            <?php
                            } // Fin del bucle de productos
                            ?>

                        </div>
                    </div>

                    <!-- Paginación -->
                    <div class="shop_pagination_area wow fadeInUp" data-wow-delay="0.5s">
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm">
                                <?php
                                // Generar botones de paginación dinámicamente
                                // Crear un enlace por cada página disponible
                                for ($x = 1; $x <= $page_count; $x++) {
                                    // Verificar si es la página actual
                                    if ($x == $_GET['pg']) {
                                ?>
                                        <!-- Página actual - sin enlace, solo indicador visual -->
                                        <li class="page-item active"><a class="page-link" href="#"><?php echo $x; ?></a></li>
                                    <?php
                                    } else {
                                    ?>
                                        <!-- Otras páginas - con enlace funcional -->
                                        <li class="page-item"><a class="page-link" href="shop.php?pg=<?php
                                                                                                        // Construir URL de paginación
                                                                                                        // Mantener categoría actual pero cambiar página
                                                                                                        echo $x; // Número de página
                                                                                                        ?>&cat=<?php
                                                                                                                echo $_GET['cat']; // Categoría actual para mantener filtro
                                                                                                                // Esto permite navegar páginas sin perder el filtro de categoría
                                                                                                                ?>"><?php echo $x; ?></a></li>
                                <?php
                                    }
                                }
                                ?>
                            </ul>
                        </nav>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <?php
    include_once 'php/footer.php';
    ?>