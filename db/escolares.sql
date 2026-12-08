-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 07, 2026 at 07:52 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `escolares`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `client_id` varchar(300) NOT NULL,
  `product_id` int(11) NOT NULL,
  `productname` varchar(300) NOT NULL,
  `img` varchar(300) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total` varchar(300) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `client_id` int(11) NOT NULL,
  `name` varchar(300) DEFAULT NULL,
  `lastname` varchar(300) DEFAULT NULL,
  `phone` varchar(300) DEFAULT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `email` varchar(300) DEFAULT NULL,
  `password` varchar(300) NOT NULL,
  `verify_mail` varchar(300) NOT NULL,
  `verification_code` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`client_id`, `name`, `lastname`, `phone`, `date`, `email`, `password`, `verify_mail`, `verification_code`) VALUES
(1, 'jose', '', '434434', '2026-11-29 05:08:04', 'jose@gmail.com', '$2y$15$w7QvuEMpVhU2Bp8tWtBH6.AtGEdWHWVQfeXyxGURyvzK5fdT0qvem', '', ''),
(2, 'jose', '', '3', '2026-11-29 05:08:04', 'jose20.jmmorales@gmail.com', '$2y$15$smdRgZI3NYUWL5GdHhxXE.q3NTnc3OWDfSx1iQx/yjm3ZuFJf.aQ.', '', ''),
(3, 'Luis', '', '949494', '2026-11-29 05:08:04', 'juan@gmail.com', '$2y$10$k/vu62MARn.gbGR9xYiY9eQXnaLI.BNVrCIsD/pU59iBEBJBpHGwO', '', ''),
(4, 'Deysi', 'Luis', '31313131313', '2026-11-29 05:08:04', 'deysi@gmail.com', '$2y$10$ApbMnwRbw.TLncpBnZe/veKI8Ww.c.0CjwSEAqu.mf06RCfn7yzC.', '', ''),
(5, 'Juan', '', '3456287916', '2026-11-29 05:08:04', 'juan838.gomez@gmail.com', '$2y$10$qXnWWnBOkyAHbfnZJO/kBuB.O/rFDtGdfEVyyVqiukrH5jyeAATUu', '', ''),
(6, 'mary', 'jane', '39484', '2026-11-29 05:08:04', 'mary@gmail.com', '$2y$15$HlLM2.ltGixnwx.XKxoYIuzQDaGVHOg.1hGkivRggft1muatGquEq', '', ''),
(44, 'henry', 'morales', '3233r3', '2026-11-29 05:10:30', 'jose33.cecilio@gmail.com', '$2y$15$Mfn2XN4l.a.2VKH4XwD0gu5zb5.uk.wEn8K4F8fhzFAjJMWcSK/bG', '1', '');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `payment_id` varchar(300) NOT NULL,
  `external_reference` varchar(300) NOT NULL,
  `total` int(11) NOT NULL,
  `status` varchar(300) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `client_id`, `payment_id`, `external_reference`, `total`, `status`, `created_at`) VALUES
(1, 44, '242342343243', 'CDP001', 5, 'approved', '2026-12-01 03:51:35'),
(19, 44, '232323323', 'SDSD87AS', 28, 'approved', '2026-12-05 04:57:31'),
(20, 44, '00232323323', 'SDSD87ASd', 28, 'approved', '2026-12-05 05:03:51'),
(21, 44, '002323233230', 'SDSD87ASd', 28, 'approved', '2026-12-05 05:04:20'),
(22, 44, '0002323233230', 'SDSD87ASd', 28, 'approved', '2026-12-05 05:05:03'),
(23, 44, '00023232332300', 'SDSD87ASd', 28, 'approved', '2026-12-05 05:05:40'),
(24, 44, '232320003323', 'SDSD87AS', 28, 'approved', '2026-12-06 02:31:39'),
(26, 44, '2323209093323', 'SDSD87AS', 37, 'approved', '2026-12-06 04:49:45'),
(27, 44, '193660973200', 'CDP001', 5, 'approved', '2026-12-06 04:57:51'),
(28, 44, '193661510606', 'CDP001', 8, 'approved', '2026-12-06 05:03:32'),
(29, 44, '2323230102323', 'SDSD87AS', 53, 'approved', '2026-12-07 02:28:00'),
(30, 44, '193804556772', 'ORD-20261206203522-4124', 5, 'approved', '2026-12-07 02:38:35');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(300) NOT NULL,
  `product_img` varchar(300) NOT NULL,
  `unit_price` varchar(300) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `product_img`, `unit_price`, `quantity`) VALUES
(1, 1, 2, 'lapicero', 'lapicero.jpg', '5', 2),
(2, 3, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(3, 3, 3, 'borrador', 'borrador.jpg', '8', 1),
(4, 3, 8, 'Discos', 'discos.jpg', '15', 1),
(5, 4, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(6, 4, 3, 'borrador', 'borrador.jpg', '8', 1),
(7, 4, 8, 'Discos', 'discos.jpg', '15', 1),
(8, 5, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(9, 5, 3, 'borrador', 'borrador.jpg', '8', 1),
(10, 5, 8, 'Discos', 'discos.jpg', '15', 1),
(11, 6, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(12, 6, 3, 'borrador', 'borrador.jpg', '8', 1),
(13, 6, 8, 'Discos', 'discos.jpg', '15', 1),
(14, 7, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(15, 7, 3, 'borrador', 'borrador.jpg', '8', 1),
(16, 7, 8, 'Discos', 'discos.jpg', '15', 1),
(17, 8, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(18, 8, 3, 'borrador', 'borrador.jpg', '8', 1),
(19, 8, 8, 'Discos', 'discos.jpg', '15', 1),
(20, 9, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(21, 9, 3, 'borrador', 'borrador.jpg', '8', 1),
(22, 9, 8, 'Discos', 'discos.jpg', '15', 1),
(23, 10, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(24, 10, 3, 'borrador', 'borrador.jpg', '8', 1),
(25, 10, 8, 'Discos', 'discos.jpg', '15', 1),
(26, 11, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(27, 11, 3, 'borrador', 'borrador.jpg', '8', 1),
(28, 11, 8, 'Discos', 'discos.jpg', '15', 1),
(29, 12, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(30, 12, 3, 'borrador', 'borrador.jpg', '8', 1),
(31, 12, 8, 'Discos', 'discos.jpg', '15', 1),
(32, 13, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(33, 13, 3, 'borrador', 'borrador.jpg', '8', 1),
(34, 13, 8, 'Discos', 'discos.jpg', '15', 1),
(35, 14, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(36, 14, 3, 'borrador', 'borrador.jpg', '8', 1),
(37, 14, 8, 'Discos', 'discos.jpg', '15', 1),
(38, 15, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(39, 15, 3, 'borrador', 'borrador.jpg', '8', 1),
(40, 15, 8, 'Discos', 'discos.jpg', '15', 1),
(41, 16, 2, 'Producto', '', '0', 1),
(42, 16, 3, 'Producto', '', '0', 1),
(43, 16, 8, 'Producto', '', '0', 1),
(44, 17, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(45, 17, 3, 'borrador', 'borrador.jpg', '8', 1),
(46, 17, 8, 'Discos', 'discos.jpg', '15', 1),
(47, 18, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(48, 18, 3, 'borrador', 'borrador.jpg', '8', 1),
(49, 18, 8, 'Discos', 'discos.jpg', '15', 1),
(50, 19, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(51, 19, 3, 'borrador', 'borrador.jpg', '8', 1),
(52, 19, 8, 'Discos', 'discos.jpg', '15', 1),
(53, 20, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(54, 20, 3, 'borrador', 'borrador.jpg', '8', 1),
(55, 20, 8, 'Discos', 'discos.jpg', '15', 1),
(56, 21, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(57, 21, 3, 'borrador', 'borrador.jpg', '8', 1),
(58, 21, 8, 'Discos', 'discos.jpg', '15', 1),
(59, 22, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(60, 22, 3, 'borrador', 'borrador.jpg', '8', 1),
(61, 22, 8, 'Discos', 'discos.jpg', '15', 1),
(62, 23, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(63, 23, 3, 'borrador', 'borrador.jpg', '8', 1),
(64, 23, 8, 'Discos', 'discos.jpg', '15', 1),
(65, 24, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(66, 24, 3, 'borrador', 'borrador.jpg', '8', 1),
(67, 24, 8, 'Discos', 'discos.jpg', '15', 1),
(71, 26, 1, 'lapiz', 'lapiz.jpg', '32', 1),
(72, 26, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(73, 27, 2, 'lapicero', 'lapicero.jpg', '5', 1),
(74, 28, 3, 'borrador', 'borrador.jpg', '8', 1),
(75, 29, 3, 'borrador', 'borrador.jpg', '8', 1),
(76, 29, 4, 'engrapadora', 'engrapadora.jpg', '45', 1),
(77, 30, 2, 'lapicero', 'lapicero.jpg', '5', 1);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `productname` varchar(300) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `img` varchar(300) DEFAULT NULL,
  `stock` int(11) NOT NULL,
  `total` int(11) DEFAULT NULL,
  `category` varchar(300) DEFAULT NULL,
  `offer` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `productname`, `price`, `img`, `stock`, `total`, `category`, `offer`) VALUES
(1, 'lapiz', 32, 'lapiz.jpg', 5, NULL, 'estudiantes', NULL),
(2, 'lapicero', 5, 'lapicero.jpg', 5, NULL, 'estudiantes', NULL),
(3, 'borrador', 8, 'borrador.jpg', 5, NULL, 'estudiantes', NULL),
(4, 'engrapadora', 45, 'engrapadora.jpg', 5, NULL, 'oficina', NULL),
(5, 'PC', 5000, 'pc.jpg', 5, NULL, 'oficina', NULL),
(6, '500 Hojas', 70, 'hojas.jpg', 5, NULL, 'oficina', NULL),
(7, 'Memorias USB', 200, 'usb.jpg', 5, NULL, 'electronica', NULL),
(8, 'Discos', 15, 'discos.jpg', 5, NULL, 'electronica', NULL),
(9, 'Laptop', 4800, 'laptop.jpg', 5, NULL, 'electronica', NULL),
(11, 'folder', 10, 'folder.jpg', 5, NULL, 'estudiantes', NULL),
(12, 'Caja de colores', 45, 'caja_colores.jpg', 5, NULL, 'estudiantes', NULL),
(13, 'reglas', 33, 'reglas.jpg', 5, NULL, 'oficina', NULL),
(14, 'Tinta china', 45, 'tinta.jpg', 5, NULL, 'oficina', NULL),
(15, 'diccionario', 98, 'dic.jpg', 5, NULL, 'estudiantes', NULL),
(16, 'Cartulina', 32, 'cartu.jpg', 5, NULL, 'estudiantes', NULL),
(17, 'fomi', 12, 'fomi.jpg', 5, NULL, 'estudiantes', NULL),
(18, 'tijeras', 23, 'tijeras.jpg', 5, NULL, 'estudiantes', NULL),
(19, 'sacapuntas', 11, 'sacap.jpg', 5, NULL, 'estudiantes', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `sales_id` int(11) NOT NULL,
  `transaction_key` varchar(300) NOT NULL,
  `data_paypal` text NOT NULL,
  `date_sale` datetime NOT NULL,
  `email` varchar(5000) NOT NULL,
  `total` decimal(60,0) NOT NULL,
  `status` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`sales_id`, `transaction_key`, `data_paypal`, `date_sale`, `email`, `total`, `status`) VALUES
(1, '2342343242344', '', '2024-02-21 04:37:06', 'jose33.cecilio@gmail.com', 400, 'pendiente'),
(2, '2342343242344', '', '2024-02-21 04:37:06', 'jose33.cecilio@gmail.com', 400, 'pendiente'),
(3, ':transaction_key', '', '2024-02-20 21:55:09', ':mail', 0, 'pendiente'),
(4, 'i6ih8aj64s0njpn8o92d0vafpg', '', '2024-02-20 21:57:29', 'jose33.cecilio@gmail.com', 143, 'pendiente'),
(5, 'i6ih8aj64s0njpn8o92d0vafpg', '', '2024-02-20 22:05:54', 'jose33.cecilio@gmail.com', 143, 'pendiente'),
(6, 'i6ih8aj64s0njpn8o92d0vafpg', '', '2024-02-20 22:08:54', 'jose@gmail.com', 143, 'pendiente'),
(7, 'i6ih8aj64s0njpn8o92d0vafpg', '', '2024-02-20 22:09:20', 'jose33.cecilio@gmail.com', 143, 'pendiente'),
(8, 'i6ih8aj64s0njpn8o92d0vafpg', '', '2024-02-20 22:14:03', 'juan@gmail.com', 138, 'pendiente'),
(9, 'i6ih8aj64s0njpn8o92d0vafpg', '', '2024-02-20 22:18:30', 'juan@gmail.com', 138, 'pendiente'),
(10, 'i6ih8aj64s0njpn8o92d0vafpg', '', '2024-02-20 22:18:49', 'juan@gmail.com', 138, 'pendiente'),
(11, 'i6ih8aj64s0njpn8o92d0vafpg', '', '2024-02-20 22:18:56', 'juan@gmail.com', 138, 'pendiente'),
(12, 'i6ih8aj64s0njpn8o92d0vafpg', '', '2024-02-20 22:19:03', 'juan@gmail.com', 138, 'pendiente'),
(13, 'i6ih8aj64s0njpn8o92d0vafpg', '', '2024-02-20 22:19:17', 'juan@gmail.com', 138, 'pendiente'),
(14, 'i6ih8aj64s0njpn8o92d0vafpg', '', '2024-02-20 22:20:55', 'juan@gmail.com', 138, 'pendiente'),
(15, 'i6ih8aj64s0njpn8o92d0vafpg', '', '2024-02-20 22:21:03', 'jose33.cecilio@gmail.com', 138, 'pendiente'),
(16, 'i6ih8aj64s0njpn8o92d0vafpg', '', '2024-02-20 22:23:47', 'jose33.cecilio@gmail.com', 138, 'pendiente'),
(17, 'i6ih8aj64s0njpn8o92d0vafpg', '', '2024-02-20 22:24:23', 'juancarlos@gmail.com', 106, 'pendiente'),
(18, 'a5b57bl1ttihpmobmoehtj5kne', '', '2024-02-21 19:41:41', 'juan@gmail.com', 37, 'pendiente'),
(19, 'a5b57bl1ttihpmobmoehtj5kne', '', '2024-02-21 21:32:30', 'juan@gmail.com', 37, 'pendiente'),
(20, 'a5b57bl1ttihpmobmoehtj5kne', '', '2024-02-21 21:36:55', 'jose33.cecilio@gmail.com', 37, 'pendiente'),
(21, 'a5b57bl1ttihpmobmoehtj5kne', '', '2024-02-21 21:49:53', 'jose33.cecilio@gmail.com', 37, 'pendiente'),
(22, 'f9caqsf41bbitaki7nhbijlrvb', '', '2024-02-22 07:35:19', 'jose33.cecilio@gmail.com', 32, 'pendiente'),
(23, 'f9caqsf41bbitaki7nhbijlrvb', '', '2024-02-22 07:37:28', 'jose33.cecilio@gmail.com', 32, 'pendiente'),
(24, 'f9caqsf41bbitaki7nhbijlrvb', '', '2024-02-22 07:47:27', 'jose33.cecilio@gmail.com', 32, 'pendiente'),
(25, 'f9caqsf41bbitaki7nhbijlrvb', '', '2024-02-22 07:47:59', 'jose33.cecilio@gmail.com', 32, 'pendiente'),
(26, 'tq90dhjm9s4jp5td1tls4lgu8i', '', '2024-02-22 22:16:18', 'jose33.cecilio@gmail.com', 32, 'pendiente'),
(27, 'tq90dhjm9s4jp5td1tls4lgu8i', '', '2024-02-22 22:19:55', 'jose33.cecilio@gmail.com', 32, 'pendiente'),
(28, 'tq90dhjm9s4jp5td1tls4lgu8i', '', '2024-02-22 22:21:09', 'jose33.cecilio@gmail.com', 32, 'pendiente'),
(29, 'tq90dhjm9s4jp5td1tls4lgu8i', '', '2024-02-22 22:22:06', 'jose33.cecilio@gmail.com', 32, 'pendiente'),
(30, 'tq90dhjm9s4jp5td1tls4lgu8i', '', '2024-02-22 22:23:46', 'jose33.cecilio@gmail.com', 32, 'pendiente'),
(31, 'tq90dhjm9s4jp5td1tls4lgu8i', '', '2024-02-22 22:27:09', 'jose33.cecilio@gmail.com', 32, 'pendiente'),
(32, 'tq90dhjm9s4jp5td1tls4lgu8i', '', '2024-02-22 22:28:42', 'jose33.cecilio@gmail.com', 32, 'pendiente'),
(33, 'tq90dhjm9s4jp5td1tls4lgu8i', '', '2024-02-22 22:44:43', 'jose33.cecilio@gmail.com', 32, 'pendiente'),
(34, 'tq90dhjm9s4jp5td1tls4lgu8i', '', '2024-02-22 23:06:35', 'jose33.cecilio@gmail.com', 32, 'pendiente'),
(35, 'tq90dhjm9s4jp5td1tls4lgu8i', '', '2024-02-22 23:10:44', 'jose33.cecilio@gmail.com', 32, 'pendiente'),
(36, 'tq90dhjm9s4jp5td1tls4lgu8i', '', '2024-02-22 23:12:02', 'jose33.cecilio@gmail.com', 32, 'pendiente'),
(37, 'tq90dhjm9s4jp5td1tls4lgu8i', '', '2024-02-22 23:12:14', 'jose33.cecilio@gmail.com', 32, 'pendiente'),
(38, 'tq90dhjm9s4jp5td1tls4lgu8i', '', '2024-02-22 23:12:27', 'juan@gmail.com', 32, 'pendiente'),
(39, 'tq90dhjm9s4jp5td1tls4lgu8i', '', '2024-02-22 23:13:43', 'juan@gmail.com', 32, 'pendiente'),
(40, 'tq90dhjm9s4jp5td1tls4lgu8i', '', '2024-02-22 23:14:00', 'juan@gmail.com', 32, 'pendiente'),
(41, 'tq90dhjm9s4jp5td1tls4lgu8i', '', '2024-02-22 23:14:56', 'juan@gmail.com', 32, 'pendiente'),
(42, '7bb4jqe5pa3sekij42cp5pboo9', '', '2024-02-23 19:29:38', 'juan@gmail.com', 53, 'pendiente'),
(43, '7bb4jqe5pa3sekij42cp5pboo9', '', '2024-02-23 21:23:33', 'juan@gmail.com', 53, 'pendiente'),
(44, '7bb4jqe5pa3sekij42cp5pboo9', '', '2024-02-23 21:24:39', 'juan@gmail.com', 53, 'pendiente'),
(45, '7bb4jqe5pa3sekij42cp5pboo9', '', '2024-02-23 21:26:45', 'juan@gmail.com', 53, 'pendiente'),
(46, '7bb4jqe5pa3sekij42cp5pboo9', '', '2024-02-23 21:44:31', 'jose33.cecilio@gmail.com', 53, 'pendiente'),
(47, '7bb4jqe5pa3sekij42cp5pboo9', '', '2024-02-23 21:45:39', 'jose33.cecilio@gmail.com', 53, 'pendiente'),
(48, '8thrvlcrknk5gb8mn00qkqb10a', '', '2024-02-23 21:45:44', 'jose@gmail.com', 32, 'pendiente'),
(49, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-24 10:07:31', 'juan@gmail.com', 32, 'pendiente'),
(50, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-24 10:08:05', 'juan@gmail.com', 32, 'pendiente'),
(51, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-24 10:08:13', 'juan@gmail.com', 32, 'pendiente'),
(52, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-24 10:13:58', 'juan@gmail.com', 32, 'pendiente'),
(53, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-24 10:14:31', 'juan@gmail.com', 32, 'pendiente'),
(54, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-24 12:04:54', 'juan@gmail.com', 32, 'pendiente'),
(55, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-24 13:35:07', 'juan@gmail.com', 32, 'pendiente'),
(56, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-24 13:36:36', 'juan@gmail.com', 32, 'pendiente'),
(57, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-24 13:37:00', 'juan@gmail.com', 32, 'pendiente'),
(58, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-24 13:37:50', 'juan@gmail.com', 32, 'pendiente'),
(59, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-24 18:38:09', 'jose33.cecilio@gmail.com', 4853, 'pendiente'),
(60, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-25 00:48:57', 'jose@gmail.com', 37, 'pendiente'),
(61, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-25 02:38:18', 'jose33.cecilio@gmail.com', 393, 'pendiente'),
(62, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-25 02:38:58', 'jose33.cecilio@gmail.com', 393, 'pendiente'),
(63, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-25 02:39:12', 'jose33.cecilio@gmail.com', 393, 'pendiente'),
(64, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-25 02:42:22', 'jose33.cecilio@gmail.com', 393, 'pendiente'),
(65, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-25 02:43:31', 'jose33.cecilio@gmail.com', 393, 'pendiente'),
(66, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-25 02:43:43', 'jose33.cecilio@gmail.com', 393, 'pendiente'),
(67, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-25 02:44:24', 'jose33.cecilio@gmail.com', 393, 'pendiente'),
(68, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-25 02:47:42', 'jose33.cecilio@gmail.com', 393, 'pendiente'),
(69, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-25 02:47:55', 'jose33.cecilio@gmail.com', 393, 'pendiente'),
(70, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-25 02:49:19', 'jose33.cecilio@gmail.com', 393, 'pendiente'),
(71, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-25 02:49:56', 'jose33.cecilio@gmail.com', 393, 'pendiente'),
(72, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-25 02:50:36', 'jose33.cecilio@gmail.com', 393, 'pendiente'),
(73, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-25 02:50:41', 'jose33.cecilio@gmail.com', 393, 'pendiente'),
(74, '6ukl1bi69llto3s094l3p9tmbq', '', '2024-02-25 02:55:17', 'juan@gmail.com', 393, 'pendiente');

-- --------------------------------------------------------

--
-- Table structure for table `sale_details`
--

CREATE TABLE `sale_details` (
  `saledetails_id` int(11) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `precio_unitario` int(20) NOT NULL,
  `quantity` int(11) NOT NULL,
  `downloaded` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sale_details`
--

INSERT INTO `sale_details` (`saledetails_id`, `sale_id`, `product_id`, `precio_unitario`, `quantity`, `downloaded`) VALUES
(1, 20, 1, 32, 1, 0),
(2, 20, 2, 5, 1, 0),
(3, 21, 1, 32, 1, 0),
(4, 21, 2, 5, 1, 0),
(5, 22, 1, 32, 1, 0),
(6, 23, 1, 32, 1, 0),
(7, 24, 1, 32, 1, 0),
(8, 25, 1, 32, 1, 0),
(9, 26, 1, 32, 1, 0),
(10, 27, 1, 32, 1, 0),
(11, 28, 1, 32, 1, 0),
(12, 29, 1, 32, 1, 0),
(13, 30, 1, 32, 1, 0),
(14, 31, 1, 32, 1, 0),
(15, 32, 1, 32, 1, 0),
(16, 33, 1, 32, 1, 0),
(17, 34, 1, 32, 1, 0),
(18, 35, 1, 32, 1, 0),
(19, 36, 1, 32, 1, 0),
(20, 37, 1, 32, 1, 0),
(21, 38, 1, 32, 1, 0),
(22, 39, 1, 32, 1, 0),
(23, 40, 1, 32, 1, 0),
(24, 41, 1, 32, 1, 0),
(25, 42, 1, 32, 1, 0),
(26, 42, 2, 5, 1, 0),
(27, 42, 3, 8, 2, 0),
(28, 43, 1, 32, 1, 0),
(29, 43, 2, 5, 1, 0),
(30, 43, 3, 8, 2, 0),
(31, 44, 1, 32, 1, 0),
(32, 44, 2, 5, 1, 0),
(33, 44, 3, 8, 2, 0),
(34, 45, 1, 32, 1, 0),
(35, 45, 2, 5, 1, 0),
(36, 45, 3, 8, 2, 0),
(37, 46, 1, 32, 1, 0),
(38, 46, 2, 5, 1, 0),
(39, 46, 3, 8, 2, 0),
(40, 47, 1, 32, 1, 0),
(41, 47, 2, 5, 1, 0),
(42, 47, 3, 8, 2, 0),
(43, 48, 1, 32, 1, 0),
(44, 49, 1, 32, 1, 0),
(45, 50, 1, 32, 1, 0),
(46, 51, 1, 32, 1, 0),
(47, 52, 1, 32, 1, 0),
(48, 53, 1, 32, 1, 0),
(49, 54, 1, 32, 1, 0),
(50, 55, 1, 32, 1, 0),
(51, 56, 1, 32, 1, 0),
(52, 57, 1, 32, 1, 0),
(53, 58, 1, 32, 1, 0),
(54, 59, 1, 32, 1, 0),
(55, 59, 2, 5, 1, 0),
(56, 59, 9, 4800, 1, 0),
(57, 59, 3, 8, 2, 0),
(58, 60, 1, 32, 1, 0),
(59, 60, 2, 5, 1, 0),
(60, 61, 2, 5, 1, 0),
(61, 61, 1, 32, 1, 0),
(62, 61, 4, 45, 2, 0),
(63, 61, 3, 8, 2, 0),
(64, 61, 7, 200, 1, 0),
(65, 61, 11, 10, 5, 0),
(66, 62, 2, 5, 1, 0),
(67, 62, 1, 32, 1, 0),
(68, 62, 4, 45, 2, 0),
(69, 62, 3, 8, 2, 0),
(70, 62, 7, 200, 1, 0),
(71, 62, 11, 10, 5, 0),
(72, 63, 2, 5, 1, 0),
(73, 63, 1, 32, 1, 0),
(74, 63, 4, 45, 2, 0),
(75, 63, 3, 8, 2, 0),
(76, 63, 7, 200, 1, 0),
(77, 63, 11, 10, 5, 0),
(78, 64, 2, 5, 1, 0),
(79, 64, 1, 32, 1, 0),
(80, 64, 4, 45, 2, 0),
(81, 64, 3, 8, 2, 0),
(82, 64, 7, 200, 1, 0),
(83, 64, 11, 10, 5, 0),
(84, 65, 2, 5, 1, 0),
(85, 65, 1, 32, 1, 0),
(86, 65, 4, 45, 2, 0),
(87, 65, 3, 8, 2, 0),
(88, 65, 7, 200, 1, 0),
(89, 65, 11, 10, 5, 0),
(90, 66, 2, 5, 1, 0),
(91, 66, 1, 32, 1, 0),
(92, 66, 4, 45, 2, 0),
(93, 66, 3, 8, 2, 0),
(94, 66, 7, 200, 1, 0),
(95, 66, 11, 10, 5, 0),
(96, 67, 2, 5, 1, 0),
(97, 67, 1, 32, 1, 0),
(98, 67, 4, 45, 2, 0),
(99, 67, 3, 8, 2, 0),
(100, 67, 7, 200, 1, 0),
(101, 67, 11, 10, 5, 0),
(102, 68, 2, 5, 1, 0),
(103, 68, 1, 32, 1, 0),
(104, 68, 4, 45, 2, 0),
(105, 68, 3, 8, 2, 0),
(106, 68, 7, 200, 1, 0),
(107, 68, 11, 10, 5, 0),
(108, 69, 2, 5, 1, 0),
(109, 69, 1, 32, 1, 0),
(110, 69, 4, 45, 2, 0),
(111, 69, 3, 8, 2, 0),
(112, 69, 7, 200, 1, 0),
(113, 69, 11, 10, 5, 0),
(114, 70, 2, 5, 1, 0),
(115, 70, 1, 32, 1, 0),
(116, 70, 4, 45, 2, 0),
(117, 70, 3, 8, 2, 0),
(118, 70, 7, 200, 1, 0),
(119, 70, 11, 10, 5, 0),
(120, 71, 2, 5, 1, 0),
(121, 71, 1, 32, 1, 0),
(122, 71, 4, 45, 2, 0),
(123, 71, 3, 8, 2, 0),
(124, 71, 7, 200, 1, 0),
(125, 71, 11, 10, 5, 0),
(126, 72, 2, 5, 1, 0),
(127, 72, 1, 32, 1, 0),
(128, 72, 4, 45, 2, 0),
(129, 72, 3, 8, 2, 0),
(130, 72, 7, 200, 1, 0),
(131, 72, 11, 10, 5, 0),
(132, 73, 2, 5, 1, 0),
(133, 73, 1, 32, 1, 0),
(134, 73, 4, 45, 2, 0),
(135, 73, 3, 8, 2, 0),
(136, 73, 7, 200, 1, 0),
(137, 73, 11, 10, 5, 0),
(138, 74, 2, 5, 1, 0),
(139, 74, 1, 32, 1, 0),
(140, 74, 4, 45, 2, 0),
(141, 74, 3, 8, 2, 0),
(142, 74, 7, 200, 1, 0),
(143, 74, 11, 10, 5, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`client_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`sales_id`);

--
-- Indexes for table `sale_details`
--
ALTER TABLE `sale_details`
  ADD PRIMARY KEY (`saledetails_id`),
  ADD KEY `sale_id` (`sale_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=214;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `client_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `sales_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `sale_details`
--
ALTER TABLE `sale_details`
  MODIFY `saledetails_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=144;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `sale_details`
--
ALTER TABLE `sale_details`
  ADD CONSTRAINT `sale_details_ibfk_1` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`sales_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `sale_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
