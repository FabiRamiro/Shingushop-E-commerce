-- Configuración inicial
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- CREACIÓN DE BASE DE DATOS

CREATE DATABASE IF NOT EXISTS `shingushop` 
DEFAULT CHARACTER SET utf8mb4 
COLLATE utf8mb4_general_ci;

USE `shingushop`;

-- TABLA: ADMINISTRADORES

DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(32) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `admin` (`id`, `name`, `username`, `password`) VALUES
(9, 'Administrador Principal', 'admin', 'admin123');

-- TABLA: CATEGORÍAS DE PRODUCTOS

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `description` varchar(255) NULL,
  `active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Pines', 'Pines esmaltados y coleccionables de anime'),
(2, 'Figuras', 'Figuras de acción y coleccionables'),
(3, 'Stickers', 'Calcomanías y pegatinas decorativas'),
(4, 'Posters', 'Pósters y arte impreso'),
(5, 'Peluches', 'Peluches y artículos suaves'),
(6, 'Llaveros', 'Llaveros y accesorios'),
(7, 'Otros', 'Productos diversos y especiales');

-- TABLA: PRODUCTOS

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 0,
  `rank` int(11) NOT NULL DEFAULT 5,
  `img` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `shipping` varchar(255) NOT NULL DEFAULT 'ShinguShop',
  `active` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `img` (`img`),
  KEY `idx_category` (`category`),
  KEY `idx_active` (`active`),
  KEY `idx_price` (`price`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Productos principales
INSERT INTO `products` (`id`, `category`, `name`, `price`, `qty`, `rank`, `img`, `description`, `shipping`) VALUES
(27, 1, 'Pin Broche Violet Evergarden', 20.00, 140, 5, 'violet.webp', 'Un pin de Violet Evergarden de colores dorados muy hermoso', 'ShinguShop'),
(28, 1, 'Set 5 pines de Totoro', 100.00, 30, 5, 'totoro.webp', '5 pines de la gran mascota e ídolo de muchos niños... Totoro', 'ShinguShop'),
(29, 1, 'Set 8 pines de anime Jigoku Raku', 290.00, 40, 5, 'jigoku.webp', '8 fabulosos pines del anime tendencia Jigoku Raku', 'ShinguShop'),
(30, 1, 'Juego de Pines esmaltados de cassifah de demonio de fuego', 334.00, 20, 5, 'fuegito.webp', 'Preciosos pines esmaltados del demonio de fuego por Cassifah', 'ShinguShop'),
(31, 1, 'Pin de Edward Elric Fullmetal Alchemist', 34.00, 50, 5, 'edrik.webp', 'Pin del gran alquimista Edward, cómpralo o te hará alquimia', 'ShinguShop'),
(32, 1, 'Set 7 pines de Genshin Impact', 580.00, 50, 4, 'genshin.webp', '7 pines del gran juego Genshin Impact, rapido consigue pines de tus personajes favoritos', 'ShinguShop'),

-- Productos para mantener integridad referencial
(33, 1, 'Pin Colección Vintage', 100.00, 10, 5, 'pin_vintage.webp', 'Pin de colección edición limitada', 'ShinguShop'),
(34, 1, 'Pin Anime Clásico', 120.00, 15, 5, 'pin_clasico.webp', 'Pin de anime clásico para coleccionistas', 'ShinguShop'),
(35, 1, 'Pin Especial Edición', 150.00, 8, 5, 'pin_especial.webp', 'Pin edición especial numerada', 'ShinguShop'),

-- Figuras
(36, 2, 'Caja misteriosa anime friki premium de figuras', 300.00, 30, 5, 'mistery.webp', 'Caja mistoriosa con un surtido de figuras de anime', 'ShinguShop'),
(37, 2, 'Figura De Anime Colección De Spider-Man', 179.00, 50, 5, 'spide.webp', 'Figura de anime coleccionable de nuestro gran vecino y amigo Spider-Man', 'ShinguShop'),
(38, 2, 'Figuras de acción de Spice and Wolf Holo', 463.00, 58, 5, 'spice.webp', 'Impresionante figura de acción de Spice y Wolf Holo', 'ShinguShop'),
(39, 2, 'Figura de acción Anime Bleach GK Kurosaki Ichigo Gong Bohan LED', 1791.00, 40, 5, 'bleachfig.webp', 'Alucinante figura de acción premium de Bleach sobre Ichigo', 'ShinguShop'),
(40, 2, 'Figura de acción de Tomioka Demon Slayer', 430.00, 50, 5, 'tomioka.webp', 'Fascinante figura de acción de Tomioka perteneciente al tan aclamado anime Demon Slayer', 'ShinguShop'),
(41, 2, 'Figura de Kurumi Tokisaki Gong Bohan LED', 1602.00, 60, 5, 'tokisaki.webp', 'Figura preciosa de Kurumi Tokisaki, simplemente bellísima', 'ShinguShop'),
(42, 2, 'Figura de colección de Tanjiro Kamado de Demon Slayer', 430.00, 60, 5, 'tanjiro.webp', 'Figura coleccionable de Tanjiro Kamado protagonista del gran anime Demon Slayer', 'ShinguShop'),

-- Stickers
(43, 3, 'Stickers 100 pzs Anime', 100.00, 50, 5, 'va.webp', '100 increíbles stickers diferentes sobre anime', 'ShinguShop'),
(44, 3, '50 stickers variados anime', 17.00, 40, 5, 'var.webp', '50 gran variados stickers de muchos animes', 'ShinguShop'),
(45, 3, 'Oosaki Nana Toy anime Komatsu Nana stickers', 62.00, 70, 5, 'osaki.webp', 'Stickers del anime Komatsu Nana', 'ShinguShop'),
(46, 3, 'Oshi No Ko stickers anime', 10.00, 100, 5, 'oshi.webp', 'Hermosos stickers del anime Oshi No Ko', 'ShinguShop'),
(47, 3, 'Kakegurui 50 pzs stickers lote', 79.00, 45, 5, 'kake.webp', 'Pack de 50 pzs del gran anime Kakegurui para amantes de este', 'ShinguShop'),
(48, 3, 'Pegatina anime My Dress-Up Darling', 79.00, 150, 5, 'mde.webp', 'Pegatinas hermosas del anime My Dress-Up Darling', 'ShinguShop'),

-- Posters
(49, 4, '20 posters anime', 77.00, 100, 5, 'p1.webp', 'Mix de 20 posters de anime', 'ShinguShop'),
(50, 4, 'Poster anime vintage Kakegurui', 41.00, 120, 5, 'p2.webp', 'Poster de forma vintage papel sobre el gran anime kakegurui', 'ShinguShop'),
(51, 4, 'Poster anime Boku No Hero', 50.00, 80, 5, 'p3.webp', 'Poster fascinante para decorar sobre Boku No Hero', 'ShinguShop'),
(52, 4, 'Poster anime vintage Nezuko Demon Slayer', 100.00, 200, 5, 'p4.webp', 'Poster de forma vintage papel sobre Nezuko la hermana de Tanjiro de Demon Slayer', 'ShinguShop'),
(53, 4, 'Poster anime vintage Rengoku Demon Slayer', 100.00, 150, 5, 'p5.webp', 'Poster de forma vintage papel sobre Rengoku uno de los pilares de Demon Slayer', 'ShinguShop'),
(54, 4, 'Poster anime gigante Demon Slayer', 490.00, 50, 5, 'p6.webp', 'Increíble gran poster de Demon Slayer con un tamaño gigantesco', 'ShinguShop'),

-- Peluches
(55, 5, 'Peluche Makima Chainsaw Man', 3500.00, 100, 5, 'pe1.webp', 'Peluche de Makima anime Chainsaw Man', 'ShinguShop'),
(56, 5, 'Mini peluche almohada Wotakoi Pack X6 Hirotaka', 52.00, 50, 5, 'pe2.webp', 'Mini peluche almohada de Wotakoi Hirotaka', 'ShinguShop'),
(57, 5, 'Mini peluche Bandai Rurouni Kenshin', 665.00, 100, 5, 'pe3.webp', 'Mini peluche precioso de Bandai Rurouni Kenshin', 'ShinguShop'),
(58, 5, 'Peluche gran tamaño Snorlax Pokemon', 341.00, 100, 5, 'pe4.webp', 'Peluche del pokemon Snorlax del tamaño de un adulto', 'ShinguShop'),
(59, 5, 'Peluche Kyle Kenny South Park', 117.00, 200, 5, 'pe5.webp', 'Peluche de Kenny el cual te hará recordarlo cada que lo veas, perfecto para los amantes de South Park', 'ShinguShop'),
(60, 5, 'Peluche Mew Pokemon', 660.00, 30, 5, 'pe6.webp', 'Hermoso peluche del pokemon Mew', 'ShinguShop'),

-- Llaveros
(61, 6, 'Llavero The Legend Of Zelda Breath Of The Wild', 500.00, 200, 5, 'l1.webp', 'Gran llavero de The Legend of Zelda Breath Of The Wild', 'ShinguShop'),
(62, 6, 'Llaveros anime Darling In the Franxx', 43.00, 200, 5, 'l2.webp', 'Llavero acrílico del gran anime Darling In The Franxx', 'ShinguShop'),
(63, 6, 'Llavero anime Inuyasha', 35.00, 100, 5, 'l3.webp', 'Impresionante llavero del legendario anime Inuyasha', 'ShinguShop'),

-- Otros
(64, 7, 'Gorra I Paused My Favorite Anime To Be Here You\'re Welcome', 150.00, 100, 4, 'g1.webp', 'Gorra que dice: Pausé mi anime favorito para estar aquí', 'ShinguShop'),
(65, 7, 'Frazada de BTS', 200.00, 300, 5, 'k1.webp', 'Frazada temática de BTS para fans', 'ShinguShop'),
(66, 7, 'Stray Kids 3rd Album 5 Star', 750.00, 150, 5, 'k2.webp', 'Album 5 Star de edición limitada', 'ShinguShop');

-- TABLA: GALERÍA DE IMÁGENES

DROP TABLE IF EXISTS `img`;
CREATE TABLE `img` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `prod_id` int(11) NOT NULL,
  `path` varchar(255) NOT NULL,
  `alt_text` varchar(255) NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_prod_id` (`prod_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `img` (`id`, `prod_id`, `path`, `alt_text`) VALUES
(20, 27, 'img13.jpeg', 'Pin Violet Evergarden vista 1'),
(21, 27, 'img13.jpeg', 'Pin Violet Evergarden vista 2'),
(22, 27, 'img13.jpeg', 'Pin Violet Evergarden vista 3'),
(23, 27, 'img13.jpeg', 'Pin Violet Evergarden vista 4'),
(24, 27, 'img13.jpeg', 'Pin Violet Evergarden vista 5'),
(25, 28, 'img14.jpeg', 'Set Totoro vista 1'),
(26, 28, 'img14.jpeg', 'Set Totoro vista 2'),
(27, 28, 'img14.jpeg', 'Set Totoro vista 3'),
(28, 28, 'img14.jpeg', 'Set Totoro vista 4'),
(29, 29, 'img15.jpeg', 'Jigoku Raku vista 1'),
(30, 29, 'img15.jpeg', 'Jigoku Raku vista 2'),
(31, 29, 'img15.jpeg', 'Jigoku Raku vista 3'),
(32, 29, 'img15.jpeg', 'Jigoku Raku vista 4'),
(33, 30, 'pic16.jpeg', 'Pines demonio fuego vista 1'),
(34, 30, 'pic16.jpeg', 'Pines demonio fuego vista 2'),
(35, 30, 'pic16.jpeg', 'Pines demonio fuego vista 3'),
(36, 31, 'img17.jpg', 'Edward Elric vista 1'),
(37, 31, 'img17.jpg', 'Edward Elric vista 2'),
(38, 31, 'img17.jpg', 'Edward Elric vista 3'),
(39, 32, 'img18.jpg', 'Genshin Impact vista 1'),
(40, 32, 'img18.jpg', 'Genshin Impact vista 2'),
(41, 32, 'img18.jpg', 'Genshin Impact vista 3'),
(42, 33, 'img19.jpg', 'Pin Vintage vista 1'),
(43, 33, 'img19.jpg', 'Pin Vintage vista 2'),
(44, 33, 'img19.jpg', 'Pin Vintage vista 3'),
(45, 34, 'img20.jpg', 'Pin Clásico vista 1'),
(46, 34, 'img20.jpg', 'Pin Clásico vista 2'),
(47, 34, 'img20.jpg', 'Pin Clásico vista 3'),
(48, 35, 'img21.jpg', 'Pin Especial vista 1'),
(49, 35, 'img21.jpg', 'Pin Especial vista 2'),
(50, 35, 'img21.jpg', 'Pin Especial vista 3'),
(51, 36, 'img25.jpg', 'Caja misteriosa vista 1'),
(52, 36, 'img25.jpg', 'Caja misteriosa vista 2'),
(53, 36, 'img25.jpg', 'Caja misteriosa vista 3'),
(54, 37, 'img26.jpg', 'Spider-Man vista 1'),
(55, 37, 'img26.jpg', 'Spider-Man vista 2'),
(56, 38, 'img27.jpg', 'Spice and Wolf vista 1'),
(57, 38, 'img27.jpg', 'Spice and Wolf vista 2'),
(58, 39, 'img28.jpg', 'Bleach Ichigo vista 1'),
(59, 39, 'img28.jpg', 'Bleach Ichigo vista 2'),
(60, 39, 'img28.jpg', 'Bleach Ichigo vista 3'),
(61, 40, 'img32.jpg', 'Tomioka vista 1'),
(62, 40, 'img32.jpg', 'Tomioka vista 2'),
(63, 41, 'img29.jpg', 'Kurumi Tokisaki vista 1'),
(64, 41, 'img29.jpg', 'Kurumi Tokisaki vista 2'),
(65, 42, 'img33.jpg', 'Tanjiro vista 1'),
(66, 42, 'img33.jpg', 'Tanjiro vista 2'),
(67, 43, 'img82.jpg', 'Stickers anime vista 1'),
(68, 43, 'img82.jpg', 'Stickers anime vista 2'),
(69, 43, 'img82.jpg', 'Stickers anime vista 3'),
(70, 43, 'img82.jpg', 'Stickers anime vista 4'),
(71, 44, 'img84.jpg', 'Stickers variados vista 1'),
(72, 44, 'img84.jpg', 'Stickers variados vista 2'),
(73, 45, 'img83.jpg', 'Nana stickers vista 1'),
(74, 45, 'img83.jpg', 'Nana stickers vista 2'),
(75, 46, 'img85.jpg', 'Oshi No Ko vista 1'),
(76, 46, 'img85.jpg', 'Oshi No Ko vista 2'),
(77, 47, 'img86.jpg', 'Kakegurui vista 1'),
(78, 47, 'img86.jpg', 'Kakegurui vista 2'),
(79, 48, 'img89.jpg', 'My Dress-Up vista 1'),
(80, 48, 'img89.jpg', 'My Dress-Up vista 2'),
(81, 49, 'img36.jpg', 'Posters anime vista 1'),
(82, 49, 'img36.jpg', 'Posters anime vista 2'),
(83, 50, 'img37.jpg', 'Kakegurui poster vista 1'),
(84, 50, 'img37.jpg', 'Kakegurui poster vista 2'),
(85, 51, 'img38.jpg', 'Boku No Hero vista 1'),
(86, 51, 'img38.jpg', 'Boku No Hero vista 2'),
(87, 52, 'img45.jpg', 'Nezuko poster vista 1'),
(88, 52, 'img45.jpg', 'Nezuko poster vista 2'),
(89, 53, 'img46.jpg', 'Rengoku poster vista 1'),
(90, 53, 'img46.jpg', 'Rengoku poster vista 2'),
(91, 54, 'img48.jpg', 'Poster gigante vista 1'),
(92, 54, 'img48.jpg', 'Poster gigante vista 2'),
(93, 55, 'img60.jpg', 'Peluche Makima vista 1'),
(94, 55, 'img60.jpg', 'Peluche Makima vista 2'),
(95, 55, 'img60.jpg', 'Peluche Makima vista 3'),
(96, 56, 'img62.jpg', 'Wotakoi peluche vista 1'),
(97, 56, 'img62.jpg', 'Wotakoi peluche vista 2'),
(98, 57, 'img65.jpg', 'Kenshin peluche vista 1'),
(99, 57, 'img65.jpg', 'Kenshin peluche vista 2'),
(100, 58, 'img55.jpg', 'Snorlax vista 1'),
(101, 58, 'img55.jpg', 'Snorlax vista 2'),
(102, 59, 'img54.jpg', 'Kenny vista 1'),
(103, 59, 'img54.jpg', 'Kenny vista 2'),
(104, 60, 'img56.jpg', 'Mew vista 1'),
(105, 60, 'img56.jpg', 'Mew vista 2'),
(106, 61, 'img74.jpg', 'Zelda llavero vista 1'),
(107, 61, 'img74.jpg', 'Zelda llavero vista 2'),
(108, 62, 'img76.jpg', 'Darling Franxx vista 1'),
(109, 62, 'img76.jpg', 'Darling Franxx vista 2'),
(110, 63, 'img75.jpg', 'Inuyasha vista 1'),
(111, 63, 'img75.jpg', 'Inuyasha vista 2'),
(112, 64, 'img70.jpg', 'Gorra anime vista 1'),
(113, 64, 'img70.jpg', 'Gorra anime vista 2'),
(114, 65, 'img67.jpg', 'Frazada BTS vista 1'),
(115, 66, 'img71.jpg', 'Album Stray Kids vista 1'),
(116, 66, 'img71.jpg', 'Album Stray Kids vista 2');

-- TABLA: ÓRDENES/PEDIDOS

DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `postcode` varchar(20) NOT NULL,
  `city` varchar(100) NOT NULL,
  `province` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('Not Paid','Pending','Processing','Shipped','Completed','Cancelled') NOT NULL DEFAULT 'Not Paid',
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_timestamp` (`timestamp`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Datos de ejemplo para órdenes
INSERT INTO `orders` (`id`, `name`, `country`, `address`, `postcode`, `city`, `province`, `phone`, `email`, `total`, `timestamp`, `status`) VALUES
(19, 'Dinu N', 'Sri Lanka', '123, Test Street', '789', 'Colombo', 'Western', '1234568789', 'test@example.com', 3750.00, '2021-08-30 09:54:53', 'Completed'),
(26, 'Dinuka N', 'Sri Lanka', 'Test Address', '45678', 'Colombo', 'Western', '123456789', 'dinuka@test.com', 1000.00, '2021-08-30 14:06:35', 'Completed'),
(27, 'Thavi Amanda', 'Sri Lanka', 'No:1/21,Flower road,Galle', '11780', 'Koggala', 'Southern Province', '0764569008', 'thavi@test.com', 5000.00, '2021-09-10 19:12:36', 'Completed'),
(28, 'Keshi Anjala', 'Sri Lanka', '1/21,flower Avenue,colombo', '11690', 'Malabe', 'Western Province', '0764584567', 'keshi@test.com', 9000.00, '2021-09-14 07:24:48', 'Pending'),
(32, 'Usuario Demo', 'México', 'Calle Principal 123', '87089', 'Ciudad Victoria', 'Tamaulipas', '8341234567', 'demo@shingushop.com', 2200.00, '2021-09-20 09:24:43', 'Pending');

-- TABLA: ARTÍCULOS DE ÓRDENES

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `o_id` int(11) NOT NULL,
  `p_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order` (`o_id`),
  KEY `idx_product` (`p_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Datos de ejemplo para items de órdenes
INSERT INTO `order_items` (`id`, `o_id`, `p_id`, `qty`, `unit_price`, `total`) VALUES
(20, 27, 28, 2, 100.00, 200.00),
(21, 28, 30, 3, 334.00, 1002.00),
(22, 32, 27, 1, 20.00, 20.00);

-- TABLA: USUARIOS

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL UNIQUE,
  `psw` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `country` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `postcode` varchar(10) NOT NULL,
  `city` varchar(100) NOT NULL,
  `province` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `last_login` timestamp NULL,
  `active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_email` (`email`),
  KEY `idx_active` (`active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Usuario de ejemplo
INSERT INTO `users` (`id`, `email`, `psw`, `name`, `country`, `address`, `postcode`, `city`, `province`, `phone`) VALUES
(30, 'demo@shingushop.com', 'db05de59771a26df6a2f1cab79027dcb', 'Usuario Demo', 'México', 'Calle Principal 123', '87089', 'Ciudad Victoria', 'Tamaulipas', '8341234567');

-- TABLA: CONTACTO

DROP TABLE IF EXISTS `contact`;
CREATE TABLE `contact` (
  `cont_id` int(11) NOT NULL AUTO_INCREMENT,
  `cont_name` varchar(100) NOT NULL,
  `cont_email` varchar(100) NOT NULL,
  `cont_sub` varchar(200) NOT NULL,
  `cont_msg` varchar(500) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `status` enum('new','read','replied','closed') DEFAULT 'new',
  PRIMARY KEY (`cont_id`),
  KEY `idx_status` (`status`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Datos de ejemplo para contacto
INSERT INTO `contact` (`cont_id`, `cont_name`, `cont_email`, `cont_sub`, `cont_msg`) VALUES
(1, 'Cliente Ejemplo', 'cliente@example.com', 'Consulta sobre productos', 'Me interesa conocer más sobre sus productos de anime'),
(2, 'Usuario Test', 'test@example.com', 'Pregunta sobre envíos', 'Quisiera saber sobre los tiempos de envío'),
(3, 'Comprador Frecuente', 'comprador@example.com', 'Sugerencia de productos', 'Me gustaría ver más productos de Demon Slayer');

-- TABLA: FEEDBACK/COMENTARIOS

DROP TABLE IF EXISTS `feedback`;
CREATE TABLE `feedback` (
  `feed_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_name` varchar(100) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `user_email` varchar(150) NOT NULL,
  `feed_msg` varchar(500) NOT NULL,
  `rating` int(1) DEFAULT 5 CHECK (rating >= 1 AND rating <= 5),
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  PRIMARY KEY (`feed_id`),
  KEY `idx_order` (`order_id`),
  KEY `idx_rating` (`rating`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Datos de ejemplo para feedback
INSERT INTO `feedback` (`feed_id`, `user_name`, `order_id`, `user_email`, `feed_msg`, `rating`) VALUES
(1, 'Usuario Satisfecho', NULL, 'satisfecho@example.com', 'Excelente colección de productos anime, muy buena calidad', 5),
(2, 'Dinuka N', 26, 'dinuka@test.com', 'Productos llegaron en perfecto estado, muy recomendable', 5),
(3, 'Cliente Feliz', 19, 'test@example.com', 'Gran variedad de productos y excelente atención al cliente', 4);

-- TABLA: EMPLEADOS

DROP TABLE IF EXISTS `employee`;
CREATE TABLE `employee` (
  `emp_id` int(11) NOT NULL AUTO_INCREMENT,
  `emp_fname` varchar(50) NOT NULL,
  `emp_lname` varchar(50) NOT NULL,
  `emp_bday` date NOT NULL,
  `emp_gender` enum('Male','Female','Other') NOT NULL,
  `emp_address` varchar(200) NOT NULL,
  `emp_phone` varchar(15) NOT NULL,
  `emp_email` varchar(100) NOT NULL UNIQUE,
  `emp_type` varchar(100) NOT NULL,
  `salary` decimal(10,2) DEFAULT NULL,
  `hire_date` date DEFAULT (CURDATE()),
  `active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`emp_id`),
  KEY `idx_email` (`emp_email`),
  KEY `idx_type` (`emp_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Datos de ejemplo para empleados
INSERT INTO `employee` (`emp_id`, `emp_fname`, `emp_lname`, `emp_bday`, `emp_gender`, `emp_address`, `emp_phone`, `emp_email`, `emp_type`) VALUES
(1, 'Ana', 'García', '1990-05-15', 'Female', 'Av. Principal 123, Ciudad', '555-0001', 'ana.garcia@shingushop.com', 'Gerente de Ventas'),
(2, 'Carlos', 'López', '1988-03-22', 'Male', 'Calle Secundaria 456, Ciudad', '555-0002', 'carlos.lopez@shingushop.com', 'Especialista en Productos'),
(3, 'María', 'Rodríguez', '1992-11-08', 'Female', 'Colonia Centro 789, Ciudad', '555-0003', 'maria.rodriguez@shingushop.com', 'Atención al Cliente'),
(4, 'Luis', 'Martínez', '1985-07-30', 'Male', 'Zona Norte 321, Ciudad', '555-0004', 'luis.martinez@shingushop.com', 'Encargado de Inventario');

-- TABLA: PROVEEDORES

DROP TABLE IF EXISTS `vendor`;
CREATE TABLE `vendor` (
  `ven_id` int(11) NOT NULL AUTO_INCREMENT,
  `ven_fname` varchar(50) NOT NULL,
  `ven_lname` varchar(50) NOT NULL,
  `ven_email` varchar(150) NOT NULL UNIQUE,
  `ven_phone` varchar(15) NOT NULL,
  `ven_company` varchar(200) NOT NULL,
  `ven_type` varchar(200) NOT NULL,
  `item_details` varchar(500) NOT NULL,
  `item_color` varchar(100) NOT NULL,
  `item_size` varchar(50) NOT NULL,
  `item_qty` int(20) NOT NULL,
  `item_price` decimal(10,2) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`ven_id`),
  KEY `idx_email` (`ven_email`),
  KEY `idx_company` (`ven_company`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Datos de ejemplo para proveedores
INSERT INTO `vendor` (`ven_id`, `ven_fname`, `ven_lname`, `ven_email`, `ven_phone`, `ven_company`, `ven_type`, `item_details`, `item_color`, `item_size`, `item_qty`, `item_price`) VALUES
(1, 'Akira', 'Tanaka', 'akira@animesupply.jp', '81-3-1234-5678', 'Anime Supply Co.', 'Figuras de Acción', 'Figuras premium de anime japonés', 'Varios', 'Estándar', 100, 25.50),
(2, 'Elena', 'Kozlov', 'elena@kawaiistuff.ru', '7-495-123-4567', 'Kawaii Stuff Ltd.', 'Peluches y Accesorios', 'Peluches oficiales licenciados', 'Rosa, Azul, Blanco', 'Mediano', 50, 15.75);

-- CONFIGURACIÓN DE CLAVES FORÁNEAS

-- Agregar restricciones de integridad referencial
ALTER TABLE products
ADD CONSTRAINT fk_products_category
FOREIGN KEY (category) REFERENCES categories(id)
ON DELETE RESTRICT ON UPDATE CASCADE;

ALTER TABLE img
ADD CONSTRAINT fk_img_product
FOREIGN KEY (prod_id) REFERENCES products(id)
ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE order_items
ADD CONSTRAINT fk_order_items_order
FOREIGN KEY (o_id) REFERENCES orders(id)
ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE order_items
ADD CONSTRAINT fk_order_items_product
FOREIGN KEY (p_id) REFERENCES products(id)
ON DELETE RESTRICT ON UPDATE CASCADE;

ALTER TABLE feedback
ADD CONSTRAINT fk_feedback_order
FOREIGN KEY (order_id) REFERENCES orders(id)
ON DELETE SET NULL ON UPDATE CASCADE;

-- VISTAS PARA CONSULTAS

-- Vista de productos con información de categoría
CREATE OR REPLACE VIEW v_products_full AS
SELECT 
    p.id,
    p.name,
    p.price,
    p.qty,
    p.rank,
    p.img,
    p.description,
    p.shipping,
    p.active,
    c.name as category_name,
    c.description as category_description
FROM products p
INNER JOIN categories c ON p.category = c.id
WHERE p.active = 1;

-- Vista de órdenes con detalles completos
CREATE OR REPLACE VIEW v_orders_summary AS
SELECT 
    o.id,
    o.name,
    o.email,
    o.total,
    o.status,
    o.timestamp,
    COUNT(oi.id) as items_count,
    SUM(oi.qty) as total_items
FROM orders o
LEFT JOIN order_items oi ON o.id = oi.o_id
GROUP BY o.id;

-- Vista de productos más vendidos
CREATE OR REPLACE VIEW v_top_products AS
SELECT 
    p.id,
    p.name,
    p.price,
    SUM(oi.qty) as total_sold,
    SUM(oi.total) as total_revenue
FROM products p
INNER JOIN order_items oi ON p.id = oi.p_id
INNER JOIN orders o ON oi.o_id = o.id
WHERE o.status IN ('Completed', 'Shipped')
GROUP BY p.id
ORDER BY total_sold DESC;

-- PROCEDIMIENTOS ALMACENADOS

DELIMITER $$
-- Procedimiento para actualizar stock después de una venta
CREATE PROCEDURE UpdateProductStock(
    IN product_id INT,
    IN quantity_sold INT
)
BEGIN
    DECLARE current_stock INT;
    
    SELECT qty INTO current_stock 
   FROM products 
    WHERE id = product_id;
    
    IF current_stock >= quantity_sold THEN
        UPDATE products 
        SET qty = qty - quantity_sold 
        WHERE id = product_id;
    ELSE
        SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'Stock insuficiente para completar la venta';
    END IF;
END//
DELIMITER ;

DELIMITER $$
-- Función para calcular total de una orden
CREATE FUNCTION CalculateOrderTotal(order_id INT)
RETURNS DECIMAL(10,2)
READS SQL DATA
DETERMINISTIC
BEGIN
    DECLARE total_amount DECIMAL(10,2);
    
    SELECT SUM(total) INTO total_amount
    FROM order_items
    WHERE o_id = order_id;
    
    RETURN IFNULL(total_amount, 0.00);
END//

DELIMITER ;

-- TRIGGERS PARA AUDITORÍA

DELIMITER $$
-- Trigger para actualizar timestamp en productos
CREATE TRIGGER tr_products_update 
BEFORE UPDATE ON products
FOR EACH ROW
SET NEW.updated_at = CURRENT_TIMESTAMP;

-- Trigger para validar stock negativo
CREATE TRIGGER tr_products_stock_check 
BEFORE UPDATE ON products
FOR EACH ROW
BEGIN
    IF NEW.qty < 0 THEN
        SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'El stock no puede ser negativo';
    END IF;
END;
DELIMITER ;

-- ÍNDICES ADICIONALES PARA OPTIMIZACIÓN

-- Índices compuestos para consultas frecuentes
CREATE INDEX idx_products_category_active ON products(category, active);
CREATE INDEX idx_products_price_category ON products(price, category);
CREATE INDEX idx_orders_status_date ON orders(status, timestamp);
CREATE INDEX idx_order_items_order_product ON order_items(o_id, p_id);

-- Índice de texto completo para búsquedas
CREATE FULLTEXT INDEX idx_products_search ON products(name, description);

-- DATOS INICIALES Y CONFIGURACIÓN

-- Insertar configuraciones del sistema
CREATE TABLE IF NOT EXISTS `system_config` (
  `config_key` varchar(100) NOT NULL PRIMARY KEY,
  `config_value` text NOT NULL,
  `description` varchar(255) NULL,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `system_config` (`config_key`, `config_value`, `description`) VALUES
('site_name', 'ShinguShop', 'Nombre del sitio web'),
('site_email', 'info@shingushop.com', 'Email principal del sitio'),
('currency', 'MXN', 'Moneda por defecto'),
('tax_rate', '16.00', 'Tasa de impuesto en porcentaje'),
('shipping_cost', '50.00', 'Costo de envío estándar'),
('min_order_free_shipping', '1000.00', 'Monto mínimo para envío gratis');

-- Reactivar verificaciones de claves foráneas
SET FOREIGN_KEY_CHECKS = 1;

-- Confirmar transacción
COMMIT;

-- Restaurar configuraciones
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
