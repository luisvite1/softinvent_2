-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 11-12-2025 a las 02:48:20
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `softinvent`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `slug` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `slug`) VALUES
(1, 'Bebidas', 'bebidas'),
(2, 'Alimentos', 'alimentos'),
(3, 'Shots', 'shots'),
(4, 'Promos', 'promos');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mesas`
--

CREATE TABLE `mesas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `capacidad` int(11) NOT NULL,
  `ubicacion` varchar(50) NOT NULL,
  `estado` enum('LIBRE','OCUPADA','CUENTA') NOT NULL DEFAULT 'LIBRE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mesas`
--

INSERT INTO `mesas` (`id`, `nombre`, `capacidad`, `ubicacion`, `estado`) VALUES
(3, 'Mesa 3', 6, 'Terraza', 'CUENTA'),
(4, 'Terraza 1', 6, 'Terraza', 'LIBRE'),
(8, 'mesa hermosas', 4, 'Interior', 'LIBRE'),
(9, 'mesa hermosas', 4, 'Interior', 'LIBRE'),
(10, 'mesa esau', 8, 'Interior', 'LIBRE'),
(11, 'si', 1, 'afuera', 'LIBRE');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `mesa_id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'ABIERTO',
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `mesa_id`, `usuario_id`, `total`, `estado`, `creado_en`) VALUES
(1, 1, NULL, 228.00, 'ABIERTO', '2025-12-09 23:03:56'),
(2, 2, NULL, 73.00, 'ABIERTO', '2025-12-09 23:45:51'),
(3, 7, NULL, 98.00, 'ABIERTO', '2025-12-10 01:11:59'),
(4, 1, NULL, 175.00, 'ABIERTO', '2025-12-10 09:35:34'),
(5, 4, NULL, 98.00, 'ABIERTO', '2025-12-10 09:39:48'),
(6, 11, NULL, 98.00, 'ABIERTO', '2025-12-10 18:29:23');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedido_detalle`
--

CREATE TABLE `pedido_detalle` (
  `id` int(11) NOT NULL,
  `pedido_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedido_detalle`
--

INSERT INTO `pedido_detalle` (`id`, `pedido_id`, `producto_id`, `cantidad`, `precio_unitario`, `subtotal`) VALUES
(1, 1, 1, 1, 35.00, 35.00),
(2, 1, 2, 1, 38.00, 38.00),
(3, 1, 5, 1, 95.00, 95.00),
(4, 1, 6, 1, 60.00, 60.00),
(5, 2, 1, 1, 35.00, 35.00),
(6, 2, 2, 1, 38.00, 38.00),
(7, 3, 3, 1, 25.00, 0.00),
(8, 3, 2, 1, 38.00, 0.00),
(9, 3, 1, 1, 35.00, 0.00),
(10, 4, 1, 5, 35.00, 0.00),
(11, 5, 1, 1, 35.00, 0.00),
(12, 5, 2, 1, 38.00, 0.00),
(13, 5, 3, 1, 25.00, 0.00),
(14, 6, 1, 1, 35.00, 0.00),
(15, 6, 2, 1, 38.00, 0.00),
(16, 6, 3, 1, 25.00, 0.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `categoria_id` int(11) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `precio`, `categoria_id`, `activo`, `creado_en`) VALUES
(1, 'Cerveza clara', 'Botella 355ml', 35.00, 1, 1, '2025-12-10 04:36:15'),
(2, 'Cerveza oscura', 'Botella 355ml', 38.00, 1, 1, '2025-12-10 04:36:15'),
(3, 'Refresco lata', '355ml varios sabores', 25.00, 1, 1, '2025-12-10 04:36:15'),
(4, 'Agua natural', '600ml', 20.00, 1, 1, '2025-12-10 04:36:15'),
(5, 'Alitas BBQ', 'Orden 8 piezas', 95.00, 2, 1, '2025-12-10 04:36:15'),
(6, 'Papas a la francesa', 'Porción individual', 60.00, 2, 1, '2025-12-10 04:36:15'),
(7, 'Nachos con queso', 'Porción grande', 80.00, 2, 1, '2025-12-10 04:36:15'),
(8, 'Hamburguesa sencilla', 'Carne 120g', 110.00, 2, 1, '2025-12-10 04:36:15'),
(9, 'Shot tequila', 'Caballito 30ml', 45.00, 3, 1, '2025-12-10 04:36:15'),
(10, 'Cubeta 6 cervezas', 'Promo 6 cervezas', 220.00, 4, 1, '2025-12-10 04:36:15');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre_completo` varchar(150) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `rol` enum('MESERO','BARRA','SEGURIDAD','COCINA','ADMIN') NOT NULL DEFAULT 'MESERO',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre_completo`, `usuario`, `password_hash`, `rol`, `activo`, `creado_en`) VALUES
(1, 'luis', 'luis', '123456', 'MESERO', 1, '2025-12-09 04:59:56'),
(2, 'Luis vite ', 'admin', '123456', 'ADMIN', 1, '2025-12-09 05:09:22'),
(3, 'juan', 'juan123', '$2y$10$NWEOlnY94nFXjqMJFPDuueQNApc/fyra8ixqjRWJ538RjqjzFoWXm', 'BARRA', 1, '2025-12-09 05:46:04'),
(6, 'carlos', 'carlitos', '$2y$10$3kVwgT27EGMarXRNqSAHxe2EWnkUAETPYTs13DU7EP9Wy.cP1Sz2m', 'MESERO', 1, '2025-12-09 06:15:48'),
(11, 'bruno', 'Bruno', '$2y$10$BV7pxLayrjt49mBpgQ7SQ.imv3w.iI1l9gE6Ji03ZXTqLNR6aWsgK', 'SEGURIDAD', 1, '2025-12-10 15:38:40'),
(12, 'luis vite', 'admin luis', '$2y$10$p64GKRsTZi8KT8DGiWuut.WLAl4xMddxtFX79YxLBITdNhhvim0UC', 'ADMIN', 1, '2025-12-11 00:26:36'),
(13, 'xd', 'xd', '$2y$10$NK/qLBCj298c89jXl0M.BeGr4oeYh0ggvGEIc38R3kJAsAfHwS4vi', 'MESERO', 1, '2025-12-11 01:22:11');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indices de la tabla `mesas`
--
ALTER TABLE `mesas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pedido_detalle`
--
ALTER TABLE `pedido_detalle`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pedido_id` (`pedido_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_productos_categoria` (`categoria_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `mesas`
--
ALTER TABLE `mesas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `pedido_detalle`
--
ALTER TABLE `pedido_detalle`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `pedido_detalle`
--
ALTER TABLE `pedido_detalle`
  ADD CONSTRAINT `pedido_detalle_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_productos_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
