<?php
// Iniciar la sesión PHP
session_start();

// Inicializar el carrito de compras si no existe
// Verificar si el carrito existe en la sesión, si no, crearlo vacío
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = array();  // Array para almacenar productos: [imagen, nombre, cantidad, precio, id]
}
// Inicializar total del carrito si no existe
if (!isset($_SESSION["cart_total"])) {
    $_SESSION["cart_total"] = "0.00";  // String formateado para mostrar precio
}

// Gestión de timeout de usuarios logueados
if (isset($_SESSION['user'])) {
    // Si existe un usuario logueado, verificar si la sesión ha expirado
    // Timeout de 30 minutos (1800 segundos) por seguridad
    if (isset($_SESSION['user_start']) && (time() - $_SESSION['user_start'] > 1800)) {
        // Sesión expirada - limpiar datos de usuario
        unset($_SESSION['user']);          // Eliminar información del usuario
        unset($_SESSION['user_start']);    // Eliminar timestamp de inicio
        session_regenerate_id(true);       // Regenerar ID para prevenir ataques de sesión
    } else {
        // Sesión válida - actualizar timestamp de última actividad
        $_SESSION['user_start'] = time();  // Renovar tiempo de actividad
    }
}

// Regeneración periódica de IDs por seguridad
// Esto previene ataques de "session hijacking" y "session fixation"
if (!isset($_SESSION['regenerated'])) {
    // Primera vez - regenerar ID y marcar timestamp
    session_regenerate_id(true);           // true = eliminar archivo de sesión anterior
    $_SESSION['regenerated'] = time();     // Marcar cuando se regeneró
} elseif (time() - $_SESSION['regenerated'] > 300) {
    // Han pasado más de 5 minutos (300 segundos) - regenerar nuevamente
    session_regenerate_id(true);
    $_SESSION['regenerated'] = time();     // Actualizar timestamp de regeneración
}
