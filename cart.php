<?php
// Incluir gestión de sesiones
include_once 'php/sessions.php';

// Obtener datos del carrito desde la sesión
$cart_list = $_SESSION["cart"];        // Array de productos: [img, nombre, cantidad, precio, id]
$cart_total = $_SESSION["cart_total"]; // Total formateado como string
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Titulo  -->
    <title>ShinguShop | Carrito</title>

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

    <div class="cart_area section_padding_100 clearfix">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <?php if (empty($cart_list)): ?>
                        <div class="text-center">
                            <h3>Tu carrito está vacío</h3>
                            <p>¡Agrega algunos productos increíbles!</p>
                            <a href="index.php" class="btn karl-btn">Continuar Comprando</a>
                        </div>
                    <?php else: ?>
                        <div class="cart-table clearfix">
                            <table class="table table-responsive" id="cart_body">
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th>Precio</th>
                                        <th>Cantidad</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    for ($x = 0; $x < count($cart_list); $x++) {
                                        $item_total = floatval($cart_list[$x][2]) * floatval($cart_list[$x][3]);
                                    ?>
                                        <tr>
                                            <td class="cart_product_img d-flex align-items-center">
                                                <a href="product.php?id=<?php echo htmlspecialchars($cart_list[$x][4]); ?>">
                                                    <img src="img/product-img/<?php echo htmlspecialchars($cart_list[$x][0]); ?>" alt="Product">
                                                </a>
                                                <h6><?php echo htmlspecialchars($cart_list[$x][1]); ?></h6>
                                            </td>
                                            <td class="price"><span>$<?php echo number_format($cart_list[$x][3], 2); ?></span></td>
                                            <td class="qty">
                                                <div class="quantity">
                                                    <span class="qty-minus" onclick="var effect = document.getElementById('qty<?php echo $x; ?>'); var qty = effect.value; if( !isNaN( qty ) && qty > 1 ) effect.value--;return false;"><i class="fa fa-minus" aria-hidden="true"></i></span>
                                                    <input type="number" class="qty-text" id="qty<?php echo $x; ?>" step="1" min="1" max="99" name="quantity" value="<?php echo $cart_list[$x][2]; ?>">
                                                    <span class="qty-plus" onclick="var effect = document.getElementById('qty<?php echo $x; ?>'); var qty = effect.value; if( !isNaN( qty )) effect.value++;return false;"><i class="fa fa-plus" aria-hidden="true"></i></span>
                                                </div>
                                            </td>
                                            <td class="total_price"><span>$<?php echo number_format($item_total, 2); ?></span></td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="cart-footer d-flex mt-30">
                            <div class="back-to-shop w-50">
                                <a href="index.php">Continuar Comprando</a>
                            </div>
                            <div class="update-checkout w-50 text-right">
                                <a href="#" onclick="cart_clear();">Limpiar Carrito</a>
                                <a href="#" onclick="cart_update();">Recargar Carrito</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (!empty($cart_list)): ?>
                <div class="row">
                    <div class="col-12 col-md-6 col-lg-4">
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                    </div>
                    <div class="col-12 col-lg-4">
                        <div class="cart-total-area mt-70">
                            <div class="cart-page-heading">
                                <h5>Total del Carrito</h5>
                                <p>Info Final</p>
                            </div>
                            <ul class="cart-total-chart" id="cart_total">
                                <li><span>Subtotal</span> <span>$<?php echo number_format($cart_total, 2); ?></span></li>
                                <li><span>Envío</span> <span>Gratuito</span></li>
                                <li><span><strong>Total</strong></span> <span><strong>$<?php echo number_format($cart_total, 2); ?></strong></span></li>
                            </ul>
                            <a href="checkout.php" class="btn karl-checkout-btn">Proceder a Pagar</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include_once 'php/footer.php'; ?>
</body>

</html>