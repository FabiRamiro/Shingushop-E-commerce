<?php
// Incluir gestión de sesiones para mantener estado del carrito
include_once 'php/sessions.php';
// Incluir productos destacados para sidebar o recomendaciones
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
  <title>ShinguShop | Sobre Nosotros</title>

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

  <div class="about-page">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="section-heading">
            <div class="line-dec"></div><br>
            <h1>Sobre Nosotros</h1>
          </div>
        </div>
        <div class="col-md-6">
          <div class="left-image">
            <img src="img/logo.jpeg" alt="">
          </div>
        </div>
        <div class="col-md-6">
          <div class="right-content">
            <h4 style="color:#BF83FC">Bienvenido a tu tienda..</h4>
            <p><a href="">ShinguShop</a> Es una tienda dedicada a la venta de cosas frikis para todo tipo de personas interesadas en estos objetos. <br>
            <p>Los creadores de la pagina nos enorgullecemos de poder trabajar directamente con la tienda, ya que esta cuenta con un gran trato y diisponibilidad para el trabajo.</p>
            <br>
            <p><a rel="nofollow" href=""></a>Gracias.</p>
            <br>
            <p>Con sinceridad,</p>
            <p>Todo el equipo de ShinguShop.</p>
            <div class="share">
              <h6>Compartir:</h6>
              <ul>
                <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                <li><a href="#"><i class="fa fa-behance"></i></a></li>
                <li><a href="#"><i class="fa fa-dribbble"></i></a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php
  include_once 'php/footer.php';
  ?>
</body>

</html>