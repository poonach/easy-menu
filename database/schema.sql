-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Feb 17, 2026 at 06:42 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

CREATE DATABASE IF NOT EXISTS `menu`;
USE `menu`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `menu`
--

-- --------------------------------------------------------

--
-- Table structure for table `lista_spesa`
--

CREATE TABLE `lista_spesa` (
  `id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `ingrediente` varchar(100) NOT NULL,
  `quantita` varchar(50) DEFAULT NULL,
  `acquistato` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Stand-in structure for view `menu_corrente`
-- (See below for the actual view)
--
CREATE TABLE `menu_corrente` (
`data` date
,`giorno_settimana` varchar(9)
,`pasto` enum('pranzo','cena')
,`piatto` varchar(100)
,`ingredienti` text
);

-- --------------------------------------------------------

--
-- Table structure for table `menu_generato`
--

CREATE TABLE `menu_generato` (
  `id` int(11) NOT NULL,
  `piatto_id` int(11) NOT NULL,
  `data` date NOT NULL,
  `pasto` enum('pranzo','cena') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `piatti`
--

CREATE TABLE `piatti` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `tipo` enum('pranzo','cena','entrambi') NOT NULL,
  `ingredienti` text NOT NULL,
  `note` text DEFAULT NULL,
  `ultima_volta` date DEFAULT NULL,
  `volte_scelto` int(11) DEFAULT 0,
  `data_creazione` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_modifica` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `piatti`
--

INSERT INTO `piatti` (`id`, `nome`, `tipo`, `ingredienti`, `note`, `ultima_volta`, `volte_scelto`, `data_creazione`, `data_modifica`) VALUES
(1, 'Pasta ragu', 'pranzo', 'Pasta, salsa, Aglio, Basilico, Sale', NULL, '2026-02-17', 0, '2025-06-04 10:54:51', '2026-02-17 13:33:24'),
(2, 'Risotto ai funghi', 'pranzo', 'Riso 80g, Funghi 150g, aglio, dado, Parmigiano', NULL, '2026-02-17', 0, '2025-06-04 10:54:51', '2026-02-17 13:33:24'),
(3, 'istanbuli', 'pranzo', 'carne macinata 100g, lubia, Cipolla, salsa, canella', NULL, '2026-02-17', 0, '2025-06-04 10:54:51', '2026-02-17 13:37:14'),
(4, 'giaponese', 'cena', 'nudel, carne affette, Aglio, salsa di soya, verdure', NULL, '2026-02-17', 0, '2025-06-04 12:22:05', '2026-02-17 13:33:24'),
(11, 'Pasta con pesto e fagioli', 'pranzo', 'fagioli, pesto, Aglio, Basilico, patate', NULL, '2026-02-02', 0, '2025-06-04 12:29:03', '2026-02-02 08:43:51'),
(12, 'lasagna', 'pranzo', 'foglie di lasagna, carne maccinata, Cipolla, salsa, Parmigiano, Burro, besciamella', NULL, '2026-02-17', 0, '2025-06-04 12:29:03', '2026-02-17 13:34:16'),
(13, 'cotoletta di pollo', 'cena', 'petto di pollo, mollica, limone, parmigiano, prezzemolo, uovo', NULL, '2026-02-17', 0, '2025-06-04 12:29:03', '2026-02-17 13:34:16'),
(14, 'kotlet', 'pranzo', 'carne maccinata, cipolla, patate', NULL, '2026-02-17', 0, '2025-06-04 12:36:17', '2026-02-17 13:37:14'),
(15, 'gheymeh', 'pranzo', 'Riso, lappeh, Cipolla, salsa, patate', NULL, '2026-02-02', 0, '2025-06-04 12:36:17', '2026-02-02 08:39:01'),
(16, 'Insata con tonno', 'cena', 'tonno, Pomodorini, insalata, lubia, piselli', NULL, '2026-02-17', 0, '2025-06-04 12:36:17', '2026-02-17 13:34:16'),
(17, 'cesar salad', 'cena', 'petto di pollo, maionese, pesto, insalata, pomodorini', NULL, '2026-02-17', 0, '2025-06-04 12:36:17', '2026-02-17 13:34:16'),
(18, 'cotoletta di carne', 'cena', 'fette di carne, latte, mollica, prezzemolo', NULL, '2026-02-17', 0, '2025-06-04 12:36:17', '2026-02-17 13:34:16'),
(19, 'kabab torsh', 'pranzo', 'carne tenerone, noci', NULL, '2026-02-17', 0, '2025-06-04 12:36:17', '2026-02-17 13:34:16'),
(20, 'shefid polo', 'pranzo', 'riso, shevid, cipolla, carne maccinata', NULL, '2025-12-09', 0, '2025-06-04 12:40:35', '2025-12-09 11:22:54'),
(21, 'adas polo', 'pranzo', 'Riso, cipolla, carne maccinata, lentiche, uvetta', NULL, '2026-02-02', 0, '2025-06-04 12:40:35', '2026-02-02 08:31:35'),
(22, 'morgh aloo', 'pranzo', 'cosce di pollo, salsa, cipolla, albicoca, aglio', NULL, '2026-02-17', 0, '2025-06-04 12:40:35', '2026-02-17 13:33:24'),
(23, 'kookoo morgh', 'cena', 'pollo maccinato, piselli, cipolla, patate, uova', NULL, '2026-02-17', 0, '2025-06-04 12:44:14', '2026-02-17 13:33:24'),
(24, 'kookoo sabzi', 'cena', 'sabzi fresco, cipolla, uova, noci, zereshk', NULL, '2026-02-17', 0, '2025-06-04 12:44:14', '2026-02-17 13:34:16'),
(25, 'polpette di carne', 'pranzo', 'carne maccinata, salsa, Cipolla, basilico', NULL, '2026-02-02', 0, '2025-06-04 12:44:14', '2026-02-02 08:39:01'),
(26, 'parmigiana', 'pranzo', 'melanzane, salsa, prosciutto, parmigiano, uova', NULL, '2026-02-17', 0, '2025-06-04 12:47:52', '2026-02-17 13:37:14'),
(27, 'gateau', 'pranzo', 'patate, mortadella, uova, parmigiano', NULL, '2026-02-02', 0, '2025-06-04 12:47:52', '2026-02-02 08:31:35'),
(28, 'carbonara', 'pranzo', 'guanciale, uova, parmigiano', NULL, '2026-02-02', 0, '2025-06-04 12:47:52', '2026-02-02 08:39:31'),
(29, 'tahchin', 'pranzo', 'riso, pollo, zereshk, uvetta, cipolla, uova, yogurt, noci', NULL, '2026-02-17', 0, '2025-06-04 13:01:00', '2026-02-17 13:37:14'),
(30, 'morgh sokhari', 'cena', 'allete di pollo, paprica, mollica, uova, farina', NULL, '2026-02-17', 0, '2025-06-04 13:01:00', '2026-02-17 13:37:14'),
(31, 'pizza', 'pranzo', 'impasto, salsa, Cipolla, basilico, salsiccia', NULL, '2026-02-02', 0, '2025-06-04 13:01:00', '2026-02-02 08:53:36'),
(32, 'salsiccia e patate al forno', 'pranzo', 'salsiccia, patate', NULL, '2026-02-17', 0, '2025-06-04 13:01:00', '2026-02-17 13:37:14'),
(33, 'meygoo polo', 'pranzo', 'riso, gamberi, Cipolla, aglio, patate, carote', NULL, '2026-02-17', 0, '2025-06-04 13:01:00', '2026-02-17 13:34:16'),
(34, 'Pesce al forno', 'cena', 'Filetto di pesce, Limone, Prezzemolo, pomodorini', NULL, '2026-02-17', 0, '2025-06-04 13:05:53', '2026-02-17 13:33:24'),
(35, 'insalata di finocchio e arancia', 'cena', 'finocchio, arancia, noci', NULL, '2026-02-17', 0, '2025-06-04 13:05:53', '2026-02-17 13:33:24'),
(36, 'shapoori', 'cena', 'Uova, lubia, Cipolla, salsa, pane', NULL, '2026-02-17', 0, '2025-06-04 13:05:53', '2026-02-17 13:33:24'),
(37, 'havij polo', 'pranzo', 'petto di pollo, cipolla, carota, uvetta', NULL, '2026-02-17', 0, '2025-06-04 13:13:42', '2026-02-17 13:34:16'),
(38, 'gnocchi', 'pranzo', 'gnocchi, salsa, sottilette, Cipolla, parmigiano, basilico', NULL, '2026-02-17', 0, '2025-06-04 13:13:42', '2026-02-17 13:33:24'),
(39, 'caponata', 'cena', 'melanzane, sedano, Cipolla, olive verdi, capperi, pinoli,aceto di vino bianco,basilico, sala, ', NULL, '2026-02-02', 0, '2025-06-04 13:13:42', '2026-02-02 08:39:31'),
(40, 'involtini', 'cena', 'carne sottile, philadelphia, speck, Patate', NULL, '2026-02-17', 0, '2025-06-04 13:13:42', '2026-02-17 13:33:24'),
(41, 'involtini pesce spada', 'cena', 'pesce spada sottile, pangrattato, uvetta, parmigiano, pinoli', NULL, '2026-02-02', 0, '2025-06-04 13:13:42', '2026-02-02 08:39:01'),
(42, 'insalata di verdure miste', 'cena', 'speck, Zucchine, pattate, Parmigiano, carota', NULL, '2026-02-17', 0, '2025-06-04 13:13:42', '2026-02-17 13:33:24'),
(43, 'cus cus', 'cena', 'cuscus, carota, piselli, pollo, cipolla, peperoni', NULL, '2026-02-02', 0, '2025-06-04 13:16:51', '2026-02-02 08:44:46'),
(44, 'pasta con broccoli', 'pranzo', 'broccoli, salsiccia, aglio, besciamella', NULL, '2026-02-17', 0, '2025-06-04 13:16:51', '2026-02-17 13:33:24'),
(45, 'pasta con zucchine', 'pranzo', 'zucchine, panna, aglio, salsa', NULL, '2026-02-17', 0, '2025-06-04 13:16:51', '2026-02-17 13:33:24'),
(46, 'salad olovie', 'cena', 'uova, patate, Pollo, maionese, khiarshur, carota', NULL, '2026-02-02', 0, '2025-06-04 13:19:43', '2026-02-02 08:39:31'),
(47, 'cotoletta di melanzane', 'cena', 'melanzane, mollica, uova, prezzemolo, parmigiano', NULL, '2026-02-02', 0, '2025-06-04 13:19:43', '2026-02-02 08:31:35'),
(48, 'bruschetta', 'cena', 'pane, pomodorini, aglio, basilico', NULL, '2026-02-17', 0, '2025-06-04 13:19:43', '2026-02-17 13:37:14'),
(49, 'costine glassate con salsa barbeque', 'pranzo', 'costine, salsa barbeque, cipolla', NULL, '2026-02-17', 0, '2025-06-04 13:25:06', '2026-02-17 13:33:24'),
(50, 'amatriciana', 'pranzo', 'pomodoro, pasta, pancetta, cipolla, peperoncino', NULL, '2026-02-17', 0, '2025-06-04 19:31:28', '2026-02-17 13:37:14'),
(53, 'panir breshte', 'pranzo', 'riso con aneta, feta, uova', NULL, '2026-02-02', 0, '2025-06-04 19:37:37', '2026-02-02 08:43:51');

-- --------------------------------------------------------

--
-- Structure for view `menu_corrente`
--
DROP TABLE IF EXISTS `menu_corrente`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `menu_corrente`  AS SELECT `m`.`data` AS `data`, dayname(`m`.`data`) AS `giorno_settimana`, `m`.`pasto` AS `pasto`, `p`.`nome` AS `piatto`, `p`.`ingredienti` AS `ingredienti` FROM (`menu_generato` `m` join `piatti` `p` on(`m`.`piatto_id` = `p`.`id`)) ORDER BY `m`.`data` ASC, `m`.`pasto` ASC ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `lista_spesa`
--
ALTER TABLE `lista_spesa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menu_id` (`menu_id`);

--
-- Indexes for table `menu_generato`
--
ALTER TABLE `menu_generato`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unico_menu` (`data`,`pasto`),
  ADD KEY `piatto_id` (`piatto_id`),
  ADD KEY `data` (`data`);

--
-- Indexes for table `piatti`
--
ALTER TABLE `piatti`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `lista_spesa`
--
ALTER TABLE `lista_spesa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menu_generato`
--
ALTER TABLE `menu_generato`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `piatti`
--
ALTER TABLE `piatti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `lista_spesa`
--
ALTER TABLE `lista_spesa`
  ADD CONSTRAINT `lista_spesa_ibfk_1` FOREIGN KEY (`menu_id`) REFERENCES `menu_generato` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `menu_generato`
--
ALTER TABLE `menu_generato`
  ADD CONSTRAINT `menu_generato_ibfk_1` FOREIGN KEY (`piatto_id`) REFERENCES `piatti` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
