<?php
// Estructura del array: [categoria_filtro, imagen, id_producto, precio, nombre]
// NOTA: Estos son datos estáticos para pruebas, no se usan en producción
$home_products = array(
    array("women", "product-1.jpg", 1, 10, "Product 1"),       // Producto de mujer
    array("women", "product-2.jpg", 2, 20, "Product 2"),       // Producto de mujer
    array("men", "product-3.jpg", 3, 30, "Product 3"),         // Producto de hombre
    array("children", "product-4.jpg", 4, 40, "Product 4"),    // Producto infantil
    array("men", "product-5.jpg", 5, 50, "Product 5"),         // Producto de hombre
    array("shoes", "product-6.jpg", 6, 60, "Product 6")        // Calzado
);

// Variable que contiene los productos agregados al carrito por el usuario
$cart_list = $_SESSION["cart"];
