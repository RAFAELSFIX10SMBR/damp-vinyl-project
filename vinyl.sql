-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 02, 2025 at 04:43 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vinyl`
--

-- --------------------------------------------------------

--
-- Table structure for table `disk`
--

CREATE TABLE `disk` (
  `id` varchar(10) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `artis` varchar(50) NOT NULL,
  `harga` int(50) NOT NULL,
  `gambar` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `disk`
--

INSERT INTO `disk` (`id`, `nama`, `artis`, `harga`, `gambar`) VALUES
('1', 'Blond', 'Frank Ocean', 350000, 'https://images.tokopedia.net/img/cache/700/VqbcmM/2024/2/29/1792fe0e-a2db-4d43-8d4e-40c0be156b85.jpg'),
('2', 'Endless', 'Frank Ocean', 250000, 'https://i.ebayimg.com/images/g/YtYAAOSww-BaX6Nz/s-l1200.jpg'),
('3', 'IGOR', 'Tyler The Creator', 270000, 'https://getondown.com/cdn/shop/products/TYLER_IGOR_00_1024x.jpg?v=1621290868'),
('4', 'Flower Boy', 'Tyler The Creator', 260000, 'https://getondown.com/cdn/shop/products/TYLER_IGOR_00_1024x.jpg?v=1621290868'),
('5', 'Never Enough', 'Daniel Caesar', 250000, 'https://www.umusicstore.co.id/cdn/shop/files/1_1_d0ec55c7-9bcb-427a-8e60-ccc19537fd0e.jpg?v=1697784570'),
('6', 'Freudian Blue', 'Daniel Caesar', 265000, 'https://shop.danielcaesar.com/cdn/shop/files/FREUDIANVINYL1.png?v=1732741343');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `iduser` varchar(20) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(25) NOT NULL,
  `nohp` int(20) NOT NULL,
  `alamat` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `disk`
--
ALTER TABLE `disk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`iduser`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
