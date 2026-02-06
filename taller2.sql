-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         8.0.44 - MySQL Community Server - GPL
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.14.0.7165
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Volcando datos para la tabla tallerreparaciones.addresses: ~4 rows (aproximadamente)
INSERT INTO `addresses` (`id`, `addressable_type`, `addressable_id`, `address`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES
	(1, 'App\\Models\\Supplier', 1, 'Comercial Chiriguano Pasillo 2 Local 255', -17.79054286, -63.20612650, '2026-01-08 17:06:52', '2026-01-08 17:06:52'),
	(2, 'App\\Models\\Supplier', 2, 'Comercial Chiriguano Pasillo 4 Local 437', -17.79048327, -63.20613324, '2026-01-08 17:08:39', '2026-01-08 17:08:39'),
	(3, 'App\\Models\\Supplier', 4, 'Comercial Chiriguano Pasillo 3 Local 330', -17.79055129, -63.20573473, '2026-01-09 21:23:52', '2026-01-09 21:23:52'),
	(4, 'App\\Models\\Supplier', 5, 'Centro Comercial La Ramada  N° 364', -17.79471789, -63.18836799, '2026-01-10 14:52:58', '2026-01-10 14:53:54');

-- Volcando datos para la tabla tallerreparaciones.customers: ~13 rows (aproximadamente)
INSERT INTO `customers` (`id`, `fullname`, `birth_date`, `gender`, `phone_number`, `email`, `deleted_at`, `created_at`, `updated_at`) VALUES
	(1, 'Deymar Virgo Peñaranda', NULL, 'Masculino', '73428297', NULL, NULL, '2026-01-08 17:10:38', '2026-01-08 17:10:38'),
	(2, 'Isaias Ajnota Ajnota', NULL, 'Masculino', '70404484', NULL, NULL, '2026-01-08 17:11:09', '2026-01-08 17:11:09'),
	(3, 'Diego Madrid Flores', NULL, 'Masculino', '76051644', NULL, NULL, '2026-01-08 17:11:35', '2026-01-08 17:11:35'),
	(4, 'Jesus Banegas Seas', NULL, 'Masculino', '61340939', NULL, NULL, '2026-01-08 17:12:21', '2026-01-08 17:12:21'),
	(5, 'Erick Cabrera', NULL, 'Masculino', '78474175', NULL, NULL, '2026-01-08 17:20:13', '2026-01-08 17:20:13'),
	(6, 'Alfredo Salles Leigue', NULL, 'Masculino', '0', NULL, NULL, '2026-01-08 17:40:05', '2026-01-08 17:40:05'),
	(7, 'Yamil Lujan', NULL, 'Masculino', '70929355', NULL, NULL, '2026-01-08 18:19:43', '2026-01-08 18:19:43'),
	(8, 'Daniel Cruz', NULL, 'Masculino', '63388081', NULL, NULL, '2026-01-08 21:12:43', '2026-01-08 21:12:43'),
	(9, 'Alberto Vasquez Flores', NULL, 'Masculino', '78090523', NULL, NULL, '2026-01-09 19:29:33', '2026-01-09 19:29:33'),
	(10, 'Sebastian Torres', NULL, 'Masculino', '69207720', NULL, NULL, '2026-01-09 21:02:20', '2026-01-09 21:02:20'),
	(11, 'Miguel Pillco Rodriguez', NULL, 'Masculino', '76485182', NULL, NULL, '2026-01-09 21:08:28', '2026-01-09 22:27:35'),
	(12, 'Sonia Chavez Baldivieso', NULL, 'Femenino', '75000048', NULL, NULL, '2026-01-10 14:43:25', '2026-01-10 14:43:25'),
	(13, 'Eventual', NULL, 'Otro', '00000000', NULL, NULL, '2026-01-10 15:00:30', '2026-01-10 15:00:30');

-- Volcando datos para la tabla tallerreparaciones.device_types: ~8 rows (aproximadamente)
INSERT INTO `device_types` (`id`, `device_type`, `created_at`, `updated_at`, `suggested_features`) VALUES
	(1, 'Celular', '2026-01-08 16:38:03', '2026-01-08 16:38:03', '["Almacenamiento", "Memoria RAM", "Batería", "IMEI"]'),
	(2, 'Laptop', '2026-01-08 16:38:03', '2026-01-08 16:38:03', '["Procesador", "Memoria RAM", "Disco Duro", "Tarjeta Gráfica"]'),
	(3, 'PC Escritorio', '2026-01-08 16:38:03', '2026-01-08 16:38:03', '["Procesador", "Placa Madre", "RAM", "Fuente", "GPU"]'),
	(4, 'Tablet', '2026-01-08 16:38:03', '2026-01-08 16:38:03', '["Almacenamiento", "Pantalla"]'),
	(5, 'Consola', '2026-01-08 16:38:03', '2026-01-08 16:38:03', '["Almacenamiento", "Edición"]'),
	(6, 'Impresora', '2026-01-08 16:38:03', '2026-01-08 16:38:03', '["Tipo (Tinta/Láser)", "Conectividad"]'),
	(7, 'Mando', '2026-01-08 16:38:03', '2026-01-08 16:38:03', '[]'),
	(8, 'Parlante', '2026-01-08 16:38:03', '2026-01-08 16:38:03', '[]');

-- Volcando datos para la tabla tallerreparaciones.devices: ~11 rows (aproximadamente)
INSERT INTO `devices` (`id`, `device_detail`, `specifications`, `serial_number`, `model_id`, `customer_id`, `device_type_id`, `created_at`, `updated_at`) VALUES
	(1, 'Color negro', NULL, 'MP264657', 9, 1, 2, '2026-01-08 17:14:30', '2026-01-08 17:14:30'),
	(2, 'Color negro, con suciedad y descuidada', NULL, 'S27K024095', 10, 2, 6, '2026-01-08 17:15:58', '2026-01-08 17:15:58'),
	(3, 'Color gris, stickers pegados', NULL, '5CD107PTXS', 11, 4, 2, '2026-01-08 17:19:11', '2026-01-08 17:19:11'),
	(4, 'Color gris, bisagras en mal estado', NULL, NULL, 12, 5, 2, '2026-01-08 17:27:47', '2026-01-08 17:27:47'),
	(5, 'Color negro', NULL, 'VGQK101459', 13, 7, 6, '2026-01-08 18:20:36', '2026-01-08 18:20:36'),
	(6, 'Color negro', NULL, 'X4DB120897', 14, 3, 6, '2026-01-08 18:24:47', '2026-01-08 18:24:47'),
	(7, 'Color gris, la bateria no funciona, ssd con 18000 horas de uso', NULL, 'C02GFNM9DJWT', 15, 8, 2, '2026-01-08 21:15:33', '2026-01-08 21:15:33'),
	(8, 'Color negro', NULL, NULL, 16, 9, 3, '2026-01-09 19:32:20', '2026-01-09 19:32:20'),
	(9, 'Color Gris', NULL, '1H84421R66', 17, 10, 2, '2026-01-09 21:04:02', '2026-01-09 21:04:02'),
	(10, 'Color rojo', NULL, 'CND0399LBX', 18, 11, 2, '2026-01-09 21:11:31', '2026-01-09 21:11:31'),
	(11, 'Color negro, Contraseña (******)', NULL, 'T3NRKW002578138', 19, 12, 2, '2026-01-10 14:46:45', '2026-01-10 14:46:45');

-- Volcando datos para la tabla tallerreparaciones.employees: ~2 rows (aproximadamente)
INSERT INTO `employees` (`id`, `name`, `last_name`, `gender`, `phone_number`, `email`, `role`, `username`, `password`, `deleted_at`, `created_at`, `updated_at`) VALUES
	(1, 'Joel', 'Miranda Dominguez', 'Masculino', '71322441', 'joelmiranda006@gmail.com', 'administrador', 'JoelMD', '$2y$12$gaLbrLTM9HdD7AOEbBZmXuL6Zv3yOLQgGRTlDy1VBdh172i7yzsbu', NULL, '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(2, 'Jorge', 'Miranda Dominguez', 'Masculino', '70499050', 'jorgitomiranda017@gmail.com', 'administrador', 'Jorge Miranda', '$2y$12$cT66o1SnKIVbkr4mqPO1YuusHkiFWnnVa45ac6zNJtPIqUdOJ8yra', NULL, '2026-01-08 16:57:18', '2026-01-08 17:04:20');

-- Volcando datos para la tabla tallerreparaciones.manufacturers: ~8 rows (aproximadamente)
INSERT INTO `manufacturers` (`id`, `manufacturer`, `created_at`, `updated_at`) VALUES
	(1, 'Apple', '2026-01-08 16:38:03', '2026-01-08 16:38:03'),
	(2, 'Samsung', '2026-01-08 16:38:03', '2026-01-08 16:38:03'),
	(3, 'Dell', '2026-01-08 16:38:03', '2026-01-08 16:38:03'),
	(4, 'HP', '2026-01-08 16:38:03', '2026-01-08 16:38:03'),
	(5, 'Lenovo', '2026-01-08 16:38:03', '2026-01-08 16:38:03'),
	(6, 'Xiaomi', '2026-01-08 16:38:03', '2026-01-08 16:38:03'),
	(7, 'Epson', '2026-01-08 17:15:58', '2026-01-08 17:15:58'),
	(8, 'Asus', '2026-01-09 19:32:20', '2026-01-09 19:32:20');


-- Volcando datos para la tabla tallerreparaciones.models: ~19 rows (aproximadamente)
INSERT INTO `models` (`id`, `manufacturer_id`, `model`, `created_at`, `updated_at`) VALUES
	(1, 1, 'iPhone 13', '2026-01-08 16:38:03', '2026-01-08 16:38:03'),
	(2, 1, 'iPhone 14 Pro', '2026-01-08 16:38:03', '2026-01-08 16:38:03'),
	(3, 1, 'MacBook Air M1', '2026-01-08 16:38:03', '2026-01-08 16:38:03'),
	(4, 2, 'Galaxy S23', '2026-01-08 16:38:03', '2026-01-08 16:38:03'),
	(5, 2, 'Galaxy A54', '2026-01-08 16:38:03', '2026-01-08 16:38:03'),
	(6, 2, 'Galaxy A55', '2026-01-08 16:38:03', '2026-01-08 16:38:03'),
	(7, 6, 'Redmi Note 12', '2026-01-08 16:38:03', '2026-01-08 16:38:03'),
	(8, 3, 'Inspiron 15', '2026-01-08 16:38:03', '2026-01-08 16:38:03'),
	(9, 5, 'Ideapad Gaming 3 15IHU6', '2026-01-08 17:14:30', '2026-01-08 17:14:30'),
	(10, 7, 'L210', '2026-01-08 17:15:58', '2026-01-08 17:15:58'),
	(11, 4, '14s-dq2011ns', '2026-01-08 17:19:11', '2026-01-08 17:19:11'),
	(12, 5, 'Ideapad 1 15AMN7', '2026-01-08 17:27:47', '2026-01-08 17:27:47'),
	(13, 7, 'L220', '2026-01-08 18:20:36', '2026-01-08 18:20:36'),
	(14, 7, 'L4150', '2026-01-08 18:24:47', '2026-01-08 18:24:47'),
	(15, 1, 'Macbook Air 2011 A1369', '2026-01-08 21:15:33', '2026-01-08 21:15:33'),
	(16, 8, 'B450 Ryzen 5 5600', '2026-01-09 19:32:20', '2026-01-09 19:32:20'),
	(17, 4, '15-fd0004la', '2026-01-09 21:04:02', '2026-01-09 21:04:02'),
	(18, 4, '15-da1034la', '2026-01-09 21:11:31', '2026-01-09 21:11:31'),
	(19, 8, 'ROG Strix G18 G815LW 325', '2026-01-10 14:46:45', '2026-01-10 14:46:45');

-- Volcando datos para la tabla tallerreparaciones.product_brands: ~24 rows (aproximadamente)
INSERT INTO `product_brands` (`id`, `brand`, `created_at`, `updated_at`) VALUES
	(1, 'Sin Marca', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(2, 'Crucial', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(3, 'Hiksemi', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(4, 'Kingston', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(5, 'Corsair', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(6, 'Western Digital', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(7, 'Samsung', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(8, 'LG', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(9, 'Forza', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(10, 'Apollo', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(11, 'Epson', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(12, 'Asus', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(13, 'Biostar', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(14, 'Intel', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(15, 'AMD', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(16, 'Seagate', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(17, 'HP', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(18, 'Lenovo', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(19, 'Xiaomi', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(20, 'Dell', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(21, 'Acer', '2026-01-08 17:45:51', '2026-01-08 17:45:51'),
	(22, 'Microsoft', '2026-01-09 21:01:23', '2026-01-09 21:01:23'),
	(23, 'Msi', '2026-01-09 21:42:30', '2026-01-09 21:42:30'),
	(24, 'H&L', '2026-01-10 14:59:33', '2026-01-10 14:59:33');

-- Volcando datos para la tabla tallerreparaciones.product_items: ~0 rows (aproximadamente)

-- Volcando datos para la tabla tallerreparaciones.product_types: ~23 rows (aproximadamente)
INSERT INTO `product_types` (`id`, `product_type`, `created_at`, `updated_at`) VALUES
	(1, 'Disco Duro', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(2, 'SSD', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(3, 'Laptop', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(4, 'Memoria Ram', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(5, 'Fuente de Poder', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(6, 'Placa Madre', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(7, 'Monitor', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(8, 'Estabilizador', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(9, 'Pantalla', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(10, 'Bateria', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(11, 'Teclado', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(12, 'Mouse', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(13, 'Combo', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(14, 'Cable', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(15, 'Audifono', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(16, 'Receptor', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(17, 'Cargador', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(18, 'Tinta', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(19, 'Ventilador', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(20, 'Parlante', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(21, 'Impresora', '2026-01-08 16:38:02', '2026-01-08 16:38:02'),
	(22, 'Licencia', '2026-01-09 21:01:23', '2026-01-09 21:01:23'),
	(23, 'Vidrio Templado', '2026-01-10 14:59:33', '2026-01-10 14:59:33');

-- Volcando datos para la tabla tallerreparaciones.products: ~7 rows (aproximadamente)
INSERT INTO `products` (`id`, `name`, `code`, `sale_price`, `cost`, `quantity`, `product_brands_id`, `product_types_id`, `created_at`, `updated_at`) VALUES
	(1, 'Cargar para Laptop Acer 65W', 'GEN-1767894351', 120.00, 70.00, 1, 21, 17, '2026-01-08 17:45:51', '2026-01-08 17:45:51'),
	(2, 'Bateria HT03XL Original', 'GEN-1767894404', 550.00, 420.00, 0, 17, 10, '2026-01-08 17:46:44', '2026-01-08 18:13:00'),
	(3, 'RAM para laptop DDR4 8GB 3200MHz', 'P83200SODIM', 350.00, 185.00, 0, 2, 4, '2026-01-08 17:51:09', '2026-01-08 18:13:00'),
	(4, 'RAM para Laptop DDR4 16GB 3200MHz', 'GEN-1767895747', 800.00, 330.00, 1, 2, 4, '2026-01-08 18:09:07', '2026-01-08 18:09:22'),
	(5, 'Licencia Original Office 2021', 'GEN-1767992483', 180.00, 39.00, 0, 22, 22, '2026-01-09 21:01:23', '2026-01-09 21:05:54'),
	(6, 'SSD MSI 480GB', 'GEN-1767994950', 600.00, 490.00, 4, 23, 2, '2026-01-09 21:42:30', '2026-01-09 21:45:48'),
	(7, 'Vidrio Templado para Celular', 'GEN-1768057173', 30.00, 9.00, 69, 24, 23, '2026-01-10 14:59:33', '2026-01-10 15:00:58');

-- Volcando datos para la tabla tallerreparaciones.purchase_details: ~7 rows (aproximadamente)
INSERT INTO `purchase_details` (`id`, `quantity`, `unit_cost`, `total_cost`, `purchase_id`, `product_id`, `created_at`, `updated_at`) VALUES
	(1, 1, 70.00, 70.00, 1, 2, '2026-01-08 17:46:58', '2026-01-08 17:46:58'),
	(2, 1, 420.00, 420.00, 1, 2, '2026-01-08 17:46:58', '2026-01-08 17:46:58'),
	(3, 1, 185.00, 185.00, 2, 3, '2026-01-08 18:09:22', '2026-01-08 18:09:22'),
	(4, 1, 330.00, 330.00, 2, 4, '2026-01-08 18:09:22', '2026-01-08 18:09:22'),
	(5, 1, 39.00, 39.00, 3, 5, '2026-01-09 21:01:32', '2026-01-09 21:01:32'),
	(6, 5, 490.00, 2450.00, 4, 6, '2026-01-09 21:42:41', '2026-01-09 21:42:41'),
	(7, 70, 9.00, 630.00, 5, 7, '2026-01-10 14:59:59', '2026-01-10 14:59:59');

-- Volcando datos para la tabla tallerreparaciones.purchases: ~5 rows (aproximadamente)
INSERT INTO `purchases` (`id`, `purchase_date`, `invoice_number`, `total_amount`, `payment_method`, `purchase_status`, `supplier_id`, `employee_id`, `created_at`, `updated_at`) VALUES
	(1, '2026-01-05 13:44:00', '000179', 490.00, 'QR', 'completed', 1, 1, '2026-01-08 17:46:58', '2026-01-08 17:46:58'),
	(2, '2025-02-15 18:48:00', '131', 515.00, 'Efectivo', 'completed', 2, 1, '2026-01-08 18:09:22', '2026-01-08 18:09:22'),
	(3, '2026-01-09 10:11:00', NULL, 39.00, 'QR', 'completed', 3, 1, '2026-01-09 21:01:32', '2026-01-09 21:01:32'),
	(4, '2025-12-11 17:24:00', NULL, 2450.00, 'Efectivo', 'completed', 4, 1, '2026-01-09 21:42:41', '2026-01-09 21:42:41'),
	(5, '2024-09-16 18:58:00', NULL, 630.00, 'Efectivo', 'completed', 5, 1, '2026-01-10 14:59:59', '2026-01-10 14:59:59');

-- Volcando datos para la tabla tallerreparaciones.repair_details: ~15 rows (aproximadamente)
INSERT INTO `repair_details` (`id`, `repair_id`, `detail`,`cost`, `price`, `created_at`, `updated_at`) VALUES
	(1, 1, 'Instalación de Sistema Operativo Windows 10',0, 100.00, '2026-01-08 17:30:45', '2026-01-08 17:30:45'),
	(2, 1, 'Instalación de Programas Autocad 2024, Civil 3D 2024, Filmora, Photoshop, Illustrator',0, 100.00, '2026-01-08 17:30:45', '2026-01-08 17:30:45'),
	(3, 2, 'Mantenimiento preventivo',100.00, 180.00, '2026-01-08 17:33:43', '2026-01-08 17:33:43'),
	(4, 3, 'Reconstruccion de bisagras',0, 180.00, '2026-01-08 17:35:51', '2026-01-08 17:35:51'),
	(5, 4, 'Mantenimiento',0, 80.00, '2026-01-08 18:13:00', '2026-01-08 18:13:00'),
	(6, 5, 'Reseteo',0, 80.00, '2026-01-08 18:22:48', '2026-01-08 18:22:48'),
	(7, 6, 'Cambio de gomas de arrastre', 70.00,160.00, '2026-01-08 18:28:50', '2026-01-08 18:28:50'),
	(8, 6, 'Destapado de cabezal',50.00, 100.00, '2026-01-08 18:28:50', '2026-01-08 18:28:50'),
	(9, 6, 'Reseteo',0, 80.00, '2026-01-08 18:28:50', '2026-01-08 18:28:50'),
	(10, 7, 'Instalación de Sistema Operativo MacOS Big Sur',0, 180.00, '2026-01-08 21:17:27', '2026-01-08 21:17:27'),
	(11, 8, 'Instalacion de Office con licencia',0, 30.00, '2026-01-09 21:05:54', '2026-01-09 21:05:54'),
	(12, 9, 'Instalacion de S.O Windows 10',0, 100.00, '2026-01-09 21:45:48', '2026-01-09 21:45:48'),
	(13, 9, 'Mantenimiento Preventivo',0, 80.00, '2026-01-09 21:45:48', '2026-01-09 21:45:48'),
	(14, 9, 'Instalacion de Programas Phososhop Illustrator Corel Draw',0, 30.00, '2026-01-09 21:45:48', '2026-01-09 21:45:48'),
	(15, 10, 'Instalacion de programa Quark - Presupuestos',0, 20.00, '2026-01-10 14:47:43', '2026-01-10 14:47:43');

-- Volcando datos para la tabla tallerreparaciones.repair_images: ~1 rows (aproximadamente)
INSERT INTO `repair_images` (`id`, `repair_id`, `file_path`, `description`, `created_at`, `updated_at`) VALUES
	(1, 4, 'repairs/6WuewTOicU2qdSDdiVvZuWt11LcrJvCnBc2z97Gj.jpg', 'Ingreso', '2026-01-08 18:13:01', '2026-01-08 18:13:01');

-- Volcando datos para la tabla tallerreparaciones.repair_materials: ~4 rows (aproximadamente)
INSERT INTO `repair_materials` (`id`, `quantity`, `unit_price`, `unit_cost`, `repair_id`, `product_id`, `created_at`, `updated_at`) VALUES
	(1, 1, 450.00, 185.00, 4, 3, '2026-01-08 18:13:00', '2026-01-08 18:13:00'),
	(2, 1, 550.00, 420.00, 4, 2, '2026-01-08 18:13:00', '2026-01-08 18:13:00'),
	(3, 1, 150.00, 39.00, 8, 5, '2026-01-09 21:05:54', '2026-01-09 21:05:54'),
	(4, 1, 640.00, 490.00, 9, 6, '2026-01-09 21:45:48', '2026-01-09 21:45:48');

-- Volcando datos para la tabla tallerreparaciones.repairs: ~10 rows (aproximadamente)
INSERT INTO `repairs` (`id`, `admission_date`, `estimated_delivery_date`, `total_amount`, `reported_defects`, `observations`, `repair_status`, `employee_id`, `device_id`, `customer_id`, `created_at`, `updated_at`) VALUES
	(1, '2026-01-08 13:28:00', NULL, 200.00, 'Los programas inician demasiado lento', 'Marcas del teclado en la pantalla', 'delivered', 1, 1, 1, '2026-01-08 17:30:45', '2026-01-08 17:41:13'),
	(2, '2026-01-03 11:00:00', '2026-01-03 14:31:00', 180.00, 'No imprime sale atasco de papel', 'Mucha suciedad posible falla en el sensor', 'delivered', 1, 2, 2, '2026-01-08 17:33:43', '2026-01-08 17:41:08'),
	(3, '2026-01-05 13:33:00', '2026-01-05 17:35:00', 180.00, 'No permite abrir la laptop', 'Las bases de las bisagras estan rotas por falta de mantenimiento', 'delivered', 1, 4, 5, '2026-01-08 17:35:51', '2026-01-08 17:40:57'),
	(4, '2026-01-06 10:14:00', '2026-01-07 09:11:00', 1080.00, 'No carga y la bateria est inflada', 'Bateria en mal estado, bisagras endurecidas', 'delivered', 1, 3, 4, '2026-01-08 18:13:00', '2026-01-08 18:13:06'),
	(5, '2026-01-15 14:20:00', '2026-01-07 16:00:00', 80.00, 'Sale un mensaje por almohadillas', 'Las almohadillas aun estan en buen estado', 'delivered', 1, 5, 7, '2026-01-08 18:22:48', '2026-01-08 18:22:53'),
	(6, '2026-01-05 11:24:00', '2026-01-06 11:25:00', 340.00, 'No imprime el negro, no arrastra el papel, sale mensaje de almohadillas', 'Gomas de arrastre en mal estado, cabezal obstruido', 'delivered', 1, 6, 3, '2026-01-08 18:28:50', '2026-01-08 18:28:55'),
	(7, '2026-01-08 17:15:00', '2026-01-09 12:00:00', 180.00, 'Su sistema no perite instalar nada y esta lento', 'Tiene un sistema operativo obsoleto Mountain Lion', 'in_process', 1, 7, 8, '2026-01-08 21:17:27', '2026-01-08 21:17:27'),
	(8, '2026-01-09 17:04:00', NULL, 180.00, 'No funciona el office el cliente no quiere que le vuelva a pasar', 'Tiene una licencia de office crackeada', 'delivered', 1, 9, 10, '2026-01-09 21:05:54', '2026-01-09 21:06:06'),
	(9, '2026-01-09 11:38:00', '2026-01-09 17:45:00', 850.00, 'No inicia el sistema', 'Sistema operativo corrupto, posible falla de disco duro', 'delivered', 1, 10, 11, '2026-01-09 21:45:48', '2026-01-09 22:26:50'),
	(10, '2026-01-10 10:40:00', '2026-01-10 10:50:00', 20.00, 'sin defectos', 'sin observaciones', 'delivered', 1, 11, 12, '2026-01-10 14:47:43', '2026-01-10 14:47:51');

-- Volcando datos para la tabla tallerreparaciones.sale_products: ~1 rows (aproximadamente)
INSERT INTO `sale_products` (`id`, `quantity`, `warranty_expires_at`, `unit_price`, `unit_cost`, `sale_id`, `product_id`, `created_at`, `updated_at`) VALUES
	(1, 1, '2026-07-10', 40.00, 9.00, 1, 7, '2026-01-10 15:00:58', '2026-01-10 15:00:58');

-- Volcando datos para la tabla tallerreparaciones.sales: ~1 rows (aproximadamente)
INSERT INTO `sales` (`id`, `sale_date`, `employee_id`, `customer_id`, `total_amount`, `sale_status`, `payment_method`, `created_at`, `updated_at`) VALUES
	(1, '2026-01-10 10:20:00', 1, 13, 40.00, 'completed', 'Efectivo', '2026-01-10 15:00:58', '2026-01-10 15:00:58');

-- Volcando datos para la tabla tallerreparaciones.sessions: ~3 rows (aproximadamente)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('0ks2SRgrH740kAVXyGgBZO76LupzHL1vIbDDOVqG', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiNUVFamd4YXlUSFlJRHhEV3NiemdZbG8yNzhBN2lmbUtzclRaSm10RSI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjI5OiJodHRwOi8vbG9jYWxob3N0OjgwMDAvcmVwYWlycyI7czo1OiJyb3V0ZSI7czoxMzoicmVwYWlycy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1767997667),
	('eFvUB97CtvWHOI7RvrFQ9HmEcHDYt2qiGwRL8qGH', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiYnU1UFFhZ1VtMUx6akF5SUpaR0pBRk5TcWJQOGxaRHR6eXQ0TUlFaCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9yZXBhaXJzIjtzOjU6InJvdXRlIjtzOjEzOiJyZXBhaXJzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1767986535),
	('grbMmHx8gtaY3TGeI4AgtJgHoUrBJBYU6x1rm5T8', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQUlIRGl6TVdXVGt3azVsZEtHVjVyekFMbnJkWDlFZzRuck5WOGFtZyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9yZXBhaXJzLzYiO3M6NToicm91dGUiO3M6MTI6InJlcGFpcnMuc2hvdyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1768058486);

-- Volcando datos para la tabla tallerreparaciones.suppliers: ~5 rows (aproximadamente)
INSERT INTO `suppliers` (`id`, `name`, `phone_number`, `email`, `created_at`, `updated_at`) VALUES
	(1, 'SEAL COM', '76606429', 'sealcom@hotmail.com', '2026-01-08 17:06:52', '2026-01-08 17:06:52'),
	(2, 'MACROINFO', '60900422', NULL, '2026-01-08 17:08:39', '2026-01-08 17:08:39'),
	(3, 'COIMTEC', '77015530', NULL, '2026-01-09 20:59:42', '2026-01-09 20:59:42'),
	(4, 'iMEGANET', '76647304', NULL, '2026-01-09 21:23:52', '2026-01-09 21:23:52'),
	(5, 'H&L', '70909269', NULL, '2026-01-10 14:52:58', '2026-01-10 14:52:58');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
