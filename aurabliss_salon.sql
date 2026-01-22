-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 20, 2026 at 06:49 AM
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
-- Database: `aurabliss_salon`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_logs`
--

CREATE TABLE `admin_logs` (
  `id` bigint(20) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(120) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `staff_id` int(11) DEFAULT NULL,
  `service_name` varchar(150) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `status` enum('Pending','Confirmed','Completed','Cancelled') DEFAULT 'Pending',
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `client_id`, `staff_id`, `service_name`, `appointment_date`, `appointment_time`, `status`, `notes`, `created_at`) VALUES
(1, 1, 1, 'Hair-Styling', '2012-01-26', '00:00:12', 'Confirmed', NULL, '2026-01-17 16:04:04'),
(2, 2, 2, 'Make-up', '2013-01-26', '01:00:00', 'Pending', NULL, '2026-01-17 16:04:04'),
(3, 3, 3, 'Spa-Treatment', '2014-01-26', '02:00:00', 'Cancelled', NULL, '2026-01-17 16:09:36'),
(4, 2, 5, 'Bridal-Makeup', '2015-02-26', '03:00:00', 'Confirmed', NULL, '2026-01-17 16:09:36');

-- --------------------------------------------------------

--
-- Table structure for table `appointmentss`
--

CREATE TABLE `appointmentss` (
  `id` int(11) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_phone` varchar(20) DEFAULT NULL,
  `client_email` varchar(100) DEFAULT NULL,
  `service_type` varchar(50) DEFAULT NULL,
  `appointment_time` datetime NOT NULL,
  `stylist_name` varchar(100) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `is_confirmed` tinyint(1) DEFAULT 0,
  `reminder_sent` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointmentss`
--

INSERT INTO `appointmentss` (`id`, `client_name`, `client_phone`, `client_email`, `service_type`, `appointment_time`, `stylist_name`, `duration`, `is_confirmed`, `reminder_sent`, `created_at`) VALUES
(1, 'Zara Ali', NULL, NULL, 'Hair Coloring', '2026-01-16 18:33:36', 'Zeenat', 120, 1, 1, '2026-01-16 11:33:36'),
(2, 'Ayesha Khan', NULL, NULL, 'Manicure & Pedicure', '2026-01-16 19:33:36', 'Arifa Rao', 90, 1, 1, '2026-01-16 11:33:36'),
(3, 'Sana Ahmed', NULL, NULL, 'Facial Treatment', '2026-01-16 21:33:36', 'Ayesha', 60, 0, 0, '2026-01-16 11:33:36'),
(4, 'Ahsna', NULL, NULL, 'Haircut & Styling', '2026-01-16 22:33:36', 'Maha Khan', 45, 1, 1, '2026-01-16 11:33:36'),
(5, 'Saina', NULL, NULL, 'Full Body Massage', '2026-01-17 00:33:36', 'Ayesha Khan', 90, 1, 1, '2026-01-16 11:33:36');

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `id` int(11) NOT NULL,
  `city` varchar(100) NOT NULL,
  `branch_name` varchar(120) NOT NULL,
  `address` text NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `google_map_url` varchar(500) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `name`, `phone`, `email`, `created_at`) VALUES
(1, 'aliza khan', '03102898989', 'aliza@gmail.com', '2026-01-16 00:35:29'),
(2, 'avisha', '03102898999', 'avisha@gmail.com', '2026-01-16 01:40:32'),
(3, 'malaika', '03102868999', 'malaika@gmail.com', '2026-01-16 02:38:45');

-- --------------------------------------------------------

--
-- Table structure for table `clientss`
--

CREATE TABLE `clientss` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `status` enum('active','inactive','vip') DEFAULT 'active',
  `preferred_services` text DEFAULT NULL,
  `referred_by` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `total_visits` int(11) DEFAULT 0,
  `last_visit` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clientss`
--

INSERT INTO `clientss` (`id`, `first_name`, `last_name`, `email`, `phone`, `birthday`, `status`, `preferred_services`, `referred_by`, `notes`, `total_visits`, `last_visit`, `created_at`, `updated_at`) VALUES
(1, 'Sarah', 'Johnson', 'sarah.j@email.com', '+1 555-0123', '1985-06-15', 'active', 'haircut', NULL, NULL, 24, '2025-12-28', '2026-01-19 19:59:41', '2026-01-19 19:59:41'),
(2, 'Emily', 'Davis', 'emily.d@email.com', '+1 555-0456', '1990-03-22', 'vip', 'facial', NULL, NULL, 18, '2025-12-30', '2026-01-19 19:59:41', '2026-01-19 19:59:41'),
(3, 'Jessica', 'Miller', 'jess.m@email.com', '+1 555-0789', '1988-11-10', 'active', 'coloring', NULL, NULL, 8, '2025-12-15', '2026-01-19 19:59:41', '2026-01-19 19:59:41'),
(4, 'Amanda', 'Wilson', 'amanda.w@email.com', '+1 555-0321', '1992-07-05', 'inactive', 'manicure', NULL, NULL, 3, '2025-11-20', '2026-01-19 19:59:41', '2026-01-19 19:59:41'),
(5, 'Rachel', 'Brown', 'rachel.b@email.com', '+1 555-0654', '1987-01-18', 'vip', 'massage', NULL, NULL, 42, '2026-01-01', '2026-01-19 19:59:41', '2026-01-19 19:59:41');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `subject` varchar(150) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'fatima', 'fatima@gmail.com', 'Hair Styling', 'Maha Khan Is the best stylist', '2026-01-16 20:06:50'),
(2, 'fatima', 'fatima@gmail.com', 'Hair Styling', 'Maha Khan Is the best stylist', '2026-01-16 20:07:39'),
(3, 'fatima', 'fatima@gmail.com', 'Hair Styling', 'Maha Khan Is the best stylist', '2026-01-16 20:09:44'),
(4, 'fatima', 'fatima@gmail.com', 'Hair Styling', 'Maha Khan Is the best stylist', '2026-01-16 20:09:44'),
(5, 'Ashna', 'Ashna@gmail.com', 'Hair Styling', 'Zeenat Fatima is the best stylist', '2026-01-16 20:11:24'),
(6, 'Ashna', 'Ashna@gmail.com', 'Hair Styling', 'Zeenat Fatima is the best stylist', '2026-01-16 20:11:24'),
(7, 'Aliza', 'admin@example.com', 'Hair Styling', 'Tafbdfbdfbddf d fg dffd gdfgdfgdfg dfgdf g', '2026-01-16 20:15:53'),
(8, 'Aliza', 'admin@example.com', 'Hair Styling', 'Tafbdfbdfbddf d fg dffd gdfgdfgdfg dfgdf g', '2026-01-16 20:15:53'),
(9, 'fatima', 'fatima@gmail.com', 'Hair Styling', 'csd sd sdsd sd sd sd sd sd sd sd sd sd sd sd sd sd ds sd sd sd ', '2026-01-16 20:17:26'),
(10, 'fatima', 'fatima@gmail.com', 'Hair Styling', 'csd sd sdsd sd sd sd sd sd sd sd sd sd sd sd sd sd ds sd sd sd ', '2026-01-16 20:17:27'),
(11, 'fatima', 'tahabin453@gmail.com', 'Hair Styling', ' dafasdfasd fasd fasdf asd fsadfasdfasdfvxcvxcvxcvxc   ', '2026-01-16 20:21:17');

-- --------------------------------------------------------

--
-- Table structure for table `content_blocks`
--

CREATE TABLE `content_blocks` (
  `id` int(11) NOT NULL,
  `block_key` varchar(60) NOT NULL,
  `title` varchar(120) DEFAULT NULL,
  `content` text NOT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedbacks`
--

CREATE TABLE `feedbacks` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `service` varchar(50) NOT NULL,
  `rating` int(11) NOT NULL,
  `feedback` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feedbacks`
--

INSERT INTO `feedbacks` (`id`, `name`, `service`, `rating`, `feedback`, `created_at`) VALUES
(0, 'sibgha', 'hair', 5, 'itsperfectamazingloveit', '2026-01-18 04:39:30'),
(1, 'fatima', 'hair', 5, 'f hfhg fhg fhg fhg fhg fhg fhgfhg fh ghg fhgf', '2026-01-16 20:47:21'),
(2, 'fatima', 'skin', 5, 'f df df df df df df df df df df df df df df df df', '2026-01-16 21:11:58'),
(3, 'fatima', 'hair', 5, 'iikjiokxswjixwjxwxdwxwxwxwxw', '2026-01-17 10:43:22');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `title` varchar(150) DEFAULT NULL,
  `image_path` varchar(255) NOT NULL,
  `category` varchar(80) DEFAULT 'general',
  `display_order` int(11) DEFAULT 10,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inquiries`
--

CREATE TABLE `inquiries` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `service_id` int(11) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `preferred_date` date DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` enum('new','contacted','booked','cancelled') DEFAULT 'new',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `brand` varchar(50) DEFAULT NULL,
  `selling_price` decimal(10,2) NOT NULL,
  `cost_price` decimal(10,2) DEFAULT NULL,
  `current_stock` int(11) DEFAULT 0,
  `min_stock_level` int(11) DEFAULT 10,
  `expiry_date` date DEFAULT NULL,
  `supplier` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `product_name`, `sku`, `category`, `brand`, `selling_price`, `cost_price`, `current_stock`, `min_stock_level`, `expiry_date`, `supplier`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Luxury Facial Cream', 'SKU-8821', 'skincare', 'Premium Beauty', 85.00, 50.00, 45, 10, NULL, 'Beauty Supply Co', NULL, '2026-01-19 19:59:41', '2026-01-19 19:59:41'),
(2, 'Gold Hair Serum', 'SKU-9923', 'haircare', 'Golden Touch', 120.00, 70.00, 4, 5, NULL, 'Hair Care Inc', NULL, '2026-01-19 19:59:41', '2026-01-19 19:59:41'),
(3, 'Rejuvenating Mask', 'SKU-7712', 'skincare', 'Skin Renewal', 45.00, 25.00, 88, 10, NULL, 'Beauty Supply Co', NULL, '2026-01-19 19:59:41', '2026-01-19 19:59:41'),
(4, 'Silk Body Lotion', 'SKU-3321', 'body', 'Soft Touch', 65.00, 35.00, 23, 10, NULL, 'Body Care Ltd', NULL, '2026-01-19 19:59:41', '2026-01-19 19:59:41'),
(5, 'Keratin Treatment', 'SKU-5541', 'haircare', 'Hair Experts', 150.00, 90.00, 12, 5, NULL, 'Hair Care Inc', NULL, '2026-01-19 19:59:41', '2026-01-19 19:59:41');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_items`
--

CREATE TABLE `inventory_items` (
  `id` int(11) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `current_stock` int(11) DEFAULT 0,
  `min_stock` int(11) DEFAULT 10,
  `unit` varchar(20) DEFAULT NULL,
  `last_ordered` date DEFAULT NULL,
  `salon_id` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inventory_items`
--

INSERT INTO `inventory_items` (`id`, `item_name`, `category`, `current_stock`, `min_stock`, `unit`, `last_ordered`, `salon_id`) VALUES
(1, 'Shampoo (Premium)', 'Hair Care', 8, 50, 'bottles', NULL, 1),
(2, 'Hair Color (Brunette)', 'Hair Color', 18, 100, 'tubes', NULL, 1),
(3, 'Nail Polish (All Design)', 'Nail Care', 22, 100, 'bottles', NULL, 1),
(4, 'Conditioner', 'Hair Care', 45, 50, 'bottles', NULL, 1),
(5, 'Facial Cream', 'Skin Care', 30, 40, 'jars', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` int(11) NOT NULL,
  `invoice_number` varchar(30) NOT NULL,
  `client_id` int(11) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `grand_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_method` enum('Cash','Credit/Debit Card','JazzCash','Easypaisa','Bank Transfer') NOT NULL,
  `payment_status` enum('Pending','Paid') DEFAULT 'Pending',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `invoice_number`, `client_id`, `subtotal`, `grand_total`, `payment_method`, `payment_status`, `created_at`) VALUES
(0, 'INV-20260119-0001', 1, 12000.00, 12000.00, 'Cash', 'Paid', '2026-01-20 02:39:28'),
(1, 'INV-20260115-0001', 1, 6000.00, 6000.00, 'Cash', 'Paid', '2026-01-16 00:35:29'),
(2, 'INV-20260115-0002', 2, 3500.00, 3500.00, 'Cash', 'Paid', '2026-01-16 01:40:32'),
(3, 'INV-20260115-0003', 3, 9500.00, 9500.00, 'Cash', 'Paid', '2026-01-16 02:38:45');

-- --------------------------------------------------------

--
-- Table structure for table `invoice_items`
--

CREATE TABLE `invoice_items` (
  `id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `description` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL,
  `total` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoice_items`
--

INSERT INTO `invoice_items` (`id`, `invoice_id`, `description`, `quantity`, `unit_price`, `total`) VALUES
(0, 0, 'Keratin Treatment', 1, 12000.00, 12000.00),
(1, 1, 'Manicure & Pedicure', 1, 6000.00, 6000.00),
(2, 2, 'Hair styling & Hair Coloring', 1, 3500.00, 3500.00),
(3, 3, 'Manicure & Pedicure', 1, 6000.00, 6000.00),
(4, 3, 'Hair styling & Hair Coloring', 1, 3500.00, 3500.00);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `type` enum('appointment','inventory','payment','staff','promotion') NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `salon_id` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `title`, `message`, `is_read`, `created_at`, `salon_id`) VALUES
(1, 'appointment', 'Appointment Reminder', 'Zara Ali has a hair coloring appointment at 2:30 PM today', 0, '2026-01-16 11:33:36', 1),
(2, 'inventory', 'Low Stock Alert', 'Premium shampoo stock is at 12% (only 8 bottles left)', 0, '2026-01-16 11:33:36', 1),
(3, 'payment', 'Payment Overdue', 'Alishba Khan has an overdue payment of 1000 for last week\'s services', 0, '2026-01-16 11:33:36', 1),
(4, 'appointment', 'Appointment Confirmation Needed', 'Ayesha Baloch hasn\'t confirmed his haircut appointment for tomorrow', 1, '2026-01-16 11:33:36', 1),
(5, 'inventory', 'Restock Needed', 'Hair color (all shades) is at 70% (order before Friday)', 1, '2026-01-16 11:33:36', 1),
(6, 'appointment', 'Appointment Reminder', 'Reminder: Zara Ali has an appointment for Hair Coloring at 06:33 PM', 0, '2026-01-16 11:36:58', 1),
(7, 'appointment', 'Appointment Reminder', 'Reminder: Ayesha Khan has an appointment for Manicure & Pedicure at 07:33 PM', 0, '2026-01-16 11:36:58', 1),
(8, 'appointment', 'Appointment Reminder', 'Reminder: Ahsna has an appointment for Haircut & Styling at 10:33 PM', 0, '2026-01-16 11:36:58', 1),
(9, 'appointment', 'Appointment Reminder', 'Reminder: Saina has an appointment for Full Body Massage at 12:33 AM', 0, '2026-01-16 11:36:58', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notification_settings`
--

CREATE TABLE `notification_settings` (
  `id` int(11) NOT NULL,
  `setting_name` varchar(50) DEFAULT NULL,
  `setting_value` text DEFAULT NULL,
  `salon_id` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notification_settings`
--

INSERT INTO `notification_settings` (`id`, `setting_name`, `setting_value`, `salon_id`) VALUES
(1, 'appointment_reminder_hours', '24', 1),
(2, 'inventory_threshold', '15', 1),
(3, 'payment_reminder_days', '3', 1),
(4, 'promotion_frequency', 'monthly', 1),
(5, 'send_sms', '1', 1),
(6, 'send_email', '1', 1);

-- --------------------------------------------------------

--
-- Table structure for table `performance_reviews`
--

CREATE TABLE `performance_reviews` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `review_date` date NOT NULL,
  `reviewer_id` int(11) DEFAULT NULL,
  `rating` decimal(3,1) DEFAULT NULL CHECK (`rating` between 0 and 5),
  `review` text DEFAULT NULL,
  `strengths` text DEFAULT NULL,
  `areas_for_improvement` text DEFAULT NULL,
  `goals` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_code` varchar(20) NOT NULL,
  `name` varchar(120) NOT NULL,
  `category` varchar(60) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `low_stock_threshold` int(11) DEFAULT 10,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `title` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT 0.00,
  `duration_min` int(11) DEFAULT 60,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services_log`
--

CREATE TABLE `services_log` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `service_date` date NOT NULL,
  `service_name` varchar(120) NOT NULL,
  `client_name` varchar(100) DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `commission` decimal(12,2) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `staff_code` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `position` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `hire_date` date NOT NULL,
  `salary` decimal(10,2) NOT NULL,
  `commission_rate` decimal(5,2) DEFAULT 0.00,
  `schedule` text DEFAULT NULL,
  `status` enum('active','inactive','on_leave') DEFAULT 'active',
  `profile_picture` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `staff_code`, `full_name`, `position`, `email`, `phone`, `address`, `hire_date`, `salary`, `commission_rate`, `schedule`, `status`, `profile_picture`, `created_at`, `updated_at`) VALUES
(1, 'STF001', 'Maha Khan', 'Senior Stylist', 'maha@aurabliss.com', '0300-1234567', NULL, '2022-03-15', 50000.00, 15.00, 'Mon-Fri: 9AM-6PM', 'active', NULL, '2026-01-15 04:04:40', '2026-01-15 04:04:40'),
(2, 'STF002', 'Arifa Rao', 'Color Specialist', 'arifa@aurabliss.com', '0300-2345678', NULL, '2022-05-20', 45000.00, 12.00, 'Tue-Sat: 10AM-7PM', 'active', NULL, '2026-01-15 04:04:40', '2026-01-15 04:04:40'),
(3, 'STF003', 'Sara Islam', 'Nail Technician', 'sara@aurabliss.com', '0300-3456789', NULL, '2022-07-10', 35000.00, 10.00, 'Wed-Sun: 11AM-8PM', 'active', NULL, '2026-01-15 04:04:40', '2026-01-15 04:04:40'),
(4, 'STF004', 'Zeenat Fatima', 'Spa Therapist', 'zeenat@aurabliss.com', '0300-4567890', NULL, '2022-09-05', 40000.00, 8.00, 'Mon-Thu: 9AM-5PM', 'active', NULL, '2026-01-15 04:04:40', '2026-01-15 04:04:40'),
(5, 'STF005', 'Ayesha Khan', 'Hair Treatment Specialist', 'ayesha@aurabliss.com', '0300-5678901', NULL, '2023-01-15', 48000.00, 15.00, 'Fri-Mon: 10AM-6PM', 'active', NULL, '2026-01-15 04:04:40', '2026-01-15 04:04:40'),
(6, 'STF006', 'Anaya Asim', 'Waxing Specialist', 'anaya@aurabliss.com', '0300-6789012', NULL, '2023-03-10', 32000.00, 5.00, 'Tue-Sat: 8AM-4PM', 'active', NULL, '2026-01-15 04:04:40', '2026-01-15 04:04:40');

-- --------------------------------------------------------

--
-- Table structure for table `staffs`
--

CREATE TABLE `staffs` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `role` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staffs`
--

INSERT INTO `staffs` (`id`, `name`, `role`, `email`, `phone`, `is_available`, `last_login`) VALUES
(1, 'Zeenat', 'Senior Stylist', NULL, NULL, 1, NULL),
(2, 'Arifa Rao', 'Nail Technician', NULL, NULL, 1, NULL),
(3, 'Ayesha', 'Esthetician', NULL, NULL, 1, NULL),
(4, 'Maha Khan', 'Senior Stylist', NULL, NULL, 1, NULL),
(5, 'Ayesha Khan', 'Massage Therapist', NULL, NULL, 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `staff_attendance`
--

CREATE TABLE `staff_attendance` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `attendance_date` date NOT NULL,
  `check_in` time DEFAULT NULL,
  `check_out` time DEFAULT NULL,
  `total_hours` decimal(5,2) DEFAULT NULL,
  `status` enum('present','absent','late','half_day','on_leave') DEFAULT 'present',
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff_login`
--

CREATE TABLE `staff_login` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','manager','stylist','technician','assistant') NOT NULL,
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_login`
--

INSERT INTO `staff_login` (`id`, `staff_id`, `username`, `password`, `role`, `last_login`) VALUES
(1, 1, 'maha.khan', '$2y$10$YourHashedPassword1', 'stylist', NULL),
(2, 2, 'arifa.rao', '$2y$10$YourHashedPassword2', 'stylist', NULL),
(3, 3, 'sara.islam', '$2y$10$YourHashedPassword3', 'technician', NULL),
(4, 4, 'zeenat.fatima', '$2y$10$YourHashedPassword4', 'technician', NULL),
(5, 5, 'ayesha.khan', '$2y$10$YourHashedPassword5', 'stylist', NULL),
(6, 6, 'anaya.asim', '$2y$10$YourHashedPassword6', 'technician', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `staff_members`
--

CREATE TABLE `staff_members` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `status` enum('online','offline') DEFAULT 'offline'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff_members`
--

INSERT INTO `staff_members` (`id`, `name`, `status`) VALUES
(1, 'Maha Khan', 'online'),
(2, 'Zeenat Fatima', 'online');

-- --------------------------------------------------------

--
-- Table structure for table `staff_payments`
--

CREATE TABLE `staff_payments` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `payment_date` date NOT NULL,
  `payment_type` enum('salary','commission','bonus','advance') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `payment_method` enum('cash','bank_transfer','cheque','digital') DEFAULT 'cash',
  `reference_number` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff_schedules`
--

CREATE TABLE `staff_schedules` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `day_of_week` enum('monday','tuesday','wednesday','thursday','friday','saturday','sunday') DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `is_working` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_schedules`
--

INSERT INTO `staff_schedules` (`id`, `staff_id`, `day_of_week`, `start_time`, `end_time`, `is_working`) VALUES
(1, 1, 'monday', '09:00:00', '18:00:00', 1),
(2, 1, 'tuesday', '09:00:00', '18:00:00', 1),
(3, 1, 'wednesday', '09:00:00', '18:00:00', 1),
(4, 1, 'thursday', '09:00:00', '18:00:00', 1),
(5, 1, 'friday', '09:00:00', '18:00:00', 1),
(6, 2, 'tuesday', '10:00:00', '19:00:00', 1),
(7, 2, 'wednesday', '10:00:00', '19:00:00', 1),
(8, 2, 'thursday', '10:00:00', '19:00:00', 1),
(9, 2, 'friday', '10:00:00', '19:00:00', 1),
(10, 2, 'saturday', '10:00:00', '19:00:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `staff_services`
--

CREATE TABLE `staff_services` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `service_date` date NOT NULL,
  `client_name` varchar(100) DEFAULT NULL,
  `service_type` varchar(100) DEFAULT NULL,
  `service_amount` decimal(10,2) DEFAULT NULL,
  `commission_amount` decimal(10,2) DEFAULT NULL,
  `commission_paid` tinyint(1) DEFAULT 0,
  `payment_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_services`
--

INSERT INTO `staff_services` (`id`, `staff_id`, `service_date`, `client_name`, `service_type`, `service_amount`, `commission_amount`, `commission_paid`, `payment_date`, `notes`) VALUES
(1, 1, '2024-01-10', 'Emily Roberts', 'Haircut & Styling', 2500.00, 375.00, 0, NULL, NULL),
(2, 1, '2024-01-12', 'Jessica Miller', 'Full Color Treatment', 4500.00, 675.00, 0, NULL, NULL),
(3, 1, '2024-01-14', 'Sophia Williams', 'Balayage Highlights', 6000.00, 900.00, 0, NULL, NULL),
(4, 2, '2024-01-11', 'Olivia Jones', 'Hair Coloring', 3500.00, 420.00, 0, NULL, NULL),
(5, 2, '2024-01-13', 'Ava Garcia', 'Keratin Treatment', 8000.00, 960.00, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `staff_tasks`
--

CREATE TABLE `staff_tasks` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `task_description` text NOT NULL,
  `assigned_date` date NOT NULL,
  `due_date` date DEFAULT NULL,
  `status` enum('pending','in_progress','completed','cancelled') DEFAULT 'pending',
  `priority` enum('low','medium','high','urgent') DEFAULT 'medium',
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_tasks`
--

INSERT INTO `staff_tasks` (`id`, `staff_id`, `task_description`, `assigned_date`, `due_date`, `status`, `priority`, `notes`) VALUES
(1, 1, 'Complete inventory check for hair products', '2024-01-15', '2024-01-20', 'completed', 'medium', NULL),
(2, 1, 'Train new junior stylist on coloring techniques', '2024-01-18', '2024-01-25', 'in_progress', 'high', NULL),
(3, 2, 'Restock color products in station 3', '2024-01-16', '2024-01-17', 'completed', 'low', NULL),
(4, 3, 'Clean and sanitize nail station equipment', '2024-01-17', '2024-01-17', 'completed', 'medium', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `time_slots`
--

CREATE TABLE `time_slots` (
  `id` int(11) NOT NULL,
  `slot_time` time NOT NULL,
  `label` varchar(100) DEFAULT NULL,
  `status` enum('available','booked','break') DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','staff','customer') DEFAULT 'customer',
  `active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users_1`
--

CREATE TABLE `users_1` (
  `id` int(11) NOT NULL,
  `full_name` varchar(120) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `appointmentss`
--
ALTER TABLE `appointmentss`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clientss`
--
ALTER TABLE `clientss`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `content_blocks`
--
ALTER TABLE `content_blocks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `block_key` (`block_key`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indexes for table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `branch_id` (`branch_id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`);

--
-- Indexes for table `inventory_items`
--
ALTER TABLE `inventory_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoice_number` (`invoice_number`),
  ADD KEY `client_id` (`client_id`);

--
-- Indexes for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoice_id` (`invoice_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notification_settings`
--
ALTER TABLE `notification_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_name` (`setting_name`);

--
-- Indexes for table `performance_reviews`
--
ALTER TABLE `performance_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_code` (`product_code`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services_log`
--
ALTER TABLE `services_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_staff` (`staff_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `staff_code` (`staff_code`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `staffs`
--
ALTER TABLE `staffs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_attendance`
--
ALTER TABLE `staff_attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_attendance` (`staff_id`,`attendance_date`);

--
-- Indexes for table `staff_login`
--
ALTER TABLE `staff_login`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `staff_id` (`staff_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `staff_members`
--
ALTER TABLE `staff_members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_payments`
--
ALTER TABLE `staff_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `staff_schedules`
--
ALTER TABLE `staff_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `staff_services`
--
ALTER TABLE `staff_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `staff_tasks`
--
ALTER TABLE `staff_tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `time_slots`
--
ALTER TABLE `time_slots`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `users_1`
--
ALTER TABLE `users_1`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_logs`
--
ALTER TABLE `admin_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `appointmentss`
--
ALTER TABLE `appointmentss`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `clientss`
--
ALTER TABLE `clientss`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `content_blocks`
--
ALTER TABLE `content_blocks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inquiries`
--
ALTER TABLE `inquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `performance_reviews`
--
ALTER TABLE `performance_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services_log`
--
ALTER TABLE `services_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `staff_attendance`
--
ALTER TABLE `staff_attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `staff_login`
--
ALTER TABLE `staff_login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `staff_payments`
--
ALTER TABLE `staff_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `staff_schedules`
--
ALTER TABLE `staff_schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `staff_services`
--
ALTER TABLE `staff_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `staff_tasks`
--
ALTER TABLE `staff_tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users_1`
--
ALTER TABLE `users_1`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD CONSTRAINT `admin_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `content_blocks`
--
ALTER TABLE `content_blocks`
  ADD CONSTRAINT `content_blocks_ibfk_1` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD CONSTRAINT `inquiries_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `inquiries_ibfk_2` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `performance_reviews`
--
ALTER TABLE `performance_reviews`
  ADD CONSTRAINT `performance_reviews_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `services_log`
--
ALTER TABLE `services_log`
  ADD CONSTRAINT `services_log_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff_attendance`
--
ALTER TABLE `staff_attendance`
  ADD CONSTRAINT `staff_attendance_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff_login`
--
ALTER TABLE `staff_login`
  ADD CONSTRAINT `staff_login_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff_payments`
--
ALTER TABLE `staff_payments`
  ADD CONSTRAINT `staff_payments_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff_schedules`
--
ALTER TABLE `staff_schedules`
  ADD CONSTRAINT `staff_schedules_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff_services`
--
ALTER TABLE `staff_services`
  ADD CONSTRAINT `staff_services_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff_tasks`
--
ALTER TABLE `staff_tasks`
  ADD CONSTRAINT `staff_tasks_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
