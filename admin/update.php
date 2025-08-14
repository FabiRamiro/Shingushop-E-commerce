<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = $_POST['id'];
  $email = $_POST['email'];
  $password = md5(strtolower($_POST['password']));
  $name = $_POST['name'];
  $country = $_POST['country'];
  $address = $_POST['address'];
  $postcode = $_POST['postcode'];
  $city = $_POST['city'];
  $province = $_POST['province'];
  $phone = $_POST['phone'];

  // Validar campos requeridos
  $stmt = $db->prepare("UPDATE users SET email=?, psw=?, name=?, country=?, address=?, postcode=?, city=?, province=?, phone=? WHERE id=?");
  $stmt->execute([$email, $password, $name, $country, $address, $postcode, $city, $province, $phone, $id]);

  echo "<script>
            alert('Cambios realizados satisfactoriamente');
            window.location.href = 'index.php';
          </script>";
}
