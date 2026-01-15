-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1:3306
-- Thời gian đã tạo: Th1 15, 2026 lúc 03:02 PM
-- Phiên bản máy phục vụ: 8.4.7
-- Phiên bản PHP: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `donhang_db`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
CREATE TABLE IF NOT EXISTS `cart_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `san_pham_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `cart_items_user_id_foreign` (`user_id`),
  KEY `cart_items_san_pham_id_foreign` (`san_pham_id`)
) ENGINE=MyISAM AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `cart_items`
--

INSERT INTO `cart_items` (`id`, `user_id`, `san_pham_id`, `created_at`, `updated_at`, `quantity`) VALUES
(22, 1, 1, '2025-12-17 00:28:13', '2025-12-17 00:28:13', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitiet_donhang`
--

DROP TABLE IF EXISTS `chitiet_donhang`;
CREATE TABLE IF NOT EXISTS `chitiet_donhang` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `donhang_id` bigint UNSIGNED NOT NULL,
  `sanpham_id` bigint UNSIGNED NOT NULL,
  `so_luong` int NOT NULL,
  `don_gia` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `chitiet_donhang_donhang_id_foreign` (`donhang_id`),
  KEY `chitiet_donhang_sanpham_id_foreign` (`sanpham_id`)
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chitiet_donhang`
--

INSERT INTO `chitiet_donhang` (`id`, `donhang_id`, `sanpham_id`, `so_luong`, `don_gia`, `created_at`, `updated_at`) VALUES
(16, 14, 5, 1, 50000.00, '2025-12-23 10:53:52', '2025-12-23 10:53:52'),
(15, 14, 6, 1, 50000.00, '2025-12-23 10:53:52', '2025-12-23 10:53:52'),
(14, 13, 3, 1, 300000.00, '2025-12-23 08:05:07', '2025-12-23 08:05:07'),
(13, 13, 12, 1, 300000.00, '2025-12-23 08:05:07', '2025-12-23 08:05:07'),
(12, 12, 2, 1, 250000.00, '2025-12-17 00:26:44', '2025-12-17 00:26:44'),
(11, 11, 1, 1, 220000.00, '2025-12-17 00:26:22', '2025-12-17 00:26:22'),
(10, 10, 6, 2, 50000.00, '2025-12-17 00:04:34', '2025-12-17 00:04:34'),
(9, 10, 5, 1, 50000.00, '2025-12-17 00:04:34', '2025-12-17 00:04:34'),
(17, 15, 16, 2, 50000.00, '2025-12-23 11:58:35', '2025-12-23 11:58:35'),
(18, 16, 12, 1, 300000.00, '2025-12-28 02:45:41', '2025-12-28 02:45:41');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `donhang`
--

DROP TABLE IF EXISTS `donhang`;
CREATE TABLE IF NOT EXISTS `donhang` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `tong_tien` decimal(10,2) NOT NULL,
  `trang_thai` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'moi',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `donhang_user_id_foreign` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `donhang`
--

INSERT INTO `donhang` (`id`, `user_id`, `tong_tien`, `trang_thai`, `created_at`, `updated_at`) VALUES
(16, 16, 300000.00, 'paid', '2025-12-28 02:45:41', '2025-12-28 02:46:03'),
(15, 13, 100000.00, 'cancelled', '2025-12-23 11:58:35', '2025-12-24 02:27:41'),
(14, 12, 100000.00, 'paid', '2025-12-23 10:53:52', '2025-12-23 11:14:04'),
(13, 11, 600000.00, 'paid', '2025-12-23 08:05:07', '2025-12-23 10:40:01'),
(12, 3, 250000.00, 'paid', '2025-12-17 00:26:44', '2025-12-21 11:50:21'),
(11, 3, 220000.00, 'cancelled', '2025-12-17 00:26:22', '2025-12-21 11:50:46'),
(10, 3, 150000.00, 'paid', '2025-12-17 00:04:34', '2025-12-23 10:40:16');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_12_12_181551_create_carts_table', 1),
(5, '2025_12_12_181840_create_cart_items_table', 1),
(8, '2025_12_13_124126_create_san_pham_table', 2),
(9, '2018_12_23_120000_create_shoppingcart_table', 3),
(10, '2025_12_14_073042_create_donhang_table', 4),
(11, '2025_12_14_073050_create_chitiet_donhang_table', 4),
(12, '2025_12_15_170055_create_cart_items_table', 5),
(13, '2025_12_15_172518_add_columns_to_cart_items_table', 6),
(14, '2025_12_24_165002_add_phone_to_users_table', 7);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `san_pham`
--

DROP TABLE IF EXISTS `san_pham`;
CREATE TABLE IF NOT EXISTS `san_pham` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `ten_san_pham` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gia` decimal(10,2) NOT NULL,
  `loai` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hinh` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `huong_vi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cau_truc` text COLLATE utf8mb4_unicode_ci,
  `trang_tri` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bao_quan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phan_loai` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `san_pham_slug_unique` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `san_pham`
--

INSERT INTO `san_pham` (`id`, `ten_san_pham`, `gia`, `loai`, `hinh`, `slug`, `huong_vi`, `cau_truc`, `trang_tri`, `bao_quan`, `phan_loai`) VALUES
(12, 'Bánh mây việt quất', 300000.00, 'banhmay', '/img/banh_may_vietquat.png', 'banh-may-viet-quat-69491c50c27e2', 'Ngọt dịu, chua nhẹ vị việt quất', 'Bông lan mềm, Kem tươi, Mứt việt quất', 'Việt quất tươi', 'Bảo quản lạnh, dùng trong ngày', 'Bánh Mây'),
(3, 'Bánh kem việt quất', 300000.00, 'banhkem', '/img/banh_kem_vietquat.png', 'banh-kem-viet-quat', 'Béo nhẹ, thơm việt quất', 'Bông lan,Kem tươi,Việt quất nghiền', 'Việt quất và kem', 'Bảo quản lạnh', 'Bánh Kem'),
(4, 'Bánh sừng bò', 50000.00, 'banhnuong', '/img/banhsungbo.png', 'banh-sung-bo', 'Béo bơ, thơm giòn', 'Vỏ bánh bơ nhiều lớp', 'Không trang trí', 'Nhiệt độ thường', 'Bánh Nướng'),
(5, 'Bánh sừng bò dâu', 50000.00, 'banhnuong', '/img/banhsungbodautay.png', 'banh-sung-bo-dau', 'Ngọt nhẹ, thơm dâu', 'Bánh sừng bò,Nhân dâu', 'Phủ dâu', 'Nhiệt độ thường', 'Bánh Nướng'),
(6, 'Bánh sừng bò socola', 50000.00, 'banhnuong', '/img/banhsungbosocola.png', 'banh-sung-bo-socola', 'Ngọt đắng nhẹ vị socola', 'Bánh sừng bò, Nhân socola', 'Sốt socola', 'Nhiệt độ thường', 'Bánh Nướng'),
(10, 'Bánh kem cam', 220000.00, 'banhkem', '/img/banh_kem_cam.png', 'banh-kem-cam-69491c50b97d9', 'Chua nhẹ, thơm cam', 'Bông lan cam,Kem tươi,Mứt cam', 'Lát cam tươi', 'Bảo quản lạnh', 'Bánh Kem'),
(11, 'Bánh kem đào', 250000.00, 'banhkem', '/img/banh_kem_dao.png', 'banh-kem-dao-69491c50c1224', 'Ngọt dịu, thơm đào', 'Bông lan,Kem tươi,Đào ngâm', 'Lát đào', 'Bảo quản lạnh', 'Bánh Kem'),
(13, 'Bánh mây dâu', 300000.00, 'banhmay', '/img/banhmay_dau.png', 'banh-may-dau-69491c50c2c35', 'Ngọt nhẹ, chua dâu', 'Bông lan mềm, Kem tươi, Mứt dâu', 'Dâu tươi', 'Bảo quản lạnh', 'Bánh Mây'),
(14, 'Bánh mây', 150000.00, 'banhmay', '/img/banhmay.png', 'banh-may-6949207d1acfd', 'Ngọt nhẹ, béo kem', 'Bông lan, Kem tươi', 'Kem trắng', 'Bảo quản lạnh', 'Bánh Mây');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('R8aZzJ1947Ku9e6vNvqKHFgg7FXJOjoVIGbeL1Y7', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiV0Q2MXJxVU9ucVd0eUg0SXhrYzRoVlVBQWxjSDlyQlZvdFBUT1E0ZSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1768489133);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `shoppingcart`
--

DROP TABLE IF EXISTS `shoppingcart`;
CREATE TABLE IF NOT EXISTS `shoppingcart` (
  `identifier` varchar(100) COLLATE utf8mb3_unicode_ci NOT NULL,
  `instance` varchar(100) COLLATE utf8mb3_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`identifier`,`instance`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Phan Dat Thanh Danh', 'phandatthanhdanh789@gmail.com', NULL, '$2y$12$3qPi15qzXwFeTXINyLg4ge.kXf59BFc/CxVP7Bdhsq.v5mdEZxNMm', NULL, '2025-12-13 07:02:39', '2025-12-13 07:02:39'),
(2, 'Nguyễn Văn A', 'a@gmail.com', NULL, '$2y$12$2P6i5WbIvmcM3.YJJMHA9OH8CQRK/6qJBItACEb/EirmnkSGUDBv6', NULL, '2025-12-13 07:43:13', '2025-12-13 07:43:13'),
(3, 'Nguyễn Thanh Tùng', 'tung@gmail.com', NULL, '$2y$12$1sk4OZPVEPNqMy4FUlNsJ.Hl.JD5Q.tN/vKSzWD.gofEx53BL7Uei', NULL, '2025-12-13 08:15:45', '2025-12-13 08:15:45'),
(4, 'Trần Văn Minh', 'minh@gmail.com', NULL, '$2y$12$ue0Qo0F8YF.xbuNur0UW5.VwxE821jiTZwKIrbX7kqYnSXZERO7Ze', NULL, '2025-12-13 08:54:59', '2025-12-13 08:54:59'),
(11, 'Quang Hải', 'hai@gmail.com', NULL, '$2y$12$IH1MZHC9AAlQGhoZDX7ZT.7IjUlHvP1tY3vTI52yr.0xQr40PpVKq', NULL, '2025-12-23 08:00:37', '2025-12-23 08:00:37'),
(12, 'Minh Hiền', 'hien@gmail.com', NULL, '$2y$12$ExzLdUt4H8tqXn6DXx5oVO0KHP7nHyVDCWFNL6CpbzEBstZtFUX5u', NULL, '2025-12-23 10:52:37', '2025-12-23 10:52:37'),
(13, 'Trần Linh', 'linh@gmail.com', NULL, '$2y$12$TUTeZpkbbvh4jztQhwPjxeks6MUS.vbqSpc/Mzc2SuCdMYYAtomQS', NULL, '2025-12-23 11:57:54', '2025-12-23 11:57:54'),
(14, 'Thành', 'thanh@gmail.com', NULL, '$2y$12$V9SktGB2NJou.EEd1HM/n.3pHngJGWnob4oqKAP1Eo0mX0ThRsg5S', NULL, '2025-12-24 02:35:42', '2025-12-24 02:35:42');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
