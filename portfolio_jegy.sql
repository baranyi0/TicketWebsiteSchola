-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 05, 2025 at 08:03 PM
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
-- Database: `portfolio_jegy`
--

-- --------------------------------------------------------

--
-- Table structure for table `rendezvenyek`
--

CREATE TABLE `rendezvenyek` (
  `rendezveny_id` int(11) NOT NULL,
  `rendezveny_nev` text NOT NULL,
  `rendezveny_idopont` date NOT NULL,
  `rendezveny_kep` text NOT NULL,
  `normalJegyDb` int(11) DEFAULT NULL,
  `vipJegyDb` int(11) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rendezvenyek`
--

INSERT INTO `rendezvenyek` (`rendezveny_id`, `rendezveny_nev`, `rendezveny_idopont`, `rendezveny_kep`, `normalJegyDb`, `vipJegyDb`, `email`) VALUES
(0, 'Fishing On Orfű', '2026-06-25', 'fishing.jpg', 1500, 300, 'teszt1@asd.com'),
(0, 'Sziget', '2026-07-05', 'sziget.jpg', 10, 30, 'teszt1@asd.com'),
(0, 'Szegedi Ifjúsági Napok', '2026-08-11', 'szin.jpg', 5000, 200, 'asd@asd.hu');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`) VALUES
(0, 'teszt1@asd.com', 'alma'),
(0, 'asd@asd.hu', 'asd');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
