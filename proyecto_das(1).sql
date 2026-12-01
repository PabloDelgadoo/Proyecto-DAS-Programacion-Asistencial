-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-12-2026 a las 15:54:56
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
-- Base de datos: `proyecto_das`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `actividades`
--

CREATE TABLE `actividades` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipo_actividad_id` bigint(20) UNSIGNED NOT NULL,
  `codigo` varchar(30) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `establecimiento_id` bigint(20) UNSIGNED DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `actividades`
--

INSERT INTO `actividades` (`id`, `tipo_actividad_id`, `codigo`, `nombre`, `establecimiento_id`, `activo`, `created_at`, `updated_at`) VALUES
(1, 1, 'CONS-MED', 'Consulta médica', NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(2, 2, 'CONS-ENF', 'Consulta de enfermería', NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(3, 2, 'CONS-PSI', 'Consulta de psicología', NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(4, 2, 'CONS-NUT', 'Consulta nutricional', NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(5, 2, 'CONS-DEN', 'Consulta dental', NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(6, 3, 'EMPAM', 'EMPAM', NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(7, 3, 'PAP', 'PAP', NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(8, 3, 'CONTROL-CR', 'Control de crónico', NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(9, 4, 'PROC', 'Procedimiento', NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(10, 5, 'TALLER', 'Taller y educación grupal', NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(11, 6, 'CAP', 'Capacitación', NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(29, 7, 'AG-MORBILIDAD', 'Morbilidad', NULL, 1, '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(30, 7, 'AG-CONTROL-SM', 'Control SM', NULL, 1, '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(31, 7, 'AG-PSCV', 'PSCV', NULL, 1, '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(32, 7, 'AG-PADI-PALIATIVOS', 'Padi Paliativos', NULL, 1, '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(33, 7, 'AG-SALUD-MENTAL', 'Salud Mental', NULL, 1, '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(34, 7, 'AG-INGRESO-CONTROL-MULTIMOR', 'Ingreso/Control Multimorbilidad', NULL, 1, '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(35, 7, 'AG-PAUSA-ACTIVA', 'Pausa Activa', NULL, 1, '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(36, 7, 'AG-TUTORIA', 'Tutoria', NULL, 1, '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(37, 7, 'AG-CONSEJERIA-FAMILIAR', 'Consejeria Familiar', NULL, 1, '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(38, 7, 'AG-INGRESO-SALUD-MENTAL', 'Ingreso Salud Mental', NULL, 1, '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(39, 7, 'AG-CONTROL-ECICEP', 'Control ECICEP', NULL, 1, '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(40, 7, 'AG-POLI-DESCOMPENSADO', 'Poli Descompensado', NULL, 1, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(41, 7, 'AG-PREPARACION-BOX', 'Preparacion Box', NULL, 1, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(42, 7, 'AG-ECOGRAFIA-RENAL-Y-PROSTA', 'Ecografia Renal y prostatica', NULL, 1, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(43, 7, 'AG-ECOGRAFIA-RENAL', 'Ecografia Renal', NULL, 1, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(44, 7, 'AG-LIMPIEZA-BOX', 'Limpieza Box', NULL, 1, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(45, 7, 'AG-TUTORIA-SAR', 'Tutoria (SAR)', NULL, 1, '2026-11-27 22:01:12', '2026-11-27 22:01:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `agendas`
--

CREATE TABLE `agendas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` bigint(20) UNSIGNED NOT NULL,
  `actividad_id` bigint(20) UNSIGNED NOT NULL,
  `anio` smallint(5) UNSIGNED NOT NULL,
  `mes` tinyint(3) UNSIGNED NOT NULL,
  `fecha` date DEFAULT NULL,
  `dia_semana` tinyint(3) UNSIGNED NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `cupos` smallint(5) UNSIGNED NOT NULL DEFAULT 1,
  `observacion` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `agendas`
--

INSERT INTO `agendas` (`id`, `usuario_id`, `actividad_id`, `anio`, `mes`, `fecha`, `dia_semana`, `hora_inicio`, `hora_fin`, `cupos`, `observacion`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 2026, 11, NULL, 1, '08:00:00', '12:00:00', 8, NULL, '2026-11-17 17:35:59', '2026-11-17 17:35:59'),
(2, 2, 1, 2026, 11, NULL, 2, '08:00:00', '10:00:00', 4, NULL, '2026-11-17 17:36:00', '2026-11-17 17:36:00'),
(3, 2, 8, 2026, 11, NULL, 2, '10:30:00', '13:00:00', 5, NULL, '2026-11-17 17:36:02', '2026-11-17 17:36:02'),
(4, 2, 4, 2026, 11, NULL, 2, '14:00:00', '15:30:00', 3, NULL, '2026-11-17 17:36:03', '2026-11-17 17:36:03'),
(5, 2, 1, 2026, 11, NULL, 3, '08:00:00', '13:00:00', 10, NULL, '2026-11-17 17:36:04', '2026-11-17 17:36:04'),
(6, 2, 3, 2026, 11, NULL, 4, '14:00:00', '17:00:00', 3, NULL, '2026-11-17 17:36:06', '2026-11-17 17:36:06'),
(7, 2, 2, 2026, 11, NULL, 5, '08:00:00', '11:00:00', 6, NULL, '2026-11-17 17:36:07', '2026-11-17 17:36:07'),
(8, 3, 10, 2026, 11, '2026-11-24', 2, '08:00:00', '12:00:00', 6, NULL, '2026-11-24 22:01:12', '2026-11-24 22:01:12'),
(9, 3, 10, 2026, 11, '2026-11-26', 4, '08:00:00', '12:00:00', 6, NULL, '2026-11-24 22:01:12', '2026-11-24 22:01:12'),
(10, 3, 10, 2026, 11, '2026-11-27', 5, '08:00:00', '12:00:00', 6, NULL, '2026-11-24 22:01:12', '2026-11-24 22:01:12'),
(11, 3, 29, 2026, 12, NULL, 1, '08:00:00', '09:00:00', 3, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(12, 3, 30, 2026, 12, NULL, 1, '09:00:00', '10:00:00', 2, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(13, 3, 31, 2026, 12, NULL, 1, '10:00:00', '13:00:00', 4, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(14, 3, 32, 2026, 12, NULL, 1, '14:00:00', '17:00:00', 2, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(15, 3, 29, 2026, 12, NULL, 2, '08:00:00', '09:00:00', 3, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(16, 3, 33, 2026, 12, NULL, 2, '09:00:00', '10:00:00', 2, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(17, 3, 34, 2026, 12, NULL, 2, '10:00:00', '13:00:00', 3, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(18, 3, 31, 2026, 12, NULL, 2, '14:00:00', '16:15:00', 3, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(19, 3, 30, 2026, 12, NULL, 2, '16:15:00', '16:45:00', 1, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(20, 3, 35, 2026, 12, NULL, 2, '16:45:00', '17:00:00', 1, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(21, 3, 36, 2026, 12, NULL, 3, '08:00:00', '11:00:00', 3, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(22, 3, 37, 2026, 12, NULL, 3, '11:00:00', '13:00:00', 2, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(23, 3, 38, 2026, 12, NULL, 3, '14:00:00', '15:00:00', 1, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(24, 3, 39, 2026, 12, NULL, 3, '15:00:00', '17:00:00', 2, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(25, 3, 29, 2026, 12, NULL, 4, '08:00:00', '09:00:00', 3, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(26, 3, 38, 2026, 12, NULL, 4, '09:00:00', '10:00:00', 1, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(27, 3, 31, 2026, 12, NULL, 4, '10:00:00', '13:00:00', 4, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(28, 3, 40, 2026, 12, NULL, 4, '14:00:00', '15:00:00', 3, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(29, 3, 30, 2026, 12, NULL, 4, '15:00:00', '16:00:00', 2, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(30, 3, 31, 2026, 12, NULL, 4, '16:00:00', '16:45:00', 1, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(31, 3, 35, 2026, 12, NULL, 4, '16:45:00', '17:00:00', 1, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(32, 3, 41, 2026, 12, NULL, 5, '08:00:00', '08:15:00', 1, 'Abrir box ecografo, prenderlo, realizar e imprimir consentimientos informados', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(33, 3, 42, 2026, 12, NULL, 5, '08:15:00', '09:45:00', 2, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(34, 3, 43, 2026, 12, NULL, 5, '09:45:00', '12:45:00', 6, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(35, 3, 44, 2026, 12, NULL, 5, '12:45:00', '13:00:00', 1, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(36, 3, 45, 2026, 12, NULL, 5, '14:00:00', '16:00:00', 2, NULL, '2026-11-27 22:01:12', '2026-11-27 22:01:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alertas_generadas`
--

CREATE TABLE `alertas_generadas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `regla_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tipo` varchar(50) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `mensaje` varchar(500) NOT NULL,
  `referencia` varchar(120) NOT NULL,
  `referencia_tipo` varchar(80) DEFAULT NULL,
  `referencia_id` bigint(20) UNSIGNED DEFAULT NULL,
  `periodo` varchar(7) DEFAULT NULL,
  `valor` decimal(6,2) DEFAULT NULL,
  `umbral` decimal(6,2) DEFAULT NULL,
  `destinatarios` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `correo_estado` varchar(20) NOT NULL DEFAULT 'sin_correo',
  `correo_detalle` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `alertas_generadas`
--

INSERT INTO `alertas_generadas` (`id`, `regla_id`, `tipo`, `titulo`, `mensaje`, `referencia`, `referencia_tipo`, `referencia_id`, `periodo`, `valor`, `umbral`, `destinatarios`, `correo_estado`, `correo_detalle`, `created_at`, `updated_at`) VALUES
(1, 1, 'por_vencer', 'Tarea por vencer', 'La tarea «Control de crónico» de Daniela Soto vence en 3 días (20/11/2026) y lleva 0%.', 'por_vencer#asignacion_horas#2', 'asignacion_horas', 2, '2026-11', 3.00, 3.00, 0, 'sin_correo', NULL, '2026-11-17 17:35:47', '2026-11-17 17:35:47'),
(2, 1, 'por_vencer', 'Tarea por vencer', 'La tarea «Consulta de enfermería» de Prueba Revisión QAS vence en 3 días (20/11/2026) y lleva 35%.', 'por_vencer#asignacion_horas#4', 'asignacion_horas', 4, '2026-11', 3.00, 3.00, 0, 'sin_correo', NULL, '2026-11-17 17:35:47', '2026-11-17 17:35:47'),
(3, 2, 'vencida', 'Tarea vencida', 'La tarea «Control de crónico» de Daniela Soto venció el 20/11/2026 sin completarse (0%).', 'vencida#asignacion_horas#2', 'asignacion_horas', 2, '2026-11', -4.00, 3.00, 0, 'sin_correo', NULL, '2026-11-24 21:57:49', '2026-11-24 21:57:49'),
(4, 2, 'vencida', 'Tarea vencida', 'La tarea «Consulta de enfermería» de Prueba Revisión QAS venció el 20/11/2026 sin completarse (35%).', 'vencida#asignacion_horas#4', 'asignacion_horas', 4, '2026-11', -4.00, 3.00, 0, 'sin_correo', NULL, '2026-11-24 21:57:49', '2026-11-24 21:57:49'),
(5, 3, 'brecha_mensual', 'Brecha mensual alta', 'El profesional Daniela Soto registra una brecha de 89,5% en noviembre 2026 (38,0 h programadas vs. 4,0 h ejecutadas).', 'brecha_mensual#brecha_mensual_2026_11#2', 'brecha_mensual_2026_11', 2, '2026-11', 89.50, 20.00, 0, 'sin_correo', NULL, '2026-11-24 22:03:52', '2026-11-24 22:03:52'),
(6, 4, 'establecimiento_bajo', 'Establecimiento bajo el umbral', 'El establecimiento CESFAM Alcalde León Portus Govinden registra 10,5% de cumplimiento en noviembre 2026 (umbral 50,0%).', 'establecimiento_bajo#establecimiento_bajo_2026_11#1', 'establecimiento_bajo_2026_11', 1, '2026-11', 10.50, 50.00, 0, 'sin_correo', NULL, '2026-11-24 22:03:52', '2026-11-24 22:03:52'),
(7, 1, 'por_vencer', 'Tarea por vencer', 'La tarea «Consulta médica» de Daniela Soto vence en 3 días (30/11/2026) y lleva 20%.', 'por_vencer#asignacion_horas#1', 'asignacion_horas', 1, '2026-11', 3.00, 3.00, 0, 'sin_correo', NULL, '2026-11-27 21:55:31', '2026-11-27 21:55:31');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignacion_horas`
--

CREATE TABLE `asignacion_horas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` bigint(20) UNSIGNED NOT NULL,
  `actividad_id` bigint(20) UNSIGNED NOT NULL,
  `mes` int(10) UNSIGNED NOT NULL,
  `anio` int(10) UNSIGNED NOT NULL,
  `horas_programadas` decimal(8,2) NOT NULL,
  `horas_ejecutadas` decimal(8,2) NOT NULL DEFAULT 0.00,
  `fecha_limite` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `asignacion_horas`
--

INSERT INTO `asignacion_horas` (`id`, `usuario_id`, `actividad_id`, `mes`, `anio`, `horas_programadas`, `horas_ejecutadas`, `fecha_limite`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 11, 2026, 20.00, 4.00, '2026-11-30', '2026-11-03 21:48:01', '2026-11-09 17:47:39'),
(2, 2, 8, 11, 2026, 10.00, 0.00, '2026-11-20', '2026-11-03 21:48:07', '2026-11-03 21:48:07'),
(3, 2, 3, 11, 2026, 8.00, 0.00, '2026-11-09', '2026-11-04 20:48:49', '2026-11-04 20:48:49'),
(4, 3, 2, 11, 2026, 10.00, 10.00, '2026-11-20', '2026-11-16 19:46:42', '2026-11-24 22:02:18'),
(5, 3, 1, 11, 2026, 6.00, 9.00, '2026-11-10', '2026-11-16 19:46:52', '2026-11-16 19:47:12'),
(6, 3, 10, 11, 2026, 4.00, 4.00, '2026-11-30', '2026-11-24 21:58:19', '2026-11-24 22:02:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bitacoras`
--

CREATE TABLE `bitacoras` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` bigint(20) UNSIGNED DEFAULT NULL,
  `accion` varchar(50) NOT NULL,
  `modulo` varchar(60) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `cambios` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`cambios`)),
  `ip` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `bitacoras`
--

INSERT INTO `bitacoras` (`id`, `usuario_id`, `accion`, `modulo`, `descripcion`, `cambios`, `ip`, `created_at`, `updated_at`) VALUES
(1, 1, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-03 21:41:09', '2026-11-03 21:41:09'),
(2, 1, 'Exportación', 'Reportes', 'Descargó el reporte de cumplimiento en Excel', NULL, '127.0.0.1', '2026-11-03 21:42:52', '2026-11-03 21:42:52'),
(3, 1, 'Exportación', 'Reportes', 'Descargó el reporte de cumplimiento en PDF', NULL, '127.0.0.1', '2026-11-03 21:43:08', '2026-11-03 21:43:08'),
(4, 1, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-03 21:47:16', '2026-11-03 21:47:16'),
(5, 1, 'Creación', 'Usuarios', 'Creó al usuario Daniela Soto', '[{\"campo\":\"Nombre\",\"antes\":null,\"despues\":\"Daniela\"},{\"campo\":\"Apellido\",\"antes\":null,\"despues\":\"Soto\"},{\"campo\":\"RUT\",\"antes\":null,\"despues\":\"16789234-5\"},{\"campo\":\"Cuenta\",\"antes\":null,\"despues\":\"dsoto\"},{\"campo\":\"Correo\",\"antes\":null,\"despues\":\"dsoto@dastalcahuano.cl\"},{\"campo\":\"Rol\",\"antes\":null,\"despues\":\"Usuario\"},{\"campo\":\"Establecimiento\",\"antes\":null,\"despues\":\"CESFAM Alcalde Le\\u00f3n Portus Govinden\"}]', '127.0.0.1', '2026-11-03 21:47:46', '2026-11-03 21:47:46'),
(6, 1, 'Creación', 'Asignación de tareas', 'Creó la tarea «Consulta médica» de Daniela Soto (Noviembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Daniela Soto\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Consulta m\\u00e9dica\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Noviembre\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Horas programadas\",\"antes\":null,\"despues\":\"20,00 h\"},{\"campo\":\"Fecha l\\u00edmite\",\"antes\":null,\"despues\":\"30\\/11\\/2026\"},{\"campo\":\"Horas ejecutadas\",\"antes\":null,\"despues\":\"0,00 h\"}]', '127.0.0.1', '2026-11-03 21:48:01', '2026-11-03 21:48:01'),
(7, 1, 'Creación', 'Asignación de tareas', 'Creó la tarea «Control de crónico» de Daniela Soto (Noviembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Daniela Soto\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Control de cr\\u00f3nico\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Noviembre\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Horas programadas\",\"antes\":null,\"despues\":\"10,00 h\"},{\"campo\":\"Fecha l\\u00edmite\",\"antes\":null,\"despues\":\"20\\/11\\/2026\"},{\"campo\":\"Horas ejecutadas\",\"antes\":null,\"despues\":\"0,00 h\"}]', '127.0.0.1', '2026-11-03 21:48:07', '2026-11-03 21:48:07'),
(8, 1, 'Cierre de sesión', 'Sesión', 'Cerró sesión', NULL, '127.0.0.1', '2026-11-03 21:48:19', '2026-11-03 21:48:19'),
(9, 2, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-03 21:48:25', '2026-11-03 21:48:25'),
(10, 2, 'Registro de horas', 'Asignación de tareas', 'Registró 4,00 h en la tarea «Consulta médica» de Daniela Soto (Noviembre 2026)', '[{\"campo\":\"Horas ejecutadas\",\"antes\":\"0,00 h\",\"despues\":\"4,00 h\"}]', '127.0.0.1', '2026-11-03 21:48:42', '2026-11-03 21:48:42'),
(11, 1, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-04 20:48:41', '2026-11-04 20:48:41'),
(12, 1, 'Creación', 'Asignación de tareas', 'Creó la tarea «Consulta de psicología» de Daniela Soto (Noviembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Daniela Soto\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Consulta de psicolog\\u00eda\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Noviembre\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Horas programadas\",\"antes\":null,\"despues\":\"8,00 h\"},{\"campo\":\"Fecha l\\u00edmite\",\"antes\":null,\"despues\":\"09\\/11\\/2026\"},{\"campo\":\"Horas ejecutadas\",\"antes\":null,\"despues\":\"0,00 h\"}]', '127.0.0.1', '2026-11-04 20:48:49', '2026-11-04 20:48:49'),
(13, 1, 'Cierre de sesión', 'Sesión', 'Cerró sesión', NULL, '127.0.0.1', '2026-11-04 20:49:00', '2026-11-04 20:49:00'),
(14, 2, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-04 20:49:03', '2026-11-04 20:49:03'),
(15, 1, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-06 15:51:16', '2026-11-06 15:51:16'),
(16, 1, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-06 15:51:31', '2026-11-06 15:51:31'),
(17, 1, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-09 17:47:14', '2026-11-09 17:47:14'),
(18, 1, 'Actualización', 'Asignación de tareas', 'Modificó la tarea «Consulta médica» de Daniela Soto (Noviembre 2026)', '[{\"campo\":\"Horas programadas\",\"antes\":\"20,00 h\",\"despues\":\"10,00 h\"}]', '127.0.0.1', '2026-11-09 17:47:29', '2026-11-09 17:47:29'),
(19, 1, 'Actualización', 'Asignación de tareas', 'Modificó la tarea «Consulta médica» de Daniela Soto (Noviembre 2026)', '[{\"campo\":\"Horas programadas\",\"antes\":\"10,00 h\",\"despues\":\"20,00 h\"}]', '127.0.0.1', '2026-11-09 17:47:39', '2026-11-09 17:47:39'),
(20, 1, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-09 20:32:48', '2026-11-09 20:32:48'),
(21, 1, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-10 20:22:45', '2026-11-10 20:22:45'),
(22, 2, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-12 18:03:29', '2026-11-12 18:03:29'),
(23, 1, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-13 14:52:08', '2026-11-13 14:52:08'),
(24, 1, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-16 19:27:32', '2026-11-16 19:27:32'),
(25, 1, 'Exportación', 'Reportes', 'Descargó el reporte de cumplimiento en Excel', NULL, '127.0.0.1', '2026-11-16 19:42:51', '2026-11-16 19:42:51'),
(26, 1, 'Exportación', 'Reportes', 'Descargó el reporte de cumplimiento en PDF', NULL, '127.0.0.1', '2026-11-16 19:43:01', '2026-11-16 19:43:01'),
(27, 1, 'Cierre de sesión', 'Sesión', 'Cerró sesión', NULL, '127.0.0.1', '2026-11-16 19:43:22', '2026-11-16 19:43:22'),
(28, 2, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-16 19:43:30', '2026-11-16 19:43:30'),
(29, 2, 'Cierre de sesión', 'Sesión', 'Cerró sesión', NULL, '127.0.0.1', '2026-11-16 19:43:54', '2026-11-16 19:43:54'),
(30, 1, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-16 19:45:43', '2026-11-16 19:45:43'),
(31, 1, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-16 19:45:53', '2026-11-16 19:45:53'),
(32, 1, 'Creación', 'Usuarios', 'Creó al usuario Prueba Revisión QAS', '[{\"campo\":\"Nombre\",\"antes\":null,\"despues\":\"Prueba\"},{\"campo\":\"Apellido\",\"antes\":null,\"despues\":\"Revisi\\u00f3n QAS\"},{\"campo\":\"RUT\",\"antes\":null,\"despues\":\"21111111-9\"},{\"campo\":\"Cuenta\",\"antes\":null,\"despues\":\"prueba.qas\"},{\"campo\":\"Correo\",\"antes\":null,\"despues\":\"prueba.qas@dastalcahuano.cl\"},{\"campo\":\"Rol\",\"antes\":null,\"despues\":\"Usuario\"},{\"campo\":\"Establecimiento\",\"antes\":null,\"despues\":\"CESFAM San Vicente\"}]', '127.0.0.1', '2026-11-16 19:46:20', '2026-11-16 19:46:20'),
(33, 1, 'Creación', 'Asignación de tareas', 'Creó la tarea «Consulta de enfermería» de Prueba Revisión QAS (Noviembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Consulta de enfermer\\u00eda\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Noviembre\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Horas programadas\",\"antes\":null,\"despues\":\"10,00 h\"},{\"campo\":\"Fecha l\\u00edmite\",\"antes\":null,\"despues\":\"20\\/11\\/2026\"},{\"campo\":\"Horas ejecutadas\",\"antes\":null,\"despues\":\"0,00 h\"}]', '127.0.0.1', '2026-11-16 19:46:42', '2026-11-16 19:46:42'),
(34, 1, 'Creación', 'Asignación de tareas', 'Creó la tarea «Consulta médica» de Prueba Revisión QAS (Noviembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Consulta m\\u00e9dica\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Noviembre\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Horas programadas\",\"antes\":null,\"despues\":\"0,00 h\"},{\"campo\":\"Fecha l\\u00edmite\",\"antes\":null,\"despues\":\"10\\/11\\/2026\"},{\"campo\":\"Horas ejecutadas\",\"antes\":null,\"despues\":\"0,00 h\"}]', '127.0.0.1', '2026-11-16 19:46:52', '2026-11-16 19:46:52'),
(35, 1, 'Actualización', 'Asignación de tareas', 'Modificó la tarea «Consulta médica» de Prueba Revisión QAS (Noviembre 2026)', '[{\"campo\":\"Horas programadas\",\"antes\":\"0,00 h\",\"despues\":\"6,00 h\"}]', '127.0.0.1', '2026-11-16 19:47:10', '2026-11-16 19:47:10'),
(36, 1, 'Actualización', 'Asignación de tareas', 'Modificó la tarea «Consulta médica» de Prueba Revisión QAS (Noviembre 2026)', '[{\"campo\":\"Horas ejecutadas\",\"antes\":\"0,00 h\",\"despues\":\"9,00 h\"}]', '127.0.0.1', '2026-11-16 19:47:12', '2026-11-16 19:47:12'),
(37, 1, 'Actualización', 'Usuarios', 'Modificó al usuario Prueba Revisión QAS', '[{\"campo\":\"Contrase\\u00f1a\",\"antes\":\"\\u2022\\u2022\\u2022\\u2022\\u2022\\u2022\",\"despues\":\"Actualizada\"}]', '127.0.0.1', '2026-11-16 19:47:46', '2026-11-16 19:47:46'),
(38, 1, 'Cierre de sesión', 'Sesión', 'Cerró sesión', NULL, '127.0.0.1', '2026-11-16 19:47:48', '2026-11-16 19:47:48'),
(39, 3, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-16 19:47:54', '2026-11-16 19:47:54'),
(40, 3, 'Registro de horas', 'Asignación de tareas', 'Registró 3,50 h en la tarea «Consulta de enfermería» de Prueba Revisión QAS (Noviembre 2026)', '[{\"campo\":\"Horas ejecutadas\",\"antes\":\"0,00 h\",\"despues\":\"3,50 h\"}]', '127.0.0.1', '2026-11-16 19:48:27', '2026-11-16 19:48:27'),
(41, 3, 'Actualización', 'Mi perfil', 'Actualizó sus datos personales', '[{\"campo\":\"Contrase\\u00f1a\",\"antes\":\"\\u2022\\u2022\\u2022\\u2022\\u2022\\u2022\",\"despues\":\"Actualizada\"}]', '127.0.0.1', '2026-11-16 19:48:52', '2026-11-16 19:48:52'),
(42, 3, 'Cierre de sesión', 'Sesión', 'Cerró sesión', NULL, '127.0.0.1', '2026-11-16 19:48:59', '2026-11-16 19:48:59'),
(43, 3, 'Intento fallido', 'Sesión', 'Intento de inicio de sesión fallido con el correo prueba.qas@dastalcahuano.cl', NULL, '127.0.0.1', '2026-11-16 19:49:01', '2026-11-16 19:49:01'),
(44, 3, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-16 19:49:04', '2026-11-16 19:49:04'),
(45, 3, 'Cierre de sesión', 'Sesión', 'Cerró sesión', NULL, '127.0.0.1', '2026-11-16 19:49:07', '2026-11-16 19:49:07'),
(46, 3, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-16 19:49:38', '2026-11-16 19:49:38'),
(47, 3, 'Cierre de sesión', 'Sesión', 'Cerró sesión', NULL, '127.0.0.1', '2026-11-16 19:49:46', '2026-11-16 19:49:46'),
(48, 1, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-16 19:55:24', '2026-11-16 19:55:24'),
(49, 1, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-17 17:35:45', '2026-11-17 17:35:45'),
(50, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Daniela Soto (Lunes 08:00–12:00, Noviembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Daniela Soto\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Consulta m\\u00e9dica\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Noviembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Lunes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"08:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"12:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"8\"}]', '127.0.0.1', '2026-11-17 17:35:59', '2026-11-17 17:35:59'),
(51, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Daniela Soto (Martes 08:00–10:00, Noviembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Daniela Soto\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Consulta m\\u00e9dica\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Noviembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Martes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"08:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"10:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"4\"}]', '127.0.0.1', '2026-11-17 17:36:00', '2026-11-17 17:36:00'),
(52, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Daniela Soto (Martes 10:30–13:00, Noviembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Daniela Soto\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Control de cr\\u00f3nico\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Noviembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Martes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"10:30\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"13:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"5\"}]', '127.0.0.1', '2026-11-17 17:36:02', '2026-11-17 17:36:02'),
(53, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Daniela Soto (Martes 14:00–15:30, Noviembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Daniela Soto\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Consulta nutricional\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Noviembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Martes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"14:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"15:30\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"3\"}]', '127.0.0.1', '2026-11-17 17:36:03', '2026-11-17 17:36:03'),
(54, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Daniela Soto (Miércoles 08:00–13:00, Noviembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Daniela Soto\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Consulta m\\u00e9dica\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Noviembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Mi\\u00e9rcoles\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"08:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"13:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"10\"}]', '127.0.0.1', '2026-11-17 17:36:04', '2026-11-17 17:36:04'),
(55, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Daniela Soto (Jueves 14:00–17:00, Noviembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Daniela Soto\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Consulta de psicolog\\u00eda\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Noviembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Jueves\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"14:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"17:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"3\"}]', '127.0.0.1', '2026-11-17 17:36:06', '2026-11-17 17:36:06'),
(56, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Daniela Soto (Viernes 08:00–11:00, Noviembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Daniela Soto\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Consulta de enfermer\\u00eda\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Noviembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Viernes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"08:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"11:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"6\"}]', '127.0.0.1', '2026-11-17 17:36:07', '2026-11-17 17:36:07'),
(57, 1, 'Cierre de sesión', 'Sesión', 'Cerró sesión', NULL, '127.0.0.1', '2026-11-17 17:36:19', '2026-11-17 17:36:19'),
(58, 2, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-17 17:36:22', '2026-11-17 17:36:22'),
(59, 2, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-19 04:58:20', '2026-11-19 04:58:20'),
(60, 1, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-24 21:57:45', '2026-11-24 21:57:45'),
(61, 1, 'Creación', 'Asignación de tareas', 'Creó la tarea «Taller y educación grupal» de Prueba Revisión QAS (Noviembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Taller y educaci\\u00f3n grupal\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Noviembre\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Horas programadas\",\"antes\":null,\"despues\":\"4,00 h\"},{\"campo\":\"Fecha l\\u00edmite\",\"antes\":null,\"despues\":\"30\\/11\\/2026\"},{\"campo\":\"Horas ejecutadas\",\"antes\":null,\"despues\":\"0,00 h\"}]', '127.0.0.1', '2026-11-24 21:58:19', '2026-11-24 21:58:19'),
(62, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Martes 08:00–12:00, Noviembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Noviembre\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Taller y educaci\\u00f3n grupal\"},{\"campo\":\"Fecha\",\"antes\":null,\"despues\":\"2026-11-24 00:00:00\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Martes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"08:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"12:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"6\"}]', '127.0.0.1', '2026-11-24 22:01:12', '2026-11-24 22:01:12'),
(63, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Jueves 08:00–12:00, Noviembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Noviembre\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Taller y educaci\\u00f3n grupal\"},{\"campo\":\"Fecha\",\"antes\":null,\"despues\":\"2026-11-26 00:00:00\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Jueves\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"08:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"12:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"6\"}]', '127.0.0.1', '2026-11-24 22:01:12', '2026-11-24 22:01:12'),
(64, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Viernes 08:00–12:00, Noviembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Noviembre\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Taller y educaci\\u00f3n grupal\"},{\"campo\":\"Fecha\",\"antes\":null,\"despues\":\"2026-11-27 00:00:00\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Viernes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"08:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"12:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"6\"}]', '127.0.0.1', '2026-11-24 22:01:12', '2026-11-24 22:01:12'),
(65, 1, 'Cierre de sesión', 'Sesión', 'Cerró sesión', NULL, '127.0.0.1', '2026-11-24 22:01:23', '2026-11-24 22:01:23'),
(66, 3, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-24 22:01:30', '2026-11-24 22:01:30'),
(67, 3, 'Registro de horas', 'Asignación de tareas', 'Registró 3,00 h en la tarea «Consulta de enfermería» de Prueba Revisión QAS (Noviembre 2026)', '[{\"campo\":\"Horas ejecutadas\",\"antes\":\"3,50 h\",\"despues\":\"6,50 h\"}]', '127.0.0.1', '2026-11-24 22:02:00', '2026-11-24 22:02:00'),
(68, 3, 'Registro de horas', 'Asignación de tareas', 'Registró 4,00 h en la tarea «Taller y educación grupal» de Prueba Revisión QAS (Noviembre 2026)', '[{\"campo\":\"Horas ejecutadas\",\"antes\":\"0,00 h\",\"despues\":\"4,00 h\"}]', '127.0.0.1', '2026-11-24 22:02:00', '2026-11-24 22:02:00'),
(69, 3, 'Registro de horas', 'Asignación de tareas', 'Registró 3,50 h en la tarea «Consulta de enfermería» de Prueba Revisión QAS (Noviembre 2026)', '[{\"campo\":\"Horas ejecutadas\",\"antes\":\"6,50 h\",\"despues\":\"10,00 h\"}]', '127.0.0.1', '2026-11-24 22:02:18', '2026-11-24 22:02:18'),
(70, 3, 'Cierre de sesión', 'Sesión', 'Cerró sesión', NULL, '127.0.0.1', '2026-11-24 22:03:40', '2026-11-24 22:03:40'),
(71, 1, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-24 22:03:47', '2026-11-24 22:03:47'),
(72, 1, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-27 21:55:30', '2026-11-27 21:55:30'),
(90, 1, 'Creación', 'Actividades', 'Creó la actividad «Morbilidad»', '[{\"campo\":\"Tipo de actividad\",\"antes\":null,\"despues\":\"Otra actividad\"},{\"campo\":\"C\\u00f3digo\",\"antes\":null,\"despues\":\"AG-MORBILIDAD\"},{\"campo\":\"Nombre\",\"antes\":null,\"despues\":\"Morbilidad\"},{\"campo\":\"Estado\",\"antes\":null,\"despues\":\"Activa\"}]', '127.0.0.1', '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(91, 1, 'Creación', 'Actividades', 'Creó la actividad «Control SM»', '[{\"campo\":\"Tipo de actividad\",\"antes\":null,\"despues\":\"Otra actividad\"},{\"campo\":\"C\\u00f3digo\",\"antes\":null,\"despues\":\"AG-CONTROL-SM\"},{\"campo\":\"Nombre\",\"antes\":null,\"despues\":\"Control SM\"},{\"campo\":\"Estado\",\"antes\":null,\"despues\":\"Activa\"}]', '127.0.0.1', '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(92, 1, 'Creación', 'Actividades', 'Creó la actividad «PSCV»', '[{\"campo\":\"Tipo de actividad\",\"antes\":null,\"despues\":\"Otra actividad\"},{\"campo\":\"C\\u00f3digo\",\"antes\":null,\"despues\":\"AG-PSCV\"},{\"campo\":\"Nombre\",\"antes\":null,\"despues\":\"PSCV\"},{\"campo\":\"Estado\",\"antes\":null,\"despues\":\"Activa\"}]', '127.0.0.1', '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(93, 1, 'Creación', 'Actividades', 'Creó la actividad «Padi Paliativos»', '[{\"campo\":\"Tipo de actividad\",\"antes\":null,\"despues\":\"Otra actividad\"},{\"campo\":\"C\\u00f3digo\",\"antes\":null,\"despues\":\"AG-PADI-PALIATIVOS\"},{\"campo\":\"Nombre\",\"antes\":null,\"despues\":\"Padi Paliativos\"},{\"campo\":\"Estado\",\"antes\":null,\"despues\":\"Activa\"}]', '127.0.0.1', '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(94, 1, 'Creación', 'Actividades', 'Creó la actividad «Salud Mental»', '[{\"campo\":\"Tipo de actividad\",\"antes\":null,\"despues\":\"Otra actividad\"},{\"campo\":\"C\\u00f3digo\",\"antes\":null,\"despues\":\"AG-SALUD-MENTAL\"},{\"campo\":\"Nombre\",\"antes\":null,\"despues\":\"Salud Mental\"},{\"campo\":\"Estado\",\"antes\":null,\"despues\":\"Activa\"}]', '127.0.0.1', '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(95, 1, 'Creación', 'Actividades', 'Creó la actividad «Ingreso/Control Multimorbilidad»', '[{\"campo\":\"Tipo de actividad\",\"antes\":null,\"despues\":\"Otra actividad\"},{\"campo\":\"C\\u00f3digo\",\"antes\":null,\"despues\":\"AG-INGRESO-CONTROL-MULTIMOR\"},{\"campo\":\"Nombre\",\"antes\":null,\"despues\":\"Ingreso\\/Control Multimorbilidad\"},{\"campo\":\"Estado\",\"antes\":null,\"despues\":\"Activa\"}]', '127.0.0.1', '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(96, 1, 'Creación', 'Actividades', 'Creó la actividad «Pausa Activa»', '[{\"campo\":\"Tipo de actividad\",\"antes\":null,\"despues\":\"Otra actividad\"},{\"campo\":\"C\\u00f3digo\",\"antes\":null,\"despues\":\"AG-PAUSA-ACTIVA\"},{\"campo\":\"Nombre\",\"antes\":null,\"despues\":\"Pausa Activa\"},{\"campo\":\"Estado\",\"antes\":null,\"despues\":\"Activa\"}]', '127.0.0.1', '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(97, 1, 'Creación', 'Actividades', 'Creó la actividad «Tutoria»', '[{\"campo\":\"Tipo de actividad\",\"antes\":null,\"despues\":\"Otra actividad\"},{\"campo\":\"C\\u00f3digo\",\"antes\":null,\"despues\":\"AG-TUTORIA\"},{\"campo\":\"Nombre\",\"antes\":null,\"despues\":\"Tutoria\"},{\"campo\":\"Estado\",\"antes\":null,\"despues\":\"Activa\"}]', '127.0.0.1', '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(98, 1, 'Creación', 'Actividades', 'Creó la actividad «Consejeria Familiar»', '[{\"campo\":\"Tipo de actividad\",\"antes\":null,\"despues\":\"Otra actividad\"},{\"campo\":\"C\\u00f3digo\",\"antes\":null,\"despues\":\"AG-CONSEJERIA-FAMILIAR\"},{\"campo\":\"Nombre\",\"antes\":null,\"despues\":\"Consejeria Familiar\"},{\"campo\":\"Estado\",\"antes\":null,\"despues\":\"Activa\"}]', '127.0.0.1', '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(99, 1, 'Creación', 'Actividades', 'Creó la actividad «Ingreso Salud Mental»', '[{\"campo\":\"Tipo de actividad\",\"antes\":null,\"despues\":\"Otra actividad\"},{\"campo\":\"C\\u00f3digo\",\"antes\":null,\"despues\":\"AG-INGRESO-SALUD-MENTAL\"},{\"campo\":\"Nombre\",\"antes\":null,\"despues\":\"Ingreso Salud Mental\"},{\"campo\":\"Estado\",\"antes\":null,\"despues\":\"Activa\"}]', '127.0.0.1', '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(100, 1, 'Creación', 'Actividades', 'Creó la actividad «Control ECICEP»', '[{\"campo\":\"Tipo de actividad\",\"antes\":null,\"despues\":\"Otra actividad\"},{\"campo\":\"C\\u00f3digo\",\"antes\":null,\"despues\":\"AG-CONTROL-ECICEP\"},{\"campo\":\"Nombre\",\"antes\":null,\"despues\":\"Control ECICEP\"},{\"campo\":\"Estado\",\"antes\":null,\"despues\":\"Activa\"}]', '127.0.0.1', '2026-11-27 22:01:11', '2026-11-27 22:01:11'),
(101, 1, 'Creación', 'Actividades', 'Creó la actividad «Poli Descompensado»', '[{\"campo\":\"Tipo de actividad\",\"antes\":null,\"despues\":\"Otra actividad\"},{\"campo\":\"C\\u00f3digo\",\"antes\":null,\"despues\":\"AG-POLI-DESCOMPENSADO\"},{\"campo\":\"Nombre\",\"antes\":null,\"despues\":\"Poli Descompensado\"},{\"campo\":\"Estado\",\"antes\":null,\"despues\":\"Activa\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(102, 1, 'Creación', 'Actividades', 'Creó la actividad «Preparacion Box»', '[{\"campo\":\"Tipo de actividad\",\"antes\":null,\"despues\":\"Otra actividad\"},{\"campo\":\"C\\u00f3digo\",\"antes\":null,\"despues\":\"AG-PREPARACION-BOX\"},{\"campo\":\"Nombre\",\"antes\":null,\"despues\":\"Preparacion Box\"},{\"campo\":\"Estado\",\"antes\":null,\"despues\":\"Activa\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(103, 1, 'Creación', 'Actividades', 'Creó la actividad «Ecografia Renal y prostatica»', '[{\"campo\":\"Tipo de actividad\",\"antes\":null,\"despues\":\"Otra actividad\"},{\"campo\":\"C\\u00f3digo\",\"antes\":null,\"despues\":\"AG-ECOGRAFIA-RENAL-Y-PROSTA\"},{\"campo\":\"Nombre\",\"antes\":null,\"despues\":\"Ecografia Renal y prostatica\"},{\"campo\":\"Estado\",\"antes\":null,\"despues\":\"Activa\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(104, 1, 'Creación', 'Actividades', 'Creó la actividad «Ecografia Renal»', '[{\"campo\":\"Tipo de actividad\",\"antes\":null,\"despues\":\"Otra actividad\"},{\"campo\":\"C\\u00f3digo\",\"antes\":null,\"despues\":\"AG-ECOGRAFIA-RENAL\"},{\"campo\":\"Nombre\",\"antes\":null,\"despues\":\"Ecografia Renal\"},{\"campo\":\"Estado\",\"antes\":null,\"despues\":\"Activa\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(105, 1, 'Creación', 'Actividades', 'Creó la actividad «Limpieza Box»', '[{\"campo\":\"Tipo de actividad\",\"antes\":null,\"despues\":\"Otra actividad\"},{\"campo\":\"C\\u00f3digo\",\"antes\":null,\"despues\":\"AG-LIMPIEZA-BOX\"},{\"campo\":\"Nombre\",\"antes\":null,\"despues\":\"Limpieza Box\"},{\"campo\":\"Estado\",\"antes\":null,\"despues\":\"Activa\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(106, 1, 'Creación', 'Actividades', 'Creó la actividad «Tutoria (SAR)»', '[{\"campo\":\"Tipo de actividad\",\"antes\":null,\"despues\":\"Otra actividad\"},{\"campo\":\"C\\u00f3digo\",\"antes\":null,\"despues\":\"AG-TUTORIA-SAR\"},{\"campo\":\"Nombre\",\"antes\":null,\"despues\":\"Tutoria (SAR)\"},{\"campo\":\"Estado\",\"antes\":null,\"despues\":\"Activa\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(107, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Lunes 08:00–09:00, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Morbilidad\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Lunes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"08:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"09:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"3\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(108, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Lunes 09:00–10:00, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Control SM\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Lunes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"09:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"10:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"2\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(109, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Lunes 10:00–13:00, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"PSCV\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Lunes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"10:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"13:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"4\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(110, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Lunes 14:00–17:00, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Padi Paliativos\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Lunes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"14:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"17:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"2\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(111, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Martes 08:00–09:00, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Morbilidad\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Martes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"08:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"09:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"3\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(112, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Martes 09:00–10:00, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Salud Mental\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Martes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"09:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"10:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"2\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(113, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Martes 10:00–13:00, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Ingreso\\/Control Multimorbilidad\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Martes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"10:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"13:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"3\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(114, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Martes 14:00–16:15, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"PSCV\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Martes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"14:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"16:15\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"3\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(115, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Martes 16:15–16:45, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Control SM\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Martes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"16:15\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"16:45\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"1\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(116, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Martes 16:45–17:00, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Pausa Activa\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Martes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"16:45\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"17:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"1\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(117, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Miércoles 08:00–11:00, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Tutoria\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Mi\\u00e9rcoles\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"08:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"11:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"3\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(118, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Miércoles 11:00–13:00, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Consejeria Familiar\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Mi\\u00e9rcoles\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"11:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"13:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"2\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(119, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Miércoles 14:00–15:00, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Ingreso Salud Mental\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Mi\\u00e9rcoles\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"14:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"15:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"1\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(120, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Miércoles 15:00–17:00, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Control ECICEP\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Mi\\u00e9rcoles\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"15:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"17:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"2\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(121, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Jueves 08:00–09:00, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Morbilidad\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Jueves\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"08:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"09:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"3\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(122, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Jueves 09:00–10:00, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Ingreso Salud Mental\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Jueves\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"09:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"10:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"1\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(123, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Jueves 10:00–13:00, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"PSCV\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Jueves\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"10:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"13:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"4\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(124, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Jueves 14:00–15:00, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Poli Descompensado\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Jueves\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"14:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"15:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"3\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(125, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Jueves 15:00–16:00, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Control SM\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Jueves\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"15:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"16:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"2\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(126, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Jueves 16:00–16:45, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"PSCV\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Jueves\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"16:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"16:45\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"1\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(127, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Jueves 16:45–17:00, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Pausa Activa\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Jueves\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"16:45\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"17:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"1\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(128, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Viernes 08:00–08:15, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Preparacion Box\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Viernes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"08:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"08:15\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"1\"},{\"campo\":\"Observaci\\u00f3n\",\"antes\":null,\"despues\":\"Abrir box ecografo, prenderlo, realizar e imprimir consentimientos informados\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(129, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Viernes 08:15–09:45, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Ecografia Renal y prostatica\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Viernes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"08:15\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"09:45\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"2\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(130, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Viernes 09:45–12:45, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Ecografia Renal\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Viernes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"09:45\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"12:45\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"6\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(131, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Viernes 12:45–13:00, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Limpieza Box\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Viernes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"12:45\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"13:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"1\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(132, 1, 'Creación', 'Agendas', 'Creó el bloque de agenda de Prueba Revisión QAS (Viernes 14:00–16:00, Diciembre 2026)', '[{\"campo\":\"Usuario\",\"antes\":null,\"despues\":\"Prueba Revisi\\u00f3n QAS\"},{\"campo\":\"Actividad id\",\"antes\":null,\"despues\":\"Tutoria (SAR)\"},{\"campo\":\"A\\u00f1o\",\"antes\":null,\"despues\":\"2026\"},{\"campo\":\"Mes\",\"antes\":null,\"despues\":\"Diciembre\"},{\"campo\":\"D\\u00eda de la semana\",\"antes\":null,\"despues\":\"Viernes\"},{\"campo\":\"Hora de inicio\",\"antes\":null,\"despues\":\"14:00\"},{\"campo\":\"Hora de t\\u00e9rmino\",\"antes\":null,\"despues\":\"16:00\"},{\"campo\":\"Cupos\",\"antes\":null,\"despues\":\"2\"}]', '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(133, 1, 'Importación', 'Agendas', 'Cargó la agenda DAS de Prueba Revisión QAS para diciembre 2026 (26 bloques)', NULL, '127.0.0.1', '2026-11-27 22:01:12', '2026-11-27 22:01:12'),
(134, 1, 'Cierre de sesión', 'Sesión', 'Cerró sesión', NULL, '127.0.0.1', '2026-11-27 22:01:40', '2026-11-27 22:01:40'),
(135, 3, 'Inicio de sesión', 'Sesión', 'Inició sesión en el sistema', NULL, '127.0.0.1', '2026-11-27 22:01:50', '2026-11-27 22:01:50');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-notificaciones_revision_vencimientos', 'b:1;', 1795809140);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuraciones`
--

CREATE TABLE `configuraciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `clave` varchar(255) NOT NULL,
  `valor` varchar(255) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `configuraciones`
--

INSERT INTO `configuraciones` (`id`, `clave`, `valor`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'semaforo_umbral_amarillo', '50', 'Cumplimiento mínimo (%) para dejar de estar en rojo', '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(2, 'semaforo_umbral_verde', '80', 'Cumplimiento (%) desde el cual el semáforo es verde', '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(3, 'alertas_correo_activo', '1', 'Enviar las alertas generadas por correo electrónico', '2026-11-17 17:35:28', '2026-11-17 17:35:28'),
(4, 'alertas_correo_destinatarios', '', 'Correos que reciben las alertas separados por coma (vacío: administradores activos)', '2026-11-17 17:35:28', '2026-11-17 17:35:28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consultas`
--

CREATE TABLE `consultas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `meta_mensual` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `realizadas` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `horas_programadas` decimal(10,2) NOT NULL DEFAULT 0.00,
  `horas_ejecutadas` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `establecimientos`
--

CREATE TABLE `establecimientos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `tipo_establecimiento_id` bigint(20) UNSIGNED DEFAULT NULL,
  `codigo` varchar(30) DEFAULT NULL,
  `comuna` varchar(80) DEFAULT NULL,
  `direccion` varchar(120) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `establecimientos`
--

INSERT INTO `establecimientos` (`id`, `nombre`, `tipo_establecimiento_id`, `codigo`, `comuna`, `direccion`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'CESFAM Alcalde León Portus Govinden', 1, NULL, NULL, NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(2, 'CESFAM Paulina Avendaño Pereda', 1, NULL, NULL, NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(3, 'CESFAM Los Cerros de Talcahuano', 1, NULL, NULL, NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(4, 'CESFAM San Vicente', 1, NULL, NULL, NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(5, 'CECOSF Los Lobos - La Gloria', 2, NULL, NULL, NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(6, 'CECOSF Villa Centinela', 2, NULL, NULL, NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(7, 'CECOSF Libertad - Gaete', 2, NULL, NULL, NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(8, 'CECOSF Esmeralda', 2, NULL, NULL, NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(9, 'CECOSF 8 de Mayo', 2, NULL, NULL, NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(10, 'Laboratorio Comunal', 3, NULL, NULL, NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(11, 'UAPO', 4, NULL, NULL, NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(12, 'SAR', 5, NULL, NULL, NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(13, 'Posta de Salud Rural', 6, NULL, NULL, NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(14, 'Clínicas Dentales Municipales', 7, NULL, NULL, NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(15, 'Sala ADRI', 8, NULL, NULL, NULL, 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_09_14_182335_create_sessions_table', 1),
(5, '2026_09_14_184555_create_usuarios_table', 1),
(6, '2026_09_16_184834_add_estado_to_usuarios_table', 1),
(7, '2026_09_24_175513_create_consultas_table', 1),
(8, '2026_09_24_184011_add_usuario_id_to_consultas_table', 1),
(9, '2026_09_24_185445_add_meta_mensual_to_consultas_table', 1),
(10, '2026_09_24_192153_add_realizadas_to_consultas_table', 1),
(11, '2026_10_13_151349_agregar_foto_perfil_a_usuarios_table', 1),
(12, '2026_10_13_155416_add_establecimiento_to_usuarios_table', 1),
(13, '2026_10_13_221609_create_asignacion_horas_table', 1),
(14, '2026_10_16_194651_add_nombre_to_asignacion_horas_table', 1),
(15, '2026_10_18_120000_create_bitacoras_table', 1),
(16, '2026_10_23_120000_create_notificaciones_table', 1),
(17, '2026_10_26_120000_create_configuraciones_table', 1),
(18, '2026_10_26_130000_create_reglas_alerta_table', 1),
(19, '2026_10_27_110000_create_establecimientos_table', 1),
(20, '2026_10_27_120000_create_tipos_actividad_table', 1),
(21, '2026_10_27_120100_create_actividades_table', 1),
(22, '2026_10_27_120200_add_actividad_id_to_asignacion_horas_table', 1),
(23, '2026_10_27_120300_replace_asignacion_unique_with_actividad', 1),
(24, '2026_10_27_120400_make_actividad_id_required_on_asignacion_horas', 1),
(25, '2026_10_27_120500_drop_nombre_from_asignacion_horas_table', 1),
(26, '2026_10_29_120000_add_email_and_establecimiento_id_to_usuarios_table', 1),
(27, '2026_10_29_120100_add_horas_to_consultas_table', 1),
(28, '2026_11_05_150000_add_catalogo_profesional_to_usuarios_table', 2),
(29, '2026_11_05_150100_create_tipos_establecimiento_table', 2),
(30, '2026_11_05_150200_add_catalogo_to_establecimientos_table', 2),
(31, '2026_11_09_100000_create_alertas_generadas_table', 2),
(32, '2026_11_12_120000_create_agendas_table', 2),
(33, '2026_11_12_130000_drop_establecimiento_from_agendas_table', 2),
(34, '2026_11_18_100000_create_registros_horas_table', 3),
(35, '2026_11_18_120000_add_fecha_to_agendas_table', 4),
(36, '2026_11_26_120000_add_observacion_to_agendas_table', 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notificaciones`
--

CREATE TABLE `notificaciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` bigint(20) UNSIGNED NOT NULL,
  `tipo` varchar(30) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `mensaje` varchar(255) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `referencia_tipo` varchar(50) DEFAULT NULL,
  `referencia_id` bigint(20) UNSIGNED DEFAULT NULL,
  `leida_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `notificaciones`
--

INSERT INTO `notificaciones` (`id`, `usuario_id`, `tipo`, `titulo`, `mensaje`, `url`, `referencia_tipo`, `referencia_id`, `leida_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'asignada', 'Nueva tarea asignada', 'Se te asignó la tarea «Consulta de psicología»: 8 h para noviembre 2026, con fecha límite el 09/11/2026.', 'http://127.0.0.1:8000/mis-consultas', 'asignacion_horas', 3, NULL, '2026-11-04 20:48:49', '2026-11-04 20:48:49'),
(2, 2, 'aviso_semana', 'Queda una semana', 'Tu tarea «Consulta de psicología» termina el 09/11/2026 (en 5 días). Llevas 0 h de 8 h (0%).', 'http://127.0.0.1:8000/mis-consultas', 'asignacion_horas', 3, NULL, '2026-11-04 20:48:49', '2026-11-04 20:48:49'),
(3, 1, 'por_vencer', 'Tarea por vencer', 'La tarea «Consulta de psicología» de Daniela Soto vence en 3 días (09/11/2026) y lleva 0%.', 'http://127.0.0.1:8000/asignacion-horas', 'asignacion_horas', 3, '2026-11-09 20:32:58', '2026-11-06 15:51:34', '2026-11-09 20:32:58'),
(4, 2, 'por_vencer', 'Tu tarea está por vencer', 'Tu tarea «Consulta de psicología» vence en 3 días (09/11/2026). Llevas 0 h de 8 h (0%).', 'http://127.0.0.1:8000/mis-consultas', 'asignacion_horas', 3, NULL, '2026-11-06 15:51:34', '2026-11-06 15:51:34'),
(5, 1, 'vencida', 'Tarea vencida', 'La tarea «Consulta de psicología» de Daniela Soto venció el 09/11/2026 sin completarse (0%).', 'http://127.0.0.1:8000/asignacion-horas', 'asignacion_horas', 3, '2026-11-13 14:52:31', '2026-11-10 20:22:48', '2026-11-13 14:52:31'),
(6, 2, 'aviso_semana', 'Queda una semana', 'Tu tarea «Control de crónico» termina el 20/11/2026 (en 7 días). Llevas 0 h de 10 h (0%).', 'http://127.0.0.1:8000/mis-consultas', 'asignacion_horas', 2, NULL, '2026-11-13 14:52:11', '2026-11-13 14:52:11'),
(7, 3, 'asignada', 'Nueva tarea asignada', 'Se te asignó la tarea «Consulta de enfermería»: 10 h para noviembre 2026, con fecha límite el 20/11/2026.', 'http://127.0.0.1:8000/mis-consultas', 'asignacion_horas', 4, NULL, '2026-11-16 19:46:42', '2026-11-16 19:46:42'),
(8, 3, 'aviso_semana', 'Queda una semana', 'Tu tarea «Consulta de enfermería» termina el 20/11/2026 (en 4 días). Llevas 0 h de 10 h (0%).', 'http://127.0.0.1:8000/mis-consultas', 'asignacion_horas', 4, NULL, '2026-11-16 19:46:42', '2026-11-16 19:46:42'),
(9, 3, 'asignada', 'Nueva tarea asignada', 'Se te asignó la tarea «Consulta médica»: 0 h para noviembre 2026, con fecha límite el 10/11/2026.', 'http://127.0.0.1:8000/mis-consultas', 'asignacion_horas', 5, NULL, '2026-11-16 19:46:52', '2026-11-16 19:46:52'),
(10, 1, 'vencida', 'Tarea vencida', 'La tarea «Consulta médica» de Prueba Revisión QAS venció el 10/11/2026 sin completarse (0%).', 'http://127.0.0.1:8000/asignacion-horas', 'asignacion_horas', 5, NULL, '2026-11-16 19:46:52', '2026-11-16 19:46:52'),
(11, 1, 'completada', 'Tarea completada', 'Prueba Revisión QAS completó la tarea «Consulta médica» (9 h de 6 h).', 'http://127.0.0.1:8000/asignacion-horas', 'asignacion_horas', 5, NULL, '2026-11-16 19:47:12', '2026-11-16 19:47:12'),
(12, 1, 'por_vencer', 'Tarea por vencer', 'La tarea «Control de crónico» de Daniela Soto vence en 3 días (20/11/2026) y lleva 0%.', 'http://127.0.0.1:8000/asignacion-horas', 'asignacion_horas', 2, NULL, '2026-11-17 17:35:47', '2026-11-17 17:35:47'),
(13, 2, 'por_vencer', 'Tu tarea está por vencer', 'Tu tarea «Control de crónico» vence en 3 días (20/11/2026). Llevas 0 h de 10 h (0%).', 'http://127.0.0.1:8000/mis-consultas', 'asignacion_horas', 2, NULL, '2026-11-17 17:35:47', '2026-11-17 17:35:47'),
(14, 1, 'por_vencer', 'Tarea por vencer', 'La tarea «Consulta de enfermería» de Prueba Revisión QAS vence en 3 días (20/11/2026) y lleva 35%.', 'http://127.0.0.1:8000/asignacion-horas', 'asignacion_horas', 4, NULL, '2026-11-17 17:35:47', '2026-11-17 17:35:47'),
(15, 3, 'por_vencer', 'Tu tarea está por vencer', 'Tu tarea «Consulta de enfermería» vence en 3 días (20/11/2026). Llevas 3,5 h de 10 h (35%).', 'http://127.0.0.1:8000/mis-consultas', 'asignacion_horas', 4, NULL, '2026-11-17 17:35:47', '2026-11-17 17:35:47'),
(16, 2, 'aviso_semana', 'Queda una semana', 'Tu tarea «Consulta médica» termina el 30/11/2026 (en 6 días). Llevas 4 h de 20 h (20%).', 'http://127.0.0.1:8000/mis-consultas', 'asignacion_horas', 1, NULL, '2026-11-24 21:57:49', '2026-11-24 21:57:49'),
(17, 1, 'vencida', 'Tarea vencida', 'La tarea «Control de crónico» de Daniela Soto venció el 20/11/2026 sin completarse (0%).', 'http://127.0.0.1:8000/asignacion-horas', 'asignacion_horas', 2, NULL, '2026-11-24 21:57:49', '2026-11-24 21:57:49'),
(18, 1, 'vencida', 'Tarea vencida', 'La tarea «Consulta de enfermería» de Prueba Revisión QAS venció el 20/11/2026 sin completarse (35%).', 'http://127.0.0.1:8000/asignacion-horas', 'asignacion_horas', 4, NULL, '2026-11-24 21:57:49', '2026-11-24 21:57:49'),
(19, 3, 'asignada', 'Nueva tarea asignada', 'Se te asignó la tarea «Taller y educación grupal»: 4 h para noviembre 2026, con fecha límite el 30/11/2026.', 'http://127.0.0.1:8000/mis-consultas', 'asignacion_horas', 6, NULL, '2026-11-24 21:58:19', '2026-11-24 21:58:19'),
(20, 3, 'aviso_semana', 'Queda una semana', 'Tu tarea «Taller y educación grupal» termina el 30/11/2026 (en 6 días). Llevas 0 h de 4 h (0%).', 'http://127.0.0.1:8000/mis-consultas', 'asignacion_horas', 6, NULL, '2026-11-24 21:58:19', '2026-11-24 21:58:19'),
(21, 1, 'completada', 'Tarea completada', 'Prueba Revisión QAS completó la tarea «Taller y educación grupal» (4 h de 4 h).', 'http://127.0.0.1:8000/asignacion-horas', 'asignacion_horas', 6, NULL, '2026-11-24 22:02:00', '2026-11-24 22:02:00'),
(22, 1, 'completada', 'Tarea completada', 'Prueba Revisión QAS completó la tarea «Consulta de enfermería» (10 h de 10 h).', 'http://127.0.0.1:8000/asignacion-horas', 'asignacion_horas', 4, NULL, '2026-11-24 22:02:18', '2026-11-24 22:02:18'),
(23, 3, 'mes_cumplido', '¡Cumpliste tus horas del mes!', 'Completaste las 20 h programadas de noviembre 2026 en tus 3 tareas. ¡Buen trabajo!', 'http://127.0.0.1:8000/registro-diario', 'cumplimiento_mensual', 202611, NULL, '2026-11-24 22:02:18', '2026-11-24 22:02:18'),
(24, 1, 'mes_cumplido', 'Profesional cumplió sus horas del mes', 'Prueba Revisión QAS completó las 20 h programadas de noviembre 2026.', 'http://127.0.0.1:8000/asignacion-horas', 'mes_cumplido_202611', 3, NULL, '2026-11-24 22:02:18', '2026-11-24 22:02:18'),
(25, 1, 'brecha_mensual', 'Brecha mensual alta', 'El profesional Daniela Soto registra una brecha de 89,5% en noviembre 2026 (38,0 h programadas vs. 4,0 h ejecutadas).', 'http://127.0.0.1:8000/dashboard?mes=11&anio=2026', 'brecha_mensual_2026_11', 2, NULL, '2026-11-24 22:03:52', '2026-11-24 22:03:52'),
(26, 1, 'establecimiento_bajo', 'Establecimiento bajo el umbral', 'El establecimiento CESFAM Alcalde León Portus Govinden registra 10,5% de cumplimiento en noviembre 2026 (umbral 50,0%).', 'http://127.0.0.1:8000/dashboard?establecimiento_id=1&mes=11&anio=2026', 'establecimiento_bajo_2026_11', 1, NULL, '2026-11-24 22:03:52', '2026-11-24 22:03:52'),
(27, 1, 'por_vencer', 'Tarea por vencer', 'La tarea «Consulta médica» de Daniela Soto vence en 3 días (30/11/2026) y lleva 20%.', 'http://127.0.0.1:8000/asignacion-horas', 'asignacion_horas', 1, NULL, '2026-11-27 21:55:31', '2026-11-27 21:55:31'),
(28, 2, 'por_vencer', 'Tu tarea está por vencer', 'Tu tarea «Consulta médica» vence en 3 días (30/11/2026). Llevas 4 h de 20 h (20%).', 'http://127.0.0.1:8000/mis-consultas', 'asignacion_horas', 1, NULL, '2026-11-27 21:55:31', '2026-11-27 21:55:31');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `registros_horas`
--

CREATE TABLE `registros_horas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` bigint(20) UNSIGNED NOT NULL,
  `asignacion_hora_id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `horas` decimal(5,2) NOT NULL,
  `comentario` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `registros_horas`
--

INSERT INTO `registros_horas` (`id`, `usuario_id`, `asignacion_hora_id`, `fecha`, `horas`, `comentario`, `created_at`, `updated_at`) VALUES
(1, 3, 4, '2026-11-24', 3.00, 'Prueba de registro diario', '2026-11-24 22:02:00', '2026-11-24 22:02:00'),
(2, 3, 6, '2026-11-24', 4.00, 'Prueba de registro diario', '2026-11-24 22:02:00', '2026-11-24 22:02:00'),
(3, 3, 4, '2026-11-23', 3.50, NULL, '2026-11-24 22:02:18', '2026-11-24 22:02:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reglas_alerta`
--

CREATE TABLE `reglas_alerta` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `clave` varchar(50) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `tipo` varchar(50) NOT NULL,
  `parametros` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`parametros`)),
  `activa` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `reglas_alerta`
--

INSERT INTO `reglas_alerta` (`id`, `clave`, `nombre`, `descripcion`, `tipo`, `parametros`, `activa`, `created_at`, `updated_at`) VALUES
(1, 'tarea_por_vencer', 'Tarea por vencer', 'Avisa cuando una tarea pendiente se acerca a su fecha límite.', 'por_vencer', '{\"dias\":3}', 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(2, 'tarea_vencida', 'Tarea vencida', 'Avisa cuando una tarea no se completó y ya pasó su fecha límite.', 'vencida', '[]', 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(3, 'brecha_mensual', 'Brecha mensual por profesional', 'Avisa cuando la brecha de horas de un profesional supera el umbral en el período evaluado.', 'brecha_mensual', '{\"umbral\":20}', 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(4, 'establecimiento_bajo', 'Establecimiento bajo el umbral', 'Avisa cuando el cumplimiento agregado de un establecimiento queda bajo el umbral en el período evaluado.', 'establecimiento_bajo', '{\"umbral\":50}', 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(5, 'sin_ejecucion', 'Profesional sin horas ejecutadas', 'Avisa cuando un profesional acumula varios meses cerrados con programación y cero horas ejecutadas.', 'sin_ejecucion', '{\"meses\":2}', 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` text NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('XVjZJvkyb2tMhFwWmSCezNRyUk1h8xGOGSAhBf0D', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/6.28899.6 Chrome/156.0.8078.100 Safari/537.36 MSIX', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoieWdyZkEzVGJRdmphN3hYYkhqaHNta3k3cHh1YVN1aXczVEx5Z2ZIWiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yZWdpc3Ryby1kaWFyaW8iO3M6NToicm91dGUiO3M6MjE6InJlZ2lzdHJvLWRpYXJpby5pbmRleCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM7fQ==', 1795808850);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_actividad`
--

CREATE TABLE `tipos_actividad` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `codigo` varchar(30) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipos_actividad`
--

INSERT INTO `tipos_actividad` (`id`, `codigo`, `nombre`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'consulta_medica', 'Consulta médica', 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(2, 'consulta_profesional', 'Consulta profesional', 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(3, 'prestacion_preventiva', 'Prestación preventiva', 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(4, 'procedimiento', 'Procedimiento', 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(5, 'taller', 'Taller y educación grupal', 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(6, 'capacitacion', 'Capacitación', 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23'),
(7, 'otra', 'Otra actividad', 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_establecimiento`
--

CREATE TABLE `tipos_establecimiento` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `codigo` varchar(30) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipos_establecimiento`
--

INSERT INTO `tipos_establecimiento` (`id`, `codigo`, `nombre`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'cesfam', 'CESFAM', 1, '2026-11-17 17:35:28', '2026-11-17 17:35:28'),
(2, 'cecosf', 'CECOSF', 1, '2026-11-17 17:35:28', '2026-11-17 17:35:28'),
(3, 'laboratorio', 'Laboratorio clínico', 1, '2026-11-17 17:35:28', '2026-11-17 17:35:28'),
(4, 'uapo', 'UAPO', 1, '2026-11-17 17:35:28', '2026-11-17 17:35:28'),
(5, 'sar', 'SAR', 1, '2026-11-17 17:35:28', '2026-11-17 17:35:28'),
(6, 'posta', 'Posta rural', 1, '2026-11-17 17:35:28', '2026-11-17 17:35:28'),
(7, 'dental', 'Clínica dental', 1, '2026-11-17 17:35:28', '2026-11-17 17:35:28'),
(8, 'adri', 'Sala ADRI', 1, '2026-11-17 17:35:28', '2026-11-17 17:35:28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `apellido` varchar(255) NOT NULL,
  `rut` varchar(255) NOT NULL,
  `usuario` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `rol` varchar(255) NOT NULL DEFAULT 'Usuario',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `apellido` varchar(255) NOT NULL,
  `rut` varchar(255) NOT NULL,
  `usuario` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `rol` varchar(255) NOT NULL DEFAULT 'Usuario',
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL,
  `establecimiento` varchar(255) DEFAULT NULL,
  `establecimiento_id` bigint(20) UNSIGNED DEFAULT NULL,
  `profesion` varchar(80) DEFAULT NULL,
  `especialidad` varchar(100) DEFAULT NULL,
  `horas_semana` tinyint(3) UNSIGNED DEFAULT NULL,
  `disponibilidad` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`disponibilidad`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellido`, `rut`, `usuario`, `email`, `password`, `rol`, `estado`, `created_at`, `updated_at`, `foto_perfil`, `establecimiento`, `establecimiento_id`, `profesion`, `especialidad`, `horas_semana`, `disponibilidad`) VALUES
(1, 'Administrador', 'DAS', '15432198-K', 'admin', 'admin@dastalcahuano.cl', '$2y$12$MQ1qD8sk2TEqRrY49UMgW.I4tWW1VH5gmovtn.yYjmvAPTfBURicu', 'Administrador', 1, '2026-11-03 21:39:23', '2026-11-03 21:39:23', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 'Daniela', 'Soto', '16789234-5', 'dsoto', 'dsoto@dastalcahuano.cl', '$2y$12$OI8Ou7fHx3cQ9yf48.749u98AQbWLPKfq/3PHdeKkCK17NoShf0YK', 'Usuario', 1, '2026-11-03 21:47:46', '2026-11-03 21:47:46', NULL, NULL, 1, NULL, NULL, NULL, NULL),
(3, 'Prueba', 'Revisión QAS', '21111111-9', 'prueba.qas', 'prueba.qas@dastalcahuano.cl', '$2y$12$7qbdRsXonbDTmz3vRQ4lT.xZJjoWsuCzxyTHxAIyUj9NzurvsBaJG', 'Usuario', 1, '2026-11-16 19:46:19', '2026-11-16 19:48:52', NULL, NULL, 4, NULL, NULL, NULL, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `actividades`
--
ALTER TABLE `actividades`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `actividades_codigo_unique` (`codigo`),
  ADD UNIQUE KEY `actividades_nombre_unique` (`nombre`),
  ADD KEY `actividades_tipo_actividad_id_index` (`tipo_actividad_id`),
  ADD KEY `actividades_establecimiento_id_index` (`establecimiento_id`);

--
-- Indices de la tabla `agendas`
--
ALTER TABLE `agendas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `agendas_actividad_id_foreign` (`actividad_id`),
  ADD KEY `agendas_anio_mes_index` (`anio`,`mes`),
  ADD KEY `agendas_usuario_periodo_fecha_index` (`usuario_id`,`anio`,`mes`,`fecha`);

--
-- Indices de la tabla `alertas_generadas`
--
ALTER TABLE `alertas_generadas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `alertas_generadas_regla_id_foreign` (`regla_id`),
  ADD KEY `alertas_generadas_tipo_created_at_index` (`tipo`,`created_at`),
  ADD KEY `alertas_generadas_referencia_index` (`referencia`);

--
-- Indices de la tabla `asignacion_horas`
--
ALTER TABLE `asignacion_horas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `asignacion_usuario_actividad_periodo_unico` (`usuario_id`,`actividad_id`,`mes`,`anio`),
  ADD KEY `asignacion_horas_actividad_id_foreign` (`actividad_id`);

--
-- Indices de la tabla `bitacoras`
--
ALTER TABLE `bitacoras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bitacoras_usuario_id_foreign` (`usuario_id`),
  ADD KEY `bitacoras_modulo_accion_index` (`modulo`,`accion`),
  ADD KEY `bitacoras_created_at_index` (`created_at`);

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indices de la tabla `configuraciones`
--
ALTER TABLE `configuraciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `configuraciones_clave_unique` (`clave`);

--
-- Indices de la tabla `consultas`
--
ALTER TABLE `consultas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `consultas_usuario_id_foreign` (`usuario_id`);

--
-- Indices de la tabla `establecimientos`
--
ALTER TABLE `establecimientos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `establecimientos_nombre_unique` (`nombre`),
  ADD UNIQUE KEY `establecimientos_codigo_unique` (`codigo`),
  ADD KEY `establecimientos_tipo_establecimiento_id_foreign` (`tipo_establecimiento_id`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indices de la tabla `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notificaciones_usuario_id_leida_at_index` (`usuario_id`,`leida_at`),
  ADD KEY `notificaciones_referencia_tipo_referencia_id_tipo_index` (`referencia_tipo`,`referencia_id`,`tipo`);

--
-- Indices de la tabla `registros_horas`
--
ALTER TABLE `registros_horas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `registros_horas_asignacion_hora_id_foreign` (`asignacion_hora_id`),
  ADD KEY `registros_horas_usuario_id_fecha_index` (`usuario_id`,`fecha`);

--
-- Indices de la tabla `reglas_alerta`
--
ALTER TABLE `reglas_alerta`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reglas_alerta_clave_unique` (`clave`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `tipos_actividad`
--
ALTER TABLE `tipos_actividad`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tipos_actividad_codigo_unique` (`codigo`);

--
-- Indices de la tabla `tipos_establecimiento`
--
ALTER TABLE `tipos_establecimiento`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tipos_establecimiento_codigo_unique` (`codigo`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_rut_unique` (`rut`),
  ADD UNIQUE KEY `users_usuario_unique` (`usuario`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuarios_rut_unique` (`rut`),
  ADD UNIQUE KEY `usuarios_usuario_unique` (`usuario`),
  ADD UNIQUE KEY `usuarios_email_unique` (`email`),
  ADD KEY `usuarios_establecimiento_id_foreign` (`establecimiento_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `actividades`
--
ALTER TABLE `actividades`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT de la tabla `agendas`
--
ALTER TABLE `agendas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT de la tabla `alertas_generadas`
--
ALTER TABLE `alertas_generadas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `asignacion_horas`
--
ALTER TABLE `asignacion_horas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `bitacoras`
--
ALTER TABLE `bitacoras`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=136;

--
-- AUTO_INCREMENT de la tabla `configuraciones`
--
ALTER TABLE `configuraciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `consultas`
--
ALTER TABLE `consultas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `establecimientos`
--
ALTER TABLE `establecimientos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de la tabla `registros_horas`
--
ALTER TABLE `registros_horas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `reglas_alerta`
--
ALTER TABLE `reglas_alerta`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `tipos_actividad`
--
ALTER TABLE `tipos_actividad`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `tipos_establecimiento`
--
ALTER TABLE `tipos_establecimiento`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `actividades`
--
ALTER TABLE `actividades`
  ADD CONSTRAINT `actividades_establecimiento_id_foreign` FOREIGN KEY (`establecimiento_id`) REFERENCES `establecimientos` (`id`),
  ADD CONSTRAINT `actividades_tipo_actividad_id_foreign` FOREIGN KEY (`tipo_actividad_id`) REFERENCES `tipos_actividad` (`id`);

--
-- Filtros para la tabla `agendas`
--
ALTER TABLE `agendas`
  ADD CONSTRAINT `agendas_actividad_id_foreign` FOREIGN KEY (`actividad_id`) REFERENCES `actividades` (`id`),
  ADD CONSTRAINT `agendas_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `alertas_generadas`
--
ALTER TABLE `alertas_generadas`
  ADD CONSTRAINT `alertas_generadas_regla_id_foreign` FOREIGN KEY (`regla_id`) REFERENCES `reglas_alerta` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `asignacion_horas`
--
ALTER TABLE `asignacion_horas`
  ADD CONSTRAINT `asignacion_horas_actividad_id_foreign` FOREIGN KEY (`actividad_id`) REFERENCES `actividades` (`id`),
  ADD CONSTRAINT `asignacion_horas_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `bitacoras`
--
ALTER TABLE `bitacoras`
  ADD CONSTRAINT `bitacoras_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `consultas`
--
ALTER TABLE `consultas`
  ADD CONSTRAINT `consultas_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `establecimientos`
--
ALTER TABLE `establecimientos`
  ADD CONSTRAINT `establecimientos_tipo_establecimiento_id_foreign` FOREIGN KEY (`tipo_establecimiento_id`) REFERENCES `tipos_establecimiento` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD CONSTRAINT `notificaciones_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `registros_horas`
--
ALTER TABLE `registros_horas`
  ADD CONSTRAINT `registros_horas_asignacion_hora_id_foreign` FOREIGN KEY (`asignacion_hora_id`) REFERENCES `asignacion_horas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `registros_horas_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_establecimiento_id_foreign` FOREIGN KEY (`establecimiento_id`) REFERENCES `establecimientos` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
