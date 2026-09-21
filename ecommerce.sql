-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 20, 2026 at 03:34 PM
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
-- Database: `ecommerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `logo`, `status`, `is_featured`, `created_at`, `updated_at`) VALUES
(1, 'Apple', 'apple', 'https://picsum.photos/200/100?random=21', 1, 1, '2026-09-20 05:47:44', '2026-09-20 05:47:44'),
(2, 'Samsung', 'samsung', 'https://picsum.photos/200/100?random=57', 1, 0, '2026-09-20 05:47:44', '2026-09-20 05:47:44'),
(3, 'Sony', 'sony', 'https://picsum.photos/200/100?random=36', 1, 1, '2026-09-20 05:47:44', '2026-09-20 05:47:44'),
(4, 'Nike', 'nike', 'https://picsum.photos/200/100?random=5', 1, 0, '2026-09-20 05:47:44', '2026-09-20 05:47:44'),
(5, 'Adidas', 'adidas', 'https://picsum.photos/200/100?random=34', 1, 0, '2026-09-20 05:47:44', '2026-09-20 05:47:44'),
(6, 'Puma', 'puma', 'https://picsum.photos/200/100?random=16', 1, 0, '2026-09-20 05:47:44', '2026-09-20 05:47:44'),
(7, 'LG', 'lg', 'https://picsum.photos/200/100?random=52', 1, 1, '2026-09-20 05:47:44', '2026-09-20 05:47:44'),
(8, 'Dell', 'dell', 'https://picsum.photos/200/100?random=63', 1, 1, '2026-09-20 05:47:44', '2026-09-20 05:47:44'),
(9, 'HP', 'hp', 'https://picsum.photos/200/100?random=98', 1, 0, '2026-09-20 05:47:44', '2026-09-20 05:47:44'),
(10, 'Canon', 'canon', 'https://picsum.photos/200/100?random=34', 1, 0, '2026-09-20 05:47:44', '2026-09-20 05:47:44'),
(11, 'Panasonic', 'panasonic', 'https://picsum.photos/200/100?random=54', 1, 1, '2026-09-20 05:47:44', '2026-09-20 05:47:44'),
(12, 'Rolex', 'rolex', 'https://picsum.photos/200/100?random=21', 1, 0, '2026-09-20 05:47:45', '2026-09-20 05:47:45');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('ecommerce-cache-spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:28:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:14:\"dashboard.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:9:\"role.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:11:\"role.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:9:\"role.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:11:\"role.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:15:\"permission.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:17:\"permission.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:15:\"permission.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:17:\"permission.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:9:\"user.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:11:\"user.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:9:\"user.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:11:\"user.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:13;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:13:\"category.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:14;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:15:\"category.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:15;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:13:\"category.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:16;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:15:\"category.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:17;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:12:\"product.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:18;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:14:\"product.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:19;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:12:\"product.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:20;a:4:{s:1:\"a\";i:21;s:1:\"b\";s:14:\"product.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:21;a:4:{s:1:\"a\";i:22;s:1:\"b\";s:10:\"order.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:22;a:4:{s:1:\"a\";i:23;s:1:\"b\";s:10:\"order.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:23;a:4:{s:1:\"a\";i:24;s:1:\"b\";s:12:\"order.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:24;a:4:{s:1:\"a\";i:25;s:1:\"b\";s:15:\"subscriber.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:25;a:4:{s:1:\"a\";i:26;s:1:\"b\";s:17:\"subscriber.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:26;a:4:{s:1:\"a\";i:27;s:1:\"b\";s:15:\"subscriber.edit\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:27;a:4:{s:1:\"a\";i:28;s:1:\"b\";s:17:\"subscriber.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}}s:5:\"roles\";a:3:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:5:\"Admin\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:7:\"Manager\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:5:\"Staff\";s:1:\"c\";s:3:\"web\";}}}', 1789990215),
('ecommerce-cache-tukadiyabhakti233@gmail.com|::1', 'i:2;', 1789906505),
('ecommerce-cache-tukadiyabhakti233@gmail.com|::1:timer', 'i:1789906505;', 1789906505);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `coupon_code` varchar(255) DEFAULT NULL,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `session_id`, `coupon_code`, `discount_amount`, `created_at`, `updated_at`) VALUES
(2, 2, NULL, NULL, 0.00, '2026-09-20 05:59:48', '2026-09-20 06:15:10'),
(3, NULL, '0p64pIy65FnudONKtnrbvRsvowIox9d3gtIUYnOH', NULL, 0.00, '2026-09-20 06:42:42', '2026-09-20 06:42:42'),
(5, 1, NULL, NULL, 0.00, '2026-09-20 06:46:33', '2026-09-20 06:46:33'),
(6, NULL, 'fcBrSSqltUngj56FLcyr8hpYIcaRiUU7lrj3cWti', NULL, 0.00, '2026-09-20 07:23:53', '2026-09-20 07:23:53');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cart_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `cart_id`, `product_id`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(2, 2, 7, 1, 200.68, '2026-09-20 06:45:39', '2026-09-20 06:45:39'),
(4, 5, 512, 1, 476.77, '2026-09-20 06:46:33', '2026-09-20 06:46:33');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `image`, `banner_image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Home & Kitchen', 'home-kitchen', 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=600&q=80', 'sliders/home_kitchen_appliances.png', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(2, 'Electronics', 'electronics', 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=600&q=80', 'https://images.unsplash.com/photo-1550009158-9ebf69173e03?auto=format&fit=crop&w=1920&q=80', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(3, 'Fashion & Apparel', 'fashion-apparel', 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=600&q=80', 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=1920&q=80', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(4, 'Sports & Fitness', 'sports-fitness', 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=600&q=80', 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=1920&q=80', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(5, 'Beauty & Personal Care', 'beauty-personal-care', 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=600&q=80', 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=1920&q=80', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(6, 'Jewelry & Accessories', 'jewelry-accessories', 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=600&q=80', 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=1920&q=80', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(7, 'Books & Stationery', 'books-stationery', 'https://images.unsplash.com/photo-1507842229450-496667140e69?auto=format&fit=crop&w=600&q=80', 'https://images.unsplash.com/photo-1507842229450-496667140e69?auto=format&fit=crop&w=1920&q=80', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(8, 'Toys & Games', 'toys-games', 'https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=600&q=80', 'https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1920&q=80', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(9, 'Automotive & Tools', 'automotive-tools', 'https://images.unsplash.com/photo-1486006920555-c77dce18193b?auto=format&fit=crop&w=600&q=80', 'https://images.unsplash.com/photo-1486006920555-c77dce18193b?auto=format&fit=crop&w=1920&q=80', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(10, 'Health & Wellness', 'health-wellness', 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=600&q=80', 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=1920&q=80', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'new',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `last_replied_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_replies`
--

CREATE TABLE `contact_replies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `contact_message_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sender_type` varchar(255) NOT NULL DEFAULT 'customer',
  `sender_name` varchar(255) NOT NULL,
  `sender_email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `discount_type` enum('percent','fixed') NOT NULL DEFAULT 'percent',
  `discount_value` decimal(10,2) NOT NULL,
  `min_purchase` decimal(10,2) NOT NULL DEFAULT 0.00,
  `max_discount` decimal(10,2) DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `total_use_limit` int(11) DEFAULT NULL,
  `used_count` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `discount_type`, `discount_value`, `min_purchase`, `max_discount`, `start_date`, `end_date`, `total_use_limit`, `used_count`, `status`, `created_at`, `updated_at`) VALUES
(1, 'WELCOME20', 'percent', 20.00, 50.00, 100.00, '2026-09-20 11:17:45', '2026-12-20 11:17:45', 500, 0, 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(2, 'FLAT15', 'fixed', 15.00, 30.00, NULL, '2026-09-20 11:17:45', '2027-03-20 11:17:45', 200, 0, 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_07_24_063003_create_categories_table', 1),
(5, '2026_07_24_063004_create_sub_categories_table', 1),
(6, '2026_07_24_063005_create_brands_table', 1),
(7, '2026_07_24_063006_create_products_table', 1),
(8, '2026_07_24_063007_create_product_images_table', 1),
(9, '2026_07_24_063008_create_carts_table', 1),
(10, '2026_07_24_063009_create_cart_items_table', 1),
(11, '2026_07_24_063010_create_wishlists_table', 1),
(12, '2026_07_24_063011_create_orders_table', 1),
(13, '2026_07_24_063012_create_order_items_table', 1),
(14, '2026_07_24_063013_create_reviews_table', 1),
(15, '2026_07_24_063014_create_stocks_table', 1),
(16, '2026_07_24_063015_create_subscribers_table', 1),
(17, '2026_07_24_063016_create_site_settings_table', 1),
(18, '2026_07_24_064515_create_permission_tables', 1),
(19, '2026_07_26_000000_create_coupons_table', 1),
(20, '2026_08_02_000000_update_carts_cart_items_wishlists_tables', 1),
(21, '2026_08_02_000001_add_social_columns_to_users_table', 1),
(22, '2026_08_23_000001_create_sliders_table', 1),
(23, '2026_08_23_215500_create_contact_messages_and_replies_tables', 1),
(24, '2026_08_24_000001_create_user_addresses_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 2),
(2, 'App\\Models\\User', 3),
(3, 'App\\Models\\User', 4),
(4, 'App\\Models\\User', 5),
(4, 'App\\Models\\User', 6),
(4, 'App\\Models\\User', 7),
(4, 'App\\Models\\User', 8),
(4, 'App\\Models\\User', 9),
(4, 'App\\Models\\User', 10),
(4, 'App\\Models\\User', 11),
(4, 'App\\Models\\User', 12),
(4, 'App\\Models\\User', 13),
(4, 'App\\Models\\User', 14);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `coupon_code` varchar(255) DEFAULT NULL,
  `shipping_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `grand_total` decimal(10,2) NOT NULL,
  `payment_method` varchar(255) NOT NULL DEFAULT 'cod',
  `transaction_id` varchar(255) DEFAULT NULL,
  `upi_utr` varchar(255) DEFAULT NULL,
  `payment_status` enum('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `order_status` enum('pending','processing','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `shipping_name` varchar(255) NOT NULL,
  `shipping_email` varchar(255) NOT NULL,
  `shipping_phone` varchar(255) NOT NULL,
  `shipping_address` text NOT NULL,
  `shipping_city` varchar(255) NOT NULL,
  `shipping_state` varchar(255) DEFAULT NULL,
  `shipping_zip` varchar(255) DEFAULT NULL,
  `shipping_country` varchar(255) NOT NULL DEFAULT 'USA',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `user_id`, `subtotal`, `discount_amount`, `coupon_code`, `shipping_cost`, `grand_total`, `payment_method`, `transaction_id`, `upi_utr`, `payment_status`, `order_status`, `shipping_name`, `shipping_email`, `shipping_phone`, `shipping_address`, `shipping_city`, `shipping_state`, `shipping_zip`, `shipping_country`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'ORD-2026-00001', 12, 2245.88, 0.00, NULL, 8.00, 2253.88, 'stripe', NULL, NULL, 'paid', 'shipped', 'Federico McLaughlin', 'customer8@example.com', '(231) 668-1148', '7388 Abigail Greens Suite 271', 'New Albinaside', 'West Virginia', '07997', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(2, 'ORD-2026-00002', 5, 1932.48, 0.00, NULL, 9.00, 1941.48, 'cod', NULL, NULL, 'refunded', 'shipped', 'Lucinda Emard', 'customer1@example.com', '(207) 544-1247', '782 Dereck Mews', 'Hopehaven', 'Maine', '64072', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(3, 'ORD-2026-00003', 9, 2587.80, 0.00, NULL, 8.00, 2595.80, 'cod', NULL, NULL, 'pending', 'delivered', 'Dora Cummings', 'customer5@example.com', '+1-352-704-0126', '3626 Angeline Ford', 'Odaborough', 'Wisconsin', '65426', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(4, 'ORD-2026-00004', 13, 1355.64, 0.00, NULL, 8.00, 1363.64, 'cod', NULL, NULL, 'pending', 'pending', 'Giovanny Stroman', 'customer9@example.com', '+12674939316', '6186 Aditya Avenue Suite 782', 'North Kris', 'Iowa', '41946', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(5, 'ORD-2026-00005', 14, 1969.47, 0.00, NULL, 5.00, 1974.47, 'cod', NULL, NULL, 'paid', 'shipped', 'Janis Ruecker', 'customer10@example.com', '+1.320.249.2304', '97088 Joyce Mountain', 'Schultzfurt', 'Alabama', '57530-6551', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(6, 'ORD-2026-00006', 14, 5363.33, 0.00, NULL, 5.00, 5368.33, 'cod', NULL, NULL, 'paid', 'processing', 'Janis Ruecker', 'customer10@example.com', '+1.320.249.2304', '4037 Will Stream', 'East Leonoraburgh', 'Colorado', '96658-6180', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(7, 'ORD-2026-00007', 8, 3454.97, 0.00, NULL, 10.00, 3464.97, 'stripe', NULL, NULL, 'pending', 'processing', 'Brielle Feeney', 'customer4@example.com', '+1-641-378-7454', '3323 Buford Park', 'Westville', 'Kentucky', '43846', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(8, 'ORD-2026-00008', 14, 1031.37, 0.00, NULL, 9.00, 1040.37, 'stripe', NULL, NULL, 'pending', 'shipped', 'Janis Ruecker', 'customer10@example.com', '+1.320.249.2304', '7566 Lynch Manor Suite 715', 'Kyrahaven', 'North Dakota', '62058-8504', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(9, 'ORD-2026-00009', 12, 1847.06, 0.00, NULL, 13.00, 1860.06, 'cod', NULL, NULL, 'paid', 'shipped', 'Federico McLaughlin', 'customer8@example.com', '(231) 668-1148', '98603 Zachary Vista Apt. 394', 'Chesleybury', 'Wyoming', '70244', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(10, 'ORD-2026-00010', 6, 560.84, 0.00, NULL, 6.00, 566.84, 'cod', NULL, NULL, 'paid', 'processing', 'Rollin Cassin', 'customer2@example.com', '934.550.9812', '427 Kihn Fork Suite 983', 'New Julietfurt', 'Delaware', '48167', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(11, 'ORD-2026-00011', 7, 3104.56, 0.00, NULL, 15.00, 3119.56, 'stripe', NULL, NULL, 'paid', 'shipped', 'Tommie Wilkinson', 'customer3@example.com', '+1-712-810-8256', '22207 Jerrold Plaza Suite 010', 'Jaquelinview', 'Tennessee', '74809-5291', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(12, 'ORD-2026-00012', 12, 2544.73, 0.00, NULL, 5.00, 2549.73, 'cod', NULL, NULL, 'pending', 'processing', 'Federico McLaughlin', 'customer8@example.com', '(231) 668-1148', '41681 Wintheiser Loaf Apt. 387', 'New Kaelyn', 'Nebraska', '29092-8476', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(13, 'ORD-2026-00013', 13, 2828.90, 0.00, NULL, 13.00, 2841.90, 'stripe', NULL, NULL, 'refunded', 'delivered', 'Giovanny Stroman', 'customer9@example.com', '+12674939316', '406 Altenwerth Viaduct Suite 206', 'East Jefferyfort', 'Michigan', '56090-1791', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(14, 'ORD-2026-00014', 9, 3422.76, 0.00, NULL, 13.00, 3435.76, 'stripe', NULL, NULL, 'paid', 'delivered', 'Dora Cummings', 'customer5@example.com', '+1-352-704-0126', '73918 Tremblay Squares', 'Lake Mckayla', 'Colorado', '51967', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(15, 'ORD-2026-00015', 10, 834.87, 0.00, NULL, 6.00, 840.87, 'cod', NULL, NULL, 'paid', 'processing', 'Melissa Spencer', 'customer6@example.com', '+1.603.713.6512', '7407 Franecki Stream', 'West Shanelchester', 'Massachusetts', '98598', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(16, 'ORD-2026-00016', 11, 5059.36, 0.00, NULL, 6.00, 5065.36, 'stripe', NULL, NULL, 'paid', 'pending', 'Mrs. Halie Cummerata', 'customer7@example.com', '1-540-567-2137', '4549 Huel Summit', 'Isactown', 'Oklahoma', '14792-8463', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(17, 'ORD-2026-00017', 9, 3509.82, 0.00, NULL, 6.00, 3515.82, 'cod', NULL, NULL, 'paid', 'pending', 'Dora Cummings', 'customer5@example.com', '+1-352-704-0126', '909 Kendall Drive Apt. 874', 'South Jeramie', 'Illinois', '03702-0615', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(18, 'ORD-2026-00018', 10, 4078.00, 0.00, NULL, 7.00, 4085.00, 'stripe', NULL, NULL, 'paid', 'shipped', 'Melissa Spencer', 'customer6@example.com', '+1.603.713.6512', '369 Gerhold Canyon Apt. 541', 'Port Claudiaburgh', 'Kansas', '31985-2870', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(19, 'ORD-2026-00019', 14, 2626.70, 0.00, NULL, 11.00, 2637.70, 'cod', NULL, NULL, 'refunded', 'cancelled', 'Janis Ruecker', 'customer10@example.com', '+1.320.249.2304', '6260 Boyle Roads Suite 968', 'New Oceane', 'Georgia', '47319', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(20, 'ORD-2026-00020', 5, 1841.84, 0.00, NULL, 9.00, 1850.84, 'stripe', NULL, NULL, 'refunded', 'pending', 'Lucinda Emard', 'customer1@example.com', '(207) 544-1247', '9430 Lou Meadow Apt. 857', 'Gerhardstad', 'Massachusetts', '80624-5340', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(21, 'ORD-2026-00021', 14, 2911.30, 0.00, NULL, 6.00, 2917.30, 'stripe', NULL, NULL, 'paid', 'delivered', 'Janis Ruecker', 'customer10@example.com', '+1.320.249.2304', '27272 Spencer Station Suite 049', 'Rosellabury', 'Arkansas', '95913-8743', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(22, 'ORD-2026-00022', 5, 2503.42, 0.00, NULL, 12.00, 2515.42, 'cod', NULL, NULL, 'refunded', 'cancelled', 'Lucinda Emard', 'customer1@example.com', '(207) 544-1247', '2737 Collier Fork', 'New Vivianne', 'Indiana', '94906', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(23, 'ORD-2026-00023', 9, 1602.80, 0.00, NULL, 5.00, 1607.80, 'stripe', NULL, NULL, 'paid', 'delivered', 'Dora Cummings', 'customer5@example.com', '+1-352-704-0126', '394 Hershel Crest', 'Port Ted', 'Virginia', '09886-6302', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(24, 'ORD-2026-00024', 9, 2028.18, 0.00, NULL, 14.00, 2042.18, 'stripe', NULL, NULL, 'paid', 'cancelled', 'Dora Cummings', 'customer5@example.com', '+1-352-704-0126', '13118 Kirlin Lodge', 'South Steve', 'District of Columbia', '20103-1962', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(25, 'ORD-2026-00025', 12, 1583.76, 0.00, NULL, 12.00, 1595.76, 'stripe', NULL, NULL, 'paid', 'cancelled', 'Federico McLaughlin', 'customer8@example.com', '(231) 668-1148', '4404 Fay Roads', 'South Maximilian', 'Washington', '53261', 'United States', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(26, 'ORD-2026-4JRYVL', 2, 200.68, 0.00, NULL, 15.00, 215.68, 'razorpay', NULL, NULL, 'pending', 'pending', 'bhakti tukadiya', 'tukadiyabhakti211@gmail.com', '9512371708', 'porbandar', 'porbandar', NULL, '360575', 'India', NULL, '2026-09-20 06:15:10', '2026-09-20 06:15:10');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `quantity`, `total`, `created_at`, `updated_at`) VALUES
(1, 1, 6, 'Unde officia 758', 338.53, 3, 1015.59, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(2, 1, 34, 'Molestiae qui 105', 506.71, 2, 1013.42, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(3, 1, 40, 'Enim maxime 238', 72.29, 3, 216.87, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(4, 2, 32, 'Qui officia 880', 919.06, 1, 919.06, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(5, 2, 34, 'Molestiae qui 105', 506.71, 2, 1013.42, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(6, 3, 23, 'Quo pariatur et 477', 834.87, 2, 1669.74, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(7, 3, 24, 'Voluptatibus est veritatis sed 914', 143.64, 3, 430.92, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(8, 3, 30, 'Autem fugiat maxime porro 512', 414.85, 1, 414.85, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(9, 3, 40, 'Enim maxime 238', 72.29, 1, 72.29, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(10, 4, 9, 'Quod nobis itaque 629', 534.18, 2, 1068.36, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(11, 4, 24, 'Voluptatibus est veritatis sed 914', 143.64, 2, 287.28, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(12, 5, 15, 'Doloribus nesciunt neque iusto 699', 610.29, 1, 610.29, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(13, 5, 16, 'Quaerat rerum repellat voluptatem 213', 453.06, 3, 1359.18, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(14, 6, 21, 'Non ea voluptatem 546', 356.36, 2, 712.72, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(15, 6, 25, 'Et et 101', 815.97, 3, 2447.91, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(16, 6, 33, 'Qui ducimus 133', 355.64, 1, 355.64, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(17, 6, 37, 'Dicta qui possimus tempora 196', 923.53, 2, 1847.06, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(18, 7, 7, 'Mollitia tempora 747', 200.68, 3, 602.04, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(19, 7, 26, 'Voluptatem esse 396', 422.98, 3, 1268.94, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(20, 7, 29, 'Iure tempora ullam dicta 267', 862.07, 1, 862.07, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(21, 7, 48, 'Nulla beatae 342', 240.64, 3, 721.92, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(22, 8, 13, 'Numquam eos officia 421', 140.36, 3, 421.08, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(23, 8, 15, 'Doloribus nesciunt neque iusto 699', 610.29, 1, 610.29, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(24, 9, 37, 'Dicta qui possimus tempora 196', 923.53, 2, 1847.06, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(25, 10, 12, 'Aliquam architecto eaque quis 587', 560.84, 1, 560.84, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(26, 11, 2, 'Recusandae voluptatem 363', 942.96, 2, 1885.92, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(27, 11, 28, 'Sed omnis molestiae 746', 169.64, 1, 169.64, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(28, 11, 35, 'Nulla et modi voluptatem 634', 524.50, 2, 1049.00, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(29, 12, 10, 'Rerum aut aut suscipit 429', 920.92, 1, 920.92, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(30, 12, 34, 'Molestiae qui 105', 506.71, 1, 506.71, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(31, 12, 50, 'Nihil est aliquid fuga 737', 558.55, 2, 1117.10, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(32, 13, 19, 'Non repellat 161', 532.30, 3, 1596.90, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(33, 13, 49, 'Dignissimos nihil 124', 616.00, 2, 1232.00, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(34, 14, 32, 'Qui officia 880', 919.06, 3, 2757.18, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(35, 14, 41, 'Neque rerum 429', 527.92, 1, 527.92, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(36, 14, 42, 'Magni eaque tempore eum 595', 68.83, 2, 137.66, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(37, 15, 23, 'Quo pariatur et 477', 834.87, 1, 834.87, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(38, 16, 5, 'Corrupti consequatur nostrum 806', 743.33, 2, 1486.66, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(39, 16, 12, 'Aliquam architecto eaque quis 587', 560.84, 3, 1682.52, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(40, 16, 17, 'Qui praesentium 351', 775.45, 2, 1550.90, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(41, 16, 28, 'Sed omnis molestiae 746', 169.64, 2, 339.28, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(42, 17, 13, 'Numquam eos officia 421', 140.36, 2, 280.72, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(43, 17, 18, 'Repudiandae enim ut dolorum 626', 704.00, 3, 2112.00, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(44, 17, 50, 'Nihil est aliquid fuga 737', 558.55, 2, 1117.10, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(45, 18, 4, 'Reprehenderit vel sunt exercitationem 317', 603.04, 3, 1809.12, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(46, 18, 30, 'Autem fugiat maxime porro 512', 414.85, 1, 414.85, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(47, 18, 43, 'Ex molestiae 971', 618.01, 3, 1854.03, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(48, 19, 4, 'Reprehenderit vel sunt exercitationem 317', 603.04, 2, 1206.08, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(49, 19, 29, 'Iure tempora ullam dicta 267', 862.07, 1, 862.07, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(50, 19, 50, 'Nihil est aliquid fuga 737', 558.55, 1, 558.55, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(51, 20, 10, 'Rerum aut aut suscipit 429', 920.92, 2, 1841.84, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(52, 21, 3, 'Sunt quasi 824', 13.98, 1, 13.98, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(53, 21, 12, 'Aliquam architecto eaque quis 587', 560.84, 2, 1121.68, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(54, 21, 15, 'Doloribus nesciunt neque iusto 699', 610.29, 2, 1220.58, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(55, 21, 22, 'Autem non temporibus 811', 277.53, 2, 555.06, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(56, 22, 39, 'Ipsam architecto alias mollitia 829', 587.34, 1, 587.34, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(57, 22, 45, 'Quam sint blanditiis 292', 958.04, 2, 1916.08, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(58, 23, 9, 'Quod nobis itaque 629', 534.18, 1, 534.18, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(59, 23, 39, 'Ipsam architecto alias mollitia 829', 587.34, 1, 587.34, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(60, 23, 48, 'Nulla beatae 342', 240.64, 2, 481.28, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(61, 24, 1, 'Laudantium laboriosam 613', 105.50, 3, 316.50, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(62, 24, 3, 'Sunt quasi 824', 13.98, 3, 41.94, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(63, 24, 23, 'Quo pariatur et 477', 834.87, 2, 1669.74, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(64, 25, 41, 'Neque rerum 429', 527.92, 3, 1583.76, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(65, 26, 7, 'Mollitia tempora 747', 200.68, 1, 200.68, '2026-09-20 06:15:10', '2026-09-20 06:15:10');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'dashboard.view', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(2, 'role.view', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(3, 'role.create', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(4, 'role.edit', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(5, 'role.delete', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(6, 'permission.view', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(7, 'permission.create', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(8, 'permission.edit', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(9, 'permission.delete', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(10, 'user.view', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(11, 'user.create', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(12, 'user.edit', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(13, 'user.delete', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(14, 'category.view', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(15, 'category.create', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(16, 'category.edit', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(17, 'category.delete', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(18, 'product.view', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(19, 'product.create', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(20, 'product.edit', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(21, 'product.delete', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(22, 'order.view', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(23, 'order.edit', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(24, 'order.delete', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(25, 'subscriber.view', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(26, 'subscriber.create', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(27, 'subscriber.edit', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(28, 'subscriber.delete', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `sub_category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `brand_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `sale_price` decimal(10,2) DEFAULT NULL,
  `discount_type` enum('percent','fixed') DEFAULT NULL,
  `discount_value` decimal(10,2) DEFAULT NULL,
  `discount_start_date` datetime DEFAULT NULL,
  `discount_end_date` datetime DEFAULT NULL,
  `video_link` varchar(255) DEFAULT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `sub_category_id`, `brand_id`, `name`, `slug`, `description`, `price`, `sale_price`, `discount_type`, `discount_value`, `discount_start_date`, `discount_end_date`, `video_link`, `sku`, `quantity`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, 7, 9, 'Laudantium laboriosam 613', 'laudantium-laboriosam-613-1', 'Maiores et corrupti voluptates in sit nulla officiis. Numquam molestiae cumque voluptatum vel quia. Molestias pariatur dolores eum.', 105.50, 82.29, NULL, NULL, NULL, NULL, NULL, 'PRD-5DSFQH-1', 133, 'https://picsum.photos/600/600?random=2', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(2, 6, 16, 6, 'Recusandae voluptatem 363', 'recusandae-voluptatem-363-2', 'Eius autem neque amet. Eos ex laborum quas atque corporis reprehenderit.', 942.96, 763.80, NULL, NULL, NULL, NULL, NULL, 'PRD-DBGYCW-2', 149, 'https://picsum.photos/600/600?random=3', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(3, 5, 15, 4, 'Sunt quasi 824', 'sunt-quasi-824-3', 'Dolore delectus ut qui recusandae ut tenetur eum. Ut quo odit magni corrupti mollitia voluptatem. Perspiciatis doloribus asperiores quia nihil. Qui omnis aut consequatur atque maxime. Sed labore magnam minus.', 13.98, 9.79, NULL, NULL, NULL, NULL, NULL, 'PRD-VDVIHM-3', 55, 'https://picsum.photos/600/600?random=4', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(4, 8, 24, 12, 'Reprehenderit vel sunt exercitationem 317', 'reprehenderit-vel-sunt-exercitationem-317-4', 'Et eos voluptates error modi quae unde error. Consequuntur sed recusandae suscipit omnis soluta. Quisquam et commodi similique ipsam ut. Necessitatibus ad aut dolor aliquid enim.', 603.04, 428.16, NULL, NULL, NULL, NULL, NULL, 'PRD-HJW6TY-4', 16, 'https://picsum.photos/600/600?random=5', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(5, 8, 24, 7, 'Corrupti consequatur nostrum 806', 'corrupti-consequatur-nostrum-806-5', 'Ea laudantium consectetur commodi maiores velit similique. Ut sunt iste qui placeat deserunt cumque.', 743.33, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-EYD11T-5', 12, 'https://picsum.photos/600/600?random=6', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(6, 2, 4, 7, 'Unde officia 758', 'unde-officia-758-6', 'Cumque architecto sed deserunt sunt. Doloribus veritatis sint expedita nesciunt.', 338.53, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-UGBYD3-6', 106, 'https://picsum.photos/600/600?random=7', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(7, 3, 7, 6, 'Mollitia tempora 747', 'mollitia-tempora-747-7', 'Dolore aut magni ut dolorem. Rerum commodi quidem voluptatem et.', 200.68, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-DNC1ZS-7', 12, 'https://picsum.photos/600/600?random=8', 1, '2026-09-20 05:47:45', '2026-09-20 06:15:10'),
(8, 7, 21, 8, 'Et aut 839', 'et-aut-839-8', 'Odio aspernatur dolorum consectetur quo sit. Sit est et cupiditate quos nisi. Repudiandae beatae ad rerum sed laudantium ducimus. Eos cum expedita officia molestiae commodi. Voluptatem ut nemo accusantium nemo molestias tempore quos. Iusto rerum tempore dolor a minima necessitatibus.', 227.91, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-1J8NTY-8', 60, 'https://picsum.photos/600/600?random=9', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(9, 10, 29, 4, 'Quod nobis itaque 629', 'quod-nobis-itaque-629-9', 'Officia maiores incidunt qui harum deleniti qui impedit. Aut qui impedit nesciunt qui repellat est commodi sunt.', 534.18, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-GLTAEU-9', 64, 'https://picsum.photos/600/600?random=10', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(10, 4, 11, 11, 'Rerum aut aut suscipit 429', 'rerum-aut-aut-suscipit-429-10', 'Praesentium qui distinctio exercitationem et quae. Fuga maiores delectus vero ut esse enim porro. Laboriosam perspiciatis eum nemo ea a.', 920.92, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-EBU7ZJ-10', 122, 'https://picsum.photos/600/600?random=11', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(11, 7, 19, 12, 'Quisquam eum 758', 'quisquam-eum-758-11', 'Aut autem in magni consequatur accusamus mollitia repellat. Quae dolores ullam accusamus eligendi nesciunt sint. Quia non adipisci culpa aut sapiente repudiandae non nesciunt. Libero corrupti illo natus voluptate aut quasi consequatur.', 683.98, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ZGYHCZ-11', 70, 'https://picsum.photos/600/600?random=12', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(12, 2, 5, 5, 'Aliquam architecto eaque quis 587', 'aliquam-architecto-eaque-quis-587-12', 'Explicabo fugit molestias aliquam. Distinctio aut dolores debitis reiciendis iusto et natus. Est reiciendis recusandae a similique repellat minima quas.', 560.84, 420.63, NULL, NULL, NULL, NULL, NULL, 'PRD-FGASJM-12', 90, 'https://picsum.photos/600/600?random=13', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(13, 4, 12, 6, 'Numquam eos officia 421', 'numquam-eos-officia-421-13', 'Blanditiis iusto soluta consequatur autem. Laborum veniam necessitatibus eum facilis. Harum veniam quae ipsa sunt.', 140.36, 123.52, NULL, NULL, NULL, NULL, NULL, 'PRD-ELQGDH-13', 130, 'https://picsum.photos/600/600?random=14', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(14, 4, 12, 12, 'Vel alias 560', 'vel-alias-560-14', 'Commodi debitis similique sunt suscipit quam. Et cum ad cupiditate quidem. Est consequatur magnam repellat quis omnis.', 667.78, 601.00, NULL, NULL, NULL, NULL, NULL, 'PRD-F2Q5LU-14', 150, 'https://picsum.photos/600/600?random=15', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(15, 1, 1, 4, 'Doloribus nesciunt neque iusto 699', 'doloribus-nesciunt-neque-iusto-699-15', 'Voluptatem ut ut minus eaque odit quia. Natus enim ea est nesciunt in voluptatem. Sed velit ut alias.', 610.29, 427.20, NULL, NULL, NULL, NULL, NULL, 'PRD-WYGBH9-15', 27, 'https://picsum.photos/600/600?random=16', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(16, 6, 16, 11, 'Quaerat rerum repellat voluptatem 213', 'quaerat-rerum-repellat-voluptatem-213-16', 'Aut sed quaerat tempore quae nihil provident aliquid. Ea et nobis voluptas vel quisquam temporibus expedita.', 453.06, 348.86, NULL, NULL, NULL, NULL, NULL, 'PRD-2V5FRF-16', 106, 'https://picsum.photos/600/600?random=17', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(17, 5, 13, 12, 'Qui praesentium 351', 'qui-praesentium-351-17', 'Odit libero ut reiciendis quia iusto error aut. Voluptate et vero eius enim aliquid est. Quo culpa sequi esse modi molestiae quaerat.', 775.45, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-RZRZTI-17', 92, 'https://picsum.photos/600/600?random=18', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(18, 6, 16, 7, 'Repudiandae enim ut dolorum 626', 'repudiandae-enim-ut-dolorum-626-18', 'Quidem modi impedit maxime facere. Debitis voluptatem voluptas sit ipsum illo ducimus tempora. Eius voluptatibus et quia et ratione nihil quod. Minus cumque deleniti ut repellendus cupiditate voluptate maxime. Nihil quo nisi ea libero sint id nulla.', 704.00, 513.92, NULL, NULL, NULL, NULL, NULL, 'PRD-UAYZCT-18', 102, 'https://picsum.photos/600/600?random=19', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(19, 9, 27, 1, 'Non repellat 161', 'non-repellat-161-19', 'Quidem cum qui quibusdam ut inventore unde. Corporis cum porro ut quia doloribus.', 532.30, 468.42, NULL, NULL, NULL, NULL, NULL, 'PRD-0F9JUQ-19', 146, 'https://picsum.photos/600/600?random=20', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(20, 9, 25, 10, 'Provident fuga laborum 476', 'provident-fuga-laborum-476-20', 'Mollitia debitis id hic et temporibus. Voluptas quod perferendis iste nesciunt placeat.', 514.66, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-MBEDQK-20', 21, 'https://picsum.photos/600/600?random=21', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(21, 3, 8, 1, 'Non ea voluptatem 546', 'non-ea-voluptatem-546-21', 'Pariatur recusandae qui in molestias fugiat mollitia quasi. Quisquam eos voluptatem et quis. Explicabo consequatur numquam non veritatis quidem autem. Error reprehenderit omnis maiores excepturi dicta. Placeat quo eos voluptatem nihil qui maiores est.', 356.36, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-VW7KF1-21', 96, 'https://picsum.photos/600/600?random=22', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(22, 7, 19, 11, 'Autem non temporibus 811', 'autem-non-temporibus-811-22', 'Omnis odit sapiente nihil sed iure. Reprehenderit sit dolorem ipsum mollitia. Facere voluptatum ullam quisquam itaque.', 277.53, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ALOEPF-22', 100, 'https://picsum.photos/600/600?random=23', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(23, 10, 29, 6, 'Quo pariatur et 477', 'quo-pariatur-et-477-23', 'Et pariatur eveniet veritatis beatae beatae ipsam. Fugiat architecto omnis quia quia. Reprehenderit perspiciatis totam aspernatur consequuntur. Perspiciatis molestiae est autem molestias sit eaque vero.', 834.87, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-GF6MKT-23', 130, 'https://picsum.photos/600/600?random=24', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(24, 9, 26, 6, 'Voluptatibus est veritatis sed 914', 'voluptatibus-est-veritatis-sed-914-24', 'Tempora eum sit sed porro. Labore facere numquam ut labore. Laboriosam voluptatem animi voluptas voluptatem ab non et reprehenderit. Et provident voluptates tempore quam. Sed tempore quas qui labore consequuntur. Aliquid ea aut nam inventore animi impedit asperiores.', 143.64, 132.15, NULL, NULL, NULL, NULL, NULL, 'PRD-U12FVM-24', 93, 'https://picsum.photos/600/600?random=25', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(25, 8, 22, 11, 'Et et 101', 'et-et-101-25', 'Vel et atque et molestias animi. Officiis dicta nam aliquam. Totam enim neque occaecati veniam laboriosam qui. Voluptates sed est nemo.', 815.97, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-CPZQVI-25', 150, 'https://picsum.photos/600/600?random=26', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(26, 1, 2, 8, 'Voluptatem esse 396', 'voluptatem-esse-396-26', 'Aspernatur et illum omnis. Eius officiis ullam delectus eius occaecati dolorem ex. Quas modi at fuga id velit. Quo illum ducimus omnis recusandae ipsam aut unde. Sit aut dolore autem minus pariatur laudantium ipsa neque.', 422.98, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-N0NMUV-26', 47, 'https://picsum.photos/600/600?random=27', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(27, 4, 11, 11, 'Eius ea perferendis 435', 'eius-ea-perferendis-435-27', 'Et sit quis praesentium omnis eaque. Molestiae dolorum tenetur qui ipsa qui qui. At consequatur facilis eos debitis. Est corporis dolor repellendus incidunt deleniti odio fugit.', 709.45, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-FGUT9D-27', 100, 'https://picsum.photos/600/600?random=28', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(28, 9, 27, 8, 'Sed omnis molestiae 746', 'sed-omnis-molestiae-746-28', 'Quod tempora repellat odit ut. Quia culpa esse consequuntur ad cumque. Est sapiente molestias voluptatem cumque.', 169.64, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-NKUFO4-28', 32, 'https://picsum.photos/600/600?random=29', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(29, 8, 22, 8, 'Iure tempora ullam dicta 267', 'iure-tempora-ullam-dicta-267-29', 'Quae ab quam qui asperiores id cupiditate. Vitae totam dolores magni eaque. Esse minima sunt quia cumque nobis dolorem quia.', 862.07, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-CWHZC2-29', 101, 'https://picsum.photos/600/600?random=30', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(30, 7, 19, 8, 'Autem fugiat maxime porro 512', 'autem-fugiat-maxime-porro-512-30', 'Iure temporibus sint qui. Eos blanditiis facere nihil deserunt architecto repudiandae. Repudiandae ut magnam totam. Dolor assumenda accusamus reiciendis praesentium accusantium sit velit dicta. Aut aut iste sunt.', 414.85, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-UOLX6Q-30', 85, 'https://picsum.photos/600/600?random=31', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(31, 7, 20, 2, 'Et minus animi 531', 'et-minus-animi-531-31', 'Nulla quia dolores non non iste sit. Aliquam quaerat ea molestiae expedita qui. Velit eum autem et voluptas aut. Quia ut voluptatem distinctio. Placeat omnis et perspiciatis animi voluptatum officiis et.', 60.52, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-KPS7KW-31', 41, 'https://picsum.photos/600/600?random=32', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(32, 5, 14, 11, 'Qui officia 880', 'qui-officia-880-32', 'Praesentium corporis pariatur nam qui dolor accusantium. Vero dolor sapiente aut tenetur quia iure tempore a. Nisi dolorem qui sequi.', 919.06, 817.96, NULL, NULL, NULL, NULL, NULL, 'PRD-7RZEIV-32', 138, 'https://picsum.photos/600/600?random=33', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(33, 8, 24, 10, 'Qui ducimus 133', 'qui-ducimus-133-33', 'Quam sint iusto in deleniti ut inventore et. Laboriosam et rerum deleniti exercitationem animi sint non. Qui cum consequatur sit quis vel omnis et.', 355.64, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-X8DEXK-33', 135, 'https://picsum.photos/600/600?random=34', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(34, 3, 8, 1, 'Molestiae qui 105', 'molestiae-qui-105-34', 'Ut accusamus sequi culpa excepturi libero. Qui necessitatibus magnam voluptas dolores ipsa perferendis sed. Modi voluptatibus ut nisi nobis necessitatibus sit. Soluta voluptatibus laborum officiis.', 506.71, 374.97, NULL, NULL, NULL, NULL, NULL, 'PRD-XAE8JJ-34', 9, 'https://picsum.photos/600/600?random=35', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(35, 1, 3, 5, 'Nulla et modi voluptatem 634', 'nulla-et-modi-voluptatem-634-35', 'Commodi saepe vitae aut voluptatibus quo veniam. In dolores dignissimos laboriosam reiciendis magni deleniti. Id qui ut nihil sit voluptatem qui et.', 524.50, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-4DR2PO-35', 128, 'https://picsum.photos/600/600?random=36', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(36, 2, 6, 9, 'Quia voluptatem veniam voluptas 248', 'quia-voluptatem-veniam-voluptas-248-36', 'Quo et repudiandae officiis mollitia. Officiis quod nam voluptas nobis. Cumque quasi eos aut enim soluta dignissimos.', 103.58, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-K57DGX-36', 90, 'https://picsum.photos/600/600?random=37', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(37, 5, 13, 7, 'Dicta qui possimus tempora 196', 'dicta-qui-possimus-tempora-196-37', 'Suscipit quia aut et nihil. Repellendus blanditiis consequuntur ullam.', 923.53, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-SQJPE8-37', 46, 'https://picsum.photos/600/600?random=38', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(38, 8, 23, 11, 'Eveniet id 492', 'eveniet-id-492-38', 'Exercitationem ex error exercitationem laudantium vel. Vel qui in voluptatem commodi aut id alias. Optio recusandae et aut id numquam eos ducimus. Omnis libero ea et possimus et. Consectetur illo voluptates est non.', 273.34, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-SXR2D7-38', 96, 'https://picsum.photos/600/600?random=39', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(39, 7, 20, 1, 'Ipsam architecto alias mollitia 829', 'ipsam-architecto-alias-mollitia-829-39', 'Explicabo voluptatem laudantium sit illum sint unde. Commodi consequatur non dolores eveniet porro. Harum sed eos consequatur quia eius. Laudantium blanditiis molestiae in ut quisquam facere. Velit aut et quisquam debitis hic dolores explicabo.', 587.34, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-WEQ37T-39', 11, 'https://picsum.photos/600/600?random=40', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(40, 6, 17, 9, 'Enim maxime 238', 'enim-maxime-238-40', 'Asperiores quaerat suscipit quo vel. Quas fuga fuga sit harum. Doloribus delectus ipsam et ut eos.', 72.29, 66.51, NULL, NULL, NULL, NULL, NULL, 'PRD-88TXFO-40', 121, 'https://picsum.photos/600/600?random=41', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(41, 1, 3, 6, 'Neque rerum 429', 'neque-rerum-429-41', 'Est tempora exercitationem magni veritatis. Vero nihil rerum quae excepturi distinctio. Ea ut nulla nesciunt dignissimos rerum. Sed quasi et eum architecto velit.', 527.92, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-XI2XVI-41', 32, 'https://picsum.photos/600/600?random=42', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(42, 6, 17, 5, 'Magni eaque tempore eum 595', 'magni-eaque-tempore-eum-595-42', 'Architecto deleniti ex quo aut itaque. Earum accusantium nostrum dolor sit. Id et eum autem et quidem at. Quia et reprehenderit esse maxime nisi praesentium sunt.', 68.83, 59.19, NULL, NULL, NULL, NULL, NULL, 'PRD-VYCNPJ-42', 50, 'https://picsum.photos/600/600?random=43', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(43, 7, 19, 4, 'Ex molestiae 971', 'ex-molestiae-971-43', 'Minima rerum similique eum accusamus. Dolores quo sunt quos rerum. Est non ut non culpa aliquam.', 618.01, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-DXPMXD-43', 135, 'https://picsum.photos/600/600?random=44', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(44, 1, 3, 11, 'Mollitia soluta 183', 'mollitia-soluta-183-44', 'Doloribus tempora voluptatum veritatis voluptatem quis deleniti expedita. Ullam ipsam ab doloremque expedita doloribus illum vel. Qui magnam architecto dolorum et sint. Nobis eaque ut quia odio et. Dolores hic et voluptas non earum fugit dolor minus. Quia omnis quisquam quis dolorem enim est et eveniet.', 811.10, 583.99, NULL, NULL, NULL, NULL, NULL, 'PRD-QI0RDU-44', 58, 'https://picsum.photos/600/600?random=45', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(45, 4, 10, 11, 'Quam sint blanditiis 292', 'quam-sint-blanditiis-292-45', 'Nesciunt a culpa autem temporibus dolorem magni. Sit fugiat tempora sint animi laudantium omnis qui nesciunt.', 958.04, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-GJROGE-45', 113, 'https://picsum.photos/600/600?random=46', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(46, 7, 21, 7, 'Voluptas sit neque 876', 'voluptas-sit-neque-876-46', 'Omnis neque deserunt itaque officia illo fuga. Repellendus ad ut et tempore amet veniam natus aut.', 695.47, 535.51, NULL, NULL, NULL, NULL, NULL, 'PRD-ZCMDSL-46', 33, 'https://picsum.photos/600/600?random=47', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(47, 2, 6, 5, 'Nulla dicta 693', 'nulla-dicta-693-47', 'Est qui nihil est architecto placeat dolor. Odit delectus architecto voluptatum nisi non. Mollitia voluptas ex voluptatum doloribus doloremque.', 615.24, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-HQOU7L-47', 34, 'https://picsum.photos/600/600?random=48', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(48, 8, 22, 1, 'Nulla beatae 342', 'nulla-beatae-342-48', 'Ipsa quia quisquam inventore molestiae officia praesentium corrupti. Ullam qui modi culpa. Itaque autem quibusdam sit blanditiis quisquam voluptas.', 240.64, 173.26, NULL, NULL, NULL, NULL, NULL, 'PRD-MSAYUW-48', 107, 'https://picsum.photos/600/600?random=49', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(49, 1, 3, 4, 'Dignissimos nihil 124', 'dignissimos-nihil-124-49', 'Et dolores voluptatibus ea accusamus. Deleniti deleniti deleniti dolor provident asperiores. Laudantium sit sed est deleniti.', 616.00, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-FKIFTY-49', 109, 'https://picsum.photos/600/600?random=50', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(50, 3, 8, 4, 'Nihil est aliquid fuga 737', 'nihil-est-aliquid-fuga-737-50', 'Aspernatur repellat ex at dolore. Repudiandae reprehenderit dolores perferendis quidem maiores est accusamus.', 558.55, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ETS4P1-50', 147, 'https://picsum.photos/600/600?random=51', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(51, 8, 23, 8, 'Sint provident sed ipsa 670', 'sint-provident-sed-ipsa-670-51', 'Id alias nesciunt quis ad quasi qui porro. Occaecati quod aspernatur aut consectetur in. Et velit aliquam est esse tempora. Similique molestiae rerum molestiae quo et facere et. Enim consequatur debitis sapiente et.', 652.89, 607.19, NULL, NULL, NULL, NULL, NULL, 'PRD-HEEVVW-51', 123, 'https://picsum.photos/600/600?random=52', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(52, 3, 7, 1, 'Voluptatem rerum sequi 233', 'voluptatem-rerum-sequi-233-52', 'Ipsum totam repellendus excepturi culpa qui. Quaerat dolores voluptas amet expedita. Animi quis at voluptatem deserunt.', 920.71, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-WYW1EG-52', 36, 'https://picsum.photos/600/600?random=53', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(53, 4, 10, 1, 'Sint ut laudantium 276', 'sint-ut-laudantium-276-53', 'In architecto blanditiis voluptatem amet recusandae illum. Voluptatem dolores non culpa. Rerum cum optio et omnis optio fugiat consectetur eos.', 496.11, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-QNABHQ-53', 125, 'https://picsum.photos/600/600?random=54', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(54, 1, 2, 3, 'Architecto velit 386', 'architecto-velit-386-54', 'Quo pariatur saepe praesentium nesciunt est voluptatem ex distinctio. Ut nobis aut provident. Aut est non mollitia vitae quo. Maiores quam id dolorum et facere aut.', 789.93, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-YQHZGW-54', 75, 'https://picsum.photos/600/600?random=55', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(55, 2, 5, 4, 'Perspiciatis inventore 415', 'perspiciatis-inventore-415-55', 'Dolor corporis suscipit ad optio. Rerum repellendus quaerat et adipisci. Consequatur laboriosam reprehenderit soluta.', 931.69, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-3WLB5O-55', 58, 'https://picsum.photos/600/600?random=56', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(56, 1, 2, 10, 'Alias ullam quisquam libero 218', 'alias-ullam-quisquam-libero-218-56', 'Et est qui qui ipsum a est ipsum. Quidem ea et quia error iusto veritatis est. Assumenda voluptatem quas aut quae dolor.', 204.49, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-BIA4LQ-56', 148, 'https://picsum.photos/600/600?random=57', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(57, 8, 23, 10, 'Aut nostrum 236', 'aut-nostrum-236-57', 'Adipisci totam enim deserunt sit laudantium provident qui. Aut natus minima rerum molestiae ad aperiam. Quaerat reiciendis itaque labore voluptatem explicabo enim consequatur. Blanditiis magni minus officia ex.', 167.69, 157.63, NULL, NULL, NULL, NULL, NULL, 'PRD-EPA4KE-57', 12, 'https://picsum.photos/600/600?random=58', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(58, 4, 12, 8, 'Ex velit ducimus sed 374', 'ex-velit-ducimus-sed-374-58', 'Quia nisi repellendus quia magni cum. Molestias rerum sit et consequuntur dolores.', 337.00, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-Z63PRR-58', 52, 'https://picsum.photos/600/600?random=59', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(59, 5, 13, 10, 'Totam sunt eos 955', 'totam-sunt-eos-955-59', 'Quia eveniet consequuntur ut quia qui architecto. Numquam consequatur soluta in vero delectus quasi.', 401.88, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-RFUMJV-59', 75, 'https://picsum.photos/600/600?random=60', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(60, 7, 21, 12, 'Placeat in vel 159', 'placeat-in-vel-159-60', 'Dolor velit cumque odit optio repellendus. Et consectetur fugiat voluptatem ex est ex atque magni. Accusantium quas occaecati eos impedit dignissimos perferendis. Dolore dicta et laboriosam possimus reprehenderit. Earum adipisci eius iste harum atque.', 870.29, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-GCA6CB-60', 125, 'https://picsum.photos/600/600?random=61', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(61, 9, 26, 7, 'Error corrupti 493', 'error-corrupti-493-61', 'Harum in explicabo nulla labore non id. Necessitatibus quo modi itaque est rerum nemo id.', 335.97, 309.09, NULL, NULL, NULL, NULL, NULL, 'PRD-VQNBSB-61', 31, 'https://picsum.photos/600/600?random=62', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(62, 10, 29, 7, 'Accusamus explicabo 640', 'accusamus-explicabo-640-62', 'Eos consequatur autem qui aut nihil. Suscipit repudiandae architecto quis delectus unde sint. Ex expedita delectus et deleniti deserunt consequatur.', 677.88, 596.53, NULL, NULL, NULL, NULL, NULL, 'PRD-RXDCK7-62', 59, 'https://picsum.photos/600/600?random=63', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(63, 9, 25, 9, 'Libero repellat ad 533', 'libero-repellat-ad-533-63', 'Maxime omnis autem est ut autem. Optio consequatur facilis praesentium. Unde sit qui consequatur doloremque laborum. Laboriosam reiciendis et nobis veritatis voluptas voluptatibus est blanditiis.', 783.33, 665.83, NULL, NULL, NULL, NULL, NULL, 'PRD-H7EWXQ-63', 50, 'https://picsum.photos/600/600?random=64', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(64, 3, 7, 6, 'Aut cum 602', 'aut-cum-602-64', 'Molestias ut illum ut voluptatem qui voluptatem facilis. Sint architecto in tempora consequuntur. Unde numquam veniam ullam voluptatem et. Iusto qui quasi non odit voluptates aliquam in aut. Nesciunt distinctio qui veritatis eius est dicta aut.', 214.56, 175.94, NULL, NULL, NULL, NULL, NULL, 'PRD-UT9IME-64', 67, 'https://picsum.photos/600/600?random=65', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(65, 6, 18, 12, 'Tenetur sit 241', 'tenetur-sit-241-65', 'Voluptatem aspernatur quae iusto assumenda et vero vero. Cupiditate omnis illum vel expedita quia. Ipsam ducimus voluptatem sunt vel distinctio ducimus autem aspernatur.', 458.39, 366.71, NULL, NULL, NULL, NULL, NULL, 'PRD-WKRLVE-65', 101, 'https://picsum.photos/600/600?random=66', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(66, 10, 28, 1, 'Qui ipsum perspiciatis 869', 'qui-ipsum-perspiciatis-869-66', 'Recusandae eligendi labore repellendus at ullam dolor amet. Exercitationem voluptatem quis suscipit et. Nulla voluptas aut voluptas rem est.', 887.52, 763.27, NULL, NULL, NULL, NULL, NULL, 'PRD-IIPM7W-66', 73, 'https://picsum.photos/600/600?random=67', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(67, 2, 5, 2, 'Illo quis repellendus 891', 'illo-quis-repellendus-891-67', 'Et sed dolore quaerat. Tempore ad aut fuga facilis et voluptas omnis. Soluta pariatur ut qui architecto.', 135.94, 122.35, NULL, NULL, NULL, NULL, NULL, 'PRD-7FWUQB-67', 138, 'https://picsum.photos/600/600?random=68', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(68, 10, 29, 2, 'At itaque similique ipsum 283', 'at-itaque-similique-ipsum-283-68', 'Quaerat a illo nesciunt dolore placeat molestiae sit. Distinctio est illum quae laudantium. Sit aut unde odio.', 18.76, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-BP58D4-68', 145, 'https://picsum.photos/600/600?random=69', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(69, 8, 23, 4, 'Tempore occaecati et est 524', 'tempore-occaecati-et-est-524-69', 'Maxime et enim praesentium rerum. Quis fugit sed saepe aut animi id. Dicta sed dolor et consequatur.', 139.57, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-IELG9W-69', 2, 'https://picsum.photos/600/600?random=70', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(70, 5, 15, 1, 'Impedit quis 395', 'impedit-quis-395-70', 'Suscipit quidem hic quibusdam provident eum. Sit sed quia non maxime qui eius. Saepe enim est assumenda facilis explicabo recusandae. Ducimus aliquam et qui voluptatum ut dolor vel asperiores.', 545.06, 506.91, NULL, NULL, NULL, NULL, NULL, 'PRD-GQ2YND-70', 49, 'https://picsum.photos/600/600?random=71', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(71, 8, 23, 3, 'Laborum omnis sit 382', 'laborum-omnis-sit-382-71', 'Eum ipsam vel voluptatem aut qui. Rerum consequatur eligendi odit adipisci id dolorem ipsum. Animi rerum suscipit pariatur eveniet inventore.', 702.26, 582.88, NULL, NULL, NULL, NULL, NULL, 'PRD-N8IMQL-71', 49, 'https://picsum.photos/600/600?random=72', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(72, 6, 18, 2, 'Aut ipsum id est 758', 'aut-ipsum-id-est-758-72', 'Sit doloribus atque et magnam nam impedit. Et dolor exercitationem est. Expedita aut cumque harum nulla incidunt consequatur dolores. Perspiciatis nesciunt dolores aut sit. Tenetur est sunt quis et ad odio.', 832.65, 624.49, NULL, NULL, NULL, NULL, NULL, 'PRD-LSJHKS-72', 8, 'https://picsum.photos/600/600?random=73', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(73, 5, 14, 1, 'Expedita voluptates ab 203', 'expedita-voluptates-ab-203-73', 'Commodi non beatae rem dolor ea nostrum. Qui maxime sed nostrum fuga numquam sint suscipit.', 883.14, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-NKQEGT-73', 105, 'https://picsum.photos/600/600?random=74', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(74, 5, 13, 11, 'Et et itaque voluptatum 348', 'et-et-itaque-voluptatum-348-74', 'A hic quia sed consequatur. Quae inventore id saepe officia. Est non repudiandae totam illum.', 318.58, 299.47, NULL, NULL, NULL, NULL, NULL, 'PRD-CAXJKU-74', 121, 'https://picsum.photos/600/600?random=75', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(75, 4, 10, 9, 'Harum cum voluptas 558', 'harum-cum-voluptas-558-75', 'Asperiores ex doloremque nobis unde facilis quia odio. Nam quod nihil molestias quia nostrum. Itaque consequatur ipsam voluptatem. Voluptatem suscipit et repellendus assumenda necessitatibus explicabo et vero.', 639.08, 594.34, NULL, NULL, NULL, NULL, NULL, 'PRD-OVZKR9-75', 117, 'https://picsum.photos/600/600?random=76', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(76, 7, 21, 2, 'Voluptas libero iusto excepturi 154', 'voluptas-libero-iusto-excepturi-154-76', 'Provident et enim qui est ipsa enim et occaecati. Aut et ipsam aut tenetur sunt sit eum. Eaque inventore et aut qui. Voluptatibus ea est et magnam vero.', 99.53, 87.59, NULL, NULL, NULL, NULL, NULL, 'PRD-SD3VLY-76', 98, 'https://picsum.photos/600/600?random=77', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(77, 9, 27, 6, 'Quasi iste error 592', 'quasi-iste-error-592-77', 'Iure est enim sit est inventore sit autem. Architecto ut repudiandae consectetur delectus laborum. Doloribus eum vel quam velit voluptates deserunt. Iure est et debitis pariatur veritatis.', 569.98, 455.98, NULL, NULL, NULL, NULL, NULL, 'PRD-ET658L-77', 95, 'https://picsum.photos/600/600?random=78', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(78, 6, 17, 3, 'Nostrum possimus 205', 'nostrum-possimus-205-78', 'Quos esse sit in accusamus itaque. Ipsa nulla et quam aliquid officia optio. Deserunt neque asperiores et explicabo. Ut quos provident pariatur nihil quia rerum fuga. Voluptatem quam qui et.', 913.37, 849.43, NULL, NULL, NULL, NULL, NULL, 'PRD-WLLWB9-78', 122, 'https://picsum.photos/600/600?random=79', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(79, 9, 26, 4, 'In tempora 978', 'in-tempora-978-79', 'Laborum ut deleniti qui ea voluptas aut non. Laboriosam maxime adipisci magni. Rerum iste saepe quae est alias. Sed alias corrupti fuga voluptatem maiores ullam cum. Aut corrupti et vel est ipsa.', 422.35, 392.79, NULL, NULL, NULL, NULL, NULL, 'PRD-KQTNWW-79', 33, 'https://picsum.photos/600/600?random=80', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(80, 4, 11, 1, 'Possimus ut sapiente qui 646', 'possimus-ut-sapiente-qui-646-80', 'Repellendus eaque sit voluptatem deleniti cupiditate itaque eum. Perferendis tempora sed assumenda est ab reiciendis. Vel et fugiat itaque incidunt deleniti. Beatae sed et aut omnis et. Nam tempore et perferendis nobis autem ullam quaerat. Molestias omnis placeat adipisci laborum dolores accusantium et voluptate.', 221.08, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-M0K6ZV-80', 89, 'https://picsum.photos/600/600?random=81', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(81, 3, 9, 8, 'Quas perspiciatis 983', 'quas-perspiciatis-983-81', 'Nihil sed eaque in et debitis laudantium ex consequatur. At iusto porro facere sed. Iure distinctio amet aliquam et et soluta totam. Cum assumenda explicabo corrupti est. Quis autem quia incidunt et nam expedita nihil. Dolores explicabo pariatur voluptas eveniet.', 783.21, 610.90, NULL, NULL, NULL, NULL, NULL, 'PRD-HBMNED-81', 113, 'https://picsum.photos/600/600?random=82', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(82, 5, 13, 5, 'Maxime eos 178', 'maxime-eos-178-82', 'Dicta consectetur aliquam id nesciunt voluptatibus. Quis dicta quaerat aperiam. Voluptatum suscipit mollitia odit debitis sint. Et odio ducimus fugit sit perferendis ea iure.', 826.73, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-8AXTTO-82', 2, 'https://picsum.photos/600/600?random=83', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(83, 5, 14, 9, 'Et sit aut 136', 'et-sit-aut-136-83', 'Dolor aliquid autem voluptatem laboriosam. Sapiente magni dolore enim quia. Eaque voluptatem libero dicta autem qui autem dolor.', 851.40, 706.66, NULL, NULL, NULL, NULL, NULL, 'PRD-RAGNJI-83', 65, 'https://picsum.photos/600/600?random=84', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(84, 6, 18, 8, 'Iusto facilis quam nihil 219', 'iusto-facilis-quam-nihil-219-84', 'Ut velit dolore iusto et. Nobis asperiores dolorem repellendus eum cumque quis quae. Eveniet dolores culpa sint nobis aliquid quidem.', 80.41, 57.90, NULL, NULL, NULL, NULL, NULL, 'PRD-PPAEQW-84', 51, 'https://picsum.photos/600/600?random=85', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(85, 1, 1, 8, 'Perferendis sed sunt dolorum 135', 'perferendis-sed-sunt-dolorum-135-85', 'Illum eum ut sapiente eaque. Autem voluptatum iusto voluptatum natus perspiciatis cupiditate. Ut quis magni cum suscipit est sed blanditiis. Et voluptatem voluptates repudiandae et non voluptatem.', 275.91, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-SN7IJD-85', 108, 'https://picsum.photos/600/600?random=86', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(86, 8, 22, 6, 'Similique minus 910', 'similique-minus-910-86', 'Et architecto est omnis quis et aut iusto. Sed dolore ut vero non expedita repellat. Culpa animi id natus. Iure sed ut natus voluptatem porro. Dolore repudiandae laudantium aut facere id eum.', 573.82, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-GKWHJP-86', 17, 'https://picsum.photos/600/600?random=87', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(87, 7, 19, 6, 'Inventore in natus 294', 'inventore-in-natus-294-87', 'Consequatur totam numquam et et aspernatur. Corrupti magni non dolorem praesentium.', 184.43, 132.79, NULL, NULL, NULL, NULL, NULL, 'PRD-P6MSII-87', 84, 'https://picsum.photos/600/600?random=88', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(88, 2, 5, 4, 'Nesciunt non rerum voluptas 996', 'nesciunt-non-rerum-voluptas-996-88', 'Consequuntur natus a neque libero totam ratione. Officiis excepturi iste quia.', 244.80, 171.36, NULL, NULL, NULL, NULL, NULL, 'PRD-YP7ASD-88', 51, 'https://picsum.photos/600/600?random=89', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(89, 5, 14, 10, 'Eos voluptatibus cupiditate laborum 883', 'eos-voluptatibus-cupiditate-laborum-883-89', 'Rerum enim vel consequatur odit placeat aut. Ipsa ducimus nihil et consequatur. Cupiditate ut quae voluptatem.', 822.81, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-SRVNI1-89', 90, 'https://picsum.photos/600/600?random=90', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(90, 4, 12, 2, 'Aspernatur consequatur labore 585', 'aspernatur-consequatur-labore-585-90', 'Odit eius nobis et excepturi laborum ut fuga. Enim minus velit corrupti. Provident sit consequatur quo aspernatur.', 702.56, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-C2HHO5-90', 31, 'https://picsum.photos/600/600?random=91', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(91, 7, 20, 5, 'Facere qui quia aliquam 660', 'facere-qui-quia-aliquam-660-91', 'Non commodi accusantium nesciunt dicta sit non accusantium. Assumenda dolorem non quasi rerum eveniet delectus. Ullam ut suscipit natus vero consequatur. Sed dolorem alias praesentium esse porro illo.', 897.43, 637.18, NULL, NULL, NULL, NULL, NULL, 'PRD-VT7SD4-91', 95, 'https://picsum.photos/600/600?random=92', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(92, 8, 23, 3, 'Facere qui molestiae 442', 'facere-qui-molestiae-442-92', 'Odit vel nesciunt amet est et doloribus odit. Hic ut impedit nihil laboriosam in. Nesciunt distinctio ad alias id minima est sapiente esse.', 247.63, 220.39, NULL, NULL, NULL, NULL, NULL, 'PRD-VVC1WZ-92', 1, 'https://picsum.photos/600/600?random=93', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(93, 7, 19, 12, 'Velit quia recusandae vitae 784', 'velit-quia-recusandae-vitae-784-93', 'Voluptate tempora a quisquam excepturi et ea sunt. Omnis libero quo ad debitis corrupti repellat vel molestiae. Molestias sit ducimus et amet eum illum sint illum.', 557.80, 479.71, NULL, NULL, NULL, NULL, NULL, 'PRD-5LSUIJ-93', 72, 'https://picsum.photos/600/600?random=94', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(94, 1, 1, 6, 'Et cum est aut 958', 'et-cum-est-aut-958-94', 'Cumque omnis et nisi ab in. Suscipit cum quaerat quidem rem aut deleniti. Commodi debitis velit sit esse nesciunt minima repudiandae.', 562.93, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-TQ5ZL4-94', 4, 'https://picsum.photos/600/600?random=95', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(95, 6, 16, 11, 'Nesciunt dolorem ipsa qui 740', 'nesciunt-dolorem-ipsa-qui-740-95', 'Voluptatem laboriosam sapiente id blanditiis eum. Autem facilis ut sit. Incidunt culpa veniam sunt fugiat.', 530.06, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-JIGZJD-95', 81, 'https://picsum.photos/600/600?random=96', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(96, 3, 8, 5, 'Velit soluta voluptatem officiis 563', 'velit-soluta-voluptatem-officiis-563-96', 'Aut aut ipsam dicta quas qui. Laboriosam aut in natus sit sint odit. Aperiam ratione ipsum omnis sed.', 267.02, 234.98, NULL, NULL, NULL, NULL, NULL, 'PRD-41RBTR-96', 65, 'https://picsum.photos/600/600?random=97', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(97, 3, 9, 4, 'Unde molestiae sequi voluptas 864', 'unde-molestiae-sequi-voluptas-864-97', 'Molestias voluptatibus autem impedit. Exercitationem consequatur id quia praesentium. Est et molestiae incidunt sunt qui adipisci.', 748.95, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-XILVY2-97', 13, 'https://picsum.photos/600/600?random=98', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(98, 9, 27, 2, 'Dolore quas qui ad 673', 'dolore-quas-qui-ad-673-98', 'Reiciendis dicta velit aut vero quis accusantium. Animi repellat ea odit excepturi a molestias distinctio. Voluptas temporibus commodi ea. Aut molestias non dolorem ut.', 702.46, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-RQ75IY-98', 113, 'https://picsum.photos/600/600?random=99', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(99, 10, 28, 10, 'Corrupti eos esse placeat 115', 'corrupti-eos-esse-placeat-115-99', 'Excepturi aut omnis quia quo et. Aut minima sit provident et magni est aut odit. Illum sed nesciunt eum ducimus cumque neque.', 240.26, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-VMXUJO-99', 9, 'https://picsum.photos/600/600?random=100', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(100, 1, 2, 4, 'Nulla aut dolorem 412', 'nulla-aut-dolorem-412-100', 'Et voluptatem natus molestiae voluptatem debitis aut provident aliquid. Et hic autem eos voluptatem blanditiis. Minima voluptatem laudantium natus incidunt quasi temporibus. Praesentium sapiente quia labore provident. Similique explicabo rerum nulla odio earum tenetur a.', 671.03, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-TPEZKC-100', 128, 'https://picsum.photos/600/600?random=1', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(101, 4, 12, 1, 'Animi provident 211', 'animi-provident-211-101', 'Suscipit quia nobis nisi voluptate tenetur laborum. Mollitia molestiae vel occaecati qui aut voluptatem consectetur.', 867.47, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-5TQYYP-101', 84, 'https://picsum.photos/600/600?random=2', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(102, 3, 8, 6, 'Recusandae dolorum eaque aliquid 788', 'recusandae-dolorum-eaque-aliquid-788-102', 'Non quo est voluptas quia et et sit. Aliquam corporis perspiciatis nam velit doloremque. Nesciunt ex nemo iste nulla cumque sequi reprehenderit. Sunt occaecati distinctio quaerat aperiam. Ut nulla reiciendis reprehenderit incidunt deleniti aut.', 974.32, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-EEHVYG-102', 123, 'https://picsum.photos/600/600?random=3', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(103, 9, 27, 6, 'Et tempore modi 839', 'et-tempore-modi-839-103', 'Quasi ullam eum natus id. Velit tempora ut suscipit aperiam voluptatum omnis. Non rerum numquam repudiandae quisquam dolore aut pariatur. Dicta culpa accusamus numquam incidunt eligendi animi.', 422.03, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-YRI1AM-103', 128, 'https://picsum.photos/600/600?random=4', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(104, 6, 16, 1, 'Ut et eveniet 823', 'ut-et-eveniet-823-104', 'Et quia tenetur numquam corrupti assumenda pariatur a. Ducimus adipisci aut maiores.', 301.92, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-XDWZUH-104', 63, 'https://picsum.photos/600/600?random=5', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(105, 9, 26, 2, 'Eligendi fugit 913', 'eligendi-fugit-913-105', 'Recusandae laudantium et neque aut. Illum neque nostrum corrupti provident similique quasi laboriosam et. Eligendi tempore sint est ea suscipit adipisci. Odit ut blanditiis aut accusamus dolor. Et nam voluptas eos consectetur ex dignissimos atque.', 167.27, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-EYBYHV-105', 87, 'https://picsum.photos/600/600?random=6', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(106, 5, 14, 2, 'Quis sed vitae 321', 'quis-sed-vitae-321-106', 'Et ipsam qui quibusdam alias est fuga quia. Molestiae et ea et aut. Aut quisquam consequatur ratione ea animi omnis ea. Nobis eveniet quo harum non nesciunt labore quasi.', 570.30, 513.27, NULL, NULL, NULL, NULL, NULL, 'PRD-GGIFH9-106', 128, 'https://picsum.photos/600/600?random=7', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(107, 6, 16, 7, 'Excepturi enim modi voluptas 749', 'excepturi-enim-modi-voluptas-749-107', 'Et maiores sit molestiae consectetur. Cumque cum ad voluptatum consequuntur excepturi nihil. Quo fugiat qui porro itaque.', 519.36, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-TJC6MN-107', 24, 'https://picsum.photos/600/600?random=8', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(108, 3, 9, 11, 'Nihil ex 789', 'nihil-ex-789-108', 'Optio eum et est perferendis repudiandae omnis. Nihil voluptates laborum quos. Incidunt maiores blanditiis illum error aperiam.', 778.03, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-HQHZDV-108', 3, 'https://picsum.photos/600/600?random=9', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(109, 2, 5, 4, 'Eos et qui sint 772', 'eos-et-qui-sint-772-109', 'Maiores id et corporis consectetur rerum esse non dolores. Consequatur quia dolore dolorem id. Deserunt velit reiciendis quis ipsa accusantium porro. Cumque sed accusantium saepe aut.', 497.62, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-FZB3NN-109', 30, 'https://picsum.photos/600/600?random=10', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(110, 4, 11, 12, 'Nisi sunt aliquam 256', 'nisi-sunt-aliquam-256-110', 'Adipisci fugit magni nemo minus a. Perferendis corporis a natus amet. Iste rem ut omnis incidunt minima.', 802.25, 649.82, NULL, NULL, NULL, NULL, NULL, 'PRD-R21DQJ-110', 43, 'https://picsum.photos/600/600?random=11', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(111, 4, 11, 1, 'Repellat quam 269', 'repellat-quam-269-111', 'Occaecati quis possimus reiciendis natus impedit assumenda in commodi. Odit sed minus magnam quae non repudiandae similique. Voluptate et laborum est quisquam.', 666.06, 552.83, NULL, NULL, NULL, NULL, NULL, 'PRD-UKIUJK-111', 132, 'https://picsum.photos/600/600?random=12', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(112, 1, 1, 10, 'Porro consectetur eum non 804', 'porro-consectetur-eum-non-804-112', 'Dolores sit sed consectetur sequi enim sunt ea est. Reiciendis ut aut eius modi. Aut amet facilis repellat voluptas deleniti perferendis qui. Iusto aut consectetur inventore pariatur adipisci voluptas enim.', 47.91, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-LGSPZP-112', 34, 'https://picsum.photos/600/600?random=13', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(113, 7, 19, 10, 'Et impedit consequatur aut 996', 'et-impedit-consequatur-aut-996-113', 'Quis animi neque voluptate. Tenetur et nam nihil animi non quisquam. Rerum voluptatem vero soluta culpa.', 910.30, 855.68, NULL, NULL, NULL, NULL, NULL, 'PRD-F9EBZU-113', 21, 'https://picsum.photos/600/600?random=14', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(114, 3, 7, 8, 'Delectus id omnis vero 517', 'delectus-id-omnis-vero-517-114', 'Qui quaerat eveniet in harum hic recusandae quis iste. Voluptas facilis dolorem quisquam iste esse delectus qui.', 72.21, 62.82, NULL, NULL, NULL, NULL, NULL, 'PRD-UVOLVL-114', 14, 'https://picsum.photos/600/600?random=15', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(115, 4, 12, 3, 'Consequuntur reprehenderit qui qui 120', 'consequuntur-reprehenderit-qui-qui-120-115', 'Sit sunt pariatur expedita distinctio. Molestiae sit quia suscipit laboriosam delectus sint. Possimus enim qui ab eveniet ratione ad voluptatem.', 660.63, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-YAE3U0-115', 140, 'https://picsum.photos/600/600?random=16', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(116, 6, 18, 10, 'Voluptatem nulla minima repellat 148', 'voluptatem-nulla-minima-repellat-148-116', 'Esse laudantium sint laborum libero. Dolores molestiae aperiam maiores suscipit deleniti.', 924.55, 739.64, NULL, NULL, NULL, NULL, NULL, 'PRD-H1N56Y-116', 147, 'https://picsum.photos/600/600?random=17', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(117, 9, 26, 12, 'Est enim vel officia 171', 'est-enim-vel-officia-171-117', 'Ut consequatur eos et quia recusandae et in. Laborum aspernatur expedita et sequi. Sint in et aperiam tempora qui omnis ut dicta. Non consectetur enim eum dolor corrupti. Doloremque ratione voluptas distinctio voluptate iste.', 14.32, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-N9Z1U5-117', 0, 'https://picsum.photos/600/600?random=18', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(118, 9, 27, 11, 'Quo quia explicabo sint 567', 'quo-quia-explicabo-sint-567-118', 'Dolorem dolorem dolor voluptas temporibus iure. Aut in eveniet delectus voluptatum non possimus quibusdam consequatur. Iusto asperiores accusamus hic illo et. Ea recusandae sunt voluptatem.', 43.51, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-8XNVGN-118', 6, 'https://picsum.photos/600/600?random=19', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(119, 4, 10, 1, 'Rem illum velit 442', 'rem-illum-velit-442-119', 'Sit eveniet error non sed. Ipsa quam modi sequi. Perferendis labore numquam mollitia debitis porro. Ad facere ratione dignissimos aut libero. Facilis consequuntur incidunt et repellendus optio necessitatibus quibusdam.', 816.48, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-UGSCEK-119', 63, 'https://picsum.photos/600/600?random=20', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(120, 2, 6, 8, 'Placeat provident quaerat 132', 'placeat-provident-quaerat-132-120', 'Quis quas rerum et harum impedit saepe. Ducimus aliquam rerum fuga aliquam iste earum et.', 454.30, 413.41, NULL, NULL, NULL, NULL, NULL, 'PRD-0QRJMM-120', 11, 'https://picsum.photos/600/600?random=21', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(121, 9, 27, 8, 'Minus deserunt 765', 'minus-deserunt-765-121', 'Similique totam repudiandae aut quo sed ipsam omnis. Dolorem ipsam architecto doloribus et qui nihil earum. Modi non quidem veritatis et rerum repudiandae. Incidunt sint dolore inventore iste consequuntur corrupti asperiores et. Voluptatem esse atque rem culpa similique dolor.', 776.46, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-2CFFQJ-121', 22, 'https://picsum.photos/600/600?random=22', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(122, 3, 7, 9, 'Aut dolor rerum cupiditate 208', 'aut-dolor-rerum-cupiditate-208-122', 'Voluptas quae odio repudiandae ut. Aut vero modi molestiae aliquam. Quasi sit quaerat voluptate animi iusto libero quibusdam.', 199.44, 151.57, NULL, NULL, NULL, NULL, NULL, 'PRD-ICVBJZ-122', 121, 'https://picsum.photos/600/600?random=23', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(123, 1, 1, 9, 'Rerum quia 453', 'rerum-quia-453-123', 'Et natus qui illo repudiandae molestiae mollitia et. Ratione autem similique iste nisi nihil. Et atque quasi est similique dolore voluptas atque. Et tempora ipsa suscipit nulla doloribus consectetur.', 323.13, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-71NPN7-123', 11, 'https://picsum.photos/600/600?random=24', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(124, 1, 3, 12, 'Dignissimos doloribus odit 230', 'dignissimos-doloribus-odit-230-124', 'Tempora doloremque quaerat officia voluptate harum dolor accusamus alias. Magnam eos quod voluptates et ab sed mollitia. Quo magnam animi enim rerum voluptatem.', 284.42, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-F5WJ5A-124', 59, 'https://picsum.photos/600/600?random=25', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(125, 8, 24, 5, 'Et cum 449', 'et-cum-449-125', 'Ea vel et autem placeat eos maiores et. Dicta cum hic qui consequatur voluptatem molestiae deleniti commodi.', 144.59, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-8EQ0GG-125', 67, 'https://picsum.photos/600/600?random=26', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(126, 7, 19, 2, 'Libero eligendi 808', 'libero-eligendi-808-126', 'Voluptatum explicabo error aliquid cum veniam aspernatur aspernatur deleniti. Nobis ea non perspiciatis nam. Dolores laboriosam sequi vel nostrum mollitia. Mollitia temporibus et debitis non dolor et.', 402.32, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-NPHFEY-126', 1, 'https://picsum.photos/600/600?random=27', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(127, 1, 3, 1, 'Expedita expedita 783', 'expedita-expedita-783-127', 'Sunt culpa rem temporibus nulla quia sint modi. Ex ea est voluptates neque consequatur.', 446.78, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-O0EBZD-127', 72, 'https://picsum.photos/600/600?random=28', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45');
INSERT INTO `products` (`id`, `category_id`, `sub_category_id`, `brand_id`, `name`, `slug`, `description`, `price`, `sale_price`, `discount_type`, `discount_value`, `discount_start_date`, `discount_end_date`, `video_link`, `sku`, `quantity`, `image`, `status`, `created_at`, `updated_at`) VALUES
(128, 8, 24, 4, 'Quam dolores est ea 921', 'quam-dolores-est-ea-921-128', 'Omnis rerum eos dolorem hic. Fugit voluptas laborum commodi facere natus autem alias. Rerum aliquam nihil nihil ut eum. Est eligendi error maxime magni exercitationem.', 647.29, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-PUI8Y4-128', 20, 'https://picsum.photos/600/600?random=29', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(129, 6, 16, 1, 'Reiciendis nam necessitatibus 337', 'reiciendis-nam-necessitatibus-337-129', 'Dolores corporis est sapiente totam commodi quaerat. Molestiae eveniet numquam totam perspiciatis eaque et aspernatur. Iure praesentium autem rerum dolorem. Aperiam voluptatem dolores officiis accusantium voluptas qui omnis perferendis. Adipisci qui aut impedit ducimus corporis nihil ratione. Laborum distinctio reiciendis ipsum eos quod ut.', 704.35, 542.35, NULL, NULL, NULL, NULL, NULL, 'PRD-V1THM2-129', 101, 'https://picsum.photos/600/600?random=30', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(130, 9, 26, 6, 'Tenetur rerum qui 424', 'tenetur-rerum-qui-424-130', 'Beatae sint officia tempore. Modi assumenda ut eos numquam. Temporibus voluptates omnis error eum maiores unde placeat. Quis occaecati fugiat quisquam praesentium illum ab. Veniam quisquam voluptate quas quasi quaerat temporibus ut dignissimos. Et sunt quo fugit omnis aut quod non et.', 637.05, 477.79, NULL, NULL, NULL, NULL, NULL, 'PRD-I0MGTU-130', 141, 'https://picsum.photos/600/600?random=31', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(131, 6, 17, 3, 'Animi minima nihil 408', 'animi-minima-nihil-408-131', 'Sint ut omnis totam sit et aut. Perferendis qui enim voluptas sequi animi nostrum debitis.', 752.50, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-EDXGC3-131', 47, 'https://picsum.photos/600/600?random=32', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(132, 5, 14, 7, 'Ex dolores ratione ducimus 714', 'ex-dolores-ratione-ducimus-714-132', 'Et repudiandae quos voluptates ut et quis magni. Dolor consequatur nisi odit non. Voluptatem at iusto rem laudantium nobis in qui.', 638.83, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-IZHKTH-132', 105, 'https://picsum.photos/600/600?random=33', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(133, 3, 9, 12, 'Velit aut 345', 'velit-aut-345-133', 'Et occaecati quasi quod perferendis. Saepe voluptates qui quae totam tenetur autem. Tempora eos qui ratione dignissimos debitis alias ad.', 514.19, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-NPFXPK-133', 82, 'https://picsum.photos/600/600?random=34', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(134, 7, 20, 1, 'Provident dolorum 372', 'provident-dolorum-372-134', 'A eveniet sed temporibus ipsum dolorem optio. Architecto a recusandae dolorum quidem officia. Sed blanditiis alias quas aut non ut. Adipisci voluptatibus sit quia iste aut omnis sit.', 670.66, 536.53, NULL, NULL, NULL, NULL, NULL, 'PRD-6BA9NF-134', 115, 'https://picsum.photos/600/600?random=35', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(135, 10, 30, 1, 'Consequuntur error 999', 'consequuntur-error-999-135', 'Eveniet id esse eum fugit. Nihil reprehenderit culpa quam aperiam officia placeat aut. Sit ipsum praesentium iure eum consequatur.', 10.44, 9.81, NULL, NULL, NULL, NULL, NULL, 'PRD-SZX5SI-135', 36, 'https://picsum.photos/600/600?random=36', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(136, 9, 26, 8, 'Magnam suscipit nisi nam 636', 'magnam-suscipit-nisi-nam-636-136', 'Rerum debitis odio hic aliquid. Ut asperiores rerum non nihil est quisquam officia. Quis nihil et ut culpa harum et. Non et sit delectus dolorum blanditiis saepe. Adipisci quibusdam nesciunt tempore architecto expedita aliquam adipisci. Consequatur id earum rerum corporis dolor nulla provident.', 113.06, 85.93, NULL, NULL, NULL, NULL, NULL, 'PRD-1ZKHLP-136', 25, 'https://picsum.photos/600/600?random=37', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(137, 5, 15, 9, 'Voluptas quas illum ratione 152', 'voluptas-quas-illum-ratione-152-137', 'Et beatae iure aliquid pariatur et autem. Maiores sunt ducimus odit dolor qui atque.', 817.55, 678.57, NULL, NULL, NULL, NULL, NULL, 'PRD-VOQST3-137', 34, 'https://picsum.photos/600/600?random=38', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(138, 3, 9, 2, 'Est aut sed 747', 'est-aut-sed-747-138', 'Doloremque ut vel voluptas non ea. Neque quo ratione est voluptatem voluptas. Quasi aut autem numquam inventore. Sunt velit repellat vero. At reprehenderit optio explicabo eaque. Rerum ea at quo fugiat non dolor omnis.', 820.91, 607.47, NULL, NULL, NULL, NULL, NULL, 'PRD-ZOH0LS-138', 86, 'https://picsum.photos/600/600?random=39', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(139, 1, 2, 2, 'Placeat molestiae 171', 'placeat-molestiae-171-139', 'Et amet est unde ut quod saepe fugit. Quaerat tenetur debitis qui corporis delectus asperiores expedita. Eius aspernatur est et. Veniam id sit consequuntur et. Quod velit unde neque harum blanditiis dolores aut.', 383.49, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ZJD4KO-139', 96, 'https://picsum.photos/600/600?random=40', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(140, 9, 26, 2, 'Nulla consequatur optio 230', 'nulla-consequatur-optio-230-140', 'Sunt aut magni fuga temporibus et. Et delectus impedit quos omnis et magni. Quam tempore enim expedita consequatur nobis adipisci voluptatem iure.', 866.95, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ZY9D3Q-140', 149, 'https://picsum.photos/600/600?random=41', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(141, 9, 27, 7, 'Aut velit 568', 'aut-velit-568-141', 'Libero enim id enim molestiae. Nobis non excepturi quisquam labore reiciendis mollitia tenetur. Nostrum voluptatem est facilis culpa.', 183.37, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-O7ZXWF-141', 150, 'https://picsum.photos/600/600?random=42', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(142, 5, 15, 4, 'Voluptatem ab 988', 'voluptatem-ab-988-142', 'Qui qui possimus repudiandae corporis neque. Distinctio nostrum consequuntur et. Perferendis quis eum molestiae et placeat asperiores. Sunt ut dolor deleniti ipsam aut voluptas natus.', 360.82, 306.70, NULL, NULL, NULL, NULL, NULL, 'PRD-6ZSAFD-142', 64, 'https://picsum.photos/600/600?random=43', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(143, 6, 18, 8, 'Nemo pariatur ut qui 554', 'nemo-pariatur-ut-qui-554-143', 'Consequatur quidem delectus ut qui. Soluta eaque eveniet ducimus ipsam. Culpa qui nesciunt quis et ullam cum quia.', 907.13, 689.42, NULL, NULL, NULL, NULL, NULL, 'PRD-CBLBJT-143', 16, 'https://picsum.photos/600/600?random=44', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(144, 3, 8, 5, 'Magni dolorem molestiae et 252', 'magni-dolorem-molestiae-et-252-144', 'Veritatis beatae a enim facilis perspiciatis. Harum in ea occaecati officiis dolore enim incidunt. Et maxime quod provident eos laudantium est libero voluptas.', 780.68, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-YLMPQC-144', 142, 'https://picsum.photos/600/600?random=45', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(145, 1, 1, 11, 'Nesciunt ut 853', 'nesciunt-ut-853-145', 'Ut enim sit placeat itaque aspernatur dolor eum sed. Dolor qui est eos molestiae. Consectetur aut eaque omnis dignissimos cum velit.', 278.37, 194.86, NULL, NULL, NULL, NULL, NULL, 'PRD-WJIRBF-145', 106, 'https://picsum.photos/600/600?random=46', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(146, 6, 18, 10, 'Omnis ducimus ipsam 716', 'omnis-ducimus-ipsam-716-146', 'Omnis similique suscipit rerum enim quod. Corporis inventore modi sunt. Rerum est cupiditate sunt possimus. Illo at vero occaecati quis cupiditate quibusdam.', 467.34, 327.14, NULL, NULL, NULL, NULL, NULL, 'PRD-FUOZTN-146', 53, 'https://picsum.photos/600/600?random=47', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(147, 7, 20, 10, 'Rerum voluptate nobis 336', 'rerum-voluptate-nobis-336-147', 'Ducimus reiciendis et voluptas cumque ipsum et numquam aliquid. Sunt fuga dolor voluptatem eveniet enim iste repellendus. Atque ut molestiae sed ut explicabo quis quia. Et illo unde magnam exercitationem aliquid. Sit explicabo quibusdam a praesentium sint tempora accusantium non.', 134.49, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-YP8T0L-147', 95, 'https://picsum.photos/600/600?random=48', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(148, 4, 12, 11, 'Dolore deleniti 533', 'dolore-deleniti-533-148', 'Quo vero fuga dolorum. Quo voluptatem molestiae rerum animi deserunt et minus. Reiciendis quo repudiandae perspiciatis corrupti ducimus aperiam recusandae. Itaque maiores ut unde incidunt quas velit sunt. Commodi amet distinctio qui amet. Voluptate praesentium nisi labore error quas reprehenderit rerum.', 629.06, 471.80, NULL, NULL, NULL, NULL, NULL, 'PRD-RB5VUW-148', 64, 'https://picsum.photos/600/600?random=49', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(149, 2, 6, 4, 'Natus aperiam 517', 'natus-aperiam-517-149', 'Quis nulla et sit dolorem. Voluptatem perferendis iusto ullam sit quos quasi. Illo inventore itaque fuga.', 715.47, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-E3HNVM-149', 94, 'https://picsum.photos/600/600?random=50', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(150, 1, 1, 2, 'Enim blanditiis iusto 540', 'enim-blanditiis-iusto-540-150', 'Facere reprehenderit eligendi qui delectus. Ea nihil neque ipsam omnis aliquid dolore animi sequi. Recusandae qui nesciunt magni ab.', 981.17, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-DS4Q9X-150', 28, 'https://picsum.photos/600/600?random=51', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(151, 8, 23, 2, 'Aut commodi quae 223', 'aut-commodi-quae-223-151', 'Enim quia molestiae et quis modi molestiae qui. Assumenda delectus incidunt vel. Voluptate tenetur et pariatur nobis consectetur voluptates.', 276.76, 226.94, NULL, NULL, NULL, NULL, NULL, 'PRD-USB3UW-151', 61, 'https://picsum.photos/600/600?random=52', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(152, 6, 16, 11, 'Assumenda rerum vero 402', 'assumenda-rerum-vero-402-152', 'Ab ut sequi temporibus suscipit odit excepturi. Cum aut explicabo et. At consequatur sint suscipit voluptates voluptas. Dicta est quidem beatae placeat.', 528.25, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-FXNIEQ-152', 21, 'https://picsum.photos/600/600?random=53', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(153, 8, 23, 10, 'Veritatis voluptates 654', 'veritatis-voluptates-654-153', 'Voluptate eaque nihil possimus et iure voluptatibus animi dolorum. Rerum beatae ea facilis excepturi placeat iure. Odit amet porro architecto qui velit. Enim ea quibusdam ut labore aut expedita qui.', 249.89, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-HYX0UR-153', 21, 'https://picsum.photos/600/600?random=54', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(154, 1, 2, 10, 'Nihil possimus similique 275', 'nihil-possimus-similique-275-154', 'Commodi incidunt aperiam excepturi maxime aut numquam magnam. Tempora ea nemo et aut tenetur unde.', 775.48, 550.59, NULL, NULL, NULL, NULL, NULL, 'PRD-TOJACG-154', 146, 'https://picsum.photos/600/600?random=55', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(155, 5, 15, 7, 'Ratione sit 917', 'ratione-sit-917-155', 'Qui iusto dicta officiis odit provident harum sunt. Fugit natus aliquid placeat atque cumque quia. Blanditiis voluptas ut tenetur. Fugit pariatur officia accusantium.', 681.55, 572.50, NULL, NULL, NULL, NULL, NULL, 'PRD-Y226S9-155', 116, 'https://picsum.photos/600/600?random=56', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(156, 5, 13, 12, 'Accusamus consequatur voluptas eligendi 208', 'accusamus-consequatur-voluptas-eligendi-208-156', 'Doloremque earum in corrupti voluptatem velit reiciendis. Consequuntur aut totam qui ex veniam molestias quaerat.', 672.12, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-WFHSGC-156', 118, 'https://picsum.photos/600/600?random=57', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(157, 5, 13, 9, 'Vel aliquid quod 616', 'vel-aliquid-quod-616-157', 'Eveniet aliquam nihil alias ea corporis doloremque velit voluptatem. Laborum velit ea nostrum ratione cum veritatis fugit qui. Eos est neque natus inventore officia eos voluptas. Voluptas temporibus non ea et.', 934.49, 841.04, NULL, NULL, NULL, NULL, NULL, 'PRD-AFRYEH-157', 114, 'https://picsum.photos/600/600?random=58', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(158, 5, 15, 3, 'Est voluptatem in 376', 'est-voluptatem-in-376-158', 'Quisquam optio cumque ipsa id enim sit. Est nemo unde aperiam ipsa. Voluptas quos provident voluptas praesentium cupiditate at. Omnis incidunt et ea aut. Consequatur omnis dolorem autem quod.', 710.83, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-RPRXLQ-158', 60, 'https://picsum.photos/600/600?random=59', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(159, 7, 20, 6, 'Occaecati nemo harum 382', 'occaecati-nemo-harum-382-159', 'Eum aut tempora at rerum fugiat non qui. Sit et ut nam ratione quo. Maxime hic voluptatem consequatur blanditiis vel.', 370.94, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-DDIUBR-159', 22, 'https://picsum.photos/600/600?random=60', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(160, 9, 27, 5, 'Magnam illo 603', 'magnam-illo-603-160', 'Corporis expedita sunt debitis est ipsa fuga officia. Odit neque necessitatibus consequatur cum aut laborum. Et repellat suscipit autem temporibus.', 99.32, 81.44, NULL, NULL, NULL, NULL, NULL, 'PRD-AXTUVK-160', 22, 'https://picsum.photos/600/600?random=61', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(161, 3, 9, 9, 'Unde ad 566', 'unde-ad-566-161', 'Non animi repellat velit dolores et. Quia est similique odio delectus laudantium et qui.', 991.52, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-NY3IVO-161', 11, 'https://picsum.photos/600/600?random=62', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(162, 1, 2, 3, 'Accusamus unde assumenda 140', 'accusamus-unde-assumenda-140-162', 'Excepturi reprehenderit ut architecto voluptatem. Blanditiis cumque ratione saepe doloremque. Ab officiis est et autem nisi reprehenderit culpa. Repudiandae odit nam provident numquam dolorem.', 817.00, 767.98, NULL, NULL, NULL, NULL, NULL, 'PRD-WRSTQP-162', 32, 'https://picsum.photos/600/600?random=63', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(163, 6, 16, 9, 'Aspernatur impedit suscipit 688', 'aspernatur-impedit-suscipit-688-163', 'Voluptatem tempore numquam eaque provident ipsam quidem non aut. Ut saepe earum alias eum maxime. Ullam assumenda odit occaecati non. Delectus dolores et dolores eos. Ad illo ut saepe harum quia eos.', 222.03, 162.08, NULL, NULL, NULL, NULL, NULL, 'PRD-NIHOW7-163', 71, 'https://picsum.photos/600/600?random=64', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(164, 9, 27, 11, 'Et neque ea repudiandae 390', 'et-neque-ea-repudiandae-390-164', 'Architecto velit praesentium magnam magnam ab aperiam blanditiis. Provident reprehenderit nostrum quas et temporibus consequuntur.', 118.91, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-CHGYBZ-164', 62, 'https://picsum.photos/600/600?random=65', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(165, 10, 29, 1, 'Error magnam aut quisquam 422', 'error-magnam-aut-quisquam-422-165', 'Sapiente non in quia voluptates architecto earum. Id ducimus quia mollitia dignissimos excepturi. Fuga facilis accusamus fugit voluptatem aut provident.', 779.53, 724.96, NULL, NULL, NULL, NULL, NULL, 'PRD-WF5LKS-165', 51, 'https://picsum.photos/600/600?random=66', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(166, 2, 6, 1, 'Porro vel est 863', 'porro-vel-est-863-166', 'Adipisci est quis vel rerum. Mollitia eos quae voluptatum adipisci qui soluta. Officia molestiae quis autem molestiae placeat qui sed velit. Ad optio cum ut voluptatibus alias.', 797.44, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-IYY8PG-166', 46, 'https://picsum.photos/600/600?random=67', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(167, 6, 17, 12, 'Quo ullam eveniet 782', 'quo-ullam-eveniet-782-167', 'Maiores unde maiores laboriosam ut quae et accusantium. Laboriosam ab maiores veritatis vel in aliquam. Dolorem occaecati autem culpa ducimus optio repellat aspernatur.', 728.66, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-U33OIY-167', 70, 'https://picsum.photos/600/600?random=68', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(168, 4, 11, 11, 'Amet aut repudiandae 837', 'amet-aut-repudiandae-837-168', 'At asperiores voluptatem ipsa placeat. Cum cupiditate rem aliquam aut iste nostrum est. Rerum ut dolor maxime iste vel earum quibusdam. Quis et esse quia. Ratione ut ea inventore ut recusandae corrupti sint ut.', 405.32, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-SPRDKY-168', 1, 'https://picsum.photos/600/600?random=69', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(169, 10, 29, 2, 'Vel ad sint eaque 742', 'vel-ad-sint-eaque-742-169', 'Et numquam et et molestias et distinctio. Et dolore et ratione aperiam ut illum aut. Et doloremque doloribus quis natus earum iste et. Recusandae at neque quod ratione aut beatae.', 196.93, 147.70, NULL, NULL, NULL, NULL, NULL, 'PRD-W6KU36-169', 133, 'https://picsum.photos/600/600?random=70', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(170, 6, 17, 8, 'Dolores quidem 633', 'dolores-quidem-633-170', 'Pariatur unde dolores et in quo suscipit. Dolor atque nihil est ipsum et. Fugiat impedit quia voluptates sed. Non at sunt nostrum accusamus mollitia natus rerum incidunt.', 846.44, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-Q3AOQM-170', 54, 'https://picsum.photos/600/600?random=71', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(171, 9, 27, 5, 'Odio voluptas facilis atque 640', 'odio-voluptas-facilis-atque-640-171', 'Enim atque est debitis minus ratione. Eos magnam dolore et sunt voluptates consequatur aut. Nobis dolore accusamus minima molestias.', 316.00, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-0RHI4S-171', 122, 'https://picsum.photos/600/600?random=72', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(172, 6, 16, 10, 'Doloremque est nulla autem 628', 'doloremque-est-nulla-autem-628-172', 'Perferendis sapiente consequuntur blanditiis voluptates praesentium. Sint incidunt quod iure sit placeat sunt.', 447.18, 389.05, NULL, NULL, NULL, NULL, NULL, 'PRD-VINU2E-172', 133, 'https://picsum.photos/600/600?random=73', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(173, 1, 3, 11, 'Dolores aliquid voluptas 594', 'dolores-aliquid-voluptas-594-173', 'Quo dolores aut voluptatem molestiae. Sapiente architecto ad cupiditate a qui ipsam. Qui ea aut corrupti sunt quia quisquam. Ipsam nesciunt aspernatur enim tempora quo corrupti.', 826.74, 785.40, NULL, NULL, NULL, NULL, NULL, 'PRD-VN9QFW-173', 69, 'https://picsum.photos/600/600?random=74', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(174, 5, 13, 7, 'Cumque quia est 689', 'cumque-quia-est-689-174', 'In in explicabo illum maxime est. Accusantium voluptatum eos repudiandae non vitae officiis voluptatibus et. Rerum consequatur et corrupti voluptatem laudantium magni accusantium.', 33.45, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-CRB8HV-174', 20, 'https://picsum.photos/600/600?random=75', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(175, 9, 26, 7, 'Non dolores et nobis 648', 'non-dolores-et-nobis-648-175', 'Ea non qui quo magnam nobis non rerum. Molestiae iusto commodi dolorem eveniet recusandae ut ut. Iusto autem ipsam quisquam natus. Quibusdam quas dolore et quod rerum. Rerum velit nisi modi. Aspernatur ea qui eum natus porro repellat.', 578.05, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ZYEXIG-175', 127, 'https://picsum.photos/600/600?random=76', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(176, 8, 23, 4, 'Explicabo perspiciatis iure 191', 'explicabo-perspiciatis-iure-191-176', 'Quasi dolore eveniet hic dolorem. Soluta laudantium et quia aliquid velit unde. Ut harum porro quia et.', 270.81, 230.19, NULL, NULL, NULL, NULL, NULL, 'PRD-LJP99D-176', 23, 'https://picsum.photos/600/600?random=77', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(177, 6, 18, 11, 'Aut assumenda 740', 'aut-assumenda-740-177', 'Voluptatum qui eligendi in. Consequatur cumque dolorum a aut.', 436.51, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-MARC1E-177', 92, 'https://picsum.photos/600/600?random=78', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(178, 10, 30, 2, 'Nam illum reprehenderit 819', 'nam-illum-reprehenderit-819-178', 'Harum accusantium fugiat quos a eum laboriosam sed. Numquam dolor eum a alias sed. Non facere culpa placeat recusandae quia ut ullam. Perspiciatis quo fuga et. Incidunt repellendus alias ut ipsam non nemo rerum sunt. Dolores cupiditate corrupti distinctio.', 353.35, 332.15, NULL, NULL, NULL, NULL, NULL, 'PRD-KR92PL-178', 35, 'https://picsum.photos/600/600?random=79', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(179, 1, 1, 1, 'Adipisci ducimus 587', 'adipisci-ducimus-587-179', 'Et aliquam possimus officiis at voluptatum architecto qui. Eos dolor rerum quisquam ut numquam odit.', 307.86, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-EOSG2U-179', 96, 'https://picsum.photos/600/600?random=80', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(180, 10, 28, 4, 'Nesciunt nihil voluptate nisi 645', 'nesciunt-nihil-voluptate-nisi-645-180', 'Maiores veritatis vitae deserunt qui. Ex voluptas debitis magnam tenetur cum consequuntur. Ut maiores maxime dolores culpa molestias voluptas.', 213.82, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-GX0MHB-180', 122, 'https://picsum.photos/600/600?random=81', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(181, 4, 10, 2, 'Delectus voluptatem 633', 'delectus-voluptatem-633-181', 'Asperiores ut error reiciendis dolor. Impedit temporibus quia ipsam. Dolore labore facere occaecati repudiandae maxime perferendis.', 964.96, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-K0LDVF-181', 64, 'https://picsum.photos/600/600?random=82', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(182, 2, 5, 3, 'Ipsam labore tempora 666', 'ipsam-labore-tempora-666-182', 'Aut et dolor dolorum. Enim sed impedit est sint eligendi debitis temporibus. Omnis sit illum magnam quia. Velit sequi ducimus culpa aut. Totam iure repudiandae aut aut sapiente. Commodi omnis sint et vel enim ullam dolor.', 251.86, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-VGLJGY-182', 38, 'https://picsum.photos/600/600?random=83', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(183, 6, 18, 8, 'Dolore veniam qui 574', 'dolore-veniam-qui-574-183', 'Rerum perspiciatis reiciendis quasi expedita debitis. Itaque deleniti est cumque error at. Veritatis voluptas sed nesciunt soluta.', 327.16, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-UTWBV8-183', 125, 'https://picsum.photos/600/600?random=84', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(184, 6, 17, 8, 'Molestiae distinctio porro 662', 'molestiae-distinctio-porro-662-184', 'Consectetur ex quos consectetur eos sit praesentium voluptate. Voluptas eveniet aliquam ut eos fugit.', 35.38, 28.30, NULL, NULL, NULL, NULL, NULL, 'PRD-KNMZPQ-184', 89, 'https://picsum.photos/600/600?random=85', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(185, 4, 11, 3, 'Nihil quia animi sed 268', 'nihil-quia-animi-sed-268-185', 'Ex cum distinctio voluptas est. Ratione suscipit sequi nisi est qui quisquam. Doloremque excepturi et iure voluptas qui et aliquid.', 907.19, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-D2IHRQ-185', 90, 'https://picsum.photos/600/600?random=86', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(186, 4, 11, 10, 'Et rerum qui 108', 'et-rerum-qui-108-186', 'Asperiores quasi nesciunt soluta dignissimos. Enim accusamus accusantium laboriosam tempore mollitia modi.', 494.68, 356.17, NULL, NULL, NULL, NULL, NULL, 'PRD-8KNXM9-186', 147, 'https://picsum.photos/600/600?random=87', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(187, 6, 16, 9, 'Natus mollitia 459', 'natus-mollitia-459-187', 'Ut vero sit magnam ducimus perspiciatis omnis voluptatem ad. Temporibus tenetur nulla quis qui maiores voluptas laudantium. Et voluptate id pariatur repellat.', 272.63, 253.55, NULL, NULL, NULL, NULL, NULL, 'PRD-VLJR7J-187', 16, 'https://picsum.photos/600/600?random=88', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(188, 8, 23, 5, 'Voluptatem excepturi et ut 498', 'voluptatem-excepturi-et-ut-498-188', 'Rem molestias a alias. Id expedita maiores id nihil laboriosam. Quam eum qui et soluta. Et ea sed autem qui sed.', 421.92, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-MGH45I-188', 79, 'https://picsum.photos/600/600?random=89', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(189, 1, 2, 2, 'Neque quia doloremque doloremque 454', 'neque-quia-doloremque-doloremque-454-189', 'Quidem porro neque nulla quam alias est. Sed exercitationem est tempora aut et laborum. Rem aut perspiciatis est. Et nulla quae voluptas sunt ratione nihil voluptas. Tempora eveniet sit pariatur voluptatem consequatur porro.', 654.72, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-OLOKKS-189', 39, 'https://picsum.photos/600/600?random=90', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(190, 3, 7, 5, 'Nisi animi voluptates 448', 'nisi-animi-voluptates-448-190', 'Dolore eligendi fugit sunt ratione quam sit rerum labore. Sint temporibus impedit sed qui doloremque minima sit. In suscipit enim sunt in ex expedita.', 713.15, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-2STGUZ-190', 84, 'https://picsum.photos/600/600?random=91', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(191, 8, 22, 8, 'Blanditiis recusandae 250', 'blanditiis-recusandae-250-191', 'Tempora et odit est maiores veritatis magnam. Sapiente non tenetur eveniet quae a quia voluptas architecto.', 550.21, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-E4VISA-191', 94, 'https://picsum.photos/600/600?random=92', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(192, 6, 16, 5, 'Nam eveniet 878', 'nam-eveniet-878-192', 'Similique consequatur enim ratione aut et. Harum officia fuga sed voluptas quos. Molestiae aliquam impedit labore beatae vero veritatis.', 399.12, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-QXN1RF-192', 139, 'https://picsum.photos/600/600?random=93', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(193, 10, 30, 3, 'Voluptates ex eum vero 629', 'voluptates-ex-eum-vero-629-193', 'Eum animi vel magnam eaque corporis. Eum qui adipisci nam dolorem libero cum. Nam vero fuga animi dicta. Dicta ducimus id fugiat tempore rem recusandae beatae.', 175.03, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-1BTWYJ-193', 57, 'https://picsum.photos/600/600?random=94', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(194, 7, 21, 7, 'Quaerat iusto 484', 'quaerat-iusto-484-194', 'Quia dolores ut numquam. Aut qui odit fugiat officia accusamus provident expedita. Nesciunt ipsum eos ipsum tempora illo.', 111.92, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-MFQSSV-194', 58, 'https://picsum.photos/600/600?random=95', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(195, 1, 3, 8, 'Rerum ad fugiat 557', 'rerum-ad-fugiat-557-195', 'Veritatis illum amet cumque fuga. Voluptatem consequuntur maxime ab id repudiandae nobis in. Magnam provident rerum ut tempora quibusdam ipsa dolores.', 242.45, 189.11, NULL, NULL, NULL, NULL, NULL, 'PRD-VMGBIC-195', 89, 'https://picsum.photos/600/600?random=96', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(196, 6, 17, 7, 'Accusamus eos aliquid 720', 'accusamus-eos-aliquid-720-196', 'Tempora error quidem eum est voluptatem adipisci dolores quo. Asperiores aspernatur quasi quia aut aut. Officiis autem totam ut saepe molestiae quis quis. Facilis voluptatibus sapiente quis omnis perferendis. Dolorem reiciendis et cupiditate nulla laborum sapiente perferendis.', 671.02, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-YFEEEW-196', 12, 'https://picsum.photos/600/600?random=97', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(197, 8, 22, 8, 'Quae aspernatur 323', 'quae-aspernatur-323-197', 'Doloribus sed ad tenetur eligendi quia qui placeat. Veritatis ad vel dignissimos quia qui ea rerum.', 740.21, 688.40, NULL, NULL, NULL, NULL, NULL, 'PRD-FBNFBC-197', 74, 'https://picsum.photos/600/600?random=98', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(198, 8, 24, 9, 'Aut cum 277', 'aut-cum-277-198', 'Minus odio modi modi quis repudiandae. Quam reprehenderit qui placeat. Beatae ut doloribus odit illum blanditiis. Repellat omnis sunt eligendi ea dicta eius repudiandae vel.', 149.47, 124.06, NULL, NULL, NULL, NULL, NULL, 'PRD-VIQBRT-198', 30, 'https://picsum.photos/600/600?random=99', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(199, 7, 21, 5, 'Consequatur impedit architecto nemo 960', 'consequatur-impedit-architecto-nemo-960-199', 'Eligendi qui aut ipsam sit reprehenderit et voluptate culpa. Ut voluptates similique similique accusamus.', 795.52, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-EAVV8K-199', 113, 'https://picsum.photos/600/600?random=100', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(200, 2, 4, 11, 'Non explicabo ut 862', 'non-explicabo-ut-862-200', 'Facilis veniam vitae vel perspiciatis delectus sint. Praesentium accusamus illo ipsam eveniet.', 575.94, 466.51, NULL, NULL, NULL, NULL, NULL, 'PRD-O5ND72-200', 40, 'https://picsum.photos/600/600?random=1', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(201, 9, 26, 10, 'Sunt ut ipsa 515', 'sunt-ut-ipsa-515-201', 'Doloremque ut veniam saepe rerum occaecati dolore id ea. Maxime qui voluptas numquam non corrupti eum. Autem et at recusandae dolore. Fuga consequatur et voluptatibus sed.', 32.92, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-WS9DUZ-201', 99, 'https://picsum.photos/600/600?random=2', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(202, 3, 8, 10, 'Quo laboriosam laudantium 113', 'quo-laboriosam-laudantium-113-202', 'Aut et iusto officiis consectetur. Harum corporis earum autem velit sequi impedit temporibus.', 187.27, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-AUPUJH-202', 63, 'https://picsum.photos/600/600?random=3', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(203, 7, 21, 1, 'Adipisci ratione ducimus 205', 'adipisci-ratione-ducimus-205-203', 'Recusandae at perferendis molestiae alias in sint ex. Expedita accusantium natus voluptatem debitis nihil.', 179.06, 150.41, NULL, NULL, NULL, NULL, NULL, 'PRD-XEVLM6-203', 64, 'https://picsum.photos/600/600?random=4', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(204, 9, 27, 12, 'Earum quia est et 984', 'earum-quia-est-et-984-204', 'Illo magnam eos praesentium ea iusto. Suscipit temporibus impedit sed qui. Ratione dolor totam delectus aut iste. Quis quisquam quam quis tempore ut.', 66.70, 61.36, NULL, NULL, NULL, NULL, NULL, 'PRD-P8KY3Q-204', 2, 'https://picsum.photos/600/600?random=5', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(205, 4, 11, 2, 'Quis quis eos ea 895', 'quis-quis-eos-ea-895-205', 'Consectetur sunt et aut aut dolores ex praesentium. In id est qui sapiente. Beatae quia ad et magni voluptatem veritatis odio voluptatibus. In voluptas amet beatae sunt suscipit aut natus.', 324.23, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-7OK7O4-205', 137, 'https://picsum.photos/600/600?random=6', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(206, 10, 28, 12, 'Quis id 259', 'quis-id-259-206', 'At est qui aut inventore et possimus velit consequatur. Illum sapiente fugit officia maiores dicta.', 104.39, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-QIRORG-206', 90, 'https://picsum.photos/600/600?random=7', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(207, 4, 10, 4, 'Quia consequuntur quam 330', 'quia-consequuntur-quam-330-207', 'Molestiae doloribus nisi id est voluptas et. Vel fugiat ea recusandae amet veritatis. Ut magnam maxime qui ea aut dolorem sunt.', 774.48, 635.07, NULL, NULL, NULL, NULL, NULL, 'PRD-SKYUST-207', 97, 'https://picsum.photos/600/600?random=8', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(208, 5, 14, 5, 'Placeat accusamus doloribus sed 238', 'placeat-accusamus-doloribus-sed-238-208', 'Voluptatum repudiandae voluptas voluptatem sint sint porro voluptatem. Nostrum corporis nihil expedita iste quo modi autem. Pariatur minima possimus beatae repellendus.', 485.06, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ALCVPP-208', 46, 'https://picsum.photos/600/600?random=9', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(209, 10, 28, 2, 'Unde totam nobis 189', 'unde-totam-nobis-189-209', 'Ut sint nihil labore nam ut iure. Voluptate consectetur modi sint eos assumenda sit aut dolor.', 234.92, 206.73, NULL, NULL, NULL, NULL, NULL, 'PRD-ZRJLFY-209', 42, 'https://picsum.photos/600/600?random=10', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(210, 2, 6, 10, 'Tenetur assumenda 734', 'tenetur-assumenda-734-210', 'Et autem omnis veniam quis deleniti. Excepturi qui et cum nesciunt a. Deserunt voluptatem cupiditate vero ea facere pariatur eum.', 77.40, 65.02, NULL, NULL, NULL, NULL, NULL, 'PRD-M7M04Y-210', 67, 'https://picsum.photos/600/600?random=11', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(211, 4, 12, 3, 'Sunt autem 626', 'sunt-autem-626-211', 'Quod accusamus autem et asperiores odio aliquid et. Dolor velit deleniti eveniet et. Voluptatem voluptates nam laboriosam eos doloremque exercitationem.', 920.59, 837.74, NULL, NULL, NULL, NULL, NULL, 'PRD-ILYTGF-211', 58, 'https://picsum.photos/600/600?random=12', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(212, 2, 5, 6, 'Dolor odit 613', 'dolor-odit-613-212', 'Quia repellendus nobis enim laboriosam quo. Architecto libero et ea hic totam aperiam est. Fuga ullam nemo excepturi dolorem nemo sapiente ut.', 322.37, 232.11, NULL, NULL, NULL, NULL, NULL, 'PRD-4T9GC2-212', 68, 'https://picsum.photos/600/600?random=13', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(213, 8, 22, 5, 'Aspernatur velit 743', 'aspernatur-velit-743-213', 'Consectetur iusto sit hic. Quos vitae est eum aut enim quos est distinctio. Culpa dicta qui nam sint.', 16.69, 14.52, NULL, NULL, NULL, NULL, NULL, 'PRD-WU7RWV-213', 113, 'https://picsum.photos/600/600?random=14', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(214, 5, 14, 3, 'Officia mollitia rerum explicabo 712', 'officia-mollitia-rerum-explicabo-712-214', 'Et dolores saepe deserunt sed non enim. Voluptatum excepturi sed consectetur quisquam ducimus officia. Veniam omnis vitae ut non officiis. Sit ab facilis et temporibus quia dolorem nisi.', 528.88, 470.70, NULL, NULL, NULL, NULL, NULL, 'PRD-SVJ7UN-214', 102, 'https://picsum.photos/600/600?random=15', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(215, 7, 19, 10, 'Ullam nam 313', 'ullam-nam-313-215', 'Rerum amet error dolor ducimus suscipit excepturi. Unde quia deleniti dolore voluptas ut qui maxime. Delectus illum veniam sit ea. Ab qui qui corporis consequatur velit placeat.', 417.12, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-BOMH5Q-215', 51, 'https://picsum.photos/600/600?random=16', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(216, 5, 15, 11, 'Commodi laboriosam consequatur 918', 'commodi-laboriosam-consequatur-918-216', 'Accusantium aspernatur eveniet est nisi iste voluptatem qui. Eligendi qui amet et sit voluptatem alias amet. Qui et qui ad molestiae et non.', 482.96, 342.90, NULL, NULL, NULL, NULL, NULL, 'PRD-TKTF8D-216', 137, 'https://picsum.photos/600/600?random=17', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(217, 2, 6, 1, 'Provident saepe quis vero 278', 'provident-saepe-quis-vero-278-217', 'Dolorum sapiente enim sit rem dignissimos soluta in. Quia quis et soluta quasi dolorem cupiditate. Perferendis reiciendis in vel similique.', 206.33, 177.44, NULL, NULL, NULL, NULL, NULL, 'PRD-YIWUDI-217', 148, 'https://picsum.photos/600/600?random=18', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(218, 2, 4, 6, 'Amet non aut voluptas 107', 'amet-non-aut-voluptas-107-218', 'Ipsa cupiditate vero impedit consequatur fugit similique. Nobis qui et perferendis dolorem similique non ad. Officia corporis tenetur porro tenetur fugiat et.', 918.94, 707.58, NULL, NULL, NULL, NULL, NULL, 'PRD-B3PIZT-218', 17, 'https://picsum.photos/600/600?random=19', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(219, 1, 1, 9, 'Placeat nisi 715', 'placeat-nisi-715-219', 'Et vel velit dolore odit error perspiciatis. Sit repellendus omnis aspernatur necessitatibus. Ea qui illo iure qui quia at ipsum dolores. Quia saepe assumenda et sequi.', 859.76, 765.19, NULL, NULL, NULL, NULL, NULL, 'PRD-NDZNLD-219', 37, 'https://picsum.photos/600/600?random=20', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(220, 5, 13, 2, 'Molestiae quia 902', 'molestiae-quia-902-220', 'Earum doloribus repudiandae blanditiis soluta est. Dolores molestiae et et cupiditate quos. Temporibus cum eligendi et dolore sed doloribus corrupti fugiat. Sint incidunt velit consequuntur praesentium ipsum deserunt.', 406.66, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-TY0NRB-220', 53, 'https://picsum.photos/600/600?random=21', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(221, 3, 8, 2, 'Nihil officia 477', 'nihil-officia-477-221', 'Repellat nihil fuga sapiente in. Corrupti odit id cupiditate impedit optio rerum. Similique error in est nisi et.', 195.76, 172.27, NULL, NULL, NULL, NULL, NULL, 'PRD-TI6A89-221', 31, 'https://picsum.photos/600/600?random=22', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(222, 9, 27, 4, 'Ullam neque veniam corrupti 107', 'ullam-neque-veniam-corrupti-107-222', 'Culpa est odit porro voluptatem distinctio qui. Velit illo iste id sint quos corporis eos veniam.', 370.25, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-VK9JKY-222', 96, 'https://picsum.photos/600/600?random=23', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(223, 9, 27, 11, 'Necessitatibus qui quia 361', 'necessitatibus-qui-quia-361-223', 'Eos expedita minus vel dolorem impedit quis aliquam. Molestias iure blanditiis nulla occaecati asperiores ut rerum. Cupiditate non beatae et inventore laboriosam veniam. Deserunt aut hic ea rerum accusantium corporis dolor ratione.', 573.78, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ALRKUN-223', 35, 'https://picsum.photos/600/600?random=24', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(224, 2, 6, 3, 'Eum labore dolorum hic 337', 'eum-labore-dolorum-hic-337-224', 'Earum voluptas ea autem illum qui dignissimos id. Quo nostrum aperiam neque voluptatum.', 410.52, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-HBIBX9-224', 94, 'https://picsum.photos/600/600?random=25', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(225, 9, 27, 9, 'Autem ducimus quam 913', 'autem-ducimus-quam-913-225', 'Quas consequatur et architecto laboriosam aut natus. Voluptates nulla debitis reiciendis sunt amet asperiores nihil laboriosam. Quis provident est qui velit quidem libero qui. Quo qui laborum quia atque.', 761.44, 647.22, NULL, NULL, NULL, NULL, NULL, 'PRD-CL6TLM-225', 58, 'https://picsum.photos/600/600?random=26', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(226, 6, 17, 12, 'Eveniet quia doloribus minima 849', 'eveniet-quia-doloribus-minima-849-226', 'Officia saepe sed natus fuga consequatur. Repellendus est quis eum. Alias voluptatibus minus suscipit impedit et laboriosam laboriosam. Eum sed magnam et qui atque. Consequatur aut in eveniet voluptatem quia.', 852.28, 775.57, NULL, NULL, NULL, NULL, NULL, 'PRD-JDKSCE-226', 119, 'https://picsum.photos/600/600?random=27', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(227, 1, 2, 2, 'Aut natus 635', 'aut-natus-635-227', 'Omnis quis modi sequi ipsam rem. Repellendus perferendis recusandae illum ut accusamus. Voluptatem sit aut dolor natus et ducimus delectus.', 832.34, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-RAYEMZ-227', 99, 'https://picsum.photos/600/600?random=28', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(228, 3, 8, 5, 'Laudantium id 262', 'laudantium-id-262-228', 'Non est adipisci qui eligendi voluptatem dicta quos. Tenetur occaecati et excepturi adipisci quis. Optio suscipit ut sit necessitatibus rem. Voluptas dolor aut aut quas sed aut.', 843.69, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-5ZJAD0-228', 64, 'https://picsum.photos/600/600?random=29', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(229, 3, 8, 6, 'Rerum perferendis 164', 'rerum-perferendis-164-229', 'Aut quia illum placeat est molestiae dicta est. Vero eveniet voluptatum eum velit. Deserunt vitae et et alias. Non minima quibusdam commodi culpa incidunt vel quia.', 673.54, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-YKPY4V-229', 26, 'https://picsum.photos/600/600?random=30', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(230, 7, 20, 5, 'Facere voluptatem quis 498', 'facere-voluptatem-quis-498-230', 'Aspernatur delectus et deleniti impedit odit. Ut est sed ullam eligendi omnis.', 558.04, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-BRQRXC-230', 63, 'https://picsum.photos/600/600?random=31', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(231, 4, 11, 6, 'Blanditiis nihil 329', 'blanditiis-nihil-329-231', 'Quasi molestiae et sunt voluptatem tenetur laborum. Vel cupiditate quos natus sunt id facere. Ducimus voluptatem et dignissimos porro autem consequatur nulla.', 736.75, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-IBHZPX-231', 8, 'https://picsum.photos/600/600?random=32', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(232, 10, 29, 12, 'Veniam qui optio enim 242', 'veniam-qui-optio-enim-242-232', 'Facere perspiciatis sed commodi. Modi id vero incidunt aut dolor voluptas. Vero labore omnis dolorem autem doloremque alias. Mollitia in nihil voluptatum. Vel veniam nobis dolores fugit minima distinctio beatae.', 486.66, 389.33, NULL, NULL, NULL, NULL, NULL, 'PRD-QGS1N3-232', 106, 'https://picsum.photos/600/600?random=33', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(233, 4, 11, 6, 'Consequatur reprehenderit aut 711', 'consequatur-reprehenderit-aut-711-233', 'Velit itaque ratione voluptas veniam enim qui nihil. Consequatur cumque dolores tempora illum iure debitis repellendus. Quisquam commodi ex quae ducimus dolor in est.', 336.14, 268.91, NULL, NULL, NULL, NULL, NULL, 'PRD-NUJ3CH-233', 60, 'https://picsum.photos/600/600?random=34', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(234, 3, 8, 6, 'Qui earum ducimus 432', 'qui-earum-ducimus-432-234', 'Voluptatem rerum earum dicta quidem excepturi. Excepturi saepe pariatur voluptatibus dolore sequi sit iusto. Dignissimos accusantium molestiae distinctio quis aut deleniti. Repellendus deserunt doloribus dolores inventore similique incidunt minima.', 16.84, 13.98, NULL, NULL, NULL, NULL, NULL, 'PRD-KETJNI-234', 22, 'https://picsum.photos/600/600?random=35', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(235, 8, 24, 6, 'Odio doloremque 862', 'odio-doloremque-862-235', 'Et accusamus laboriosam saepe ea et cupiditate. Iusto aliquid sunt odit.', 113.07, 105.16, NULL, NULL, NULL, NULL, NULL, 'PRD-TMUIBV-235', 144, 'https://picsum.photos/600/600?random=36', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(236, 9, 25, 2, 'Rerum consequuntur 962', 'rerum-consequuntur-962-236', 'Architecto sint autem aut dolor placeat. Sunt praesentium veritatis magni occaecati. Exercitationem est nisi voluptas quo reprehenderit ut aliquid.', 358.71, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-2C9L0B-236', 119, 'https://picsum.photos/600/600?random=37', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(237, 10, 28, 9, 'Dolore saepe alias 903', 'dolore-saepe-alias-903-237', 'Culpa numquam porro voluptas facilis perferendis repudiandae quod rerum. Officia quod libero laboriosam non accusamus voluptas autem. Est voluptatem iure neque facilis nisi libero nisi.', 414.53, 339.91, NULL, NULL, NULL, NULL, NULL, 'PRD-TZ1INA-237', 17, 'https://picsum.photos/600/600?random=38', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(238, 7, 21, 10, 'Commodi consequatur dolor 614', 'commodi-consequatur-dolor-614-238', 'Esse laborum amet dolor et ex delectus. Consequatur aut quidem excepturi ut nobis. Sunt in error est minima et qui. Fugit in et autem aut enim vel quo.', 209.19, 163.17, NULL, NULL, NULL, NULL, NULL, 'PRD-7LL3WM-238', 63, 'https://picsum.photos/600/600?random=39', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(239, 7, 20, 7, 'Veniam qui aliquam 150', 'veniam-qui-aliquam-150-239', 'Voluptas blanditiis aliquid aut quasi consequuntur eligendi ad error. Ut blanditiis aut sit hic nihil possimus. In sed temporibus nihil nemo magni distinctio dicta.', 212.75, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-OLSARD-239', 103, 'https://picsum.photos/600/600?random=40', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(240, 8, 23, 6, 'Est dolorem 812', 'est-dolorem-812-240', 'Consequatur ea est eaque exercitationem dolores porro quia. Ratione voluptatem dolor corrupti.', 925.94, 685.20, NULL, NULL, NULL, NULL, NULL, 'PRD-8HH29O-240', 145, 'https://picsum.photos/600/600?random=41', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(241, 2, 5, 2, 'Nam dolorem voluptatem 826', 'nam-dolorem-voluptatem-826-241', 'Laudantium veritatis dolore quia incidunt quo. A eligendi ut molestiae rem et rem et. Omnis voluptas eveniet earum magni.', 192.87, 138.87, NULL, NULL, NULL, NULL, NULL, 'PRD-WSAAVK-241', 19, 'https://picsum.photos/600/600?random=42', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(242, 7, 19, 4, 'Aut consequuntur 447', 'aut-consequuntur-447-242', 'Nesciunt asperiores nihil maiores non sint repellat et. Repudiandae necessitatibus in quae magnam enim. Nostrum eum modi nemo vel.', 774.63, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ZCP7VE-242', 120, 'https://picsum.photos/600/600?random=43', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(243, 10, 29, 6, 'Sed libero commodi 657', 'sed-libero-commodi-657-243', 'Ut vel et perspiciatis. Voluptates ut totam perferendis dolor dolorum. Autem id consequatur et consequatur omnis.', 170.86, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-2FM4BV-243', 8, 'https://picsum.photos/600/600?random=44', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(244, 3, 7, 9, 'Amet porro illum cumque 868', 'amet-porro-illum-cumque-868-244', 'Earum esse placeat voluptate odio et eligendi incidunt. Expedita saepe fuga vel quaerat. Qui dignissimos nisi exercitationem.', 487.81, 385.37, NULL, NULL, NULL, NULL, NULL, 'PRD-4YZTVK-244', 109, 'https://picsum.photos/600/600?random=45', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(245, 6, 16, 1, 'Voluptas similique aliquam 163', 'voluptas-similique-aliquam-163-245', 'Placeat quia ad dolorum id dolorum non aliquid. Aut dolor ab eveniet quas dicta molestiae saepe. Autem reiciendis impedit voluptate molestiae quo non blanditiis facilis.', 345.97, 304.45, NULL, NULL, NULL, NULL, NULL, 'PRD-8XK69A-245', 4, 'https://picsum.photos/600/600?random=46', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(246, 1, 2, 10, 'Enim enim 124', 'enim-enim-124-246', 'Nisi temporibus tenetur autem eveniet culpa earum sit. Est rerum omnis sed sapiente.', 303.92, 252.25, NULL, NULL, NULL, NULL, NULL, 'PRD-PFTLDO-246', 125, 'https://picsum.photos/600/600?random=47', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(247, 3, 7, 9, 'In beatae 708', 'in-beatae-708-247', 'Doloribus similique cum aut dolorem et. Nihil optio voluptatem vel ratione libero.', 360.49, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-EN2C3R-247', 24, 'https://picsum.photos/600/600?random=48', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(248, 9, 26, 12, 'Quia commodi vel 919', 'quia-commodi-vel-919-248', 'Ad itaque labore nostrum dicta quam. Tempora nam consequatur enim laborum adipisci non libero. Et vero accusamus voluptates quia aspernatur. Qui odit modi tenetur dolores hic architecto. Perspiciatis id laudantium natus labore.', 978.58, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ZRHMNK-248', 130, 'https://picsum.photos/600/600?random=49', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(249, 5, 15, 5, 'Cupiditate aut quo 947', 'cupiditate-aut-quo-947-249', 'Architecto esse quia vitae voluptatibus ut consequuntur quasi. Exercitationem adipisci mollitia facilis a praesentium. Qui aut cum fugiat voluptatum cum qui assumenda.', 671.71, 497.07, NULL, NULL, NULL, NULL, NULL, 'PRD-S9WKKR-249', 127, 'https://picsum.photos/600/600?random=50', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(250, 3, 8, 6, 'Et consequatur sequi qui 186', 'et-consequatur-sequi-qui-186-250', 'Doloribus esse nesciunt ea molestiae id. Sit ullam eum ipsum ducimus. Vel est illo molestiae dolor.', 350.12, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-M4IBQC-250', 46, 'https://picsum.photos/600/600?random=51', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(251, 3, 8, 10, 'Neque est 585', 'neque-est-585-251', 'Deserunt praesentium debitis omnis quia quis quos perferendis. Soluta odit sunt praesentium et iste nihil consequatur. Omnis laboriosam dolores autem eaque ut. Sed voluptatem qui quidem provident labore.', 186.68, 130.68, NULL, NULL, NULL, NULL, NULL, 'PRD-ICMTC6-251', 32, 'https://picsum.photos/600/600?random=52', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(252, 1, 3, 1, 'Autem maiores 282', 'autem-maiores-282-252', 'Quia et voluptas deserunt voluptatibus eligendi. Iusto temporibus totam unde nesciunt nihil dolorem. Aut consectetur et sunt cupiditate vel similique aut provident.', 998.36, 848.61, NULL, NULL, NULL, NULL, NULL, 'PRD-W9WZXA-252', 3, 'https://picsum.photos/600/600?random=53', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(253, 5, 14, 8, 'Esse officia quo 260', 'esse-officia-quo-260-253', 'A aperiam quod voluptatem accusantium voluptas sunt. Dolore et quidem voluptatem sequi reprehenderit praesentium expedita culpa.', 143.53, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-MB089G-253', 145, 'https://picsum.photos/600/600?random=54', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(254, 1, 3, 9, 'Accusantium magnam 213', 'accusantium-magnam-213-254', 'Similique necessitatibus occaecati voluptas placeat et. Quasi cumque qui rerum. Fuga natus nisi commodi et placeat. Ut officiis et omnis ipsam et. Sint aut inventore perferendis qui tempora.', 206.91, 157.25, NULL, NULL, NULL, NULL, NULL, 'PRD-5APY0B-254', 133, 'https://picsum.photos/600/600?random=55', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45');
INSERT INTO `products` (`id`, `category_id`, `sub_category_id`, `brand_id`, `name`, `slug`, `description`, `price`, `sale_price`, `discount_type`, `discount_value`, `discount_start_date`, `discount_end_date`, `video_link`, `sku`, `quantity`, `image`, `status`, `created_at`, `updated_at`) VALUES
(255, 10, 29, 10, 'Et eius 172', 'et-eius-172-255', 'Mollitia sint tempora praesentium eligendi quo. Omnis accusantium mollitia sint et possimus consequatur. Totam quaerat laboriosam ipsam facilis eius.', 986.71, 749.90, NULL, NULL, NULL, NULL, NULL, 'PRD-G9TLFP-255', 28, 'https://picsum.photos/600/600?random=56', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(256, 5, 14, 4, 'Dolores et sequi 320', 'dolores-et-sequi-320-256', 'Reiciendis aut nulla minus autem ut similique cum odio. Fugiat sed esse dignissimos illum eius est eum.', 551.19, 424.42, NULL, NULL, NULL, NULL, NULL, 'PRD-OH38PO-256', 28, 'https://picsum.photos/600/600?random=57', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(257, 3, 8, 12, 'Ipsum sunt 916', 'ipsum-sunt-916-257', 'Velit vitae ut dolorem error tenetur beatae rerum commodi. Ipsa assumenda rerum impedit excepturi animi. Facere minima animi molestiae et.', 162.18, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-N6B5RE-257', 0, 'https://picsum.photos/600/600?random=58', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(258, 5, 14, 1, 'Eius hic libero 989', 'eius-hic-libero-989-258', 'Esse et quae aperiam quo a illo. Assumenda laboriosam et sint est.', 983.77, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-AYMAP8-258', 74, 'https://picsum.photos/600/600?random=59', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(259, 7, 21, 7, 'Ut saepe vel et 644', 'ut-saepe-vel-et-644-259', 'Dolor ea eligendi adipisci. Ut aut assumenda deleniti hic omnis ipsam quibusdam. Totam qui accusantium quia eaque praesentium quia fuga. Dicta nostrum aut occaecati quos molestias atque sed.', 180.08, 144.06, NULL, NULL, NULL, NULL, NULL, 'PRD-NXKN8E-259', 128, 'https://picsum.photos/600/600?random=60', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(260, 8, 22, 2, 'Vero natus 249', 'vero-natus-249-260', 'Mollitia fugiat minima ad laboriosam vitae. Velit vitae voluptatem eaque modi.', 675.65, 560.79, NULL, NULL, NULL, NULL, NULL, 'PRD-KLHNRK-260', 51, 'https://picsum.photos/600/600?random=61', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(261, 1, 3, 2, 'Est odio 143', 'est-odio-143-261', 'Dolorum nihil omnis id ratione est consequatur. Debitis quisquam voluptates aut aperiam eos laudantium. Libero quisquam illum eos rerum. Laboriosam ea fuga consequatur libero labore amet molestiae.', 151.53, 121.22, NULL, NULL, NULL, NULL, NULL, 'PRD-SPKQEM-261', 40, 'https://picsum.photos/600/600?random=62', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(262, 8, 24, 12, 'Recusandae tempora 428', 'recusandae-tempora-428-262', 'Illo maxime eos omnis. Ut qui itaque ea ducimus sed. Ab exercitationem laboriosam hic dolore veritatis. Error necessitatibus enim numquam ut eveniet sit.', 179.42, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-TPNCSP-262', 97, 'https://picsum.photos/600/600?random=63', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(263, 7, 20, 10, 'Sed beatae aut 304', 'sed-beatae-aut-304-263', 'Velit distinctio minus ut et culpa ipsum. Nobis est magnam aliquid consectetur. Consequuntur deleniti ut laborum fuga ut maiores reprehenderit.', 651.97, 541.14, NULL, NULL, NULL, NULL, NULL, 'PRD-OLMHCF-263', 146, 'https://picsum.photos/600/600?random=64', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(264, 10, 30, 4, 'Sit distinctio a 244', 'sit-distinctio-a-244-264', 'Laboriosam consequatur et autem in. Qui pariatur esse cum voluptatibus aut ad. Assumenda voluptatibus qui velit ipsa id voluptatum similique sapiente. Non quibusdam iusto dolorem eveniet quia. Ipsa quo harum consequatur aut voluptatem. Eos et facere blanditiis pariatur et nihil inventore.', 331.35, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-IPIVBE-264', 55, 'https://picsum.photos/600/600?random=65', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(265, 4, 10, 3, 'Quas tenetur 602', 'quas-tenetur-602-265', 'Consequatur ipsum temporibus dolor quibusdam reiciendis quidem aliquid. Molestiae blanditiis fuga ipsum expedita id tempora reprehenderit. Eos voluptate amet est et laborum.', 148.03, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-RLQWZF-265', 125, 'https://picsum.photos/600/600?random=66', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(266, 6, 18, 11, 'Eum distinctio ullam 913', 'eum-distinctio-ullam-913-266', 'Eveniet cumque dolor voluptatem est facilis mollitia vel rerum. Dolorem animi rerum aut. Praesentium et cumque et non quia repudiandae odit. Odio placeat cumque omnis. Odio et eveniet vel qui nisi iure. Laudantium sunt iure voluptas esse illum ipsum.', 156.70, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-LNUEBD-266', 108, 'https://picsum.photos/600/600?random=67', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(267, 2, 6, 5, 'Quaerat excepturi 245', 'quaerat-excepturi-245-267', 'Qui quidem facere qui assumenda illum sint laboriosam. In error in voluptatem optio aut rerum. Minus fuga aspernatur dolorem et facere et vitae.', 620.31, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-UHLRTX-267', 101, 'https://picsum.photos/600/600?random=68', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(268, 5, 13, 3, 'Incidunt repellendus 111', 'incidunt-repellendus-111-268', 'Ipsam libero suscipit impedit aut. Reprehenderit voluptatem perferendis sit minus consequatur et sit. Impedit aut assumenda molestiae possimus voluptatem praesentium occaecati. Debitis sit maxime vero molestiae excepturi dolorum.', 45.62, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-SG0ECM-268', 16, 'https://picsum.photos/600/600?random=69', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(269, 5, 15, 9, 'Praesentium et et 143', 'praesentium-et-et-143-269', 'Corporis corporis est officia explicabo labore consequuntur. Ea rerum voluptas quis temporibus minima incidunt vitae id. Optio aspernatur labore ipsam asperiores nemo quam. Quia qui est voluptate. Explicabo id adipisci in sed molestias sapiente.', 653.55, 464.02, NULL, NULL, NULL, NULL, NULL, 'PRD-GW0HAF-269', 79, 'https://picsum.photos/600/600?random=70', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(270, 10, 29, 1, 'Eveniet perspiciatis sit 734', 'eveniet-perspiciatis-sit-734-270', 'Impedit eaque et laborum eveniet. Eaque nostrum eaque laudantium minus autem nesciunt molestiae. Nulla enim aspernatur aut esse. Corrupti accusamus quod autem aspernatur rem occaecati.', 177.23, 124.06, NULL, NULL, NULL, NULL, NULL, 'PRD-CU66JS-270', 81, 'https://picsum.photos/600/600?random=71', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(271, 5, 14, 5, 'Necessitatibus aut 628', 'necessitatibus-aut-628-271', 'Similique aut et nihil molestias ducimus. Nesciunt rerum exercitationem placeat aut sed et sit quidem. Facilis occaecati aliquam minima dolores. Sed iste accusamus est.', 744.38, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-VKXAT4-271', 57, 'https://picsum.photos/600/600?random=72', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(272, 2, 6, 11, 'Nam repellat 281', 'nam-repellat-281-272', 'A placeat amet sit omnis. Deserunt architecto eaque nostrum. Quod at iusto eaque repudiandae occaecati. Rerum repellat distinctio minus facere blanditiis repudiandae. Aut qui provident eveniet ut. Vel veritatis dicta tempora et molestias delectus.', 810.97, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-2885UR-272', 60, 'https://picsum.photos/600/600?random=73', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(273, 7, 19, 10, 'Eligendi et et magni 657', 'eligendi-et-et-magni-657-273', 'Eum qui consequatur assumenda voluptatem. Dolorum voluptatem aut et vitae quisquam dolorum et.', 830.34, 581.24, NULL, NULL, NULL, NULL, NULL, 'PRD-B3RDHU-273', 29, 'https://picsum.photos/600/600?random=74', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(274, 3, 7, 7, 'Necessitatibus quia quo ea 901', 'necessitatibus-quia-quo-ea-901-274', 'Facilis ut voluptate ipsum. Aspernatur eum in dolorem maxime ipsa. Consequatur consequatur officiis et in.', 678.05, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-KM9HGE-274', 113, 'https://picsum.photos/600/600?random=75', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(275, 1, 1, 7, 'Necessitatibus qui 425', 'necessitatibus-qui-425-275', 'Non enim tenetur deleniti ratione cupiditate enim aut. Omnis velit corporis itaque molestiae quis. Repellendus explicabo est ullam molestias consequatur nulla molestias molestiae. Repellat aut adipisci quibusdam voluptatem. Voluptas et vel aut omnis minima.', 622.85, 460.91, NULL, NULL, NULL, NULL, NULL, 'PRD-DKIZM9-275', 122, 'https://picsum.photos/600/600?random=76', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(276, 1, 2, 4, 'Molestias et eos ea 390', 'molestias-et-eos-ea-390-276', 'Voluptas qui quas alias. Optio veniam nam eos sint. Minima sapiente saepe et vel. Fuga quo enim reiciendis officiis eaque ex delectus.', 961.10, 720.83, NULL, NULL, NULL, NULL, NULL, 'PRD-FTOLWA-276', 121, 'https://picsum.photos/600/600?random=77', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(277, 9, 26, 5, 'Ducimus deleniti repellendus 555', 'ducimus-deleniti-repellendus-555-277', 'Distinctio dolore ipsam ratione deleniti architecto repellat velit reiciendis. Ab a placeat sit.', 394.93, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-MT7L2Z-277', 18, 'https://picsum.photos/600/600?random=78', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(278, 5, 15, 5, 'Et nulla repellendus voluptatibus 844', 'et-nulla-repellendus-voluptatibus-844-278', 'Et cupiditate a sequi quisquam nihil rerum quo vel. Facilis nihil sint id dicta et. Dicta placeat commodi deserunt hic recusandae. Libero placeat ex eligendi est aperiam soluta nostrum.', 253.19, 232.93, NULL, NULL, NULL, NULL, NULL, 'PRD-0XQYTE-278', 17, 'https://picsum.photos/600/600?random=79', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(279, 8, 23, 11, 'Eaque quis 619', 'eaque-quis-619-279', 'Repudiandae perspiciatis sed et quo. Aut modi quod ea accusantium voluptatem aliquam. Rem minima deleniti facere consequatur eveniet omnis.', 31.59, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-7WCFVV-279', 107, 'https://picsum.photos/600/600?random=80', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(280, 1, 3, 11, 'Ullam sit veniam 507', 'ullam-sit-veniam-507-280', 'Perspiciatis perferendis ab cum id illum. Quia est consequatur voluptatem porro. Nobis enim aliquam et iure et fugit illum. Voluptatum delectus quasi saepe reiciendis corporis dicta.', 102.95, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-RX5I9C-280', 51, 'https://picsum.photos/600/600?random=81', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(281, 1, 1, 6, 'Et qui incidunt nulla 370', 'et-qui-incidunt-nulla-370-281', 'Nemo quae et ducimus velit. Dolor repudiandae aspernatur mollitia itaque aut.', 413.25, 359.53, NULL, NULL, NULL, NULL, NULL, 'PRD-EKNELV-281', 93, 'https://picsum.photos/600/600?random=82', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(282, 5, 14, 2, 'Id sint quibusdam perferendis 822', 'id-sint-quibusdam-perferendis-822-282', 'Qui et voluptatibus omnis. Veritatis sed quia rerum eveniet placeat est quo. Eos debitis rerum consequatur.', 476.68, 357.51, NULL, NULL, NULL, NULL, NULL, 'PRD-TJZIAC-282', 51, 'https://picsum.photos/600/600?random=83', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(283, 8, 24, 11, 'Fuga repellat ab 154', 'fuga-repellat-ab-154-283', 'Perferendis molestiae sequi quia fuga corporis sunt eveniet. Occaecati accusamus aut qui ipsa ab ullam. Temporibus et consequatur qui enim placeat molestiae.', 95.21, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ZRAHCC-283', 95, 'https://picsum.photos/600/600?random=84', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(284, 5, 13, 7, 'Velit voluptatem aut 165', 'velit-voluptatem-aut-165-284', 'Enim dignissimos doloremque sit ea. Dicta quisquam doloribus sit magni earum. Laudantium magni accusamus eos tenetur molestias molestiae aut dolor. Nisi maxime praesentium magnam maxime maiores maiores.', 833.52, 683.49, NULL, NULL, NULL, NULL, NULL, 'PRD-FPXS0L-284', 111, 'https://picsum.photos/600/600?random=85', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(285, 7, 21, 6, 'Dolores natus doloremque 174', 'dolores-natus-doloremque-174-285', 'Voluptatibus voluptas neque suscipit consequuntur voluptates in. Et totam nisi corrupti qui et adipisci ipsum. Est et dolores repellendus nostrum esse. Nisi pariatur debitis quia.', 89.84, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-HM7DWT-285', 146, 'https://picsum.photos/600/600?random=86', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(286, 3, 7, 9, 'Ut quod aspernatur 952', 'ut-quod-aspernatur-952-286', 'Odio laboriosam suscipit quos ut. Molestias facere dolor veritatis porro ipsum porro corporis. Quo nihil voluptate nam blanditiis odio sit. Dolorem eaque quia fuga.', 289.57, 249.03, NULL, NULL, NULL, NULL, NULL, 'PRD-GVQ6NQ-286', 53, 'https://picsum.photos/600/600?random=87', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(287, 6, 18, 8, 'Culpa molestiae eligendi 721', 'culpa-molestiae-eligendi-721-287', 'Sapiente aliquam tempore commodi rerum. Modi in dolor aut ut sed inventore tenetur. Non dolores eos consequatur doloremque aut iusto.', 157.78, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-PSZGUV-287', 69, 'https://picsum.photos/600/600?random=88', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(288, 3, 8, 2, 'Error sed 715', 'error-sed-715-288', 'Non perferendis itaque sapiente voluptatem consequatur quam ratione maiores. Laudantium repudiandae ullam dolores quos unde inventore quasi. Laboriosam deserunt ut sint quas.', 529.83, 386.78, NULL, NULL, NULL, NULL, NULL, 'PRD-C3UUQE-288', 58, 'https://picsum.photos/600/600?random=89', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(289, 4, 12, 6, 'Minima et 949', 'minima-et-949-289', 'Sunt doloremque et accusamus doloribus natus. Soluta dolorem consequatur velit ut qui aliquid. Corrupti sequi ad et quibusdam aut et ducimus.', 823.05, 625.52, NULL, NULL, NULL, NULL, NULL, 'PRD-OJR0FI-289', 122, 'https://picsum.photos/600/600?random=90', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(290, 7, 20, 6, 'Rem asperiores voluptatem 784', 'rem-asperiores-voluptatem-784-290', 'In rerum aspernatur perspiciatis quis sit. Sed tempore quisquam aut quis commodi ea.', 912.01, 784.33, NULL, NULL, NULL, NULL, NULL, 'PRD-YHTHL7-290', 10, 'https://picsum.photos/600/600?random=91', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(291, 7, 19, 11, 'Asperiores eaque nihil 969', 'asperiores-eaque-nihil-969-291', 'Quia ipsa asperiores praesentium et vel ut. Sint in non debitis dicta libero.', 29.97, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ICJ2B1-291', 124, 'https://picsum.photos/600/600?random=92', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(292, 3, 7, 6, 'Ut omnis esse aut 757', 'ut-omnis-esse-aut-757-292', 'Voluptas non est dolorum provident. Alias ipsum sit velit. Et voluptatem error vel praesentium doloremque est.', 542.62, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-CF12RI-292', 16, 'https://picsum.photos/600/600?random=93', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(293, 10, 29, 4, 'Adipisci dicta 713', 'adipisci-dicta-713-293', 'Voluptatem non ipsa laboriosam voluptatibus ratione. Tenetur consequatur in hic nulla.', 462.17, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-UJ4NLB-293', 131, 'https://picsum.photos/600/600?random=94', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(294, 10, 28, 6, 'Ea repellendus est 927', 'ea-repellendus-est-927-294', 'Libero est officia deserunt dolorem. Dolores quia sint similique quo molestiae. Accusamus quia dolores sequi voluptate impedit vel blanditiis.', 120.25, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-HUJHDK-294', 46, 'https://picsum.photos/600/600?random=95', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(295, 6, 18, 5, 'Quaerat facere 365', 'quaerat-facere-365-295', 'Quo recusandae enim voluptates aliquam dicta labore in suscipit. Voluptatem sed tempora tempore suscipit fuga. Reprehenderit optio tempore exercitationem nemo inventore reprehenderit magni.', 403.77, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-SZ4CRA-295', 21, 'https://picsum.photos/600/600?random=96', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(296, 5, 15, 4, 'Voluptatem dolorum 597', 'voluptatem-dolorum-597-296', 'Est atque aliquam non repellat vero. Doloremque ut numquam sit. Laborum vero ut quo incidunt. Ab labore officiis architecto rerum ipsum velit.', 775.47, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-XB1EWN-296', 9, 'https://picsum.photos/600/600?random=97', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(297, 8, 22, 8, 'Totam molestiae dolorem qui 769', 'totam-molestiae-dolorem-qui-769-297', 'Tempora quia vero voluptas vero aliquid. Repudiandae et repellat aliquam rem. Aut animi et voluptatem aut minus reiciendis mollitia. Eos omnis vero quo quis explicabo odio reprehenderit.', 48.33, 36.25, NULL, NULL, NULL, NULL, NULL, 'PRD-XJD36Z-297', 41, 'https://picsum.photos/600/600?random=98', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(298, 8, 23, 10, 'Omnis ullam esse 199', 'omnis-ullam-esse-199-298', 'Et ea ullam quia voluptatem et dolores quae. Veritatis fugit iste libero ratione eos in. Modi ad voluptates voluptatem aut maxime. Et eos perspiciatis nihil quidem aut autem aut voluptatibus. Voluptatem nobis dolore rem sit recusandae vitae quos qui.', 445.40, 369.68, NULL, NULL, NULL, NULL, NULL, 'PRD-VO0KAG-298', 92, 'https://picsum.photos/600/600?random=99', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(299, 8, 24, 1, 'Eum est earum quia 606', 'eum-est-earum-quia-606-299', 'Nihil nesciunt voluptatum voluptatem id velit repellendus voluptates dolorum. Voluptatem quo hic aut nesciunt vitae. Quia esse veritatis neque explicabo neque. Fugit eligendi inventore mollitia necessitatibus explicabo.', 972.88, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-IKQDWA-299', 1, 'https://picsum.photos/600/600?random=100', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(300, 10, 29, 8, 'Quaerat cumque optio 704', 'quaerat-cumque-optio-704-300', 'Quod velit aperiam officiis qui modi iure. Ea assumenda labore ut aut consequatur. Tempora quam iusto sed in dolores et.', 976.51, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-EBVJZB-300', 87, 'https://picsum.photos/600/600?random=1', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(301, 2, 4, 3, 'Ratione similique cum 983', 'ratione-similique-cum-983-301', 'Earum sit laboriosam aliquid ut provident recusandae. Qui possimus nihil atque velit eligendi explicabo ut. Rem omnis consequuntur ipsa eius quod. Laudantium fuga maxime et rerum corporis. Deserunt aut quia ea commodi veniam perferendis ipsa.', 566.26, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-IKN0BK-301', 64, 'https://picsum.photos/600/600?random=2', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(302, 4, 11, 7, 'Voluptatum laudantium 875', 'voluptatum-laudantium-875-302', 'Occaecati consectetur aspernatur qui nemo eaque. Incidunt recusandae similique quam aut aliquid dolorem et. Non qui laborum sit natus nemo provident autem. Consequuntur neque facere consequatur sed qui.', 42.98, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-XSZGMA-302', 75, 'https://picsum.photos/600/600?random=3', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(303, 6, 18, 6, 'Dolorem eveniet quas 719', 'dolorem-eveniet-quas-719-303', 'Similique sint sequi vero labore culpa exercitationem. Laborum repudiandae molestiae consequatur temporibus quisquam consectetur voluptatem tenetur.', 260.81, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ZIUHYP-303', 71, 'https://picsum.photos/600/600?random=4', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(304, 8, 24, 3, 'Voluptatem et 361', 'voluptatem-et-361-304', 'Omnis quis ab iure qui dolor. A veniam quia autem velit porro rerum officia aliquam. Totam cupiditate ut rerum. Autem quod et eos laborum. Ex error quia eaque optio alias dolorum.', 441.32, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-IY8HJ6-304', 11, 'https://picsum.photos/600/600?random=5', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(305, 6, 16, 11, 'Voluptatem sapiente aut accusamus 981', 'voluptatem-sapiente-aut-accusamus-981-305', 'Dolore qui sed hic nemo. Nostrum ut ipsum qui ullam consectetur sapiente est distinctio.', 640.03, 473.62, NULL, NULL, NULL, NULL, NULL, 'PRD-XGAKQI-305', 150, 'https://picsum.photos/600/600?random=6', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(306, 6, 16, 1, 'Fugit non 454', 'fugit-non-454-306', 'Voluptatem facilis id fugit voluptas odit. Occaecati soluta et id sunt sed. Dicta sunt molestiae non.', 691.20, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-T2EEKY-306', 119, 'https://picsum.photos/600/600?random=7', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(307, 7, 21, 7, 'Ea maxime perferendis velit 542', 'ea-maxime-perferendis-velit-542-307', 'Animi voluptatem odio sapiente dolorem sit explicabo impedit consequuntur. Quaerat est qui et sint. Ut aperiam accusamus dolores quia corrupti.', 45.40, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-MPIKHJ-307', 54, 'https://picsum.photos/600/600?random=8', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(308, 2, 5, 3, 'Qui officiis numquam rem 542', 'qui-officiis-numquam-rem-542-308', 'Earum laborum voluptate minima ullam fugit dolorem. Quis autem in quia. Voluptatum et omnis sit magnam. Et quae qui amet eveniet. Velit et non est et omnis numquam. Aperiam corporis id repellat nam atque maiores dignissimos quibusdam.', 787.71, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-GMC50R-308', 37, 'https://picsum.photos/600/600?random=9', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(309, 2, 4, 2, 'Harum eveniet 865', 'harum-eveniet-865-309', 'Distinctio voluptas molestiae quidem. Molestiae tempora voluptatem rerum dicta. Expedita et necessitatibus quam reiciendis voluptas aliquid illum.', 489.29, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-MQL77I-309', 114, 'https://picsum.photos/600/600?random=10', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(310, 3, 7, 12, 'Provident aliquam 167', 'provident-aliquam-167-310', 'Nihil voluptatum ad vel ut. Doloribus debitis nostrum possimus commodi qui accusamus. Accusantium voluptatum molestiae dolor aut autem ex doloremque. Autem sit nesciunt totam corrupti qui nesciunt. Sint debitis delectus rerum illo qui consequatur blanditiis.', 723.68, 615.13, NULL, NULL, NULL, NULL, NULL, 'PRD-HD6CMI-310', 98, 'https://picsum.photos/600/600?random=11', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(311, 3, 9, 10, 'Sint dolores ad 891', 'sint-dolores-ad-891-311', 'Eos consequuntur aut eaque alias. Et consequatur corporis eos et ex. Explicabo est in necessitatibus ab cumque dicta quaerat.', 416.15, 307.95, NULL, NULL, NULL, NULL, NULL, 'PRD-XM9I0W-311', 41, 'https://picsum.photos/600/600?random=12', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(312, 5, 15, 2, 'Vero aperiam et 333', 'vero-aperiam-et-333-312', 'Dolorem veritatis eum qui laborum in molestias. Labore eum sed nesciunt voluptatem. Quae odio unde non omnis quisquam inventore tempora.', 250.43, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-KQWWSA-312', 5, 'https://picsum.photos/600/600?random=13', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(313, 9, 26, 1, 'Odit perferendis sapiente et 881', 'odit-perferendis-sapiente-et-881-313', 'Amet harum nobis ut vitae pariatur voluptates voluptatem. Perferendis neque consequatur et et adipisci est. Quasi dolor voluptates corporis ullam reiciendis dolore. Molestiae voluptates ut mollitia dolorem magni minus.', 127.58, 110.99, NULL, NULL, NULL, NULL, NULL, 'PRD-R0DRP8-313', 113, 'https://picsum.photos/600/600?random=14', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(314, 2, 4, 2, 'Facere alias 625', 'facere-alias-625-314', 'Sapiente laborum voluptatibus placeat consequuntur odit itaque eos. Tempore rerum molestias vel assumenda earum rerum dolorum. Velit reprehenderit recusandae voluptatem. Sunt doloremque mollitia aut voluptas qui.', 521.53, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-XOKHNG-314', 124, 'https://picsum.photos/600/600?random=15', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(315, 3, 7, 7, 'Alias eos 573', 'alias-eos-573-315', 'Alias nemo eum temporibus officia cupiditate. Est et velit officiis assumenda et autem neque. Sit voluptatibus laudantium facere voluptatem est perspiciatis.', 739.12, 517.38, NULL, NULL, NULL, NULL, NULL, 'PRD-SGTO56-315', 5, 'https://picsum.photos/600/600?random=16', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(316, 8, 24, 12, 'Sit vel 381', 'sit-vel-381-316', 'Non hic voluptates est aperiam odio aut a. Non autem autem molestias libero accusantium illo. Et enim minima laudantium delectus. Occaecati ullam et quod repudiandae nemo.', 400.59, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-6ULW7M-316', 140, 'https://picsum.photos/600/600?random=17', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(317, 6, 16, 7, 'Et recusandae aspernatur 726', 'et-recusandae-aspernatur-726-317', 'Itaque consequatur consequatur amet iste sequi voluptas fuga et. Rerum illo ipsa reprehenderit eum deserunt quia.', 690.95, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-H5JPDW-317', 31, 'https://picsum.photos/600/600?random=18', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(318, 6, 17, 2, 'Maxime doloribus repellendus modi 670', 'maxime-doloribus-repellendus-modi-670-318', 'Suscipit aut commodi quae architecto. Doloribus quia esse ut facere. Est veniam qui eum aut. Eum esse sed nobis non laboriosam magni ut. Voluptatum consequatur saepe dolores sit fuga necessitatibus omnis.', 504.26, 373.15, NULL, NULL, NULL, NULL, NULL, 'PRD-UXP7PT-318', 20, 'https://picsum.photos/600/600?random=19', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(319, 6, 16, 9, 'Fuga est magni 901', 'fuga-est-magni-901-319', 'Reprehenderit voluptatum nemo fuga non natus tempore. Non tenetur et adipisci. Qui in aut sed fuga molestias repellendus. Corporis aut non voluptatem magni non.', 967.71, 677.40, NULL, NULL, NULL, NULL, NULL, 'PRD-UPFEI7-319', 124, 'https://picsum.photos/600/600?random=20', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(320, 6, 16, 12, 'Esse sed 719', 'esse-sed-719-320', 'Nulla et ipsam molestiae reprehenderit sit est. Mollitia ipsum placeat et quae consequuntur. Est possimus sint ab nobis dolor voluptates voluptatem quidem.', 147.55, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-0MDNM8-320', 92, 'https://picsum.photos/600/600?random=21', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(321, 4, 10, 11, 'Suscipit fugit enim et 943', 'suscipit-fugit-enim-et-943-321', 'Dolore quis est asperiores facilis. Nemo consequuntur similique non. Quo quia molestiae totam rerum. Est voluptatem et distinctio iste et.', 207.22, 174.06, NULL, NULL, NULL, NULL, NULL, 'PRD-PLM2UC-321', 100, 'https://picsum.photos/600/600?random=22', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(322, 5, 14, 7, 'Quia autem sequi 887', 'quia-autem-sequi-887-322', 'Dolor quo rem animi repudiandae temporibus nihil magnam soluta. Dolore modi sapiente neque. Aut omnis expedita qui aut quidem a. Est veritatis et consequuntur ex.', 83.02, 59.77, NULL, NULL, NULL, NULL, NULL, 'PRD-LSWMTQ-322', 139, 'https://picsum.photos/600/600?random=23', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(323, 2, 6, 12, 'Aliquam inventore suscipit ratione 512', 'aliquam-inventore-suscipit-ratione-512-323', 'Voluptas totam quidem in illo. Reiciendis sit eum rerum quaerat. Ea ipsum corporis enim aut aut eum. Cumque quo rerum laudantium voluptas.', 127.39, 107.01, NULL, NULL, NULL, NULL, NULL, 'PRD-NZMY1H-323', 111, 'https://picsum.photos/600/600?random=24', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(324, 4, 10, 2, 'In natus aut 720', 'in-natus-aut-720-324', 'Labore sit quos asperiores dicta. Ut esse voluptas pariatur cumque enim et. Magni ducimus ipsa illum harum voluptatem.', 78.29, 57.15, NULL, NULL, NULL, NULL, NULL, 'PRD-UOU2Y0-324', 129, 'https://picsum.photos/600/600?random=25', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(325, 2, 6, 8, 'Id eveniet architecto 214', 'id-eveniet-architecto-214-325', 'Et neque blanditiis vitae veniam autem consequatur et. Error nostrum rerum fugit animi minus omnis.', 722.50, 671.93, NULL, NULL, NULL, NULL, NULL, 'PRD-Y0KXTW-325', 37, 'https://picsum.photos/600/600?random=26', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(326, 4, 11, 5, 'Ipsa temporibus 757', 'ipsa-temporibus-757-326', 'Atque incidunt illum ex molestias excepturi et. Dolorem culpa aut ratione id rerum et nihil. Rerum voluptate facere quaerat aliquid quas veniam veniam.', 552.51, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-3RTNKK-326', 117, 'https://picsum.photos/600/600?random=27', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(327, 3, 9, 11, 'Saepe quis nemo 809', 'saepe-quis-nemo-809-327', 'Laboriosam odio amet illum laborum nulla aut quia. Molestias et vero in temporibus quo architecto.', 981.04, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-UFM9WL-327', 46, 'https://picsum.photos/600/600?random=28', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(328, 4, 12, 7, 'Est amet soluta ducimus 818', 'est-amet-soluta-ducimus-818-328', 'Iusto molestiae non fugiat eos et. Ipsum natus vero repellendus sequi vero et voluptas.', 733.40, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-XTNKJE-328', 52, 'https://picsum.photos/600/600?random=29', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(329, 2, 4, 7, 'Earum totam et officia 820', 'earum-totam-et-officia-820-329', 'Quo consequatur et fuga. Esse debitis suscipit maxime mollitia eius ratione aliquam quis. Assumenda voluptatum omnis assumenda iste consequatur cumque ut. Cumque omnis facilis quia voluptates.', 981.81, 814.90, NULL, NULL, NULL, NULL, NULL, 'PRD-BV9T8S-329', 67, 'https://picsum.photos/600/600?random=30', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(330, 8, 24, 7, 'Aspernatur vitae 230', 'aspernatur-vitae-230-330', 'Rerum exercitationem consectetur pariatur recusandae est commodi ipsa. Sed aut omnis rem hic et. Tenetur nesciunt accusamus quam deleniti eveniet vel. Est et et cumque sit impedit recusandae expedita rerum. Sed optio totam reiciendis quaerat.', 988.38, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-XOB8N8-330', 65, 'https://picsum.photos/600/600?random=31', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(331, 4, 10, 4, 'Sit officiis fugiat eligendi 521', 'sit-officiis-fugiat-eligendi-521-331', 'Delectus porro sed qui consequuntur. Dicta quaerat deserunt blanditiis quod sunt. Et qui repudiandae consequatur qui.', 244.37, 210.16, NULL, NULL, NULL, NULL, NULL, 'PRD-LQ8ZBF-331', 92, 'https://picsum.photos/600/600?random=32', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(332, 4, 12, 2, 'Cumque quia rerum deserunt 547', 'cumque-quia-rerum-deserunt-547-332', 'Enim eius sit molestiae ut rem magni perferendis. Mollitia magnam dolorem aliquid. Accusantium nisi doloribus numquam.', 399.43, 331.53, NULL, NULL, NULL, NULL, NULL, 'PRD-WEVKCS-332', 88, 'https://picsum.photos/600/600?random=33', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(333, 8, 22, 2, 'Velit aliquam corrupti 534', 'velit-aliquam-corrupti-534-333', 'Illo sed laudantium eos consequatur corporis asperiores facilis placeat. Deleniti amet quae dolor qui beatae impedit.', 454.43, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-J1PDCX-333', 117, 'https://picsum.photos/600/600?random=34', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(334, 7, 20, 7, 'Omnis nisi quia minus 108', 'omnis-nisi-quia-minus-108-334', 'Error animi dolor rerum nesciunt quia. Voluptate consequatur reprehenderit aperiam unde. Iusto necessitatibus molestiae et dolor fugit ut est.', 722.13, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-TYLIQK-334', 107, 'https://picsum.photos/600/600?random=35', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(335, 5, 15, 4, 'Debitis similique 865', 'debitis-similique-865-335', 'Est temporibus consectetur omnis omnis veritatis quia. Non mollitia magnam reiciendis reiciendis aut perspiciatis. Beatae incidunt cumque ipsa vel voluptatibus earum eum autem.', 751.91, 699.28, NULL, NULL, NULL, NULL, NULL, 'PRD-H0Z0TE-335', 77, 'https://picsum.photos/600/600?random=36', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(336, 8, 23, 11, 'Quaerat nulla et 720', 'quaerat-nulla-et-720-336', 'Reiciendis ab aliquid laudantium in quod maxime voluptas officiis. Repudiandae qui occaecati ut tempora laudantium.', 71.76, 52.38, NULL, NULL, NULL, NULL, NULL, 'PRD-61GRYO-336', 28, 'https://picsum.photos/600/600?random=37', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(337, 6, 17, 8, 'Ea neque 542', 'ea-neque-542-337', 'Aliquid sint quia earum et quia. Suscipit repudiandae quam sint quos illo. Possimus maiores explicabo dignissimos repudiandae. Temporibus ducimus iste laudantium dolorem voluptatem minima aperiam. Corporis rerum molestiae architecto.', 217.59, 152.31, NULL, NULL, NULL, NULL, NULL, 'PRD-J8VDG4-337', 115, 'https://picsum.photos/600/600?random=38', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(338, 2, 5, 12, 'Autem ut rerum 420', 'autem-ut-rerum-420-338', 'Consequuntur totam ut eum aut voluptatibus. Aut tempore magni debitis omnis.', 745.99, 671.39, NULL, NULL, NULL, NULL, NULL, 'PRD-TTNCML-338', 53, 'https://picsum.photos/600/600?random=39', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(339, 6, 17, 11, 'Est fuga nostrum omnis 726', 'est-fuga-nostrum-omnis-726-339', 'Sint commodi praesentium ipsum voluptas inventore. Possimus rerum voluptas et non earum.', 769.93, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-IGU0TV-339', 143, 'https://picsum.photos/600/600?random=40', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(340, 6, 17, 7, 'Eaque ipsam 985', 'eaque-ipsam-985-340', 'Fugiat voluptates sunt eos nam voluptatem. Earum asperiores nesciunt sit iste voluptas vel illo ex. Cumque quia sit tempora assumenda animi quia. Beatae consequatur odit doloribus velit unde beatae in.', 643.62, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-F4I8ZC-340', 137, 'https://picsum.photos/600/600?random=41', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(341, 6, 16, 9, 'Ex aliquid quia voluptas 140', 'ex-aliquid-quia-voluptas-140-341', 'Accusamus possimus qui debitis culpa vel est. Velit rem aut soluta eum voluptatem omnis ut.', 428.11, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-TIPRKL-341', 145, 'https://picsum.photos/600/600?random=42', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(342, 9, 25, 6, 'Totam unde molestias 989', 'totam-unde-molestias-989-342', 'Sed veritatis in accusamus vel. Sit quia eum quam. Enim et consequuntur odit enim voluptatum illo.', 669.81, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-0BHAL6-342', 32, 'https://picsum.photos/600/600?random=43', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(343, 1, 2, 5, 'Nemo alias distinctio 186', 'nemo-alias-distinctio-186-343', 'Magnam exercitationem dolorum nisi velit perferendis inventore excepturi. Perferendis harum ducimus ut aperiam commodi in id.', 543.61, 483.81, NULL, NULL, NULL, NULL, NULL, 'PRD-WWKIIN-343', 1, 'https://picsum.photos/600/600?random=44', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(344, 10, 28, 10, 'Nulla quod 503', 'nulla-quod-503-344', 'Et quo explicabo quod perspiciatis. Rerum consequatur qui accusantium sunt. Possimus nisi sint quae quia laborum tempore. Voluptatibus atque fugiat corrupti. Modi in omnis et laborum quasi.', 228.86, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-H3KQZK-344', 11, 'https://picsum.photos/600/600?random=45', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(345, 8, 22, 1, 'Nobis totam error 164', 'nobis-totam-error-164-345', 'Sit rem quibusdam aspernatur vitae. Ullam nihil iusto et ut voluptatem deserunt. Ut possimus in saepe fuga dolor quisquam dignissimos. Velit aspernatur rerum voluptas dolorum tenetur.', 568.44, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-WHNKQW-345', 18, 'https://picsum.photos/600/600?random=46', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(346, 7, 19, 6, 'Provident at 214', 'provident-at-214-346', 'Velit voluptatem ab sit explicabo. Aut quos sed assumenda dolorem eos saepe cum. Mollitia voluptate necessitatibus ut harum.', 169.05, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-SD5XRI-346', 102, 'https://picsum.photos/600/600?random=47', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(347, 7, 20, 9, 'Fugit qui quaerat 454', 'fugit-qui-quaerat-454-347', 'Quasi quis consectetur ea et. Eius est ipsa et saepe dicta. Porro quibusdam perspiciatis dolores doloribus facere. Enim reprehenderit culpa minus quas est aut corrupti.', 597.37, 483.87, NULL, NULL, NULL, NULL, NULL, 'PRD-MHQEDX-347', 61, 'https://picsum.photos/600/600?random=48', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(348, 2, 6, 12, 'Facilis incidunt iure 716', 'facilis-incidunt-iure-716-348', 'Praesentium facilis ipsum est consequatur velit rem. Est sapiente ipsum at rerum adipisci suscipit quia. Voluptatem qui hic vero iste dicta et laudantium.', 700.30, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-GGQGYB-348', 94, 'https://picsum.photos/600/600?random=49', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(349, 10, 29, 12, 'Dolorem ipsa 362', 'dolorem-ipsa-362-349', 'Sit voluptas ducimus sit aut. Sed et aspernatur suscipit soluta est.', 414.57, 393.84, NULL, NULL, NULL, NULL, NULL, 'PRD-WSXUNS-349', 132, 'https://picsum.photos/600/600?random=50', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(350, 5, 14, 1, 'Quia quia est 508', 'quia-quia-est-508-350', 'Dolor aut rem ullam minus voluptatem blanditiis corrupti. Libero quis quis omnis totam ratione aut rerum. Explicabo illo eveniet perferendis eius omnis sed. Reiciendis non et cupiditate. Iste quo eligendi consectetur et.', 549.89, 434.41, NULL, NULL, NULL, NULL, NULL, 'PRD-WC7VRX-350', 14, 'https://picsum.photos/600/600?random=51', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(351, 7, 20, 12, 'Adipisci optio nesciunt 821', 'adipisci-optio-nesciunt-821-351', 'Expedita architecto tempora fugiat. Minus dolorem et mollitia aperiam eos iure. Rerum est nihil animi corporis ipsam et quia.', 13.97, 13.27, NULL, NULL, NULL, NULL, NULL, 'PRD-5X9YQG-351', 85, 'https://picsum.photos/600/600?random=52', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(352, 4, 10, 1, 'Quia excepturi est 113', 'quia-excepturi-est-113-352', 'Et laborum iure dolorum ut dignissimos magnam. Iure qui nisi facere repellendus. Fugiat non dolorum mollitia eveniet.', 706.50, 508.68, NULL, NULL, NULL, NULL, NULL, 'PRD-XDILZP-352', 52, 'https://picsum.photos/600/600?random=53', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(353, 4, 10, 8, 'Inventore maiores quaerat itaque 954', 'inventore-maiores-quaerat-itaque-954-353', 'Ut hic cupiditate velit et et culpa. At molestias aliquam quisquam non dicta tempore sint.', 16.68, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-LDP28J-353', 12, 'https://picsum.photos/600/600?random=54', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(354, 9, 25, 8, 'Alias eius 530', 'alias-eius-530-354', 'Expedita in aliquid voluptatem repellendus dicta voluptatem ea molestias. Tempora distinctio possimus sequi et pariatur. Pariatur at officia eum non quasi veritatis officiis. Amet autem iste maxime dolor. Ex cumque aut alias vitae.', 298.45, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-JBRCYM-354', 1, 'https://picsum.photos/600/600?random=55', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(355, 2, 5, 1, 'Ad velit laudantium 349', 'ad-velit-laudantium-349-355', 'Voluptatum quos similique ex fugiat quam modi voluptas ipsa. Dicta vitae nostrum at maxime. Rerum doloribus eligendi quo pariatur consequuntur. In suscipit quaerat ipsam voluptates sit. Ad eius voluptatem nisi explicabo accusamus distinctio eveniet.', 641.99, 520.01, NULL, NULL, NULL, NULL, NULL, 'PRD-WEQJWM-355', 25, 'https://picsum.photos/600/600?random=56', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(356, 2, 6, 7, 'Et et veritatis 392', 'et-et-veritatis-392-356', 'Quis sit eum ea asperiores non iure. Et odio aut fuga laborum ea. Enim et rerum sed ut eum.', 465.52, 405.00, NULL, NULL, NULL, NULL, NULL, 'PRD-ZY7CIR-356', 71, 'https://picsum.photos/600/600?random=57', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(357, 5, 13, 7, 'Quis eos itaque 379', 'quis-eos-itaque-379-357', 'Vel enim enim facere. Libero aut ea sed non. Sunt omnis ducimus id id. Totam id ut tempore ut blanditiis.', 927.92, 779.45, NULL, NULL, NULL, NULL, NULL, 'PRD-Z55UUE-357', 132, 'https://picsum.photos/600/600?random=58', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(358, 1, 3, 10, 'Quidem aliquid error non 932', 'quidem-aliquid-error-non-932-358', 'Dignissimos praesentium officiis consectetur repellendus. Impedit blanditiis quo sint provident natus possimus. Quae et nostrum eveniet in rerum.', 863.39, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-PMC0ZR-358', 21, 'https://picsum.photos/600/600?random=59', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(359, 10, 28, 7, 'Dicta iste ex 971', 'dicta-iste-ex-971-359', 'Accusantium aut quo quia dignissimos. Quod at officiis perferendis magnam magni rerum deserunt quisquam. Sequi fugiat ratione odio ipsa vero.', 447.20, 384.59, NULL, NULL, NULL, NULL, NULL, 'PRD-PFNIFD-359', 33, 'https://picsum.photos/600/600?random=60', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(360, 2, 5, 11, 'Voluptatum velit ea 891', 'voluptatum-velit-ea-891-360', 'Aperiam qui ut ut et aut blanditiis et magnam. Enim dignissimos voluptas eaque dolore. In ab veniam quia consequuntur voluptatem cumque ex nam.', 390.72, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-M1HS4Q-360', 3, 'https://picsum.photos/600/600?random=61', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(361, 8, 23, 3, 'Molestias aut deleniti mollitia 407', 'molestias-aut-deleniti-mollitia-407-361', 'Maiores sit voluptates sapiente quidem eum autem dicta. Perferendis aut perspiciatis deserunt nesciunt. Reiciendis dolores adipisci tempora facilis. Optio qui aut sed commodi accusamus quia.', 410.14, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-W7SZEN-361', 100, 'https://picsum.photos/600/600?random=62', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(362, 7, 21, 3, 'Aut eaque ullam 832', 'aut-eaque-ullam-832-362', 'Repellendus omnis praesentium voluptatem consectetur eligendi quisquam. Voluptatem voluptatum ad deserunt vitae et beatae. Reprehenderit dolores aliquid quibusdam. Animi incidunt velit aspernatur et ea omnis cum.', 36.50, 28.11, NULL, NULL, NULL, NULL, NULL, 'PRD-DDEZIS-362', 36, 'https://picsum.photos/600/600?random=63', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(363, 2, 6, 7, 'Porro repudiandae provident 919', 'porro-repudiandae-provident-919-363', 'Ipsum ipsa et accusantium qui voluptatem. Qui aut dolorem ea consequatur vero porro. Non in libero aut dolorem. Aspernatur perferendis sed asperiores cupiditate placeat ducimus corrupti ab.', 182.92, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-V0H6FK-363', 115, 'https://picsum.photos/600/600?random=64', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(364, 1, 3, 5, 'Unde officiis 869', 'unde-officiis-869-364', 'Nisi quia qui autem sed. Eligendi saepe doloremque inventore voluptatum dolor voluptatem doloribus. Modi saepe totam vero quas qui.', 81.32, 66.68, NULL, NULL, NULL, NULL, NULL, 'PRD-4DAP8L-364', 7, 'https://picsum.photos/600/600?random=65', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(365, 5, 15, 10, 'Voluptas sit 559', 'voluptas-sit-559-365', 'Qui beatae ipsa magnam praesentium. Qui saepe eius consectetur voluptates est quis dolor.', 681.88, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-R4GCQK-365', 41, 'https://picsum.photos/600/600?random=66', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(366, 10, 29, 5, 'In harum veniam 884', 'in-harum-veniam-884-366', 'Facilis eos sunt sed distinctio cupiditate sit omnis iure. Exercitationem sed aspernatur laborum eum corrupti. Ut non est dolor hic voluptatem et voluptates. Culpa velit sit reprehenderit quia ratione.', 385.11, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-DXSANJ-366', 16, 'https://picsum.photos/600/600?random=67', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(367, 6, 17, 12, 'Expedita iusto quia 677', 'expedita-iusto-quia-677-367', 'Velit laborum quia ullam itaque aut consequatur et. Sed perspiciatis consequuntur asperiores accusantium et nam. Voluptatem qui dolores impedit quisquam voluptas et quibusdam reprehenderit.', 655.87, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-CITJYU-367', 12, 'https://picsum.photos/600/600?random=68', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(368, 2, 4, 6, 'Qui amet repellat 717', 'qui-amet-repellat-717-368', 'Enim temporibus facere doloremque quo libero voluptas. Quia qui et nisi ut. Molestias laborum saepe qui in ipsum ea. Dolor sed quam nostrum porro nisi facere. Et architecto commodi voluptatem rerum et sed.', 926.96, 787.92, NULL, NULL, NULL, NULL, NULL, 'PRD-UULAYM-368', 78, 'https://picsum.photos/600/600?random=69', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(369, 4, 11, 8, 'Libero sit 384', 'libero-sit-384-369', 'Repudiandae aut delectus iusto. Ut eveniet repellendus excepturi in necessitatibus voluptates. Minus aut fuga quam et aliquam vero dolores tenetur.', 862.45, 664.09, NULL, NULL, NULL, NULL, NULL, 'PRD-HI3HIU-369', 11, 'https://picsum.photos/600/600?random=70', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(370, 6, 17, 11, 'Ut id et placeat 625', 'ut-id-et-placeat-625-370', 'Non et ut asperiores consectetur voluptatem. Atque quia sit sunt facere aut quia. Consequatur deserunt voluptatem harum in non.', 478.40, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-HHVNZW-370', 98, 'https://picsum.photos/600/600?random=71', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(371, 10, 29, 10, 'Voluptatem illo nulla et 584', 'voluptatem-illo-nulla-et-584-371', 'Exercitationem eaque maiores blanditiis porro incidunt assumenda asperiores. Recusandae ad ut debitis totam repellendus commodi et. Libero deserunt ducimus porro voluptas qui corrupti. Voluptatem ipsum ab nobis sed nisi.', 355.71, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-WYWT0I-371', 51, 'https://picsum.photos/600/600?random=72', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(372, 10, 29, 12, 'Ut rerum nemo quia 346', 'ut-rerum-nemo-quia-346-372', 'Cum dignissimos voluptas soluta ut et cumque animi. Itaque quibusdam impedit commodi praesentium ex consequatur omnis. Animi veniam rem labore voluptatibus. Placeat repellat non porro officia ut consectetur. Debitis sit laborum dolorem sequi quia.', 155.99, 120.11, NULL, NULL, NULL, NULL, NULL, 'PRD-QEV9GM-372', 62, 'https://picsum.photos/600/600?random=73', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(373, 3, 8, 7, 'Praesentium nostrum suscipit 859', 'praesentium-nostrum-suscipit-859-373', 'Exercitationem perferendis possimus aut et qui. Rerum dolorum dolores ut. Ullam eos repudiandae accusamus eum.', 371.73, 327.12, NULL, NULL, NULL, NULL, NULL, 'PRD-BPD0NM-373', 31, 'https://picsum.photos/600/600?random=74', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(374, 2, 6, 8, 'Laborum error 282', 'laborum-error-282-374', 'Odio adipisci nihil libero. Qui vitae nihil maxime ipsam quis aut autem. Sit et aut omnis mollitia. Ut hic iure et quibusdam quidem exercitationem quisquam. Occaecati voluptatem dolorem quia.', 368.66, 261.75, NULL, NULL, NULL, NULL, NULL, 'PRD-SLIIYW-374', 100, 'https://picsum.photos/600/600?random=75', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(375, 1, 2, 1, 'Quasi aut aut vel 771', 'quasi-aut-aut-vel-771-375', 'Sequi et hic sapiente qui facere beatae facilis. Asperiores voluptatibus vitae eum corporis enim vel.', 938.43, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-1FWJQC-375', 11, 'https://picsum.photos/600/600?random=76', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(376, 6, 17, 7, 'In vitae doloremque 853', 'in-vitae-doloremque-853-376', 'Id nulla at exercitationem dolor omnis esse. Omnis officia iure qui assumenda cum maiores pariatur. Assumenda ut est explicabo quis vel nulla et. Voluptatem velit dolores nisi facilis et est et.', 916.09, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-RHLQFG-376', 123, 'https://picsum.photos/600/600?random=77', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(377, 4, 10, 5, 'Quod aut 983', 'quod-aut-983-377', 'Nisi incidunt error dolore aperiam qui. Sed voluptate voluptates esse minus sint natus. Assumenda voluptatem et itaque corporis.', 52.82, 48.59, NULL, NULL, NULL, NULL, NULL, 'PRD-WM7YOK-377', 101, 'https://picsum.photos/600/600?random=78', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(378, 7, 20, 10, 'Sed quam aut 212', 'sed-quam-aut-212-378', 'Commodi sapiente necessitatibus consequatur non. Non quam repellat maiores doloremque ullam. Tenetur magni non dignissimos et debitis mollitia. Eos et quasi quae ut.', 278.15, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-01QFFB-378', 138, 'https://picsum.photos/600/600?random=79', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(379, 4, 10, 3, 'Quia ut sunt 429', 'quia-ut-sunt-429-379', 'Mollitia quisquam aut ut est dignissimos eaque. Ad recusandae iste perspiciatis aut hic. Id aut optio iste corporis occaecati.', 736.66, 640.89, NULL, NULL, NULL, NULL, NULL, 'PRD-Z4GUJC-379', 69, 'https://picsum.photos/600/600?random=80', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(380, 1, 3, 12, 'Consequatur eligendi tempore illum 890', 'consequatur-eligendi-tempore-illum-890-380', 'Non non quo ut alias repudiandae. Quo aspernatur excepturi omnis id error ipsam consequuntur provident. Voluptatum quia fuga quibusdam vitae vel.', 493.22, 468.56, NULL, NULL, NULL, NULL, NULL, 'PRD-RSA26D-380', 35, 'https://picsum.photos/600/600?random=81', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(381, 9, 25, 4, 'Maxime doloremque nihil natus 499', 'maxime-doloremque-nihil-natus-499-381', 'Et est et perspiciatis. Ut vero et corrupti quibusdam qui ea ullam. Voluptates praesentium repellat eos error ad est. Tempore eligendi aut dolores fugit fugiat molestiae consectetur.', 318.07, 235.37, NULL, NULL, NULL, NULL, NULL, 'PRD-YME8DI-381', 95, 'https://picsum.photos/600/600?random=82', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45');
INSERT INTO `products` (`id`, `category_id`, `sub_category_id`, `brand_id`, `name`, `slug`, `description`, `price`, `sale_price`, `discount_type`, `discount_value`, `discount_start_date`, `discount_end_date`, `video_link`, `sku`, `quantity`, `image`, `status`, `created_at`, `updated_at`) VALUES
(382, 10, 30, 11, 'Consequuntur sed 297', 'consequuntur-sed-297-382', 'Doloremque possimus libero veritatis sint omnis a beatae. Eaque temporibus odio iure error eius. Quos consequuntur et qui.', 73.43, 52.87, NULL, NULL, NULL, NULL, NULL, 'PRD-HBIIJ8-382', 60, 'https://picsum.photos/600/600?random=83', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(383, 8, 22, 2, 'Culpa nulla voluptatem 367', 'culpa-nulla-voluptatem-367-383', 'Atque aspernatur non et et ut laboriosam velit. Quis pariatur natus voluptas voluptatem. Quidem quia enim nostrum nihil. Velit eaque dolor velit ut dolorum.', 514.13, 365.03, NULL, NULL, NULL, NULL, NULL, 'PRD-Q28EAQ-383', 75, 'https://picsum.photos/600/600?random=84', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(384, 1, 2, 11, 'Aliquid voluptatum nam 927', 'aliquid-voluptatum-nam-927-384', 'Magnam rem repellat voluptate. Sint reiciendis quaerat maxime nihil. Suscipit aut necessitatibus deserunt tempore nostrum.', 450.66, 405.59, NULL, NULL, NULL, NULL, NULL, 'PRD-6ERWNY-384', 128, 'https://picsum.photos/600/600?random=85', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(385, 1, 3, 11, 'Cupiditate in nulla 601', 'cupiditate-in-nulla-601-385', 'Eos qui eos voluptatum voluptas et id. Voluptas non placeat repellat sint aut voluptate.', 932.03, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-KGRUAX-385', 92, 'https://picsum.photos/600/600?random=86', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(386, 3, 9, 11, 'Minus sint 342', 'minus-sint-342-386', 'Ducimus eius sit voluptatem. Ut est assumenda porro sit.', 275.99, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-1QS5WO-386', 78, 'https://picsum.photos/600/600?random=87', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(387, 10, 30, 6, 'Sit nemo velit 299', 'sit-nemo-velit-299-387', 'Incidunt at est laborum sequi sit neque. Accusantium voluptatem non soluta similique. Cupiditate debitis dicta rerum deleniti eveniet. Est ipsam veniam aut eum quo quia.', 694.83, 541.97, NULL, NULL, NULL, NULL, NULL, 'PRD-5REVFZ-387', 80, 'https://picsum.photos/600/600?random=88', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(388, 2, 5, 12, 'Tempora molestias omnis 875', 'tempora-molestias-omnis-875-388', 'Maiores sint repudiandae explicabo nesciunt. Possimus ratione aliquid praesentium ratione rerum. Non amet nobis ad.', 614.90, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-RSFYLP-388', 81, 'https://picsum.photos/600/600?random=89', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(389, 10, 29, 1, 'Ut omnis quidem 845', 'ut-omnis-quidem-845-389', 'Aliquam iusto minima ex itaque quidem. Quis unde sed sint est. Et aut voluptas ut aut nemo. Eius occaecati et magni molestiae.', 321.21, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-X6U3RF-389', 49, 'https://picsum.photos/600/600?random=90', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(390, 1, 2, 1, 'Omnis distinctio 276', 'omnis-distinctio-276-390', 'Earum iusto consectetur accusantium sapiente ab. Fugiat ducimus consectetur accusantium veritatis suscipit facere enim ipsam.', 961.14, 682.41, NULL, NULL, NULL, NULL, NULL, 'PRD-LYOSDM-390', 30, 'https://picsum.photos/600/600?random=91', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(391, 4, 10, 8, 'Possimus minima quasi 105', 'possimus-minima-quasi-105-391', 'Doloribus voluptate sed incidunt ducimus veniam omnis. Illum unde harum deserunt. Molestiae eos debitis voluptates aut rem quasi.', 500.16, 430.14, NULL, NULL, NULL, NULL, NULL, 'PRD-H7FAYB-391', 76, 'https://picsum.photos/600/600?random=92', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(392, 3, 7, 2, 'Non id voluptas eos 694', 'non-id-voluptas-eos-694-392', 'Rerum molestiae qui ullam voluptatibus et molestias est. Architecto omnis magnam architecto magnam quia non doloremque optio.', 264.94, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-K46SLO-392', 0, 'https://picsum.photos/600/600?random=93', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(393, 9, 25, 7, 'Est voluptatem dolores sunt 729', 'est-voluptatem-dolores-sunt-729-393', 'Et praesentium consectetur dignissimos quos. Dolore ducimus omnis rem esse voluptatibus. Pariatur et atque sint sed dolorem est et.', 854.53, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-D34QW3-393', 112, 'https://picsum.photos/600/600?random=94', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(394, 2, 4, 4, 'Autem dolores qui assumenda 648', 'autem-dolores-qui-assumenda-648-394', 'Facere voluptatem est sed enim ut. Sed inventore aut magni eveniet et omnis ullam. Tenetur distinctio et exercitationem maiores.', 117.54, 83.45, NULL, NULL, NULL, NULL, NULL, 'PRD-C9UYTO-394', 1, 'https://picsum.photos/600/600?random=95', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(395, 2, 4, 11, 'Occaecati ea 562', 'occaecati-ea-562-395', 'Ullam nesciunt optio ad sit aspernatur ipsam. Nemo alias quam dolores nihil aut possimus recusandae necessitatibus. At culpa deleniti aperiam inventore minima velit.', 760.08, 532.06, NULL, NULL, NULL, NULL, NULL, 'PRD-SSBMZU-395', 1, 'https://picsum.photos/600/600?random=96', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(396, 6, 16, 8, 'Fugiat voluptas tempore et 531', 'fugiat-voluptas-tempore-et-531-396', 'Debitis id quod sint nam. Eum quos est saepe qui. Sequi assumenda reprehenderit dolor consequatur qui.', 996.51, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-UL05RL-396', 37, 'https://picsum.photos/600/600?random=97', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(397, 9, 26, 1, 'Voluptatem sed 879', 'voluptatem-sed-879-397', 'Nobis accusamus in deserunt rem. Quae omnis necessitatibus iste explicabo et illo sit. Delectus et voluptas eos veniam aspernatur. Qui eveniet quis laboriosam molestias rerum id at temporibus.', 480.54, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-7XQFZ4-397', 119, 'https://picsum.photos/600/600?random=98', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(398, 1, 1, 8, 'Omnis ut 415', 'omnis-ut-415-398', 'Et sunt et sed perferendis perspiciatis. Iure magnam ut doloremque tempore ut.', 253.12, 230.34, NULL, NULL, NULL, NULL, NULL, 'PRD-UB3NSZ-398', 147, 'https://picsum.photos/600/600?random=99', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(399, 1, 1, 7, 'Quo accusamus 237', 'quo-accusamus-237-399', 'Harum aliquam fugit non odit corporis. Sed et a deleniti quo necessitatibus laborum. Dicta qui aut beatae quasi. Ut provident nobis et autem enim. Autem odit error similique sapiente soluta est provident.', 397.82, 318.26, NULL, NULL, NULL, NULL, NULL, 'PRD-N2JW5K-399', 18, 'https://picsum.photos/600/600?random=100', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(400, 9, 26, 8, 'Excepturi eos 442', 'excepturi-eos-442-400', 'Id molestiae officiis quas at. Nihil inventore quo praesentium. In cum illum maxime omnis non.', 817.43, 776.56, NULL, NULL, NULL, NULL, NULL, 'PRD-GL8YUF-400', 109, 'https://picsum.photos/600/600?random=1', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(401, 1, 1, 11, 'Mollitia rerum delectus suscipit 973', 'mollitia-rerum-delectus-suscipit-973-401', 'Rem reprehenderit nemo architecto id cum eos dolorem. Ut dolor molestias quia consequuntur adipisci voluptatem. Doloremque velit nemo omnis aut animi.', 870.28, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-4UVGIX-401', 46, 'https://picsum.photos/600/600?random=2', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(402, 8, 24, 2, 'Sit vero recusandae eos 590', 'sit-vero-recusandae-eos-590-402', 'Quae ut vero consequuntur facilis corrupti omnis. Inventore dolor consequatur ut voluptate eveniet ullam doloremque. Veritatis omnis omnis in accusamus soluta alias aut. Et non in facilis in. Consequatur optio expedita consequatur rerum et eius.', 89.81, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-SKSJJ7-402', 73, 'https://picsum.photos/600/600?random=3', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(403, 2, 4, 11, 'Reprehenderit eius possimus 713', 'reprehenderit-eius-possimus-713-403', 'Natus cumque aut error sunt. Cum ea pariatur et. Provident eos vel incidunt.', 71.70, 62.38, NULL, NULL, NULL, NULL, NULL, 'PRD-0NWPR7-403', 141, 'https://picsum.photos/600/600?random=4', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(404, 9, 27, 12, 'Soluta eum 342', 'soluta-eum-342-404', 'Iste explicabo delectus sequi corporis et iusto. Eos quia beatae consectetur dolorem odio quia vel.', 797.70, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-GNIIXK-404', 18, 'https://picsum.photos/600/600?random=5', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(405, 7, 19, 2, 'Est dolores minus assumenda 805', 'est-dolores-minus-assumenda-805-405', 'Est provident voluptas facilis. Sequi ducimus est dolores tempora optio.', 353.22, 261.38, NULL, NULL, NULL, NULL, NULL, 'PRD-8WGK4U-405', 29, 'https://picsum.photos/600/600?random=6', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(406, 3, 7, 7, 'Dolorum ullam accusamus nisi 836', 'dolorum-ullam-accusamus-nisi-836-406', 'Autem ut eaque aperiam non dolorem perspiciatis. Nihil nobis eius voluptatem itaque. Velit explicabo error enim.', 518.39, 404.34, NULL, NULL, NULL, NULL, NULL, 'PRD-UMSCBF-406', 59, 'https://picsum.photos/600/600?random=7', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(407, 10, 28, 12, 'Voluptates excepturi 986', 'voluptates-excepturi-986-407', 'Nesciunt nisi et quidem iste. Aut aut perferendis dolores nesciunt sed temporibus. Eaque animi commodi error enim. Illo earum et vitae inventore quia qui.', 674.82, 472.37, NULL, NULL, NULL, NULL, NULL, 'PRD-J5GCVM-407', 63, 'https://picsum.photos/600/600?random=8', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(408, 5, 14, 10, 'Non suscipit 998', 'non-suscipit-998-408', 'Recusandae fugiat quis aut quia sed eligendi. Ut aliquid excepturi sint et ut est voluptatem hic. Iure quis accusamus illum.', 928.77, 678.00, NULL, NULL, NULL, NULL, NULL, 'PRD-ZHYRMP-408', 104, 'https://picsum.photos/600/600?random=9', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(409, 3, 7, 2, 'Ut quia veritatis 258', 'ut-quia-veritatis-258-409', 'Autem fugiat assumenda nam et nobis. Aut sunt similique voluptatem a.', 827.77, 653.94, NULL, NULL, NULL, NULL, NULL, 'PRD-DEH7C4-409', 120, 'https://picsum.photos/600/600?random=10', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(410, 9, 26, 3, 'Sed eos illo 264', 'sed-eos-illo-264-410', 'Ducimus ex ducimus beatae assumenda est consequuntur. Recusandae temporibus et laudantium. Quasi delectus molestiae harum.', 213.56, 198.61, NULL, NULL, NULL, NULL, NULL, 'PRD-XW3BCG-410', 137, 'https://picsum.photos/600/600?random=11', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(411, 6, 18, 3, 'Quo sed 707', 'quo-sed-707-411', 'Sint quia quae modi non modi. Nisi rerum quos alias autem aut voluptatem. Minus rerum tempore ut officiis qui iure saepe numquam. Laboriosam mollitia voluptatum commodi molestiae voluptatem. Et voluptatem quaerat nihil ab molestiae. Vitae omnis vero reiciendis id.', 951.02, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ECGPZV-411', 15, 'https://picsum.photos/600/600?random=12', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(412, 4, 12, 5, 'Cumque fuga iure voluptatum 676', 'cumque-fuga-iure-voluptatum-676-412', 'Vero libero dignissimos eum. Voluptas fuga et quas placeat ut nemo quidem sit.', 858.22, 677.99, NULL, NULL, NULL, NULL, NULL, 'PRD-TIWI8O-412', 58, 'https://picsum.photos/600/600?random=13', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(413, 4, 12, 11, 'Eius dolores 875', 'eius-dolores-875-413', 'Est dolorem facere distinctio esse sint blanditiis. Eveniet similique dolorem delectus adipisci vel delectus quidem. Quidem sit ipsum tempore sequi ut ut recusandae.', 431.65, 302.16, NULL, NULL, NULL, NULL, NULL, 'PRD-8VEYJ1-413', 59, 'https://picsum.photos/600/600?random=14', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(414, 7, 21, 5, 'Sit eius ipsam consequuntur 261', 'sit-eius-ipsam-consequuntur-261-414', 'Neque provident voluptatum illum. Iusto aut a incidunt quis dolore libero. Culpa deleniti reprehenderit unde culpa fugiat. Sapiente id enim autem rerum veniam. In ad et quia ut non alias.', 686.67, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-FOXYDD-414', 11, 'https://picsum.photos/600/600?random=15', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(415, 3, 9, 6, 'Consequatur ex 387', 'consequatur-ex-387-415', 'Facere perspiciatis dicta qui placeat optio labore modi. Enim rerum est eum nulla eaque ut.', 316.43, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-LMMX61-415', 71, 'https://picsum.photos/600/600?random=16', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(416, 2, 5, 12, 'Et voluptas necessitatibus 791', 'et-voluptas-necessitatibus-791-416', 'Odio aliquid aperiam nihil et sunt ipsa in. Nulla nihil et voluptatum aliquam quis dolorem. Ut autem doloremque non dicta ipsam. Totam unde debitis maxime sed sint sint omnis.', 279.02, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-IHYCKV-416', 63, 'https://picsum.photos/600/600?random=17', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(417, 1, 1, 10, 'Quo unde 747', 'quo-unde-747-417', 'Voluptatem et pariatur qui repellendus. Deleniti velit repudiandae dolore distinctio. Ipsum cum autem dolores adipisci aut eius et et.', 944.08, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-LIC6LP-417', 57, 'https://picsum.photos/600/600?random=18', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(418, 6, 16, 12, 'Non quo 826', 'non-quo-826-418', 'Unde aut voluptates quas ut quia quae ut. Cum odit voluptate inventore. Sit dolores ut qui molestias hic assumenda.', 412.46, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-PHPT0T-418', 116, 'https://picsum.photos/600/600?random=19', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(419, 6, 18, 3, 'Nobis sint 204', 'nobis-sint-204-419', 'Non et enim ducimus laboriosam distinctio aut eum. Alias deleniti animi officia enim quo aut sit. Alias eos voluptas quo velit.', 346.34, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-HHGS5S-419', 73, 'https://picsum.photos/600/600?random=20', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(420, 4, 11, 12, 'Quam sed nemo suscipit 220', 'quam-sed-nemo-suscipit-220-420', 'Maiores nesciunt qui dolorum commodi ipsa hic labore. Ut beatae et incidunt voluptatem dolorum sunt. Accusamus placeat quia vel laborum sed doloribus voluptatem. Ratione consequatur dolore repellendus alias ipsam.', 914.78, 695.23, NULL, NULL, NULL, NULL, NULL, 'PRD-RU92TC-420', 109, 'https://picsum.photos/600/600?random=21', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(421, 9, 25, 8, 'Nisi quasi necessitatibus ad 444', 'nisi-quasi-necessitatibus-ad-444-421', 'Velit sit est reprehenderit molestiae qui iste impedit culpa. Ea assumenda minus earum repellendus provident nihil. Amet ullam facilis libero nobis accusamus facere. Qui amet et molestiae esse quae incidunt placeat.', 20.07, 14.65, NULL, NULL, NULL, NULL, NULL, 'PRD-A6ET5B-421', 55, 'https://picsum.photos/600/600?random=22', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(422, 3, 8, 7, 'Perferendis voluptatem veritatis rerum 651', 'perferendis-voluptatem-veritatis-rerum-651-422', 'Molestias non autem nemo error voluptatem vel odit. Qui recusandae recusandae ab consectetur est. Et voluptatem dolores dolorum dolor.', 961.42, 721.07, NULL, NULL, NULL, NULL, NULL, 'PRD-CCQPYV-422', 60, 'https://picsum.photos/600/600?random=23', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(423, 10, 30, 8, 'Sequi modi 537', 'sequi-modi-537-423', 'Possimus molestiae itaque consequatur quia quaerat iusto. Aspernatur saepe qui quo omnis. Distinctio qui quidem animi ex. Dicta velit ut quia voluptas. Enim id facere distinctio mollitia occaecati. Totam odio dolore sit ab.', 575.22, 517.70, NULL, NULL, NULL, NULL, NULL, 'PRD-FDXBLG-423', 14, 'https://picsum.photos/600/600?random=24', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(424, 4, 12, 12, 'Quaerat dignissimos 846', 'quaerat-dignissimos-846-424', 'Expedita est id corporis itaque et molestiae. Earum rem itaque aut dolorem occaecati. Et voluptatem consectetur sed ducimus.', 357.06, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-UFZDLZ-424', 148, 'https://picsum.photos/600/600?random=25', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(425, 1, 3, 6, 'In quaerat dolore 730', 'in-quaerat-dolore-730-425', 'Est assumenda doloremque qui aperiam accusantium quaerat expedita. Exercitationem dolor et quasi. Natus ipsa ut pariatur rerum molestias. Molestiae alias omnis eius quibusdam.', 846.23, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-X4AX9V-425', 143, 'https://picsum.photos/600/600?random=26', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(426, 5, 14, 11, 'Tempore in eum 910', 'tempore-in-eum-910-426', 'Neque aliquam saepe enim adipisci distinctio est ipsa corporis. Labore aspernatur ea autem.', 743.78, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-7CQOGA-426', 3, 'https://picsum.photos/600/600?random=27', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(427, 9, 27, 4, 'Ut accusantium 629', 'ut-accusantium-629-427', 'Non ea delectus ipsam. Odit iusto vero commodi necessitatibus.', 455.11, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-C2WWEC-427', 47, 'https://picsum.photos/600/600?random=28', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(428, 1, 2, 10, 'Numquam similique 794', 'numquam-similique-794-428', 'Qui amet consequuntur recusandae occaecati. Consequatur et minus dignissimos rerum sed laborum. Quia et quibusdam maiores officia aut voluptatem ea.', 268.00, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-CSJ52F-428', 67, 'https://picsum.photos/600/600?random=29', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(429, 10, 29, 12, 'Repellendus qui aperiam 399', 'repellendus-qui-aperiam-399-429', 'Aut provident totam perspiciatis quam sunt beatae. Ea et occaecati minima deleniti. Debitis aut quia voluptatem. Exercitationem suscipit quasi odit esse aperiam. Ut repudiandae provident debitis aut voluptatem qui.', 505.52, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-2WCHSC-429', 96, 'https://picsum.photos/600/600?random=30', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(430, 10, 28, 3, 'Expedita accusamus 208', 'expedita-accusamus-208-430', 'Enim deserunt et ut. Nesciunt minus dolor et enim ex aliquam. Facilis rerum suscipit ratione ipsam et doloribus qui.', 331.98, 262.26, NULL, NULL, NULL, NULL, NULL, 'PRD-BYKLF1-430', 91, 'https://picsum.photos/600/600?random=31', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(431, 2, 5, 11, 'Ut rem 487', 'ut-rem-487-431', 'Qui voluptas iure error tempora. Nobis ducimus optio minus nisi sint dolor. Qui neque voluptas qui occaecati autem. Earum aut tenetur voluptas sint exercitationem saepe sit.', 668.48, 574.89, NULL, NULL, NULL, NULL, NULL, 'PRD-WOJJZD-431', 144, 'https://picsum.photos/600/600?random=32', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(432, 9, 26, 11, 'Explicabo fugit 643', 'explicabo-fugit-643-432', 'Velit ipsam incidunt ducimus a. Sed eius est impedit veniam porro sit corrupti. Qui aut ipsum laboriosam impedit.', 474.48, 384.33, NULL, NULL, NULL, NULL, NULL, 'PRD-HUGSIZ-432', 121, 'https://picsum.photos/600/600?random=33', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(433, 6, 17, 1, 'Voluptas molestiae facilis voluptatem 949', 'voluptas-molestiae-facilis-voluptatem-949-433', 'Nulla perferendis dolores sunt impedit autem voluptas. Enim nisi maiores quis quis. Facilis animi quasi tempora magnam aut impedit. Laudantium repellendus corrupti et blanditiis voluptatem quas.', 768.49, 707.01, NULL, NULL, NULL, NULL, NULL, 'PRD-JZUHT8-433', 92, 'https://picsum.photos/600/600?random=34', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(434, 7, 21, 9, 'Repudiandae quisquam illum molestiae 560', 'repudiandae-quisquam-illum-molestiae-560-434', 'Et mollitia qui doloribus impedit ad quisquam accusantium. Et necessitatibus quia adipisci et.', 116.96, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-LZENJR-434', 140, 'https://picsum.photos/600/600?random=35', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(435, 7, 19, 5, 'Eos sit eaque 871', 'eos-sit-eaque-871-435', 'Est eius in facere enim ut. Mollitia alias voluptas facere reprehenderit laboriosam eligendi. Minus ea quia sed voluptatem occaecati sunt.', 119.24, 90.62, NULL, NULL, NULL, NULL, NULL, 'PRD-QZWYXS-435', 142, 'https://picsum.photos/600/600?random=36', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(436, 1, 1, 12, 'Qui ut facilis 440', 'qui-ut-facilis-440-436', 'Dolorem sed id illo. Voluptatibus quo suscipit aspernatur qui. Nihil soluta enim nihil sit. Maxime atque assumenda ut vel aut.', 86.43, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-TSIFCP-436', 38, 'https://picsum.photos/600/600?random=37', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(437, 5, 13, 11, 'Sapiente eius 197', 'sapiente-eius-197-437', 'Ratione ut quaerat est occaecati expedita. Accusantium quia omnis illo impedit ut architecto qui. Est earum ut dolor voluptatibus corporis voluptatem dolor. Atque ipsam et maxime consequatur sunt corrupti et.', 235.19, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-DJBFYB-437', 111, 'https://picsum.photos/600/600?random=38', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(438, 8, 24, 4, 'Dolore est fuga 721', 'dolore-est-fuga-721-438', 'Debitis aliquid incidunt et omnis voluptas quos facilis. Doloremque quae molestias et molestiae quidem. Dolor dolor itaque et facilis accusantium incidunt in. Libero sit qui sit enim ut ducimus aliquid.', 724.00, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-O0T3Q7-438', 39, 'https://picsum.photos/600/600?random=39', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(439, 2, 5, 10, 'Quo maxime qui quo 797', 'quo-maxime-qui-quo-797-439', 'Amet nihil aut molestiae ipsam error. Ducimus maxime ab voluptas et nihil et libero. Eius voluptatem sit libero. Odit est voluptate quasi porro. Ab mollitia cumque a dolorem dolorem et explicabo. Illum eos magni sit quibusdam.', 214.29, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-I30LVB-439', 120, 'https://picsum.photos/600/600?random=40', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(440, 8, 24, 8, 'Laboriosam accusamus officiis sint 383', 'laboriosam-accusamus-officiis-sint-383-440', 'Illo est officiis cumque qui. Impedit minus corrupti ratione aperiam at. Asperiores cumque expedita quo labore et consequatur voluptas praesentium. Voluptatem saepe ut ea itaque vero consectetur.', 67.78, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-7HWBKW-440', 30, 'https://picsum.photos/600/600?random=41', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(441, 4, 11, 1, 'Suscipit esse impedit 751', 'suscipit-esse-impedit-751-441', 'Maiores dolore quaerat sed odit veniam quibusdam quod. Quo dolorum incidunt et laudantium enim. Id itaque dolores consectetur iusto nostrum qui sapiente voluptatem. Hic ipsam consequatur voluptates veritatis ad voluptas. Aspernatur quas eius voluptates consequatur.', 227.07, 172.57, NULL, NULL, NULL, NULL, NULL, 'PRD-BPLRYL-441', 82, 'https://picsum.photos/600/600?random=42', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(442, 5, 15, 6, 'Consequatur repudiandae eos 241', 'consequatur-repudiandae-eos-241-442', 'Quae vero est odit dolor et suscipit. Quis accusamus nostrum rerum et quia et aut. Sit necessitatibus consequatur voluptas velit.', 148.39, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-VI1HRT-442', 49, 'https://picsum.photos/600/600?random=43', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(443, 8, 24, 10, 'Nobis aliquid 980', 'nobis-aliquid-980-443', 'Ea excepturi facilis dicta culpa in est harum quasi. Nostrum libero cum sed exercitationem id tenetur cumque nostrum. Officiis et nam aut iure. Repudiandae itaque natus in illo.', 20.29, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-RZJJVE-443', 42, 'https://picsum.photos/600/600?random=44', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(444, 1, 1, 2, 'Non dolores 374', 'non-dolores-374-444', 'Repellendus animi rerum cum ut autem cum cupiditate alias. Soluta quaerat facere nam.', 114.00, 88.92, NULL, NULL, NULL, NULL, NULL, 'PRD-WELE6C-444', 96, 'https://picsum.photos/600/600?random=45', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(445, 3, 7, 11, 'Dolores dolorum 905', 'dolores-dolorum-905-445', 'Et dolor modi ipsam et et qui quasi. Aliquid accusamus consequatur eos amet recusandae aliquid est. Sapiente cum nostrum velit. Quo rerum similique eos quod voluptatibus. Illum assumenda fugiat neque veniam vero voluptatibus.', 101.56, 81.25, NULL, NULL, NULL, NULL, NULL, 'PRD-MABQBM-445', 23, 'https://picsum.photos/600/600?random=46', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(446, 1, 2, 9, 'Omnis rerum modi 370', 'omnis-rerum-modi-370-446', 'In delectus molestiae est incidunt saepe eaque. Facere et dolore autem sapiente ea. Est libero similique non.', 17.97, 14.56, NULL, NULL, NULL, NULL, NULL, 'PRD-BGE8JW-446', 122, 'https://picsum.photos/600/600?random=47', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(447, 3, 9, 3, 'Commodi nesciunt 740', 'commodi-nesciunt-740-447', 'Voluptatum ea repudiandae dolorem culpa doloremque excepturi non. Ad deleniti sint molestias esse et cupiditate ea.', 474.49, 436.53, NULL, NULL, NULL, NULL, NULL, 'PRD-BHRRSX-447', 69, 'https://picsum.photos/600/600?random=48', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(448, 5, 14, 11, 'Natus rerum ad 638', 'natus-rerum-ad-638-448', 'Doloremque laborum autem vel placeat doloremque impedit fuga. Facilis reprehenderit laboriosam qui nihil facere voluptas est. Et repudiandae quia nisi sunt deserunt.', 84.68, 66.05, NULL, NULL, NULL, NULL, NULL, 'PRD-68KROH-448', 14, 'https://picsum.photos/600/600?random=49', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(449, 7, 21, 1, 'Iste est 695', 'iste-est-695-449', 'Sapiente eos mollitia dolore corrupti dolorum. Amet sed qui qui nemo. Eius corporis blanditiis dolor aut cupiditate voluptas. Nihil facere voluptatem et repellat mollitia fugiat aut. Iste consequuntur est ut rem soluta quod nulla.', 185.85, 139.39, NULL, NULL, NULL, NULL, NULL, 'PRD-4XM4Q2-449', 137, 'https://picsum.photos/600/600?random=50', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(450, 6, 18, 6, 'Dicta tempore 900', 'dicta-tempore-900-450', 'Quia minus adipisci officiis quo id alias ab. Aliquam enim quia optio esse. Dignissimos dolorem minus sit velit nihil in eum. Quisquam rerum molestias laborum ex perspiciatis.', 495.08, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-LIXKLZ-450', 1, 'https://picsum.photos/600/600?random=51', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(451, 7, 19, 3, 'Et eveniet 505', 'et-eveniet-505-451', 'Corrupti dolores repudiandae ut et voluptatem modi voluptatum et. Quidem repellat et dolores et alias voluptates. Aut velit quae ut expedita et qui recusandae. Ipsum eos sed quas blanditiis eum sit.', 795.23, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-YT9FX4-451', 31, 'https://picsum.photos/600/600?random=52', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(452, 3, 8, 6, 'Vel voluptatem laudantium 928', 'vel-voluptatem-laudantium-928-452', 'Officia omnis quis eveniet est voluptas. Dicta sed ex sapiente repudiandae facilis. Doloremque earum voluptatem autem ut nihil enim. Ad quis in velit nesciunt veritatis.', 138.23, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-X5WQQF-452', 9, 'https://picsum.photos/600/600?random=53', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(453, 6, 16, 2, 'Sed in 585', 'sed-in-585-453', 'Esse rem voluptatem et nostrum eos. Quia molestias iure veniam molestias nulla itaque. Qui sunt culpa molestias accusantium.', 150.02, 117.02, NULL, NULL, NULL, NULL, NULL, 'PRD-VID4WY-453', 123, 'https://picsum.photos/600/600?random=54', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(454, 2, 4, 10, 'Nostrum sit 341', 'nostrum-sit-341-454', 'Qui quibusdam vitae aut deserunt voluptatibus ipsa eos. Natus exercitationem expedita et inventore fugit nobis. Assumenda a maiores ut blanditiis aut.', 739.86, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ONCPHD-454', 131, 'https://picsum.photos/600/600?random=55', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(455, 1, 2, 7, 'Sit quidem sed 740', 'sit-quidem-sed-740-455', 'Blanditiis praesentium modi ut et cum non. Voluptatum aspernatur ullam eum omnis aliquid atque.', 853.07, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-DEP20R-455', 107, 'https://picsum.photos/600/600?random=56', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(456, 10, 28, 3, 'Sed nulla 352', 'sed-nulla-352-456', 'Omnis ut omnis rerum. Illum omnis sit sint quia explicabo id. Quo reiciendis maxime at qui laborum dolores. Nam cumque sed nemo omnis eius voluptates.', 51.88, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-NTGZLU-456', 90, 'https://picsum.photos/600/600?random=57', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(457, 5, 14, 9, 'Deserunt consectetur nesciunt 481', 'deserunt-consectetur-nesciunt-481-457', 'Fuga qui voluptates cupiditate reprehenderit quos quasi et. Aut officiis dolor quia maxime ea dolores harum ex. In voluptates sint ipsa et incidunt dolores dolorum vel. Ipsam eveniet assumenda ducimus ullam.', 587.92, 517.37, NULL, NULL, NULL, NULL, NULL, 'PRD-SCYXJS-457', 112, 'https://picsum.photos/600/600?random=58', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(458, 1, 1, 11, 'Doloremque consequuntur 666', 'doloremque-consequuntur-666-458', 'Praesentium sit quasi assumenda voluptas ullam natus necessitatibus. Adipisci omnis asperiores facere ut magni rem.', 939.36, 873.60, NULL, NULL, NULL, NULL, NULL, 'PRD-36GEX5-458', 12, 'https://picsum.photos/600/600?random=59', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(459, 5, 14, 10, 'Velit soluta 949', 'velit-soluta-949-459', 'Ea eum itaque quia laudantium. Excepturi omnis tempora repudiandae enim dolore aperiam libero. Sunt dolorem rerum blanditiis rerum voluptatum suscipit consequatur eum.', 796.16, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-E5OKKD-459', 79, 'https://picsum.photos/600/600?random=60', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(460, 1, 3, 12, 'Quo nulla 717', 'quo-nulla-717-460', 'Necessitatibus corporis unde odit et. Eveniet perspiciatis vel at reiciendis aut rem illo.', 257.10, 197.97, NULL, NULL, NULL, NULL, NULL, 'PRD-LDNXVU-460', 22, 'https://picsum.photos/600/600?random=61', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(461, 5, 14, 9, 'Rerum quo dolor 949', 'rerum-quo-dolor-949-461', 'Assumenda labore delectus quis rem aut quia. Eum et quasi ex blanditiis soluta quos eveniet. In veniam consequatur et temporibus.', 72.27, 59.98, NULL, NULL, NULL, NULL, NULL, 'PRD-WNMGUM-461', 123, 'https://picsum.photos/600/600?random=62', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(462, 3, 9, 10, 'Dicta nemo accusamus nisi 415', 'dicta-nemo-accusamus-nisi-415-462', 'Animi porro vitae aut atque. Vitae molestiae eum tempore cupiditate.', 981.88, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-JDM3JN-462', 107, 'https://picsum.photos/600/600?random=63', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(463, 2, 5, 9, 'Ipsum non 449', 'ipsum-non-449-463', 'Tempore aut veniam eos consequatur dolorum modi minus. Doloremque debitis in iusto sequi neque. Enim modi et dolore sunt. Distinctio esse at amet eos harum.', 798.23, 702.44, NULL, NULL, NULL, NULL, NULL, 'PRD-KJ73BC-463', 99, 'https://picsum.photos/600/600?random=64', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(464, 6, 17, 11, 'Velit incidunt voluptas 301', 'velit-incidunt-voluptas-301-464', 'Odio eligendi praesentium porro eveniet ut autem necessitatibus. Quae culpa est cum. Explicabo ex deserunt odit. Consequuntur iure ducimus tempora pariatur cupiditate magni. Ab tenetur dolorem maxime repellendus non quia.', 167.91, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-BX9TFG-464', 120, 'https://picsum.photos/600/600?random=65', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(465, 1, 3, 1, 'Quia occaecati omnis officiis 647', 'quia-occaecati-omnis-officiis-647-465', 'Voluptas magni asperiores inventore nobis numquam cum tempora. Et aut est et placeat rerum aliquam. Quos sit sit alias magnam exercitationem eum voluptatem deserunt. Quisquam eaque fugit non soluta dolor vitae.', 458.99, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-PWQV3W-465', 149, 'https://picsum.photos/600/600?random=66', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(466, 10, 30, 3, 'Fuga velit quisquam voluptatem 981', 'fuga-velit-quisquam-voluptatem-981-466', 'Ducimus consequatur molestiae qui. Laboriosam a eos doloremque. Vero incidunt voluptatem eligendi blanditiis cum qui. Odit dolor optio non omnis alias incidunt est. Qui minus dolores sint enim sint illum.', 130.27, 109.43, NULL, NULL, NULL, NULL, NULL, 'PRD-1AO83D-466', 79, 'https://picsum.photos/600/600?random=67', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(467, 6, 16, 12, 'Vitae eius est assumenda 526', 'vitae-eius-est-assumenda-526-467', 'Aut voluptate ea illo rem. Minus quis et eos ratione suscipit.', 128.94, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-D2ZIY2-467', 149, 'https://picsum.photos/600/600?random=68', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(468, 5, 13, 10, 'Incidunt et sequi 369', 'incidunt-et-sequi-369-468', 'Ipsa id quibusdam fugiat molestiae. Illo vel distinctio dolor ea explicabo. Dolores rerum ratione sit sint suscipit accusantium. Maiores perspiciatis consequatur unde quia minima saepe et. Tenetur qui placeat animi eos placeat sunt nostrum.', 204.45, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-2PIGPI-468', 48, 'https://picsum.photos/600/600?random=69', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(469, 5, 15, 1, 'Id tempore modi 948', 'id-tempore-modi-948-469', 'Tempora iste sunt deserunt quae. Aut modi est ut quisquam vel deserunt aut. Voluptatem corrupti incidunt amet fugiat dicta suscipit eum. Inventore minima accusamus voluptatibus possimus sint. Quisquam sint ut excepturi enim aspernatur ratione.', 900.31, 729.25, NULL, NULL, NULL, NULL, NULL, 'PRD-6SN5BS-469', 44, 'https://picsum.photos/600/600?random=70', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(470, 1, 1, 11, 'Voluptates soluta ex vitae 696', 'voluptates-soluta-ex-vitae-696-470', 'Dolores voluptatem error quaerat non. Et dolor eius vel voluptatem suscipit voluptatem. Nemo eum optio necessitatibus numquam sed. Facilis et sit repellendus et sunt dignissimos et.', 215.25, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-20CD1B-470', 58, 'https://picsum.photos/600/600?random=71', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(471, 4, 11, 3, 'Ipsa non 921', 'ipsa-non-921-471', 'Incidunt adipisci molestiae repellat quasi ut et ab. Fugit voluptatem mollitia et occaecati assumenda nihil omnis velit. Quod esse occaecati quisquam doloremque.', 548.66, 444.41, NULL, NULL, NULL, NULL, NULL, 'PRD-6HEMEN-471', 112, 'https://picsum.photos/600/600?random=72', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(472, 6, 17, 8, 'Nihil et 823', 'nihil-et-823-472', 'Voluptate voluptatem repellendus aut dignissimos dolores ducimus et. Sint quam qui minus. Odit quaerat voluptatem et sit mollitia odio et. Veniam eius aspernatur voluptatem ut.', 513.69, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-SFTJXU-472', 63, 'https://picsum.photos/600/600?random=73', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(473, 2, 5, 5, 'Illum unde cupiditate 125', 'illum-unde-cupiditate-125-473', 'Ratione excepturi nulla fuga labore atque quo ducimus quibusdam. Consectetur velit sequi consequuntur quis exercitationem enim dolorem. Expedita sunt assumenda quae consequatur nobis.', 569.81, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-TBJ8OR-473', 84, 'https://picsum.photos/600/600?random=74', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(474, 10, 28, 1, 'Dolorem dolorem numquam 487', 'dolorem-dolorem-numquam-487-474', 'Cumque repudiandae rerum perspiciatis rem quidem. Voluptatem inventore et numquam quidem.', 505.00, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-5SJFWP-474', 105, 'https://picsum.photos/600/600?random=75', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(475, 10, 28, 1, 'Totam exercitationem ut numquam 954', 'totam-exercitationem-ut-numquam-954-475', 'Et nihil officiis ex accusamus qui voluptas. Temporibus debitis quo qui ea. Eum rerum aut impedit atque. Sed vitae blanditiis et sint architecto ut.', 372.71, 264.62, NULL, NULL, NULL, NULL, NULL, 'PRD-WZK8OB-475', 60, 'https://picsum.photos/600/600?random=76', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(476, 10, 28, 5, 'Numquam saepe 678', 'numquam-saepe-678-476', 'Vitae praesentium reprehenderit nobis voluptatem. Consectetur aperiam nostrum dolores magni atque eaque.', 818.05, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-OQZIZS-476', 41, 'https://picsum.photos/600/600?random=77', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(477, 7, 20, 5, 'Ea asperiores 456', 'ea-asperiores-456-477', 'Dolores ut necessitatibus neque in autem animi libero. Aut minima fugit itaque animi officia qui magni. Laborum et assumenda laborum autem perspiciatis cupiditate error. Neque rerum quo facere sed possimus reprehenderit consequuntur. Tempora itaque ex atque officia earum rem quae. Quaerat sint cupiditate illo nihil ducimus veritatis.', 59.74, 47.79, NULL, NULL, NULL, NULL, NULL, 'PRD-UUGLXA-477', 93, 'https://picsum.photos/600/600?random=78', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(478, 1, 2, 12, 'Ea voluptas consectetur aut 716', 'ea-voluptas-consectetur-aut-716-478', 'Magnam temporibus nesciunt laborum voluptas ipsa rerum. Maxime possimus qui hic est ipsum sed.', 275.29, 206.47, NULL, NULL, NULL, NULL, NULL, 'PRD-W7CFDS-478', 14, 'https://picsum.photos/600/600?random=79', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(479, 6, 17, 3, 'Debitis distinctio fugit consequuntur 742', 'debitis-distinctio-fugit-consequuntur-742-479', 'Fuga sed nulla eius voluptas cumque. Magni corrupti impedit aut. Perspiciatis tenetur voluptatem quia excepturi.', 438.01, 350.41, NULL, NULL, NULL, NULL, NULL, 'PRD-NKPQ8I-479', 71, 'https://picsum.photos/600/600?random=80', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(480, 6, 18, 12, 'Voluptas et nihil 244', 'voluptas-et-nihil-244-480', 'Dolor rem est qui maiores. Assumenda nam totam quas sed optio est animi facere.', 904.48, 642.18, NULL, NULL, NULL, NULL, NULL, 'PRD-GD4HTY-480', 85, 'https://picsum.photos/600/600?random=81', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(481, 7, 20, 2, 'Assumenda ut labore 648', 'assumenda-ut-labore-648-481', 'Aspernatur optio omnis saepe sit consequuntur asperiores. Illum impedit sequi est est nihil accusamus minima. Est rerum quibusdam autem ut. Quis reprehenderit et sed rerum molestiae autem accusamus libero.', 657.07, 545.37, NULL, NULL, NULL, NULL, NULL, 'PRD-MDIBGJ-481', 44, 'https://picsum.photos/600/600?random=82', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(482, 4, 12, 8, 'Excepturi rerum occaecati 270', 'excepturi-rerum-occaecati-270-482', 'Ut fugiat dolor consectetur consequatur sequi nostrum. Est ipsa quaerat officiis dolores. Accusamus modi magni perspiciatis error necessitatibus optio.', 550.38, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-2HYDBX-482', 144, 'https://picsum.photos/600/600?random=83', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(483, 7, 19, 5, 'Odit eaque 798', 'odit-eaque-798-483', 'Sit eos ut deserunt placeat numquam ullam provident qui. Sunt et ratione blanditiis numquam fuga consequatur beatae.', 212.06, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-I3ZSVB-483', 143, 'https://picsum.photos/600/600?random=84', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(484, 4, 11, 2, 'Quod autem soluta 199', 'quod-autem-soluta-199-484', 'Eos sapiente consequuntur ut totam dolores id. Iusto sunt nihil qui harum quia rem. Quos quibusdam consequatur a nesciunt sit nobis non.', 478.19, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-9LWXAI-484', 126, 'https://picsum.photos/600/600?random=85', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(485, 7, 20, 3, 'Eos assumenda 587', 'eos-assumenda-587-485', 'Iusto ut quos explicabo cupiditate accusantium. Aliquid iure est quia omnis assumenda aspernatur nemo.', 572.61, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-I3L42B-485', 122, 'https://picsum.photos/600/600?random=86', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(486, 8, 23, 10, 'Eligendi corporis voluptates ea 853', 'eligendi-corporis-voluptates-ea-853-486', 'Et et consequatur dolor eos magni ad. Sed et accusantium enim sed est velit. Inventore dolorem dignissimos id expedita.', 371.49, 278.62, NULL, NULL, NULL, NULL, NULL, 'PRD-LP5IUL-486', 143, 'https://picsum.photos/600/600?random=87', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(487, 6, 17, 8, 'Quia et 952', 'quia-et-952-487', 'Sed nam laborum corporis eveniet ab est. Sed qui aut quae voluptate. Asperiores autem sit voluptate natus sunt quo.', 265.60, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-VJUGQL-487', 0, 'https://picsum.photos/600/600?random=88', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(488, 9, 26, 7, 'Ipsum ut 360', 'ipsum-ut-360-488', 'Nostrum architecto asperiores iste consequatur reprehenderit impedit fugiat. Iusto magnam ullam sunt voluptatem vitae natus. Nesciunt facere ipsam perspiciatis adipisci illo nisi delectus.', 932.29, 661.93, NULL, NULL, NULL, NULL, NULL, 'PRD-NF7SNY-488', 138, 'https://picsum.photos/600/600?random=89', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(489, 9, 25, 3, 'Distinctio pariatur inventore modi 851', 'distinctio-pariatur-inventore-modi-851-489', 'Libero eos esse autem. Culpa vel suscipit fuga animi aut possimus dolore. Quia aut aperiam et dolorum. Iure magni repellendus architecto et.', 595.21, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-RNDPY2-489', 101, 'https://picsum.photos/600/600?random=90', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(490, 2, 6, 7, 'Quia rerum quia est 726', 'quia-rerum-quia-est-726-490', 'Recusandae ut id commodi facilis. Laborum necessitatibus atque eum est consequatur dignissimos earum. Hic eum ipsa ea veritatis. Perspiciatis corrupti quibusdam repudiandae quas.', 968.51, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-W3NSZE-490', 108, 'https://picsum.photos/600/600?random=91', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(491, 5, 14, 5, 'Illo ut velit 936', 'illo-ut-velit-936-491', 'Omnis repudiandae optio sit nihil. Vitae occaecati necessitatibus incidunt commodi ea sit illo. Ad quo non ad voluptatem et.', 477.57, 396.38, NULL, NULL, NULL, NULL, NULL, 'PRD-KDOXZV-491', 34, 'https://picsum.photos/600/600?random=92', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(492, 7, 21, 6, 'Tempora consequuntur 807', 'tempora-consequuntur-807-492', 'Eaque quia et sequi laborum autem suscipit velit. Accusamus explicabo consequatur voluptate accusamus aut. Quos doloremque voluptates non non. Veritatis dignissimos assumenda dolorem et occaecati et. Tenetur fugit vitae voluptatem dolores neque.', 361.87, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-YDFIRN-492', 25, 'https://picsum.photos/600/600?random=93', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(493, 10, 30, 8, 'Hic totam dolorem 245', 'hic-totam-dolorem-245-493', 'Ea amet et ut veritatis beatae qui architecto. Inventore in error numquam. Distinctio commodi aliquid esse id enim optio. Porro tenetur voluptatum et quia velit ad quo. Nobis mollitia fugit fuga dolores. Qui velit dolorem quia et officiis quisquam.', 921.11, 663.20, NULL, NULL, NULL, NULL, NULL, 'PRD-2TBOVG-493', 59, 'https://picsum.photos/600/600?random=94', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(494, 7, 20, 3, 'Quis praesentium voluptas ullam 638', 'quis-praesentium-voluptas-ullam-638-494', 'Quia vitae est vel fugit nulla. Qui quidem laborum totam itaque autem nemo consequatur repudiandae. Molestias harum minima repellendus aut aut saepe et aut. Est quis fugiat fugiat. Reprehenderit vel et sunt dolores optio ipsam.', 478.53, 339.76, NULL, NULL, NULL, NULL, NULL, 'PRD-MTKR09-494', 80, 'https://picsum.photos/600/600?random=95', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(495, 8, 24, 12, 'Provident minus et at 273', 'provident-minus-et-at-273-495', 'Harum quia aut aperiam tempore voluptas saepe. Nihil velit eos accusamus quas sed cumque in. Doloremque quae voluptate assumenda dicta ratione dolorem.', 467.57, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-PULTQC-495', 109, 'https://picsum.photos/600/600?random=96', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(496, 9, 27, 9, 'Blanditiis culpa molestiae soluta 662', 'blanditiis-culpa-molestiae-soluta-662-496', 'Cum qui sed placeat voluptatem amet quod qui. Quis facilis dignissimos necessitatibus voluptate nihil dolor.', 803.11, 602.33, NULL, NULL, NULL, NULL, NULL, 'PRD-FXXQ6N-496', 72, 'https://picsum.photos/600/600?random=97', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(497, 8, 22, 11, 'Praesentium provident iste vitae 919', 'praesentium-provident-iste-vitae-919-497', 'Vitae voluptate praesentium cum nemo eos. Ea sint odit nesciunt qui.', 43.67, 38.87, NULL, NULL, NULL, NULL, NULL, 'PRD-Z7VVJ4-497', 124, 'https://picsum.photos/600/600?random=98', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(498, 6, 17, 5, 'Necessitatibus voluptas ipsa saepe 109', 'necessitatibus-voluptas-ipsa-saepe-109-498', 'Sint dolor atque aut qui ea illo. Eaque ut sed voluptatibus repellendus a exercitationem est consequatur. Delectus quia iste nobis placeat.', 881.34, 652.19, NULL, NULL, NULL, NULL, NULL, 'PRD-TRHQWV-498', 96, 'https://picsum.photos/600/600?random=99', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(499, 3, 8, 7, 'Id voluptatibus 611', 'id-voluptatibus-611-499', 'Voluptate omnis natus aliquam quo minima. Officia reiciendis cum alias ad. Tempora ex rerum quod numquam porro aspernatur adipisci. Dolorem molestias qui aliquid doloribus et. Veniam vel autem harum ut facere et. Aut consequatur amet occaecati nemo eum.', 591.49, 514.60, NULL, NULL, NULL, NULL, NULL, 'PRD-D6XZGV-499', 66, 'https://picsum.photos/600/600?random=100', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(500, 4, 10, 3, 'Nobis vel necessitatibus 378', 'nobis-vel-necessitatibus-378-500', 'Magni explicabo omnis non. Adipisci necessitatibus et est omnis.', 893.82, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-BLXPKT-500', 74, 'https://picsum.photos/600/600?random=1', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(501, 7, 19, 9, 'Magni laudantium numquam 200', 'magni-laudantium-numquam-200-501', 'Voluptas ut rerum consequatur quam odio. Eos laboriosam animi nam nihil voluptates aut et dolorem. Illum consequatur molestiae doloremque consectetur. Hic exercitationem officia facilis fugit similique corrupti.', 224.66, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-IUVOZ9-501', 58, 'https://picsum.photos/600/600?random=2', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(502, 4, 11, 5, 'Nostrum qui unde earum 578', 'nostrum-qui-unde-earum-578-502', 'Aperiam hic aut blanditiis sunt. Unde libero commodi et exercitationem quia perferendis. Iusto ut et suscipit et nostrum ullam. Voluptas quasi quod omnis rerum.', 74.10, 55.58, NULL, NULL, NULL, NULL, NULL, 'PRD-QEOCI8-502', 100, 'https://picsum.photos/600/600?random=3', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(503, 8, 24, 8, 'Mollitia magnam 693', 'mollitia-magnam-693-503', 'Qui quo architecto accusamus quam. Autem aliquid aut rerum in suscipit ut dolores provident. Nihil fugiat esse nobis. Quaerat temporibus enim tempore. Est id laboriosam quia facere voluptatem voluptatibus eligendi illo.', 727.88, 669.65, NULL, NULL, NULL, NULL, NULL, 'PRD-JFIDPE-503', 1, 'https://picsum.photos/600/600?random=4', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(504, 2, 4, 5, 'Sunt quia asperiores animi 787', 'sunt-quia-asperiores-animi-787-504', 'Vel in iusto placeat nihil. Eos eum doloremque qui quam. Consequatur aperiam aperiam est nihil voluptatum sed.', 476.72, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-4POGWH-504', 41, 'https://picsum.photos/600/600?random=5', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(505, 5, 15, 9, 'Aut omnis incidunt 405', 'aut-omnis-incidunt-405-505', 'Vel beatae neque vero. Sed et ut quisquam quo qui. Qui pariatur veniam unde sequi maxime. Perferendis cum quo ipsam velit tenetur itaque aliquam.', 165.69, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-BNT6NP-505', 3, 'https://picsum.photos/600/600?random=6', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(506, 3, 8, 2, 'Nisi amet 755', 'nisi-amet-755-506', 'Temporibus ipsam ex voluptates reprehenderit. Vero repudiandae quas velit architecto quam. Dolore rem est et vero dolores velit. Est eaque aut rerum harum magnam nihil et. Quaerat aspernatur reprehenderit aliquid adipisci dolor praesentium.', 974.21, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-A79VTW-506', 3, 'https://picsum.photos/600/600?random=7', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(507, 4, 11, 6, 'Quaerat aliquam et 292', 'quaerat-aliquam-et-292-507', 'Et quasi quibusdam ab voluptas quaerat nam autem. Aut cumque non sed impedit nihil.', 185.92, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-TZEBPW-507', 67, 'https://picsum.photos/600/600?random=8', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(508, 5, 14, 7, 'Ipsa animi exercitationem 463', 'ipsa-animi-exercitationem-463-508', 'Repudiandae tempora placeat quia enim. Eveniet temporibus aut ratione distinctio eos. Totam aut voluptatem id officiis fugiat. Minima et vitae eveniet. Quisquam ea cum incidunt. Dolor debitis veniam et mollitia voluptas nihil consectetur sit.', 501.90, 451.71, NULL, NULL, NULL, NULL, NULL, 'PRD-D1QUTQ-508', 142, 'https://picsum.photos/600/600?random=9', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(509, 8, 24, 6, 'Facilis asperiores 457', 'facilis-asperiores-457-509', 'Non voluptatem consequuntur doloremque tempore. In qui doloribus magnam consequuntur a maiores. Enim fugiat placeat et libero cum.', 847.01, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-5Y0W9H-509', 74, 'https://picsum.photos/600/600?random=10', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45');
INSERT INTO `products` (`id`, `category_id`, `sub_category_id`, `brand_id`, `name`, `slug`, `description`, `price`, `sale_price`, `discount_type`, `discount_value`, `discount_start_date`, `discount_end_date`, `video_link`, `sku`, `quantity`, `image`, `status`, `created_at`, `updated_at`) VALUES
(510, 7, 20, 12, 'Aliquam illum quas 782', 'aliquam-illum-quas-782-510', 'Magni doloremque in et. Et et aut totam perferendis quas et velit. Architecto est ea fugiat voluptatem neque magni. Aut maxime id ut voluptas. Temporibus repudiandae in consectetur dolor incidunt quis.', 71.21, 64.80, NULL, NULL, NULL, NULL, NULL, 'PRD-OSRLG7-510', 55, 'https://picsum.photos/600/600?random=11', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(511, 4, 10, 9, 'Consectetur facilis dicta et 509', 'consectetur-facilis-dicta-et-509-511', 'Est doloremque sunt aut ex ab id. Quaerat reiciendis ut sed qui corporis dolor earum sit.', 545.10, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-NDYXQX-511', 95, 'https://picsum.photos/600/600?random=12', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(512, 4, 12, 5, 'Illo omnis corrupti omnis 295', 'illo-omnis-corrupti-omnis-295-512', 'Quibusdam ab dolores quis quia. Magni dolorem cum ea tempore. Voluptatem molestiae quia aliquam ea ea odit. Quis optio ut qui.', 588.61, 476.77, NULL, NULL, NULL, NULL, NULL, 'PRD-IYECVH-512', 149, 'https://picsum.photos/600/600?random=13', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(513, 6, 18, 10, 'Nesciunt libero voluptatibus rerum 551', 'nesciunt-libero-voluptatibus-rerum-551-513', 'Et rem suscipit sequi adipisci. Consequuntur ut necessitatibus voluptas atque ullam. Rerum voluptatum sed nemo exercitationem consequatur et molestiae.', 900.73, 639.52, NULL, NULL, NULL, NULL, NULL, 'PRD-QE5GYQ-513', 57, 'https://picsum.photos/600/600?random=14', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(514, 10, 28, 2, 'At aut 994', 'at-aut-994-514', 'Odit exercitationem eos qui aut nihil qui. Velit nulla qui sit ipsum animi ab. Aliquid optio corporis reiciendis ratione. Molestiae quas non quidem dolorem ut consequatur ut. Assumenda suscipit ipsa omnis voluptatem perferendis veritatis aut. Quo nisi quidem sint nobis eos.', 178.05, 138.88, NULL, NULL, NULL, NULL, NULL, 'PRD-ZFI4Z8-514', 7, 'https://picsum.photos/600/600?random=15', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(515, 9, 27, 3, 'Enim esse sit itaque 302', 'enim-esse-sit-itaque-302-515', 'Delectus nemo nostrum quasi sapiente debitis aut amet. Minima et vitae blanditiis.', 905.91, 770.02, NULL, NULL, NULL, NULL, NULL, 'PRD-NYO5E3-515', 95, 'https://picsum.photos/600/600?random=16', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(516, 8, 24, 3, 'Odit est accusantium animi 149', 'odit-est-accusantium-animi-149-516', 'Odit soluta fuga quasi vero consequatur reprehenderit enim. Suscipit ut earum quibusdam fuga aliquid nam voluptas laborum. Est facere rem voluptas illum. Fugit possimus omnis molestiae sed voluptatem enim quam sit.', 858.14, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-DVJSKM-516', 75, 'https://picsum.photos/600/600?random=17', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(517, 1, 3, 6, 'Sint non 820', 'sint-non-820-517', 'Tempora id ut ea. Ratione natus aut et aut laudantium aut consequatur. Maiores consequatur doloribus officiis iusto rerum. Sunt dolores ut itaque provident aut.', 53.84, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-GQ2NVI-517', 107, 'https://picsum.photos/600/600?random=18', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(518, 2, 4, 9, 'Voluptates voluptates laboriosam dolore 895', 'voluptates-voluptates-laboriosam-dolore-895-518', 'Consequatur tempora tempore illum dolores quis voluptatem iusto omnis. Culpa aliquid odit consequatur porro aut qui ipsa. Vel labore perspiciatis est autem.', 736.56, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ADU14U-518', 13, 'https://picsum.photos/600/600?random=19', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(519, 6, 18, 5, 'Et autem nulla nisi 715', 'et-autem-nulla-nisi-715-519', 'Voluptate reprehenderit hic quo aliquam. Est vero non aut et ut nostrum.', 45.21, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-VC9BVQ-519', 60, 'https://picsum.photos/600/600?random=20', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(520, 1, 1, 1, 'Vel omnis qui 504', 'vel-omnis-qui-504-520', 'Excepturi esse sequi vitae iste dicta voluptates ipsam. Ipsam fugiat vel odit aspernatur quia quia.', 664.32, 577.96, NULL, NULL, NULL, NULL, NULL, 'PRD-T3WAZO-520', 80, 'https://picsum.photos/600/600?random=21', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(521, 2, 5, 3, 'Voluptatibus quidem voluptas 843', 'voluptatibus-quidem-voluptas-843-521', 'Sunt minus rerum earum quo iure. Tempora architecto dolores sunt sint qui aspernatur. Atque aut cum eveniet rem accusantium eos nihil.', 784.72, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-YYRP6I-521', 78, 'https://picsum.photos/600/600?random=22', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(522, 3, 7, 11, 'Nisi doloribus iusto odio 378', 'nisi-doloribus-iusto-odio-378-522', 'Temporibus sed culpa sit et et eveniet. Animi repudiandae quia iste totam similique optio.', 440.56, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-WNO73M-522', 19, 'https://picsum.photos/600/600?random=23', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(523, 1, 3, 5, 'Esse quia suscipit inventore 619', 'esse-quia-suscipit-inventore-619-523', 'Atque aspernatur exercitationem magni ipsa cupiditate et. Hic iure laboriosam praesentium beatae nulla labore. Nostrum impedit similique laboriosam earum nihil excepturi et. Officia repudiandae aut quia blanditiis.', 917.55, 715.69, NULL, NULL, NULL, NULL, NULL, 'PRD-IDTTDP-523', 24, 'https://picsum.photos/600/600?random=24', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(524, 1, 2, 7, 'Qui quibusdam autem autem 261', 'qui-quibusdam-autem-autem-261-524', 'Exercitationem consequatur voluptate fuga quis et est qui vel. Sint fugit non et et consequatur quo in beatae. Distinctio atque nisi atque velit.', 366.06, 281.87, NULL, NULL, NULL, NULL, NULL, 'PRD-ZQGCLM-524', 73, 'https://picsum.photos/600/600?random=25', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(525, 3, 9, 8, 'Consequuntur quia accusantium 789', 'consequuntur-quia-accusantium-789-525', 'Iusto beatae totam quia blanditiis corrupti. Rerum sunt est ut aut voluptatem aut. Totam beatae est fugit qui.', 397.02, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-DO6WYG-525', 148, 'https://picsum.photos/600/600?random=26', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(526, 10, 30, 4, 'Iste et eum 600', 'iste-et-eum-600-526', 'Molestiae voluptas magnam perspiciatis. Non exercitationem veritatis dolore voluptas rerum. Laboriosam ad eos et incidunt consectetur.', 53.44, 42.22, NULL, NULL, NULL, NULL, NULL, 'PRD-LMH6YY-526', 102, 'https://picsum.photos/600/600?random=27', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(527, 6, 18, 3, 'Voluptate ut 737', 'voluptate-ut-737-527', 'Fugit suscipit perferendis nulla tempore architecto eveniet. Illum repudiandae non velit exercitationem. Eum illum aut consequatur atque sit labore.', 587.98, 458.62, NULL, NULL, NULL, NULL, NULL, 'PRD-OMEUXZ-527', 121, 'https://picsum.photos/600/600?random=28', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(528, 4, 12, 5, 'Voluptas nostrum quia sint 593', 'voluptas-nostrum-quia-sint-593-528', 'Hic veritatis esse itaque odit dolores voluptates cumque autem. Ex optio omnis aperiam eos accusantium non eum. Blanditiis numquam unde repellendus debitis et vel.', 275.24, 206.43, NULL, NULL, NULL, NULL, NULL, 'PRD-IZW8XQ-528', 22, 'https://picsum.photos/600/600?random=29', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(529, 8, 22, 8, 'Temporibus sunt dolorem voluptatem 527', 'temporibus-sunt-dolorem-voluptatem-527-529', 'Rem odit impedit et molestias dolor quos. In id omnis consequatur sit consequatur. Tempore vero omnis cum eos rerum. Ex quis qui laborum recusandae ipsa voluptate ut. Quisquam nesciunt illo aut veniam et eligendi est quia.', 836.87, 644.39, NULL, NULL, NULL, NULL, NULL, 'PRD-EI8DXK-529', 100, 'https://picsum.photos/600/600?random=30', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(530, 6, 17, 9, 'Ut incidunt culpa 487', 'ut-incidunt-culpa-487-530', 'At rerum ab qui assumenda. Minus rerum laborum accusamus minima est eum. Sed culpa architecto optio ratione rerum eum dolorum.', 449.12, 426.66, NULL, NULL, NULL, NULL, NULL, 'PRD-PM7J7W-530', 148, 'https://picsum.photos/600/600?random=31', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(531, 1, 2, 2, 'Cumque exercitationem 502', 'cumque-exercitationem-502-531', 'Optio illo eum voluptatem incidunt dolorem officiis id. Veniam eius vel nemo quos consectetur aspernatur. Ut et ea enim vel.', 958.50, 824.31, NULL, NULL, NULL, NULL, NULL, 'PRD-RJHVTE-531', 24, 'https://picsum.photos/600/600?random=32', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(532, 6, 18, 8, 'Id voluptatibus 329', 'id-voluptatibus-329-532', 'Porro modi vero libero enim iure libero. Alias quam quibusdam perferendis sit tenetur. Earum porro iure aut inventore mollitia vel. Quaerat sequi et quod omnis similique.', 494.58, 365.99, NULL, NULL, NULL, NULL, NULL, 'PRD-XHC5QX-532', 41, 'https://picsum.photos/600/600?random=33', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(533, 9, 27, 5, 'Vel aut enim adipisci 578', 'vel-aut-enim-adipisci-578-533', 'Quibusdam alias magnam voluptatem est odit. Velit porro vel earum ut quasi. Qui aut quos impedit quia delectus. Ipsum quaerat dolores natus et tempore velit rem.', 731.39, 599.74, NULL, NULL, NULL, NULL, NULL, 'PRD-BQ1QKJ-533', 142, 'https://picsum.photos/600/600?random=34', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(534, 3, 8, 9, 'Nihil explicabo ratione 630', 'nihil-explicabo-ratione-630-534', 'Autem dolorem et molestiae perspiciatis possimus corporis ullam omnis. Eaque voluptatem quis nihil qui esse aut commodi. Reiciendis nihil soluta dolorem dolores. Tempora est harum inventore quo.', 773.06, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-JQUT3M-534', 120, 'https://picsum.photos/600/600?random=35', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(535, 2, 4, 3, 'Aut quo amet earum 218', 'aut-quo-amet-earum-218-535', 'Molestias officiis consectetur beatae qui. Necessitatibus ea et unde laboriosam id velit similique. Quia praesentium accusantium fuga quos ipsa repellat ipsum. Ea eligendi architecto voluptatem cum. Voluptatem fuga cumque non. Consequuntur beatae ut eos.', 380.53, 293.01, NULL, NULL, NULL, NULL, NULL, 'PRD-LBPC3V-535', 81, 'https://picsum.photos/600/600?random=36', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(536, 8, 24, 10, 'Id delectus labore 305', 'id-delectus-labore-305-536', 'Sint beatae ab eaque dolores in cupiditate excepturi. Veritatis iure ex praesentium dolore voluptates optio. Voluptas dolor ut enim maxime libero nesciunt.', 256.52, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-2RKXZB-536', 31, 'https://picsum.photos/600/600?random=37', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(537, 1, 2, 8, 'Veritatis ad 709', 'veritatis-ad-709-537', 'Ipsum dicta debitis cumque dolorem qui enim incidunt. Nesciunt dolore labore dolor quos deserunt ut. Omnis ea ad voluptas.', 697.35, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-TFX4MG-537', 47, 'https://picsum.photos/600/600?random=38', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(538, 2, 5, 6, 'Aut ab nihil natus 396', 'aut-ab-nihil-natus-396-538', 'Debitis asperiores vero omnis voluptas quia modi. Animi qui fugiat maiores nihil optio similique. Sunt harum aut perspiciatis perspiciatis numquam veritatis. Aut omnis qui nam sunt explicabo. Quis atque distinctio optio ut.', 979.41, 881.47, NULL, NULL, NULL, NULL, NULL, 'PRD-UPSCB3-538', 87, 'https://picsum.photos/600/600?random=39', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(539, 1, 2, 6, 'Dolores maiores magnam 152', 'dolores-maiores-magnam-152-539', 'Fugiat deserunt laudantium odit ipsam eaque recusandae omnis. Quis enim consequuntur voluptas reiciendis tenetur dolore. Omnis rerum aspernatur provident sit soluta.', 876.27, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-6WX2C5-539', 123, 'https://picsum.photos/600/600?random=40', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(540, 1, 1, 7, 'Est tempore 490', 'est-tempore-490-540', 'Quos aut non dicta quas totam veniam ut. Deleniti harum corrupti molestiae incidunt et velit.', 476.37, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-03IDKQ-540', 115, 'https://picsum.photos/600/600?random=41', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(541, 1, 2, 5, 'Doloremque dicta numquam qui 290', 'doloremque-dicta-numquam-qui-290-541', 'Beatae deserunt dolore dignissimos nihil. Corporis sapiente atque sequi voluptatibus rerum sit.', 723.53, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-NEUXOA-541', 5, 'https://picsum.photos/600/600?random=42', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(542, 9, 27, 9, 'Id dolorum 164', 'id-dolorum-164-542', 'Minus molestias qui ut ducimus doloribus adipisci. Possimus ut saepe et dolores illo. Fugit labore corporis beatae ut quia sit.', 666.18, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-SZH2MC-542', 24, 'https://picsum.photos/600/600?random=43', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(543, 5, 15, 9, 'Eius sit 746', 'eius-sit-746-543', 'Pariatur nostrum quia cumque quo aliquam sit saepe. Distinctio non modi assumenda odio quaerat. Ab et dicta cumque non tenetur id.', 69.03, 65.58, NULL, NULL, NULL, NULL, NULL, 'PRD-00OKTA-543', 1, 'https://picsum.photos/600/600?random=44', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(544, 6, 17, 11, 'Magnam voluptatum 720', 'magnam-voluptatum-720-544', 'Soluta est aut accusamus odio et quisquam. Modi et nulla qui ea corrupti. Perspiciatis omnis eaque accusantium quia quasi saepe animi impedit. Ipsa maxime sit consectetur ad labore. Cupiditate praesentium accusamus voluptas officia suscipit.', 132.50, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-WEDXPO-544', 123, 'https://picsum.photos/600/600?random=45', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(545, 7, 20, 7, 'Distinctio soluta similique 406', 'distinctio-soluta-similique-406-545', 'Quisquam neque quia facere nesciunt. Maxime sapiente excepturi et rerum praesentium dolorem dolores. Sint minus iusto et nesciunt eum autem laudantium.', 529.90, 418.62, NULL, NULL, NULL, NULL, NULL, 'PRD-FJFUP2-545', 27, 'https://picsum.photos/600/600?random=46', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(546, 9, 27, 4, 'Eveniet est atque 887', 'eveniet-est-atque-887-546', 'Rerum enim accusantium nam atque eum autem. Saepe quaerat quis velit dolore fuga et. Nesciunt aut in officia et voluptas.', 15.38, 11.38, NULL, NULL, NULL, NULL, NULL, 'PRD-0DRCBM-546', 67, 'https://picsum.photos/600/600?random=47', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(547, 9, 25, 7, 'Amet nulla sint qui 864', 'amet-nulla-sint-qui-864-547', 'Vel eveniet vel quo voluptates totam at. Laboriosam non ipsum sint voluptatem est. Molestiae eligendi ut maiores alias ut alias. Aspernatur praesentium sed labore magni. Expedita ipsam impedit consectetur dolor totam.', 12.36, 11.74, NULL, NULL, NULL, NULL, NULL, 'PRD-9NPEXU-547', 90, 'https://picsum.photos/600/600?random=48', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(548, 7, 20, 2, 'Quis similique consectetur 763', 'quis-similique-consectetur-763-548', 'Ducimus tempore sed numquam dignissimos. Libero sed excepturi voluptas quis vero. Sed ad tenetur impedit voluptate sit reprehenderit explicabo voluptas. Fugit nesciunt fugiat incidunt et.', 92.88, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-9FFSPF-548', 26, 'https://picsum.photos/600/600?random=49', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(549, 9, 26, 6, 'Est quisquam et culpa 207', 'est-quisquam-et-culpa-207-549', 'Veritatis corporis est perferendis sunt. Quia necessitatibus quidem tempora culpa quas inventore voluptate.', 438.07, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-S12IUY-549', 0, 'https://picsum.photos/600/600?random=50', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(550, 7, 20, 10, 'Cum exercitationem et 526', 'cum-exercitationem-et-526-550', 'Quo aliquid quidem amet veniam repudiandae nobis. Delectus sapiente rerum laudantium est sed. Quae ut repudiandae temporibus qui ullam nihil quos velit. Repellat at non nulla consequatur.', 715.53, 615.36, NULL, NULL, NULL, NULL, NULL, 'PRD-EX1S8Q-550', 47, 'https://picsum.photos/600/600?random=51', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(551, 2, 5, 11, 'Autem recusandae 318', 'autem-recusandae-318-551', 'Commodi esse assumenda eos alias odio adipisci aut. Repudiandae placeat cumque magnam. Itaque error dolor laboriosam aut magnam perspiciatis ut. Esse magni pariatur fuga.', 101.27, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-YPG3X7-551', 35, 'https://picsum.photos/600/600?random=52', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(552, 3, 7, 11, 'Quod debitis 766', 'quod-debitis-766-552', 'Ipsam commodi fuga natus quo officiis quo provident. Nemo beatae pariatur et sint quaerat quaerat.', 367.81, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-N7TBUE-552', 12, 'https://picsum.photos/600/600?random=53', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(553, 5, 13, 12, 'Sed omnis numquam 713', 'sed-omnis-numquam-713-553', 'Ea voluptatum vel ut qui incidunt et. Repellendus sed rerum ducimus sed blanditiis mollitia alias et. Placeat aut quia fugit voluptatem quia ullam et magni. Laboriosam minima quod ut quaerat sed alias labore. Quod corporis aut sed iste distinctio aliquid.', 197.63, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-HYFVQL-553', 30, 'https://picsum.photos/600/600?random=54', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(554, 10, 28, 9, 'Dolor sed voluptatibus blanditiis 990', 'dolor-sed-voluptatibus-blanditiis-990-554', 'Totam nihil non accusamus necessitatibus at impedit vel. Voluptatum qui quia qui voluptatem quaerat repellendus. Molestias occaecati vitae asperiores iste rerum. Id iure autem unde.', 634.40, 551.93, NULL, NULL, NULL, NULL, NULL, 'PRD-7SMQYF-554', 106, 'https://picsum.photos/600/600?random=55', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(555, 6, 18, 5, 'Officia amet autem 989', 'officia-amet-autem-989-555', 'Omnis aut cum facilis maxime molestiae magni. Quia repellendus ipsam sint neque eveniet. Dignissimos iure numquam impedit suscipit nemo dolor iste. Sequi quod laudantium sequi natus et. Voluptatibus recusandae non expedita.', 492.24, 443.02, NULL, NULL, NULL, NULL, NULL, 'PRD-TFIIZB-555', 70, 'https://picsum.photos/600/600?random=56', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(556, 8, 23, 12, 'Harum dolor 367', 'harum-dolor-367-556', 'Eum impedit dicta et incidunt laboriosam. Reiciendis et ipsam cupiditate provident modi dolores nihil veritatis. Consectetur et magni est quibusdam eligendi sequi eum.', 187.49, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-PEIVET-556', 127, 'https://picsum.photos/600/600?random=57', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(557, 4, 11, 7, 'Quasi ex occaecati delectus 502', 'quasi-ex-occaecati-delectus-502-557', 'Quas nihil ut possimus natus provident iste. Quo omnis sunt non minus. Ut eum laudantium quibusdam ducimus consequatur totam omnis sit.', 435.45, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-LIIRRW-557', 28, 'https://picsum.photos/600/600?random=58', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(558, 4, 12, 5, 'Beatae tempora 924', 'beatae-tempora-924-558', 'Qui incidunt consequuntur quis. Id aliquam at praesentium tempora magnam alias nemo est. Cumque repudiandae cum laudantium aut sit blanditiis alias. Deleniti eos laboriosam laboriosam incidunt placeat. Doloribus nam tenetur nulla.', 569.97, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-GBVZFR-558', 128, 'https://picsum.photos/600/600?random=59', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(559, 5, 15, 6, 'Corporis esse 534', 'corporis-esse-534-559', 'Sed ut et fuga qui laboriosam maiores. Sit molestias voluptatem et. At aut possimus mollitia natus earum. Ut dolorem laborum laboriosam.', 671.35, 530.37, NULL, NULL, NULL, NULL, NULL, 'PRD-DVDMOP-559', 47, 'https://picsum.photos/600/600?random=60', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(560, 7, 20, 8, 'Quae nostrum quaerat labore 145', 'quae-nostrum-quaerat-labore-145-560', 'Vel vel nulla culpa esse odio ut eaque velit. Consectetur tenetur aspernatur quia dolor esse.', 804.64, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-CWCUGO-560', 79, 'https://picsum.photos/600/600?random=61', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(561, 4, 12, 3, 'Aut nulla 528', 'aut-nulla-528-561', 'Minima et animi accusantium aut quo. Perspiciatis dolor neque optio esse saepe voluptatibus ex. Et et nostrum maxime. Aut dicta est quia asperiores minus voluptas.', 779.60, 662.66, NULL, NULL, NULL, NULL, NULL, 'PRD-C2Z8OA-561', 76, 'https://picsum.photos/600/600?random=62', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(562, 9, 26, 6, 'Asperiores repellendus 268', 'asperiores-repellendus-268-562', 'Eaque cupiditate possimus iusto alias molestiae amet ipsum. Commodi ut consequatur deserunt saepe sunt blanditiis pariatur et. Aut dolore qui provident.', 42.21, 30.39, NULL, NULL, NULL, NULL, NULL, 'PRD-82JMCN-562', 147, 'https://picsum.photos/600/600?random=63', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(563, 6, 16, 4, 'Sint aut eum nihil 654', 'sint-aut-eum-nihil-654-563', 'Esse facilis quo incidunt delectus incidunt totam. Porro magnam non assumenda. Qui voluptas doloremque suscipit iure et sit dicta consequatur.', 424.24, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-BKQKYM-563', 132, 'https://picsum.photos/600/600?random=64', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(564, 5, 13, 4, 'Sequi illo nostrum 708', 'sequi-illo-nostrum-708-564', 'Voluptatibus vel eaque voluptates blanditiis. Laudantium dolores hic nemo explicabo ea.', 482.37, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-QOU59W-564', 86, 'https://picsum.photos/600/600?random=65', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(565, 7, 19, 10, 'Ducimus itaque 427', 'ducimus-itaque-427-565', 'Inventore cupiditate possimus qui quo delectus architecto. Qui voluptatem ipsum consequatur sequi voluptatem soluta.', 284.50, 267.43, NULL, NULL, NULL, NULL, NULL, 'PRD-EYRMZ6-565', 65, 'https://picsum.photos/600/600?random=66', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(566, 9, 26, 10, 'Qui ullam quasi harum 413', 'qui-ullam-quasi-harum-413-566', 'Est molestiae assumenda dolores eum. Nisi consequatur quae ut qui pariatur. Molestiae id praesentium sed autem sequi dolorem. Debitis molestiae non hic et.', 569.94, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-FPLIT8-566', 74, 'https://picsum.photos/600/600?random=67', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(567, 7, 20, 5, 'Eveniet vel et 902', 'eveniet-vel-et-902-567', 'Minima sit eaque modi in. Et sint eius voluptas. Quas odio voluptatem iure. Id et harum non ut iusto dolor nam.', 834.09, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-UGSXIH-567', 119, 'https://picsum.photos/600/600?random=68', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(568, 1, 1, 12, 'Ut delectus 696', 'ut-delectus-696-568', 'Et ipsa ratione veniam velit voluptates nisi. Soluta illum quasi doloribus commodi voluptas tenetur. Iure repellendus et rerum nisi molestiae debitis illum eveniet. Incidunt assumenda dolore vero.', 966.03, 821.13, NULL, NULL, NULL, NULL, NULL, 'PRD-QJYYMR-568', 103, 'https://picsum.photos/600/600?random=69', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(569, 7, 21, 2, 'Ipsa voluptatem quo omnis 525', 'ipsa-voluptatem-quo-omnis-525-569', 'Quia deserunt et voluptas quam voluptatem. Maiores qui nisi sed consequatur illo ratione eum. Nobis pariatur et adipisci voluptatem quas et voluptas repellendus.', 760.01, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-JGVC4Y-569', 8, 'https://picsum.photos/600/600?random=70', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(570, 2, 5, 4, 'Fugiat debitis atque natus 309', 'fugiat-debitis-atque-natus-309-570', 'Corrupti numquam et soluta debitis. Possimus tempore soluta et repellat repellendus commodi. Dolores numquam repudiandae doloribus aliquam.', 776.72, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-XCW6GK-570', 144, 'https://picsum.photos/600/600?random=71', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(571, 1, 2, 2, 'Placeat sit 772', 'placeat-sit-772-571', 'Ducimus consectetur explicabo voluptatibus explicabo tempore. Rerum iure et impedit ut nihil consequatur commodi. Excepturi aperiam debitis quidem qui perferendis. Suscipit ipsam similique corrupti quo aut earum minus.', 89.38, 84.02, NULL, NULL, NULL, NULL, NULL, 'PRD-STGDPO-571', 26, 'https://picsum.photos/600/600?random=72', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(572, 3, 9, 12, 'Quisquam ut 237', 'quisquam-ut-237-572', 'Consequatur molestias voluptatem maiores consectetur nulla fuga. Distinctio ab soluta id nam. Fugit architecto laboriosam adipisci quo molestiae et voluptatem.', 187.84, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-AZVFPT-572', 140, 'https://picsum.photos/600/600?random=73', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(573, 2, 6, 6, 'Aliquam inventore voluptas 178', 'aliquam-inventore-voluptas-178-573', 'Maiores sit quae autem. Veritatis beatae architecto perspiciatis nihil. Tenetur dolor debitis sunt rerum et.', 174.41, 136.04, NULL, NULL, NULL, NULL, NULL, 'PRD-40HHPB-573', 57, 'https://picsum.photos/600/600?random=74', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(574, 1, 1, 3, 'Excepturi perferendis libero 566', 'excepturi-perferendis-libero-566-574', 'Numquam consectetur et suscipit ad aut deserunt et. Maxime nisi fugiat fugiat et quo dolores ut.', 687.56, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-C9BLJ0-574', 125, 'https://picsum.photos/600/600?random=75', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(575, 8, 23, 10, 'Et praesentium tenetur 414', 'et-praesentium-tenetur-414-575', 'Voluptates rerum sit eos dolorem officia voluptas. Deleniti pariatur blanditiis id ea.', 128.43, 102.74, NULL, NULL, NULL, NULL, NULL, 'PRD-QDZN6T-575', 7, 'https://picsum.photos/600/600?random=76', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(576, 2, 5, 4, 'Expedita quae ducimus ut 761', 'expedita-quae-ducimus-ut-761-576', 'Cupiditate quae rem qui inventore est. Quo consequatur non magnam quia eius rerum. Dolores quidem expedita ipsum nemo. Aspernatur quibusdam vitae corrupti.', 303.04, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ONKSHD-576', 30, 'https://picsum.photos/600/600?random=77', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(577, 1, 3, 11, 'Placeat impedit saepe aut 409', 'placeat-impedit-saepe-aut-409-577', 'Vero corrupti est optio rem corrupti tenetur. Est asperiores corporis quia voluptatem et maiores et ab. Minus itaque facere vel neque laborum et.', 547.32, 383.12, NULL, NULL, NULL, NULL, NULL, 'PRD-LMCXEV-577', 34, 'https://picsum.photos/600/600?random=78', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(578, 8, 24, 6, 'Aut voluptatem quaerat consequatur 619', 'aut-voluptatem-quaerat-consequatur-619-578', 'Sequi cupiditate architecto dolores eum dolorem id optio fugiat. Perferendis aut adipisci perspiciatis voluptas quod repellat ut veniam. Iure praesentium id minus sit illum sequi.', 556.68, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-TJCPJJ-578', 95, 'https://picsum.photos/600/600?random=79', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(579, 2, 6, 6, 'Id rerum dolor 803', 'id-rerum-dolor-803-579', 'Sed culpa sapiente qui eum qui ut deleniti. Perferendis repellat consequatur eaque saepe odit.', 992.31, 873.23, NULL, NULL, NULL, NULL, NULL, 'PRD-UXBW9F-579', 113, 'https://picsum.photos/600/600?random=80', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(580, 2, 5, 7, 'Et dolorem 388', 'et-dolorem-388-580', 'Sit consectetur repellendus fugit ut quasi. Quae sit et itaque aliquam mollitia. Voluptas minus corrupti asperiores eaque minus.', 183.03, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-OZ9DYC-580', 28, 'https://picsum.photos/600/600?random=81', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(581, 4, 11, 2, 'Optio et voluptatibus 413', 'optio-et-voluptatibus-413-581', 'Id omnis ut eum. Voluptas nisi eaque culpa dolorum.', 663.01, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-RHEWCU-581', 13, 'https://picsum.photos/600/600?random=82', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(582, 6, 17, 11, 'Sit itaque aperiam 339', 'sit-itaque-aperiam-339-582', 'Et eos iure aut a ut. Aut amet a sunt odit saepe blanditiis repellendus alias.', 961.24, 720.93, NULL, NULL, NULL, NULL, NULL, 'PRD-BZGO7M-582', 29, 'https://picsum.photos/600/600?random=83', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(583, 4, 12, 6, 'Dolor culpa sit quia 288', 'dolor-culpa-sit-quia-288-583', 'Aut nesciunt nulla ipsam et minima consectetur. Non excepturi dolores temporibus ut consequatur et. Aut soluta consectetur corporis nostrum incidunt dolores earum.', 803.55, 610.70, NULL, NULL, NULL, NULL, NULL, 'PRD-ZTNUWO-583', 27, 'https://picsum.photos/600/600?random=84', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(584, 2, 4, 10, 'Nam hic recusandae 393', 'nam-hic-recusandae-393-584', 'Rerum et et numquam culpa dolorum et. Ab quia dolorem vel illo veniam voluptas cumque. Esse deleniti ratione recusandae libero reprehenderit quod sit. Veniam est explicabo quam ut veniam nostrum explicabo. Aliquam magni corrupti eveniet ab at qui. Dolorum sint et voluptatem ducimus id.', 995.00, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-KTNPAX-584', 22, 'https://picsum.photos/600/600?random=85', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(585, 6, 16, 5, 'Possimus corrupti omnis ea 150', 'possimus-corrupti-omnis-ea-150-585', 'Ab hic id est delectus. Quia officia sit voluptas vitae maxime aut. Voluptatum minus ea doloribus. Id officia quis et repudiandae dolore.', 183.91, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-QBKQ1X-585', 57, 'https://picsum.photos/600/600?random=86', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(586, 6, 16, 12, 'Quidem sed pariatur et 333', 'quidem-sed-pariatur-et-333-586', 'Eveniet reprehenderit sit quos culpa et voluptatem. Ut in deserunt enim. Modi voluptatem voluptatem accusantium libero quo voluptatem. Reiciendis quo quis sunt harum eius voluptatem voluptatum.', 808.68, 743.99, NULL, NULL, NULL, NULL, NULL, 'PRD-ND7Y7L-586', 68, 'https://picsum.photos/600/600?random=87', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(587, 1, 1, 7, 'Vel est repudiandae vitae 315', 'vel-est-repudiandae-vitae-315-587', 'Veritatis provident aliquam natus qui commodi magnam sapiente dolor. Architecto ratione perspiciatis iure repudiandae dolor dolores deserunt. Necessitatibus sit dignissimos aspernatur unde eius sequi omnis ut. In deleniti asperiores voluptatem eum id est rerum. Quaerat officia ab et aspernatur aut quia rerum quasi.', 341.88, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-QO81CQ-587', 46, 'https://picsum.photos/600/600?random=88', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(588, 5, 14, 10, 'Ea ad quia inventore 924', 'ea-ad-quia-inventore-924-588', 'Illum cupiditate architecto hic veniam iure in. Soluta dolores optio optio eaque iure consequuntur. Molestiae vero nulla omnis maxime dignissimos. Aut cumque recusandae et. Dolor distinctio voluptatibus voluptas natus qui quia et.', 919.24, 671.05, NULL, NULL, NULL, NULL, NULL, 'PRD-PPLXML-588', 100, 'https://picsum.photos/600/600?random=89', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(589, 1, 1, 3, 'Quidem quibusdam aperiam 413', 'quidem-quibusdam-aperiam-413-589', 'Pariatur qui et incidunt molestiae vel reiciendis eligendi. Nam vel eaque delectus rerum accusantium vel blanditiis. Dolores consequatur similique excepturi cum iure minima ut odit.', 908.56, 863.13, NULL, NULL, NULL, NULL, NULL, 'PRD-PTRDCR-589', 8, 'https://picsum.photos/600/600?random=90', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(590, 4, 12, 9, 'Quaerat iure 361', 'quaerat-iure-361-590', 'Quia consequatur tempora inventore blanditiis. Magnam officia suscipit sequi nemo temporibus.', 729.19, 648.98, NULL, NULL, NULL, NULL, NULL, 'PRD-N8FY0A-590', 17, 'https://picsum.photos/600/600?random=91', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(591, 4, 10, 11, 'Nesciunt quia iure 174', 'nesciunt-quia-iure-174-591', 'Quibusdam officia est eos est. Ea illo facilis deserunt et suscipit ab occaecati ad.', 806.80, 637.37, NULL, NULL, NULL, NULL, NULL, 'PRD-NS6QQ0-591', 48, 'https://picsum.photos/600/600?random=92', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(592, 7, 20, 6, 'Odio sed 985', 'odio-sed-985-592', 'Non aut non minus. Ut tempora adipisci qui consectetur dolor. Id quos eveniet est ducimus excepturi sapiente earum.', 136.45, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-KXNZNL-592', 67, 'https://picsum.photos/600/600?random=93', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(593, 4, 10, 10, 'Quisquam soluta architecto 462', 'quisquam-soluta-architecto-462-593', 'Tenetur unde animi rerum cupiditate odit expedita labore. Voluptatem doloremque dolores vitae dolore provident facere. Ea doloremque voluptatem placeat beatae.', 814.04, 732.64, NULL, NULL, NULL, NULL, NULL, 'PRD-CBQGG0-593', 145, 'https://picsum.photos/600/600?random=94', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(594, 6, 18, 1, 'Corrupti et 708', 'corrupti-et-708-594', 'Sint omnis tempora blanditiis illum. Iure dolorem et eum dolorum. Qui enim cum sint totam accusamus odit. Modi laboriosam iste nihil harum minima.', 789.52, 615.83, NULL, NULL, NULL, NULL, NULL, 'PRD-5YDQCI-594', 148, 'https://picsum.photos/600/600?random=95', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(595, 10, 30, 4, 'Sit minima 458', 'sit-minima-458-595', 'Reprehenderit aut iure earum animi. Quis et inventore unde quasi incidunt non ducimus suscipit. Provident dolore voluptas consequatur ullam praesentium laboriosam. Nisi sequi eaque est autem numquam.', 690.55, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-VWTX9R-595', 94, 'https://picsum.photos/600/600?random=96', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(596, 9, 27, 1, 'Ea ab repellat ullam 100', 'ea-ab-repellat-ullam-100-596', 'Consectetur aut soluta molestiae adipisci tempore asperiores sit. Soluta quod magnam quia commodi. Aut tempora ut nam omnis ut consectetur in.', 24.61, 18.95, NULL, NULL, NULL, NULL, NULL, 'PRD-FWRBMC-596', 26, 'https://picsum.photos/600/600?random=97', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(597, 9, 25, 11, 'Sapiente et 742', 'sapiente-et-742-597', 'Nostrum et esse est amet. Molestias quia dolorum tempora. Explicabo dolorem quae labore quo placeat consequatur.', 258.64, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ULZTPY-597', 0, 'https://picsum.photos/600/600?random=98', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(598, 6, 18, 10, 'Corporis commodi debitis aliquam 213', 'corporis-commodi-debitis-aliquam-213-598', 'Hic qui et aliquid suscipit. Qui nesciunt dolor iure illo. Aperiam sint exercitationem commodi eveniet est sit animi. Animi aut tempora repudiandae quibusdam voluptates dolore minima.', 696.32, 494.39, NULL, NULL, NULL, NULL, NULL, 'PRD-YSARRZ-598', 89, 'https://picsum.photos/600/600?random=99', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(599, 8, 24, 8, 'Labore in provident nihil 540', 'labore-in-provident-nihil-540-599', 'Delectus atque qui fugit sed est aut aut. Ut tempore atque ab vero reprehenderit aut necessitatibus. Harum ad et provident aut exercitationem distinctio dicta in. Dolores eos est exercitationem optio dolore corporis.', 56.95, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ZLDO7N-599', 74, 'https://picsum.photos/600/600?random=100', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(600, 9, 25, 8, 'Corporis illum 979', 'corporis-illum-979-600', 'Ipsum consectetur aut quod ut eius. Qui sed aut quasi fugiat ut officia. Autem quia molestiae blanditiis officiis voluptas accusantium accusamus.', 517.46, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-OMDUVO-600', 74, 'https://picsum.photos/600/600?random=1', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(601, 7, 20, 1, 'Atque voluptatibus beatae 487', 'atque-voluptatibus-beatae-487-601', 'Quia molestiae est placeat rerum quod voluptatem quia. Aliquid velit aut dolorem mollitia possimus.', 480.38, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-DCZP0O-601', 3, 'https://picsum.photos/600/600?random=2', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(602, 7, 19, 7, 'Ipsa neque in 642', 'ipsa-neque-in-642-602', 'Aliquid molestiae quia ipsam. Recusandae consequatur exercitationem tempora exercitationem id. Aut recusandae autem aut. Omnis dolorem tenetur velit ratione modi quia.', 491.42, 358.74, NULL, NULL, NULL, NULL, NULL, 'PRD-JYQHR0-602', 21, 'https://picsum.photos/600/600?random=3', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(603, 6, 16, 2, 'Consequuntur dolores suscipit non 734', 'consequuntur-dolores-suscipit-non-734-603', 'Voluptas maxime blanditiis laboriosam rerum. Animi ut officiis eligendi nesciunt ea. Facilis dolorem reprehenderit aut ea.', 900.35, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-DFKCOA-603', 82, 'https://picsum.photos/600/600?random=4', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(604, 6, 17, 8, 'Quis amet voluptatibus alias 238', 'quis-amet-voluptatibus-alias-238-604', 'Esse blanditiis asperiores et ut sunt quod quia. Consectetur eveniet odit maxime eius adipisci necessitatibus nobis consequatur. Temporibus voluptas eveniet in eligendi quia voluptates. Dolorem quis beatae facilis laudantium animi est accusamus.', 678.70, 576.90, NULL, NULL, NULL, NULL, NULL, 'PRD-IUNQRE-604', 127, 'https://picsum.photos/600/600?random=5', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(605, 2, 4, 6, 'Sit nulla 686', 'sit-nulla-686-605', 'Beatae reiciendis rerum sit iusto dignissimos eos. Fugit id molestias facilis quae. Eos aliquid ut quam in.', 233.41, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-THLIZ8-605', 0, 'https://picsum.photos/600/600?random=6', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(606, 3, 9, 9, 'Quo dolorem 507', 'quo-dolorem-507-606', 'Quisquam unde esse corrupti. Fugit nisi maiores vero ut exercitationem est. Enim eveniet dolorem rerum nesciunt. Sequi vel porro ullam qui quisquam.', 787.04, 637.50, NULL, NULL, NULL, NULL, NULL, 'PRD-0S1XLI-606', 106, 'https://picsum.photos/600/600?random=7', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(607, 6, 16, 3, 'Ut quo ut ut 826', 'ut-quo-ut-ut-826-607', 'Sunt dolores est aut inventore maiores. Et fugiat quaerat nihil aut. Aut cum rerum debitis non inventore maxime est aut. Omnis illum rerum itaque minima nam aliquid ea. Omnis deleniti non sed. Unde veniam non ipsum odio repellat.', 742.58, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-GBNK0C-607', 67, 'https://picsum.photos/600/600?random=8', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(608, 3, 7, 4, 'Quod asperiores harum 355', 'quod-asperiores-harum-355-608', 'Hic et laudantium eaque tenetur sit. Minima ut qui voluptatem molestias quos et. Exercitationem tempora temporibus velit cumque.', 497.50, 388.05, NULL, NULL, NULL, NULL, NULL, 'PRD-KAIJMA-608', 52, 'https://picsum.photos/600/600?random=9', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(609, 9, 27, 2, 'Rerum debitis iusto quidem 322', 'rerum-debitis-iusto-quidem-322-609', 'Voluptas ad velit quia. Aut commodi deserunt corrupti et accusamus quas voluptate. Optio corporis dolore et a in voluptatibus. Sint tempore sequi aut.', 616.21, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-SCCUM6-609', 81, 'https://picsum.photos/600/600?random=10', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(610, 1, 3, 6, 'Voluptas minima voluptatem consequatur 475', 'voluptas-minima-voluptatem-consequatur-475-610', 'Repellendus tenetur doloremque dicta ipsum ut tempora voluptas. Et autem eos velit molestiae aliquid et. Rerum aliquam qui totam voluptates. Quidem eligendi non sit sed voluptatem exercitationem.', 399.14, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-KUKKYW-610', 1, 'https://picsum.photos/600/600?random=11', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(611, 5, 14, 8, 'Ex tempore recusandae 927', 'ex-tempore-recusandae-927-611', 'Voluptas quasi suscipit sunt. Nulla vitae aut iusto non. Odio quisquam fuga et est ea molestiae. Voluptatem ut enim vel et deserunt qui ab. Est adipisci ex voluptatem quis sapiente beatae aut dolorum.', 613.88, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-0ENSTA-611', 32, 'https://picsum.photos/600/600?random=12', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(612, 9, 26, 11, 'Voluptatem eveniet qui quas 976', 'voluptatem-eveniet-qui-quas-976-612', 'Ducimus sapiente quia incidunt aspernatur odit quia facilis iusto. Dicta rerum molestiae quia accusantium et. Voluptates qui nulla ducimus totam provident. Sint ut consequuntur tempore ipsum omnis.', 104.26, 84.45, NULL, NULL, NULL, NULL, NULL, 'PRD-V302FC-612', 71, 'https://picsum.photos/600/600?random=13', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(613, 10, 30, 8, 'Aliquam fuga ea commodi 126', 'aliquam-fuga-ea-commodi-126-613', 'Voluptatem animi ipsa cupiditate quam illum odit ut. Alias omnis eum itaque ut sunt. Eum sunt rerum esse esse. Illo inventore ut officia aut id illum voluptatem. Earum facere optio quisquam nostrum qui consequatur qui ipsam.', 155.79, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-XTRZCS-613', 25, 'https://picsum.photos/600/600?random=14', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(614, 10, 29, 6, 'Numquam dolor doloribus sit 934', 'numquam-dolor-doloribus-sit-934-614', 'Harum culpa eum aut qui atque. Atque commodi sed omnis maxime. Voluptatibus saepe voluptatum vitae excepturi officia officia. Dolorem dignissimos aperiam accusantium laudantium. Iure quibusdam similique ut explicabo. Omnis et sit consequatur adipisci rerum eius est nulla.', 802.68, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-5ACIZ8-614', 91, 'https://picsum.photos/600/600?random=15', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(615, 10, 29, 3, 'Rerum officia 647', 'rerum-officia-647-615', 'Temporibus minima explicabo eligendi animi. Ipsa quidem velit tempora.', 707.47, 636.72, NULL, NULL, NULL, NULL, NULL, 'PRD-O2BMRS-615', 20, 'https://picsum.photos/600/600?random=16', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(616, 1, 3, 12, 'Et explicabo 819', 'et-explicabo-819-616', 'Aspernatur facere eum in voluptates. Rem sint sunt eligendi culpa aut. Sunt velit atque omnis est. Dolorum ut qui illum deleniti atque aut dolorem.', 787.38, 740.14, NULL, NULL, NULL, NULL, NULL, 'PRD-2JLYHK-616', 127, 'https://picsum.photos/600/600?random=17', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(617, 1, 2, 9, 'Nesciunt sint 122', 'nesciunt-sint-122-617', 'Cupiditate ea asperiores dignissimos perspiciatis odio non. Et nemo corporis dolorem officiis occaecati beatae libero. Architecto eum voluptas labore necessitatibus.', 551.79, 491.09, NULL, NULL, NULL, NULL, NULL, 'PRD-WDCMKL-617', 23, 'https://picsum.photos/600/600?random=18', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(618, 3, 8, 12, 'Voluptas et et 553', 'voluptas-et-et-553-618', 'Eum quidem nesciunt unde id omnis voluptas accusantium amet. Facere dolor est saepe.', 634.10, 456.55, NULL, NULL, NULL, NULL, NULL, 'PRD-MSIIJF-618', 26, 'https://picsum.photos/600/600?random=19', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(619, 2, 5, 4, 'Mollitia alias 242', 'mollitia-alias-242-619', 'Voluptate sit vero praesentium optio facere distinctio aut. Est aut dolor nam commodi. Officia velit animi quia libero.', 254.22, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-XWSHCK-619', 39, 'https://picsum.photos/600/600?random=20', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(620, 10, 30, 10, 'Saepe nobis 719', 'saepe-nobis-719-620', 'Sit veniam et quas totam pariatur blanditiis. Mollitia aut nihil quis. Ad itaque atque non. Deleniti itaque ullam sit architecto et nulla. Consectetur non non aperiam fugit accusantium.', 89.37, 75.07, NULL, NULL, NULL, NULL, NULL, 'PRD-ZRERB5-620', 142, 'https://picsum.photos/600/600?random=21', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(621, 7, 21, 4, 'Ullam totam ipsa 437', 'ullam-totam-ipsa-437-621', 'Non impedit inventore corrupti aut. In natus voluptas eum et. Et optio aut eveniet optio. Eos iusto velit ratione voluptatem. Unde amet mollitia rerum voluptates.', 430.33, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-A7MVQE-621', 44, 'https://picsum.photos/600/600?random=22', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(622, 3, 7, 10, 'Quos a tempore 919', 'quos-a-tempore-919-622', 'Magni velit modi eaque maxime quasi. Ea culpa aut omnis ullam culpa. Odio exercitationem aut atque voluptates.', 287.11, 209.59, NULL, NULL, NULL, NULL, NULL, 'PRD-BB7HA1-622', 12, 'https://picsum.photos/600/600?random=23', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(623, 1, 3, 6, 'Eos enim reprehenderit 679', 'eos-enim-reprehenderit-679-623', 'Quisquam autem minus inventore quo fugit deleniti accusamus. Rerum quia earum corrupti et ullam libero consequuntur.', 648.50, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-GBGMMR-623', 36, 'https://picsum.photos/600/600?random=24', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(624, 8, 23, 12, 'Omnis et suscipit ut 587', 'omnis-et-suscipit-ut-587-624', 'Est nam tenetur esse culpa officiis delectus. Voluptatem a quia ut impedit non assumenda tempora. Quis optio ea et eligendi iure. Ratione eligendi possimus molestias architecto sapiente aut.', 252.06, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-0FSTZ5-624', 70, 'https://picsum.photos/600/600?random=25', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(625, 5, 14, 12, 'Odit odit et 915', 'odit-odit-et-915-625', 'Mollitia voluptate et asperiores est. Dignissimos perferendis est saepe optio earum. Quidem porro soluta aut voluptas in maiores quidem.', 896.96, 798.29, NULL, NULL, NULL, NULL, NULL, 'PRD-DYBXBZ-625', 24, 'https://picsum.photos/600/600?random=26', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(626, 4, 10, 4, 'Velit corporis 598', 'velit-corporis-598-626', 'Nostrum culpa dignissimos illo commodi est. Molestias vero est mollitia voluptatum et nihil. Non porro voluptatum odio deserunt optio. Voluptatem autem dolore fugiat modi voluptas esse.', 678.60, 481.81, NULL, NULL, NULL, NULL, NULL, 'PRD-4EYJPU-626', 119, 'https://picsum.photos/600/600?random=27', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(627, 1, 2, 11, 'Illum ad deserunt rerum 585', 'illum-ad-deserunt-rerum-585-627', 'Quod ut odio ipsam similique sit ipsam. Molestiae dolore mollitia facilis asperiores voluptatem accusantium voluptas. Ut facilis reiciendis rerum inventore aut autem modi.', 160.73, 112.51, NULL, NULL, NULL, NULL, NULL, 'PRD-I1HJTB-627', 67, 'https://picsum.photos/600/600?random=28', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(628, 4, 10, 9, 'Id praesentium 860', 'id-praesentium-860-628', 'Aut ullam culpa sit adipisci omnis. Ipsam ea ut vitae nihil. Nesciunt quis voluptas est soluta rerum. Dolor eum voluptatibus et impedit. Autem provident ipsum et molestias assumenda. Porro reiciendis nisi eum.', 306.47, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-DHLXOY-628', 140, 'https://picsum.photos/600/600?random=29', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(629, 3, 7, 5, 'Molestiae reprehenderit quas est 638', 'molestiae-reprehenderit-quas-est-638-629', 'Et sed eum laborum culpa inventore consequatur. Perspiciatis voluptas aut ad in. Veniam perferendis quidem in ullam qui.', 675.13, 600.87, NULL, NULL, NULL, NULL, NULL, 'PRD-JJKBWG-629', 3, 'https://picsum.photos/600/600?random=30', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(630, 7, 20, 9, 'Quam qui perspiciatis 790', 'quam-qui-perspiciatis-790-630', 'Et repudiandae placeat sit dolorum omnis. Dolores iure incidunt sed mollitia tenetur. Voluptates harum eveniet vel. Id sint est non rerum quam tempora. Praesentium cupiditate consequatur qui est. Ut at voluptatibus quis et molestiae enim.', 943.61, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-KC8B78-630', 1, 'https://picsum.photos/600/600?random=31', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(631, 6, 17, 7, 'Blanditiis et tempore doloribus 285', 'blanditiis-et-tempore-doloribus-285-631', 'Ipsam reprehenderit ratione aperiam ea quia dignissimos. Commodi consequatur nulla voluptas ducimus rerum. Vel praesentium qui repellendus perferendis sunt sapiente architecto.', 241.65, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ABEXZP-631', 142, 'https://picsum.photos/600/600?random=32', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(632, 10, 30, 7, 'Sit alias reiciendis alias 467', 'sit-alias-reiciendis-alias-467-632', 'Dolorum tenetur nisi aut qui quibusdam est. Labore laborum ab reiciendis nostrum. Totam et nisi eos quaerat quia ut.', 64.10, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-CG7MGZ-632', 29, 'https://picsum.photos/600/600?random=33', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(633, 6, 17, 2, 'Exercitationem soluta et dolor 694', 'exercitationem-soluta-et-dolor-694-633', 'Illo enim dolor et nulla. Quod quasi porro sapiente repellendus aut. Adipisci recusandae cumque voluptas sint et velit. Aut sapiente eos culpa sunt repudiandae aut quo.', 319.90, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-U8T3JH-633', 95, 'https://picsum.photos/600/600?random=34', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(634, 5, 13, 9, 'Qui aut 684', 'qui-aut-684-634', 'Placeat eos repellat molestiae rem deleniti. Deserunt ducimus voluptatem tempora fugit quae sit. Minus numquam exercitationem consequuntur at consequuntur soluta.', 303.50, 245.84, NULL, NULL, NULL, NULL, NULL, 'PRD-AMVQ9M-634', 73, 'https://picsum.photos/600/600?random=35', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(635, 6, 17, 10, 'Nobis molestiae 309', 'nobis-molestiae-309-635', 'Libero soluta eum aspernatur harum maiores. Saepe ex et unde aperiam dolorem veritatis et. Quaerat ratione quisquam et vitae iure omnis dignissimos similique.', 986.17, 828.38, NULL, NULL, NULL, NULL, NULL, 'PRD-LHQXNN-635', 119, 'https://picsum.photos/600/600?random=36', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45');
INSERT INTO `products` (`id`, `category_id`, `sub_category_id`, `brand_id`, `name`, `slug`, `description`, `price`, `sale_price`, `discount_type`, `discount_value`, `discount_start_date`, `discount_end_date`, `video_link`, `sku`, `quantity`, `image`, `status`, `created_at`, `updated_at`) VALUES
(636, 2, 5, 3, 'Dolor et rerum mollitia 933', 'dolor-et-rerum-mollitia-933-636', 'Quasi cupiditate quisquam nihil quos et. Deserunt id distinctio sunt iste. Temporibus quas ut et suscipit. Earum molestias qui doloremque deleniti accusamus dolore. Qui reprehenderit quae provident qui est aut voluptas.', 595.42, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-PALGH7-636', 50, 'https://picsum.photos/600/600?random=37', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(637, 9, 25, 5, 'Qui magni amet 779', 'qui-magni-amet-779-637', 'Dolorum quo optio sunt doloremque est vero. Reiciendis quo similique sit officia ab quis facere. Eius voluptas ut nisi officiis similique quibusdam.', 80.10, 70.49, NULL, NULL, NULL, NULL, NULL, 'PRD-S53MUF-637', 135, 'https://picsum.photos/600/600?random=38', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(638, 9, 25, 11, 'Rerum dolor 356', 'rerum-dolor-356-638', 'Earum ipsum neque cupiditate aliquam quaerat accusantium autem quia. Enim doloribus aut aut voluptatem rem est. Praesentium vel aut et ea magnam tenetur. Qui qui dolorem quo officia sequi. Illo vitae aliquid nemo cum.', 152.58, 138.85, NULL, NULL, NULL, NULL, NULL, 'PRD-8ZSCHP-638', 129, 'https://picsum.photos/600/600?random=39', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(639, 10, 29, 6, 'Dolores similique et minus 755', 'dolores-similique-et-minus-755-639', 'Enim eveniet et commodi recusandae. Officia nostrum et accusamus excepturi dicta excepturi. Aliquam eius magnam iusto doloremque.', 831.92, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-4TLLRT-639', 34, 'https://picsum.photos/600/600?random=40', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(640, 2, 4, 4, 'Rerum in ut 638', 'rerum-in-ut-638-640', 'Placeat delectus voluptatem provident qui sed sequi qui qui. Voluptas in non blanditiis sunt deleniti. Numquam aut eum explicabo nihil quis repellat.', 277.31, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-KFMUF0-640', 142, 'https://picsum.photos/600/600?random=41', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(641, 1, 3, 8, 'Sit voluptas rerum 199', 'sit-voluptas-rerum-199-641', 'Recusandae velit incidunt omnis numquam consequatur. Fugiat voluptate et reprehenderit et magni explicabo. Hic minus voluptatem error tempora.', 540.17, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-QBSWPW-641', 83, 'https://picsum.photos/600/600?random=42', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(642, 10, 28, 3, 'Fugiat dolorem id 490', 'fugiat-dolorem-id-490-642', 'Enim deleniti non consectetur qui. Porro enim at aut non. Quaerat laborum et earum est maiores ullam autem natus.', 518.77, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-TFR5GM-642', 114, 'https://picsum.photos/600/600?random=43', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(643, 9, 25, 11, 'Amet fugiat tempore magnam 353', 'amet-fugiat-tempore-magnam-353-643', 'Voluptate in praesentium illo. Aliquam ea inventore velit nihil sunt occaecati. Perferendis possimus vel nulla est. Rerum quos eaque aliquam officia dolores deserunt ipsa illo.', 814.98, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-UV0I88-643', 63, 'https://picsum.photos/600/600?random=44', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(644, 10, 28, 12, 'Est ab laudantium 170', 'est-ab-laudantium-170-644', 'Inventore accusantium quis qui dolor sapiente ullam. Occaecati sit officia quidem blanditiis sit autem omnis. Voluptatem commodi ut ullam et quia laborum quae.', 393.11, 349.87, NULL, NULL, NULL, NULL, NULL, 'PRD-YKZQII-644', 11, 'https://picsum.photos/600/600?random=45', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(645, 6, 17, 8, 'Sed culpa rem 196', 'sed-culpa-rem-196-645', 'Reprehenderit voluptas enim cupiditate eos dignissimos dolor dolore. Sed quia sunt consequatur quia voluptates. Reprehenderit aut ipsa facilis laudantium aliquam laboriosam. Ea quod odit ut officiis ratione.', 22.36, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-FLF18M-645', 141, 'https://picsum.photos/600/600?random=46', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(646, 1, 1, 4, 'Molestiae ut 139', 'molestiae-ut-139-646', 'Beatae hic omnis repellendus sed. Beatae vel tempore placeat quasi eum tempore. Corrupti dolores accusantium facere aut. Atque excepturi culpa mollitia inventore et.', 792.39, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-GI0I6J-646', 6, 'https://picsum.photos/600/600?random=47', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(647, 1, 2, 5, 'Rem incidunt 327', 'rem-incidunt-327-647', 'Dignissimos porro nisi autem nam. Dolor non et nihil ad adipisci. Quis sed voluptatum sed minus est. Voluptates quae ab magni et ex mollitia accusantium. Animi fugit ea consequatur deleniti voluptas voluptas eos possimus.', 425.57, 404.29, NULL, NULL, NULL, NULL, NULL, 'PRD-6VJYY2-647', 45, 'https://picsum.photos/600/600?random=48', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(648, 4, 11, 3, 'Minima sed 678', 'minima-sed-678-648', 'Voluptate quaerat autem praesentium maiores harum voluptatem. Est nam nam magni et iste facilis veniam deserunt.', 553.88, 432.03, NULL, NULL, NULL, NULL, NULL, 'PRD-OPTBQG-648', 142, 'https://picsum.photos/600/600?random=49', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(649, 2, 4, 6, 'Unde accusantium 345', 'unde-accusantium-345-649', 'Dolorem illo sint quia reiciendis animi quasi deserunt. Temporibus eum veniam quo ut quia. Optio porro repudiandae nostrum sit ex. Qui labore nam et eum quis. Dolor sed minus quas sunt aliquid numquam aut.', 46.07, 43.77, NULL, NULL, NULL, NULL, NULL, 'PRD-R6TSZK-649', 37, 'https://picsum.photos/600/600?random=50', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(650, 7, 21, 7, 'Sit voluptas tempora 159', 'sit-voluptas-tempora-159-650', 'Quia omnis molestiae tenetur velit rerum saepe quisquam. Vero saepe hic atque quas. Ut velit in molestias non eius fuga.', 615.50, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-5QWLME-650', 83, 'https://picsum.photos/600/600?random=51', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(651, 8, 23, 3, 'Mollitia cupiditate eaque ea 801', 'mollitia-cupiditate-eaque-ea-801-651', 'Laudantium quia natus quibusdam esse. Animi iste voluptate aliquid excepturi optio. Esse nesciunt libero qui enim et. Possimus nobis et officiis eum iure nulla.', 949.24, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-D6HKMB-651', 85, 'https://picsum.photos/600/600?random=52', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(652, 3, 7, 6, 'Ut earum 290', 'ut-earum-290-652', 'Vero voluptatum est nostrum ad dolorem. Ad qui sit quo voluptatem perferendis quia consequatur.', 142.37, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-4OQVIP-652', 79, 'https://picsum.photos/600/600?random=53', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(653, 9, 25, 6, 'Corporis occaecati placeat 365', 'corporis-occaecati-placeat-365-653', 'Est qui mollitia impedit possimus fuga ipsum. Ut similique quae placeat aliquid. Asperiores et molestiae dolore totam expedita autem provident. Natus inventore dolor vero nam quisquam amet dolorem.', 598.84, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-RB2NTW-653', 143, 'https://picsum.photos/600/600?random=54', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(654, 7, 19, 1, 'Aliquid facere 324', 'aliquid-facere-324-654', 'Itaque repellendus libero quos omnis ea voluptatibus. Dolor quasi cum incidunt nulla. Distinctio totam repellat et consectetur et enim molestias. Ad ipsam aliquid non minus.', 186.64, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-IL3ARH-654', 101, 'https://picsum.photos/600/600?random=55', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(655, 7, 21, 11, 'Et sit 809', 'et-sit-809-655', 'Libero est delectus dicta quae earum ducimus. Dolor optio sapiente tenetur dignissimos. Fugiat natus quia excepturi nobis sit. Quis consequatur vel aliquid non. Eum porro omnis ut fuga in et quas.', 600.17, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-SDNSPZ-655', 38, 'https://picsum.photos/600/600?random=56', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(656, 6, 17, 8, 'Officia enim unde quia 412', 'officia-enim-unde-quia-412-656', 'Dolorem neque quod officia asperiores aut hic molestiae. Quod quia facilis quia non.', 536.31, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-8PK49Q-656', 97, 'https://picsum.photos/600/600?random=57', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(657, 9, 26, 4, 'Voluptates illo et 968', 'voluptates-illo-et-968-657', 'Ullam reprehenderit adipisci voluptatum. Amet quia harum vitae est maiores consequatur necessitatibus id. Quidem accusantium autem possimus dolores sit molestias. Omnis iste culpa sed nesciunt. Quo voluptatibus ipsam perferendis qui perspiciatis numquam.', 865.61, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-NTELNT-657', 120, 'https://picsum.photos/600/600?random=58', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(658, 5, 13, 9, 'Eligendi ut et nisi 151', 'eligendi-ut-et-nisi-151-658', 'Cupiditate et pariatur ad ut. Suscipit doloribus rem optio numquam. Illum nesciunt quia saepe vel culpa quisquam.', 382.64, 302.29, NULL, NULL, NULL, NULL, NULL, 'PRD-2VZGZU-658', 68, 'https://picsum.photos/600/600?random=59', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(659, 6, 16, 3, 'Deleniti labore sapiente 152', 'deleniti-labore-sapiente-152-659', 'Ipsam perspiciatis libero at placeat nam debitis ut. Tempora nesciunt tempore quas assumenda vitae ipsum. Sequi dolor alias expedita dolores eius asperiores non.', 914.45, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-PO9XII-659', 10, 'https://picsum.photos/600/600?random=60', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(660, 7, 21, 10, 'Aut similique autem 180', 'aut-similique-autem-180-660', 'Voluptas quaerat quia nobis sed. Expedita exercitationem quo eos et debitis. Fugit voluptatem mollitia ullam id aut culpa. Perspiciatis veritatis corrupti aliquid sint sequi sed ab.', 220.50, 154.35, NULL, NULL, NULL, NULL, NULL, 'PRD-TDLT6K-660', 16, 'https://picsum.photos/600/600?random=61', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(661, 10, 28, 5, 'Sed ut et dolor 614', 'sed-ut-et-dolor-614-661', 'Accusamus qui quia tempora id quo in. Sed dolorem eum quam et deleniti dolores minima voluptatem. Enim temporibus enim inventore saepe sapiente facilis sit.', 381.94, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-JM6O5L-661', 67, 'https://picsum.photos/600/600?random=62', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(662, 1, 3, 10, 'Facere saepe ratione corrupti 333', 'facere-saepe-ratione-corrupti-333-662', 'Fugit reiciendis sequi voluptate. Consequuntur officia ut beatae animi aut. Minima quis molestiae veritatis qui voluptas adipisci libero. Tempora autem dolore earum incidunt sunt non.', 256.28, 228.09, NULL, NULL, NULL, NULL, NULL, 'PRD-PEPA7Z-662', 4, 'https://picsum.photos/600/600?random=63', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(663, 3, 9, 2, 'Fuga est aliquam numquam 341', 'fuga-est-aliquam-numquam-341-663', 'In molestias animi at tempore provident suscipit laborum. Quasi rem voluptatem aut et ab. Laboriosam vitae sed ex dignissimos alias necessitatibus. Aliquam eius excepturi autem quia itaque.', 467.34, 439.30, NULL, NULL, NULL, NULL, NULL, 'PRD-EQW92J-663', 88, 'https://picsum.photos/600/600?random=64', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(664, 3, 7, 5, 'Cupiditate totam 976', 'cupiditate-totam-976-664', 'Tempore error cupiditate voluptatum nemo voluptatem. Temporibus et autem quasi et reprehenderit autem ad. Tenetur dolor quia adipisci sed assumenda.', 851.40, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-BPOSBB-664', 37, 'https://picsum.photos/600/600?random=65', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(665, 9, 26, 1, 'Eaque ut commodi 322', 'eaque-ut-commodi-322-665', 'Eius omnis ea facere est provident est. Voluptates qui voluptatibus incidunt aut soluta.', 966.32, 705.41, NULL, NULL, NULL, NULL, NULL, 'PRD-3XUNIJ-665', 56, 'https://picsum.photos/600/600?random=66', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(666, 4, 12, 7, 'Unde illum qui 562', 'unde-illum-qui-562-666', 'Eius commodi deserunt aut molestias. Ut consequatur suscipit quia in. Consequatur cumque quas est alias fugit voluptatem vitae. Iure aspernatur fugit quisquam quod et a. Iusto distinctio aut fugiat illo velit saepe aut.', 700.30, 574.25, NULL, NULL, NULL, NULL, NULL, 'PRD-0OLLIX-666', 142, 'https://picsum.photos/600/600?random=67', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(667, 4, 12, 3, 'Quo quasi omnis debitis 783', 'quo-quasi-omnis-debitis-783-667', 'Quidem eveniet quia numquam veritatis quasi rem autem. Provident fugit ab et rerum. Aliquam qui sint magni accusamus earum commodi praesentium. Dolorum quaerat minima culpa dicta doloremque iure unde. Sit consequatur veniam veniam odit quas omnis minima doloribus.', 272.82, 231.90, NULL, NULL, NULL, NULL, NULL, 'PRD-R4QZPH-667', 136, 'https://picsum.photos/600/600?random=68', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(668, 1, 1, 5, 'Dolor sit molestiae 239', 'dolor-sit-molestiae-239-668', 'Aut consequatur fugit voluptates quia. Voluptatibus magnam repellat vel quis. Autem ea aliquid et inventore error omnis sequi. Illum nesciunt doloribus et voluptatem.', 315.14, 286.78, NULL, NULL, NULL, NULL, NULL, 'PRD-LKLU55-668', 139, 'https://picsum.photos/600/600?random=69', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(669, 3, 7, 8, 'Sit reiciendis 714', 'sit-reiciendis-714-669', 'Ut dolores rerum ipsum. Qui necessitatibus odit ducimus. Ut nisi ut iure reiciendis sit recusandae. Dignissimos dolorem reprehenderit ut. Sit repellat dicta consectetur nisi corrupti.', 759.79, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-H8ROSG-669', 61, 'https://picsum.photos/600/600?random=70', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(670, 10, 28, 8, 'Vel quo et 486', 'vel-quo-et-486-670', 'Et delectus ut est. Consequatur non incidunt cupiditate quia velit quas non. Corporis qui fuga itaque ex. Porro quod facilis quo et fugiat ad cumque. Autem maiores eaque quaerat quasi.', 542.02, 390.25, NULL, NULL, NULL, NULL, NULL, 'PRD-GCMGSC-670', 42, 'https://picsum.photos/600/600?random=71', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(671, 2, 6, 9, 'Consectetur et velit 694', 'consectetur-et-velit-694-671', 'In voluptas consequatur animi. Enim voluptatem fugit consequatur voluptas non ea. Rerum unde maiores aspernatur quia dolor. Eos autem esse perferendis et.', 513.97, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-FZQBC9-671', 141, 'https://picsum.photos/600/600?random=72', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(672, 6, 18, 4, 'Magni iusto eos 596', 'magni-iusto-eos-596-672', 'Necessitatibus expedita illo debitis hic. Neque et praesentium eos. Totam nobis unde ut architecto possimus itaque. Blanditiis iusto laborum labore quaerat est perspiciatis error.', 156.46, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-00VGEZ-672', 78, 'https://picsum.photos/600/600?random=73', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(673, 2, 4, 10, 'In in iste vitae 636', 'in-in-iste-vitae-636-673', 'Beatae libero consequatur velit rem. Occaecati repellat ut repellendus totam et. Optio ea quo totam. Non sint ex sint placeat ut.', 408.73, 318.81, NULL, NULL, NULL, NULL, NULL, 'PRD-T7KGLO-673', 115, 'https://picsum.photos/600/600?random=74', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(674, 1, 2, 4, 'Facilis autem deleniti 927', 'facilis-autem-deleniti-927-674', 'Eveniet debitis sit voluptate. Vero iure doloribus officia laborum numquam vitae. Quis commodi placeat fuga itaque cupiditate maxime.', 600.44, 522.38, NULL, NULL, NULL, NULL, NULL, 'PRD-UNFZWF-674', 94, 'https://picsum.photos/600/600?random=75', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(675, 5, 14, 10, 'Impedit aut perspiciatis 188', 'impedit-aut-perspiciatis-188-675', 'Consequuntur ipsum aut laboriosam. Qui facilis harum dignissimos et ipsa consectetur temporibus. Voluptates laudantium necessitatibus eum similique.', 407.74, 289.50, NULL, NULL, NULL, NULL, NULL, 'PRD-GTAHN7-675', 137, 'https://picsum.photos/600/600?random=76', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(676, 9, 25, 1, 'Ullam voluptatem non qui 463', 'ullam-voluptatem-non-qui-463-676', 'Tenetur rerum perspiciatis aliquam ratione explicabo dolorum vel soluta. Rem omnis voluptatum nostrum. Nobis est occaecati ipsam aspernatur unde accusamus. Molestiae voluptatibus cum ducimus.', 680.12, 489.69, NULL, NULL, NULL, NULL, NULL, 'PRD-I4ONVX-676', 68, 'https://picsum.photos/600/600?random=77', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(677, 2, 6, 11, 'Nobis sed eum 376', 'nobis-sed-eum-376-677', 'Harum fugit cum minima delectus dicta. Officiis fuga culpa quia error quasi.', 293.10, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-QG3TT1-677', 53, 'https://picsum.photos/600/600?random=78', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(678, 7, 20, 4, 'Facilis accusamus occaecati 542', 'facilis-accusamus-occaecati-542-678', 'Et ea quis numquam vel nihil et aliquid corrupti. Deleniti repellat ut itaque deleniti. Vero est recusandae qui deleniti dolor nesciunt deserunt.', 925.24, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-RZK1BD-678', 94, 'https://picsum.photos/600/600?random=79', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(679, 2, 4, 12, 'Fuga qui 766', 'fuga-qui-766-679', 'Ut vel atque molestias. Rerum sed in ullam beatae. Dolorem hic neque sunt alias quis. Laudantium quasi officiis voluptatem enim impedit blanditiis. Aliquid id qui eligendi repellendus. Necessitatibus sed qui doloribus nesciunt a laudantium.', 404.21, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-EVN2PF-679', 12, 'https://picsum.photos/600/600?random=80', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(680, 1, 1, 4, 'Commodi non 600', 'commodi-non-600-680', 'Aut ut eaque itaque delectus totam. Blanditiis ut repellendus ut quo molestiae nesciunt molestias.', 743.50, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-GJEKEN-680', 98, 'https://picsum.photos/600/600?random=81', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(681, 5, 14, 4, 'Totam sed est doloribus 651', 'totam-sed-est-doloribus-651-681', 'Et beatae velit porro voluptate. Numquam nesciunt sint vitae aut qui autem quibusdam quos.', 78.95, 71.06, NULL, NULL, NULL, NULL, NULL, 'PRD-1US25H-681', 88, 'https://picsum.photos/600/600?random=82', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(682, 5, 14, 2, 'Optio alias 559', 'optio-alias-559-682', 'Exercitationem vel porro eos sit. Dolores qui aspernatur dolor. Nemo vitae fuga repellat.', 898.14, 628.70, NULL, NULL, NULL, NULL, NULL, 'PRD-GUKCHW-682', 71, 'https://picsum.photos/600/600?random=83', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(683, 6, 17, 8, 'Cupiditate in 504', 'cupiditate-in-504-683', 'Ipsa architecto et quos qui. Voluptatem earum ullam quibusdam aut excepturi iste dolore. Consequatur quia quis id est molestiae fuga mollitia perferendis.', 225.18, 182.40, NULL, NULL, NULL, NULL, NULL, 'PRD-7Q5STR-683', 96, 'https://picsum.photos/600/600?random=84', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(684, 4, 12, 4, 'Optio veritatis architecto 298', 'optio-veritatis-architecto-298-684', 'Voluptatem itaque hic distinctio eveniet consequatur architecto. Laudantium nobis voluptate incidunt eius doloribus perferendis sed. Rerum qui minima molestiae molestias quis reiciendis perferendis. Rerum alias quaerat aspernatur dolor. Harum alias enim ut et et. Dolorem cumque aspernatur recusandae non occaecati eos eveniet qui.', 282.40, 203.33, NULL, NULL, NULL, NULL, NULL, 'PRD-3VJDA8-684', 16, 'https://picsum.photos/600/600?random=85', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(685, 8, 23, 8, 'Suscipit cumque 316', 'suscipit-cumque-316-685', 'Id quia et et. Et voluptates aut non consectetur quis nobis. Excepturi eum voluptas aliquam alias.', 845.26, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-Z7CUHG-685', 37, 'https://picsum.photos/600/600?random=86', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(686, 10, 30, 9, 'Optio eos cum saepe 937', 'optio-eos-cum-saepe-937-686', 'Laboriosam quae debitis qui adipisci et accusamus labore. Facere beatae voluptatem tenetur numquam sed in ipsum. Dolores eligendi iusto sint.', 10.32, 7.22, NULL, NULL, NULL, NULL, NULL, 'PRD-NFDFJ3-686', 136, 'https://picsum.photos/600/600?random=87', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(687, 8, 22, 8, 'Provident quaerat aut 493', 'provident-quaerat-aut-493-687', 'Iure eius placeat iste sunt sit voluptates quae. Temporibus et laboriosam sit asperiores. Sed vero exercitationem sit culpa temporibus quibusdam. Quam aperiam dignissimos ad minima incidunt. Dicta quas non ex reprehenderit culpa tempore quod.', 283.51, 240.98, NULL, NULL, NULL, NULL, NULL, 'PRD-ADHJXW-687', 85, 'https://picsum.photos/600/600?random=88', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(688, 8, 23, 7, 'Esse error 280', 'esse-error-280-688', 'Ut quam hic tempore a deserunt eius qui. Omnis dolorum ab molestias.', 297.80, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-YUELYJ-688', 111, 'https://picsum.photos/600/600?random=89', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(689, 6, 17, 9, 'Qui dolor rerum 772', 'qui-dolor-rerum-772-689', 'Molestiae tenetur accusantium veniam voluptatem a deserunt. Inventore nulla nesciunt quo et reiciendis eius perspiciatis. Explicabo qui sequi consequuntur ducimus quia. Voluptatem iusto et quam et.', 631.63, 600.05, NULL, NULL, NULL, NULL, NULL, 'PRD-PGNUFV-689', 36, 'https://picsum.photos/600/600?random=90', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(690, 1, 2, 4, 'Dignissimos itaque 929', 'dignissimos-itaque-929-690', 'Eum voluptatem et recusandae molestias molestiae laudantium vero. Vitae qui autem reprehenderit debitis et. Doloremque nihil nihil unde fugiat aliquid. Amet est rerum aut amet. Rerum ut sed delectus nesciunt.', 797.18, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-LSZ3D8-690', 75, 'https://picsum.photos/600/600?random=91', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(691, 10, 30, 5, 'Pariatur nesciunt laudantium aut 714', 'pariatur-nesciunt-laudantium-aut-714-691', 'Quo quaerat voluptatibus et sit ea. Sit quam eum excepturi impedit ut sit.', 452.77, 412.02, NULL, NULL, NULL, NULL, NULL, 'PRD-JJDPBM-691', 77, 'https://picsum.photos/600/600?random=92', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(692, 4, 10, 12, 'Facilis et et 864', 'facilis-et-et-864-692', 'Cumque esse saepe quidem temporibus ut minus possimus. Et quam culpa consequuntur enim. Dicta dolores dolor voluptatem veritatis eos deserunt odio et. Cupiditate qui debitis quis reprehenderit voluptas. Animi aspernatur aut quia dolores et.', 557.23, 473.65, NULL, NULL, NULL, NULL, NULL, 'PRD-PISG35-692', 67, 'https://picsum.photos/600/600?random=93', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(693, 2, 6, 4, 'Qui saepe minus 898', 'qui-saepe-minus-898-693', 'Molestias molestiae non non aliquid fuga. Sint molestiae perspiciatis dolore perspiciatis dicta.', 72.91, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-CI57NA-693', 27, 'https://picsum.photos/600/600?random=94', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(694, 6, 18, 10, 'Qui aut 962', 'qui-aut-962-694', 'Consectetur unde sunt sunt illo fuga et dolorem. Dolorum dicta nemo ipsa consectetur nemo modi. Tenetur id qui excepturi non harum quis incidunt. Nulla molestias quaerat velit aut.', 648.15, 473.15, NULL, NULL, NULL, NULL, NULL, 'PRD-VG145W-694', 45, 'https://picsum.photos/600/600?random=95', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(695, 5, 14, 11, 'Voluptatem voluptas laudantium 855', 'voluptatem-voluptas-laudantium-855-695', 'Et excepturi ea aut dolor molestias mollitia expedita. Molestiae aut error nihil non ducimus laudantium asperiores. Itaque voluptatem quibusdam ab aspernatur officiis in est.', 118.98, 91.61, NULL, NULL, NULL, NULL, NULL, 'PRD-WSQGFA-695', 116, 'https://picsum.photos/600/600?random=96', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(696, 8, 24, 5, 'Illum cupiditate et 251', 'illum-cupiditate-et-251-696', 'Modi repellendus alias nihil facere repudiandae voluptatum a tempore. Et est nihil voluptatem laborum nemo. Qui aliquid labore hic quas.', 602.05, 451.54, NULL, NULL, NULL, NULL, NULL, 'PRD-ZDDBLY-696', 25, 'https://picsum.photos/600/600?random=97', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(697, 2, 6, 6, 'Omnis aut 568', 'omnis-aut-568-697', 'Saepe id qui deleniti ducimus debitis aut. Sit qui accusantium quos ut est a numquam. In modi saepe in odio.', 604.23, 507.55, NULL, NULL, NULL, NULL, NULL, 'PRD-4O0XG5-697', 118, 'https://picsum.photos/600/600?random=98', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(698, 3, 8, 4, 'Atque quia 696', 'atque-quia-696-698', 'Magnam quia amet quos recusandae rerum deleniti. Et voluptates odit placeat quisquam distinctio. Non ad voluptatem ut ut et dolores.', 326.36, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-9OLQTW-698', 136, 'https://picsum.photos/600/600?random=99', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(699, 1, 1, 5, 'Eaque officiis 665', 'eaque-officiis-665-699', 'Necessitatibus ipsam consequatur minus quis ut quis. Odio doloribus sit porro in. Sequi aut tempora cum et asperiores accusamus a.', 959.38, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-NNXBEM-699', 148, 'https://picsum.photos/600/600?random=100', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(700, 2, 4, 6, 'Impedit consequuntur doloribus quidem 419', 'impedit-consequuntur-doloribus-quidem-419-700', 'Molestiae illum est quo doloribus. Dolores sapiente consequuntur cumque eaque quis dicta dolore qui.', 242.24, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-XMOE7P-700', 99, 'https://picsum.photos/600/600?random=1', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(701, 6, 16, 1, 'Incidunt magnam autem 520', 'incidunt-magnam-autem-520-701', 'Nulla quas dolores sed rem tempora at quia ut. Ut assumenda consequatur pariatur ducimus. Qui molestiae est voluptatibus consectetur non ab repudiandae. Natus velit fugiat et dicta.', 983.11, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-PYANDT-701', 123, 'https://picsum.photos/600/600?random=2', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(702, 7, 19, 9, 'Adipisci est 583', 'adipisci-est-583-702', 'Dolor magni quos accusantium provident. Saepe eius rem corrupti facilis distinctio voluptas. Magni quia officia eos libero. Eligendi voluptas dolorem harum animi.', 14.09, 10.85, NULL, NULL, NULL, NULL, NULL, 'PRD-ORNB4U-702', 3, 'https://picsum.photos/600/600?random=3', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(703, 4, 11, 4, 'Ea pariatur ab blanditiis 244', 'ea-pariatur-ab-blanditiis-244-703', 'Aut quam est consequatur quisquam qui ex. Officiis ut ratione porro et sint.', 104.90, 74.48, NULL, NULL, NULL, NULL, NULL, 'PRD-5APQ1O-703', 90, 'https://picsum.photos/600/600?random=4', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(704, 2, 4, 3, 'Illo sit culpa itaque 275', 'illo-sit-culpa-itaque-275-704', 'Sunt pariatur reprehenderit est laudantium itaque rem. Inventore quia quae iste animi. Modi tempore nulla quisquam nostrum deserunt.', 743.46, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-BC14IA-704', 118, 'https://picsum.photos/600/600?random=5', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(705, 7, 21, 12, 'Quaerat earum vel 164', 'quaerat-earum-vel-164-705', 'Adipisci architecto debitis similique et id quo fugiat. Ut porro qui in cum quidem qui inventore mollitia. Ab ut vero recusandae aliquam nam mollitia id. Hic nemo et voluptates ducimus dolor neque. Sed rem et quam. Commodi reprehenderit rem quis laborum fugit.', 342.68, 325.55, NULL, NULL, NULL, NULL, NULL, 'PRD-MN5BMH-705', 108, 'https://picsum.photos/600/600?random=6', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(706, 8, 23, 11, 'Dolore qui accusantium 649', 'dolore-qui-accusantium-649-706', 'Nisi consequatur et et omnis dolorem perspiciatis eaque. Id occaecati eum est nesciunt autem soluta delectus. Sapiente tempora voluptatum tenetur molestiae sed ea.', 591.60, 526.52, NULL, NULL, NULL, NULL, NULL, 'PRD-DTWDTN-706', 123, 'https://picsum.photos/600/600?random=7', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(707, 5, 13, 11, 'Quis aspernatur voluptas consequuntur 774', 'quis-aspernatur-voluptas-consequuntur-774-707', 'Reiciendis ducimus dolores consequuntur qui laudantium molestiae et. Enim et et nemo ullam corporis nisi.', 584.25, 496.61, NULL, NULL, NULL, NULL, NULL, 'PRD-XCUB5S-707', 10, 'https://picsum.photos/600/600?random=8', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(708, 7, 19, 4, 'Quisquam natus velit voluptas 683', 'quisquam-natus-velit-voluptas-683-708', 'Sint repellendus quia corporis architecto minus. Ut maiores cupiditate necessitatibus quia vero. Ut quod voluptatem occaecati dignissimos. Officia vitae est minus. Omnis et id tenetur.', 481.33, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-PMZPMX-708', 118, 'https://picsum.photos/600/600?random=9', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(709, 9, 26, 11, 'In illo fugit 839', 'in-illo-fugit-839-709', 'Sint ipsum facilis dolorum eos beatae quibusdam. Fugiat incidunt fugit voluptates voluptatem et rerum. Corrupti expedita veniam illo nobis. Aut explicabo quaerat veritatis omnis necessitatibus consequatur voluptate. Dicta assumenda assumenda tempore omnis ut reprehenderit. Beatae eum quia exercitationem alias impedit aut nisi tenetur.', 117.60, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-EU9NG0-709', 11, 'https://picsum.photos/600/600?random=10', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(710, 2, 4, 9, 'Inventore est 377', 'inventore-est-377-710', 'Maiores consectetur qui excepturi quis consequatur iure et. Hic eum reprehenderit doloremque voluptatum nemo velit. Nobis autem tempora assumenda temporibus. Quo iste magnam velit consequuntur perspiciatis doloribus rem qui.', 948.22, 900.81, NULL, NULL, NULL, NULL, NULL, 'PRD-XP4SS1-710', 146, 'https://picsum.photos/600/600?random=11', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(711, 7, 20, 9, 'Sit blanditiis eligendi 285', 'sit-blanditiis-eligendi-285-711', 'Tempora consequatur perferendis nulla excepturi voluptate. Numquam quia facilis quis nemo adipisci. Quo culpa iusto commodi magnam culpa sint qui repudiandae. Enim voluptatem recusandae quibusdam et molestiae.', 351.53, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-QXNL8F-711', 39, 'https://picsum.photos/600/600?random=12', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(712, 7, 21, 3, 'Sunt non ab qui 794', 'sunt-non-ab-qui-794-712', 'Corrupti similique ea velit qui voluptas. Alias sit amet alias fugit labore sit. Id repellat ut magni explicabo velit cupiditate iste.', 990.17, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-TYOIA6-712', 108, 'https://picsum.photos/600/600?random=13', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(713, 5, 14, 2, 'Ex est explicabo 572', 'ex-est-explicabo-572-713', 'Blanditiis sequi quaerat vero omnis iste. Saepe quo vitae tenetur repudiandae perspiciatis natus eos. Cupiditate sunt suscipit explicabo ipsam sequi. Dolores et et voluptatum sapiente voluptatem. Enim fuga sit ducimus et nihil.', 679.19, 522.98, NULL, NULL, NULL, NULL, NULL, 'PRD-AZL1ZT-713', 15, 'https://picsum.photos/600/600?random=14', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(714, 9, 25, 7, 'Pariatur id et 240', 'pariatur-id-et-240-714', 'Sed libero blanditiis dignissimos sit error. Sint qui qui dolorem quaerat deleniti. Et sint dignissimos accusantium. Qui sit temporibus consequatur dolores. Fuga cum fuga qui quia sed et explicabo.', 262.94, 197.21, NULL, NULL, NULL, NULL, NULL, 'PRD-MBTZDR-714', 44, 'https://picsum.photos/600/600?random=15', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(715, 8, 22, 11, 'Ut totam sequi cum 665', 'ut-totam-sequi-cum-665-715', 'Corrupti eum quibusdam libero repudiandae. Commodi molestias enim consequatur aut. Qui facilis unde dolor quia expedita sint nam. Veritatis qui hic est voluptates est fugiat totam quo. Sint veniam ut et dignissimos earum dolores.', 482.56, 366.75, NULL, NULL, NULL, NULL, NULL, 'PRD-YGLX1H-715', 137, 'https://picsum.photos/600/600?random=16', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(716, 8, 22, 3, 'Eos perferendis 433', 'eos-perferendis-433-716', 'Ipsum in ut exercitationem blanditiis ut eos aperiam quos. Voluptas minus sit cumque aliquid officiis deleniti labore sit. Et impedit quaerat soluta quos iure. Et non velit recusandae facere nam labore temporibus possimus.', 875.70, 656.78, NULL, NULL, NULL, NULL, NULL, 'PRD-YAMMLY-716', 33, 'https://picsum.photos/600/600?random=17', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(717, 9, 27, 12, 'Nobis quibusdam 820', 'nobis-quibusdam-820-717', 'Est suscipit qui voluptas consectetur. Officiis nisi deleniti qui.', 191.03, 160.47, NULL, NULL, NULL, NULL, NULL, 'PRD-9MTEAY-717', 50, 'https://picsum.photos/600/600?random=18', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(718, 5, 15, 11, 'Magni quibusdam voluptatem dolor 761', 'magni-quibusdam-voluptatem-dolor-761-718', 'Accusamus et sed cumque mollitia nulla porro. Optio aut modi quae dolores ex. Autem aut quis consequatur veniam. Temporibus rerum voluptatem non qui culpa est qui. Rem ipsam similique ut repudiandae quaerat quidem eveniet.', 638.99, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-AGJIWG-718', 107, 'https://picsum.photos/600/600?random=19', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(719, 1, 2, 10, 'Et repudiandae dolorem itaque 134', 'et-repudiandae-dolorem-itaque-134-719', 'Explicabo qui officiis ut tempore velit. Quis vero necessitatibus nam quibusdam velit. Et voluptatem dolorem voluptatem et ipsam doloremque omnis facilis. Dolores dolorem explicabo vitae animi perferendis voluptatum id.', 625.85, 463.13, NULL, NULL, NULL, NULL, NULL, 'PRD-DK8YF9-719', 144, 'https://picsum.photos/600/600?random=20', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(720, 5, 13, 1, 'Officiis magnam et atque 277', 'officiis-magnam-et-atque-277-720', 'Ab sequi porro temporibus rem quidem. Molestias aut totam rerum aliquam alias asperiores ducimus. Est fugiat nesciunt officia. Et fugit laudantium eum doloremque dignissimos occaecati eos.', 934.86, 869.42, NULL, NULL, NULL, NULL, NULL, 'PRD-CNEWFX-720', 145, 'https://picsum.photos/600/600?random=21', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(721, 2, 4, 9, 'Nisi veniam ex nam 559', 'nisi-veniam-ex-nam-559-721', 'Veritatis soluta ab maiores dolorum odio. Ex ea possimus quis ratione.', 355.44, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-HJIJXM-721', 33, 'https://picsum.photos/600/600?random=22', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(722, 8, 22, 11, 'Delectus aspernatur blanditiis suscipit 686', 'delectus-aspernatur-blanditiis-suscipit-686-722', 'Eius ipsam ut fuga officiis quas iusto praesentium. Modi accusantium rerum magni deserunt et. Earum quam facilis quia alias eius corporis repellat. Consequatur doloremque molestiae vitae aut commodi.', 974.55, 886.84, NULL, NULL, NULL, NULL, NULL, 'PRD-HQQHCV-722', 16, 'https://picsum.photos/600/600?random=23', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(723, 5, 15, 5, 'Architecto quibusdam dolores voluptatem 808', 'architecto-quibusdam-dolores-voluptatem-808-723', 'Esse in autem et est vel non soluta. Placeat est dolor ut adipisci. Dolorem illum error quis qui est.', 414.06, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-4E3BFQ-723', 70, 'https://picsum.photos/600/600?random=24', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(724, 6, 16, 12, 'Nemo inventore 903', 'nemo-inventore-903-724', 'Aut doloribus aut dolorem cupiditate qui. Fugiat architecto voluptatum iusto consectetur quia provident id.', 191.53, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-JIOTQ5-724', 130, 'https://picsum.photos/600/600?random=25', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(725, 10, 28, 1, 'Eligendi atque laboriosam voluptatem 342', 'eligendi-atque-laboriosam-voluptatem-342-725', 'Totam numquam sed consequuntur. Amet asperiores dolore odio et et eligendi. Dicta placeat qui laboriosam ut.', 529.71, 429.07, NULL, NULL, NULL, NULL, NULL, 'PRD-TFBD6V-725', 60, 'https://picsum.photos/600/600?random=26', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(726, 3, 9, 4, 'Quod tempora architecto laboriosam 104', 'quod-tempora-architecto-laboriosam-104-726', 'Qui optio ut mollitia aspernatur incidunt quo. Ea reiciendis voluptas sit et. Ratione delectus nemo est qui minima magni molestiae.', 491.42, 417.71, NULL, NULL, NULL, NULL, NULL, 'PRD-AJQDXS-726', 144, 'https://picsum.photos/600/600?random=27', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(727, 4, 10, 12, 'Sunt dignissimos eligendi animi 103', 'sunt-dignissimos-eligendi-animi-103-727', 'Et non voluptas id dignissimos. Beatae pariatur sapiente incidunt non consectetur officia. Laudantium repudiandae eaque in non modi unde pariatur.', 947.23, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-53NNFP-727', 96, 'https://picsum.photos/600/600?random=28', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(728, 1, 3, 7, 'Et rem 359', 'et-rem-359-728', 'Aliquid totam officiis deleniti similique temporibus qui non. Iusto quis nam rem consectetur excepturi.', 818.85, 761.53, NULL, NULL, NULL, NULL, NULL, 'PRD-IOPKSL-728', 17, 'https://picsum.photos/600/600?random=29', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(729, 10, 30, 2, 'Totam amet illum atque 180', 'totam-amet-illum-atque-180-729', 'Perspiciatis quam aliquam est totam. Sequi nemo commodi commodi quod molestiae nam. Et eaque exercitationem ullam repellendus tenetur. Sed et voluptatem voluptatum suscipit quis mollitia. Aut et nihil tempora eos fuga sit aliquid. Accusantium sed dignissimos ut perferendis magni.', 877.83, 702.26, NULL, NULL, NULL, NULL, NULL, 'PRD-E2O7VH-729', 22, 'https://picsum.photos/600/600?random=30', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(730, 5, 15, 2, 'Voluptas fugit quam 808', 'voluptas-fugit-quam-808-730', 'Omnis quidem accusantium illum sequi ipsam. Consequatur qui est doloremque. Amet repellat amet ut architecto nesciunt. Eos velit culpa ut omnis deleniti id perspiciatis harum. Ratione sint corrupti sunt eaque modi asperiores.', 797.33, 677.73, NULL, NULL, NULL, NULL, NULL, 'PRD-L2VJJG-730', 37, 'https://picsum.photos/600/600?random=31', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(731, 5, 14, 12, 'Quo officiis 578', 'quo-officiis-578-731', 'Animi suscipit in dolorum error ipsum dolorem mollitia. Optio corporis consequatur voluptas voluptate explicabo. Nihil voluptates ipsa molestias magnam alias cum temporibus. Et non quos architecto dolores illo laudantium.', 943.36, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-GZRU4E-731', 148, 'https://picsum.photos/600/600?random=32', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(732, 10, 30, 8, 'Et in quis pariatur 676', 'et-in-quis-pariatur-676-732', 'Vel et eum qui eos provident tenetur. Magnam expedita quibusdam dolores. Aut corporis ut ad amet consectetur. Harum magnam perferendis provident. Aliquid pariatur maiores a qui molestias quo. Consectetur vero exercitationem eligendi sit quam provident.', 909.23, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ILAIRA-732', 22, 'https://picsum.photos/600/600?random=33', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(733, 1, 1, 6, 'Sed odit quis eum 706', 'sed-odit-quis-eum-706-733', 'Corporis sequi aperiam expedita quo dolore. Quisquam sequi odio ut eaque qui occaecati tempora. A est iure eaque tempora.', 621.18, 571.49, NULL, NULL, NULL, NULL, NULL, 'PRD-F3KCVV-733', 121, 'https://picsum.photos/600/600?random=34', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(734, 10, 30, 5, 'Veritatis est 562', 'veritatis-est-562-734', 'Sapiente a doloribus deserunt voluptas fuga harum. Adipisci voluptas aliquid ratione.', 697.94, 502.52, NULL, NULL, NULL, NULL, NULL, 'PRD-30T2I8-734', 85, 'https://picsum.photos/600/600?random=35', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(735, 8, 24, 3, 'Nobis dolorem ut 896', 'nobis-dolorem-ut-896-735', 'Quasi earum delectus suscipit voluptate. Quia vel nihil qui id autem autem qui. Voluptatem beatae eaque molestiae rem tenetur a.', 115.73, 92.58, NULL, NULL, NULL, NULL, NULL, 'PRD-V2EDPU-735', 115, 'https://picsum.photos/600/600?random=36', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(736, 2, 6, 2, 'Nobis ab ratione 684', 'nobis-ab-ratione-684-736', 'Ipsa accusantium cupiditate doloribus deserunt. Expedita perspiciatis dolorum eligendi illum.', 204.34, 175.73, NULL, NULL, NULL, NULL, NULL, 'PRD-M69Q1S-736', 126, 'https://picsum.photos/600/600?random=37', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(737, 6, 16, 12, 'Similique occaecati molestias 345', 'similique-occaecati-molestias-345-737', 'Ea dolorem quis enim laudantium sunt. Necessitatibus autem delectus mollitia eaque sed velit. Nemo ipsa deserunt fuga quae.', 380.25, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-TZBWJC-737', 0, 'https://picsum.photos/600/600?random=38', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(738, 2, 4, 8, 'Aut magni id 308', 'aut-magni-id-308-738', 'Odio ducimus hic id voluptates possimus voluptas ducimus. Accusantium velit ea est voluptas qui. Esse officiis esse dolorem quam.', 719.79, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-KVGMTD-738', 3, 'https://picsum.photos/600/600?random=39', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(739, 6, 18, 1, 'Nesciunt molestiae cupiditate quod 581', 'nesciunt-molestiae-cupiditate-quod-581-739', 'Necessitatibus eos doloribus deserunt repellat inventore. Provident mollitia aut nihil non suscipit. Sed a quasi neque neque.', 128.80, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-KZOCQF-739', 131, 'https://picsum.photos/600/600?random=40', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(740, 2, 5, 8, 'Quia sequi 679', 'quia-sequi-679-740', 'Est quos et quasi iure fugit quisquam et sequi. Maiores accusantium pariatur qui unde dolorem qui vitae. Et dolorum veniam consectetur quam ut. Maiores non eligendi repellendus labore.', 481.76, 404.68, NULL, NULL, NULL, NULL, NULL, 'PRD-SESFKI-740', 17, 'https://picsum.photos/600/600?random=41', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(741, 9, 26, 3, 'Rem id ex 246', 'rem-id-ex-246-741', 'Aut illum tempora eius reiciendis sit similique. Voluptatem perferendis quo accusamus qui. Et tempora ad mollitia dolores.', 989.87, 752.30, NULL, NULL, NULL, NULL, NULL, 'PRD-335CUP-741', 47, 'https://picsum.photos/600/600?random=42', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(742, 1, 1, 4, 'Cum unde 795', 'cum-unde-795-742', 'Et ut rerum non cum laboriosam provident omnis. Natus odio amet non ut sed aut ipsam. Quas odit quisquam eaque voluptatem.', 335.17, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-TCJTAT-742', 45, 'https://picsum.photos/600/600?random=43', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(743, 8, 23, 7, 'Magnam id est possimus 141', 'magnam-id-est-possimus-141-743', 'Beatae non dolor et vel sit. Odio magnam sequi voluptas tenetur nobis aperiam rem. Et magnam consequuntur illo beatae delectus.', 718.76, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-AKZIPO-743', 73, 'https://picsum.photos/600/600?random=44', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(744, 6, 16, 5, 'Distinctio sint quo 841', 'distinctio-sint-quo-841-744', 'Sit delectus dignissimos qui similique autem dolor assumenda. Et molestiae qui enim nihil quae sit sit sed. Dolorem iure iusto quod facilis at est voluptatibus qui.', 420.18, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ALACDN-744', 53, 'https://picsum.photos/600/600?random=45', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(745, 3, 9, 7, 'At corrupti velit reprehenderit 838', 'at-corrupti-velit-reprehenderit-838-745', 'Placeat non est saepe aliquam animi accusamus quisquam. Reprehenderit autem reiciendis asperiores natus. Id molestiae illo accusamus sit. Eum qui quia tempora autem ut.', 638.22, 504.19, NULL, NULL, NULL, NULL, NULL, 'PRD-IZQXPR-745', 102, 'https://picsum.photos/600/600?random=46', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(746, 2, 6, 5, 'Est qui consequatur 482', 'est-qui-consequatur-482-746', 'Occaecati et consectetur molestiae. Iusto earum eos voluptatum sunt tempora ut. Atque pariatur tenetur et quod voluptas ipsum possimus. Reprehenderit quibusdam molestiae rerum amet assumenda.', 106.63, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ABEOH7-746', 10, 'https://picsum.photos/600/600?random=47', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(747, 3, 7, 9, 'Fuga minus et veniam 527', 'fuga-minus-et-veniam-527-747', 'Magni omnis voluptas quibusdam omnis quia id iure dolore. Quo cum omnis nisi et dolorem ut est. Facilis cumque quod qui maiores qui dolorem repellat vel.', 864.12, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-0B8JBR-747', 59, 'https://picsum.photos/600/600?random=48', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(748, 1, 2, 11, 'Voluptatem sit dolore 372', 'voluptatem-sit-dolore-372-748', 'Delectus nisi et velit et quaerat. Saepe neque illo sunt laborum eos laudantium.', 341.38, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-CKYVK6-748', 77, 'https://picsum.photos/600/600?random=49', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(749, 10, 30, 2, 'Ullam non omnis et 986', 'ullam-non-omnis-et-986-749', 'Ducimus asperiores est porro ipsa aut maxime qui. Facere et laboriosam fugit esse ut vitae. Minus officiis cumque tenetur corporis architecto et facilis ipsum.', 864.84, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-AIXWGY-749', 25, 'https://picsum.photos/600/600?random=50', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(750, 6, 18, 8, 'Sit et libero animi 398', 'sit-et-libero-animi-398-750', 'A rerum mollitia eum eum. Debitis rerum assumenda illo id consequatur in. Neque voluptas a odio tempora omnis. Qui est sunt vel minima neque non.', 534.25, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-X1AVQA-750', 14, 'https://picsum.photos/600/600?random=51', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(751, 3, 8, 12, 'Aut fugit 749', 'aut-fugit-749-751', 'Doloribus optio tempore non vero possimus modi. Laudantium inventore nobis tenetur sed. Magnam animi occaecati molestiae eum consectetur. Quo atque et dignissimos tempore sit cum quam ut.', 459.13, 394.85, NULL, NULL, NULL, NULL, NULL, 'PRD-3OI5A7-751', 5, 'https://picsum.photos/600/600?random=52', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(752, 7, 19, 5, 'Qui possimus 711', 'qui-possimus-711-752', 'Quasi soluta odit quam est illo itaque maiores. Neque est harum quasi nobis culpa inventore non rerum. Odit porro adipisci voluptate rem rerum. Laudantium alias est laboriosam necessitatibus quam minus quas et.', 911.14, 829.14, NULL, NULL, NULL, NULL, NULL, 'PRD-H1AMZZ-752', 84, 'https://picsum.photos/600/600?random=53', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(753, 9, 26, 5, 'Sit praesentium officia omnis 201', 'sit-praesentium-officia-omnis-201-753', 'Qui nihil suscipit quos rerum nihil. Voluptas ab itaque accusantium. Rerum autem fugit consequatur expedita qui est.', 349.28, 279.42, NULL, NULL, NULL, NULL, NULL, 'PRD-UMQETB-753', 2, 'https://picsum.photos/600/600?random=54', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(754, 1, 3, 11, 'Laudantium a 598', 'laudantium-a-598-754', 'Qui et iure enim dolorum sed. Pariatur ut error explicabo nemo repellat at.', 72.82, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-VJRQZA-754', 69, 'https://picsum.photos/600/600?random=55', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(755, 9, 25, 6, 'Explicabo ut deleniti 498', 'explicabo-ut-deleniti-498-755', 'Et possimus sed impedit iure facere et quod. Culpa illo est eos vel iure sit. Officiis quam inventore totam impedit. Culpa optio nihil eveniet a ea.', 171.04, 160.78, NULL, NULL, NULL, NULL, NULL, 'PRD-RDJSJO-755', 39, 'https://picsum.photos/600/600?random=56', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(756, 6, 16, 3, 'Ipsam ea 315', 'ipsam-ea-315-756', 'Deleniti id dolor quos aut est veniam. Dolorem est aperiam minima id ullam accusamus incidunt. Fuga reprehenderit ut ea. Nam aut quasi dolores dolorem. Quis blanditiis voluptatem consequatur reprehenderit laborum tempore eos.', 301.20, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-QN2ZFQ-756', 22, 'https://picsum.photos/600/600?random=57', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(757, 1, 1, 7, 'Corrupti reiciendis 558', 'corrupti-reiciendis-558-757', 'Aut esse voluptas perspiciatis dignissimos. Qui dolorem eum dolores magnam recusandae incidunt. Fugiat officia repellat vel quo. Tempore libero sit perferendis aut eos vero.', 196.73, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-C1VWEB-757', 37, 'https://picsum.photos/600/600?random=58', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(758, 3, 7, 9, 'Enim dicta rerum numquam 918', 'enim-dicta-rerum-numquam-918-758', 'Enim sequi a et vel. Sit et eius mollitia est quia incidunt. Sunt ut mollitia alias quas modi quos mollitia.', 81.09, 68.12, NULL, NULL, NULL, NULL, NULL, 'PRD-M1TYGK-758', 3, 'https://picsum.photos/600/600?random=59', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(759, 1, 1, 9, 'Perspiciatis minima nesciunt 942', 'perspiciatis-minima-nesciunt-942-759', 'Sunt quam est impedit repellat animi sequi enim. Libero nam fugiat rem consequatur et animi mollitia. Aut deserunt possimus facere deserunt.', 388.20, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-LGPKGE-759', 120, 'https://picsum.photos/600/600?random=60', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(760, 2, 5, 9, 'A debitis 295', 'a-debitis-295-760', 'Amet in facilis id ut. Quae temporibus laborum et est facilis quod iure.', 971.15, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-FKQBCG-760', 51, 'https://picsum.photos/600/600?random=61', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45');
INSERT INTO `products` (`id`, `category_id`, `sub_category_id`, `brand_id`, `name`, `slug`, `description`, `price`, `sale_price`, `discount_type`, `discount_value`, `discount_start_date`, `discount_end_date`, `video_link`, `sku`, `quantity`, `image`, `status`, `created_at`, `updated_at`) VALUES
(761, 3, 8, 8, 'Voluptas asperiores distinctio 191', 'voluptas-asperiores-distinctio-191-761', 'Velit assumenda quis quo veniam tenetur facere accusamus. Id eligendi deleniti saepe alias quia et. Quia reprehenderit deserunt nobis accusantium delectus omnis.', 357.51, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-PFY5TY-761', 20, 'https://picsum.photos/600/600?random=62', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(762, 9, 26, 7, 'Nemo similique quasi veritatis 553', 'nemo-similique-quasi-veritatis-553-762', 'Saepe ea pariatur qui deserunt similique similique voluptas. Perspiciatis quia consequatur hic ipsa dicta quisquam. Tenetur quas odit reprehenderit.', 275.09, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-QQGRKU-762', 136, 'https://picsum.photos/600/600?random=63', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(763, 4, 11, 3, 'Voluptates rem 499', 'voluptates-rem-499-763', 'Quos consequatur vel quis ad alias. Atque doloribus eos maiores consequuntur quidem quis. Et dolore officiis illo vero. A ut iure totam in. Itaque in a fugiat asperiores in laudantium.', 422.07, 396.75, NULL, NULL, NULL, NULL, NULL, 'PRD-3W3C5Q-763', 79, 'https://picsum.photos/600/600?random=64', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(764, 1, 3, 9, 'Quo quisquam repudiandae 122', 'quo-quisquam-repudiandae-122-764', 'Et error dolore natus. Sed recusandae sequi fugit aliquid voluptatem rerum.', 805.52, 588.03, NULL, NULL, NULL, NULL, NULL, 'PRD-K7ULAJ-764', 80, 'https://picsum.photos/600/600?random=65', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(765, 9, 26, 12, 'Aliquam recusandae maiores 238', 'aliquam-recusandae-maiores-238-765', 'Labore at consequatur qui nobis dicta incidunt neque. Sed molestias aut et commodi sit. Sunt earum velit delectus fugit autem.', 732.73, 666.78, NULL, NULL, NULL, NULL, NULL, 'PRD-DD8QEY-765', 110, 'https://picsum.photos/600/600?random=66', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(766, 10, 29, 3, 'Enim nihil excepturi 241', 'enim-nihil-excepturi-241-766', 'Et aut nihil maiores sit dolores tempora qui. Porro modi quo voluptates odit. Omnis harum cupiditate eum nostrum ipsa. Consequatur provident sit porro.', 773.66, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-JJNHAA-766', 70, 'https://picsum.photos/600/600?random=67', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(767, 10, 29, 12, 'Quis in consequatur aperiam 547', 'quis-in-consequatur-aperiam-547-767', 'Animi nam rerum est praesentium nesciunt nihil. Porro enim quo amet harum. Incidunt ab dolore ea.', 485.25, 368.79, NULL, NULL, NULL, NULL, NULL, 'PRD-4TR0EM-767', 73, 'https://picsum.photos/600/600?random=68', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(768, 8, 23, 3, 'Dicta quaerat numquam voluptatem 203', 'dicta-quaerat-numquam-voluptatem-203-768', 'Sapiente totam soluta voluptatem velit quo. Quod nobis quo dolor dolorem molestiae. Vitae odit rem consequuntur commodi repudiandae earum.', 876.17, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-XGLUU1-768', 73, 'https://picsum.photos/600/600?random=69', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(769, 1, 1, 7, 'Quia ipsa 324', 'quia-ipsa-324-769', 'Amet itaque et minus iste dolores corrupti dolorem. Voluptates dolores ducimus repellat et eos ratione ut.', 129.27, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-YVCPZK-769', 62, 'https://picsum.photos/600/600?random=70', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(770, 10, 29, 1, 'Maxime quas incidunt dicta 860', 'maxime-quas-incidunt-dicta-860-770', 'Tempora qui asperiores illum perspiciatis iusto quos ad. Laudantium quas praesentium et et.', 641.82, 564.80, NULL, NULL, NULL, NULL, NULL, 'PRD-JUQOXT-770', 22, 'https://picsum.photos/600/600?random=71', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(771, 7, 21, 1, 'Est eveniet 433', 'est-eveniet-433-771', 'Quod nulla qui explicabo doloremque aut sapiente quia. Libero consequatur quisquam velit repellat delectus in aperiam. A ut a qui vero.', 470.02, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-9ISYTT-771', 42, 'https://picsum.photos/600/600?random=72', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(772, 2, 6, 1, 'Qui distinctio 528', 'qui-distinctio-528-772', 'Ut ducimus sunt maxime. Libero vel quibusdam necessitatibus. Consequatur aspernatur numquam at dolores voluptates non. Cumque suscipit explicabo reiciendis quis et et aliquid.', 371.68, 330.80, NULL, NULL, NULL, NULL, NULL, 'PRD-DWXWL2-772', 77, 'https://picsum.photos/600/600?random=73', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(773, 9, 25, 3, 'At accusantium 363', 'at-accusantium-363-773', 'Aut eos sequi est. Atque est quia explicabo.', 793.52, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-1DYWTJ-773', 19, 'https://picsum.photos/600/600?random=74', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(774, 8, 24, 1, 'Tenetur alias molestias eum 586', 'tenetur-alias-molestias-eum-586-774', 'Suscipit corrupti quaerat voluptatem error odio adipisci. Aut praesentium quisquam est qui sit nisi. Minus dignissimos iste assumenda accusamus a.', 677.32, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ZJYWRG-774', 13, 'https://picsum.photos/600/600?random=75', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(775, 5, 13, 6, 'Dolor soluta molestias saepe 355', 'dolor-soluta-molestias-saepe-355-775', 'Odit quidem ut soluta dolores dolorem odio. Sed quae corrupti dignissimos nisi id at optio.', 966.42, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-G2DL5X-775', 105, 'https://picsum.photos/600/600?random=76', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(776, 5, 14, 1, 'In veniam provident minus 130', 'in-veniam-provident-minus-130-776', 'Animi accusamus et voluptatem voluptas ullam. In natus maxime sit non totam possimus libero.', 573.81, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-66RCFQ-776', 86, 'https://picsum.photos/600/600?random=77', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(777, 9, 26, 11, 'Necessitatibus officia non 544', 'necessitatibus-officia-non-544-777', 'Cum reiciendis quam magni dicta cum. Voluptas omnis nihil numquam aspernatur quaerat repudiandae. Facilis modi nulla animi et et. Maxime voluptatem illum asperiores quibusdam totam.', 40.98, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-PT6ANZ-777', 64, 'https://picsum.photos/600/600?random=78', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(778, 5, 15, 11, 'Et rerum in quia 970', 'et-rerum-in-quia-970-778', 'Et sit suscipit voluptatibus aut autem vel repudiandae ipsa. Aspernatur aut sed rem consequatur ducimus optio. Illo dolores sed facere quam omnis corrupti.', 808.42, 695.24, NULL, NULL, NULL, NULL, NULL, 'PRD-U52Z8P-778', 115, 'https://picsum.photos/600/600?random=79', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(779, 5, 15, 7, 'Ipsum non 832', 'ipsum-non-832-779', 'Molestiae non explicabo itaque quibusdam earum dolor. Eum dolores nesciunt qui laboriosam neque. Quia nulla est repellat recusandae error ipsam. Maxime et dolore aliquid enim. Molestiae illum molestias nam ut. Assumenda et quibusdam quia fugiat.', 543.53, 451.13, NULL, NULL, NULL, NULL, NULL, 'PRD-GESUR6-779', 85, 'https://picsum.photos/600/600?random=80', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(780, 1, 1, 3, 'Aliquid commodi totam omnis 483', 'aliquid-commodi-totam-omnis-483-780', 'Aliquam eos et in asperiores. Dolorem et impedit soluta asperiores molestias. Recusandae magnam numquam itaque ut ullam fugit quia. Magnam quaerat asperiores voluptates voluptates. Sit non fugit quasi esse rem repudiandae est. Rerum nisi perspiciatis qui ut maxime explicabo amet.', 108.58, 85.78, NULL, NULL, NULL, NULL, NULL, 'PRD-2CVS6K-780', 116, 'https://picsum.photos/600/600?random=81', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(781, 10, 29, 5, 'Ut et est officiis 680', 'ut-et-est-officiis-680-781', 'Quae ipsa nemo nostrum accusantium. Iste sed est tempora animi aut. Dignissimos non fuga voluptate voluptatum. Dolores ut quibusdam odio vitae deleniti.', 937.25, 806.04, NULL, NULL, NULL, NULL, NULL, 'PRD-TPRZCR-781', 129, 'https://picsum.photos/600/600?random=82', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(782, 10, 30, 12, 'Nobis dolore 122', 'nobis-dolore-122-782', 'Aut qui voluptatem minus exercitationem totam. Eos voluptas autem hic deleniti consequuntur. Dolor enim dolore consequatur. Impedit fugit id molestiae tenetur. Aut voluptatem commodi corrupti ab consequuntur.', 800.53, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-FGOGPJ-782', 108, 'https://picsum.photos/600/600?random=83', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(783, 10, 28, 3, 'Minima cumque et 945', 'minima-cumque-et-945-783', 'Voluptatibus nesciunt vel soluta vel. Saepe eius autem ea repellat. Accusantium ut cum amet consequatur aut.', 413.65, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-L5NOIR-783', 57, 'https://picsum.photos/600/600?random=84', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(784, 5, 13, 6, 'Occaecati placeat 615', 'occaecati-placeat-615-784', 'Quam quisquam odio reprehenderit sit. Ut laborum officiis numquam enim hic dignissimos aliquam. Dolorem laborum sapiente ipsum facilis.', 137.79, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-8V64IF-784', 31, 'https://picsum.photos/600/600?random=85', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(785, 5, 15, 12, 'Blanditiis distinctio occaecati 721', 'blanditiis-distinctio-occaecati-721-785', 'Voluptas debitis reprehenderit aperiam tenetur et a. Voluptates pariatur totam commodi saepe voluptatem. Voluptate vel ab assumenda.', 715.51, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-JWQ3I3-785', 115, 'https://picsum.photos/600/600?random=86', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(786, 2, 6, 4, 'Quia non ipsa ut 521', 'quia-non-ipsa-ut-521-786', 'Nisi placeat fuga quasi eum. Natus deserunt natus quo quas dolor minus. Aut labore dolores minus unde delectus. Ipsa magni est reiciendis. Error sint nobis tempore.', 751.96, 609.09, NULL, NULL, NULL, NULL, NULL, 'PRD-4EVZY9-786', 146, 'https://picsum.photos/600/600?random=87', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(787, 5, 14, 6, 'Architecto quam quisquam 729', 'architecto-quam-quisquam-729-787', 'Occaecati iure excepturi hic nihil sint. Quis voluptatem consequatur tenetur ex eos.', 12.68, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-320AMF-787', 74, 'https://picsum.photos/600/600?random=88', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(788, 2, 6, 2, 'Nisi laboriosam dolore 528', 'nisi-laboriosam-dolore-528-788', 'Rerum nam dolorum nihil iure autem ut. Nihil est quibusdam delectus iste vero ea. Id mollitia repudiandae dolorem et rerum. Amet et consequuntur necessitatibus consequatur illum eum omnis. Omnis reprehenderit dolorem necessitatibus est ratione.', 802.56, 690.20, NULL, NULL, NULL, NULL, NULL, 'PRD-PO5JJA-788', 79, 'https://picsum.photos/600/600?random=89', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(789, 6, 18, 4, 'Dolore sapiente nobis illum 905', 'dolore-sapiente-nobis-illum-905-789', 'Ratione quisquam ut sapiente optio accusamus quis aliquam. Voluptatibus repellat et rerum deserunt. Quia aliquid aut consequatur. Et voluptate provident aut accusamus corrupti.', 650.91, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-PJNO15-789', 117, 'https://picsum.photos/600/600?random=90', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(790, 10, 30, 6, 'Eaque quaerat ut magni 691', 'eaque-quaerat-ut-magni-691-790', 'Suscipit molestias et architecto soluta. Voluptatem qui inventore sint qui veniam in veritatis. Quia alias autem officiis totam.', 379.32, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-IYYBPP-790', 0, 'https://picsum.photos/600/600?random=91', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(791, 5, 14, 9, 'Repudiandae eos 575', 'repudiandae-eos-575-791', 'Nulla sed totam autem quisquam nulla. Suscipit dolores qui consequuntur odio et rerum repellat. Qui quis autem quod consequatur ut. Voluptas aliquid non suscipit ipsam libero totam perferendis. Occaecati quae soluta numquam quos. Ex totam nisi corporis rerum in labore explicabo.', 710.86, 611.34, NULL, NULL, NULL, NULL, NULL, 'PRD-B3ZLD5-791', 117, 'https://picsum.photos/600/600?random=92', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(792, 8, 22, 8, 'Dolorum quo exercitationem doloremque 616', 'dolorum-quo-exercitationem-doloremque-616-792', 'Et corporis et voluptatem magnam et quis. Esse repellendus architecto nemo rerum sapiente enim est.', 483.96, 372.65, NULL, NULL, NULL, NULL, NULL, 'PRD-GWBKCP-792', 118, 'https://picsum.photos/600/600?random=93', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(793, 5, 13, 10, 'Recusandae culpa 809', 'recusandae-culpa-809-793', 'Quia sit unde et sunt neque ducimus. Repellat temporibus sequi magnam quaerat ut quis necessitatibus voluptatibus. Autem soluta perferendis architecto rem dolore rerum.', 803.47, 594.57, NULL, NULL, NULL, NULL, NULL, 'PRD-TTCIDS-793', 34, 'https://picsum.photos/600/600?random=94', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(794, 7, 19, 6, 'Cupiditate odio sed sunt 832', 'cupiditate-odio-sed-sunt-832-794', 'Veniam voluptatibus tempora sed animi quo. Aut rem est ex quia adipisci iure eum. Qui facere est et consectetur.', 788.74, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-MVWRL8-794', 55, 'https://picsum.photos/600/600?random=95', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(795, 4, 12, 4, 'Doloribus natus ipsum cumque 654', 'doloribus-natus-ipsum-cumque-654-795', 'Nemo incidunt et odit qui. Earum dolorum odio eos ut nihil harum iure corporis. Temporibus commodi voluptatem dignissimos et magni. Aut voluptatem et quos ut iste.', 312.31, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-IRIUX6-795', 83, 'https://picsum.photos/600/600?random=96', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(796, 8, 22, 3, 'Autem soluta nulla impedit 650', 'autem-soluta-nulla-impedit-650-796', 'Nam officia asperiores harum consectetur. Qui ut dolor est voluptates et et velit et. Voluptas dicta expedita quis delectus.', 849.55, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-X8O9T4-796', 36, 'https://picsum.photos/600/600?random=97', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(797, 4, 12, 6, 'Expedita labore sunt 848', 'expedita-labore-sunt-848-797', 'Pariatur ea odio et velit maiores animi eos. Repudiandae totam et voluptas vero molestias qui optio exercitationem. Ducimus non quibusdam et autem consequuntur magnam.', 397.65, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-RSL1UC-797', 146, 'https://picsum.photos/600/600?random=98', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(798, 8, 23, 10, 'Magnam et 192', 'magnam-et-192-798', 'Fuga magnam asperiores quia saepe adipisci error vero. Perspiciatis placeat a culpa neque. Quasi natus velit ut sed dicta. Exercitationem fuga provident dolor eligendi vel.', 377.24, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-UUM2MT-798', 59, 'https://picsum.photos/600/600?random=99', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(799, 2, 4, 7, 'A voluptas voluptatibus 157', 'a-voluptas-voluptatibus-157-799', 'Perferendis molestias facilis autem explicabo aut ab saepe iste. Nemo est est error et. Pariatur ea tempora facere molestiae quo eligendi nihil. Vel maxime maxime sint numquam sequi.', 790.47, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-XV5PGR-799', 52, 'https://picsum.photos/600/600?random=100', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(800, 7, 21, 7, 'Dolorem ab natus 731', 'dolorem-ab-natus-731-800', 'Aut ipsum voluptates nesciunt et maiores aut. Illo voluptatem placeat et facilis sunt soluta molestiae quisquam.', 216.51, 155.89, NULL, NULL, NULL, NULL, NULL, 'PRD-DTV0WZ-800', 146, 'https://picsum.photos/600/600?random=1', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(801, 7, 19, 8, 'Velit saepe adipisci 639', 'velit-saepe-adipisci-639-801', 'Vel placeat aut voluptates nulla iste aliquid ratione. Sit repudiandae quaerat est exercitationem doloribus. Iusto quidem incidunt adipisci et veritatis. Consequatur accusantium qui animi id. Doloremque vel impedit natus consequatur quod placeat est.', 506.93, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-WDLOOM-801', 1, 'https://picsum.photos/600/600?random=2', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(802, 3, 8, 5, 'Ut qui quia 323', 'ut-qui-quia-323-802', 'Velit iure sunt autem iusto veniam. Quod ad facere rerum. Nihil nulla commodi commodi eius id eius minima. Ex possimus voluptates qui. Enim voluptas qui dignissimos voluptatem aperiam nesciunt eos.', 589.46, 471.57, NULL, NULL, NULL, NULL, NULL, 'PRD-VABXXI-802', 75, 'https://picsum.photos/600/600?random=3', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(803, 6, 17, 3, 'Quidem eos 545', 'quidem-eos-545-803', 'Vitae placeat rerum aliquid iure. Nihil id iusto magni fugiat eaque.', 273.76, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-MTJK8X-803', 118, 'https://picsum.photos/600/600?random=4', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(804, 3, 7, 12, 'Optio assumenda et 993', 'optio-assumenda-et-993-804', 'Quia quod beatae velit ut est et. Commodi ut tempora quisquam at et. Saepe et assumenda doloremque nemo vel quod consequatur illo. Vitae dignissimos optio in voluptatibus nemo.', 209.19, 198.73, NULL, NULL, NULL, NULL, NULL, 'PRD-RU1AJD-804', 77, 'https://picsum.photos/600/600?random=5', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(805, 9, 27, 3, 'Esse qui consectetur sed 605', 'esse-qui-consectetur-sed-605-805', 'Ipsa est modi voluptas quasi labore unde corporis. Minus cumque possimus voluptatibus eligendi qui eveniet id. Odio aperiam at assumenda et. Illum recusandae sunt officia omnis nam.', 440.70, 365.78, NULL, NULL, NULL, NULL, NULL, 'PRD-8EMOH8-805', 90, 'https://picsum.photos/600/600?random=6', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(806, 7, 21, 7, 'Earum soluta blanditiis 777', 'earum-soluta-blanditiis-777-806', 'Qui dolore facilis qui. Necessitatibus sed culpa optio. Debitis eum velit consequatur consequuntur minima deleniti.', 860.52, 731.44, NULL, NULL, NULL, NULL, NULL, 'PRD-I9SGOV-806', 138, 'https://picsum.photos/600/600?random=7', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(807, 5, 14, 7, 'Repellendus voluptatem aut 224', 'repellendus-voluptatem-aut-224-807', 'Qui laboriosam illo impedit est dolorum veritatis. Maiores earum aut est illo ad quia. Deleniti voluptate amet inventore explicabo. Nihil minima officiis commodi recusandae.', 115.14, 104.78, NULL, NULL, NULL, NULL, NULL, 'PRD-8XL263-807', 128, 'https://picsum.photos/600/600?random=8', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(808, 3, 9, 10, 'In quos 123', 'in-quos-123-808', 'Itaque autem aut facilis corporis quam. Nam voluptatem hic accusantium omnis minima. Odio praesentium culpa qui velit. Eos consectetur optio iure incidunt incidunt et dolores.', 710.69, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-3L5BIC-808', 40, 'https://picsum.photos/600/600?random=9', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(809, 10, 28, 5, 'Itaque earum 888', 'itaque-earum-888-809', 'Deleniti eaque est ea facere quisquam. Inventore laboriosam temporibus eos illum laudantium odit. Ipsum quis ut neque. Eum cupiditate amet nihil adipisci.', 830.15, 622.61, NULL, NULL, NULL, NULL, NULL, 'PRD-4ELYPE-809', 77, 'https://picsum.photos/600/600?random=10', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(810, 1, 3, 6, 'Occaecati omnis 706', 'occaecati-omnis-706-810', 'Perspiciatis amet id nemo. Possimus velit et vero omnis esse minima consequatur. Dolorum nihil ullam corrupti suscipit quo. Et soluta nobis earum recusandae.', 916.95, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-OUYQEI-810', 67, 'https://picsum.photos/600/600?random=11', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(811, 3, 8, 12, 'Atque quo 737', 'atque-quo-737-811', 'Eius ut assumenda iure voluptatem. Iste voluptate aut et et quidem veniam rerum. Eos officia ea voluptatem excepturi vel maxime. Voluptatem adipisci alias itaque quibusdam vel deleniti.', 695.75, 647.05, NULL, NULL, NULL, NULL, NULL, 'PRD-4FOGKQ-811', 26, 'https://picsum.photos/600/600?random=12', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(812, 2, 5, 2, 'Ut doloribus 694', 'ut-doloribus-694-812', 'Recusandae mollitia provident architecto mollitia perspiciatis. Est reiciendis harum aut enim. Sit omnis ipsam sapiente dolores dolor quas est. Nisi inventore ad quasi inventore omnis.', 587.77, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-VOSNZN-812', 80, 'https://picsum.photos/600/600?random=13', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(813, 5, 13, 3, 'Sunt voluptate 759', 'sunt-voluptate-759-813', 'Sit sequi quo amet sit ex fugit. Aspernatur vel facilis sunt voluptatem deserunt sed totam. Pariatur enim quibusdam facere libero possimus voluptatem. Ad eveniet dolore quod est aut ut.', 929.53, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-7OZT69-813', 36, 'https://picsum.photos/600/600?random=14', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(814, 5, 13, 9, 'Quia quia 919', 'quia-quia-919-814', 'Id architecto ducimus dolorum nihil. Ex aut maiores vero voluptas asperiores. Est alias accusantium aspernatur consequatur quia eum.', 66.26, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-SABRGB-814', 45, 'https://picsum.photos/600/600?random=15', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(815, 8, 24, 1, 'Explicabo aliquam eius 838', 'explicabo-aliquam-eius-838-815', 'Esse eum quas deleniti qui unde. Nemo et quasi corporis veniam. Deleniti iusto iusto sit et.', 718.81, 539.11, NULL, NULL, NULL, NULL, NULL, 'PRD-HLSG6C-815', 100, 'https://picsum.photos/600/600?random=16', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(816, 8, 22, 6, 'Sunt laborum 938', 'sunt-laborum-938-816', 'Non asperiores consequuntur architecto praesentium repudiandae. Veniam ut veritatis voluptas tempore. Harum adipisci harum cum recusandae aut illum tempora.', 987.62, 809.85, NULL, NULL, NULL, NULL, NULL, 'PRD-PFIH5P-816', 1, 'https://picsum.photos/600/600?random=17', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(817, 3, 8, 8, 'Delectus minus nihil doloribus 831', 'delectus-minus-nihil-doloribus-831-817', 'Et iste voluptatem velit. Laudantium qui dolorem maiores ut in itaque. Et ad doloribus voluptatem.', 789.69, 552.78, NULL, NULL, NULL, NULL, NULL, 'PRD-JSDDJ2-817', 68, 'https://picsum.photos/600/600?random=18', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(818, 4, 10, 10, 'Vero sed unde 814', 'vero-sed-unde-814-818', 'Quia impedit quos voluptatem quis accusamus animi nihil. Debitis aut et dolore enim quos nihil harum. Consequatur ut dolore voluptatum nemo aut praesentium nisi fugiat.', 868.70, 738.40, NULL, NULL, NULL, NULL, NULL, 'PRD-FQRIJ0-818', 149, 'https://picsum.photos/600/600?random=19', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(819, 10, 30, 3, 'Soluta est 250', 'soluta-est-250-819', 'Quaerat cupiditate pariatur corrupti inventore consequatur iusto tempore sunt. Enim consequatur officia voluptate. Quo ut nam maxime voluptatem velit vero. Ipsa dolorum qui cum et aut.', 476.83, 348.09, NULL, NULL, NULL, NULL, NULL, 'PRD-RPD32Q-819', 3, 'https://picsum.photos/600/600?random=20', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(820, 10, 28, 12, 'Enim ab sapiente 932', 'enim-ab-sapiente-932-820', 'Neque voluptatem distinctio nesciunt dolore repellendus. Debitis itaque rem dolore asperiores quae. Vel id eligendi rerum tenetur quae nobis. Dolor id et recusandae aliquam illum quo beatae. Sit eum modi suscipit iusto quia et.', 252.10, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-KYBGBD-820', 65, 'https://picsum.photos/600/600?random=21', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(821, 6, 18, 12, 'Porro rerum 579', 'porro-rerum-579-821', 'Consequuntur quod reiciendis ea sint facilis sed. Eum consequatur qui earum possimus facere et. Hic pariatur veritatis mollitia omnis et provident quisquam dolore.', 670.92, 556.86, NULL, NULL, NULL, NULL, NULL, 'PRD-XI4OVT-821', 52, 'https://picsum.photos/600/600?random=22', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(822, 7, 19, 11, 'Commodi quia 200', 'commodi-quia-200-822', 'Veniam ad atque et corporis eaque minus. Animi quidem sed non ut aut sapiente. Odio dolorum est vel.', 736.54, 581.87, NULL, NULL, NULL, NULL, NULL, 'PRD-RJZZZ1-822', 4, 'https://picsum.photos/600/600?random=23', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(823, 4, 11, 2, 'Pariatur animi enim 773', 'pariatur-animi-enim-773-823', 'Autem necessitatibus qui reiciendis corporis. Et aspernatur repudiandae aliquid eum laboriosam officia saepe.', 291.15, 203.81, NULL, NULL, NULL, NULL, NULL, 'PRD-YBYCC7-823', 147, 'https://picsum.photos/600/600?random=24', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(824, 9, 25, 5, 'Voluptatibus hic 363', 'voluptatibus-hic-363-824', 'Quas praesentium nam aliquid et et amet suscipit. Est explicabo sunt nihil totam ipsa mollitia corrupti. Et nisi enim eveniet illum amet reiciendis nostrum architecto.', 450.92, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-0MMDHI-824', 69, 'https://picsum.photos/600/600?random=25', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(825, 10, 30, 10, 'Eaque accusantium autem 892', 'eaque-accusantium-autem-892-825', 'Omnis temporibus deleniti perspiciatis. Facilis optio non mollitia sed hic optio quas expedita.', 610.83, 519.21, NULL, NULL, NULL, NULL, NULL, 'PRD-OM4OTL-825', 99, 'https://picsum.photos/600/600?random=26', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(826, 7, 20, 9, 'Saepe omnis voluptatibus 573', 'saepe-omnis-voluptatibus-573-826', 'Impedit aut laborum quia dolores nemo adipisci quasi. Sed ullam quidem fuga soluta. Sapiente nulla omnis voluptatum necessitatibus optio.', 383.94, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-GFVSOU-826', 73, 'https://picsum.photos/600/600?random=27', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(827, 6, 18, 6, 'Autem quibusdam aliquid 316', 'autem-quibusdam-aliquid-316-827', 'Nobis et esse voluptatem recusandae quod voluptatem quo. Commodi ea et illum architecto et ut.', 137.34, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-CVDXPU-827', 37, 'https://picsum.photos/600/600?random=28', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(828, 8, 22, 8, 'Voluptatibus dolor 253', 'voluptatibus-dolor-253-828', 'Itaque incidunt harum ipsum fugiat quasi quis inventore. Eos sapiente sint sed praesentium nam harum. Est ratione qui dolorem et consequatur cumque et.', 836.21, 618.80, NULL, NULL, NULL, NULL, NULL, 'PRD-W13WZG-828', 125, 'https://picsum.photos/600/600?random=29', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(829, 10, 30, 2, 'Adipisci maxime 307', 'adipisci-maxime-307-829', 'Unde repellendus ea aliquam dolorem eum. Voluptatum hic commodi perspiciatis. Doloremque aperiam est eos enim iste. Accusamus doloremque sed adipisci odit suscipit in modi. Perferendis ipsam nihil repellendus at.', 464.24, 436.39, NULL, NULL, NULL, NULL, NULL, 'PRD-2X3WF5-829', 6, 'https://picsum.photos/600/600?random=30', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(830, 10, 28, 6, 'Illo quia nulla autem 590', 'illo-quia-nulla-autem-590-830', 'Sed rerum quis quae ducimus harum et. Mollitia dolores nostrum vel necessitatibus.', 576.64, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-KUCOYL-830', 18, 'https://picsum.photos/600/600?random=31', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(831, 1, 3, 6, 'Consequatur neque 266', 'consequatur-neque-266-831', 'Sed eum ex sed consequatur qui et natus voluptas. Voluptates eveniet nihil maxime quia et. Voluptas qui porro sed architecto optio aperiam.', 499.53, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-26SMJA-831', 98, 'https://picsum.photos/600/600?random=32', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(832, 2, 4, 10, 'Voluptate sunt nostrum 570', 'voluptate-sunt-nostrum-570-832', 'Quod modi non soluta quam et autem. Iste eaque nisi commodi voluptatem nam consectetur impedit. Et itaque aperiam quam et non. Ab facilis repellat optio saepe. Ut excepturi blanditiis tenetur voluptatem.', 727.45, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-UENQNA-832', 142, 'https://picsum.photos/600/600?random=33', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(833, 1, 1, 12, 'Quis repellendus voluptas fugit 112', 'quis-repellendus-voluptas-fugit-112-833', 'Pariatur expedita et laudantium esse. Temporibus voluptatem qui quidem ratione excepturi similique. Fugit qui delectus sed libero qui.', 863.42, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-T6NZZ8-833', 120, 'https://picsum.photos/600/600?random=34', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(834, 7, 19, 2, 'Iusto nulla 401', 'iusto-nulla-401-834', 'Dignissimos fuga blanditiis accusamus inventore. Cum libero temporibus perferendis voluptatem ut eaque. Culpa minus consequuntur dolores sapiente voluptas. Aut a vitae aliquam tenetur similique.', 445.60, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-HDVLLN-834', 26, 'https://picsum.photos/600/600?random=35', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(835, 3, 9, 1, 'Ex praesentium minima laudantium 717', 'ex-praesentium-minima-laudantium-717-835', 'Earum eligendi aut ut aut dolorem blanditiis. Est quae repellendus optio ad.', 194.48, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-CBWOKF-835', 108, 'https://picsum.photos/600/600?random=36', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(836, 2, 4, 6, 'Sunt quo perferendis aut 565', 'sunt-quo-perferendis-aut-565-836', 'Quia quasi modi porro officia aut inventore. Sint adipisci qui mollitia ea numquam.', 493.55, 345.49, NULL, NULL, NULL, NULL, NULL, 'PRD-J6NDBU-836', 131, 'https://picsum.photos/600/600?random=37', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(837, 3, 9, 12, 'Deleniti omnis 432', 'deleniti-omnis-432-837', 'Praesentium ipsa deleniti aliquam est. Et aut perferendis illum officia.', 786.29, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-U94WCW-837', 138, 'https://picsum.photos/600/600?random=38', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(838, 6, 18, 4, 'Unde saepe vero 441', 'unde-saepe-vero-441-838', 'Et ab labore eius provident vel sint sint necessitatibus. Dignissimos dolor iste ut magni.', 332.11, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-THRCA1-838', 55, 'https://picsum.photos/600/600?random=39', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(839, 2, 5, 12, 'Nobis nisi 479', 'nobis-nisi-479-839', 'Et sed corporis voluptas sapiente sint aliquam eos. Excepturi voluptas placeat rem optio natus.', 986.82, 749.98, NULL, NULL, NULL, NULL, NULL, 'PRD-8V1VKN-839', 116, 'https://picsum.photos/600/600?random=40', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(840, 6, 18, 8, 'Exercitationem voluptatem 693', 'exercitationem-voluptatem-693-840', 'Rerum explicabo et consequuntur vero esse. Vero tempora ut sint aut autem. Enim consectetur eligendi omnis eum accusamus ipsam. Cum unde harum nihil impedit autem.', 306.18, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-UD8NZN-840', 2, 'https://picsum.photos/600/600?random=41', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(841, 2, 4, 7, 'In sunt asperiores quia 331', 'in-sunt-asperiores-quia-331-841', 'Veniam et perferendis eveniet doloremque. Nam labore corrupti quia. Voluptas reprehenderit provident quia est corporis facere ut.', 370.92, 311.57, NULL, NULL, NULL, NULL, NULL, 'PRD-AVLCQ9-841', 44, 'https://picsum.photos/600/600?random=42', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(842, 7, 21, 9, 'A ea architecto ullam 334', 'a-ea-architecto-ullam-334-842', 'Eos qui tenetur nulla vel eos sint dolor. Dignissimos dolor autem consequatur numquam culpa atque.', 144.24, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ABUMGS-842', 92, 'https://picsum.photos/600/600?random=43', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(843, 2, 5, 1, 'Velit possimus ratione 196', 'velit-possimus-ratione-196-843', 'Nam quis officia ut esse debitis. Sit minus officia exercitationem.', 232.90, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-6LBWTG-843', 18, 'https://picsum.photos/600/600?random=44', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(844, 5, 13, 12, 'Ea enim quo 396', 'ea-enim-quo-396-844', 'Officia non eveniet dignissimos sed enim et nihil. Quia quia reprehenderit quasi. Commodi quia impedit corrupti iure maxime accusamus aliquam aut.', 446.99, 402.29, NULL, NULL, NULL, NULL, NULL, 'PRD-10QJ3R-844', 125, 'https://picsum.photos/600/600?random=45', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(845, 4, 10, 8, 'Assumenda repellat consequatur 200', 'assumenda-repellat-consequatur-200-845', 'In et id amet atque aperiam sapiente. Aut velit ratione facere exercitationem dolore iusto itaque. Sed animi accusamus error dicta. Architecto officiis tenetur et dicta et aut.', 392.65, 321.97, NULL, NULL, NULL, NULL, NULL, 'PRD-YSX9T7-845', 14, 'https://picsum.photos/600/600?random=46', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(846, 2, 4, 7, 'Et et 176', 'et-et-176-846', 'A et eius nobis enim temporibus ut sequi. Magni voluptas labore ea qui eveniet. Et illum corrupti ut quis.', 33.67, 27.61, NULL, NULL, NULL, NULL, NULL, 'PRD-9J26GZ-846', 92, 'https://picsum.photos/600/600?random=47', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(847, 4, 11, 12, 'Eum quod voluptatem 771', 'eum-quod-voluptatem-771-847', 'Itaque iure in quia voluptas nihil accusantium. Harum iure placeat dolor aut deserunt dignissimos. Error qui et placeat unde. Illo quia quis beatae porro vitae.', 137.69, 96.38, NULL, NULL, NULL, NULL, NULL, 'PRD-AP7R1S-847', 40, 'https://picsum.photos/600/600?random=48', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(848, 7, 20, 7, 'Sed sunt 197', 'sed-sunt-197-848', 'Perferendis ipsam fugit laborum molestiae. Ut in voluptates similique quibusdam sed quos. Exercitationem sit et incidunt et.', 406.48, 292.67, NULL, NULL, NULL, NULL, NULL, 'PRD-DQMYMJ-848', 78, 'https://picsum.photos/600/600?random=49', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(849, 5, 13, 1, 'Sit eum voluptatem at 582', 'sit-eum-voluptatem-at-582-849', 'Perspiciatis debitis rerum illum debitis quasi sapiente maxime. Aliquam labore dignissimos blanditiis dolore. Porro ad error numquam non blanditiis sit.', 84.54, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-H2QUQ5-849', 33, 'https://picsum.photos/600/600?random=50', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(850, 2, 5, 7, 'Praesentium quis repellendus unde 384', 'praesentium-quis-repellendus-unde-384-850', 'Qui hic non rem error. Mollitia id cupiditate exercitationem fuga. Veritatis ut quis numquam quos porro voluptatem. Pariatur eaque consequatur quaerat officia. Commodi id ipsam aspernatur neque dolor accusamus. Ipsam tenetur eius rem.', 22.64, 20.83, NULL, NULL, NULL, NULL, NULL, 'PRD-VC71R1-850', 147, 'https://picsum.photos/600/600?random=51', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(851, 8, 24, 12, 'Ut et 667', 'ut-et-667-851', 'Itaque et repudiandae aut at. Facilis laudantium molestiae error ut non placeat sed. Nisi amet et eius velit. Commodi officiis reprehenderit ad laudantium enim suscipit itaque nulla.', 741.64, 533.98, NULL, NULL, NULL, NULL, NULL, 'PRD-JKAHLQ-851', 53, 'https://picsum.photos/600/600?random=52', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(852, 6, 16, 12, 'Dolorem impedit commodi at 670', 'dolorem-impedit-commodi-at-670-852', 'Rerum quas dolorum nisi nihil exercitationem est. Asperiores tenetur sint consequatur et eveniet velit. Praesentium molestiae quidem nesciunt explicabo in.', 155.81, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-M33EGE-852', 86, 'https://picsum.photos/600/600?random=53', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(853, 7, 20, 3, 'Deserunt delectus dolorum ut 331', 'deserunt-delectus-dolorum-ut-331-853', 'Velit iusto eligendi ad molestias dignissimos. Nobis quos magnam aut. Sed dolorem iste eligendi sit. Tempora ratione sit beatae vitae accusantium. Enim consequatur qui officiis consectetur vel quam.', 947.12, 662.98, NULL, NULL, NULL, NULL, NULL, 'PRD-8UXRGN-853', 67, 'https://picsum.photos/600/600?random=54', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(854, 5, 14, 11, 'Quis soluta sint consequuntur 721', 'quis-soluta-sint-consequuntur-721-854', 'Et aut et qui fugit sint sapiente. Vel et ea iure tempore ut cumque et eum. Velit et ratione laboriosam rem. Eos et et consequatur sed.', 21.01, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ND4BGS-854', 83, 'https://picsum.photos/600/600?random=55', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(855, 5, 13, 12, 'Tenetur ex nemo 592', 'tenetur-ex-nemo-592-855', 'Sit quisquam voluptas aspernatur laborum. Delectus mollitia repellat laborum cupiditate magnam eligendi ea. Omnis hic quia repellat repellat. Sequi est molestiae sequi rem molestiae blanditiis.', 812.48, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-C0X9TQ-855', 126, 'https://picsum.photos/600/600?random=56', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(856, 5, 15, 10, 'Molestiae ea repellat eum 302', 'molestiae-ea-repellat-eum-302-856', 'Nobis ut nobis numquam quos omnis nihil minima. Sed dignissimos magnam in et sit qui et error. Inventore voluptatem hic numquam dolorem.', 130.44, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-FPZNDS-856', 55, 'https://picsum.photos/600/600?random=57', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(857, 8, 24, 7, 'Aut consequatur sit 828', 'aut-consequatur-sit-828-857', 'Consectetur quia aut dolorum alias nulla sit. Et quia voluptas adipisci omnis dolorum placeat et voluptas.', 33.54, 31.19, NULL, NULL, NULL, NULL, NULL, 'PRD-FMMACG-857', 44, 'https://picsum.photos/600/600?random=58', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(858, 9, 26, 1, 'Omnis ut 629', 'omnis-ut-629-858', 'Consequatur sint unde eaque asperiores. Et iure veniam ut necessitatibus rerum perferendis. Suscipit et necessitatibus velit est hic.', 326.96, 310.61, NULL, NULL, NULL, NULL, NULL, 'PRD-2KFY5T-858', 72, 'https://picsum.photos/600/600?random=59', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(859, 4, 11, 2, 'Velit et tempora 664', 'velit-et-tempora-664-859', 'Aut rerum ad earum voluptas voluptatum rerum fugit. Recusandae rerum esse animi dolorum est dolorum dolores voluptatem. Nihil sed dolor nisi sunt.', 185.37, 176.10, NULL, NULL, NULL, NULL, NULL, 'PRD-QTHQUA-859', 26, 'https://picsum.photos/600/600?random=60', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(860, 4, 10, 4, 'Aliquam recusandae 223', 'aliquam-recusandae-223-860', 'Repudiandae quia provident autem voluptatem. Consequatur est error vitae corporis vero iure aut ut. Excepturi sequi repudiandae qui eos assumenda. Vel qui fuga et quidem et et vitae vel.', 865.07, 752.61, NULL, NULL, NULL, NULL, NULL, 'PRD-1QOVSM-860', 101, 'https://picsum.photos/600/600?random=61', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(861, 6, 18, 6, 'Qui ducimus 977', 'qui-ducimus-977-861', 'Laboriosam enim esse autem eaque similique omnis. Enim porro omnis sit odio est et. Dolor ex at voluptatum alias enim est est qui.', 888.03, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-3XT5AF-861', 146, 'https://picsum.photos/600/600?random=62', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(862, 9, 25, 7, 'Sapiente qui maxime cum 791', 'sapiente-qui-maxime-cum-791-862', 'Numquam ut quaerat dolores rerum est sapiente. Qui et facilis veritatis eum commodi nihil. Est temporibus officia quia in vel vel. Unde ipsum exercitationem facilis fuga.', 326.52, 310.19, NULL, NULL, NULL, NULL, NULL, 'PRD-VSGMPT-862', 112, 'https://picsum.photos/600/600?random=63', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(863, 2, 6, 9, 'Sapiente voluptate quo quos 165', 'sapiente-voluptate-quo-quos-165-863', 'Aut et commodi in qui. Sed in quia voluptatem atque beatae dolores a. Ipsum aliquam fugiat et sunt consequatur. Aut totam veniam perferendis quos explicabo aliquam. Sed nobis aspernatur excepturi ut.', 918.96, 698.41, NULL, NULL, NULL, NULL, NULL, 'PRD-D6ZHDT-863', 32, 'https://picsum.photos/600/600?random=64', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(864, 1, 3, 12, 'Ipsum occaecati 763', 'ipsum-occaecati-763-864', 'Ea enim est sed molestiae quae saepe est qui. Aut ut sed qui explicabo accusantium ut. Et nobis dolorem animi porro consequatur et. Ipsam cumque laudantium quidem ratione quis explicabo saepe.', 701.17, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-SH8MGK-864', 40, 'https://picsum.photos/600/600?random=65', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(865, 9, 26, 12, 'Est id ut 761', 'est-id-ut-761-865', 'Nostrum consequatur laboriosam et at. Maiores maiores tempora asperiores ea. Explicabo perspiciatis vel minus magni.', 309.23, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-4TVCED-865', 35, 'https://picsum.photos/600/600?random=66', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(866, 8, 22, 6, 'Et dolorem perferendis molestiae 205', 'et-dolorem-perferendis-molestiae-205-866', 'Rerum inventore laborum dolor exercitationem. Et id sit quia magni iste iusto dolorum. Error iste aliquid quia quaerat placeat nobis natus error.', 230.10, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-PLIAJG-866', 141, 'https://picsum.photos/600/600?random=67', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(867, 8, 22, 7, 'Ut impedit 185', 'ut-impedit-185-867', 'Explicabo quisquam ducimus eligendi autem vero. Consequuntur deleniti aperiam dolorum debitis alias.', 898.84, 781.99, NULL, NULL, NULL, NULL, NULL, 'PRD-RES4XC-867', 134, 'https://picsum.photos/600/600?random=68', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(868, 9, 27, 6, 'Et eius 219', 'et-eius-219-868', 'Magnam quidem modi itaque. Unde ea quae delectus commodi soluta consequuntur temporibus. Qui totam et adipisci doloremque alias repellendus illo. Alias sunt et voluptas et labore quia.', 32.16, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-EPKDCB-868', 143, 'https://picsum.photos/600/600?random=69', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(869, 10, 30, 6, 'Tempora qui accusamus 887', 'tempora-qui-accusamus-887-869', 'Omnis omnis sint enim eius dolorem et. At quam placeat qui omnis dicta tenetur. Unde nobis deleniti quia. Exercitationem quia expedita suscipit in. Et incidunt dolorem ullam distinctio quo omnis illum.', 583.99, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-HLVDGN-869', 133, 'https://picsum.photos/600/600?random=70', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(870, 8, 24, 11, 'Cumque architecto 138', 'cumque-architecto-138-870', 'Tempora sint fugit doloribus quo facilis voluptatem. Aut vitae itaque molestiae eveniet excepturi.', 706.20, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-WNDKQI-870', 77, 'https://picsum.photos/600/600?random=71', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(871, 9, 25, 1, 'Sit veniam 202', 'sit-veniam-202-871', 'Cupiditate nihil ut architecto. Quis ullam praesentium aut doloribus. Unde quis suscipit quo ratione molestias iusto.', 910.16, 837.35, NULL, NULL, NULL, NULL, NULL, 'PRD-NH0FSY-871', 47, 'https://picsum.photos/600/600?random=72', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(872, 5, 15, 3, 'Quia eum magnam nihil 324', 'quia-eum-magnam-nihil-324-872', 'Aspernatur laboriosam voluptatibus et harum. Quo voluptatem rerum autem natus qui eum. Voluptatem sed magni consectetur aperiam pariatur. Est sunt blanditiis nulla magnam perspiciatis quos eveniet optio. Ipsum quis debitis delectus odio.', 760.55, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-HTLIVI-872', 111, 'https://picsum.photos/600/600?random=73', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(873, 1, 2, 8, 'Mollitia et 658', 'mollitia-et-658-873', 'Voluptatem excepturi qui consequatur libero. Non est et autem beatae dicta officiis laboriosam explicabo.', 855.17, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-SEOWIK-873', 137, 'https://picsum.photos/600/600?random=74', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(874, 2, 4, 12, 'Magni quia modi sunt 795', 'magni-quia-modi-sunt-795-874', 'Sunt ipsum tempore unde dolor delectus inventore. Laborum accusantium quidem fugiat ut est. Aut et voluptatem quia ullam illo eligendi rem culpa.', 430.65, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-NPKXMN-874', 146, 'https://picsum.photos/600/600?random=75', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(875, 1, 3, 4, 'Vitae et officia qui 674', 'vitae-et-officia-qui-674-875', 'Necessitatibus aliquam et quia enim. Tempora repellendus a consequatur iure illo inventore. Ea illo minima harum cupiditate sed.', 550.99, 512.42, NULL, NULL, NULL, NULL, NULL, 'PRD-POXBOX-875', 10, 'https://picsum.photos/600/600?random=76', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(876, 10, 30, 8, 'Veritatis nostrum minima esse 102', 'veritatis-nostrum-minima-esse-102-876', 'Alias molestiae rerum sed delectus ut. Beatae quis odio quod vel qui ad. Iste id quae enim dolor earum voluptates sit. Sint necessitatibus quo iste consequatur. Aspernatur amet possimus maxime porro soluta vel.', 142.22, 106.67, NULL, NULL, NULL, NULL, NULL, 'PRD-YPMK0H-876', 30, 'https://picsum.photos/600/600?random=77', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(877, 6, 17, 2, 'Impedit optio 125', 'impedit-optio-125-877', 'Dignissimos aut modi veniam recusandae pariatur numquam eos. Iste sit est sed omnis officia quis voluptatum. Aut veniam quod iure.', 151.87, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-2EJ0OV-877', 69, 'https://picsum.photos/600/600?random=78', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(878, 1, 3, 6, 'Doloribus veniam vitae 683', 'doloribus-veniam-vitae-683-878', 'Ea maxime ipsa praesentium hic est eius doloribus. Placeat quia dolore dolore saepe dolorem temporibus ipsum quidem. Sequi sunt enim odio natus aut. Est quibusdam velit enim unde. Aliquid inventore itaque consequatur consequatur. Minima harum nam sapiente culpa exercitationem aperiam suscipit.', 630.46, 479.15, NULL, NULL, NULL, NULL, NULL, 'PRD-77GZ9G-878', 19, 'https://picsum.photos/600/600?random=79', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(879, 1, 1, 2, 'Inventore qui 145', 'inventore-qui-145-879', 'Ipsa laudantium perferendis delectus aut. Ea aut et enim possimus molestiae veniam eligendi. Ut labore mollitia est est laboriosam. Voluptatem harum dolores ad quia soluta ipsa.', 925.13, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-XOENKF-879', 2, 'https://picsum.photos/600/600?random=80', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(880, 4, 12, 2, 'Inventore voluptas vero 728', 'inventore-voluptas-vero-728-880', 'Architecto at laboriosam provident quo assumenda asperiores veritatis. Harum voluptas laudantium hic eaque sed soluta nam. Aut non sint facilis explicabo quaerat. Et et reiciendis omnis eveniet sunt sed architecto in. Pariatur doloremque cumque sunt voluptatem et iure totam.', 68.56, 51.42, NULL, NULL, NULL, NULL, NULL, 'PRD-XYQ8EP-880', 81, 'https://picsum.photos/600/600?random=81', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(881, 3, 8, 11, 'Quod quo 459', 'quod-quo-459-881', 'Culpa corrupti aut distinctio similique quia placeat earum cumque. Explicabo accusamus voluptates eveniet maxime et cumque. Excepturi voluptatum ducimus occaecati explicabo quia nihil quisquam. Tempora voluptas voluptatibus id aspernatur.', 484.72, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-EE8SGX-881', 49, 'https://picsum.photos/600/600?random=82', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(882, 6, 17, 5, 'Qui et perferendis 605', 'qui-et-perferendis-605-882', 'Occaecati ex dolorem aut autem. Qui corrupti totam est modi dolorem.', 23.09, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-KRTRIE-882', 65, 'https://picsum.photos/600/600?random=83', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(883, 9, 26, 10, 'Deserunt eum excepturi 431', 'deserunt-eum-excepturi-431-883', 'Amet culpa possimus tenetur ipsa aut dignissimos vitae beatae. Sed perferendis ut aliquid cupiditate quasi. Vero aperiam qui quia deserunt qui repellat rerum qui.', 613.50, 453.99, NULL, NULL, NULL, NULL, NULL, 'PRD-I3A1ZX-883', 20, 'https://picsum.photos/600/600?random=84', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(884, 9, 27, 4, 'Consequuntur id beatae libero 561', 'consequuntur-id-beatae-libero-561-884', 'Libero vitae esse repudiandae facere et laboriosam sed. Est occaecati voluptatem porro consequatur iusto ut. Nihil id culpa illum laborum similique explicabo fuga.', 234.62, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-SNQQLX-884', 99, 'https://picsum.photos/600/600?random=85', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(885, 3, 9, 3, 'Magni excepturi dignissimos 859', 'magni-excepturi-dignissimos-859-885', 'Nobis quod quo soluta qui mollitia. Quia incidunt voluptates non. Perspiciatis facilis eos tempora molestiae. Eum ipsa eligendi animi sunt.', 795.04, 651.93, NULL, NULL, NULL, NULL, NULL, 'PRD-DJFDWF-885', 142, 'https://picsum.photos/600/600?random=86', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(886, 6, 16, 8, 'Vero sint 967', 'vero-sint-967-886', 'Non qui est eius officia quo voluptatem molestias. Cumque ut reprehenderit expedita. Sequi ut tempora voluptatem sit modi dolores. Nostrum consequuntur doloribus aut illum veritatis et rerum.', 72.56, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-Q831KD-886', 85, 'https://picsum.photos/600/600?random=87', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(887, 10, 28, 9, 'Rerum velit excepturi repellat 239', 'rerum-velit-excepturi-repellat-239-887', 'Delectus illo aliquam similique voluptates impedit consequatur. Animi veritatis sint et aperiam repellat sit officiis. Quidem sed placeat nostrum est deleniti omnis delectus ut.', 140.50, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-QPFWXX-887', 34, 'https://picsum.photos/600/600?random=88', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(888, 4, 11, 10, 'Perspiciatis dolor dolor 913', 'perspiciatis-dolor-dolor-913-888', 'Nam facere sit aperiam iure nemo dolore magni. Perspiciatis laudantium atque aliquam possimus eius ut doloribus dolores. Maxime adipisci veritatis velit voluptates vero aut quod magnam.', 290.73, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-XCCGZF-888', 13, 'https://picsum.photos/600/600?random=89', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45');
INSERT INTO `products` (`id`, `category_id`, `sub_category_id`, `brand_id`, `name`, `slug`, `description`, `price`, `sale_price`, `discount_type`, `discount_value`, `discount_start_date`, `discount_end_date`, `video_link`, `sku`, `quantity`, `image`, `status`, `created_at`, `updated_at`) VALUES
(889, 5, 13, 9, 'Et voluptates voluptas 351', 'et-voluptates-voluptas-351-889', 'Blanditiis porro quis eaque voluptas id vel. Dolorem qui id ullam quae adipisci est cumque. Et itaque id delectus dolor.', 565.88, 396.12, NULL, NULL, NULL, NULL, NULL, 'PRD-YPAOCT-889', 15, 'https://picsum.photos/600/600?random=90', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(890, 8, 23, 3, 'Eos quos ad 813', 'eos-quos-ad-813-890', 'Repellendus vel dolorem ea odio libero consequatur consequatur. Fugiat reiciendis dolore est amet. Quibusdam sit magnam possimus omnis. Quia consectetur voluptatem delectus eum illo.', 395.48, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-FWFXIF-890', 47, 'https://picsum.photos/600/600?random=91', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(891, 5, 13, 8, 'Eius harum ut 799', 'eius-harum-ut-799-891', 'Magnam et nisi aut. Sequi repellendus quis modi ullam nesciunt a. Iusto rerum accusantium aut quidem dolorem.', 724.11, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-DGTE0R-891', 23, 'https://picsum.photos/600/600?random=92', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(892, 4, 12, 1, 'Cupiditate voluptates voluptas ad 971', 'cupiditate-voluptates-voluptas-ad-971-892', 'Atque voluptate qui rerum ratione asperiores qui. Et maiores nisi omnis vel voluptatem ducimus neque. Totam in voluptas velit voluptas. Eius quas dolorum sunt et qui minima. Dolorum ut quam a repudiandae.', 611.22, 501.20, NULL, NULL, NULL, NULL, NULL, 'PRD-VSXLQG-892', 45, 'https://picsum.photos/600/600?random=93', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(893, 9, 25, 11, 'Ut est 536', 'ut-est-536-893', 'Debitis laboriosam odio est perferendis veniam debitis dolor consectetur. Impedit quo sit accusantium natus. Dignissimos temporibus reiciendis quisquam non et accusamus.', 432.30, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-6K2XZ3-893', 101, 'https://picsum.photos/600/600?random=94', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(894, 6, 16, 12, 'Laborum magnam magni non 606', 'laborum-magnam-magni-non-606-894', 'Facere voluptate sed quae assumenda veritatis. Corporis ipsam nulla neque quasi.', 454.94, 386.70, NULL, NULL, NULL, NULL, NULL, 'PRD-YGVMAE-894', 1, 'https://picsum.photos/600/600?random=95', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(895, 10, 30, 2, 'Commodi qui ut aliquam 763', 'commodi-qui-ut-aliquam-763-895', 'Quo veniam non natus et amet id quisquam. Esse blanditiis labore assumenda velit illum vel molestiae. Dolor officiis eaque quia sint esse.', 25.92, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-HBSKLJ-895', 70, 'https://picsum.photos/600/600?random=96', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(896, 6, 17, 10, 'Aut ut animi 496', 'aut-ut-animi-496-896', 'Qui ducimus sed ea dolores minus. Eius error iusto quas ipsum eos quia quis consequuntur. Non est et rerum doloremque voluptatem perferendis voluptates.', 877.81, 719.80, NULL, NULL, NULL, NULL, NULL, 'PRD-N0TYZJ-896', 128, 'https://picsum.photos/600/600?random=97', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(897, 6, 16, 1, 'Rerum mollitia 964', 'rerum-mollitia-964-897', 'Dicta sit est voluptas qui ut autem. Asperiores temporibus ut neque cupiditate totam. Enim quia numquam facere cum exercitationem vel vitae.', 123.17, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-JUJGJO-897', 95, 'https://picsum.photos/600/600?random=98', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(898, 3, 7, 11, 'Sit eveniet 956', 'sit-eveniet-956-898', 'Accusantium expedita qui illum et. Eveniet est sed quas aut. Consequatur numquam sit voluptate aliquam et.', 168.31, 127.92, NULL, NULL, NULL, NULL, NULL, 'PRD-DI8MUD-898', 15, 'https://picsum.photos/600/600?random=99', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(899, 7, 19, 7, 'Sapiente consequatur sit et 134', 'sapiente-consequatur-sit-et-134-899', 'Possimus ut eum maxime corporis quisquam ut. Perspiciatis ducimus necessitatibus aut non soluta. Quis et tempora nihil voluptas veritatis placeat consequuntur.', 529.65, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-NYHN9T-899', 37, 'https://picsum.photos/600/600?random=100', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(900, 5, 14, 1, 'Est veniam 887', 'est-veniam-887-900', 'Odit dolore dolor ea perspiciatis. Tenetur est iure aliquam. Consectetur velit nisi natus inventore.', 575.14, 483.12, NULL, NULL, NULL, NULL, NULL, 'PRD-3JJRVU-900', 53, 'https://picsum.photos/600/600?random=1', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(901, 6, 16, 6, 'Minima dolorum 554', 'minima-dolorum-554-901', 'Adipisci voluptas possimus nulla sit et. Dolorem cupiditate a sed ea quaerat. Aperiam ducimus quisquam incidunt vel.', 415.81, 378.39, NULL, NULL, NULL, NULL, NULL, 'PRD-NUVBAJ-901', 143, 'https://picsum.photos/600/600?random=2', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(902, 2, 4, 8, 'Aspernatur eos 733', 'aspernatur-eos-733-902', 'Ea tenetur odit consequatur sequi. Quia dicta inventore nulla autem eum voluptas sint nostrum. Velit porro est sapiente dolores quam omnis est. Provident qui repellat nulla illo autem ut autem quod. Molestiae libero facilis esse.', 314.62, 295.74, NULL, NULL, NULL, NULL, NULL, 'PRD-G6STB8-902', 21, 'https://picsum.photos/600/600?random=3', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(903, 8, 24, 7, 'Ad accusantium 552', 'ad-accusantium-552-903', 'Voluptas sint soluta est. Aut odit eius vel mollitia.', 790.34, 569.04, NULL, NULL, NULL, NULL, NULL, 'PRD-BSG059-903', 5, 'https://picsum.photos/600/600?random=4', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(904, 4, 10, 12, 'Consectetur tempore veritatis 303', 'consectetur-tempore-veritatis-303-904', 'Porro repudiandae sed impedit qui exercitationem inventore eos. Itaque recusandae eius distinctio rerum. Vitae et sit nam id. Perspiciatis quo dolorem ea ea reprehenderit.', 451.88, 361.50, NULL, NULL, NULL, NULL, NULL, 'PRD-P0VPNF-904', 24, 'https://picsum.photos/600/600?random=5', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(905, 3, 9, 7, 'Quos velit 965', 'quos-velit-965-905', 'Soluta quia commodi quia odit ut velit. Enim officiis consectetur fuga nemo rem. Cum itaque voluptatem perspiciatis.', 717.40, 616.96, NULL, NULL, NULL, NULL, NULL, 'PRD-QT1PKQ-905', 105, 'https://picsum.photos/600/600?random=6', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(906, 1, 2, 12, 'Est consequuntur ipsam 565', 'est-consequuntur-ipsam-565-906', 'Et tempora accusantium sint corporis odit. Autem vel laboriosam commodi eum. In numquam nobis dignissimos totam.', 216.08, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-F3WWBQ-906', 72, 'https://picsum.photos/600/600?random=7', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(907, 1, 3, 8, 'Aut eligendi aliquam incidunt 100', 'aut-eligendi-aliquam-incidunt-100-907', 'Voluptatibus sit nulla enim qui culpa facere. Possimus aliquid eum sunt dicta tenetur ipsa. Rerum reprehenderit ratione officia omnis error ad qui. Rerum repudiandae repellendus repudiandae eum quia nihil.', 833.38, 741.71, NULL, NULL, NULL, NULL, NULL, 'PRD-EDCVIT-907', 24, 'https://picsum.photos/600/600?random=8', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(908, 7, 19, 12, 'Accusamus modi et 992', 'accusamus-modi-et-992-908', 'Et debitis recusandae nemo et. Vel quam nobis eos porro ipsa ipsa molestiae id. Aliquid quas dicta neque voluptatem id. Ab corporis facilis quae commodi qui occaecati officia.', 142.64, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-X2ZK2U-908', 4, 'https://picsum.photos/600/600?random=9', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(909, 5, 14, 4, 'Recusandae et nihil 354', 'recusandae-et-nihil-354-909', 'Aut voluptas commodi ut ea quis quae quod. Vel et fugiat perferendis aut praesentium nisi sunt. Aliquid sit officiis et.', 537.05, 381.31, NULL, NULL, NULL, NULL, NULL, 'PRD-XJFW5B-909', 36, 'https://picsum.photos/600/600?random=10', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(910, 4, 11, 6, 'Magni architecto atque 310', 'magni-architecto-atque-310-910', 'Alias saepe ut error enim voluptatibus odio. Nihil et consectetur ea excepturi occaecati. A corrupti quam pariatur. Quis dignissimos et aliquam perferendis.', 464.41, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-PPE52L-910', 138, 'https://picsum.photos/600/600?random=11', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(911, 5, 14, 11, 'Quis illo tenetur 853', 'quis-illo-tenetur-853-911', 'Eum molestias eum sunt adipisci. Laudantium consectetur autem illo officia veritatis et exercitationem.', 676.71, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-27NQID-911', 111, 'https://picsum.photos/600/600?random=12', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(912, 7, 21, 8, 'Amet necessitatibus 163', 'amet-necessitatibus-163-912', 'Dolorum consectetur dolore quae maxime aliquid enim doloremque. Est corporis ut quia minima voluptas aperiam. Iusto et aut rerum blanditiis.', 274.79, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-I5JHOM-912', 42, 'https://picsum.photos/600/600?random=13', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(913, 4, 11, 11, 'Qui eligendi 248', 'qui-eligendi-248-913', 'Dolores animi ut expedita corporis iusto. Et harum minima ut accusamus. Et eum eos commodi distinctio. Dolor et aut veniam maiores reiciendis et error.', 243.22, 231.06, NULL, NULL, NULL, NULL, NULL, 'PRD-QRSB6F-913', 91, 'https://picsum.photos/600/600?random=14', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(914, 2, 6, 6, 'Temporibus sapiente debitis maiores 312', 'temporibus-sapiente-debitis-maiores-312-914', 'Quia non aut repellat assumenda quibusdam optio. Ex quia est repellat velit est impedit. Dolorem veniam saepe esse ea perspiciatis. Est asperiores libero voluptatem laboriosam veniam et.', 561.54, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-MZCCKN-914', 99, 'https://picsum.photos/600/600?random=15', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(915, 1, 2, 8, 'Sapiente facere 241', 'sapiente-facere-241-915', 'Occaecati non qui culpa ut voluptates quia. Porro et velit alias neque molestiae. Fugit et aut et officiis. Delectus corporis deleniti et commodi cum necessitatibus aliquam.', 874.37, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-GZC2AE-915', 60, 'https://picsum.photos/600/600?random=16', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(916, 10, 29, 5, 'Sit sed non 783', 'sit-sed-non-783-916', 'Eos consequuntur perspiciatis eius. Molestiae voluptatum corrupti saepe. Soluta voluptates ducimus voluptate ipsum ex non. Eius qui neque eveniet labore sapiente optio.', 157.96, 145.32, NULL, NULL, NULL, NULL, NULL, 'PRD-FPIKDZ-916', 114, 'https://picsum.photos/600/600?random=17', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(917, 1, 1, 5, 'Magni qui optio 880', 'magni-qui-optio-880-917', 'Aliquam non voluptatem cumque nisi laudantium error dolores. Iure velit sit aliquid temporibus harum id optio. Accusamus suscipit voluptas accusantium consequatur deleniti voluptates a et.', 696.85, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-CGLYGF-917', 47, 'https://picsum.photos/600/600?random=18', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(918, 8, 22, 8, 'Natus odit numquam 291', 'natus-odit-numquam-291-918', 'Tenetur non sit non tempore consequatur quae totam. A neque nobis id fuga sed. Vero dolores fugiat qui ratione id in. Omnis cupiditate numquam dolores eum dolores optio veniam. Dolores cupiditate vero tempora animi quaerat.', 256.80, 233.69, NULL, NULL, NULL, NULL, NULL, 'PRD-L6ALML-918', 101, 'https://picsum.photos/600/600?random=19', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(919, 10, 29, 12, 'Fugit voluptatibus aspernatur 990', 'fugit-voluptatibus-aspernatur-990-919', 'Suscipit maxime ut autem qui adipisci. Rerum sed sit laborum dolor enim porro. Reiciendis sed nemo beatae maiores aliquid culpa eligendi velit. Distinctio fuga hic et necessitatibus aut esse culpa. Nostrum omnis porro molestiae ex enim ullam perspiciatis.', 57.08, 39.96, NULL, NULL, NULL, NULL, NULL, 'PRD-EG7JZ0-919', 6, 'https://picsum.photos/600/600?random=20', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(920, 7, 19, 10, 'Odit consequatur 642', 'odit-consequatur-642-920', 'Qui nobis est dolorem voluptatibus tempore quis. Perferendis eaque asperiores quaerat eveniet quam sunt. Ducimus aut illo deserunt et mollitia.', 807.03, 597.20, NULL, NULL, NULL, NULL, NULL, 'PRD-HS1KPY-920', 65, 'https://picsum.photos/600/600?random=21', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(921, 5, 13, 12, 'Sunt aspernatur alias et 775', 'sunt-aspernatur-alias-et-775-921', 'Provident totam adipisci atque dolorem vel aut ipsa aut. Non cum id id sit placeat eum voluptates. Id porro ea exercitationem quaerat vel illo. In tempora ut maxime sit sint iste vel.', 859.39, 816.42, NULL, NULL, NULL, NULL, NULL, 'PRD-JK4OXN-921', 131, 'https://picsum.photos/600/600?random=22', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(922, 5, 14, 3, 'Sequi aut et ut 174', 'sequi-aut-et-ut-174-922', 'Sit reiciendis molestiae vitae beatae. Distinctio placeat repellendus aut est est rerum facilis. Eveniet consequatur rerum sit rerum.', 904.71, 696.63, NULL, NULL, NULL, NULL, NULL, 'PRD-CUOWXZ-922', 112, 'https://picsum.photos/600/600?random=23', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(923, 9, 27, 8, 'Fugiat voluptas odio 769', 'fugiat-voluptas-odio-769-923', 'Asperiores ipsa deserunt voluptatem quia dolore ea architecto quidem. Pariatur optio ut et et quis et magnam. Animi iusto velit a aut voluptatum.', 284.77, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-UFAWCB-923', 146, 'https://picsum.photos/600/600?random=24', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(924, 3, 8, 8, 'Distinctio quia 931', 'distinctio-quia-931-924', 'Unde neque aliquam quod et corporis non. Tempore sed impedit qui. Nihil ut eos perferendis minima aut. Et hic tempore rerum eos eos omnis placeat. Repellendus accusamus sunt ut impedit.', 251.70, 231.56, NULL, NULL, NULL, NULL, NULL, 'PRD-B2KHSZ-924', 15, 'https://picsum.photos/600/600?random=25', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(925, 7, 20, 5, 'Ut illo quam qui 800', 'ut-illo-quam-qui-800-925', 'Et in dolor aspernatur tempora ducimus temporibus fugit. Rerum nihil officia aut repellendus at et eligendi. Officia rerum voluptatem ab vero reiciendis cum rerum porro. Eum vel non ut debitis sit impedit.', 409.42, 307.07, NULL, NULL, NULL, NULL, NULL, 'PRD-JER4ZS-925', 25, 'https://picsum.photos/600/600?random=26', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(926, 7, 19, 11, 'Consequatur labore 211', 'consequatur-labore-211-926', 'Tempore nihil pariatur doloremque ullam dolore rerum beatae. Autem fugiat sit id odio incidunt optio quis. Est nisi ipsum est et velit quis.', 785.66, 549.96, NULL, NULL, NULL, NULL, NULL, 'PRD-YKMKPS-926', 49, 'https://picsum.photos/600/600?random=27', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(927, 6, 16, 4, 'Sed quisquam dolor 722', 'sed-quisquam-dolor-722-927', 'Est eum porro perferendis et omnis vitae est. Veritatis impedit eum quo odit unde. Libero tempore et ut dolorum qui assumenda. Ullam pariatur libero exercitationem inventore. Culpa provident omnis consequatur quam in velit animi.', 998.80, 779.06, NULL, NULL, NULL, NULL, NULL, 'PRD-N6NEG0-927', 28, 'https://picsum.photos/600/600?random=28', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(928, 7, 19, 5, 'Veritatis mollitia 119', 'veritatis-mollitia-119-928', 'Beatae omnis impedit dolores ab in velit voluptatibus et. Vero dolore officiis dolor quisquam corrupti qui. Nesciunt corporis delectus possimus eligendi laboriosam.', 287.82, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-OZOKAJ-928', 76, 'https://picsum.photos/600/600?random=29', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(929, 6, 16, 9, 'Animi sit amet error 873', 'animi-sit-amet-error-873-929', 'Aliquid quia quis eligendi sapiente dolor. Praesentium animi sit hic facilis illum. Explicabo illum vero illo numquam.', 785.35, 675.40, NULL, NULL, NULL, NULL, NULL, 'PRD-GV1FU2-929', 121, 'https://picsum.photos/600/600?random=30', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(930, 9, 27, 3, 'Minima aperiam soluta et 467', 'minima-aperiam-soluta-et-467-930', 'Quae temporibus sunt officia eum. Qui fugit consequatur voluptates quia voluptatem. Voluptatem fugiat fugit eum eveniet sed voluptatum suscipit. Soluta similique pariatur cumque possimus. Sequi odit nemo dolor culpa voluptate ullam officiis.', 520.16, 488.95, NULL, NULL, NULL, NULL, NULL, 'PRD-1KXHUS-930', 97, 'https://picsum.photos/600/600?random=31', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(931, 9, 27, 9, 'Et minus 570', 'et-minus-570-931', 'Perferendis odio id architecto est. Explicabo vero esse unde iusto. Et rerum occaecati consequatur numquam molestias ducimus exercitationem. Dolores sapiente iure facere eveniet velit nihil suscipit.', 176.78, 155.57, NULL, NULL, NULL, NULL, NULL, 'PRD-AHIWYR-931', 37, 'https://picsum.photos/600/600?random=32', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(932, 7, 20, 8, 'Odit vel fugiat veniam 577', 'odit-vel-fugiat-veniam-577-932', 'Repellendus aliquid atque ut officiis. Aspernatur nostrum totam rerum est est aperiam enim voluptate. Quas pariatur numquam odit veritatis eligendi illum.', 55.26, 39.79, NULL, NULL, NULL, NULL, NULL, 'PRD-HBD2AJ-932', 47, 'https://picsum.photos/600/600?random=33', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(933, 10, 29, 12, 'Laudantium laboriosam odit quod 446', 'laudantium-laboriosam-odit-quod-446-933', 'Voluptatibus est est minima enim dolores sed. Architecto sit adipisci nulla aspernatur necessitatibus molestiae incidunt. Quae ut aliquam repellendus. Sed deserunt non suscipit porro quo suscipit. Et laudantium itaque repellat rem. Sapiente mollitia perspiciatis rerum itaque enim.', 579.76, 417.43, NULL, NULL, NULL, NULL, NULL, 'PRD-YU3GNK-933', 107, 'https://picsum.photos/600/600?random=34', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(934, 1, 3, 8, 'Et ea quia consequatur 146', 'et-ea-quia-consequatur-146-934', 'Itaque recusandae ratione nam et adipisci qui est et. Modi in dolorem dolores ab ab dolorem ut nulla. Laboriosam quibusdam necessitatibus expedita et excepturi.', 645.18, 567.76, NULL, NULL, NULL, NULL, NULL, 'PRD-QTXZTA-934', 8, 'https://picsum.photos/600/600?random=35', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(935, 4, 11, 3, 'Laudantium odio 653', 'laudantium-odio-653-935', 'Aliquid in velit dolorem distinctio soluta odit fuga eos. Sed non officia velit rerum dolores soluta.', 356.06, 316.89, NULL, NULL, NULL, NULL, NULL, 'PRD-WX8KUS-935', 80, 'https://picsum.photos/600/600?random=36', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(936, 1, 2, 2, 'Expedita laudantium delectus 473', 'expedita-laudantium-delectus-473-936', 'Sed veniam cumque ab. Quae commodi non iusto voluptatem incidunt. Qui nobis esse quae voluptatem quaerat voluptate. Officia rerum est aspernatur odio iusto.', 141.17, 105.88, NULL, NULL, NULL, NULL, NULL, 'PRD-NV3HRR-936', 81, 'https://picsum.photos/600/600?random=37', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(937, 3, 8, 8, 'Molestias maiores 937', 'molestias-maiores-937-937', 'Cupiditate accusantium mollitia consectetur aut quia eos fugiat. Consequatur ipsum facilis natus quaerat qui. Ut hic sit iusto ratione dolorem debitis incidunt.', 920.58, 718.05, NULL, NULL, NULL, NULL, NULL, 'PRD-I5LTGO-937', 146, 'https://picsum.photos/600/600?random=38', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(938, 9, 27, 11, 'Dolorem sed adipisci ea 986', 'dolorem-sed-adipisci-ea-986-938', 'Voluptas quo et aut tempora vel possimus doloribus quia. Illum voluptatibus natus voluptatem eius.', 888.49, 693.02, NULL, NULL, NULL, NULL, NULL, 'PRD-YSBEWR-938', 124, 'https://picsum.photos/600/600?random=39', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(939, 9, 27, 6, 'Modi aut iste totam 570', 'modi-aut-iste-totam-570-939', 'Ut et voluptas veritatis labore voluptas nihil. Illum perspiciatis repellat est rerum odio voluptas. Perspiciatis expedita illum laborum suscipit voluptatem ut ipsam maiores. Enim consequuntur amet et sit quasi.', 152.00, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-TNEF1E-939', 120, 'https://picsum.photos/600/600?random=40', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(940, 4, 10, 7, 'Aut natus necessitatibus 805', 'aut-natus-necessitatibus-805-940', 'Enim est amet qui doloremque quaerat corrupti. Et pariatur aliquam accusantium fugiat.', 952.85, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-Z04PYV-940', 136, 'https://picsum.photos/600/600?random=41', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(941, 3, 8, 9, 'Quasi blanditiis 203', 'quasi-blanditiis-203-941', 'Autem voluptatum ducimus est rem. Distinctio nihil ut amet et eum libero. Rerum dolorem nisi voluptatibus non.', 874.58, 717.16, NULL, NULL, NULL, NULL, NULL, 'PRD-VWPKPI-941', 42, 'https://picsum.photos/600/600?random=42', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(942, 1, 3, 5, 'Quaerat fugit 670', 'quaerat-fugit-670-942', 'Tenetur ad esse inventore. Rerum laborum tempore odio adipisci quos. Eius ipsa dolor facilis temporibus laboriosam.', 293.53, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-ONHGUV-942', 92, 'https://picsum.photos/600/600?random=43', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(943, 6, 17, 6, 'Cum neque esse quae 527', 'cum-neque-esse-quae-527-943', 'Dolores aut corrupti temporibus ea facere numquam est. Quam vero et blanditiis voluptates non voluptatem.', 720.29, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-4GOBRP-943', 99, 'https://picsum.photos/600/600?random=44', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(944, 8, 22, 12, 'Repellendus nobis 254', 'repellendus-nobis-254-944', 'Alias quis nam aliquid illo quisquam quos qui. Et beatae velit deserunt tempora non et ut nostrum. Neque asperiores voluptas perspiciatis quo.', 607.93, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-NY3PX1-944', 122, 'https://picsum.photos/600/600?random=45', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(945, 3, 9, 3, 'Dignissimos ullam 140', 'dignissimos-ullam-140-945', 'Mollitia impedit ducimus et. Ea minima voluptatibus consectetur. Enim hic quae natus deleniti dicta quis mollitia. Dolore et et laudantium iusto.', 707.43, 573.02, NULL, NULL, NULL, NULL, NULL, 'PRD-XLPYSV-945', 102, 'https://picsum.photos/600/600?random=46', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(946, 10, 30, 1, 'Iure sint blanditiis optio 244', 'iure-sint-blanditiis-optio-244-946', 'Aliquid unde deserunt exercitationem et quisquam. Ut consequatur nemo eveniet consequatur sit. Temporibus et commodi quisquam nihil incidunt maxime tempora. Velit et laudantium incidunt nihil quaerat sit blanditiis.', 358.26, 340.35, NULL, NULL, NULL, NULL, NULL, 'PRD-22LLWF-946', 130, 'https://picsum.photos/600/600?random=47', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(947, 3, 7, 7, 'Cupiditate dolore maiores at 247', 'cupiditate-dolore-maiores-at-247-947', 'Placeat consectetur ut aperiam. Consequatur nesciunt vitae eum architecto aliquid molestiae. Et ipsam perferendis et qui dolor.', 672.31, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-GGBBAZ-947', 53, 'https://picsum.photos/600/600?random=48', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(948, 6, 18, 12, 'Sit est 477', 'sit-est-477-948', 'Eum accusamus perspiciatis est distinctio est quas. Expedita non rerum sunt voluptatum nisi. Voluptas suscipit culpa ratione adipisci alias odio sed.', 489.06, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-C2G5MS-948', 76, 'https://picsum.photos/600/600?random=49', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(949, 4, 11, 1, 'Dolor reiciendis voluptas 855', 'dolor-reiciendis-voluptas-855-949', 'Perferendis nihil et necessitatibus quas. Maxime sit aut et.', 786.10, 738.93, NULL, NULL, NULL, NULL, NULL, 'PRD-5QMBLC-949', 9, 'https://picsum.photos/600/600?random=50', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(950, 5, 14, 3, 'Et autem molestiae amet 859', 'et-autem-molestiae-amet-859-950', 'Aperiam et id facere. Amet ipsam occaecati id architecto atque nesciunt cum. Et aspernatur sint suscipit in nulla nemo unde nemo.', 262.13, 183.49, NULL, NULL, NULL, NULL, NULL, 'PRD-O24GZ0-950', 101, 'https://picsum.photos/600/600?random=51', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(951, 7, 21, 10, 'Sint ipsum sed 453', 'sint-ipsum-sed-453-951', 'Ipsa non consequatur vitae autem dignissimos sit. Iure tempore consequatur dolorum eaque rerum. Veniam veritatis alias id quisquam tempore quam.', 152.03, 110.98, NULL, NULL, NULL, NULL, NULL, 'PRD-RU4DJW-951', 23, 'https://picsum.photos/600/600?random=52', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(952, 8, 22, 6, 'Qui corporis repellendus 287', 'qui-corporis-repellendus-287-952', 'Quis nihil necessitatibus sint qui distinctio sapiente ut. Laudantium voluptatibus autem dolor tempore alias molestias officia.', 733.79, 682.42, NULL, NULL, NULL, NULL, NULL, 'PRD-CDO2QQ-952', 83, 'https://picsum.photos/600/600?random=53', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(953, 10, 29, 1, 'Inventore sit inventore aut 549', 'inventore-sit-inventore-aut-549-953', 'Qui expedita molestiae et est mollitia. Nulla quia fuga quas aut soluta quos. Ipsa commodi enim deleniti est aut aliquid adipisci.', 845.75, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-BJQGUS-953', 67, 'https://picsum.photos/600/600?random=54', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(954, 6, 17, 7, 'Cupiditate nihil odio consequuntur 546', 'cupiditate-nihil-odio-consequuntur-546-954', 'Nihil itaque enim dolores culpa. Cupiditate in et sed suscipit quia consequatur porro. Harum velit nam quia repellat non. Et quas eum cum aut enim.', 651.48, 521.18, NULL, NULL, NULL, NULL, NULL, 'PRD-L16OEZ-954', 29, 'https://picsum.photos/600/600?random=55', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(955, 3, 7, 5, 'Voluptas voluptatem sed minima 467', 'voluptas-voluptatem-sed-minima-467-955', 'Occaecati dicta ea officia cupiditate in nulla. Ut voluptates illum sed non praesentium consectetur sit. Ex provident quaerat autem porro qui in. Minus vero temporibus alias voluptatem.', 283.06, 223.62, NULL, NULL, NULL, NULL, NULL, 'PRD-5EEXJW-955', 53, 'https://picsum.photos/600/600?random=56', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(956, 6, 16, 2, 'Non quaerat 435', 'non-quaerat-435-956', 'Quos rem at molestiae corporis adipisci. Ipsum odio natus odit fugiat omnis dolorum. Distinctio laudantium voluptas reiciendis magni. Et quod quo ut qui. Labore voluptatem fuga assumenda nostrum distinctio amet rerum.', 801.91, 609.45, NULL, NULL, NULL, NULL, NULL, 'PRD-G4WXXI-956', 52, 'https://picsum.photos/600/600?random=57', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(957, 10, 28, 1, 'Vitae porro quaerat hic 916', 'vitae-porro-quaerat-hic-916-957', 'Enim ea sit recusandae nihil sint id aut ex. Sunt molestiae voluptatum in veniam totam est. Tempore facilis veniam earum at sint.', 252.05, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-SSI1IK-957', 33, 'https://picsum.photos/600/600?random=58', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(958, 2, 6, 10, 'In saepe qui repudiandae 336', 'in-saepe-qui-repudiandae-336-958', 'Amet maxime ea vel beatae repellendus fuga. Suscipit eveniet animi vel ipsa sapiente voluptatem omnis. Maxime aperiam iusto totam omnis quaerat numquam velit est. Sit provident et adipisci eveniet numquam beatae.', 78.18, 60.98, NULL, NULL, NULL, NULL, NULL, 'PRD-6B4CHM-958', 124, 'https://picsum.photos/600/600?random=59', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(959, 3, 9, 10, 'Fugit incidunt ad quis 206', 'fugit-incidunt-ad-quis-206-959', 'A ea quaerat dicta dolorem quas quaerat molestias. Quaerat esse ipsum voluptatibus vel ipsa voluptas.', 139.16, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-VHLQUF-959', 101, 'https://picsum.photos/600/600?random=60', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(960, 8, 24, 1, 'Quidem voluptatum 105', 'quidem-voluptatum-105-960', 'Vero qui aspernatur eos aut et nostrum consequatur minima. Dolor recusandae quia et cupiditate blanditiis esse. Qui ullam est ipsam sed. Vitae sunt et quidem animi. Laborum error aut voluptas consequuntur non vel corrupti voluptatem. Recusandae provident aut eveniet doloremque cupiditate dolor est.', 385.68, 281.55, NULL, NULL, NULL, NULL, NULL, 'PRD-QBAQ0P-960', 74, 'https://picsum.photos/600/600?random=61', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(961, 4, 11, 9, 'Autem quam sint inventore 958', 'autem-quam-sint-inventore-958-961', 'Quia voluptas et nobis asperiores tempora est. Non nam totam minus voluptatem quaerat aut nobis. Tempora corrupti velit qui omnis labore quam.', 816.61, 726.78, NULL, NULL, NULL, NULL, NULL, 'PRD-LT9CSU-961', 121, 'https://picsum.photos/600/600?random=62', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(962, 5, 15, 3, 'Veniam sunt vel dignissimos 428', 'veniam-sunt-vel-dignissimos-428-962', 'Dicta porro omnis non soluta enim recusandae consequatur. Id voluptatum doloribus neque id et.', 499.80, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-T1SXIE-962', 94, 'https://picsum.photos/600/600?random=63', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(963, 7, 21, 7, 'Rerum soluta sapiente 303', 'rerum-soluta-sapiente-303-963', 'Eligendi unde aut deleniti recusandae. Necessitatibus voluptatem cumque harum illo.', 322.55, 280.62, NULL, NULL, NULL, NULL, NULL, 'PRD-PL7SWO-963', 24, 'https://picsum.photos/600/600?random=64', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(964, 5, 14, 9, 'Rerum est 762', 'rerum-est-762-964', 'Dolorem voluptatibus et esse quia voluptas et. Animi qui ut voluptatem nulla nihil vel quaerat. Sed natus non eius quisquam. Delectus culpa sed sunt nisi nobis autem suscipit sed.', 226.17, 176.41, NULL, NULL, NULL, NULL, NULL, 'PRD-X5AKDT-964', 121, 'https://picsum.photos/600/600?random=65', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(965, 3, 8, 8, 'Fugiat numquam ut 582', 'fugiat-numquam-ut-582-965', 'Neque perspiciatis quidem aut quam et sed suscipit. Nesciunt ipsa molestiae quos tempore quos eveniet praesentium saepe. Aperiam quaerat repellendus eaque sit debitis neque.', 19.92, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-7SIMYS-965', 126, 'https://picsum.photos/600/600?random=66', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(966, 7, 21, 12, 'Perspiciatis rerum reiciendis 883', 'perspiciatis-rerum-reiciendis-883-966', 'Ea quisquam dolores commodi quaerat qui. Commodi voluptatem quod vel molestiae. Enim et ut ut consequatur dolores ut et.', 744.36, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-1EQSLA-966', 87, 'https://picsum.photos/600/600?random=67', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(967, 6, 18, 3, 'Esse possimus 194', 'esse-possimus-194-967', 'Voluptatem ut earum aut ea reprehenderit dignissimos. Repellat doloribus voluptatem dolore. Officia blanditiis recusandae vel soluta ut qui.', 465.60, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-1J6DZM-967', 31, 'https://picsum.photos/600/600?random=68', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(968, 10, 29, 1, 'Ut sit 692', 'ut-sit-692-968', 'Aut quia inventore corporis. Et ea aut non in iure numquam excepturi. Doloremque sunt soluta consequuntur laudantium.', 311.29, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-TKVOIY-968', 128, 'https://picsum.photos/600/600?random=69', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(969, 7, 19, 2, 'Delectus esse 293', 'delectus-esse-293-969', 'Quia consectetur consequuntur totam harum. Rerum sapiente in porro.', 797.21, 605.88, NULL, NULL, NULL, NULL, NULL, 'PRD-LZEWUD-969', 6, 'https://picsum.photos/600/600?random=70', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(970, 9, 26, 6, 'Sequi consequuntur sit 885', 'sequi-consequuntur-sit-885-970', 'Quis quas quo vel sed. Dolorum eius impedit delectus qui fugiat. Ab quia suscipit delectus voluptatem delectus aperiam.', 472.44, 368.50, NULL, NULL, NULL, NULL, NULL, 'PRD-JQNRWA-970', 89, 'https://picsum.photos/600/600?random=71', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(971, 3, 8, 11, 'Non ea tempore iure 394', 'non-ea-tempore-iure-394-971', 'Qui et magni dolorem voluptatem. Quam dolorem rerum ut rerum atque voluptatem. Maxime quo deserunt quis reprehenderit.', 480.83, 442.36, NULL, NULL, NULL, NULL, NULL, 'PRD-ZRCUJE-971', 103, 'https://picsum.photos/600/600?random=72', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(972, 10, 28, 7, 'Nihil nulla 282', 'nihil-nulla-282-972', 'Maxime eveniet doloremque natus aliquam. Aliquam provident sed maxime doloremque.', 450.78, 387.67, NULL, NULL, NULL, NULL, NULL, 'PRD-WVXFWT-972', 127, 'https://picsum.photos/600/600?random=73', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(973, 9, 26, 1, 'Earum assumenda est 997', 'earum-assumenda-est-997-973', 'Asperiores quo ea dicta dolores. Optio sunt iste sunt qui. Illo earum corporis consequatur voluptatibus cupiditate. Magni aut natus eum voluptatem error.', 584.54, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-VRH6LG-973', 9, 'https://picsum.photos/600/600?random=74', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(974, 9, 26, 2, 'Accusantium quaerat 502', 'accusantium-quaerat-502-974', 'Et praesentium quia impedit asperiores velit. Esse tempora illo est sit.', 293.07, 205.15, NULL, NULL, NULL, NULL, NULL, 'PRD-81ZZO1-974', 67, 'https://picsum.photos/600/600?random=75', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(975, 9, 27, 6, 'Id et 413', 'id-et-413-975', 'Ex veniam sit velit. Vel voluptas illum quaerat perferendis eum. Doloremque ratione nihil consequatur fuga eos est quaerat. Voluptate eligendi molestiae ut beatae totam repellendus consequatur.', 995.40, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-M1EKQM-975', 84, 'https://picsum.photos/600/600?random=76', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(976, 10, 28, 3, 'Magnam blanditiis sunt 363', 'magnam-blanditiis-sunt-363-976', 'Quaerat culpa nostrum in modi aut animi voluptatum. Neque aut veritatis aspernatur. Doloremque dolores praesentium quia omnis voluptatum. Natus nisi consequatur ut blanditiis tempore qui.', 708.72, 616.59, NULL, NULL, NULL, NULL, NULL, 'PRD-DWPQJG-976', 111, 'https://picsum.photos/600/600?random=77', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(977, 7, 20, 6, 'Minus aut 873', 'minus-aut-873-977', 'Ad voluptas recusandae sint odit soluta. Aspernatur rerum quo vel et fuga fuga aut commodi. Velit et quibusdam ipsum doloribus perspiciatis ipsa. Dolor enim sunt tempore quis dolores dolor. Nostrum accusamus aperiam nihil ipsam voluptatem.', 208.88, 160.84, NULL, NULL, NULL, NULL, NULL, 'PRD-AILNOM-977', 141, 'https://picsum.photos/600/600?random=78', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(978, 8, 23, 8, 'Odio consequuntur 113', 'odio-consequuntur-113-978', 'Sunt rerum quisquam eius deserunt saepe rerum sit quos. In numquam quibusdam cumque ipsam excepturi perspiciatis officia. Magnam earum aut aspernatur dolorem asperiores. Veniam eaque non qui quidem architecto nulla.', 78.61, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-3IVJX7-978', 55, 'https://picsum.photos/600/600?random=79', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(979, 10, 28, 4, 'Accusamus dignissimos eveniet sequi 609', 'accusamus-dignissimos-eveniet-sequi-609-979', 'Error consequatur provident mollitia ab rerum earum fugiat enim. Reiciendis velit deleniti consequatur dolores. Sunt corporis qui placeat occaecati consequatur. Est voluptatem ratione consequatur perspiciatis explicabo. Distinctio ducimus repellendus quis sapiente quia. Deserunt rem est et est impedit enim.', 247.59, 210.45, NULL, NULL, NULL, NULL, NULL, 'PRD-TQ9GWX-979', 43, 'https://picsum.photos/600/600?random=80', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(980, 6, 16, 7, 'Ipsa aliquid sed 250', 'ipsa-aliquid-sed-250-980', 'Accusamus quia et in unde est unde. Quibusdam facilis occaecati ab est. Similique earum nobis rem tempore dicta. Maiores id commodi illum molestiae. Optio possimus magnam esse porro.', 344.43, 320.32, NULL, NULL, NULL, NULL, NULL, 'PRD-EP6MYU-980', 32, 'https://picsum.photos/600/600?random=81', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(981, 3, 7, 10, 'Dolores animi 344', 'dolores-animi-344-981', 'Sit quos ipsa qui blanditiis non explicabo iure. Doloribus eum in quas quia consequatur accusamus voluptas a.', 956.84, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-LRHYB3-981', 140, 'https://picsum.photos/600/600?random=82', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(982, 7, 21, 7, 'Necessitatibus quis 890', 'necessitatibus-quis-890-982', 'Ducimus in architecto vero repudiandae. Omnis quia a et. Delectus accusamus ut doloribus autem. Molestiae doloremque pariatur hic quisquam consectetur.', 105.44, 97.00, NULL, NULL, NULL, NULL, NULL, 'PRD-KX6BH8-982', 49, 'https://picsum.photos/600/600?random=83', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(983, 2, 5, 7, 'Blanditiis nihil ea 963', 'blanditiis-nihil-ea-963-983', 'Et est esse rem tenetur. Et voluptatem laboriosam consequuntur voluptatem natus. Distinctio velit odio cumque eos ut accusamus occaecati itaque. Tempora ut aut officiis qui. Quo earum ut adipisci officiis tempora accusantium sapiente.', 412.71, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-NNS88O-983', 14, 'https://picsum.photos/600/600?random=84', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(984, 10, 29, 5, 'Dolor natus explicabo odio 172', 'dolor-natus-explicabo-odio-172-984', 'Quae doloremque quaerat dolores expedita voluptas vero ad. Omnis numquam et quisquam odio iste. Nesciunt et quam facere sed ut.', 706.26, 614.45, NULL, NULL, NULL, NULL, NULL, 'PRD-GTVZDO-984', 53, 'https://picsum.photos/600/600?random=85', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(985, 6, 16, 10, 'Et enim tempora 399', 'et-enim-tempora-399-985', 'Vel tempore dolor animi voluptatem quibusdam. Vel at non expedita non. Vero repellat quibusdam culpa et.', 269.06, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-KU7WQQ-985', 31, 'https://picsum.photos/600/600?random=86', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(986, 3, 7, 6, 'Quas ut minima cupiditate 762', 'quas-ut-minima-cupiditate-762-986', 'Quia sapiente quisquam quos necessitatibus quae vel omnis ea. Fugit odit est aut sit blanditiis quis. Delectus quae aspernatur architecto. Ut fugiat autem harum eligendi molestiae voluptate. Non numquam molestiae consequatur ipsa consequuntur ea. Ab repellat quia fuga necessitatibus quia.', 605.36, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-8ZRFW1-986', 91, 'https://picsum.photos/600/600?random=87', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(987, 7, 19, 11, 'Quae perspiciatis autem consequatur 167', 'quae-perspiciatis-autem-consequatur-167-987', 'Incidunt et iure inventore. Alias quo aliquid est commodi officia qui omnis.', 619.07, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-FGTLFJ-987', 110, 'https://picsum.photos/600/600?random=88', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(988, 5, 13, 6, 'Veritatis beatae quis 787', 'veritatis-beatae-quis-787-988', 'Modi id maiores incidunt eaque praesentium voluptatem. Corporis accusamus deserunt non qui impedit quasi. Molestias sit maiores cupiditate doloribus iure.', 499.54, 419.61, NULL, NULL, NULL, NULL, NULL, 'PRD-ALG6XV-988', 60, 'https://picsum.photos/600/600?random=89', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(989, 9, 25, 8, 'Vel consequatur 443', 'vel-consequatur-443-989', 'Ad repellat sed quod quidem sint autem. Est maiores voluptatem officiis vero aut illo ipsam. Accusantium in ipsa nobis iure rerum et sint. Deleniti nihil dolorum quibusdam incidunt et odit. At non neque dolorem eligendi voluptate quia.', 843.28, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-EGUP5N-989', 124, 'https://picsum.photos/600/600?random=90', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(990, 1, 2, 7, 'Distinctio vel unde eos 885', 'distinctio-vel-unde-eos-885-990', 'Ex expedita accusantium necessitatibus molestias nihil non assumenda minus. Commodi omnis quaerat magnam rerum sed et illum cumque. Nulla sed quam et iure.', 930.04, 706.83, NULL, NULL, NULL, NULL, NULL, 'PRD-FL4IGX-990', 113, 'https://picsum.photos/600/600?random=91', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(991, 7, 20, 5, 'Et nisi eveniet 107', 'et-nisi-eveniet-107-991', 'Amet ea necessitatibus pariatur culpa dolor et quibusdam. Adipisci blanditiis earum nisi doloremque est.', 326.02, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-OLW3XH-991', 139, 'https://picsum.photos/600/600?random=92', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(992, 5, 15, 3, 'Libero earum totam modi 256', 'libero-earum-totam-modi-256-992', 'Esse officiis aut repellat ea reiciendis vel consequuntur. Quis repudiandae iure voluptatibus possimus culpa exercitationem dolorem doloribus.', 408.83, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-DUKKHD-992', 64, 'https://picsum.photos/600/600?random=93', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(993, 3, 8, 3, 'Sed perferendis necessitatibus adipisci 663', 'sed-perferendis-necessitatibus-adipisci-663-993', 'Nostrum qui pariatur facilis non impedit est. Illo mollitia sed molestias minima. Ullam qui repellendus fugit veritatis ut et et. Quas voluptatem perspiciatis sunt ad et incidunt et.', 674.62, 499.22, NULL, NULL, NULL, NULL, NULL, 'PRD-YYE24P-993', 21, 'https://picsum.photos/600/600?random=94', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(994, 1, 2, 10, 'Accusamus eos 174', 'accusamus-eos-174-994', 'Libero hic sit voluptatem dolores atque dignissimos non. Sequi ea omnis aliquam exercitationem veniam vel consequatur.', 826.69, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-UXHS3D-994', 86, 'https://picsum.photos/600/600?random=95', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(995, 5, 15, 5, 'Nostrum et 979', 'nostrum-et-979-995', 'Consectetur qui omnis consectetur voluptatem tempora ipsa. Minus enim cum eligendi autem aliquam modi. Autem dolorem provident doloribus dicta. Excepturi quam sequi est illum quasi numquam vel. Illum eos velit et optio optio sit animi.', 421.31, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-KVMCDO-995', 144, 'https://picsum.photos/600/600?random=96', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(996, 7, 19, 5, 'Voluptate temporibus et 914', 'voluptate-temporibus-et-914-996', 'Rerum consequatur labore minima quas. Quaerat quae similique ullam. Eius aut corporis sed est.', 240.39, 180.29, NULL, NULL, NULL, NULL, NULL, 'PRD-MD2TJG-996', 23, 'https://picsum.photos/600/600?random=97', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(997, 9, 26, 1, 'Nihil qui quidem 602', 'nihil-qui-quidem-602-997', 'Quibusdam quis quo commodi nulla ut necessitatibus. Est est aut ut occaecati cupiditate qui vitae. Autem mollitia iure aspernatur in quia quo quod dolores.', 935.40, 832.51, NULL, NULL, NULL, NULL, NULL, 'PRD-UCO33C-997', 65, 'https://picsum.photos/600/600?random=98', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(998, 9, 27, 4, 'Et tempora possimus 439', 'et-tempora-possimus-439-998', 'Delectus cumque ut eligendi vel nostrum aut. Et qui ab laboriosam qui est voluptate minima eveniet. Cumque sit magnam quos non est quis et.', 851.24, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-0Z4KSP-998', 116, 'https://picsum.photos/600/600?random=99', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(999, 3, 7, 8, 'Enim repellendus et 952', 'enim-repellendus-et-952-999', 'Enim autem earum ea eum omnis illo. Doloribus minus ut doloribus et. Id velit dignissimos maxime laborum non.', 35.53, 27.36, NULL, NULL, NULL, NULL, NULL, 'PRD-ZBUZBT-999', 110, 'https://picsum.photos/600/600?random=100', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(1000, 2, 5, 6, 'Corrupti voluptatibus 715', 'corrupti-voluptatibus-715-1000', 'Aut suscipit eveniet qui ipsum beatae. Ipsa perferendis dolores sed quas quod ut et. Voluptatem itaque quae ut. Tempora iusto voluptatem qui excepturi sapiente. Aut consequatur corrupti commodi aut voluptas.', 617.69, NULL, NULL, NULL, NULL, NULL, NULL, 'PRD-GZWHFU-1000', 46, 'https://picsum.photos/600/600?random=1', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(4) NOT NULL DEFAULT 5,
  `review` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'approved',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(2, 'Manager', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(3, 'Staff', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(4, 'Customer', 'web', '2026-09-20 05:47:43', '2026-09-20 05:47:43');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(14, 2),
(15, 1),
(15, 2),
(16, 1),
(16, 2),
(17, 1),
(18, 1),
(18, 2),
(19, 1),
(19, 2),
(20, 1),
(20, 2),
(21, 1),
(22, 1),
(22, 2),
(22, 3),
(23, 1),
(23, 2),
(24, 1),
(25, 1),
(26, 1),
(27, 1),
(28, 1);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('5e9RehjE6IWVjeG0VFUr4zi2WqF3VspUpt0gfpya', 2, '10.77.146.2', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJMRzQ5MUZ2YzdkbThGc0Z2TVpvQ04waWJabmFSaHJwNk4zS0g1cXRDIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTAuNzcuMTQ2LjIxMFwvbGFyYXZlbFwvcHVibGljXC9hZG1pblwvdXNlcnNcLzFcL2VkaXQiLCJyb3V0ZSI6InVzZXJzLmVkaXQifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjJ9', 1789909477),
('6zyLwoO6frJriL5nkplz1upiyqQKVvYCW47ecgPf', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJkZjc3NFZoVlp0cTNreDlBcGpTM3NpWWNPYm1RcXFyWHFPSXNGM3hEIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0XC9sYXJhdmVsXC9wdWJsaWMiLCJyb3V0ZSI6ImhvbWUifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9', 1789911210);

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'YourWish', '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(2, 'site_email', 'tukadiyabhakti233@gmail.com', '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(3, 'site_phone', '9512371708', '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(4, 'site_address', '100 YourWish Way, Fashion District', '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(5, 'currency_symbol', '₹', '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(6, 'maintenance_mode', '0', '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(7, 'footer_text', '© 2026 YourWish. All rights reserved.', '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(8, 'facebook_url', 'https://facebook.com/YourWish', '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(9, 'twitter_url', 'https://twitter.com/YourWish', '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(10, 'instagram_url', 'https://instagram.com/YourWish', '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(11, 'linkedin_url', 'https://linkedin.com/company/YourWish', '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(12, 'youtube_url', 'https://youtube.com/YourWish', '2026-09-20 05:47:49', '2026-09-20 05:47:49');

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `badge` varchar(255) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `mobile_image` varchar(255) DEFAULT NULL,
  `btn_text` varchar(255) DEFAULT 'Shop Now',
  `btn_link` varchar(255) DEFAULT '/shop',
  `btn_text_2` varchar(255) DEFAULT NULL,
  `btn_link_2` varchar(255) DEFAULT NULL,
  `text_color` varchar(255) NOT NULL DEFAULT 'dark',
  `text_position` varchar(255) NOT NULL DEFAULT 'left',
  `serial_number` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `badge`, `title`, `subtitle`, `description`, `image`, `mobile_image`, `btn_text`, `btn_link`, `btn_text_2`, `btn_link_2`, `text_color`, `text_position`, `serial_number`, `status`, `created_at`, `updated_at`) VALUES
(1, 'SMART HOME APPLIANCES', 'Solution of\nBUSY LIFE', 'KITCHEN & HOME APPLIANCES | CASH ON DELIVERY AVAILABLE', 'Upgrade your kitchen and home living with smart energy-efficient appliances, multi-cookers, espresso machines, and mixers.', 'sliders/home_kitchen_appliances.png', 'sliders/home_kitchen_appliances.png', 'Shop Appliances', '/shop', 'Explore Deals', '/shop?on_sale=1', 'dark', 'left', 1, 1, '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(2, 'FOOTWEAR FEST', 'YOURWISH SNEAKERS &\nFOOTWEAR EDIT', 'NIKE, ADIDAS, PUMA, SKECHERS | MIN. 40% OFF', 'Step up your sneaker game with the freshest drops, running essentials, and luxury lifestyle footwear.', 'https://images.unsplash.com/photo-1556906781-9a412961c28c?auto=format&fit=crop&w=1920&q=80', 'https://images.unsplash.com/photo-1556906781-9a412961c28c?auto=format&fit=crop&w=800&q=80', 'SHOP FOOTWEAR', '/shop', 'EXPLORE DEALS', '/shop?on_sale=1', 'light', 'left', 2, 1, '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(3, 'TRENDING NOW', 'YOURWISH WOMEN\nTRENDING EDIT', 'WESTERN WEAR, DRESSES & TOPS | 50% - 80% OFF', 'Statement silhouettes, elevated everyday essentials, and evening couture curated from top international brands.', 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1920&q=80', 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=800&q=80', 'SHOP WOMEN', '/shop', 'VIEW OFFERS', '/shop?on_sale=1', 'light', 'left', 3, 1, '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(4, 'YOURWISHLUXE EXCLUSIVE', 'PREMIUM LUXURY\nMEN & WOMEN EDIT', 'LUXURY APPAREL, TIMEPIECES & ACCESSORIES', 'Experience effortless sophistication crafted with certified luxury fabrics, structured cotton, and Italian leather.', 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=1920&q=80', 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=800&q=80', 'EXPLORE LUXE', '/shop', 'START SHOPPING', '/shop', 'light', 'left', 4, 1, '2026-09-20 05:47:49', '2026-09-20 05:47:49');

-- --------------------------------------------------------

--
-- Table structure for table `stocks`
--

CREATE TABLE `stocks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `unsubscribed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscribers`
--

INSERT INTO `subscribers` (`id`, `email`, `status`, `subscribed_at`, `unsubscribed_at`, `created_at`, `updated_at`) VALUES
(1, 'subscriber1@example.com', 1, '2026-08-22 05:47:48', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(2, 'subscriber2@example.com', 1, '2026-07-23 05:47:48', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(3, 'subscriber3@example.com', 1, '2026-08-24 05:47:48', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(4, 'subscriber4@example.com', 0, '2026-08-24 05:47:48', '2026-09-20 05:47:48', '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(5, 'subscriber5@example.com', 1, '2026-08-14 05:47:48', NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(6, 'subscriber6@example.com', 1, '2026-09-10 05:47:49', NULL, '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(7, 'subscriber7@example.com', 1, '2026-08-11 05:47:49', NULL, '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(8, 'subscriber8@example.com', 0, '2026-09-09 05:47:49', '2026-09-20 05:47:49', '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(9, 'subscriber9@example.com', 1, '2026-08-15 05:47:49', NULL, '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(10, 'subscriber10@example.com', 1, '2026-07-24 05:47:49', NULL, '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(11, 'subscriber11@example.com', 1, '2026-09-13 05:47:49', NULL, '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(12, 'subscriber12@example.com', 0, '2026-08-20 05:47:49', '2026-09-20 05:47:49', '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(13, 'subscriber13@example.com', 1, '2026-08-20 05:47:49', NULL, '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(14, 'subscriber14@example.com', 1, '2026-07-28 05:47:49', NULL, '2026-09-20 05:47:49', '2026-09-20 05:47:49'),
(15, 'subscriber15@example.com', 1, '2026-08-19 05:47:49', NULL, '2026-09-20 05:47:49', '2026-09-20 05:47:49');

-- --------------------------------------------------------

--
-- Table structure for table `sub_categories`
--

CREATE TABLE `sub_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sub_categories`
--

INSERT INTO `sub_categories` (`id`, `category_id`, `name`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Kitchen Appliances', 'kitchen-appliances', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(2, 1, 'Furniture', 'furniture', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(3, 1, 'Home Decor', 'home-decor', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(4, 2, 'Smartphones', 'smartphones', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(5, 2, 'Laptops & Computers', 'laptops-computers', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(6, 2, 'Headphones & Audio', 'headphones-audio', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(7, 3, 'Men\'s Clothing', 'mens-clothing', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(8, 3, 'Women\'s Clothing', 'womens-clothing', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(9, 3, 'Shoes & Footwear', 'shoes-footwear', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(10, 4, 'Gym Equipment', 'gym-equipment', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(11, 4, 'Sportswear', 'sportswear', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(12, 4, 'Outdoor Gear', 'outdoor-gear', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(13, 5, 'Skincare', 'skincare', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(14, 5, 'Haircare', 'haircare', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(15, 5, 'Makeup', 'makeup', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(16, 6, 'Watches', 'watches', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(17, 6, 'Necklaces & Rings', 'necklaces-rings', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(18, 6, 'Bags & Wallets', 'bags-wallets', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(19, 7, 'Fiction & Non-Fiction', 'fiction-non-fiction', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(20, 7, 'Office Supplies', 'office-supplies', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(21, 7, 'Art Materials', 'art-materials', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(22, 8, 'Board Games', 'board-games', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(23, 8, 'Action Figures', 'action-figures', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(24, 8, 'Puzzles', 'puzzles', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(25, 9, 'Car Accessories', 'car-accessories', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(26, 9, 'Hand Tools', 'hand-tools', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(27, 9, 'Power Tools', 'power-tools', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(28, 10, 'Vitamins & Supplements', 'vitamins-supplements', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(29, 10, 'Fitness Trackers', 'fitness-trackers', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45'),
(30, 10, 'Personal Health', 'personal-health', 1, '2026-09-20 05:47:45', '2026-09-20 05:47:45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `provider_name` varchar(255) DEFAULT NULL,
  `provider_id` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `email_verified_at`, `password`, `status`, `remember_token`, `provider_name`, `provider_id`, `avatar`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'test@example.com', NULL, '2026-09-20 05:47:42', '$2y$12$1c7y26J0DUkNyMwuF7MMmexJodcQb1.1DSV22U7uFCQf7ZbvtFbQO', 1, 'GIej9Mq9ErlhK6aqyWyzmyiRFcE25yo3lzLhzRJz8Uqp0bkzan4TPlyhqb56', NULL, NULL, NULL, '2026-09-20 05:47:43', '2026-09-20 05:47:43'),
(2, 'bhakti tukadiya', 'tukadiyabhakti211@gmail.com', '9512371708', '2026-09-20 05:47:44', '$2y$12$xTKhVkiYmGW8vEW.BJRTNOrReUf1bfOyqiLn49rASWlqjhrBB0taK', 1, 'emJnzhvD6bmxiMS91l7Ama9CsKYuaDC5cX7fMkXYs9quoQjNI85CYb6wbwQk', NULL, NULL, 'uploads/avatars/UosrkuJd1XHXnRptM5srMlUAKgZhdLjcLQvM806n.jpg', '2026-09-20 05:47:44', '2026-09-20 06:13:03'),
(3, 'Store Manager', 'manager@example.com', '+1 555-0188', '2026-09-20 05:47:44', '$2y$12$YKgAFndToZlc23flwxgf4OHyovwHdnOD2vBYYVyKeC93AFp6bwZXC', 1, NULL, NULL, NULL, NULL, '2026-09-20 05:47:44', '2026-09-20 05:47:44'),
(4, 'Support Staff', 'staff@example.com', '+1 555-0177', '2026-09-20 05:47:44', '$2y$12$bq75yfIr216uHe3HuPydEuwjBCyvLjl2xbwwXMFU.MYqIhiCybLHa', 1, NULL, NULL, NULL, NULL, '2026-09-20 05:47:44', '2026-09-20 05:47:44'),
(5, 'Lucinda Emard', 'customer1@example.com', '(207) 544-1247', '2026-09-20 05:47:46', '$2y$12$qJErqX1BmY0vUwwwX1hwtesQhiki6NvUVGSC6se8y2wWKlqg9RoQu', 1, NULL, NULL, NULL, NULL, '2026-09-20 05:47:46', '2026-09-20 05:47:46'),
(6, 'Rollin Cassin', 'customer2@example.com', '934.550.9812', '2026-09-20 05:47:46', '$2y$12$ZQJa0B0GvXOxAo7RDQl6Ae0D8i86UK6ZzZk2uwUPOVs32pGY1EXv6', 1, NULL, NULL, NULL, NULL, '2026-09-20 05:47:46', '2026-09-20 05:47:46'),
(7, 'Tommie Wilkinson', 'customer3@example.com', '+1-712-810-8256', '2026-09-20 05:47:46', '$2y$12$dW1RU4qajHmdJ697pxDBpuqd1Ev6JUjTN91r3IOFJ3hhxli.ZX0La', 1, NULL, NULL, NULL, NULL, '2026-09-20 05:47:46', '2026-09-20 05:47:46'),
(8, 'Brielle Feeney', 'customer4@example.com', '+1-641-378-7454', '2026-09-20 05:47:46', '$2y$12$fkZ83AL4lD/j41d6j15/fexaP0hVotNcytylKw0NTUG6AqhS9hIXK', 1, NULL, NULL, NULL, NULL, '2026-09-20 05:47:46', '2026-09-20 05:47:46'),
(9, 'Dora Cummings', 'customer5@example.com', '+1-352-704-0126', '2026-09-20 05:47:47', '$2y$12$Q6VymzRBL2TOacyEaNRDDujYwasZYloAHIgksFeUT0Ym94LVIPhPS', 1, NULL, NULL, NULL, NULL, '2026-09-20 05:47:47', '2026-09-20 05:47:47'),
(10, 'Melissa Spencer', 'customer6@example.com', '+1.603.713.6512', '2026-09-20 05:47:47', '$2y$12$nk1Z7grpATsmoyv6bOqiX.g4//FyEsMky6/fT5h8DSkwWsNLyfeIO', 1, NULL, NULL, NULL, NULL, '2026-09-20 05:47:47', '2026-09-20 05:47:47'),
(11, 'Mrs. Halie Cummerata', 'customer7@example.com', '1-540-567-2137', '2026-09-20 05:47:47', '$2y$12$aBzFG09CAzAyoeNpEEyHJ.0pCrJuy8ITmFmpbTaotlh0hJTNcdTRS', 1, NULL, NULL, NULL, NULL, '2026-09-20 05:47:47', '2026-09-20 05:47:47'),
(12, 'Federico McLaughlin', 'customer8@example.com', '(231) 668-1148', '2026-09-20 05:47:47', '$2y$12$FOTzgOEluXFRiRN/R/wEhunUZ6LHx64ToQLldA54415W2Hqrv9e9W', 1, NULL, NULL, NULL, NULL, '2026-09-20 05:47:47', '2026-09-20 05:47:47'),
(13, 'Giovanny Stroman', 'customer9@example.com', '+12674939316', '2026-09-20 05:47:48', '$2y$12$lXcW4xq7ghbWvj6ADHhpbO4s.3GL8ENhvOKplI./y0/1OP0Ph.Uf2', 1, NULL, NULL, NULL, NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48'),
(14, 'Janis Ruecker', 'customer10@example.com', '+1.320.249.2304', '2026-09-20 05:47:48', '$2y$12$FfPQHAAywUQZZnAbcclG8Owu5pscemTJ.phhdFzR6RKAslgkFlkZO', 1, NULL, NULL, NULL, NULL, '2026-09-20 05:47:48', '2026-09-20 05:47:48');

-- --------------------------------------------------------

--
-- Table structure for table `user_addresses`
--

CREATE TABLE `user_addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `label` varchar(255) DEFAULT 'Home',
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) DEFAULT NULL,
  `zip` varchar(255) DEFAULT NULL,
  `country` varchar(255) NOT NULL DEFAULT 'India',
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_addresses`
--

INSERT INTO `user_addresses` (`id`, `user_id`, `label`, `name`, `email`, `phone`, `address`, `city`, `state`, `zip`, `country`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 2, 'Home', 'bhakti tukadiya', 'tukadiyabhakti211@gmail.com', '9512371708', 'porbandar', 'porbandar', NULL, '360575', 'India', 1, '2026-09-20 06:15:10', '2026-09-20 06:15:10');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wishlists`
--

INSERT INTO `wishlists` (`id`, `user_id`, `product_id`, `created_at`, `updated_at`) VALUES
(1, 2, 7, '2026-09-20 05:59:56', '2026-09-20 05:59:56'),
(2, 2, 772, '2026-09-20 06:00:46', '2026-09-20 06:00:46'),
(3, 2, 6, '2026-09-20 06:00:51', '2026-09-20 06:00:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `brands_slug_unique` (`slug`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_user_id_foreign` (`user_id`),
  ADD KEY `carts_session_id_index` (`session_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_items_cart_id_foreign` (`cart_id`),
  ADD KEY `cart_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_messages_user_id_foreign` (`user_id`);

--
-- Indexes for table `contact_replies`
--
ALTER TABLE `contact_replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_replies_contact_message_id_foreign` (`contact_message_id`),
  ADD KEY `contact_replies_user_id_foreign` (`user_id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `coupons_code_unique` (`code`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_category_id_foreign` (`category_id`),
  ADD KEY `products_sub_category_id_foreign` (`sub_category_id`),
  ADD KEY `products_brand_id_foreign` (`brand_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_foreign` (`product_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_product_id_foreign` (`product_id`),
  ADD KEY `reviews_user_id_foreign` (`user_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `site_settings_key_unique` (`key`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stocks`
--
ALTER TABLE `stocks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subscribers_email_unique` (`email`);

--
-- Indexes for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sub_categories_slug_unique` (`slug`),
  ADD KEY `sub_categories_category_id_foreign` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_addresses_user_id_foreign` (`user_id`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wishlists_user_id_foreign` (`user_id`),
  ADD KEY `wishlists_product_id_foreign` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_replies`
--
ALTER TABLE `contact_replies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1001;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `stocks`
--
ALTER TABLE `stocks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `sub_categories`
--
ALTER TABLE `sub_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD CONSTRAINT `contact_messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `contact_replies`
--
ALTER TABLE `contact_replies`
  ADD CONSTRAINT `contact_replies_contact_message_id_foreign` FOREIGN KEY (`contact_message_id`) REFERENCES `contact_messages` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `contact_replies_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_sub_category_id_foreign` FOREIGN KEY (`sub_category_id`) REFERENCES `sub_categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD CONSTRAINT `sub_categories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD CONSTRAINT `user_addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
