<?php
// Incluir gestión de sesiones (carrito, usuario logueado, seguridad)
include_once 'php/sessions.php';

// Incluir lógica para cargar productos destacados de la página principal
include_once 'php/home.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Titulo  -->
    <title>ShinguShop</title>

    <!-- Favicon  -->
    <link rel="icon" href="img/core-img/favicon.png">

    <!-- Core Style CSS -->
    <link rel="stylesheet" href="css/core-style.css">
    <link rel="stylesheet" href="css/style.css">

    <!-- Responsive CSS -->
    <link href="css/responsive.css" rel="stylesheet">
</head>

<body>
    <?php include_once 'php/header.php'; ?>
    <section class="welcome_area">
        <div class="welcome_slides owl-carousel">
            <div class="single_slide height-800 bg-img background-overlay" style="background-image: url(img/product-img/jigoku.webp     );">
                <div class="container h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-12">
                            <div class="welcome_slide_text">
                                <h6 data-animation="bounceInDown" data-delay="0" data-duration="500ms">Productos más comprados</h6>
                                <h2 data-animation="fadeInUp" data-delay="500ms" data-duration="500ms">TOP VENTAS</h2>
                                <a href="shop.php?pg=1&cat=2" class="btn karl-btn" data-animation="fadeInUp" data-delay="1s" data-duration="500ms">Comprar Ahora</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="single_slide height-800 bg-img background-overlay" style="background-image: url(img/product-img/genshin.webp);">
                <div class="container h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-12">
                            <div class="welcome_slide_text">
                                <h6 data-animation="fadeInDown" data-delay="0" data-duration="500ms">Productos más comprados</h6>
                                <h2 data-animation="fadeInUp" data-delay="500ms" data-duration="500ms">TOP VENTAS</h2>
                                <a href="shop.php?pg=1&cat=5" class="btn karl-btn" data-animation="fadeInLeftBig" data-delay="1s" data-duration="500ms">Comprar Ahora</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="single_slide height-800 bg-img background-overlay" style="background-image: url(img/product-img/bleachfig.webp);">
                <div class="container h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-12">
                            <div class="welcome_slide_text">
                                <h6 data-animation="fadeInDown" data-delay="0" data-duration="500ms">Productos más vendidos</h6>
                                <h2 data-animation="fadeInUp" data-delay="500ms" data-duration="500ms">TOP VENTAS</h2>
                                <a href="shop.php?pg=1&cat=7" class="btn karl-btn" data-animation="fadeInLeftBig" data-delay="1s" data-duration="500ms">Comprar Ahora</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="single_slide height-800 bg-img background-overlay" style="background-image: url(img/product-img/k2.webp);">
                <div class="container h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-12">
                            <div class="welcome_slide_text">
                                <h6 data-animation="fadeInDown" data-delay="0" data-duration="500ms">Productos más vendidos</h6>
                                <h2 data-animation="bounceInDown" data-delay="500ms" data-duration="500ms">TOP VENTAS</h2>
                                <a href="shop.php?pg=1&cat=1" class="btn karl-btn" data-animation="fadeInRightBig" data-delay="1s" data-duration="500ms">Comprar Ahora</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="top_catagory_area d-md-flex clearfix">
        <div class="single_catagory_area d-flex align-items-center bg-img" style="background-image: url(img/pines.jpeg);">
            <div class="catagory-content">
                <h6>EN PINES</h6>
                <h2>Oferta 30%</h2>
                <a href="shop.php?pg=1&cat=1" class="btn karl-btn">Compra Ahora</a>
            </div>
        </div>
        <div class="single_catagory_area d-flex align-items-center bg-img" style="background-image: url(img/pikachu.jpeg);">
            <div class="catagory-content">
                <h6>Lo Mejor En Gorras</h6>
                <h2>INCREIBLE COLECCIOn</h2>
                <a href="shop.php?pg=1&cat=7" class="btn karl-btn">Compra Ahora</a>
            </div>
        </div>
    </section>

    <section class="new_arrivals_area section_padding_100_0 clearfix">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section_heading text-center">
                        <h2>Productos Populares</h2><br>
                    </div>

                </div>
            </div>
        </div>

        <div class="container">
            <div class="row karl-new-arrivals">
                <?php
                // Bucle para mostrar productos populares en la página principal
                // Recorre el array $home_products que contiene los productos destacados
                for ($x = 0; $x < count($home_products); $x++) {
                ?>
                    <!-- Contenedor de cada producto con clases dinámicas y animaciones -->
                    <!-- $home_products[$x][0]: clase CSS de categoría para filtros -->
                    <!-- data-wow-delay: retraso de animación calculado dinámicamente -->
                    <div class="col-12 col-sm-6 col-md-4 single_gallery_item <?php echo $home_products[$x][0]; ?> wow fadeInUpBig" data-wow-delay="<?php echo '0.' . ($x % 3) . 's'; ?>">
                        <!-- Sección de imagen del producto -->
                        <div class="product-img">
                            <!-- $home_products[$x][1]: nombre del archivo de imagen -->
                            <img src="<?php echo "img/product-img/" . $home_products[$x][1]; ?>" alt="">
                            <!-- Botón de vista rápida para ir al detalle del producto -->
                            <div class="product-quicview">
                                <!-- $home_products[$x][2]: ID del producto para generar enlace -->
                                <a href="product.php?id=<?php echo $home_products[$x][2]; ?>"><i class="ti-plus"></i></a>
                            </div>
                        </div>
                        <!-- Sección de información del producto -->
                        <div class="product-description">
                            <!-- $home_products[$x][3]: precio del producto -->
                            <h4 class="product-price">$<?php echo $home_products[$x][3]; ?></h4>
                            <!-- $home_products[$x][4]: nombre del producto -->
                            <p><?php echo $home_products[$x][4]; ?></p>
                            <!-- Botón para agregar al carrito con parámetros dinámicos -->
                            <!-- Parámetros: imagen, nombre, cantidad(1), precio, ID -->
                            <a href="#" class="add-to-cart-btn" onclick="add_to_cart('<?php echo $home_products[$x][1]; ?>', '<?php echo $home_products[$x][4]; ?>', 1, '<?php echo $home_products[$x][3]; ?>', '<?php echo $home_products[$x][2]; ?>');">AGREGAR AL CARRITO</a>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </section>

    <section class="offer_area height-700 section_padding_100 bg-img" style="background-image: url(img/panel.jpeg);">
        <div class="container h-100">
            <div class="row h-100 align-items-end justify-content-end">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="offer-content-area wow fadeInUp" data-wow-delay="1s">
                        <h2>Pines & Collares<span class="karl-level">Hot</span></h2>
                        <p>La Oferta se acaba compra ya</p>
                        <div class="offer-product-price">
                            <h3><span class="regular-price">$25.90</span> $15.90</h3>
                        </div>
                        <a href="shop.php?pg=1&cat=3" class="btn karl-btn mt-30">COMPRAR AHORA</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="karl-testimonials-area section_padding_100">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section_heading text-center">
                        <h2>Testimonios</h2>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-12 col-md-8">
                    <div class="karl-testimonials-slides owl-carousel">
                        <div class="single-testimonial-area text-center">
                            <span class="quote">"</span>
                            <h6>Realmente nunca fue tan facil conseguir las esferas del dragon!</h6>
                            <div class="testimonial-info d-flex align-items-center justify-content-center">
                                <div class="tes-thumbnail">
                                    <img src="img/bg-img/test01.jpg" alt="">
                                </div>
                                <div class="testi-data">
                                    <p>Son Goku</p>
                                    <span>El saiyayin amante de las peleas</span>
                                </div>
                            </div>
                        </div>

                        <div class="single-testimonial-area text-center">
                            <span class="quote">"</span>
                            <h6>La mejor tienda, deberas!</h6>
                            <div class="testimonial-info d-flex align-items-center justify-content-center">
                                <div class="tes-thumbnail">
                                    <img src="img/bg-img/test03.jpeg" alt="">
                                </div>
                                <div class="testi-data">
                                    <p>Naruto Uzumaki</p>
                                    <span>EL zorro de nueve colas</span>
                                </div>
                            </div>
                        </div>

                        <div class="single-testimonial-area text-center">
                            <span class="quote">"</span>
                            <h6>Mitad demonio motocierra, mitad humano pero 100% fiel a la tienda!</h6>
                            <div class="testimonial-info d-flex align-items-center justify-content-center">
                                <div class="tes-thumbnail">
                                    <img src="img/bg-img/test02.webp" alt="">
                                </div>
                                <div class="testi-data">
                                    <p>Denji</p>
                                    <span>El cierras</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php
    include_once 'php/footer.php';
    ?>