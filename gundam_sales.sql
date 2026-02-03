-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 12, 2025 at 02:13 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gundam_sales`
--

-- --------------------------------------------------------

--
-- Table structure for table `gundam`
--

CREATE TABLE `gundam` (
  `name` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `stock` int(11) NOT NULL,
  `sold` int(11) NOT NULL,
  `id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gundam`
--

INSERT INTO `gundam` (`name`, `image`, `price`, `stock`, `sold`, `id`, `created_at`) VALUES
('RG Nu Gundam', 'uploads/RG Nu Gundam.jpg', 900000, 21, 759, 1, '2025-05-12 04:44:11'),
('HG Gundam Aerial Rebuild', 'uploads/HG Gundam Aerial Rebuild.jpg', 320000, 63, 105, 2, '2025-05-12 04:44:12'),
('SD EX Standard Gundam Wing Zero Custom', 'uploads/SD EX Standard Gundam Wing Zero Custom.jpg', 95000, 32, 502, 3, '2025-05-12 04:44:13'),
('GFF Gundam Wing Snow White Prelude', 'uploads/GFF Gundam Wing Snow White Prelude.jpg', 8900000, 0, 20, 4, '2025-05-12 04:44:14'),
('HG Gundam Calibarn', 'uploads/HG Gundam Calibarn.jpg', 420000, 4, 102, 5, '2025-05-12 04:44:15'),
('MG Aegis Gundam', 'uploads/MG Aegis Gundam.jpg', 690000, 4, 40, 6, '2025-05-12 04:44:16'),
('RG Wing Gundam', 'uploads/RG Wing Gundam.jpg', 540000, 0, 100, 7, '2025-05-12 04:44:17'),
('Perfect Grade PG Gundam Exia', 'uploads/Perfect Grade PG Gundam Exia.jpg', 2900000, 0, 29, 8, '2025-05-12 04:44:18'),
('MG Crossbone Gundam X0 X-0 Ver Ka', 'uploads/MG Crossbone Gundam X0 X-0 Ver Ka.jpg', 1050000, 0, 10, 9, '2025-05-12 04:44:19'),
('RG Gundam Astray Red Frame', 'uploads/RG Gundam Astray Red Frame.jpg', 420000, 124, 1001, 10, '2025-05-12 04:44:20'),
('RG RX-78-2 Gundam Ver 2.0', 'uploads/RG RX-78-2 Gundam Ver 2.0.jpg', 590000, 477, 42, 11, '2025-05-12 04:44:21'),
('RG Strike Freedom Gundam', 'uploads/RG Freedom Gundam.jpg', 480000, 24, 750, 12, '2025-05-12 04:44:22'),
('MG Aile Strike Gundam ver RM', 'uploads/MG Aile Strike Gundam ver RM.jpg', 675000, 4, 100, 13, '2025-05-12 04:44:23'),
('HG Infinite Justice Gundam Type II', 'uploads/HG Infinite Justice Gundam Type II.jpg', 410000, 23, 25, 14, '2025-05-12 04:44:24'),
('HG Gundam Calibarn Permet Score Five', 'uploads/HG Gundam Calibarn Permet Score Five.jpg', 600000, 2, 15, 15, '2025-05-12 04:44:25'),
('RG Gundam Epyon', 'uploads/RG Gundam Epyon.jpg', 640000, 12, 154, 16, '2025-05-12 12:13:07');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `remember_token`, `role`) VALUES
(1, 'luffy', '$2y$10$FZ2TYKHo1NHFca3lkspA2OqB5Df20UX2CvfnuFiIzuYUyrHNHbom6', '610ac6dd634d5aed4fac386761b011a83124d7cada557da11d4ad2c6801f0d3e', 'user'),
(2, 'admin', '$2y$10$6n6LNv4bGnbLqqOeFV.02OeL9ZN.LjhcNjv4ehewVRMKlHlRLXM12', 'ef454d27ea4058c16a5539c625eb8cbd12d3918e87a03b3d851d19a0db6a7833', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `gundam`
--
ALTER TABLE `gundam`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `gundam`
--
ALTER TABLE `gundam`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
