$(document).ready(function () {
  $("#cart").load(location.href + " #cart");
});

function add_to_cart(img, name, qty, price, id) {
  // Validar entrada
  if (!img || !name || !qty || !price || !id) {
    alert("Error: Datos de producto inválidos");
    return;
  }

  qty = parseInt(qty);
  price = parseFloat(price);
  id = parseInt(id);

  if (isNaN(qty) || qty < 1 || qty > 99) {
    alert("Cantidad debe estar entre 1 y 99");
    return;
  }

  if (isNaN(price) || price <= 0) {
    alert("Precio inválido");
    return;
  }

  if (isNaN(id) || id <= 0) {
    alert("ID de producto inválido");
    return;
  }

  $.ajax({
    url: "php/functions.php",
    type: "POST",
    data: {
      func: "add",
      img: img,
      name: name,
      qty: qty,
      price: price,
      id: id,
    },
    success: function (data) {
      if (data.trim() === "success") {
        location.reload();
      } else if (data.includes("error:")) {
        alert("Error: " + data.replace("error: ", ""));
      } else {
        alert("Error inesperado: " + data);
      }
    },
    error: function () {
      alert("Error de conexión");
    },
  });
}

function cart_open() {
  $("body").toggleClass("cart-data-open");
}

function cart_update() {
  var qtys = [];
  var inputs = document.querySelectorAll('input[name="quantity"]');

  for (var i = 0; i < inputs.length; i++) {
    var qty = parseInt(inputs[i].value);
    if (isNaN(qty) || qty < 1 || qty > 99) {
      alert("Cantidad debe estar entre 1 y 99");
      return;
    }
    qtys.push(qty);
  }

  $.ajax({
    url: "php/functions.php",
    type: "POST",
    data: {
      func: "update",
      qtys: qtys,
    },
    success: function (data) {
      if (data.trim() === "success") {
        location.reload();
      } else {
        alert("Error al actualizar carrito: " + data);
      }
    },
    error: function () {
      alert("Error de conexión");
    },
  });
}

function cart_clear() {
  if (confirm("¿Estás seguro de que quieres vaciar el carrito?")) {
    $.ajax({
      url: "php/functions.php",
      type: "POST",
      data: {
        func: "clear",
      },
      success: function (data) {
        if (data.trim() === "success") {
          location.reload();
        } else {
          alert("Error al limpiar carrito: " + data);
        }
      },
      error: function () {
        alert("Error de conexión");
      },
    });
  }
}

function place_order() {
  // Validar campos requeridos
  var requiredFields = [
    "first_name",
    "last_name",
    "country",
    "street_address",
    "postcode",
    "city",
    "state",
    "phone_number",
    "email_address",
  ];

  var missingFields = [];

  for (var i = 0; i < requiredFields.length; i++) {
    var field = document.getElementById(requiredFields[i]);
    if (!field || !field.value.trim()) {
      missingFields.push(requiredFields[i].replace("_", " "));
    }
  }

  if (missingFields.length > 0) {
    alert(
      "Por favor completa los siguientes campos: " + missingFields.join(", ")
    );
    return;
  }

  // Validar email
  var email = document.getElementById("email_address").value;
  var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailRegex.test(email)) {
    alert("Por favor ingresa un email válido");
    return;
  }

  // Validar teléfono
  var phone = document.getElementById("phone_number").value;
  if (!/^\d{10,15}$/.test(phone.replace(/\s+/g, ""))) {
    alert("Por favor ingresa un número de teléfono válido");
    return;
  }

  $.ajax({
    url: "php/functions.php",
    type: "POST",
    data: {
      func: "order",
      first_name: document.getElementById("first_name").value.trim(),
      last_name: document.getElementById("last_name").value.trim(),
      country: document.getElementById("country").value,
      street_address: document.getElementById("street_address").value.trim(),
      street_address2: document.getElementById("street_address2").value.trim(),
      postcode: document.getElementById("postcode").value.trim(),
      city: document.getElementById("city").value.trim(),
      state: document.getElementById("state").value.trim(),
      phone_number: phone,
      email_address: email,
      create_account: document.getElementById("customCheck2")
        ? document.getElementById("customCheck2").checked
        : false,
    },
    success: function (data) {
      if (data.includes("success")) {
        var orderId = data.split(":")[1];
        window.location.href = "payment.php?id=" + orderId;
      } else if (data.includes("error:")) {
        alert("Error: " + data.replace("error: ", ""));
      } else {
        alert("Error: " + data);
      }
    },
    error: function () {
      alert("Error de conexión al procesar la orden");
    },
  });
}

function confirm_order(id) {
  if (!id || isNaN(id)) {
    alert("ID de orden inválido");
    return;
  }

  $.ajax({
    url: "php/functions.php",
    type: "POST",
    data: {
      func: "confirm_order",
      id: id,
    },
    success: function (data) {
      if (data.trim() === "success") {
        alert("Orden confirmada exitosamente");
        window.location.href = "index.php";
      } else {
        alert("Error: " + data);
      }
    },
    error: function () {
      alert("Error de conexión");
    },
  });
}

function cancel_order(id) {
  if (!id || isNaN(id)) {
    alert("ID de orden inválido");
    return;
  }

  if (confirm("¿Estás seguro de que quieres cancelar esta orden?")) {
    $.ajax({
      url: "php/functions.php",
      type: "POST",
      data: {
        func: "cancel_order",
        id: id,
      },
      success: function (data) {
        if (data.trim() === "success") {
          alert("Orden cancelada");
          window.location.href = "index.php";
        } else {
          alert("Error: " + data);
        }
      },
      error: function () {
        alert("Error de conexión");
      },
    });
  }
}

function login() {
  var email = document.getElementById("email").value.trim();
  var password = document.getElementById("psw").value;

  if (!email || !password) {
    alert("Por favor completa todos los campos");
    return;
  }

  var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailRegex.test(email)) {
    alert("Por favor ingresa un email válido");
    return;
  }

  $.ajax({
    url: "php/functions.php",
    type: "POST",
    data: {
      func: "login",
      email: email,
      psw: password,
    },
    success: function (data) {
      if (data.trim() === "success") {
        window.location.href = "profile.php";
      } else if (data.includes("error:")) {
        alert("Error: " + data.replace("error: ", ""));
      } else {
        alert("Credenciales inválidas");
      }
    },
    error: function () {
      alert("Error de conexión");
    },
  });
}

// Función para validar cantidad en productos
function checkInput(input) {
  var value = parseInt(input.value);
  if (isNaN(value) || value < 1) {
    input.value = 1;
  } else if (value > 99) {
    input.value = 99;
  }
}

function clear_keyword() {
  document.getElementById("search_keyword").value = "";
}
