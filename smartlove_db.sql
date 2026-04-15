-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-12-2025 a las 09:50:02
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `smartlove_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `habitacion`
--

CREATE TABLE `habitacion` (
  `ID` int(11) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `capacidad` int(11) NOT NULL,
  `precio_base` decimal(10,2) NOT NULL,
  `estado` enum('Disponible','Ocupada','Mantenimiento') NOT NULL,
  `descripcion` text DEFAULT NULL,
  `ruta_foto` varchar(255) DEFAULT 'default_room.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `habitacion`
--

INSERT INTO `habitacion` (`ID`, `tipo`, `capacidad`, `precio_base`, `estado`, `descripcion`, `ruta_foto`) VALUES
(101, 'Simple', 1, 80.00, 'Disponible', 'Habitación acogedora para una persona. Cama individual y baño privado.', 'habitacion_simple.jpg'),
(102, 'Simple', 1, 80.00, 'Disponible', 'Habitación acogedora para una persona. Cama individual y baño privado.', 'habitacion_simple.jpg'),
(103, 'Doble', 2, 120.00, 'Disponible', 'Habitación con cama doble para parejas. Ideal para una escapada romántica.', 'habitacion_doble.jpg'),
(104, 'Doble', 2, 120.00, 'Disponible', 'Habitación con cama doble para parejas. Ideal para una escapada romántica.', 'habitacion_doble.jpg'),
(105, 'Doble', 2, 120.00, 'Disponible', 'Habitación con cama doble para parejas. Ideal para una escapada romántica.', 'habitacion_doble.jpg'),
(106, 'Doble', 2, 120.00, 'Disponible', 'Habitación con cama doble para parejas. Ideal para una escapada romántica.', 'habitacion_doble.jpg'),
(107, 'Familiar', 4, 180.00, 'Disponible', 'Habitación con dos camas dobles. Espacio perfecto para familias.', 'habitacion_familiar.jpg'),
(108, 'Familiar', 4, 180.00, 'Disponible', 'Habitación con dos camas dobles. Espacio perfecto para familias.', 'habitacion_familiar.jpg'),
(109, 'Simple', 1, 85.00, 'Disponible', 'Habitación Simple con vistas al exterior. Cama individual.', 'habitacion_simple.jpg'),
(110, 'Simple', 1, 85.00, 'Disponible', 'Habitación Simple con vistas al exterior. Cama individual.', 'habitacion_simple.jpg'),
(111, 'Doble', 2, 125.00, 'Disponible', 'Habitación Doble Superior. Cama Queen Size.', 'habitacion_doble.jpg'),
(112, 'Doble', 2, 125.00, 'Disponible', 'Habitación Doble Superior. Cama Queen Size.', 'habitacion_doble.jpg'),
(113, 'Doble', 2, 125.00, 'Disponible', 'Habitación Doble Superior. Cama Queen Size.', 'habitacion_doble.jpg'),
(114, 'Familiar', 4, 190.00, 'Disponible', 'Habitación Familiar Premium. Dos camas dobles y área de estar.', 'habitacion_familiar.jpg'),
(115, 'Familiar', 4, 190.00, 'Disponible', 'Habitación Familiar Premium. Dos camas dobles y área de estar.', 'habitacion_familiar.jpg'),
(201, 'Doble', 2, 130.00, 'Disponible', 'Suite Ejecutiva, la más espaciosa con escritorio.', 'habitacion_suite.jpg'),
(202, 'Doble', 2, 130.00, 'Disponible', 'Suite Ejecutiva, la más espaciosa con escritorio.', 'habitacion_suite.jpg'),
(203, 'Simple', 1, 90.00, 'Disponible', 'Habitación Simple en el segundo piso. Mejor iluminación.', 'habitacion_simple.jpg'),
(204, 'Doble', 2, 110.00, 'Disponible', 'Habitación estándar de segunda planta. Cama doble.', 'habitacion_doble.jpg'),
(205, 'Familiar', 4, 175.00, 'Disponible', 'Habitación Familiar de segunda planta. Económica.', 'habitacion_familiar.jpg'),
(206, 'Doble', 2, 110.00, 'Disponible', 'Habitación estándar de segunda planta. Cama doble.', 'habitacion_doble.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reserva`
--

CREATE TABLE `reserva` (
  `ID` int(11) NOT NULL,
  `codigo_reserva` varchar(10) NOT NULL,
  `habitacion_id` int(11) NOT NULL,
  `fecha_entrada` date NOT NULL,
  `fecha_salida` date NOT NULL,
  `representante_nombre` varchar(100) NOT NULL,
  `representante_apellido` varchar(100) NOT NULL,
  `representante_email` varchar(100) NOT NULL,
  `representante_telefono` varchar(20) DEFAULT NULL,
  `capacidad_solicitada` int(11) NOT NULL,
  `total_reserva` decimal(10,2) NOT NULL,
  `estado` enum('Confirmada','Pendiente','Cancelada','Huesped en Hotel','Finalizada') NOT NULL,
  `estado_pago` enum('Pagado','Pendiente') NOT NULL,
  `notas_recepcion` text DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `ID` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `clave` varchar(255) NOT NULL,
  `rol` enum('Admin','Recepcion','Cliente') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`ID`, `usuario`, `clave`, `rol`) VALUES
(1, 'admin', 'admin123', 'Admin'),
(2, 'recepcion', 'recepcion123', 'Recepcion');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `habitacion`
--
ALTER TABLE `habitacion`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `reserva`
--
ALTER TABLE `reserva`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `codigo_reserva` (`codigo_reserva`),
  ADD KEY `habitacion_id` (`habitacion_id`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `habitacion`
--
ALTER TABLE `habitacion`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=300;

--
-- AUTO_INCREMENT de la tabla `reserva`
--
ALTER TABLE `reserva`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `reserva`
--
ALTER TABLE `reserva`
  ADD CONSTRAINT `reserva_ibfk_1` FOREIGN KEY (`habitacion_id`) REFERENCES `habitacion` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
