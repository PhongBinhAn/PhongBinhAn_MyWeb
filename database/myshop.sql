-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 29, 2026 at 08:02 AM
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
-- Database: `myshop`
--

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Nike', 'nike', 'Thương hiệu thể thao toàn cầu', 'brand-nike.svg', 1, '2026-12-29 12:48:40', '2026-12-29 12:48:40'),
(2, 'Adidas', 'adidas', 'Thiết kế thể thao và Originals', 'brand-adidas.svg', 1, '2026-12-29 12:48:40', '2026-12-29 12:48:40'),
(3, 'New Balance', 'new-balance', 'Retro running và lifestyle', 'brand-nb.svg', 1, '2026-12-29 12:48:40', '2026-12-29 12:48:40'),
(4, 'Puma', 'puma', 'Năng động, hiện đại', 'brand-puma.svg', 1, '2026-12-29 12:48:40', '2026-12-29 12:48:40'),
(5, 'Asics', 'asics', 'Chuyên giày chạy bộ hiệu năng cao', 'brand-asics.svg', 1, '2026-12-29 12:48:40', '2026-12-29 12:48:40');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Giày chạy bộ', 'giay-chay-bo', 'Êm ái, thoáng khí cho tập luyện và marathon', 'cat-running.svg', 1, '2026-12-29 12:48:40', '2026-12-29 12:48:40'),
(2, 'Giày sneaker', 'giay-sneaker', 'Phong cách đường phố, dễ phối đồ hằng ngày', 'cat-sneaker.svg', 1, '2026-12-29 12:48:40', '2026-12-29 12:48:40'),
(3, 'Giày bóng rổ', 'giay-bong-ro', 'Độ bám cao, hỗ trợ cổ chân tốt', 'cat-basketball.svg', 1, '2026-12-29 12:48:40', '2026-12-29 12:48:40'),
(4, 'Giày tây & da', 'giay-tay-da', 'Lịch lãm cho công sở và sự kiện', 'cat-leather.svg', 1, '2026-12-29 12:48:40', '2026-12-29 12:48:40'),
(5, 'Dép & sandal', 'dep-sandal', 'Nhẹ nhàng, thoải mái đi biển hoặc dạo phố', 'cat-sandal.svg', 1, '2026-12-29 12:48:40', '2026-12-29 12:48:40');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `slug` varchar(250) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sale_price` decimal(12,2) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_featured` tinyint(4) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `brand_id`, `sku`, `name`, `slug`, `price`, `sale_price`, `quantity`, `image`, `description`, `is_featured`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'NK-PEG-01', 'Nike Pegasus 41', 'nike-pegasus-41', 3500000.00, 3150000.00, 15, 'shoe-1.svg', 'Đệm phản hồi tốt cho chạy bộ hằng ngày.', 1, 1, '2026-12-29 12:48:40', '2026-12-29 12:48:40'),
(2, 2, 2, 'AD-SAM-02', 'Adidas Samba OG', 'adidas-samba-og', 2800000.00, NULL, 20, 'shoe-2.svg', 'Thiết kế cổ điển da mềm.', 1, 1, '2026-12-29 12:48:40', '2026-12-29 12:48:40'),
(3, 2, 3, 'NB-530-03', 'New Balance 530', 'new-balance-530', 2600000.00, 2290000.00, 12, 'shoe-3.svg', 'Phối lưới thoáng khí, nhẹ chân.', 1, 1, '2026-12-29 12:48:40', '2026-12-29 12:48:40'),
(4, 3, 1, 'NK-GT-04', 'Nike G.T. Cut Academy', 'nike-gt-cut-academy', 2950000.00, NULL, 10, 'shoe-4.svg', 'Bám sân tốt, đổi hướng linh hoạt.', 0, 1, '2026-12-29 12:48:40', '2026-12-29 12:48:40'),
(5, 1, 5, 'AS-NOV-05', 'Asics Novablast 4', 'asics-novablast-4', 3800000.00, 3400000.00, 8, 'shoe-5.svg', 'Đế giữa bật nảy mạnh mẽ.', 1, 1, '2026-12-29 12:48:40', '2026-12-29 12:48:40'),
(6, 4, 4, 'PM-OXF-06', 'Puma Formal Derby', 'puma-formal-derby', 2200000.00, NULL, 14, 'shoe-6.svg', 'Kiểu dáng gọn gàng cho văn phòng.', 0, 1, '2026-12-29 12:48:40', '2026-12-29 12:48:40'),
(7, 5, 2, 'AD-ADI-07', 'Adidas Adilette Comfort', 'adidas-adilette-comfort', 950000.00, 790000.00, 30, 'shoe-7.svg', 'Đệm lót êm ái.', 0, 1, '2026-12-29 12:48:40', '2026-12-29 12:48:40'),
(8, 1, 2, 'AD-ULT-08', 'Adidas Ultraboost Light', 'adidas-ultraboost-light', 4200000.00, 3690000.00, 9, 'shoe-8.svg', 'Nhẹ hơn, hoàn trả năng lượng tốt.', 1, 1, '2026-12-29 12:48:40', '2026-12-29 12:48:40'),
(9, 1, 1, 'NK-VOR-09', 'Nike Vomero 17', 'nike-vomero-17', 3900000.00, 3490000.00, 14, 'shoe-9.svg', 'Đệm ZoomX kết hợp Cushlon êm ái cho chạy dài.', 1, 1, '2026-12-29 14:01:46', '2026-12-29 14:01:46'),
(10, 1, 5, 'AS-GEL-10', 'Asics Gel-Kayano 31', 'asics-gel-kayano-31', 4300000.00, NULL, 10, 'shoe-10.svg', 'Ổn định bàn chân tốt cho người chạy bộ.', 1, 1, '2026-12-29 14:01:46', '2026-12-29 14:01:46'),
(11, 1, 4, 'PM-DEV-11', 'Puma Deviate Nitro 3', 'puma-deviate-nitro-3', 3650000.00, 3250000.00, 11, 'shoe-11.svg', 'Đệm Nitro Foam bật nảy, hợp tập tốc độ.', 0, 1, '2026-12-29 14:01:46', '2026-12-29 14:01:46'),
(12, 2, 1, 'NK-AF1-12', 'Nike Air Force 1 07', 'nike-air-force-1-07', 2900000.00, 2590000.00, 25, 'shoe-12.svg', 'Sneaker da cổ điển dễ phối đồ hằng ngày.', 1, 1, '2026-12-29 14:01:46', '2026-12-29 14:01:46'),
(13, 2, 2, 'AD-GAZ-13', 'Adidas Gazelle Indoor', 'adidas-gazelle-indoor', 3100000.00, NULL, 16, 'shoe-13.svg', 'Thân da lộn mềm mại, đế cao su bám tốt.', 1, 1, '2026-12-29 14:01:46', '2026-12-29 14:01:46'),
(14, 2, 3, 'NB-906-14', 'New Balance 9060', 'new-balance-9060', 4100000.00, 3750000.00, 9, 'shoe-14.svg', 'Phom chunky hiện đại, đệm êm cả ngày.', 1, 1, '2026-12-29 14:01:46', '2026-12-29 14:01:46'),
(15, 2, 4, 'PM-PAL-15', 'Puma Palermo Leather', 'puma-palermo-leather', 2450000.00, NULL, 18, 'shoe-15.svg', 'Phong cách terrace retro gọn gàng.', 0, 1, '2026-12-29 14:01:46', '2026-12-29 14:01:46'),
(16, 3, 1, 'NK-LEBR-16', 'Nike LeBron Witness 8', 'nike-lebron-witness-8', 2750000.00, 2390000.00, 12, 'shoe-16.svg', 'Đệm Max Air hỗ trợ tiếp đất chắc chắn.', 1, 1, '2026-12-29 14:01:46', '2026-12-29 14:01:46'),
(17, 3, 2, 'AD-AE1-17', 'Adidas AE 1 Low', 'adidas-ae-1-low', 3200000.00, NULL, 8, 'shoe-17.svg', 'Độ bám sân cao, bứt tốc linh hoạt.', 1, 1, '2026-12-29 14:01:46', '2026-12-29 14:01:46'),
(18, 3, 4, 'PM-MB0-18', 'Puma MB.03 Low', 'puma-mb-03-low', 3350000.00, 2950000.00, 7, 'shoe-18.svg', 'Thiết kế thể thao nổi bật, ôm chân.', 0, 1, '2026-12-29 14:01:46', '2026-12-29 14:01:46'),
(19, 4, 1, 'NK-LOF-19', 'Nike Loafer Dress Black', 'nike-loafer-dress-black', 2600000.00, NULL, 10, 'shoe-19.svg', 'Kiểu dáng tối giản cho môi trường công sở.', 0, 1, '2026-12-29 14:01:46', '2026-12-29 14:01:46'),
(20, 4, 3, 'NB-DER-20', 'New Balance Leather Derby', 'new-balance-leather-derby', 2850000.00, 2490000.00, 9, 'shoe-20.svg', 'Da trơn dễ vệ sinh, hợp đi làm và họp.', 0, 1, '2026-12-29 14:01:46', '2026-12-29 14:01:46');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'customer',
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `username`, `email`, `password_hash`, `phone`, `address`, `avatar`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Quản trị viên', 'admin', 'admin@shoeshop.local', 'admin123', '0900000001', 'TP. Hồ Chí Minh', NULL, 'admin', 1, '2026-12-29 12:48:40', '2026-12-29 13:34:20'),
(2, 'Nhân viên kho', 'staff', 'staff@shoeshop.local', 'staff123', '0900000002', 'TP. Hồ Chí Minh', NULL, 'staff', 1, '2026-12-29 12:48:40', '2026-12-29 13:34:29'),
(3, 'Khách hàng demo', 'customer', 'customer@shoeshop.local', 'customer123', '0900000003', 'Hà Nội', NULL, 'customer', 1, '2026-12-29 12:48:40', '2026-12-29 13:34:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `brand_id` (`brand_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
