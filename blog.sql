-- phpMyAdmin SQL Dump
-- version 4.3.13
-- http://www.phpmyadmin.net
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 22-03-2015 a las 15:48:10
-- Versión del servidor: 5.6.23
-- Versión de PHP: 5.6.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de datos: `blogdb`
--
CREATE DATABASE IF NOT EXISTS `blogdb` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `blogdb`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Miguel Angel', 'admin@blog.dev', '$2y$10$PhkpmzE3.E3YUQLqZ6D9du/fTD91dNBKU9JEDePGY3gMve7PBr/Na', '2015-02-07 10:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `posts`
--

DROP TABLE IF EXISTS `posts`;
CREATE TABLE `posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `body` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `posts`
--

INSERT INTO `posts` (`id`, `user_id`, `title`, `slug`, `body`, `created_at`, `updated_at`) VALUES
(1, 1, 'Mi primer blog en PHP', 'mi-primer-blog-en-php', 'Por fin monté mi propio blog con PHP y MySQL, sin frameworks ni CMS.\n\nLa idea es simple: una tabla de usuarios, otra de entradas y un pequeño panel para publicar. Con esto estoy practicando PDO, sesiones y validación de formularios.', '2015-02-08 11:00:00', '2015-02-08 11:00:00'),
(2, 1, 'Aprendiendo Bootstrap 3', 'aprendiendo-bootstrap-3', 'Esta semana estuve probando el grid de Bootstrap 3 y la verdad facilita mucho el maquetado responsive.\n\nLos paneles, las tablas con clases y los botones ya traen estilos decentes sin escribir casi CSS propio.', '2015-02-14 16:30:00', '2015-02-14 16:30:00'),
(3, 1, 'LESS vs SASS: mis primeras impresiones', 'less-vs-sass-mis-primeras-impresiones', 'Estuve comparando LESS y SASS para compilar el CSS de mis proyectos.\n\nLESS me resultó más fácil de instalar porque corre sobre Node sin configurar mucho. SASS parece más potente con los mixins y los extends. Por ahora me quedo con LESS en el portafolio y SASS en el tema que estoy armando.', '2015-02-21 12:00:00', '2015-02-21 12:00:00'),
(4, 1, 'PDO: consultas preparadas siempre', 'pdo-consultas-preparadas-siempre', 'Un error típico de principiante es concatenar variables en el SQL. Con PDO y consultas preparadas el problema de inyección desaparece.\n\nRegla que me puse: ningún dato del usuario entra a una consulta sin pasar por un placeholder.', '2015-02-28 17:00:00', '2015-02-28 17:00:00'),
(5, 1, 'Probando Node.js y Express', 'probando-nodejs-y-express', 'Instalé Node.js y armé mi primer servidor con Express en menos de diez líneas.\n\nSe siente raro escribir JavaScript del lado del servidor, pero el ecosistema de npm es enorme. El siguiente paso es montar una API REST de verdad.', '2015-03-07 15:00:00', '2015-03-07 15:00:00'),
(6, 1, 'jQuery sigue siendo útil', 'jquery-sigue-siendo-util', 'Con tanto framework nuevo a veces se olvida que jQuery resuelve el 90% de las cosas del día a día: AJAX, animaciones y selectores.\n\nEn este blog el scroll suave y las confirmaciones de borrado están hechas con unas pocas líneas.', '2015-03-15 10:30:00', '2015-03-15 10:30:00');

--
-- AUTO_INCREMENT para las tablas volcadas
--
ALTER TABLE `users` AUTO_INCREMENT = 2;
ALTER TABLE `posts` AUTO_INCREMENT = 7;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
