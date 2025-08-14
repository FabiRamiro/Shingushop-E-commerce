<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'];
  $password = md5(strtolower($_POST['password']));
  $name = $_POST['name'];
  $country = $_POST['country'];
  $address = $_POST['address'];
  $postcode = $_POST['postcode'];
  $city = $_POST['city'];
  $province = $_POST['province'];
  $phone = $_POST['phone'];

  // Insertar nuevo usuario en la base de datos
  $stmt = $db->prepare("INSERT INTO users (email, psw, name, country, address, postcode, city, province, phone) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->execute([$email, $password, $name, $country, $address, $postcode, $city, $province, $phone]);

  echo "<script>
    alert('Cambios realizados satisfactoriamente');
    window.location.href = 'index.php';
  </script>";
}
