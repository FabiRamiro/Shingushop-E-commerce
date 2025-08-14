<?php
// Iniciar sesión para acceso a variables de sesión
session_start();

// Router que determina qué función ejecutar basado en el parámetro 'func'
// Todas las llamadas AJAX pasan por aquí
if ($_POST['func'] == "clear") {
    clear_cart();              // Vaciar carrito completamente
} else if ($_POST['func'] == "add") {
    add_to_cart();            // Agregar producto al carrito
} else if ($_POST['func'] == "update") {
    update_cart();            // Actualizar cantidades en carrito
} else if ($_POST['func'] == "order") {
    save_order();             // Guardar pedido en base de datos
} else if ($_POST['func'] == "login") {
    login();                  // Autenticar usuario
} else if ($_POST['func'] == "confirm_order") {
    confirm_order();          // Confirmar pedido
} else if ($_POST['func'] == "cancel_order") {
    cancel_order();           // Cancelar pedido
}

// Función para vaciar el carrito
function clear_cart()
{
    $_SESSION["cart"] = array();        // Limpiar array de productos
    $_SESSION["cart_total"] = 0;        // Resetear total a 0
    echo "success";                     // Confirmación para JavaScript
}

//Función para actualizar cantidades en el carrito
function update_cart()
{
    $cart = $_SESSION["cart"];          // Obtener carrito actual de la sesión
    $cart_total = 0;                    // Inicializar contador de total
    $qtys = $_POST['qtys'];             // Array de nuevas cantidades desde formulario

    // Recorrer cada producto en el carrito
    for ($x = 0; $x < count($cart); $x++) {
        // Validar cantidad: debe ser entero entre 1 y 99
        $qty = filter_var(
            $qtys[$x],                  // Cantidad enviada desde el formulario
            FILTER_VALIDATE_INT,        // Validar que sea entero
            array("options" => array("min_range" => 1, "max_range" => 99))
        );

        // Si la validación falla, usar cantidad 1 como fallback
        if ($qty === false) $qty = 1;

        // Actualizar cantidad en el carrito (posición 2 del array)
        $cart[$x][2] = $qty;

        // Calcular costo: cantidad * precio (posición 3 del array)
        $cost = $cart[$x][2] * floatval($cart[$x][3]);
        $cart_total += $cost;           // Sumar al total general
    }

    // Guardar carrito actualizado en sesión
    $_SESSION["cart"] = $cart;
    $_SESSION["cart_total"] = number_format($cart_total, 2, '.', '');  // Formatear a 2 decimales
    echo "success";                     // Confirmación para AJAX
}

//Función para agregar productos al carrito
function add_to_cart()
{
    // Validar y sanitizar entrada del usuario
    $img = htmlspecialchars($_POST['img']);    // Sanitizar nombre de imagen
    $name = htmlspecialchars($_POST['name']);  // Sanitizar nombre de producto

    // Validar cantidad: entero entre 1-99
    $qty = filter_var(
        $_POST['qty'],
        FILTER_VALIDATE_INT,
        array("options" => array("min_range" => 1, "max_range" => 99))
    );

    $price = filter_var($_POST['price'], FILTER_VALIDATE_FLOAT);  // Validar precio como float
    $id = filter_var($_POST['id'], FILTER_VALIDATE_INT);          // Validar ID como entero

    // Si alguna validación falla, retornar error
    if ($qty === false || $price === false || $id === false) {
        echo "error: invalid input";
        return;
    }

    // Verificar en base de datos que el producto existe, está activo y hay stock suficiente
    require_once 'db_con.php';          // Incluir conexión a BD
    try {
        // Consultar stock disponible y estado activo del producto
        $sql = "SELECT qty, active FROM products WHERE id = :id";
        $stmt = $conn->prepare($sql);    // Prepared statement previene SQL injection
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);  // Bind parámetro como entero
        $stmt->execute();
        $product = $stmt->fetch();       // Obtener resultado

        // Verificar si producto existe, está activo y hay stock suficiente
        if (!$product || !$product['active'] || $product['qty'] < $qty) {
            echo "error: product not available";
            return;
        }
    } catch (PDOException $e) {
        // Manejar error de BD sin exponer detalles sensibles
        echo "error: database error";
        return;
    }

    // Lógica del carrito
    $cart = $_SESSION["cart"];                          // Obtener carrito actual
    $cart_total = floatval($_SESSION["cart_total"]);    // Obtener total actual como número

    // Verificar si el producto ya existe en el carrito
    $found = false;
    for ($i = 0; $i < count($cart); $i++) {
        // Comparar ID del producto (posición 4 del array)
        if ($cart[$i][4] == $id) {
            $cart[$i][2] += $qty;    // Sumar cantidad a la existente (posición 2)
            $found = true;           // Marcar como encontrado
            break;                   // Salir del bucle
        }
    }

    // Si el producto no estaba en el carrito, agregarlo como nuevo
    if (!$found) {
        // Estructura del array: [imagen, nombre, cantidad, precio, id]
        array_push($cart, array($img, $name, $qty, $price, $id));
    }

    // Actualizar sesión con carrito modificado
    $_SESSION["cart"] = $cart;                          // Guardar carrito actualizado
    $cost = $price * $qty;                              // Calcular costo de productos agregados
    $cart_total += $cost;                               // Sumar al total
    $_SESSION["cart_total"] = number_format($cart_total, 2, '.', '');  // Formatear y guardar
    echo "success";                                     // Confirmación para AJAX
}

//Función para guardar un pedido en la base de datos
function save_order()
{
    // Verificar que existe carrito y no está vacío
    if (
        !isset($_SESSION['cart_total']) || !isset($_SESSION['cart']) ||
        floatval($_SESSION['cart_total']) == 0
    ) {
        echo "cart empty";    // Error: carrito vacío
        return;
    }

    // Sanitizar y validar datos del cliente
    $first_name = trim(htmlspecialchars($_POST['first_name']));     // Limpiar nombre
    $last_name = trim(htmlspecialchars($_POST['last_name']));       // Limpiar apellido
    $name = $first_name . " " . $last_name;                        // Nombre completo
    $country = htmlspecialchars($_POST['country']);                 // País
    $street_address = htmlspecialchars($_POST['street_address']);   // Dirección principal
    $street_address2 = htmlspecialchars($_POST['street_address2'] ?? ''); // Dirección secundaria (opcional)

    // Combinar direcciones si existe dirección secundaria
    $address = $street_address2 != "" ?
        $street_address . ", " . $street_address2 :
        $street_address;

    $postcode = htmlspecialchars($_POST['postcode']);               // Código postal
    $city = htmlspecialchars($_POST['city']);                       // Ciudad
    $province = htmlspecialchars($_POST['state']);                  // Estado/provincia
    $phone = htmlspecialchars($_POST['phone_number']);              // Teléfono

    // Validar email con filtro PHP
    $email = filter_var($_POST['email_address'], FILTER_VALIDATE_EMAIL);

    if (!$email) {
        echo "error: invalid email";    // Error si email no es válido
        return;
    }

    // Obtener datos del carrito
    $total = floatval($_SESSION['cart_total']);     // Total del pedido
    $cart = $_SESSION["cart"];                      // Productos en carrito

    // Verificar si se debe crear cuenta de usuario
    $create_account = isset($_POST["create_account"]) ?
        filter_var($_POST["create_account"], FILTER_VALIDATE_BOOLEAN) : false;

    // Operaciones de base de datos
    require_once 'db_con.php';
    try {
        // Iniciar transacción para asegurar consistencia de datos
        $conn->beginTransaction();

        // PASO 1: Insertar el pedido principal
        $sql = "INSERT INTO orders (name, country, address, postcode, city, province, phone, email, total, status)
                VALUES (:name, :country, :address, :postcode, :city, :province, :phone, :email, :total, 'Not Paid')";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':name', $name);           // Bind nombre completo
        $stmt->bindParam(':country', $country);     // Bind país
        $stmt->bindParam(':address', $address);     // Bind dirección completa
        $stmt->bindParam(':postcode', $postcode);   // Bind código postal
        $stmt->bindParam(':city', $city);           // Bind ciudad
        $stmt->bindParam(':province', $province);   // Bind provincia
        $stmt->bindParam(':phone', $phone);         // Bind teléfono
        $stmt->bindParam(':email', $email);         // Bind email validado
        $stmt->bindParam(':total', $total);
        $stmt->execute();

        $o_id = $conn->lastInsertId();

        if ($o_id) {
            // Insertar items de la orden
            $sql = "INSERT INTO order_items (o_id, p_id, qty, unit_price, total) VALUES ";
            $values = array();
            $params = array();

            for ($x = 0; $x < count($cart); $x++) {
                $item_total = floatval($cart[$x][2]) * floatval($cart[$x][3]);
                $values[] = "(?, ?, ?, ?, ?)";
                $params[] = $o_id;
                $params[] = $cart[$x][4]; // product id
                $params[] = $cart[$x][2]; // quantity
                $params[] = floatval($cart[$x][3]); // unit price
                $params[] = $item_total; // total
            }

            $sql .= implode(", ", $values);
            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
        }

        $conn->commit();
        session_destroy();

        // Crear cuenta si se solicita
        if ($create_account) {
            try {
                // Insertar nuevo usuario con contraseña por defecto (nombre en minúsculas)
                $sql = "INSERT INTO users (email, psw, name, country, address, postcode, city, province, phone, active)
                        VALUES (:email, :psw, :name, :country, :address, :postcode, :city, :province, :phone, 1)";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(':email', $email);
                $hashed_password = password_hash(strtolower($first_name), PASSWORD_DEFAULT);
                $stmt->bindParam(':psw', $hashed_password);
                $stmt->bindParam(':name', $name);
                $stmt->bindParam(':country', $country);
                $stmt->bindParam(':address', $address);
                $stmt->bindParam(':postcode', $postcode);
                $stmt->bindParam(':city', $city);
                $stmt->bindParam(':province', $province);
                $stmt->bindParam(':phone', $phone);
                $stmt->execute();
                echo "success 1:" . $o_id;
            } catch (PDOException $e) {
                echo "success:" . $o_id;
            }
        } else {
            echo "success:" . $o_id;
        }
    } catch (PDOException $e) {
        $conn->rollBack();
        error_log("Error en save_order: " . $e->getMessage());
        echo "error: database error";
    }
    $conn = null;
}

//Función para autenticar usuario
function login()
{
    // Validar y sanitizar entrada del usuario
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);    // Validar formato de email
    $psw = $_POST['psw'];                                           // Contraseña sin validar aún

    // Si el email no es válido, retornar error
    if (!$email) {
        echo "error: invalid email";
        return;
    }

    // Consulta en la base de datos
    require_once 'db_con.php';
    try {
        // Buscar usuario por email y que esté activo
        $sql = "SELECT id, psw FROM `users` WHERE email = :email AND active = 1";
        $stmt = $conn->prepare($sql);       // Prepared statement para seguridad
        $stmt->bindParam(':email', $email); // Bind email validado
        $stmt->execute();

        $result = $stmt->fetch();           // Obtener resultado

        // Verificar contraseña
        if ($result && md5($psw) === $result['psw']) {
            // Login exitoso - establecer sesión
            $_SESSION['user'] = $result['id'];      // Guardar ID de usuario en sesión
            $_SESSION['user_start'] = time();       // Timestamp de inicio de sesión

            // Actualizar último login del usuario
            $sql = "UPDATE users SET last_login = NOW() WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':id', $result['id']);
            $stmt->execute();

            echo "success";                         // Confirmación para AJAX
        } else {
            // Login falló - credenciales inválidas
            echo "error: invalid credentials";
        }
    } catch (PDOException $e) {
        // Error de BD - loggear pero no exponer detalles
        error_log("Error en login: " . $e->getMessage());
        echo "error: database error";
    }
    $conn = null;   // Cerrar conexión
}

//Función para confirmar un pedido
function confirm_order()
{
    // Validar ID de orden como entero
    $id = filter_var($_POST['id'], FILTER_VALIDATE_INT);
    if (!$id) {
        echo "error: invalid order id";
        return;
    }

    require_once 'db_con.php';
    try {
        //Modificar el estado del pedido a "Pending"
        $sql = "UPDATE orders SET status = 'Pending' WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            echo "success";
        } else {
            echo "error: order not found";
        }
    } catch (PDOException $e) {
        error_log("Error en confirm_order: " . $e->getMessage());
        echo "error: database error";
    }
    $conn = null;
}

//Función para cancelar un pedido
function cancel_order()
{
    $id = filter_var($_POST['id'], FILTER_VALIDATE_INT);
    if (!$id) {
        echo "error: invalid order id";
        return;
    }

    require_once 'db_con.php';
    try {
        //Modificar el estado del pedido a "Cancelled"
        $sql = "UPDATE orders SET status = 'Cancelled' WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            echo "success";
        } else {
            echo "error: order not found";
        }
    } catch (PDOException $e) {
        error_log("Error en cancel_order: " . $e->getMessage());
        echo "error: database error";
    }
    $conn = null;
}
