<?php
// Incluir gestión de sesiones
include_once 'php/sessions.php';
// Incluir productos destacados para mostrar en sidebar/footer
include_once 'php/home.php';

$message = '';          // Mensaje a mostrar al usuario
$message_type = '';     // Tipo de mensaje para aplicar estilos CSS

// Verificar si hay mensaje de éxito en URL
if (isset($_GET['success'])) {
  $message = 'Mensaje enviado correctamente. Te contactaremos pronto.';
  $message_type = 'success';
} elseif (isset($_GET['error'])) {
  // Manejar diferentes tipos de errores del procesamiento
  switch ($_GET['error']) {
    case 'missing_fields':
      $message = 'Por favor, completa todos los campos.';
      break;
    case 'database':
      $message = 'Error al enviar el mensaje. Inténtalo de nuevo.';
      break;
    default:
      $message = 'Ha ocurrido un error.';
  }
  $message_type = 'error';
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
  <title>ShinguShop | Contactanos</title>

  <!-- Favicon  -->
  <link rel="icon" href="img/core-img/favicon.png">

  <!-- Core Style CSS -->
  <link rel="stylesheet" href="css/core-style.css">
  <link rel="stylesheet" href="css/style.css">

  <!-- Responsive CSS -->
  <link href="css/responsive.css" rel="stylesheet">
  <link rel="stylesheet" href="bot/css/chat.css">

  <style>
    .alert {
      padding: 15px;
      margin-bottom: 20px;
      border: 1px solid transparent;
      border-radius: 4px;
    }

    .alert-success {
      color: #3c763d;
      background-color: #dff0d8;
      border-color: #d6e9c6;
    }

    .alert-error {
      color: #a94442;
      background-color: #f2dede;
      border-color: #ebccd1;
    }
  </style>
</head>

<body>
  <?php include_once 'php/header.php'; ?><br><br />

  <div class="contact-page">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="section-heading">
            <div class="line-dec"></div><br>
            <h1>Contactanos</h1>
          </div>
        </div>
        <br><br />

        <?php if ($message): ?>
          <div class="col-md-12">
            <div class="alert alert-<?php echo $message_type; ?>">
              <?php echo htmlspecialchars($message); ?>
            </div>
          </div>
        <?php endif; ?>

        <div class="col-md-6">
          <div id="map">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3652.5795871307246!2d-99.19172578968244!3d23.72670278959794!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x867953037a56467d%3A0xa8d4058d92e04f1c!2sShingu%20Shop%20Cd.%20Victoria!5e0!3m2!1ses-419!2smx!4v1687038758080!5m2!1ses-419!2smx" width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
        <div class="col-md-6">
          <div class="right-content">
            <div class="container">
              <form id="contact" action="php/contactPHP.php" method="post">
                <div class="row">
                  <div class="col-md-6">
                    <fieldset>
                      <input name="cont_name" type="text" class="form-control" id="cont_name" placeholder="Tu nombre..." required=""><br>
                    </fieldset>
                  </div>
                  <div class="col-md-6">
                    <fieldset>
                      <input name="cont_email" type="email" class="form-control" id="cont_email" placeholder="Tu email..." required=""><br>
                    </fieldset>
                  </div>
                  <div class="col-md-12">
                    <fieldset>
                      <input name="cont_sub" type="text" class="form-control" id="cont_subject" placeholder="Sujeto..." required=""><br>
                    </fieldset>
                  </div>
                  <div class="col-md-12">
                    <fieldset>
                      <textarea name="cont_msg" rows="6" class="form-control" id="cont_message" placeholder="Tu mensaje..." required=""></textarea><br>
                    </fieldset>
                  </div>
                  <div class="col-md-12">
                    <fieldset>
                      <button type="submit" name="submit" id="submit" class="button">ENVIAR MENSAJE</button><br>
                    </fieldset>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div><br><br>

  <?php include_once 'php/footer.php'; ?>
</body>

</html>