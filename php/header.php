<div class="catagories-side-menu">
    <!-- Icono de cierre del menú lateral -->
    <div id="sideMenuClose">
        <i class="ti-close"></i>
    </div>

    <!-- Navegación lateral con categorías de productos -->
    <div class="nav-side-menu">
        <div class="menu-list">
            <h6>Categorias</h6>
            <ul id="menu-content" class="menu-content collapse out">
                <!-- Categoría: Pines (ID=1) -->
                <li data-toggle="collapse" data-target="#pines" class="collapsed active">
                    <a href="shop.php?pg=1&cat=1">Pines</a>
                </li>
                <!-- Categoría: Figuras (ID=2) -->
                <li data-toggle="collapse" data-target="#figura" class="collapsed">
                    <a href="shop.php?pg=1&cat=2">Figuras</a>
                </li>
                <!-- Categoría: Stickers (ID=3) -->
                <li data-toggle="collapse" data-target="#sticker" class="collapsed">
                    <a href="shop.php?pg=1&cat=3">Stickers</a>
                </li>
                <!-- Categoría: Posters (ID=4) -->
                <li data-toggle="collapse" data-target="#poster" class="collapsed">
                    <a href="shop.php?pg=1&cat=4">Posters</a>
                </li>
                <!-- Categoría: Peluches (ID=5) -->
                <li data-toggle="collapse" data-target="#peluche" class="collapsed">
                    <a href="shop.php?pg=1&cat=5">Peluches</a>
                </li>
                <!-- Categoría: Llaveros (ID=6) -->
                <li data-toggle="collapse" data-target="#llavero" class="collapsed">
                    <a href="shop.php?pg=1&cat=6">Llaveros</a>
                </li>
                <!-- Categoría: Otros productos (ID=7) -->
                <li data-toggle="collapse" data-target="#otros" class="collapsed">
                    <a href="shop.php?pg=1&cat=7">Otros</a>
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- CONTENEDOR PRINCIPAL -->
<div id="wrapper">
    <!-- ÁREA DE ENCABEZADO PRINCIPAL -->
    <header class="header_area bg-img background-overlay-white" style="background-image: url(img/fondo.jpeg);">
        <!-- BARRA SUPERIOR DEL HEADER -->
        <div class="top_header_area">
            <div class="container h-100">
                <div class="row h-100 align-items-center justify-content-end">
                    <div class="col-12 col-lg-7">
                        <div class="top_single_area d-flex align-items-center">
                            <div class="top_logo w-25 p-3">
                                <a href="#"><img src="img/logo.png" alt="ShinguShop"></a>
                            </div>
                            <div class="header-cart-menu d-flex align-items-center ml-auto">
                                <div class="cart" id="cart">
                                    <?php
                                    $cart = $_SESSION["cart"];
                                    $cart_total = $_SESSION["cart_total"];
                                    ?>
                                    <a href="#" id="header-cart-btn" onclick="cart_open();"><span class="cart_quantity"><?php echo count($cart); ?></span> <i class="ti-bag"></i> Carrito - $<?php echo $_SESSION["cart_total"]; ?></a>
                                    <ul class="cart-list">
                                        <?php
                                        for ($x = 0; $x < count($cart); $x++) {
                                        ?>
                                            <li>
                                                <a href="product.php?id=<?php echo $cart[$x][4]; ?>" class="image"><img src="<?php echo "img/product-img/" . $cart[$x][0]; ?>" class="cart-thumb" alt=""></a>
                                                <div class="cart-item-desc">
                                                    <h6><a href="product.php?id=<?php echo $cart[$x][4]; ?>"><?php echo $cart[$x][1]; ?></a></h6>
                                                    <p><?php echo $cart[$x][2]; ?>x - <span class="price">$<?php echo $cart[$x][3]; ?></span></p>
                                                </div>
                                                <span class="dropdown-product-remove"><i class="icon-cross"></i></span>
                                            </li>
                                        <?php
                                        }
                                        ?>
                                        <li class="total">
                                            <span class="pull-right">Total: $<?php echo $cart_total; ?></span>
                                            <a href="cart.php" class="btn btn-sm btn-cart">Carrito</a>
                                            <a href="checkout.php" class="btn btn-sm btn-checkout">Comprar</a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="header-right-side-menu ml-15">
                                    <a href="#" id="sideMenuBtn"><i class="ti-menu" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="main_header_area">
            <div class="container h-150">
                <div class="row h-150">
                    <div class="col-12 d-md-flex justify-content-between">
                        <div class="header-social-area">
                            <a href="https://www.facebook.com/profile.php?id=100086791824953"><span class="karl-level">Compartir</span><i class="fa fa-facebook" aria-hidden="true"></i></a>
                            <a href="https://www.instagram.com/shingushopvic"><i class="fa fa-instagram" aria-hidden="true"></i></a>
                        </div>
                        <div class="container">
                            <div class="main-menu-area">
                                <nav class="navbar navbar-expand-lg align-items-start">

                                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#karl-navbar" aria-controls="karl-navbar" aria-expanded="false" aria-label="Toggle navigation">
                                        <span class="navbar-toggler-icon"><i class="ti-menu"></i></span>
                                    </button>

                                    <div class="collapse navbar-collapse align-items-start collapse justify-content-center text-center" id="karl-navbar">
                                        <ul class="navbar-nav animated" id="nav">
                                            <li class="nav-item active"><a class="nav-link" href="index.php">INICIO</a></li>
                                            <li class="nav-item dropdown">
                                                <a class="nav-link dropdown-toggle" href="#" id="karlDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="karl-level">VENTA</span>TIENDA</a>
                                                <div class="dropdown-menu" aria-labelledby="karlDropdown">
                                                    <a class="dropdown-item" href="shop.php?pg=1&cat=1">Pines</a>
                                                    <a class="dropdown-item" href="shop.php?pg=1&cat=2">Figuras</a>
                                                    <a class="dropdown-item" href="shop.php?pg=1&cat=3">Stickers</a>
                                                    <a class="dropdown-item" href="shop.php?pg=1&cat=4">Posters</a>
                                                    <a class="dropdown-item" href="shop.php?pg=1&cat=5">Peluches</a>
                                                    <a class="dropdown-item" href="shop.php?pg=1&cat=6">Llaveros</a>
                                                    <a class="dropdown-item" href="shop.php?pg=1&cat=7">Otros</a>
                                                </div>
                                            </li>
                                            <li class="nav-item"><a class="nav-link" href="cart.php">CARRITO</a></li>
                                            <li class="nav-item"><a class="nav-link" href="aboutUs.php">ACERCA DE</a></li>
                                            <li class="nav-item"><a class="nav-link" href="contactUs.php">CONTACTANOS</a></li>
                                            <li class="nav-item"><a class="nav-link" href="profile.php">MI PERFIL</a></li>
                                        </ul>
                                    </div>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>