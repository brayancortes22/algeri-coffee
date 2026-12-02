-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 18-07-2023 a las 21:38:37
-- Versión del servidor: 10.4.25-MariaDB
-- Versión de PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `jhonfotos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pruebaf`
--

CREATE TABLE `pruebaf` (
  `idProducto` smallint(6) NOT NULL,
  `nomProducto` varchar(30) NOT NULL,
  `imagen` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `pruebaf`
--

INSERT INTO `pruebaf` (`idProducto`, `nomProducto`, `imagen`) VALUES
(1, 'cafe latte', 'Latte.jpg'),
(2, 'caffe macchiato', 'Machiato.jpg'),
(3, 'cafe frappe', 'Frape.jpg'),
(4, 'cafe con hielo', 'Cafehielo.jpg');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `pruebaf`
--
ALTER TABLE `pruebaf`
  ADD PRIMARY KEY (`idProducto`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `pruebaf`
--
ALTER TABLE `pruebaf`
  MODIFY `idProducto` smallint(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
