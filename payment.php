<?php
// Incluir gestión de sesiones
include_once 'php/sessions.php';

// Verificar que se proporcionó un ID de pedido válido
if (!isset($_GET['id']) || $_GET['id'] == "") {
  // Sin ID de pedido - redirigir al inicio
  header("Location: index.php");
  exit(); // Agregar exit para asegurar que se detiene la ejecución
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <link rel="stylesheet" href="css/payment_gateway.css">
</head>

<body>
  <div class="checkout-panel">
    <div class="panel-body">
      <br>
      <br>
      <br>
      <!-- Información del pedido mediante la id -->
      <h2 class="title">ID de orden: <?php echo $_GET['id']; ?></h2>

      <div class="progress-bar">
        <div class="step active"></div>
        <div class="step active"></div>
        <div class="step"></div>
        <div class="step"></div>
      </div>

      <div class="payment-method">
        <label for="card" class="method card">
          <div class="card-logos">
            <img src="img/payment_gateway/visa_logo.png" />
            <img src="img/payment_gateway/mastercard_logo.png" />
          </div>

          <div class="radio-input">
            <input id="card" type="radio" name="payment">
            Pago con tarjeta
          </div>
        </label>

        <label for="paypal" class="method paypal">
          <img src="img/payment_gateway/paypal_logo.png" />
          <div class="radio-input">
            <input id="paypal" type="radio" name="payment">
            Pago con PayPal
          </div>
        </label>
      </div>

      <div class="input-fields">
        <div class="column-1">
          <label for="cardholder">Nombre del dueño de la tarjeta</label>
          <input type="text" id="cardholder" />

          <div class="small-inputs">
            <div>
              <label for="date">Año</label>
              <input type="text" id="date" placeholder="MM / YY" />
            </div>

            <div>
              <label for="verification">CVV / CVC *</label>
              <input type="password" id="verification" />
            </div>
          </div>

        </div>
        <div class="column-2">
          <label for="cardnumber">Numero de tarjeta</label>
          <input type="password" id="cardnumber" />

          <span class="info">* CVV or CVC es el numero de seguridad de la tarjeta, esta al reverso de la tarjeta y consta de tres numeros.</span>
        </div>
      </div>
    </div>

    <div class="panel-footer">
      <button class="btn back-btn" onclick="cancel_order(<?php echo $_GET['id']; ?>);">Cancelar</button>
      <button class="btn next-btn" onclick="confirm_order(<?php echo $_GET['id']; ?>);">Siguiente Paso</button>
    </div>
  </div>
  <script src="js/jquery/jquery-2.2.4.min.js"></script>
  <script src="js/custom.js"></script>
</body>

</html>