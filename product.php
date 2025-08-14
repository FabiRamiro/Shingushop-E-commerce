<?php
// Incluir gestión de sesiones
include_once 'php/sessions.php';

// Incluir lógica para cargar detalles del producto específico
include_once 'php/product.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Titulo  -->
    <title>ShinguShop | Productos</title>

    <!-- Favicon  -->
    <link rel="icon" href="img/core-img/favicon.png">

    <!-- Core Style CSS -->
    <link rel="stylesheet" href="css/core-style.css">
    <link rel="stylesheet" href="style.css">

    <!-- Responsive CSS -->
    <link href="css/responsive.css" rel="stylesheet">
    <link rel="stylesheet" href="bot/css/chat.css">

</head>

<body>
    <?php include_once 'php/header.php'; ?>

    <div class="breadcumb_area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <ol class="breadcrumb d-flex align-items-center">
                        <li class="breadcrumb-item"><a href="index.php">Tienda</a></li>
                        <!-- Mostrar categoría del producto -->
                        <li class="breadcrumb-item"><a href="#"><?php echo $product_cat; ?></a></li>
                        <!-- Mostrar nombre del producto -->
                        <li class="breadcrumb-item active"><?php echo $product_name; ?></li>
                    </ol>
                    <!-- Mostrar enlace para regresar a la categoría -->
                    <a href="shop.php?pg=1&cat=<?php echo $product_cat_no; ?>" class="backToHome d-block"><i class="fa fa-angle-double-left"></i> Regresar a categoria </a>
                </div>
            </div>
        </div>
    </div>

    <section class="single_product_details_area section_padding_0_100">
        <div class="container">
            <div class="row">

                <div class="col-12 col-md-6">
                    <div class="single_product_thumb">
                        <div id="product_details_slider" class="carousel slide" data-ride="carousel">

                            <ol class="carousel-indicators">
                                <?php
                                // Bucle para generar los indicadores (puntos) del carrusel de imágenes
                                // Recorre todas las imágenes disponibles del producto
                                for ($x = 0; $x < count($product_imgs); $x++) {
                                    // Verifica si es la primera imagen (índice 0)
                                    if ($x == 0) {
                                ?>
                                        <!-- Primera imagen: se marca como "active" para que aparezca seleccionada por defecto -->
                                        <!-- data-slide-to: especifica a qué slide debe ir cuando se hace clic -->
                                        <!-- style: establece la imagen de fondo del indicador como miniatura -->
                                        <li class="active" data-target="#product_details_slider" data-slide-to="<?php echo $x; ?>" style="background-image: url(<?php echo 'img/product-img/' . $product_imgs[$x]; ?>);"></li>
                                    <?php
                                    } else {
                                    ?>
                                        <!-- Resto de imágenes: sin clase "active", aparecen como indicadores inactivos -->
                                        <li data-target="#product_details_slider" data-slide-to="<?php echo $x; ?>" style="background-image: url(<?php echo 'img/product-img/' . $product_imgs[$x]; ?>);"></li>
                                <?php
                                    }
                                }
                                ?>
                            </ol>

                            <div class="carousel-inner">
                                <?php
                                // Bucle para generar las imagenes del carrusel
                                // Cada iteración crea una imagen del producto
                                for ($x = 0; $x < count($product_imgs); $x++) {
                                    // Verifica si es la primera imagen (índice 0)
                                    if ($x == 0) {
                                ?>
                                        <!-- Primera imagen: marcada como "active" para mostrarla por defecto -->
                                        <div class="carousel-item active">
                                            <!-- Enlace para abrir la imagen en galería/lightbox al hacer clic -->
                                            <a class="gallery_img" href="<?php echo 'img/product-img/' . $product_imgs[$x]; ?>">
                                                <!-- Imagen principal con clases Bootstrap para responsividad -->
                                                <!-- src: ruta de la imagen construida dinámicamente -->
                                                <!-- alt: texto alternativo usando el nombre del archivo -->
                                                <img class="d-block w-100   " src="<?php echo 'img/product-img/' . $product_imgs[$x]; ?>" alt="<?php echo $product_imgs[$x]; ?>">
                                            </a>
                                        </div>
                                    <?php
                                    } else {
                                    ?>
                                        <!-- Resto de imágenes: slides inactivos que se mostrarán al navegar -->
                                        <div class="carousel-item">
                                            <a class="gallery_img" href="<?php echo 'img/product-img/' . $product_imgs[$x]; ?>">
                                                <img class="d-block w-100" src="<?php echo 'img/product-img/' . $product_imgs[$x]; ?>" alt="<?php echo $product_imgs[$x]; ?>">
                                            </a>
                                        </div>
                                <?php
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="single_product_desc">
                        <!-- Nombre del Producto -->
                        <h4 class="title"><a href="#"><?php echo $product_name; ?></a></h4>
                        <!-- Precio del Producto -->
                        <h4 class="price">$<?php echo $product_price; ?></h4>
                        <!-- Disponibilidad del Producto -->
                        <p class="available">Disponible: <span class="text-muted"><?php echo $product_availability; ?></span></p>
                        <div class="single_product_ratings mb-15">
                            <?php
                            // Bucle para generar sistema de calificación de 5 estrellas
                            // Siempre genera exactamente 5 estrellas
                            for ($x = 0; $x < 5; $x++) {
                                // Compara la posición actual ($x) con la calificación del producto ($product_rank)
                                // Si la posición es menor que la calificación, muestra estrella llena
                                if ($x < $product_rank) {
                            ?>
                                    <i class="fa fa-star" aria-hidden="true"></i>
                                <?php
                                } else {
                                ?>
                                    <i class="fa fa-star-o" aria-hidden="true"></i>
                            <?php
                                }
                            }
                            ?>
                        </div>

                        <form class="cart clearfix mb-50 d-flex" method="post">
                            <div class="quantity">
                                <input type="number" class="qty-text" id="qty" step="1" min="1" max="12" name="quantity" value="1" oninput="checkInput(this)">
                            </div>
                            <!-- Botón para agregar producto al carrito de compras -->
                            <!-- type="button": no envía formulario, ejecuta JavaScript -->
                            <!-- onclick: llama función JavaScript add_to_cart() con parámetros dinámicos de PHP -->
                            <button type="button" name="addtocart" value="5" class="btn cart-submit d-block" onclick="add_to_cart('<?php echo $product_imgs[0]; ?>', '<?php echo $product_name; ?>', document.getElementById('qty').value, '<?php echo $product_price; ?>', '<?php echo $product_id; ?>');">Agregar</button>
                            <!-- Parámetros pasados a la función JavaScript:
                                    1. $product_imgs[0]: Primera imagen del producto (para mostrar en carrito)
                                    2. $product_name: Nombre del producto (título del item)
                                    3. document.getElementById('qty').value: Cantidad seleccionada por el usuario
                                    4. $product_price: Precio unitario del producto
                                    5. $product_id: ID único del producto (para identificación en BD) -->
                        </form>

                        <div id="accordion" role="tablist">
                            <div class="card">
                                <div class="card-header" role="tab" id="headingOne">
                                    <h6 class="mb-0">
                                        <a data-toggle="collapse" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">Descripcion</a>
                                    </h6>
                                </div>

                                <div id="collapseOne" class="collapse show" role="tabpanel" aria-labelledby="headingOne" data-parent="#accordion">
                                    <div class="card-body">
                                        <!-- Descripción del Producto -->
                                        <p><?php echo $product_info; ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header" role="tab" id="headingThree">
                                    <h6 class="mb-0">
                                        <a class="collapsed" data-toggle="collapse" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">Vendedor</a>
                                    </h6>
                                </div>
                                <div id="collapseThree" class="collapse" role="tabpanel" aria-labelledby="headingThree" data-parent="#accordion">
                                    <div class="card-body">
                                        <!-- Información del Vendedor -->
                                        <p><?php echo $product_shipping; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="you_may_like_area clearfix">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section_heading text-center">
                        <h2>Productos Relacionados</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="you_make_like_slider owl-carousel">
                        <?php
                        // Bucle para mostrar productos relacionados/similares
                        // Recorre el array $similar_products que contiene productos de la misma categoría
                        for ($x = 0; $x < count($similar_products); $x++) {
                        ?>
                            <!-- Contenedor de cada producto relacionado -->
                            <div class="single_gallery_item">
                                <!-- Sección de imagen del producto -->
                                <div class="product-img">
                                    <!-- $similar_products[$x][0]: nombre del archivo de imagen -->
                                    <img src="img/product-img/<?php echo $similar_products[$x][0]; ?>" alt="">
                                    <!-- Botón de vista rápida que redirige al producto -->
                                    <div class="product-quicview">
                                        <!-- $similar_products[$x][1]: ID del producto para generar enlace -->
                                        <a href="product.php?id=<?php echo $similar_products[$x][1]; ?>"><i class="ti-plus"></i></a>
                                    </div>
                                </div>
                                <!-- Sección de información del producto -->
                                <div class="product-description">
                                    <!-- $similar_products[$x][2]: precio del producto -->
                                    <h4 class="product-price">$<?php echo $similar_products[$x][2]; ?></h4>
                                    <!-- $similar_products[$x][3]: nombre del producto -->
                                    <p><?php echo $similar_products[$x][3]; ?></p>
                                    <!-- Botón para agregar al carrito con parámetros dinámicos -->
                                    <!-- Parámetros: imagen, nombre, cantidad(1), precio, ID -->
                                    <a href="#" class="add-to-cart-btn" onclick="add_to_cart('<?php echo $similar_products[$x][0]; ?>', '<?php echo $similar_products[$x][3]; ?>', 1, '<?php echo $similar_products[$x][2]; ?>', '<?php echo $similar_products[$x][1]; ?>');">AGREGAR AL CARRITO</a>
                                </div>
                            </div>
                        <?php
                        }
                        ?>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
    include_once 'php/footer.php';
    ?>