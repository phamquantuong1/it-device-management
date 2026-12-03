-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: db:3306
-- Thời gian đã tạo: Th12 03, 2026 lúc 11:08 AM
-- Phiên bản máy phục vụ: 8.0.46
-- Phiên bản PHP: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `device_management`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `departments`
--

CREATE TABLE `departments` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `departments`
--

INSERT INTO `departments` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'IT', 'Phòng Công nghệ thông tin', '2026-11-11 14:36:42', '2026-11-11 14:36:42'),
(2, 'Marketing', 'Phòng Marketing', '2026-11-11 14:36:42', '2026-11-11 14:36:42'),
(3, 'Kế toán', 'Phòng Kế toán', '2026-11-11 14:36:42', '2026-11-11 14:36:42'),
(4, 'Nhân sự', 'Phòng nhân sự', '2026-11-13 07:37:37', '2026-11-13 07:37:37');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `devices`
--

CREATE TABLE `devices` (
  `id` bigint UNSIGNED NOT NULL,
  `device_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `device_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `device_type` enum('Computer','Laptop','Monitor','Printer','Projector') COLLATE utf8mb4_unicode_ci NOT NULL,
  `device_type_id` bigint UNSIGNED DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `employee_id` bigint UNSIGNED DEFAULT NULL,
  `purchase_date` date DEFAULT NULL,
  `warranty_expiry_date` date DEFAULT NULL,
  `status` enum('Đang hoạt động','Cần bảo trì','Ngừng hoạt động') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Đang hoạt động',
  `description` text COLLATE utf8mb4_unicode_ci,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `maintenance_note` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `devices`
--

INSERT INTO `devices` (`id`, `device_code`, `device_name`, `device_type`, `device_type_id`, `location`, `employee_id`, `purchase_date`, `warranty_expiry_date`, `status`, `description`, `image_path`, `created_at`, `updated_at`, `maintenance_note`, `created_by`) VALUES
(13, 'PC05', 'Máy tính 05', 'Computer', 1, 'IT', 1, '2026-11-11', '2027-03-12', 'Đang hoạt động', 'Intel 15th, RAM 16GB', 'devices/JHHjigIgwko3LvFLLfezHHzBJAZ9KbPK7UFCiLl0.jpg', '2026-11-12 21:16:09', '2026-11-12 21:16:09', NULL, NULL),
(14, 'LT05', 'Laptop 05', 'Laptop', 2, 'IT', 1, '2026-11-13', '2027-07-14', 'Đang hoạt động', 'Laptop Asus', 'devices/T1mwQYDXWoVxp6EUD73xkohr6tndU2LVcurV2oHU.webp', '2026-11-13 07:31:41', '2026-11-13 07:35:04', NULL, NULL),
(15, 'M05', 'Màn hình 05', 'Monitor', 3, 'Marketing', 4, '2026-11-13', '2027-02-13', 'Cần bảo trì', 'Màn hình Asus', 'devices/ZQlXFwGsuUdISLqBgtXU27wBz7cYDoEVrIquco3R.jpg', '2026-11-13 09:08:36', '2026-11-13 09:10:54', NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `device_types`
--

CREATE TABLE `device_types` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `device_types`
--

INSERT INTO `device_types` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Computer', 'Máy tính để bàn', '2026-11-13 08:17:51', '2026-11-13 08:17:51'),
(2, 'Laptop', 'Máy tính xách tay', '2026-11-13 08:17:51', '2026-11-13 08:17:51'),
(3, 'Monitor', 'Màn hình máy tính', '2026-11-13 08:17:51', '2026-11-13 08:17:51'),
(4, 'Printer', 'Máy in', '2026-11-13 08:17:51', '2026-11-13 08:17:51'),
(5, 'Projector', 'Máy chiếu', '2026-11-13 08:17:51', '2026-11-13 08:17:51');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `employees`
--

CREATE TABLE `employees` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `department_id` bigint UNSIGNED DEFAULT NULL,
  `department` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `employees`
--

INSERT INTO `employees` (`id`, `user_id`, `department_id`, `department`, `phone`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 'IT', '0384888888', '2026-11-11 21:43:52', '2026-11-11 21:48:41'),
(3, 5, 3, 'Kế toán', '0384777777', '2026-11-12 12:21:41', '2026-11-12 12:21:41'),
(4, 6, 2, 'Marketing', '0384666666', '2026-11-12 12:22:28', '2026-11-12 12:22:28'),
(5, 7, 4, 'Nhân sự', '0384111111', '2026-11-13 09:12:24', '2026-11-13 09:12:24'),
(6, 8, 1, 'IT', '0384444444', '2026-11-14 11:47:13', '2026-11-14 11:47:13');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `maintenance_histories`
--

CREATE TABLE `maintenance_histories` (
  `id` bigint UNSIGNED NOT NULL,
  `device_id` bigint UNSIGNED NOT NULL,
  `maintenance_date` date NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `performed_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `assigned_employee_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `maintenance_histories`
--

INSERT INTO `maintenance_histories` (`id`, `device_id`, `maintenance_date`, `content`, `status`, `performed_by`, `assigned_employee_name`, `note`, `image_path`, `created_at`, `updated_at`) VALUES
(36, 13, '2026-11-12', 'Khởi tạo thiết bị', 'Đang hoạt động', 'Admin', 'Nguyễn Văn A', NULL, 'devices/JHHjigIgwko3LvFLLfezHHzBJAZ9KbPK7UFCiLl0.jpg', '2026-11-12 21:16:09', '2026-11-12 21:16:09'),
(37, 14, '2026-11-13', 'Khởi tạo thiết bị', 'Đang hoạt động', 'Admin', 'Nguyễn Văn B', NULL, 'devices/T1mwQYDXWoVxp6EUD73xkohr6tndU2LVcurV2oHU.webp', '2026-11-13 07:31:41', '2026-11-13 07:31:41'),
(38, 14, '2026-11-13', 'Thay đổi trạng thái: Hỏng màn hình', 'Cần bảo trì', 'Admin', 'Nguyễn Văn B', 'Cần thay màn hình', 'devices/T1mwQYDXWoVxp6EUD73xkohr6tndU2LVcurV2oHU.webp', '2026-11-13 07:33:36', '2026-11-13 07:33:36'),
(39, 14, '2026-11-13', 'Thay đổi trạng thái: Hỏng màn hình', 'Đang hoạt động', 'Admin', 'Nguyễn Văn B', 'Đã thay màn hình mới', 'devices/T1mwQYDXWoVxp6EUD73xkohr6tndU2LVcurV2oHU.webp', '2026-11-13 07:34:33', '2026-11-13 07:34:33'),
(40, 14, '2026-11-13', 'Thay đổi nhân viên được phân công: Nguyễn Văn A', 'Đang hoạt động', 'Admin', 'Nguyễn Văn A', NULL, 'devices/T1mwQYDXWoVxp6EUD73xkohr6tndU2LVcurV2oHU.webp', '2026-11-13 07:35:04', '2026-11-13 07:35:04'),
(41, 15, '2026-11-13', 'Khởi tạo thiết bị', 'Đang hoạt động', 'Admin', 'Nguyễn Văn A', NULL, 'devices/ZQlXFwGsuUdISLqBgtXU27wBz7cYDoEVrIquco3R.jpg', '2026-11-13 09:08:36', '2026-11-13 09:08:36'),
(42, 15, '2026-11-13', 'Thay đổi nhân viên được phân công: Nguyễn Văn C', 'Đang hoạt động', 'Admin', 'Nguyễn Văn C', NULL, 'devices/ZQlXFwGsuUdISLqBgtXU27wBz7cYDoEVrIquco3R.jpg', '2026-11-13 09:09:43', '2026-11-13 09:09:43'),
(43, 15, '2026-11-13', 'Thay đổi trạng thái: Màn hình hỏng', 'Cần bảo trì', 'Admin', 'Nguyễn Văn C', NULL, 'devices/ZQlXFwGsuUdISLqBgtXU27wBz7cYDoEVrIquco3R.jpg', '2026-11-13 09:10:54', '2026-11-13 09:10:54');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_01_140411_create_devices_table', 2),
(5, '2026_11_01_140437_create_maintenance_histories_table', 2),
(6, '2026_11_02_043642_add_maintenance_note_to_devices_table', 3),
(7, '2026_11_02_052237_add_status_to_maintenance_histories_table', 4),
(8, '2026_11_03_042215_add_role_to_users_table', 5),
(9, '2026_11_03_042332_add_created_by_to_devices_table', 5),
(10, '2026_11_09_204137_add_purchase_and_warranty_dates_to_devices_table', 6),
(11, '2026_11_11_193642_add_image_path_to_devices_table', 7),
(12, '2026_11_11_193655_add_image_path_to_maintenance_histories_table', 7),
(13, '2026_11_11_210738_create_employees_table', 8),
(14, '2026_11_11_211211_add_employee_id_to_devices_table', 9),
(15, '2026_11_11_213419_create_departments_table', 10),
(16, '2026_11_11_213837_add_department_id_to_employees_table', 11),
(17, '2026_11_12_121006_add_assigned_employee_name_to_maintenance_histories_table', 12),
(18, '2026_11_13_081516_create_device_types_table', 13),
(19, '2026_11_13_081630_seed_default_device_types', 13),
(20, '2026_11_13_081724_add_device_type_id_to_devices_table', 13);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('0c04t1XIfQnCGjY0VIfgS8QsNEahKcauaSIE3P4o', 1, '172.19.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoidERUaVZrNXlXQkF1TzVtaVNrSUdocER2N1ZPZHluY2tOSW9nYk1KVyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjE6e2k6MDtzOjc6InN1Y2Nlc3MiO31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6IjE0MWM3MDQ4NjhmYWY0NDEyMjdiNjNhMDFjZDk2YjJmM2Q1MmFjYzY0YjU0MDI0Y2Y3MTY5MTRmYjE5ZTYwNDUiO3M6Nzoic3VjY2VzcyI7czoyNzoixJDEg25nIG5o4bqtcCB0aMOgbmggY8O0bmchIjt9', 1794629275),
('11tfP5MCQtRkE2YAEhA9lunSHGZbT1yi770cF72l', 1, '172.19.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoicG1IU2liOHpsNG5qSjkyd2lwZFk1M0daTXRBYkJVZUpNMDRwcFgzNyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6IjE0MWM3MDQ4NjhmYWY0NDEyMjdiNjNhMDFjZDk2YjJmM2Q1MmFjYzY0YjU0MDI0Y2Y3MTY5MTRmYjE5ZTYwNDUiO30=', 1794748640),
('6bmYQj16V3HiFO0thkCZKd176jonFuONqbBiID8I', NULL, '172.19.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiNHE5RjFBSGNnRGFWNEg5QUJIZDAzUkw4OXp1dWlxTXpKTHFGY08xMiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1794649156),
('f4u1y182quslp2CzbCLYGA8LPuLZYvDYcvSBuvCO', NULL, '172.19.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiODVrSzNYQ0g5UmVvRGFkMTdJRFF6b1RuYmMwbVU2YjQ2V0VjYXNhbCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1794649171),
('fpUutJEmJzCtCiDejZK4fjHgLf3w2W7WQ0t1ov6s', 1, '172.19.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoicWg0eFdyczhWWVJ3MjNkZzBXd3NsV083Z1pXbkRaWjgwdjVoUVhQQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9kZXZpY2VzIjtzOjU6InJvdXRlIjtzOjEzOiJkZXZpY2VzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiMTQxYzcwNDg2OGZhZjQ0MTIyN2I2M2EwMWNkOTZiMmYzZDUyYWNjNjRiNTQwMjRjZjcxNjkxNGZiMTllNjA0NSI7fQ==', 1794649437),
('FRVb8JkXwKUkt2P6HylKmxsC9mLlvInQYQkid6WK', NULL, '172.19.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiamxHUE5kT2NSQzE3NDFzZUJ2aEQ1ZUFkYXQ5SnpkUmRPb1BaZ3ZCaCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1794648248),
('HrVigUy9jqsjXI2gsq7zBKYyNKcAQSIPA1NxQ32T', 1, '172.19.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoib3NOR01CM09OOUIwUjJvcG5QUXY1T01XdXBLYm9qREtMaWtYbXVMTiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiMTQxYzcwNDg2OGZhZjQ0MTIyN2I2M2EwMWNkOTZiMmYzZDUyYWNjNjRiNTQwMjRjZjcxNjkxNGZiMTllNjA0NSI7fQ==', 1794632377),
('iBYLcVbUIXvOsOrQNlihpakzPEDu6AyyEQUBkZxj', NULL, '172.19.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiRUF2UmtmdDFnbHhjclpUUnRXT0NraW1aajVYZnV2VDBFOXZHQlFyeCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1794649189),
('RnetIGWUmAwTPDwbQBEBwu8MhUSyWKjKiYIFZakJ', 1, '172.19.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiNlJ2Z2tJM1hHd3pFWk9GUXhRN2RPQlFDTnoyMXhaUWtvZnc4dDRjSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9lbXBsb3llZXMvY3JlYXRlIjtzOjU6InJvdXRlIjtzOjE2OiJlbXBsb3llZXMuY3JlYXRlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiMTQxYzcwNDg2OGZhZjQ0MTIyN2I2M2EwMWNkOTZiMmYzZDUyYWNjNjRiNTQwMjRjZjcxNjkxNGZiMTllNjA0NSI7fQ==', 1794632419),
('tj17yBb0MKyMXUPrxnAFKYkEvibCQi1TH05LCfz6', 3, '172.19.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiY2Z0RXpuT2I5eUFXc1FtVDlIZldPenZKMzM2R25DZ0RxeDREdXpVbCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9lbXBsb3llZS9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6MTg6ImVtcGxveWVlLmRhc2hib2FyZCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6Ijc3ZDQ3MjdlNzUxODQzNDdiMTk1NDVkMjJlYWFjMDNlOTVlMTI4OGFhNTU5MWYwZjZkMzRkMzMzMzk1Y2Y1MWUiO30=', 1794649142);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(1, 'Admin', 'admin@gmail.com', NULL, '$2y$12$X0pbIAT5pgjthYTZ7gdm0u63RfDOJ2MWv5nLUXVRCQSld.8/MKtK.', NULL, '2026-11-02 12:32:14', '2026-11-08 08:51:53', 'admin'),
(2, 'Admin 2', 'admin2@gmail.com', NULL, '$2y$12$Qg/TOh7BZfHwoHDAWy8aBOYa5Fl92LuUDVZgCxHo8W8WsNeECcQmG', NULL, '2026-11-03 12:25:22', '2026-11-03 12:25:22', 'admin'),
(3, 'Nguyễn Văn A', 'a@gmail.com', NULL, '$2y$12$3TWo0DFtfSCxYAeCfiw6te0DmowVqxrA3Q/bCHXDiG.lSemk92XX2', NULL, '2026-11-11 21:43:52', '2026-11-12 11:23:06', 'user'),
(5, 'Nguyễn Văn B', 'b@gmail.com', NULL, '$2y$12$sCiwzv4G7R1YvjYcqreuX.r.SFNPc.z9Ch3qr/wKKQaYNNsMT6U5G', NULL, '2026-11-12 12:21:41', '2026-11-12 12:21:41', 'user'),
(6, 'Nguyễn Văn C', 'c@gmail.com', NULL, '$2y$12$NSiINLbypYqzLxD5ZiHz9.1FAjzuihW5X0myB/sDibv8Ea7mJVBdW', NULL, '2026-11-12 12:22:28', '2026-11-12 12:22:28', 'user'),
(7, 'Nguyễn Văn D', 'd@gmail.com', NULL, '$2y$12$R0y24DGVhddHu5PRKr6PLO/.J463vZn3E8iS9hH2ZwEujJrB1Xgi.', NULL, '2026-11-13 09:12:24', '2026-11-13 09:12:24', 'user'),
(8, 'Nguyễn Văn E', 'e@gmail.com', NULL, '$2y$12$I3kj7OOXgRMufNYUBZ12KeVFNfzMrX9ox7peN6X7fiEvkg4kJJo7C', NULL, '2026-11-14 11:47:13', '2026-11-14 11:47:13', 'user');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Chỉ mục cho bảng `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Chỉ mục cho bảng `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `departments_name_unique` (`name`);

--
-- Chỉ mục cho bảng `devices`
--
ALTER TABLE `devices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `devices_device_code_unique` (`device_code`),
  ADD KEY `devices_created_by_foreign` (`created_by`),
  ADD KEY `devices_employee_id_foreign` (`employee_id`),
  ADD KEY `devices_device_type_id_foreign` (`device_type_id`);

--
-- Chỉ mục cho bảng `device_types`
--
ALTER TABLE `device_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `device_types_name_unique` (`name`);

--
-- Chỉ mục cho bảng `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employees_user_id_unique` (`user_id`),
  ADD KEY `employees_department_id_foreign` (`department_id`);

--
-- Chỉ mục cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Chỉ mục cho bảng `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Chỉ mục cho bảng `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `maintenance_histories`
--
ALTER TABLE `maintenance_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `maintenance_histories_device_id_foreign` (`device_id`);

--
-- Chỉ mục cho bảng `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Chỉ mục cho bảng `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `devices`
--
ALTER TABLE `devices`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT cho bảng `device_types`
--
ALTER TABLE `device_types`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `maintenance_histories`
--
ALTER TABLE `maintenance_histories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT cho bảng `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `devices`
--
ALTER TABLE `devices`
  ADD CONSTRAINT `devices_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `devices_device_type_id_foreign` FOREIGN KEY (`device_type_id`) REFERENCES `device_types` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `devices_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL;

--
-- Ràng buộc cho bảng `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `employees_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `maintenance_histories`
--
ALTER TABLE `maintenance_histories`
  ADD CONSTRAINT `maintenance_histories_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
