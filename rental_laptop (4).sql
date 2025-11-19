-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 12, 2025 at 12:16 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rental_laptop`
--

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `laptops`
--

CREATE TABLE `laptops` (
  `id` bigint UNSIGNED NOT NULL,
  `code` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `brand` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `spec` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `stock` int UNSIGNED NOT NULL DEFAULT '0',
  `price_per_day` int UNSIGNED NOT NULL,
  `photo_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `harga_asli` decimal(15,2) DEFAULT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `laptops`
--

INSERT INTO `laptops` (`id`, `code`, `name`, `brand`, `spec`, `stock`, `price_per_day`, `photo_path`, `created_at`, `updated_at`, `harga_asli`, `deskripsi`) VALUES
(1, 'LTP001', 'Dell Inspiron 14 5420', 'dell', '{\"processor\":\"Intel Pentium Silver N6000\",\"ram\":\"8GB\",\"vga\":\"Intel UHD\",\"storage\":\"256GB SSD\",\"others\":\"Ringan, tipis, baterai tahan lama\"}', 10, 120000, '[\"1761997881_6905f439daa96.jpg\",\"1761997897_6905f4491bd16.jpg\",\"1761997904_6905f4506f25d.jpg\",\"1761997904_6905f4506f3cf.jpg\"]', '2025-10-11 10:07:43', '2025-11-01 13:19:03', '4000000.00', 'Laptop entry-level modern.'),
(2, 'LTP002', 'Asus VivoBook 14 X1402', 'asus', '{\"processor\":\"Intel Celeron N4500\",\"ram\":\"8GB\",\"vga\":\"Intel UHD\",\"storage\":\"256GB SSD\",\"others\":\"Ringan, tipis, untuk pelajar\"}', 8, 130000, '[\"1760178203_68ea301b77b1a.jpg\",\"1760178209_68ea3021b5561.jpg\",\"1760178209_68ea3021b570c.jpg\"]', '2025-10-11 10:07:43', '2025-10-11 10:23:29', '4200000.00', 'Laptop entry-level modern.'),
(3, 'LTP003', 'Acer Aspire 3 A314', 'acer', '{\"processor\":\"Intel Pentium Silver N6000\",\"ram\":\"8GB\",\"vga\":\"Intel UHD\",\"storage\":\"256GB SSD\",\"others\":\"Ringkas, hemat daya\"}', 4, 125000, '[\"1760178290_68ea307213830.png\",\"1760178390_68ea30d6adb2b.png\",\"1760178390_68ea30d6adca6.png\",\"1760178390_68ea30d6addd9.png\",\"1760178390_68ea30d6adf3b.png\"]', '2025-10-11 10:07:43', '2025-10-14 03:56:54', '4100000.00', 'Laptop murah terbaru.'),
(4, 'LTP004', 'Lenovo IdeaPad 1 14ITL', 'lenovo', '{\"processor\":\"Intel Pentium Silver N6000\",\"ram\":\"8GB\",\"vga\":\"Intel UHD\",\"storage\":\"256GB SSD\",\"others\":\"Tipis, ringan, modern\"}', 10, 130000, '[\"1760178476_68ea312c2b9a6.png\",\"1760178486_68ea31361ba19.png\",\"1760178486_68ea31361bba9.png\",\"1760178486_68ea31361bcc2.png\"]', '2025-10-11 10:07:43', '2025-10-11 10:28:06', '4200000.00', 'Laptop entry-level modern.'),
(5, 'LTP005', 'Modern 15 A11SB', 'msi', '{\"processor\":\"Intel i7 U-Processor\",\"ram\":\"64GB\",\"vga\":\"MX450 with 2GB GDDR5\",\"storage\":\"256GB SSD\",\"others\":\"Cocok untuk editing\"}', 9, 200000, '[\"1760179092_68ea33948a1bc.png\",\"1760179153_68ea33d165aad.png\",\"1760179153_68ea33d165c2c.png\"]', '2025-10-11 10:07:43', '2025-10-24 08:41:36', '9000000.00', 'Laptop murah terbaru.'),
(6, 'LTP006', 'MacBook Air M1', 'macbook', '{\"processor\":\"Apple M1\",\"ram\":\"8GB\",\"vga\":\"7-core GPU\",\"storage\":\"256GB SSD\",\"others\":\"Ringan, baterai tahan lama\"}', 5, 150000, '[\"1760179318_68ea347698e02.jpg\",\"1760179318_68ea347698f88.jpg\",\"1760179318_68ea347699080.jpg\"]', '2025-10-11 10:07:43', '2025-10-11 10:41:58', '12000000.00', 'Laptop entry-level Apple.'),
(7, 'LTP007', 'Dell Inspiron 15 3520', 'dell', '{\"processor\":\"Intel Celeron N4500\",\"ram\":\"8GB\",\"vga\":\"Intel UHD\",\"storage\":\"256GB SSD\",\"others\":\"Tipis, ringan\"}', 8, 130000, '[\"1760179447_68ea34f73f932.jpg\",\"1760179447_68ea34f73fab5.jpg\",\"1760179447_68ea34f73fc3b.jpg\",\"1760179447_68ea34f73fd4d.jpg\"]', '2025-10-11 10:07:43', '2025-10-11 10:44:07', '4100000.00', 'Laptop murah modern.'),
(8, 'LTP008', 'Asus EeeBook 14', 'asus', '{\"processor\":\"Intel Pentium Silver N6000\",\"ram\":\"8GB\",\"vga\":\"Intel UHD\",\"storage\":\"256GB SSD\",\"others\":\"Ringkas, hemat energi\"}', 9, 120000, '[\"1760179547_68ea355be4f5e.png\",\"1760179547_68ea355be50d8.png\",\"1760179547_68ea355be51f1.png\",\"1760179547_68ea355be532c.png\"]', '2025-10-11 10:07:43', '2025-10-11 10:45:47', '4000000.00', 'Laptop modern entry-level.'),
(9, 'LTP009', 'Acer Swift 1 SF114', 'acer', '{\"processor\":\"Intel Celeron N4500\",\"ram\":\"8GB\",\"vga\":\"Intel UHD\",\"storage\":\"256GB SSD\",\"others\":\"Tipis, ringan\"}', 6, 125000, '[\"1760179698_68ea35f28526f.jpg\",\"1760179698_68ea35f2853fe.jpg\",\"1760179698_68ea35f285531.jpg\"]', '2025-10-11 10:07:43', '2025-10-11 10:48:18', '4050000.00', 'Laptop entry-level modern.'),
(10, 'LTP010', 'Lenovo IdeaPad 3 14ITL', 'lenovo', '{\"processor\":\"Intel Pentium Silver N6000\",\"ram\":\"8GB\",\"vga\":\"Intel UHD\",\"storage\":\"256GB SSD\",\"others\":\"Ringkas, hemat daya\"}', 7, 130000, '[\"1760179754_68ea362aa6509.jpg\",\"1760179754_68ea362aa6673.jpg\",\"1760179754_68ea362aa676a.jpg\",\"1760179754_68ea362aa6876.jpg\",\"1760179754_68ea362aa6944.jpg\"]', '2025-10-11 10:07:43', '2025-10-11 10:49:14', '4150000.00', 'Laptop murah terbaru.'),
(11, 'LTP011', 'MSI GF63 Thin', 'msi', '{\"processor\":\"Intel Core i5-11400H\",\"ram\":\"8GB DDR4\",\"vga\":\"NVIDIA GTX 1650\",\"storage\":\"512GB SSD\",\"others\":\"Keyboard RGB\"}', 5, 300000, '[\"1760179837_68ea367d4001d.jpg\",\"1760179837_68ea367d401b1.jpg\",\"1760179837_68ea367d402cb.jpg\",\"1760179837_68ea367d4042c.jpg\"]', '2025-10-11 10:07:43', '2025-10-11 10:50:37', '10000000.00', 'Laptop gaming ringan.'),
(12, 'LTP012', 'Asus ZenBook 14', 'asus', '{\"processor\":\"Intel Core i7-1165G7\",\"ram\":\"16GB DDR4\",\"vga\":\"Intel Iris Xe\",\"storage\":\"512GB SSD\",\"others\":\"Layar OLED\"}', 3, 450000, '[\"1760179900_68ea36bc14490.jpg\",\"1760179900_68ea36bc14628.jpg\",\"1760179900_68ea36bc1473e.jpg\",\"1760179900_68ea36bc1481e.jpg\"]', '2025-10-11 10:07:43', '2025-10-11 10:51:40', '15000000.00', 'Laptop tipis performa tinggi.'),
(13, 'LTP013', 'Dell Inspiron 15 5515', 'dell', '{\"processor\":\"AMD Ryzen 5 5500U\",\"ram\":\"8GB\",\"vga\":\"AMD Radeon\",\"storage\":\"512GB SSD\",\"others\":\"Laptop serbaguna\"}', 6, 250000, '[\"1760180065_68ea376134bee.jpg\",\"1760180075_68ea376bc3043.jpg\",\"1760180075_68ea376bc3226.jpg\",\"1760180075_68ea376bc3346.jpg\"]', '2025-10-11 10:07:43', '2025-10-11 10:54:35', '7000000.00', 'Laptop menengah.'),
(14, 'LTP014', 'Lenovo ThinkPad E14', 'lenovo', '{\"processor\":\"Intel Core i5-1135G7\",\"ram\":\"8GB DDR4\",\"vga\":\"Intel Iris Xe\",\"storage\":\"512GB SSD\",\"others\":\"Keyboard ergonomis\"}', 7, 280000, '[\"1760180304_68ea3850c9eac.jpg\",\"1760180316_68ea385cefbd2.jpg\",\"1760180316_68ea385cefd3b.jpg\",\"1760180316_68ea385cefe6d.jpg\"]', '2025-10-11 10:07:43', '2025-10-11 10:58:36', '8000000.00', 'Laptop bisnis menengah.'),
(15, 'LTP015', 'Acer Aspire 5 A515', 'acer', '{\"processor\":\"Intel Core i5-1135G7\",\"ram\":\"8GB DDR4\",\"vga\":\"Intel Iris Xe\",\"storage\":\"512GB SSD\",\"others\":\"Keyboard backlit\"}', 5, 320000, '[\"1760180412_68ea38bc12689.png\",\"1760180425_68ea38c9715c3.png\",\"1760180425_68ea38c97174a.png\",\"1760180425_68ea38c97187f.png\"]', '2025-10-11 10:07:43', '2025-10-11 11:00:25', '9000000.00', 'Laptop all-rounder.'),
(16, 'LTP016', 'MacBook Air M2', 'macbook', '{\"processor\":\"Apple M2\",\"ram\":\"8GB\",\"vga\":\"10-core GPU\",\"storage\":\"256GB SSD\",\"others\":\"Ringan, baterai tahan lama\"}', 5, 300000, '[\"1760180554_68ea394a9e51e.png\",\"1760180588_68ea396cb270f.png\",\"1760180588_68ea396cb28e0.png\",\"1760180588_68ea396cb2a4e.png\"]', '2025-10-11 10:07:43', '2025-10-14 06:49:38', '9000000.00', 'Laptop tipis Apple.'),
(17, 'LTP017', 'MSI Modern 14', 'msi', '{\"processor\":\"Intel Core i5-1135G7\",\"ram\":\"8GB DDR4\",\"vga\":\"Intel Iris Xe\",\"storage\":\"512GB SSD\",\"others\":\"Ringan, desain elegan\"}', 5, 300000, '[\"1760180639_68ea399f73402.png\",\"1760180739_68ea3a032617c.png\",\"1760180756_68ea3a145aabf.png\",\"1760180770_68ea3a22e199b.png\",\"1760180770_68ea3a22e1b33.png\"]', '2025-10-11 10:07:43', '2025-10-26 08:58:48', '8500000.00', 'Laptop menengah tipis.'),
(18, 'LTP018', 'Asus VivoBook S15', 'asus', '{\"processor\":\"Intel Core i5-1135G7\",\"ram\":\"8GB DDR4\",\"vga\":\"Intel Iris Xe\",\"storage\":\"512GB SSD\",\"others\":\"Layar NanoEdge\"}', 7, 280000, '[\"1760180835_68ea3a6371fb3.jpg\",\"1760180912_68ea3ab0be9ad.jpg\",\"1760180912_68ea3ab0beb2e.jpg\",\"1760180912_68ea3ab0bec1a.jpg\",\"1760180912_68ea3ab0bed6c.jpg\"]', '2025-10-11 10:07:43', '2025-10-11 11:08:32', '8500000.00', 'Laptop stylish menengah.'),
(19, 'LTP019', 'Dell Vostro 15', 'dell', '{\"processor\":\"Intel Core i5-1135G7\",\"ram\":\"8GB\",\"vga\":\"Intel Iris Xe\",\"storage\":\"512GB SSD\",\"others\":\"Business laptop\"}', 2, 550000, '[\"1760181127_68ea3b87e958d.jpg\",\"1760181161_68ea3ba9aa4da.jpg\",\"1760181179_68ea3bbb56cc6.jpg\",\"1760181179_68ea3bbb56e32.jpg\",\"1760181179_68ea3bbb56f53.jpg\"]', '2025-10-11 10:07:43', '2025-10-11 11:12:59', '18000000.00', 'Laptop bisnis menengah.'),
(20, 'LTP020', 'Lenovo IdeaPad 5', 'lenovo', '{\"processor\":\"AMD Ryzen 5 5500U\",\"ram\":\"8GB DDR4\",\"vga\":\"AMD Radeon\",\"storage\":\"512GB SSD\",\"others\":\"Speaker Harman\"}', 4, 480000, '[\"1760181477_68ea3ce54517e.png\",\"1760181485_68ea3cedf0ba3.png\",\"1760181485_68ea3cedf0d0b.png\"]', '2025-10-11 10:07:43', '2025-10-11 11:18:05', '20000000.00', 'Laptop menengah.'),
(21, 'LTP021', 'MacBook Pro 13 M2', 'macbook', '{\"processor\":\"Apple M2\",\"ram\":\"8GB\",\"vga\":\"10-core GPU\",\"storage\":\"512GB SSD\",\"others\":\"Layar Retina\"}', 3, 700000, '[\"1760181374_68ea3c7e41a08.jpg\",\"1760181390_68ea3c8e0a08e.jpg\",\"1760181390_68ea3c8e0a205.jpg\"]', '2025-10-11 10:07:43', '2025-10-11 11:16:30', '22000000.00', 'Laptop profesional Apple.'),
(22, 'LTP022', 'Asus ROG Zephyrus G14', 'asus', '{\"processor\":\"AMD Ryzen 9 5900HS\",\"ram\":\"16GB DDR4\",\"vga\":\"NVIDIA RTX 3060\",\"storage\":\"1TB SSD\",\"others\":\"Gaming premium\"}', 4, 650000, '[\"1760181625_68ea3d79d81d6.png\",\"1760181635_68ea3d837b295.png\",\"1760181692_68ea3dbc98e79.png\",\"1760181692_68ea3dbc99064.png\",\"1760181692_68ea3dbc991e4.png\"]', '2025-10-11 10:07:43', '2025-10-26 09:05:02', '18000000.00', 'Laptop gaming premium.'),
(23, 'LTP023', 'MSI Stealth 15M', 'msi', '{\"processor\":\"Intel Core i7-11375H\",\"ram\":\"16GB DDR4\",\"vga\":\"NVIDIA RTX 3060\",\"storage\":\"1TB SSD\",\"others\":\"Gaming tipis\"}', 3, 500000, '[\"1760181783_68ea3e1727bff.jpg\",\"1760181790_68ea3e1ecee19.jpg\",\"1760181790_68ea3e1ecef88.jpg\"]', '2025-10-11 10:07:43', '2025-10-11 11:23:10', '20000000.00', 'Laptop gaming high-end.'),
(24, 'LTP024', 'Dell XPS 15', 'dell', '{\"processor\":\"Intel Core i7-12700H\",\"ram\":\"16GB DDR4\",\"vga\":\"NVIDIA RTX 3060\",\"storage\":\"1TB SSD\",\"others\":\"Laptop premium\"}', 2, 800000, '[\"1760181889_68ea3e81bdf0c.jpg\",\"1760181906_68ea3e92d9b6c.jpg\",\"1760181906_68ea3e92d9d15.jpg\",\"1760181906_68ea3e92d9e68.jpg\",\"1760181906_68ea3e92d9fa5.jpg\"]', '2025-10-11 10:07:43', '2025-10-11 11:25:06', '25000000.00', 'Laptop premium Dell.'),
(25, 'LTP025', 'Lenovo Legion 5 Pro', 'lenovo', '{\"processor\":\"AMD Ryzen 7 6800H\",\"ram\":\"16GB DDR4\",\"vga\":\"NVIDIA RTX 3070\",\"storage\":\"1TB SSD\",\"others\":\"Gaming high-end\"}', 2, 850000, '[\"1760181975_68ea3ed733e27.png\",\"1760181986_68ea3ee26d675.png\",\"1760181986_68ea3ee26d7dc.png\",\"1760181986_68ea3ee26d9cf.png\"]', '2025-10-11 10:07:43', '2025-10-11 11:26:26', '27000000.00', 'Laptop gaming kelas atas.'),
(26, 'LTP026', 'Acer Predator Helios 300', 'acer', '{\"processor\":\"Intel Core i7-11800H\",\"ram\":\"16GB DDR4\",\"vga\":\"NVIDIA RTX 3070\",\"storage\":\"1TB SSD\",\"others\":\"Cooling premium\"}', 3, 750000, '[\"1760182067_68ea3f3344ac2.jpg\",\"1760182075_68ea3f3b5b72b.jpg\",\"1760182075_68ea3f3b5b8ac.jpg\"]', '2025-10-11 10:07:43', '2025-10-11 11:27:55', '25000000.00', 'Laptop gaming premium Acer.'),
(27, 'LTP027', 'MacBook Pro 16 M1 Pro', 'macbook', '{\"processor\":\"Apple M1 Pro\",\"ram\":\"16GB\",\"vga\":\"16-core GPU\",\"storage\":\"1TB SSD\",\"others\":\"Laptop profesional high-end\"}', 2, 1200000, '[\"1760182208_68ea3fc096e01.jpg\",\"1760182216_68ea3fc81ebe7.jpg\",\"1760182216_68ea3fc81edbf.jpg\"]', '2025-10-11 10:07:43', '2025-10-11 11:30:16', '45000000.00', 'Laptop Apple untuk profesional.'),
(28, 'LTP028', 'MSI GE76 Raider', 'msi', '{\"processor\":\"Intel Core i9-11980HK\",\"ram\":\"32GB DDR4\",\"vga\":\"NVIDIA RTX 3080\",\"storage\":\"2TB SSD\",\"others\":\"Laptop gaming flagship\"}', 1, 1500000, '[\"1760182299_68ea401bba05f.jpg\",\"1760182309_68ea40250edf9.png\",\"1760182309_68ea40250ef81.png\",\"1760182309_68ea40250f120.png\",\"1760182309_68ea40250f237.png\",\"1760182309_68ea40250f329.png\"]', '2025-10-11 10:07:43', '2025-10-11 11:31:49', '80000000.00', 'Laptop gaming flagship MSI.'),
(29, 'LTP029', 'Asus ROG Strix SCAR 17', 'asus', '{\"processor\":\"Intel Core i9-12900H\",\"ram\":\"32GB DDR5\",\"vga\":\"NVIDIA RTX 3080 Ti\",\"storage\":\"2TB SSD\",\"others\":\"Laptop gaming extreme\"}', 1, 1800000, '[\"1760182419_68ea40935dcc4.jpg\",\"1760182432_68ea40a00861d.jpg\",\"1760182432_68ea40a008794.jpg\",\"1760182432_68ea40a00889c.jpg\"]', '2025-10-11 10:07:43', '2025-10-11 11:33:52', '90000000.00', 'Laptop gaming ekstrem.'),
(30, 'LTP030', 'Dell Precision 7770', 'dell', '{\"processor\":\"Intel Core i9-12950HX\",\"ram\":\"64GB DDR5\",\"vga\":\"NVIDIA RTX 4090\",\"storage\":\"4TB SSD\",\"others\":\"Laptop workstation extreme\"}', 2, 2000000, '[\"1760182642_68ea4172c98fd.jpg\",\"1760182652_68ea417c640a6.jpg\",\"1760182652_68ea417c6422e.jpg\",\"1760182652_68ea417c6433d.jpg\"]', '2025-10-11 10:07:43', '2025-10-11 11:37:32', '150000000.00', 'Laptop workstation Dell high-end.');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_09_04_145619_add_foto_to_users_table', 1),
(6, '2025_09_04_151016_change_role_to_enum_in_users_table', 1),
(7, '2025_09_04_175507_create_laptops_table', 1),
(8, '2025_09_04_222253_create_transactions_table', 1),
(9, '2025_09_05_073031_add_harga_asli_deskripsi_to_laptops_table', 1),
(10, '2025_09_05_120512_add_return_fields_to_transactions_table', 1),
(11, '2025_10_01_125536_create_questions_table', 2),
(12, '2025_10_02_070518_add_rating_to_transactions_table', 3),
(13, '2025_10_02_072144_add_rating_and_komentar_to_transactions_table', 4),
(14, '2014_10_12_100000_create_password_resets_table', 5),
(15, '2025_10_02_162217_add_foto_pengembalian_to_transactions_table', 5),
(16, '2025_10_07_062013_update_status_enum_in_transactions_table', 5),
(17, '2025_10_08_115325_create_pending_registrations_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('farhannnnn2008@gmail.com', '$2y$12$jAtn.PbadHvjna8JsK/jY.OaF10/0K5t6lGhScv80lPJHBBIy4ZAa', '2025-11-12 00:09:13');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Belum Dibalas','Sudah Dibalas') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Belum Dibalas',
  `reply_message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `name`, `email`, `subject`, `message`, `status`, `reply_message`, `created_at`, `updated_at`) VALUES
(1, 'farhan', 'farhannnnn2008@gmail.com', 'nanya doang', 'anjau', 'Belum Dibalas', NULL, '2025-10-09 16:54:08', '2025-10-09 16:54:08'),
(2, 'farhan', 'farhannnnn2008@gmail.com', 'maunanya', 'anawda', 'Sudah Dibalas', 'oalah', '2025-10-09 17:01:44', '2025-10-11 11:59:00'),
(3, 'raxsyi', 'raxsyihanz25@gmail.com', 'awda', 'awdaw', 'Sudah Dibalas', 'oek', '2025-10-11 12:04:49', '2025-10-11 12:13:00'),
(5, 'hanz', 'farhannnnn2008@gmail.com', 'NANYA', 'WADDWA', 'Sudah Dibalas', 'BUKA', '2025-11-11 00:23:13', '2025-11-11 00:23:47');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `transaction_id` bigint UNSIGNED DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `admin_reply` text,
  `status` enum('Menunggu Balasan Admin','Dibalas Admin') DEFAULT 'Menunggu Balasan Admin',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `user_id`, `transaction_id`, `subject`, `message`, `image`, `admin_reply`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 'cara nyalainnya', 'saya udah coba tapi ga bisa kak', 'reports/BRw2BwrjIDAcEoTXlTpM7lCgTfuuh7CqbD8XrPFP.jpg', NULL, 'Menunggu Balasan Admin', '2025-10-14 03:42:22', '2025-10-14 03:42:22'),
(2, 3, 2, 'lama min', 'acc dong min', NULL, 'aa', 'Dibalas Admin', '2025-10-14 03:43:46', '2025-10-14 03:54:08');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint UNSIGNED NOT NULL,
  `laptop_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `hp` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` int NOT NULL DEFAULT '1',
  `durasi` int NOT NULL DEFAULT '1',
  `durasi_type` enum('harian','mingguan','bulanan') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_price` decimal(15,2) NOT NULL,
  `denda` decimal(12,2) NOT NULL DEFAULT '0.00',
  `status` enum('pending','approved','rejected','proses_sewa','menunggu_pengembalian','pengembalian_diterima','terkena_denda','selesai') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `rejection_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `tgl_mulai` date DEFAULT NULL,
  `tgl_selesai` datetime DEFAULT NULL,
  `tgl_pengembalian` date DEFAULT NULL,
  `kondisi_barang` enum('baik','rusak_ringan','rusak_berat') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan_pengembalian` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `foto_pengembalian` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ktp_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `rating` tinyint DEFAULT NULL,
  `komentar` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `admin_reply_rating` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `laptop_id`, `user_id`, `nama`, `hp`, `jumlah`, `durasi`, `durasi_type`, `total_price`, `denda`, `status`, `rejection_reason`, `tgl_mulai`, `tgl_selesai`, `tgl_pengembalian`, `kondisi_barang`, `catatan_pengembalian`, `foto_pengembalian`, `ktp_path`, `catatan`, `rating`, `komentar`, `admin_reply_rating`, `created_at`, `updated_at`) VALUES
(1, 22, 3, 'Ilham Kurniadi', '081327272684', 1, 1, 'harian', '650000.00', '0.00', 'selesai', NULL, '2025-10-13', '2025-10-14 00:00:00', '2025-10-26', 'baik', 'aman ming', 'foto_pengembalian/PnAx4aE2bGKkCGyEjYX8sXU1DNmrklZwMuMq9b0v.jpg', 'ktp/1760335315_OiFRr.jpeg', NULL, 5, 'applikasinya keren', NULL, '2025-10-13 06:01:56', '2025-10-26 09:06:04'),
(2, 21, 3, 'Mulqi Faturrahman', '082110833982', 1, 1, 'harian', '700000.00', '0.00', 'pending', NULL, '2025-10-14', '2025-10-15 00:00:00', NULL, NULL, NULL, NULL, 'ktp/1760411799_UQ4Nz.jpeg', NULL, NULL, NULL, NULL, '2025-10-14 03:16:41', '2025-10-14 03:16:41'),
(3, 22, 3, 'Muhammad Farhan', '081414227622', 1, 1, 'harian', '650000.00', '0.00', 'selesai', NULL, '2025-10-14', '2025-10-15 00:00:00', '2025-10-14', 'baik', 'aman min', 'foto_pengembalian/0gGzyI7Uj9KfPRCnRjfFjc2XQQYGOAQRUKQWWviS.jpg', 'ktp/1760418083_iFnfs.jpeg', NULL, 5, 'Pelayanan bagus', 'Terimakasih sudah bertransaksi di applikasi kami', '2025-10-14 05:01:25', '2025-11-01 17:29:42'),
(4, 16, 2, 'Rafi Nujuhijrah', '087357234275', 1, 1, 'mingguan', '2100000.00', '0.00', 'menunggu_pengembalian', NULL, '2025-10-14', '2025-10-21 00:00:00', '2025-10-14', 'baik', 'aman min', 'foto_pengembalian/xwL2uheikyPugigkVL0C8UQvVoYDZDkFznwUcBvl.jpg', 'ktp/1760424217_PkuKP.jpeg', NULL, NULL, NULL, NULL, '2025-10-14 06:43:38', '2025-10-14 06:50:59'),
(5, 5, 3, 'Mamang Garut', '082764284628', 1, 1, 'mingguan', '1400000.00', '0.00', 'proses_sewa', NULL, '2025-10-23', '2025-10-30 00:00:00', NULL, NULL, NULL, NULL, 'ktp/1761207238_rBewZ.jpeg', NULL, NULL, NULL, NULL, '2025-10-23 08:14:00', '2025-10-24 08:48:27'),
(7, 12, 3, 'dony kritiawani', '082183628713', 1, 1, 'bulanan', '13500000.00', '0.00', 'rejected', 'data kamu tidak benar', '2025-11-01', '2025-12-01 00:00:00', NULL, NULL, NULL, NULL, 'ktp/1762004429_ADD8p.jpg', NULL, NULL, NULL, NULL, '2025-11-01 13:40:29', '2025-11-09 13:59:56');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` enum('admin','petugas','penyewa') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'penyewa',
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `foto`) VALUES
(1, 'raxsyi hanz', 'raxsyihanz25@gmail.com', '2025-10-09 10:23:37', '$2y$12$osfY3suQE08h2LnxodCoouxmCi4VJVdKlBDotKPqTjOnD19owwj36', NULL, '2025-10-09 10:23:28', '2025-11-01 15:06:26', 'admin', NULL),
(2, 'ldz crazy', 'ldzcrazy66@gmail.com', '2025-10-09 17:36:19', '$2y$12$/UVBT/zdMIX7ZbZghWQzR..8hKeOQcR0iL3VITLyZ/HX5ObNnZDJ6', NULL, '2025-10-09 17:35:31', '2025-10-09 17:36:19', 'penyewa', NULL),
(3, 'Muhammad Farhan', 'farhannnnn2008@gmail.com', '2025-10-13 04:28:09', '$2y$12$6HBzUycgv1ds.x9NSFymferH6O.k.dv0IpkAAs1QSDCGBRxNXtc7O', 'PuxzVqBsYHDu9Tq2t5SDWXjBYimOSHVYu9EN8c27deiZFvqSjUnZcthmftel', '2025-10-13 04:27:51', '2025-11-01 14:59:52', 'penyewa', NULL),
(4, 'dony salmanan', 'ptsewaqu@gmail.com', NULL, '$2y$12$tbkCd57PpkC08eOeRPM0KefyJ5Z3fnbce8VEVeZWcZOLJG1pLCkCS', NULL, '2025-10-26 09:12:01', '2025-10-26 09:12:01', 'penyewa', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `laptops`
--
ALTER TABLE `laptops`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `transaction_id` (`transaction_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transactions_laptop_id_foreign` (`laptop_id`),
  ADD KEY `transactions_user_id_foreign` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `laptops`
--
ALTER TABLE `laptops`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reports_ibfk_2` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_laptop_id_foreign` FOREIGN KEY (`laptop_id`) REFERENCES `laptops` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
