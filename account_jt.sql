-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 22, 2025 at 04:00 PM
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
-- Database: `account_jt`
--

-- --------------------------------------------------------

--
-- Table structure for table `banks`
--

CREATE TABLE `banks` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(150) DEFAULT NULL,
  `name` varchar(200) DEFAULT NULL,
  `abbre` varchar(150) DEFAULT NULL,
  `no_of_branch` int(11) DEFAULT NULL,
  `rec` varchar(15) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `id` int(10) UNSIGNED NOT NULL,
  `bank_id` int(11) DEFAULT NULL,
  `code` varchar(191) DEFAULT NULL,
  `name` varchar(191) DEFAULT NULL,
  `abbre` varchar(150) DEFAULT NULL,
  `c_mode` varchar(191) DEFAULT NULL,
  `c_days` int(11) DEFAULT NULL,
  `rec` varchar(10) NOT NULL DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `businesses`
--

CREATE TABLE `businesses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `business_code` varchar(191) NOT NULL,
  `name` varchar(256) NOT NULL,
  `currency_id` int(10) UNSIGNED NOT NULL,
  `start_date` date DEFAULT NULL,
  `logo` varchar(191) DEFAULT NULL,
  `country` varchar(191) DEFAULT NULL,
  `default_profit_percent` double(5,2) NOT NULL DEFAULT 0.00,
  `time_zone` varchar(191) NOT NULL DEFAULT 'Asia/Kolkata',
  `reg_doc_no` varchar(191) DEFAULT NULL,
  `fax_no` varchar(191) DEFAULT NULL,
  `website` varchar(191) DEFAULT NULL,
  `fy_start_month` tinyint(4) NOT NULL DEFAULT 1,
  `accounting_method` enum('fifo','lifo','avco') NOT NULL DEFAULT 'fifo',
  `address` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_ledgers`
--

CREATE TABLE `contact_ledgers` (
  `id` int(10) UNSIGNED NOT NULL,
  `ledger_type` int(11) NOT NULL,
  `account_no` varchar(100) NOT NULL,
  `account_name` varchar(150) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `contact` varchar(200) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `remark` text DEFAULT NULL,
  `customer_type` int(11) DEFAULT NULL,
  `vat_no` varchar(100) DEFAULT NULL,
  `credit_limit` decimal(20,2) DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `svat_no` varchar(100) DEFAULT NULL,
  `credit_days` int(11) DEFAULT NULL,
  `rep_no` varchar(191) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_ledgers`
--

INSERT INTO `contact_ledgers` (`id`, `ledger_type`, `account_no`, `account_name`, `address`, `contact`, `phone`, `message`, `status`, `remark`, `customer_type`, `vat_no`, `credit_limit`, `created_at`, `updated_at`, `svat_no`, `credit_days`, `rep_no`, `deleted_at`) VALUES
(1, 3, 'CASH-0001', 'CASH CUSTOMER', NULL, 'UPUL', NULL, NULL, 1, NULL, NULL, '114013684-7000', 3000000.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', '00479', 0, '001', NULL),
(100, 3, 'DRL002', 'Camso Load Star (Pvt) Ltd', NULL, 'UPUL', NULL, NULL, 1, NULL, NULL, '114013684-7000', 3000000.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', '00479', 0, '001', NULL),
(101, 3, 'DRS002', 'Shums Products', 'China Street', 'FERNANDO', NULL, NULL, 1, NULL, NULL, '114127370-7000', 500000.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(102, 3, 'DRJ002', 'J.B. Fishing Industries (Pvt) Ltd', 'Wellampitiya', NULL, NULL, NULL, 1, NULL, NULL, '104031293-7000', 500000.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(103, 3, 'DRR001', 'Ranjith Enterprises', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 90, '001', NULL),
(104, 3, 'DRC002', 'Cfs Bandarawella', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(105, 3, 'DRV001', 'Vithya Trade Centre', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(106, 3, 'DRCASH', 'Cash', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(107, 3, 'DRJ001', 'Jeya Textiles', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(108, 3, 'DRC003', 'Ceyco Traders', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(109, 3, 'DRF001', 'Fairooze Enterprises', 'Colombo 11.', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(110, 3, 'DRD001', 'Dlsb', NULL, NULL, NULL, NULL, 1, NULL, NULL, '0000', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(111, 3, 'DRM001', 'Mn Traders', 'Colombo - 11.', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(112, 3, 'DRA002', 'Alageshan', 'Colombo -11.', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(113, 3, 'DRM002', 'Maxico Trading', '117, Bandaranayake Mawatha,Colombo 12.', '2323833', '2431001', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(114, 3, 'DRT002', 'Techno Safety', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(115, 3, 'DRA003', 'Arul Stores', 'Colombo 11.', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(116, 3, 'DRM003', 'Metro Pack Pvt Ltd', '383, Ahugammana,Demalagama.', NULL, '0718555554', NULL, 1, NULL, NULL, '174941866-7000', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 45, '001', NULL),
(117, 3, 'DRN001', 'Nmw Packeges Pvt Ltd', '159/2/19, Main Street,Colombo 11.', '777358004', '2332565', NULL, 1, NULL, NULL, '174898430-7000', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(118, 3, 'DRS003', 'Sasikala Graphics', '24-a7, Andival Street,Colombo -13.', '714765786', '2431989', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(119, 3, 'DRK002', 'Kuruppu Enterprise', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(120, 3, 'DRA004', 'A One Polythene', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(121, 3, 'DRC004', 'Castle Street Hospital For Women', 'Castle Street, Colombo', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(122, 3, 'DRJ003', 'Jeya Trading Company', '243, Main Street, Colombo 11.', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(123, 3, 'DRS004', 'Samson Rubber Industries Pvt Ltd', 'Jinasena Mawatha, Mahara,Kadawatha', 'Krishantha', '0112926065', NULL, 1, NULL, NULL, '114013684-7000', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', '01834', 0, '001', NULL),
(124, 3, 'DRM004', 'M&d Plastics & Polymers', NULL, NULL, NULL, NULL, 1, NULL, NULL, '.', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', '.', 0, '001', NULL),
(125, 3, 'DRT001', 'Thajudeen', NULL, NULL, NULL, NULL, 1, NULL, NULL, '.', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', '.', 0, '001', NULL),
(126, 3, 'DRB001', 'Barakath Traders', 'China Street', NULL, NULL, NULL, 1, NULL, NULL, ',', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(127, 3, 'DRS001', 'Sridharans', 'Kandy', NULL, NULL, NULL, 1, NULL, NULL, '.', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(128, 3, 'DRC005', 'Crown', 'China Street', NULL, NULL, NULL, 1, NULL, NULL, '.', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(129, 3, 'DRY001', 'Yoga Polythene', 'Main Street', NULL, NULL, NULL, 1, NULL, NULL, '.', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(130, 3, 'DRD002', 'Dd Athukorala Supermarket (Pvt) Ltd', 'Main Street,Kegalle.', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(131, 3, 'DRJ004', 'Janalanka Holdings', 'Central Road,Colombo 12.', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(132, 3, 'DRS005', 'Sigma Enterprises', 'Colombo 10.', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(133, 3, 'DRT003', 'Transco Freighters', 'F85, People\'s Park, Colombo 11.', 'Varatha', '0777425438', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(134, 3, 'DRI001', 'Impala - Kandy', 'Kandy', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(135, 3, 'DRU001', 'Unity Traders', 'Dam Street, Colombo 11.', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(136, 3, 'DRS006', 'S.A. Marketing', 'Keselwatta, Panadura', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(137, 3, 'DRW001', 'Western Paper Industries Pvt Ltd', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(138, 3, 'DRL001', 'L.G.J. Traders Pvt Ltd', NULL, NULL, NULL, NULL, 1, NULL, NULL, '104030386-7000', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(139, 3, 'DRJ005', 'Jafferjee International Pvt Ltd', NULL, NULL, NULL, NULL, 1, NULL, NULL, '104015280-7000', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(140, 3, 'DRT004', 'The National Hospital Of Sri Lanka', 'Colombo', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(141, 3, 'DRB002', 'Burhani Poly Film', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(142, 3, 'DRD003', 'Dd Athukoralla General', '23-24 Accounts', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(143, 3, 'DRN002', 'Nalaka', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(144, 3, 'DRR002', 'Raja Suppliers', '29/2, Wolfendhal Street, Colombo 13.', '714874434', '2423621', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(145, 3, 'DRN003', 'Nog Clearing Pvt Ltd', NULL, 'Premalal', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(146, 3, 'DRW002', 'Wijenthiran Nmw', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(147, 3, 'DRT005', 'Tri Star - Kandy', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(148, 3, 'DRN004', 'Nelco Steel', 'Quarry Road, Colombo 12.', 'Kanagaraj', NULL, NULL, 1, NULL, NULL, '409246877-7000', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(149, 3, 'DRK001', 'Kumaran Stores', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(150, 3, 'DRA005', 'Arjun Traders', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(151, 3, 'DRT006', 'Target Trading Company', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(152, 3, 'DRM005', 'Mars Market', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(153, 3, 'DRT007', 'Trust Plastic', NULL, NULL, NULL, NULL, 1, NULL, NULL, '114095877', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(154, 3, 'DRD004', 'Dss Polisack', 'Hekkita Wattala', NULL, NULL, NULL, 1, NULL, NULL, '114160750', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(155, 3, 'DRT008', 'Twins Packaging Pvt Ltd', 'Kadawatha', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(156, 3, 'DRGAYAN', 'Customer', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(157, 3, 'DRS007', 'Smart Trading Asia Pvt Ltd', NULL, NULL, NULL, NULL, 1, NULL, NULL, '174893608-7000', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', '06331', 0, '001', NULL),
(158, 3, 'DRO001', 'Orit Apperals Lanka Pvt Ltd', NULL, NULL, NULL, NULL, 1, NULL, NULL, '00001', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', '00014', 180, '001', NULL),
(159, 3, 'DRIMP22', 'Imp22', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(160, 3, 'DRT009', 'Town Shop', 'No 213 Old Town Hall, Bodhiraja Mawatha Colombo 11', '0777780572', '0777780571', NULL, 1, NULL, 1234, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(161, 3, 'DRA006', 'Ahamed Polythene', 'Colombo 11', NULL, NULL, NULL, 1, NULL, 123, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(162, 3, 'DRS008', 'Smart Enterprises', 'No 169 Messenger Street, Colombo 12', '0112447868', '0112447868', NULL, 1, NULL, 1234, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(163, 3, 'DRN005', 'Nippun Trading', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(164, 3, 'DRN006', 'Nikkon', NULL, 'spinny siva', NULL, NULL, 1, NULL, NULL, '000', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(165, 3, 'DRU002', 'Uni Lanka Enterprises', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', '409009727-7000', 0, '001', NULL),
(166, 3, 'DRS009', 'Mr.Sunndar', 'Mattakuliya', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(167, 3, 'DRT010', 'Test Bag', NULL, '0772663929', '0772663929', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(168, 3, 'DRA001', 'Asian Hardware', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(169, 3, 'DRA007', 'Abm Stationaries', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(170, 3, 'DRG001', 'Green Soil (Pvt) Ltd', NULL, NULL, NULL, NULL, 1, NULL, NULL, '000', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(171, 3, 'DRN007', 'Nikon Stationery', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(172, 3, 'DRS010', 'Sihi Trading Comapny (Private) Limited', '214/3/2/25,Camway Plaza,  Srimath Bandaranayake Mawatha, Colombo-12', '112339980', '112433363', NULL, 1, NULL, NULL, '101111660-7000', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(173, 3, 'DRS011', 'Smart Enterprises', '169,Messenger Street, Colombo12', NULL, '0774350263', NULL, 1, NULL, NULL, '409358438-7000', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(174, 3, 'DRM006', 'Monara Steel Centre', NULL, 'udaya', '0777346110', NULL, 1, NULL, NULL, '409080090-7000', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(175, 3, 'DRA008', 'Aslan Conch Shells Enterpries', 'Puttalam', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(176, 3, 'DRK003', 'Kelun Lifesciences', NULL, 'v. Nada', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(177, 3, 'DRS012', 'Sathyasai', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(178, 3, 'DRG003', 'Gaffar Textiles', '3rd Cross Street, Colombo 11', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(179, 3, 'DRL003', 'Laksmitha Stationers', '259,Main Street , Negambo', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(180, 3, 'DRD005', 'Dwraka Induatrial India Pvt Ltd', NULL, 'muruga Jupiter', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(181, 3, 'DRA009', 'Avn Super Plastic', NULL, 'MODERN PLASTIC', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(182, 3, 'DRH001', 'Hemka Pharma (Pvt) Ltd', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(183, 3, 'DRT011', 'T K Packaging (Pvt) Ltd', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(184, 3, 'DRR003', 'Regenald', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(185, 3, 'DRH002', 'Hussain Trading Company', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(186, 3, 'DRL004', 'Libra', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(187, 3, 'DRK004', 'Kumari Industries', 'No 1,Raja Mawtha , Ekala ,Jaela', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(188, 3, 'DRS014', 'Samson International Plc', NULL, NULL, NULL, NULL, 1, NULL, NULL, '111', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', '111', 0, '001', NULL),
(189, 3, 'DRS015', 'Smj Gloves', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(190, 3, 'DRI002', 'Idira C (Pvt) Ltd', '10, Gemunupura 1st Lane, Kaduwela,10640', NULL, NULL, NULL, 1, NULL, 1, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', '100893711700', 0, '001', NULL),
(191, 3, 'DRM007', 'Michelin Lanka (Pvt) Ltd', 'Regents Court, 218, Minuwangoda Road, Ekala, Ja-ela', NULL, '0114837900', NULL, 1, NULL, 1, '114013684-7000', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(192, 3, 'DRG002', 'Ganga Transport', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(193, 3, 'DRP001', 'Pending & Unidentified A/c', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(194, 3, 'DRV002', 'Vanguard Industries (Pvt) Ltd', '151, 2nd Cross Street, Colombo-11', '0112337327', '0112337327', NULL, 1, NULL, 1, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(195, 3, 'DRH003', 'Mr.Harsha', NULL, NULL, NULL, NULL, 1, NULL, 1, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(196, 3, 'DRP002', 'Perlo Enviroequip (Pvt) Ltd', '87, Old Kottawa Road, Mirihana, Nugegoda, 10250', 'Mr.Nihal', '0112822466', NULL, 1, NULL, 1, '114446629-7000', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', '003840', 0, '001', NULL),
(197, 3, 'DRFOO2', 'Fentons Ltd', '400, Deans Road, Colombo 10', NULL, NULL, NULL, 1, NULL, 1, '100875195-7000', 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(198, 3, 'DRS016', 'Sands Active (Pvt) Ltd', NULL, NULL, NULL, NULL, 1, NULL, 1, NULL, 0.00, '2024-09-18 17:01:09', '2024-09-18 17:01:09', NULL, 0, '001', NULL),
(348, 3, 'DRP003', 'Prakash', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(349, 3, 'DRA010', 'Ananda Printers', NULL, NULL, NULL, NULL, 1, NULL, 1, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(350, 3, 'DRV003', 'Vinkah Steels', '182, Srimath Bandaranayake Mw, Colombo 12', NULL, NULL, NULL, 1, NULL, 1, '409380484-7000', 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(351, 3, 'DRP004', 'K.Premkumar - Best Metals', '184-1/3b, Bandaranayake Mawath A,Colombo 12.', 'Mr.Premkumar', NULL, NULL, 1, NULL, 1, '770454611-7000', 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(352, 3, 'DRS017', 'Smaart Enterprise', '194 A, Messenger Street, Colombo 12', NULL, NULL, NULL, 1, NULL, 1, '409358438-7000', 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(353, 3, 'DRB003', 'Best Metals', '184-1/3b, Bandaranayake Mw, Colombo 12', NULL, NULL, NULL, 1, NULL, 1, '770454611-7000', 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(354, 3, 'DRK005', 'K Tec Engineering (Pvt) Ltd.,', '1046/g, Pothuarawa Road, Malabe.', NULL, NULL, NULL, 1, NULL, 1, '174921970-7000', 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(355, 3, 'DRS018', 'Srg Holdings (Pvt) Ltd', 'Jinasena Mawatha, Mahara,Kadawatha', NULL, NULL, NULL, 1, NULL, 1, '114299383-7000', 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(356, 3, 'DRG004', 'Green Farm', NULL, NULL, NULL, NULL, 1, NULL, 1, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(357, 3, 'DRH004', 'Mr.Hemantha', NULL, NULL, NULL, NULL, 1, NULL, 1, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(358, 3, 'DRJ006', 'Jiro Enterprises', '295, Jempettah Street, Colombo 13.', NULL, NULL, NULL, 1, NULL, 1, '102532490-7000', 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(359, 3, 'DRS019', 'Subasiri', '99, 3rd Cross Street, Colombo 11', NULL, NULL, NULL, 1, NULL, 1, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(360, 3, 'DRI003', 'Indo Siam Industries (Pvt) Ltd.,', '34, Boi Industrial Zone, Pallekele, Kandy', NULL, NULL, NULL, 1, NULL, 1, '114635790-7000', 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(361, 3, 'DRY002', 'York Hardware (Pte) Ltd', '141,G6,Messanger Street, Colombo 12', NULL, NULL, NULL, 1, NULL, 1, '114079936-7000', 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(362, 3, 'DRD006', 'Dd Athukorala Textiles', NULL, NULL, NULL, NULL, 1, NULL, 1, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(363, 3, 'DRA11', 'Asoka Textiles', NULL, NULL, NULL, NULL, 1, NULL, 1, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(364, 3, 'DRA012', 'Asset Management (Pvt) Ltd', '34, Ward Place, Colombo 07', NULL, NULL, NULL, 1, NULL, 1, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(365, 3, 'DRC006', 'Colonial Engineering (Pvt)Ltd', '138, Sri Sumanatissa Mw, Colombo 12', NULL, NULL, NULL, 1, NULL, 1, '1141927837000', 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(366, 3, 'DRR004', 'Rukantha', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, 'RAJES', NULL),
(367, 3, 'DRK006', 'Keselwatta Agencies & Industries', '224,Diggala Road, Keselwatta, Panadura', NULL, NULL, NULL, 1, NULL, 1, '114099783-7000', 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(368, 3, 'DRT012', 'Tropical Findings (Pvt) Ltd', 'Ring Road, Kepz, Katunayake', NULL, NULL, NULL, 1, NULL, 1, '114067504-7000', 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', '001444', 0, '001', NULL),
(369, 3, 'DRP005', 'Pradeep (J.P.L)', 'Ja-ela', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(370, 3, 'DRD007', 'Dd Athukorala - Bakery', NULL, NULL, NULL, NULL, 1, NULL, 1, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(371, 3, 'DRR005', 'Rannara Engineering (Pvt) Ltd', '120/11d, Vidya Mawatha, Colombo-7', NULL, NULL, NULL, 1, NULL, 1, '114374571-7000', 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(372, 3, 'DRS020', 'Simkons Trading Co.', '10, Quarry Road, Colombo-12', NULL, NULL, NULL, 1, NULL, 1, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(373, 3, 'DRD008', 'Dd Athukorala - Hardware', 'Kegalle', NULL, NULL, NULL, 1, NULL, 1, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(374, 3, 'DRR006', 'Rajapaksha', NULL, NULL, '0766327912', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(375, 3, 'DRG005', 'Green Pack-beliyatha', 'Beliyatha', NULL, '0770446997', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(376, 3, 'DRR007', 'Rifas-kurunagala', 'Kurunagala', NULL, '0755463229', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(377, 3, 'DRH005', 'Happy Choice', 'Madhawachchiya', NULL, '0773080400', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(378, 3, 'DRN008', 'New Lanka Polythene', NULL, NULL, '0777677949', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(379, 3, 'DRB004', 'Boc Negombo', 'Negombo', NULL, '0778599826', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(380, 3, 'DRU003', 'Upali', 'Galle', NULL, '0779700858', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(381, 3, 'DRH006', 'Hafa Fancy', 'Kalpitiya', NULL, '0716068181', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(382, 3, 'DRS021', 'Sanjeewa', 'Thangalle', NULL, '0702659774', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(383, 3, 'DRT013', 'Tharu Polythene', NULL, NULL, '0773191669', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(384, 3, 'DRU004', 'Unick Zone', 'Weligama', NULL, '0773438379', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(385, 3, 'DRS022', 'Sky Line', NULL, NULL, '0771672846', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(386, 3, 'DRH007', 'H.T.Akurana', 'Akurana', NULL, '0770899409', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(387, 3, 'DRM008', 'M.D.K.Waduwa', 'Waduwa', NULL, '0722631669', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(388, 3, 'DRA013', 'Am Traders', 'Kaththankudy', NULL, '0761797244', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(389, 3, 'DRM009', 'Mps Traders', 'Galle', NULL, '0716146333', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(390, 3, 'DRL005', 'Lahir', 'Negombo', NULL, '0773708799', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(391, 3, 'DRN009', 'Nawshad-sams', NULL, NULL, '0777268134', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(392, 3, 'DRM010', 'My Son', 'Monaragala', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(393, 3, 'DRG006', 'Gift Centre', NULL, NULL, '0777989433', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(394, 3, 'DRC007', 'Cliftex', NULL, NULL, '0773206098', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(395, 3, 'DRC008', 'Crowns Stores', 'Weligama', NULL, '0778816607', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(396, 3, 'DRS023', 'Sivakumar', NULL, NULL, '0766575557', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(397, 3, 'DRM011', 'Ms-minuwangoda', NULL, NULL, '0788044565', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(398, 3, 'DRM012', 'Ms-negombo', 'Negombo', NULL, '0774981051', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(399, 3, 'DRT014', 'Trm Trading', NULL, NULL, '0112449970', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(400, 3, 'DRD009', 'D.M.Rathgama', NULL, NULL, '0718207525', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(401, 3, 'DRF003', 'F.H.Horana', 'Horana', NULL, '0772713536', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(402, 3, 'DRA014', 'Amman Stroes', NULL, NULL, '0779988599', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(403, 3, 'DRA015', 'Aruna Stores', 'Nawalapitiya', NULL, '0710180042', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(404, 3, 'DRU005', 'Udayakala-hatton', 'Hatton', NULL, '0777703022', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(405, 3, 'DRG007', 'Green Garden Hotel', 'No,14/pillaiyar Kovil Road, Kallady, Batticaloa', NULL, '0767644626', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(406, 3, 'DRS024', 'S.P.Maharagama', NULL, NULL, '07730430280', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(407, 3, 'DRA016', 'Anil', NULL, NULL, '0779996668', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(408, 3, 'DRA017', 'Anushan Steel', NULL, NULL, '0760443623', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(409, 3, 'DRS025', 'Sls-nawalapitiya', 'Nawalapitiya', NULL, '0777673578', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(410, 3, 'DRB005', 'Bilal-keizer Street', NULL, NULL, '077317923', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(411, 3, 'DRM013', 'Mohammad', NULL, NULL, '0716172309', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(412, 3, 'DRM014', 'Mala Akka', 'Gamphaha', NULL, '0703615729', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(413, 3, 'DRB006', 'Best Choice', 'Galewella', NULL, '0776644466', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(414, 3, 'DRV004', 'Venus', NULL, NULL, '0772321588', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(415, 3, 'DRW003', 'Wijesri Stores', NULL, NULL, '0766528398', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(416, 3, 'DRK007', 'Kac-jaffna', 'Jaffna', NULL, '0776381213', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(417, 3, 'DRB007', 'Binnara', 'Kesbewa', NULL, '0777846750', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(418, 3, 'DRA018', 'A.P.S.Mihirigama', 'Mihirigama', NULL, '0713460536', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(419, 3, 'DRR008', 'Robinas-hatton', 'Hatton', NULL, '0777426283', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(420, 3, 'DRR009', 'Ranjith Staff', NULL, NULL, '0771962478', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(421, 3, 'DRR010', 'R.K.Traders', 'Ratnapura', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(422, 3, 'DRS026', 'Sakura', 'Hikkaduwa', NULL, '0777069709', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(423, 3, 'DRN010', 'New Karans Fancy', 'Thirunelvelly', NULL, '0776589408', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(424, 3, 'DRE001', 'E.M.S.Kadawatta', 'Kadawatta', NULL, '0725636051', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(425, 3, 'DRP006', 'Piyasena', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(426, 3, 'DRR011', 'Raffek', 'Megahamulla, Athulugama, Bandaragama', NULL, '0771567990', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(427, 3, 'DRM015', 'Mihiri Mabage', NULL, NULL, '0714870464', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(428, 3, 'DRE002', 'E.T.C.Dombe', NULL, NULL, '0772547784', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(429, 3, 'DRC009', 'Ck Enterprises', 'Kegalle', NULL, '0772622426', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(430, 3, 'DRK008', 'K.M.S.Sales Shop', 'Ambalanthota', NULL, '0774798644', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(431, 3, 'DRP007', 'Prema Stores', NULL, NULL, '0771179120', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(432, 3, 'DRM016', 'M & D Apparal', NULL, NULL, '0741243609', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(433, 3, 'DRK009', 'Kareem Stores', 'Mawanella', NULL, '077154156', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(434, 3, 'DRG008', 'G.S.Medthurugiriya', 'Medthurugiriya', NULL, '0701527575', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(435, 3, 'DRH008', 'Heden Ja-ela', 'Ja-ela', NULL, '0777363097', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(436, 3, 'DRC010', 'City Palace', 'Kuliyapitiya', NULL, '0773569079', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(437, 3, 'DRD010', 'D.S.Moratuwamulla', 'Moratuwamulla', NULL, '0784501493', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(438, 3, 'DRK010', 'K.T.C.Weliveriya', 'Weliveriya', NULL, '0740569151', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(439, 3, 'DRH009', 'Hilmeyas Fabric-kinniya', 'Kinniya', NULL, '0756656356', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(440, 3, 'DRV005', 'Vindhu-jaffna', 'Jaffna', NULL, '0769759636', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(441, 3, 'DRC011', 'Chandrika Book Shop', 'Gampaha', NULL, '0777586650', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(442, 3, 'DRS027', 'S.K.S.Ambalanthota', 'Ambalanthota', NULL, '0779208832', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(443, 3, 'DRN011', 'Nandasena Sale Centre', NULL, NULL, '0776206648', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(444, 3, 'DRG009', 'Ggk-mawanella', 'Mawanella', NULL, '0773167119', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(445, 3, 'DRW004', 'W.S.Horana', 'Horana', NULL, '0767503299', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(446, 3, 'DRH010', 'H.P.Kalutara', 'Fahim', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(447, 3, 'DRA019', 'Ayanar Temple', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(448, 3, 'DRS028', 'S.P.H Kahawatha', NULL, '0779599716', '0779599716', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(449, 3, 'DRB008', 'Bag World Bandaragama', NULL, '077-8558773', '077-8558773', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(450, 3, 'DRS029', 'South West', NULL, NULL, '0777375165', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(451, 3, 'DRC012', 'Clean Water Engineering', 'Maharagama', NULL, '0776369094', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(452, 3, 'DRS030', 'Singagri', 'Middeniya', NULL, '0716485861', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(453, 3, 'DRJ007', 'Jeyakanthan', NULL, NULL, '0773884726', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(454, 3, 'DRT015', 'Tmp Haliela', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(455, 3, 'DRW005', 'Wijayasingh Xxx', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(456, 3, 'DRM017', 'M.S Negombo', NULL, '077-4981051', '077-4981051', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(457, 3, 'DRD011', 'Dilshan', NULL, '071-8931353', '071-8931353', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(458, 3, 'DRR012', 'Raju', NULL, '071-9252017', '071-9252017', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(459, 3, 'DRN012', 'Nihal', NULL, '0778071842', '0778071841', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(460, 3, 'DRN013', 'Nishantha', NULL, '0768668733', '0768668733', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(461, 3, 'DRJ008', 'Jude', NULL, '0741457616', '0741457616', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(462, 3, 'DRS031', 'Siyatha Super Centre', 'Polgasowita', '0716264244', '0716264244', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(463, 3, 'DRN014', 'Nathikas-nawalapitiya', 'Nawalapitiya', '0761012939', '0761012939', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 60, '001', NULL),
(464, 3, 'DRN015', 'Ncs-negombo', 'Negombo', NULL, '0754476260', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(465, 3, 'DRS032', 'S.S.K.Kirinthiwela', 'Kirinthiwela', NULL, '0777547513', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(466, 3, 'DRC013', 'Crown Leather 1st Cross Street', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(467, 3, 'DRP008', 'Primo Teck', NULL, '0770424461', '0770424461', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(468, 3, 'DRR013', 'Rizan Showroom-sainthamaruthu', 'Sainthamaruthu', NULL, '0770260923', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(469, 3, 'DRM018', 'Moni & Company', NULL, '0771002633', '0771002633', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(470, 3, 'DRA020', 'Army Camp', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(471, 3, 'DRC014', 'C.N.T.(Pvt)Ltd', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(472, 3, 'DRG010', 'Gihara', 'Dankottuwa', NULL, '0777851778', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(473, 3, 'DRW006', 'Weerasigha Hardware', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(474, 3, 'DRY003', 'Yamuna', NULL, '0715311033', '0715311033', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(475, 3, 'DRM019', 'Maruthi-st Jonh\"s', 'St Jonh\'s Street', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(476, 3, 'DRA021', 'Aysha-chillaw', 'Chillaw', NULL, '0770291142', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(477, 3, 'DRD012', 'Dhanu Bag', NULL, '0766215407', '0766215407', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(478, 3, 'DRM020', 'Manjula-nikkawarettiya', 'Nikkawarettiya', NULL, '0774881085', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(479, 3, 'DRJ009', 'Jana Lanka-bandarawella', 'Bandarawella', '0767591349', '0767591349', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(480, 3, 'DRT016', 'Thilina-mihirigama', 'Mihirigama', NULL, '0714111005', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(481, 3, 'DRE003', 'Eastern Trading/ Wolfendhall', 'Wolfendhall St', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(482, 3, 'DRA022', 'Arumugam Tex', 'Jaffna', '0774694491', '0774694491', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(483, 3, 'DRC015', 'Cool Water Company', 'Ninthavur', NULL, '0777436168', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(484, 3, 'DRA023', 'Asiri Polythene', 'Anuradhapura', NULL, '0718551997', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(485, 3, 'DRS033', 'S.J.M.Dehiwela', 'Dehiwela', NULL, '0774302330', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(486, 3, 'DRA024', 'Anura', NULL, NULL, '0773609847', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(487, 3, 'DRM021', 'Mms', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(488, 3, 'DRR014', 'Rathnayake Kalawana', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(489, 3, 'DRA025', 'Ashrof Nana', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(490, 3, 'DRN016', 'Nava Polythene', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(491, 3, 'DRN017', 'Nawa Asian', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(492, 3, 'DRV006', 'Vino Trading', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(493, 3, 'DRA026', 'A.R Trading', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(494, 3, 'DRN018', 'New Sonic', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(495, 3, 'DRA027', 'Aeromax Traders', '182/1,Bandaranayake Mw,Col-12', NULL, '0777894820', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(496, 3, 'DRW007', 'Weerasingha Grocery', NULL, '0770807740', '0770807740', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:09:54', '2024-09-18 17:09:54', NULL, 0, '001', NULL),
(646, 3, 'DRR015', 'Rizans-saithamaruthu', 'Sainthamaruthu', NULL, '0757226885', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(647, 3, 'DRM023', 'Mod Centre', 'Batticaloa', '0758205771', '0758205771', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(648, 3, 'DRN019', 'New Yoga Polythene', NULL, '0727043035', '0727043035', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(649, 3, 'DRP009', 'Paradise Enterpraise', '141/c,Bandaranayake Mw, Col-12', NULL, '0777878124', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(650, 3, 'DRE004', 'E-silk', NULL, NULL, '0741219577', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(651, 3, 'DRA028', 'Al-mathina Murshid', 'Kalutara', NULL, '0778289797', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(652, 3, 'DRS034', 'Saselro-horana', 'Horana', NULL, '0761786063', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(653, 3, 'DRM022', 'Munas', 'Clearing Agent', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(654, 3, 'DRT017', 'Try Lanka', NULL, NULL, '0777511411', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(655, 3, 'DR5141', 'Safeek Shoes Place', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(656, 3, 'DRM024', 'Mejestic-kuruviita', 'Kuruvitta', NULL, '0777062862', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(657, 3, 'DRP010', 'Purasantha-ganemulla', 'Ganemulla', NULL, '0773404684', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(658, 3, 'DRS035', 'Samson Bikes', NULL, '0772155662', '0772155662', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(659, 3, 'DRW008', 'W.G.Matara', 'Matara', NULL, '0712474500', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(660, 3, 'DRA029', 'Arul Kumaran Agency', 'Maskeliya', NULL, '0777977772', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(661, 3, 'DRS036', 'Sesatha-hingurkgoda', 'Hingurakgoda', NULL, '0718391873', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(662, 3, 'DRL006', 'Lustre Engineering Power', NULL, '0773400929', '0112471788', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(663, 3, 'DRD013', 'Devon Vehicle Service', 'Patana', NULL, '0776740166', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(664, 3, 'DRN020', 'New Fancy Palace', 'Kurunagala', NULL, '0773466104', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(665, 3, 'DRJ010', 'J.K.Trading Company', NULL, NULL, '0112421259', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(666, 3, 'DRA030', 'Ads', 'Kurunagala', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(667, 3, 'DRB009', 'Bawas Kurunagala', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(668, 3, 'DRG011', 'Gsi', 'Attampitiya', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(669, 3, 'DRK011', 'Km Godakawala', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(670, 3, 'DRM025', 'Mosco', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(671, 3, 'DRM026', 'Murugans', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(672, 3, 'DRM027', 'Munafer', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(673, 3, 'DRR016', 'Rasan Kodikamam', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(674, 3, 'DRR017', 'Rohana Book Shop', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(675, 3, 'DRS037', 'Sakthi Tradeers', 'Wolfendhal St', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(676, 3, 'DRA031', 'Amc Warakapola', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(677, 3, 'DRJ011', 'Jeya Lanka / Kandy', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(678, 3, 'DRK012', 'Karan Tex-thirunelvelly', 'Thirunelvelly', NULL, '0774196946', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(679, 3, 'DRS038', 'Silver Star Trading', NULL, NULL, NULL, NULL, 1, NULL, NULL, '100875195-7000', 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(680, 3, 'DRE005', 'Epw-balangoda', 'Balangoda', '0772227056', '0772227056', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(681, 3, 'DRW009', 'W.S.Giriulla', 'Giriulla', NULL, '0778988575', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(682, 3, 'DRS039', 'Str', NULL, NULL, '0775352344', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(683, 3, 'DRA032', 'Amila Enterprises-welimada', 'Welimada', NULL, '0779530288', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(684, 3, 'DRS040', 'S.R.Book Shop', 'Kaleliya', '0775042095', '0775042095', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(685, 3, 'DRG012', 'Gunasekara& Company', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(686, 3, 'DRF004', 'Fumi Imputana', 'Imputana', NULL, '0714695541', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(687, 3, 'DRM028', 'Moratuwa Rexin-moratuwa', 'Moratuwa', NULL, '0770487776', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL);
INSERT INTO `contact_ledgers` (`id`, `ledger_type`, `account_no`, `account_name`, `address`, `contact`, `phone`, `message`, `status`, `remark`, `customer_type`, `vat_no`, `credit_limit`, `created_at`, `updated_at`, `svat_no`, `credit_days`, `rep_no`, `deleted_at`) VALUES
(688, 3, 'DRS041', 'Slem Baby-homagama', 'Homagama', '0712961783', '0712961783', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(689, 3, 'DRS042', 'Sham-col 12', 'Colombo-12', NULL, '0773458734', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(690, 3, 'DRL007', 'Lalan Rubber (Pvt) Ltd', '95b, Zone A, Export Processing, Zone, Buyagama, Malwana', NULL, NULL, NULL, 1, NULL, 1, '114048771-7000', 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', '000282', 0, '001', NULL),
(691, 3, 'DRA033', 'Anang Manag-homagama', 'Homagama', NULL, '0774704230', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(692, 3, 'DRR018', 'Rizwan Mohammadiya Hotel', 'Wellawaya', NULL, '0724901857', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(693, 3, 'DRV007', 'Vnt Point Petro', 'Jaffna', '0773604007', '0773604007', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(694, 3, 'DRK013', 'Krown Steel', NULL, '0759590591', '0112323712', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(695, 3, 'DRT018', 'Thahirs(Pvt)Ltd.', 'No-05,Quarry Road,Colombo-12', NULL, '2424999/2421076', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(696, 3, 'DRS043', 'Sun Bird', 'Sun Bird Suppersola, Hot Water System', 'ISHARA', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(697, 3, 'DRP011', 'People\'s Suppliers', 'Colombo-12', '0112472094', '0112472094', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(698, 3, 'DRG013', 'Galle Districk Functional Corp.Socity', NULL, NULL, '076720750', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(699, 3, 'DRH011', 'Hansa Ranaweera', NULL, NULL, '077823878', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(700, 3, 'DRG014', 'Ganny Fashion-dharma', NULL, 'DHARMA', '0775201642', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(701, 3, 'DRI004', 'Irfan', NULL, '0777802582', '0777802582', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(702, 3, 'DRS044', 'S.R.Kepitipola', 'Kepitipola', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(703, 3, 'DRA034', 'Aswar', NULL, '0771554435', '0771554435', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(704, 3, 'DRT019', 'The Baby Shop-kaththankudy', 'Kaththankudy', '0778191491', '0778191491', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(705, 3, 'DRG015', 'G.S.C-hakmana', 'Hakmana', '0714876533', '0714876533', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(706, 3, 'DRL008', 'Layley Paint', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(707, 3, 'DRS045', 'Shine Curtain-jaffna', 'Jaffna', '0776787788', '0776787788', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(708, 3, 'DRF005', 'Fanura', NULL, '0772896916', '0772896916', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(709, 3, 'DRJ012', 'Jinasiri Brothers-balangoda', 'Balangoda', NULL, '0701704170', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(710, 3, 'DRN021', 'N.S.Nugegoda', NULL, '0755695891', '0755695891', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(711, 3, 'DRZ001', 'Zahirs-sainthamaruthu', 'Sainthamaruthu', NULL, '0762880064', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(712, 3, 'DRU006', 'Uppalavana', NULL, '0741891110', '0741891110', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(713, 3, 'DRP012', 'P.C.Kegalle', 'Kegalle', NULL, '0777408041', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(714, 3, 'DRS046', 'Suthas Tex', 'Kalavanchchikudy', NULL, '0774383529', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(715, 3, 'DRR019', 'Ramesh Flower Centre', 'Muneshwaram', NULL, '0779531432', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(716, 3, 'DRG016', 'Global Kandy', 'Kandy', NULL, '0772122217', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(717, 3, 'DRQ001', 'Queen\'s-weligama', 'Weligama', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(718, 3, 'DRA035', 'Aroos Hardware', 'Kaththankudy', NULL, '0775809441', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(719, 3, 'DRV008', 'Victoria Kandy', 'Kandy', NULL, '0769185855', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(720, 3, 'DRC016', 'Citizen Leather', '1sh Cross Street, Col-11', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(721, 3, 'DRN022', 'Nandavanam Vvt-jaffna', 'Jaffna', NULL, '0754985394', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(722, 3, 'DRH012', 'H.S.Ragala', 'Ragala', '0775525615', '0775525615', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(723, 3, 'DRM029', 'Mangala Stores-aanamaduwa', 'Aanamaduwa', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(724, 3, 'DRS047', 'Siva-old Staff', 'Old Staff', '0773453104', '0773453104', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(725, 3, 'DRH013', 'Hanifa Stores-gelioya', 'Gelioya', '0773143570', '0773143570', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(726, 3, 'DRA036', 'A.D.C-walasmulla', 'Walasmulla', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(727, 3, 'DRN023', 'New Gift House-bandaragama', 'Bandaragama', NULL, '0777838407', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(728, 3, 'DRS048', 'Subasingha Bandaragama', 'Bandaragama', '0711481230', '0711481230', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(729, 3, 'DRD014', 'Damro Holding Pvt Ltd', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(730, 3, 'DRM030', 'Maruthy Enterprises', 'Old Moor Street', '0765440063', '0765440063', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(731, 3, 'DRH014', 'Harshini', NULL, '0772820185', '0772820185', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(732, 3, 'DRD015', 'Delta Metalics', 'No-401,Sri Sangaraja Mw, Colombo-10', '2337369', '2434525', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(733, 3, 'DRS049', 'S.A.Bhai-jaffna', 'Jaffna', '0771918699', '0771918699', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(734, 3, 'DRY004', 'Yf Enterprises', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(735, 3, 'DRT020', 'Tile Club', NULL, NULL, '0775220160', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(736, 3, 'DRH015', 'House Of Curtain', 'Main Street', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(737, 3, 'DRN024', 'Nuwara Kade-akurana', 'Akurana', '0777989866', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(738, 3, 'DRR020', 'R.S.W.Wennappuwa', 'Wennapuwa', NULL, '0776304590', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(739, 3, 'DRM031', 'Marline', NULL, '0714375708', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(740, 3, 'DRL009', 'Lucky Tech', '42/8,Rosemeed Place,Col-07', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(741, 3, 'DRW010', 'Western Paper Industries (Pvt) Ltd', NULL, NULL, NULL, NULL, 1, NULL, 1, '114276685-7000', 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', '000428', 0, '001', NULL),
(742, 3, 'DRA037', 'Adela Trading Company', '410,Sri Sangaraja Mw,Col-12', '2386940', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(743, 3, 'DRH016', 'Hassan Tex-ninthavur', 'Ninthavur', '0779359363', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(744, 3, 'DRV009', 'Viswam\'s-badulla', 'Badulla', '0777912034', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(745, 3, 'DRT021', 'Trinity Multi Traders', NULL, '0773503318', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(746, 3, 'DRS050', 'Sun Stationary', NULL, '0777918989', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(747, 3, 'DRL010', 'Luxmana Fancy-jaffna', 'Jaffna', '0777403412', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(748, 3, 'DRM032', 'My Market-galigamuwa', 'Galigamuwa', '0706455454', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(749, 3, 'DRU007', 'Upul', NULL, '0788666657', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(750, 3, 'DRK014', 'Kusala', NULL, '0777722306', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(751, 3, 'DRK015', 'Kannan Enterprises', NULL, '0771555596', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(752, 3, 'DRP013', 'P.K.Panadura', 'Panadura', '0775516591', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(753, 3, 'DRI005', 'Indra Traders', NULL, '0773588731', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(754, 3, 'DRN025', 'New Maradana Traders', NULL, NULL, '0754438414', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(755, 3, 'DRH017', 'Home Centre-nawalapitiya', 'Nawalapitiya', '0777218706', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(756, 3, 'DRW011', 'Wijitha Bag Centre-weligama', 'Weligama', '0775965808', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(757, 3, 'DRJ013', 'J.B.S.Kalmunai', 'Kalmunai', '0778078838', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(758, 3, 'DRG017', 'Giri Style', NULL, '0773435896', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(759, 3, 'DRS051', 'Sonic Steel Industries', '34,Abdul Jabbar Mawatha, Col-12.', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(760, 3, 'DRA038', 'A.T.C-kahawatha', 'Kahawatha', '0725803435', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(761, 3, 'DRT022', 'T.N.T', NULL, '0773712778', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(762, 3, 'DRM033', 'M.T.C.Ginigastane', 'Ginigasthana', '0777247103', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(763, 3, 'DRH018', 'Hassan Hardware-warakapola', 'Warakapola', NULL, '0774223447', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(764, 3, 'DRE006', 'Eastern Trading Company-oldmoor Street', 'Oldmoor Street', NULL, NULL, NULL, 1, NULL, NULL, '409007767-7000', 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(765, 3, 'DRA039', 'A.T.M-jaffna', 'Jaffna', NULL, '0772308214', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(766, 3, 'DRS052', 'Shazeens-putthalam', 'Putthalam', '0710421675', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(767, 3, 'DRD016', 'Department Of Wild Life', NULL, '0716637606', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(768, 3, 'DRW012', 'Willings Traders', '53/2/1,Quarry Road, Col-12', NULL, NULL, NULL, 1, NULL, NULL, '102166426-7000', 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(769, 3, 'DRP014', 'Power Steels', '314,Oldmoor Street', '0112436718', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(770, 3, 'DRU008', 'U.P.Nittambuwa', 'Nittambuwa', '0772319307', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(771, 3, 'DRS053', 'Sarasaviya-kiriyalla', 'Kiriyalla', '0770880460', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(772, 3, 'DRJ014', 'J.S.Bandurangoda', NULL, NULL, '0777290581', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(773, 3, 'DRY005', 'Yateem Trading Co', NULL, '0717668888', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(774, 3, 'DRN026', 'Nawodaya Food City', 'Kadurupokuna Road, Thangallle', '0706920692', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(775, 3, 'DRV010', 'Vaagithas-muthur', 'Muthur', '0777424777', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(776, 3, 'DRB010', 'Baby Corner-deniyaya', 'Deniyaya', '0772360737', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(777, 3, 'DRS054', 'Sanuka Technologies', NULL, '0773773399', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(778, 3, 'DRJ015', 'Jayamohan-galaha', 'Galaha', NULL, '0779170194', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(779, 3, 'DRM034', 'Maabage Mihiri-', 'Mihiri', '0714870464', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(780, 3, 'DRD017', 'Dd Athukoralla-kitchen', NULL, NULL, NULL, NULL, 1, NULL, 1, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(781, 3, 'DRK016', 'K.G.Group Of Company', NULL, NULL, '0775167821', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(782, 3, 'DRD018', 'D.R.Industries(Pvt)Ltd.', '361,Kandy Road,Nittambuwa', NULL, NULL, NULL, 1, NULL, NULL, '114214140-7000', 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(783, 3, 'DRY006', 'Yashi Holding', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(784, 3, 'DRJ016', 'Jazeema', 'Kalutara', NULL, '0772382605', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(785, 3, 'DRD019', 'Dharshika', 'Prince Street', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(786, 3, 'DRN027', 'Naveen', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(787, 3, 'DRW013', 'W.T.Trading', 'Henegama', NULL, '0728308648', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(788, 3, 'DRH019', 'H.T.Safety', NULL, '0776578372', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(789, 3, 'DRT023', 'Thushara', NULL, '0714012339', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(790, 3, 'DRA040', 'A.F.R.Monaragala', NULL, '0772382099', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(791, 3, 'DRM035', 'Modern Lanka-kinniya', 'Kinniya', '0775959608', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(792, 3, 'DRT024', 'The Commercial Trading Company', NULL, '0712375855', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(793, 3, 'DRA041', 'Anjuman E.Saifi(Srilanka)Trust', '41,Glen Aber Place, Col-04', '0774622736', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(794, 3, 'DRR021', 'Rathna Hardware-deiyandara', 'Deiyandara', '0712532810', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:17:08', '2024-09-18 17:17:08', NULL, 0, '001', NULL),
(795, 3, 'DRN028', 'N.H.Badulla', 'Badulla', '0773453458', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(796, 3, 'DRS055', 'Sampakara Mal Saalawa', 'Galle', '0778269016', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(797, 3, 'DRL011', 'Luxury Email', '117a,Pinthaliya Junction, Willmbula Honegama', NULL, '076377509', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(798, 3, 'DRT025', 'Tanuja Enterprise-bentale', 'Bentale', '0770214143', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(799, 3, 'DRK017', 'K.V', NULL, NULL, '0112424378', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(800, 3, 'DRS056', 'Sammankodu Temple', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(801, 3, 'DRL012', 'Luxmy Covid Management Commitee', '59,W.A.Silva Mawatha,Colombo-0', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(802, 3, 'DRC017', 'Colombo Commoditoes', 'Welisara', '0777738195', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(803, 3, 'DRQ002', 'Queens Traders', 'Selvakumar', '0777307715', '0112421382', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(804, 3, 'DRP015', 'Pht-horana', 'Horana', '0777815564', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(805, 3, 'DRM036', 'Mpcs-homagama', 'Homagama', '0779634140', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(806, 3, 'DRL013', 'Lanka Agro Processing', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(807, 3, 'DRT026', 'Tissa Furniture-meepitiya', 'Meepitiya', '0772526851', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(808, 3, 'DRM037', 'Machine Mart', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(809, 3, 'DRS057', 'Shanmugam(Old Staff)', NULL, '0770041044', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(810, 3, 'DRA042', 'Asean Industrial Tradeways', '307,Old Moor St, Col-12', NULL, '0777943927', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(811, 3, 'DRI006', 'Imran', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(812, 3, 'DRS058', 'St.Anthony\'s Hardware', NULL, '0112426125', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(813, 3, 'DRS059', 'Sasikumar', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(814, 3, 'DRV011', 'Vgs-hehaliyagoda', NULL, '0768202417', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(815, 3, 'DRG018', 'Geetha Stores', 'Anuradhapura', '0714221282', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(816, 3, 'DRK018', 'K.P.Priyantha', 'Putthalam', '0701636858', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(817, 3, 'DRB011', 'Bala', NULL, '0743202324', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(818, 3, 'DRU009', 'Ultra Best Manegement', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(819, 3, 'DRK019', 'Kesbewa', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(820, 3, 'DRR022', 'Rathnasiri', NULL, '0776948182', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(821, 3, 'DRV012', 'Vinoth', NULL, '0775988695', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(822, 3, 'DRR023', 'Ravik Lanka', NULL, '0703701801', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(823, 3, 'DRS060', 'Spencers', NULL, '0774146763', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(824, 3, 'DRL014', 'Limaro', NULL, '0773062155', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(825, 3, 'DRJ017', 'Jeeivans', '99/n,3rd Cross Street, Col-11', NULL, '0777777256', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(826, 3, 'DRD020', 'Dubhai Furniture', NULL, '0777359794', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(827, 3, 'DRA043', 'Ajngaran -jaffna', 'Jaffna', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(828, 3, 'DRJ018', 'Jayees', 'China Street', '0757333855', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(829, 3, 'DRS061', 'Standard Holding', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(830, 3, 'DRV013', 'Vasantha Deivondara', 'Deivondara', '0719805292', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(831, 3, 'DRM038', 'Multy Carpet-kaththankudy', 'Kaththankudy', '0779909900', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(832, 3, 'DRS062', 'S.B.C.Kottaramulla', 'Kottaramulla', '0775549933', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(833, 3, 'DRN029', 'Niroshan Trading', NULL, '0777382095', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(834, 3, 'DRP016', 'Poly Chemics', NULL, '07721108374', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(835, 3, 'DRJ019', 'Jingles-galle', 'Galle', '0777587442', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(836, 3, 'DRM039', 'M.H.Rakkuwana', 'Rakkuwana', '0768886592', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(837, 3, 'DRT027', 'Textra', '0777372391', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(838, 3, 'DRG019', 'Gnanam Imports', NULL, '0779873483', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(839, 3, 'DRV014', 'Vasantha-ambalanthota', 'Ambalanthota', '0777833017', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(840, 3, 'DRM040', 'Mubarak-samanthurai', 'Samanthurai', NULL, '0777489843', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(841, 3, 'DRL015', 'Lucky Enterprises', NULL, '0772975330', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(842, 3, 'DRV015', 'Vasantha', NULL, '0777369992', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(843, 3, 'DRS063', 'Sarasavi-beliyatha', 'Beliyatha', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(844, 3, 'DRV016', 'Verde Lanka', NULL, '0706115513', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(845, 3, 'DRP017', 'Priyadharshanan', NULL, '0772586022', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(846, 3, 'DRC018', 'Chamodi Kamburupitiya', 'Kamburupitiya', '0775698399', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(847, 3, 'DRP018', 'P.S.Payagala', 'Payagala', '0774938265', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(848, 3, 'DRG020', 'Good Luck Leather-mathale', 'Mathale', '0773759276', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(849, 3, 'DRF006', 'Family Mart-balangoda', 'Balangoda', '0776745665', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(850, 3, 'DRM041', 'Multy Chioce-mawanella', 'Mawanella', '0777191220', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(851, 3, 'DRS064', 'Slab Deen -pelmadulla', 'Pelmadulla', '0758884047', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(852, 3, 'DRS065', 'Safi', NULL, NULL, '0763648088', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(853, 3, 'DRA044', 'A-1 Moratuwa', 'Moratuwa', '0771320011', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(854, 3, 'DRT028', 'Tangee Company', NULL, '0776205013', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(855, 3, 'DRH020', 'Hatheejas Fancy-kalmunai', 'Kalmunai', '0776060441', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(856, 3, 'DRS066', 'St.Benedict Church', NULL, '0777870759', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(857, 3, 'DRM042', 'Mahanuwara Hardware', 'Kataheskeliya', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(858, 3, 'DRI007', 'I.T Rexin Prince Street', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(859, 3, 'DRU010', 'Umasathan.K', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(860, 3, 'DRZ002', 'Zest Lanka', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(861, 3, 'DRS067', 'Saravanas Passara', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(862, 3, 'DRU011', 'Ulimate Hardware', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(863, 3, 'DRP019', 'Priyantha', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(864, 3, 'DRS068', 'Samon', NULL, '075-6677372', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(865, 3, 'DRR024', 'Rikkan', NULL, '071-6445900', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(866, 3, 'DRR025', 'Rathna Deiyandara', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(867, 3, 'DRY007', 'Ytc Jaffna', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(868, 3, 'DRA045', 'Arumugam&co', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(869, 3, 'DRA046', 'Akshaya Curtain', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(870, 3, 'DRM043', 'Mpc Ginigasthana', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(871, 3, 'DRD021', 'Deivakumar', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(872, 3, 'DRR026', 'Reegan Hardware Mannar', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(873, 3, 'DRR027', 'Ramesh Flower Center', 'Kurunagala Road, Muneshwaram', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(874, 3, 'DRO002', 'Oxford', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(875, 3, 'DRJ020', 'J.B.S Saithamaruthu', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(876, 3, 'DRD022', 'Dharshan', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(877, 3, 'DRP020', 'Polytec Marketing Pvt Ltd', '63,Buthgamuwa Road Rajagiriya', NULL, NULL, NULL, 1, NULL, NULL, '114255661-7000', 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(878, 3, 'DRL016', 'Lucky Plaza New Town', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(879, 3, 'DRN030', 'N.S Enterprises', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(880, 3, 'DRS069', 'Sister', NULL, NULL, '071-3901460', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(881, 3, 'DRA047', 'Asanka', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(882, 3, 'DRT029', 'Tharinthi Construction', NULL, NULL, '077-7785306', NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(883, 3, 'DRA048', 'Amori', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(884, 3, 'DRD023', 'Diffence School', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(885, 3, 'DRS070', 'Selvaraj Kalpana', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(886, 3, 'DRA049', 'Al-mathira', 'Kaluthura', NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(887, 3, 'DRA050', 'Aygaran Tex Jaffna', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(888, 3, 'DRR028', 'R.S Matala', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(889, 3, 'DRA051', 'Ahalya A/c Package', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(890, 3, 'DRM044', 'Micro Trading Company', 'Meliban Steet', '077-3432439', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(891, 3, 'DRO003', 'Oxfor Global', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-09-18 17:20:28', '2024-09-18 17:20:28', NULL, 0, '001', NULL),
(892, 3, 'CRN001', 'Nmw Packages Pvt Ltd', '', NULL, NULL, NULL, 1, NULL, NULL, '174898430-7000', 0.00, NULL, NULL, NULL, NULL, NULL, NULL),
(893, 3, 'CRS001', 'Sdd Polymer Pvt Ltd', '', NULL, NULL, NULL, 1, NULL, NULL, '114461237-7000', 0.00, NULL, NULL, NULL, NULL, NULL, NULL),
(894, 3, 'CRS002', 'Sun Plastic', '120/2, Ambakote, Kengalla.', NULL, NULL, NULL, 1, NULL, NULL, '', 0.00, NULL, NULL, NULL, NULL, NULL, NULL),
(895, 3, 'CRM001', 'Michelaniouse', '', NULL, NULL, NULL, 1, NULL, NULL, '', 0.00, NULL, NULL, NULL, NULL, NULL, NULL),
(896, 3, 'CRA001', 'Akhtari Trades (Pvt) Ltd', '', NULL, NULL, NULL, 1, NULL, NULL, '100875195-7000', 0.00, NULL, NULL, NULL, NULL, NULL, NULL),
(897, 3, 'CRH001', 'Hi Tech Industrial Automations', '', NULL, NULL, NULL, 1, NULL, NULL, '100875195-7000', 0.00, NULL, NULL, NULL, NULL, NULL, NULL),
(898, 3, 'CRIOU', 'Iou', '', NULL, NULL, NULL, 1, NULL, NULL, '', 0.00, NULL, NULL, NULL, NULL, NULL, NULL),
(899, 3, 'CRC001', 'Ceylon Polymer(Pvt)Ltd', '', NULL, NULL, NULL, 1, NULL, NULL, '114248363-7000', 0.00, NULL, NULL, NULL, NULL, NULL, NULL),
(900, 3, 'CRS003', 'Sakthi Traders', '', NULL, NULL, NULL, 1, NULL, NULL, '409325521-7000', 0.00, NULL, NULL, NULL, NULL, NULL, NULL),
(901, 3, 'CRD001', 'Dss Polysacks Pvt Ltd', '', NULL, NULL, NULL, 1, NULL, NULL, '114160750-7000', 0.00, NULL, NULL, NULL, NULL, NULL, NULL),
(902, 3, 'CRW001', 'Wijayndran', '', NULL, NULL, NULL, 1, NULL, NULL, '', 0.00, NULL, NULL, NULL, NULL, NULL, NULL),
(903, 3, 'CRT001', 'Thushan Packaging', '', NULL, NULL, NULL, 1, NULL, NULL, '', 0.00, NULL, NULL, NULL, NULL, NULL, NULL),
(904, 3, 'CRD002', 'Delta Metalics', '', NULL, NULL, NULL, 1, NULL, NULL, '', 0.00, NULL, NULL, NULL, NULL, NULL, NULL),
(905, 3, 'CRD003', 'Dynamic Frieght Systems', '', NULL, NULL, NULL, 1, NULL, NULL, '', 0.00, NULL, NULL, NULL, NULL, NULL, NULL),
(906, 3, 'CRL001', 'Linyi International Trade Co', 'China', NULL, NULL, NULL, 1, NULL, NULL, '', 0.00, NULL, NULL, NULL, NULL, NULL, NULL),
(907, 3, 'CRP001', 'Pvc Converters Pvt Ltd', 'India', NULL, NULL, NULL, 1, NULL, NULL, '', 0.00, NULL, NULL, NULL, NULL, NULL, NULL),
(908, 3, 'CRC002', 'Cargo Containers Pvt Ltd', 'India', NULL, NULL, NULL, 1, NULL, NULL, '', 0.00, NULL, NULL, NULL, NULL, NULL, NULL),
(909, 3, 'CRB001', 'Basheer', '', NULL, NULL, NULL, 1, NULL, NULL, '001', 0.00, NULL, NULL, NULL, NULL, NULL, NULL),
(910, 3, 'CRN002', 'Nizran', '', NULL, NULL, NULL, 1, NULL, NULL, '', 0.00, NULL, NULL, NULL, NULL, NULL, NULL),
(911, 3, 'CRU001', 'Umashankery', '', NULL, NULL, NULL, 1, NULL, NULL, '001', 0.00, NULL, NULL, NULL, NULL, NULL, NULL),
(912, 3, '0515', 'Darshan', '--', '0776363735', '0776363735', NULL, 1, NULL, NULL, NULL, 0.00, '2024-10-06 22:59:48', '2024-10-06 22:59:48', NULL, NULL, NULL, NULL),
(913, 3, '0516', 'P.T.C', NULL, '----', NULL, NULL, 1, NULL, NULL, NULL, 0.00, '2024-10-06 23:54:20', '2024-10-06 23:54:20', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `credit_cards`
--

CREATE TABLE `credit_cards` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(50) DEFAULT NULL,
  `name` varchar(200) DEFAULT NULL,
  `commission` decimal(20,2) NOT NULL DEFAULT 0.00,
  `account` varchar(255) DEFAULT NULL,
  `rec` varchar(10) NOT NULL DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `credit_types`
--

CREATE TABLE `credit_types` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(191) DEFAULT NULL,
  `name` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `currencies`
--

CREATE TABLE `currencies` (
  `id` int(10) UNSIGNED NOT NULL,
  `country` varchar(100) NOT NULL,
  `currency` varchar(100) NOT NULL,
  `code` varchar(25) NOT NULL,
  `symbol` varchar(25) NOT NULL,
  `thousand_separator` varchar(10) NOT NULL,
  `decimal_separator` varchar(10) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `currencies`
--

INSERT INTO `currencies` (`id`, `country`, `currency`, `code`, `symbol`, `thousand_separator`, `decimal_separator`, `created_at`, `updated_at`) VALUES
(1, 'Albania', 'Leke', 'ALL', 'Lek', ',', '.', NULL, NULL),
(2, 'America', 'Dollars', 'USD', '$', ',', '.', NULL, NULL),
(3, 'Afghanistan', 'Afghanis', 'AF', '؋', ',', '.', NULL, NULL),
(4, 'Argentina', 'Pesos', 'ARS', '$', ',', '.', NULL, NULL),
(5, 'Aruba', 'Guilders', 'AWG', 'ƒ', ',', '.', NULL, NULL),
(6, 'Australia', 'Dollars', 'AUD', '$', ',', '.', NULL, NULL),
(7, 'Azerbaijan', 'New Manats', 'AZ', 'ман', ',', '.', NULL, NULL),
(8, 'Bahamas', 'Dollars', 'BSD', '$', ',', '.', NULL, NULL),
(9, 'Barbados', 'Dollars', 'BBD', '$', ',', '.', NULL, NULL),
(10, 'Belarus', 'Rubles', 'BYR', 'p.', ',', '.', NULL, NULL),
(11, 'Belgium', 'Euro', 'EUR', '€', ',', '.', NULL, NULL),
(12, 'Beliz', 'Dollars', 'BZD', 'BZ$', ',', '.', NULL, NULL),
(13, 'Bermuda', 'Dollars', 'BMD', '$', ',', '.', NULL, NULL),
(14, 'Bolivia', 'Bolivianos', 'BOB', '$b', ',', '.', NULL, NULL),
(15, 'Bosnia and Herzegovina', 'Convertible Marka', 'BAM', 'KM', ',', '.', NULL, NULL),
(16, 'Botswana', 'Pula\'s', 'BWP', 'P', ',', '.', NULL, NULL),
(17, 'Bulgaria', 'Leva', 'BG', 'лв', ',', '.', NULL, NULL),
(18, 'Brazil', 'Reais', 'BRL', 'R$', ',', '.', NULL, NULL),
(19, 'Britain [United Kingdom]', 'Pounds', 'GBP', '£', ',', '.', NULL, NULL),
(20, 'Brunei Darussalam', 'Dollars', 'BND', '$', ',', '.', NULL, NULL),
(21, 'Cambodia', 'Riels', 'KHR', '៛', ',', '.', NULL, NULL),
(22, 'Canada', 'Dollars', 'CAD', '$', ',', '.', NULL, NULL),
(23, 'Cayman Islands', 'Dollars', 'KYD', '$', ',', '.', NULL, NULL),
(24, 'Chile', 'Pesos', 'CLP', '$', ',', '.', NULL, NULL),
(25, 'China', 'Yuan Renminbi', 'CNY', '¥', ',', '.', NULL, NULL),
(26, 'Colombia', 'Pesos', 'COP', '$', ',', '.', NULL, NULL),
(27, 'Costa Rica', 'Colón', 'CRC', '₡', ',', '.', NULL, NULL),
(28, 'Croatia', 'Kuna', 'HRK', 'kn', ',', '.', NULL, NULL),
(29, 'Cuba', 'Pesos', 'CUP', '₱', ',', '.', NULL, NULL),
(30, 'Cyprus', 'Euro', 'EUR', '€', '.', ',', NULL, NULL),
(31, 'Czech Republic', 'Koruny', 'CZK', 'Kč', ',', '.', NULL, NULL),
(32, 'Denmark', 'Kroner', 'DKK', 'kr', ',', '.', NULL, NULL),
(33, 'Dominican Republic', 'Pesos', 'DOP ', 'RD$', ',', '.', NULL, NULL),
(34, 'East Caribbean', 'Dollars', 'XCD', '$', ',', '.', NULL, NULL),
(35, 'Egypt', 'Pounds', 'EGP', '£', ',', '.', NULL, NULL),
(36, 'El Salvador', 'Colones', 'SVC', '$', ',', '.', NULL, NULL),
(37, 'England [United Kingdom]', 'Pounds', 'GBP', '£', ',', '.', NULL, NULL),
(38, 'Euro', 'Euro', 'EUR', '€', '.', ',', NULL, NULL),
(39, 'Falkland Islands', 'Pounds', 'FKP', '£', ',', '.', NULL, NULL),
(40, 'Fiji', 'Dollars', 'FJD', '$', ',', '.', NULL, NULL),
(41, 'France', 'Euro', 'EUR', '€', '.', ',', NULL, NULL),
(42, 'Ghana', 'Cedis', 'GHC', '¢', ',', '.', NULL, NULL),
(43, 'Gibraltar', 'Pounds', 'GIP', '£', ',', '.', NULL, NULL),
(44, 'Greece', 'Euro', 'EUR', '€', '.', ',', NULL, NULL),
(45, 'Guatemala', 'Quetzales', 'GTQ', 'Q', ',', '.', NULL, NULL),
(46, 'Guernsey', 'Pounds', 'GGP', '£', ',', '.', NULL, NULL),
(47, 'Guyana', 'Dollars', 'GYD', '$', ',', '.', NULL, NULL),
(48, 'Holland [Netherlands]', 'Euro', 'EUR', '€', '.', ',', NULL, NULL),
(49, 'Honduras', 'Lempiras', 'HNL', 'L', ',', '.', NULL, NULL),
(50, 'Hong Kong', 'Dollars', 'HKD', '$', ',', '.', NULL, NULL),
(51, 'Hungary', 'Forint', 'HUF', 'Ft', ',', '.', NULL, NULL),
(52, 'Iceland', 'Kronur', 'ISK', 'kr', ',', '.', NULL, NULL),
(53, 'India', 'Rupees', 'INR', '₹', ',', '.', NULL, NULL),
(54, 'Indonesia', 'Rupiahs', 'IDR', 'Rp', ',', '.', NULL, NULL),
(55, 'Iran', 'Rials', 'IRR', '﷼', ',', '.', NULL, NULL),
(56, 'Ireland', 'Euro', 'EUR', '€', '.', ',', NULL, NULL),
(57, 'Isle of Man', 'Pounds', 'IMP', '£', ',', '.', NULL, NULL),
(58, 'Israel', 'New Shekels', 'ILS', '₪', ',', '.', NULL, NULL),
(59, 'Italy', 'Euro', 'EUR', '€', '.', ',', NULL, NULL),
(60, 'Jamaica', 'Dollars', 'JMD', 'J$', ',', '.', NULL, NULL),
(61, 'Japan', 'Yen', 'JPY', '¥', ',', '.', NULL, NULL),
(62, 'Jersey', 'Pounds', 'JEP', '£', ',', '.', NULL, NULL),
(63, 'Kazakhstan', 'Tenge', 'KZT', 'лв', ',', '.', NULL, NULL),
(64, 'Korea [North]', 'Won', 'KPW', '₩', ',', '.', NULL, NULL),
(65, 'Korea [South]', 'Won', 'KRW', '₩', ',', '.', NULL, NULL),
(66, 'Kyrgyzstan', 'Soms', 'KGS', 'лв', ',', '.', NULL, NULL),
(67, 'Laos', 'Kips', 'LAK', '₭', ',', '.', NULL, NULL),
(68, 'Latvia', 'Lati', 'LVL', 'Ls', ',', '.', NULL, NULL),
(69, 'Lebanon', 'Pounds', 'LBP', '£', ',', '.', NULL, NULL),
(70, 'Liberia', 'Dollars', 'LRD', '$', ',', '.', NULL, NULL),
(71, 'Liechtenstein', 'Switzerland Francs', 'CHF', 'CHF', ',', '.', NULL, NULL),
(72, 'Lithuania', 'Litai', 'LTL', 'Lt', ',', '.', NULL, NULL),
(73, 'Luxembourg', 'Euro', 'EUR', '€', '.', ',', NULL, NULL),
(74, 'Macedonia', 'Denars', 'MKD', 'ден', ',', '.', NULL, NULL),
(75, 'Malaysia', 'Ringgits', 'MYR', 'RM', ',', '.', NULL, NULL),
(76, 'Malta', 'Euro', 'EUR', '€', '.', ',', NULL, NULL),
(77, 'Mauritius', 'Rupees', 'MUR', '₨', ',', '.', NULL, NULL),
(78, 'Mexico', 'Pesos', 'MX', '$', ',', '.', NULL, NULL),
(79, 'Mongolia', 'Tugriks', 'MNT', '₮', ',', '.', NULL, NULL),
(80, 'Mozambique', 'Meticais', 'MZ', 'MT', ',', '.', NULL, NULL),
(81, 'Namibia', 'Dollars', 'NAD', '$', ',', '.', NULL, NULL),
(82, 'Nepal', 'Rupees', 'NPR', '₨', ',', '.', NULL, NULL),
(83, 'Netherlands Antilles', 'Guilders', 'ANG', 'ƒ', ',', '.', NULL, NULL),
(84, 'Netherlands', 'Euro', 'EUR', '€', '.', ',', NULL, NULL),
(85, 'New Zealand', 'Dollars', 'NZD', '$', ',', '.', NULL, NULL),
(86, 'Nicaragua', 'Cordobas', 'NIO', 'C$', ',', '.', NULL, NULL),
(87, 'Nigeria', 'Nairas', 'NG', '₦', ',', '.', NULL, NULL),
(88, 'North Korea', 'Won', 'KPW', '₩', ',', '.', NULL, NULL),
(89, 'Norway', 'Krone', 'NOK', 'kr', ',', '.', NULL, NULL),
(90, 'Oman', 'Rials', 'OMR', '﷼', ',', '.', NULL, NULL),
(91, 'Pakistan', 'Rupees', 'PKR', '₨', ',', '.', NULL, NULL),
(92, 'Panama', 'Balboa', 'PAB', 'B/.', ',', '.', NULL, NULL),
(93, 'Paraguay', 'Guarani', 'PYG', 'Gs', ',', '.', NULL, NULL),
(94, 'Peru', 'Nuevos Soles', 'PE', 'S/.', ',', '.', NULL, NULL),
(95, 'Philippines', 'Pesos', 'PHP', 'Php', ',', '.', NULL, NULL),
(96, 'Poland', 'Zlotych', 'PL', 'zł', ',', '.', NULL, NULL),
(97, 'Qatar', 'Rials', 'QAR', '﷼', ',', '.', NULL, NULL),
(98, 'Romania', 'New Lei', 'RO', 'lei', ',', '.', NULL, NULL),
(99, 'Russia', 'Rubles', 'RUB', 'руб', ',', '.', NULL, NULL),
(100, 'Saint Helena', 'Pounds', 'SHP', '£', ',', '.', NULL, NULL),
(101, 'Saudi Arabia', 'Riyals', 'SAR', '﷼', ',', '.', NULL, NULL),
(102, 'Serbia', 'Dinars', 'RSD', 'Дин.', ',', '.', NULL, NULL),
(103, 'Seychelles', 'Rupees', 'SCR', '₨', ',', '.', NULL, NULL),
(104, 'Singapore', 'Dollars', 'SGD', '$', ',', '.', NULL, NULL),
(105, 'Slovenia', 'Euro', 'EUR', '€', '.', ',', NULL, NULL),
(106, 'Solomon Islands', 'Dollars', 'SBD', '$', ',', '.', NULL, NULL),
(107, 'Somalia', 'Shillings', 'SOS', 'S', ',', '.', NULL, NULL),
(108, 'South Africa', 'Rand', 'ZAR', 'R', ',', '.', NULL, NULL),
(109, 'South Korea', 'Won', 'KRW', '₩', ',', '.', NULL, NULL),
(110, 'Spain', 'Euro', 'EUR', '€', '.', ',', NULL, NULL),
(111, 'Sri Lanka', 'Rupees', 'LKR', '₨', ',', '.', NULL, NULL),
(112, 'Sweden', 'Kronor', 'SEK', 'kr', ',', '.', NULL, NULL),
(113, 'Switzerland', 'Francs', 'CHF', 'CHF', ',', '.', NULL, NULL),
(114, 'Suriname', 'Dollars', 'SRD', '$', ',', '.', NULL, NULL),
(115, 'Syria', 'Pounds', 'SYP', '£', ',', '.', NULL, NULL),
(116, 'Taiwan', 'New Dollars', 'TWD', 'NT$', ',', '.', NULL, NULL),
(117, 'Thailand', 'Baht', 'THB', '฿', ',', '.', NULL, NULL),
(118, 'Trinidad and Tobago', 'Dollars', 'TTD', 'TT$', ',', '.', NULL, NULL),
(119, 'Turkey', 'Lira', 'TRY', 'TL', ',', '.', NULL, NULL),
(120, 'Turkey', 'Liras', 'TRL', '£', ',', '.', NULL, NULL),
(121, 'Tuvalu', 'Dollars', 'TVD', '$', ',', '.', NULL, NULL),
(122, 'Ukraine', 'Hryvnia', 'UAH', '₴', ',', '.', NULL, NULL),
(123, 'United Kingdom', 'Pounds', 'GBP', '£', ',', '.', NULL, NULL),
(124, 'United States of America', 'Dollars', 'USD', '$', ',', '.', NULL, NULL),
(125, 'Uruguay', 'Pesos', 'UYU', '$U', ',', '.', NULL, NULL),
(126, 'Uzbekistan', 'Sums', 'UZS', 'лв', ',', '.', NULL, NULL),
(127, 'Vatican City', 'Euro', 'EUR', '€', '.', ',', NULL, NULL),
(128, 'Venezuela', 'Bolivares Fuertes', 'VEF', 'Bs', ',', '.', NULL, NULL),
(129, 'Vietnam', 'Dong', 'VND', '₫', ',', '.', NULL, NULL),
(130, 'Yemen', 'Rials', 'YER', '﷼', ',', '.', NULL, NULL),
(131, 'Zimbabwe', 'Zimbabwe Dollars', 'ZWD', 'Z$', ',', '.', NULL, NULL),
(132, 'Iraq', 'Iraqi dinar', 'IQD', 'د.ع', ',', '.', NULL, NULL),
(133, 'Kenya', 'Kenyan shilling', 'KES', 'KSh', ',', '.', NULL, NULL),
(134, 'Bangladesh', 'Taka', 'BDT', '৳', ',', '.', NULL, NULL),
(135, 'Algerie', 'Algerian dinar', 'DZD', 'د.ج', ' ', '.', NULL, NULL),
(136, 'United Arab Emirates', 'United Arab Emirates dirham', 'AED', 'د.إ', ',', '.', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `debit_types`
--

CREATE TABLE `debit_types` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(191) DEFAULT NULL,
  `name` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `delivery_note_lines`
--

CREATE TABLE `delivery_note_lines` (
  `id` int(10) UNSIGNED NOT NULL,
  `transaction_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `sale_line` int(10) UNSIGNED NOT NULL,
  `invoice_quantity` decimal(20,2) NOT NULL DEFAULT 0.00,
  `issue_quantity` decimal(20,2) NOT NULL DEFAULT 0.00,
  `balance_quantity` decimal(20,2) NOT NULL DEFAULT 0.00,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `mobile` varchar(10) DEFAULT NULL,
  `telephone` varchar(10) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `salary` decimal(20,8) NOT NULL DEFAULT 0.00000000,
  `dob` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(191) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gages`
--

CREATE TABLE `gages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `gage` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `general_ledgers`
--

CREATE TABLE `general_ledgers` (
  `id` int(10) UNSIGNED NOT NULL,
  `account_no` varchar(191) NOT NULL,
  `account_name` varchar(191) NOT NULL,
  `account_type_id` varchar(191) NOT NULL,
  `post_account_no` varchar(191) DEFAULT NULL,
  `transaction_type` enum('C','D') NOT NULL DEFAULT 'C',
  `status` int(11) NOT NULL DEFAULT 1,
  `remark` text DEFAULT NULL,
  `opening_balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `closing_balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `posting_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `general_ledgers`
--

INSERT INTO `general_ledgers` (`id`, `account_no`, `account_name`, `account_type_id`, `post_account_no`, `transaction_type`, `status`, `remark`, `opening_balance`, `closing_balance`, `posting_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '1', 'ASSET', 'M', NULL, 'D', 1, NULL, 0.00, 0.00, NULL, '2025-01-11 05:47:40', '2025-01-11 05:48:10', '2025-01-11 05:48:10'),
(2, '5', 'EXPENSE', 'M', NULL, 'D', 1, NULL, 0.00, 0.00, NULL, '2025-01-11 05:54:55', '2025-01-11 05:54:55', NULL),
(3, '51', 'ADMINISTRATION EXPENSE', 'M', NULL, 'D', 1, NULL, 0.00, 0.00, NULL, '2025-01-11 06:00:34', '2025-01-11 06:03:25', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `groups`
--

CREATE TABLE `groups` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(191) DEFAULT NULL,
  `description` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `groups`
--

INSERT INTO `groups` (`id`, `code`, `description`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '01P', 'PP TWINE', '2024-08-27 05:53:22', NULL, NULL),
(2, '02P', 'LDPE Clear Film', NULL, NULL, NULL),
(3, '03P', 'BAGS', NULL, NULL, NULL),
(4, '04P', 'Shrink Film', NULL, NULL, NULL),
(5, '50P', 'RAW MATTERIAL', NULL, NULL, NULL),
(6, '06P', 'MIS', NULL, NULL, NULL),
(7, '07P', 'PP Film', NULL, NULL, NULL),
(8, '08P', 'Packing Material', NULL, NULL, NULL),
(9, '09P', 'Rockwool', NULL, NULL, NULL),
(10, '10P', 'CONVERSION', NULL, NULL, NULL),
(11, '11P', 'GLASSWOOL', NULL, NULL, NULL),
(12, '12P', 'Canvas', NULL, NULL, NULL),
(13, '01', 'GLASSWOOL', NULL, NULL, NULL),
(14, '02', 'ROCKWOOL', NULL, NULL, NULL),
(15, '03', 'PVC CLEAR FILM', NULL, NULL, NULL),
(16, '04', 'TARPAULINE', NULL, NULL, NULL),
(17, '05', 'CANVES COTTON', NULL, NULL, NULL),
(18, '06', 'BAGS', NULL, NULL, NULL),
(19, '09', 'COLOUR POLYTHENE', NULL, NULL, NULL),
(20, '10', 'TEEPO CLOTH', NULL, NULL, NULL),
(21, '11', 'POLYTHENE', NULL, NULL, NULL),
(22, '12', 'TC (SHEET R)', NULL, NULL, NULL),
(23, '14', 'PP TWINE', NULL, NULL, NULL),
(24, '15', 'SHRINK FILM', NULL, NULL, NULL),
(25, '16', 'FLOOR CARPET', NULL, NULL, NULL),
(26, '17', 'REXINE', NULL, NULL, NULL),
(27, '18', 'CARPET', NULL, NULL, NULL),
(28, '19', 'CLING/ALUFOIL', NULL, NULL, NULL),
(29, '20', 'MACHINERY/SPARES', NULL, NULL, NULL),
(30, '21', 'MATS', NULL, NULL, NULL),
(31, '22', 'SHOWER CURTAIN', NULL, NULL, NULL),
(32, '23', 'PVC LACE', NULL, NULL, NULL),
(33, '24', 'PRINTED POLYTHENE', NULL, NULL, NULL),
(34, '25', 'JUTE', NULL, NULL, NULL),
(35, '26', 'NET/MESS', NULL, NULL, NULL),
(36, '27', 'LUNCH SHEET', NULL, NULL, NULL),
(37, '28', 'MISAL', NULL, NULL, NULL),
(38, '29', 'TAPE', NULL, NULL, NULL),
(39, '30', 'PP FILM', NULL, NULL, NULL),
(40, 'FUR', 'ASSETS', NULL, NULL, NULL),
(41, '31', 'TABLE CLOTH', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `imports`
--

CREATE TABLE `imports` (
  `id` int(10) UNSIGNED NOT NULL,
  `doc_no` varchar(20) DEFAULT NULL,
  `lc_no` varchar(20) DEFAULT NULL,
  `lc_date` datetime NOT NULL,
  `expiry_date` datetime DEFAULT NULL,
  `supplier` varchar(191) DEFAULT NULL,
  `country` varchar(191) DEFAULT NULL,
  `currency_id` int(10) UNSIGNED DEFAULT NULL,
  `store_id` int(10) UNSIGNED DEFAULT NULL,
  `lc_value` decimal(20,2) DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2024_02_17_183657_create_permission_tables', 1),
(6, '2024_02_18_160151_create_businesses_table', 1),
(7, '2024_02_18_171800_create_general_ledgers_table', 1),
(8, '2024_02_20_175242_create_contact_ledgers_table', 1),
(9, '2024_02_20_190021_create_representatives_table', 1),
(10, '2024_02_21_094739_add_is_include_to_contact_ledgers_table', 1),
(11, '2024_02_21_170131_create_groups_table', 1),
(12, '2024_02_21_180609_create_banks_table', 1),
(13, '2024_02_21_180626_create_branches_table', 1),
(14, '2024_02_21_180930_create_units_table', 1),
(15, '2024_02_23_024922_create_gages_table', 1),
(16, '2024_02_23_165141_create_sizes_table', 1),
(17, '2024_02_23_173013_create_debit_types_table', 1),
(18, '2024_02_23_173209_create_credit_types_table', 1),
(19, '2024_02_23_180842_create_credit_cards_table', 1),
(20, '2024_02_23_185741_create_stores_table', 1),
(21, '2024_03_02_164149_create_products_table', 1),
(23, '2024_03_25_122057_create_purchase_lines_table', 1),
(24, '2024_03_26_031250_create_product_stocks_table', 1),
(25, '2024_06_11_153644_create_purchases_table', 1),
(26, '2024_06_12_183203_create_imports_table', 1),
(29, '2024_08_01_171929_create_taxes_table', 2),
(32, '2024_06_13_162814_create_transaction_sell_lines_table', 3),
(34, '2024_08_02_000059_create_transaction_payments_table', 4),
(35, '2024_03_23_170051_create_transactions_table', 5),
(36, '2024_08_06_031810_add_customer_purchase_no_to_transactions_table', 6),
(39, '2024_08_17_053812_create_sale_return_lines_table', 7),
(40, '2024_08_17_065058_create_delivery_note_lines_table', 7),
(41, '2024_08_07_000528_add_parent_id_to_transaction_sell_lines_table', 8),
(42, '2024_08_07_000858_add_parent_id_to_transactions_table', 8),
(43, '2024_08_21_070729_add_deleted_at_to_general_ledgers_table', 9),
(44, '2024_08_23_173351_add_remark_to_general_ledgers_table', 10),
(45, '2024_08_23_181333_add_remark_to_contact_ledgers_table', 11),
(46, '2024_08_23_182440_add_deleted_at_to_contact_ledgers_table', 12),
(47, '2024_08_23_190933_add_type_to_products_table', 13),
(48, '2024_08_23_191847_add_parent_id_to_units_table', 14),
(49, '2024_08_23_232608_add_type_to_purchases_table', 15),
(50, '2024_08_24_001227_add_document_one_to_purchases_table', 15),
(51, '2024_08_24_002044_add_deleted_at_to_taxes_table', 15),
(52, '2024_09_11_055522_add_delivery_date_to_purchases_table', 16),
(53, '2024_09_11_064006_add_weight_to_purchase_lines_table', 16),
(54, '2024_09_12_044200_add_tax_id_to_purchase_lines_table', 16),
(55, '2024_09_12_104820_create_purchase_documents_table', 16),
(56, '2024_09_16_172838_add_paid_on_to_transaction_payments_table', 17),
(57, '2024_09_17_175503_create_purchase_return_lines_table', 18),
(58, '2024_09_17_181510_add_main_status_to_purchases_table', 18),
(59, '2025_03_08_000009_add_import_id_to_purchases_table', 19),
(60, '2024_10_26_024424_add_supplier_image_to_transactions_table', 20),
(61, '2024_10_26_025046_add_supplier_image_to_purchases_table', 20),
(62, '2025_03_27_084502_add_is_return_to_purchase_lines_table', 20),
(63, '2025_03_27_131837_add_is_return_to_purchases_table', 21),
(64, '2025_04_28_023219_add_quotation_no_to_transactions_table', 22),
(65, '2025_05_03_073239_add_tax_before_total_to_transactions_table', 23),
(66, '2016_06_01_000001_create_oauth_auth_codes_table', 24),
(67, '2016_06_01_000002_create_oauth_access_tokens_table', 24),
(68, '2016_06_01_000003_create_oauth_refresh_tokens_table', 24),
(69, '2016_06_01_000004_create_oauth_clients_table', 24),
(70, '2016_06_01_000005_create_oauth_personal_access_clients_table', 24),
(71, '2025_05_12_085625_add_order_type_to_transactions_table', 24),
(72, '2025_05_12_232102_create_retail_stocks_table', 25),
(74, '2025_05_29_092625_add_customer_no_to_transactions_table', 26),
(75, '2025_05_29_153436_create_employees_table', 27);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1);

-- --------------------------------------------------------

--
-- Table structure for table `oauth_access_tokens`
--

CREATE TABLE `oauth_access_tokens` (
  `id` varchar(100) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) DEFAULT NULL,
  `scopes` text DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_auth_codes`
--

CREATE TABLE `oauth_auth_codes` (
  `id` varchar(100) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `scopes` text DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_clients`
--

CREATE TABLE `oauth_clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(191) NOT NULL,
  `secret` varchar(100) DEFAULT NULL,
  `provider` varchar(191) DEFAULT NULL,
  `redirect` text NOT NULL,
  `personal_access_client` tinyint(1) NOT NULL,
  `password_client` tinyint(1) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_personal_access_clients`
--

CREATE TABLE `oauth_personal_access_clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_refresh_tokens`
--

CREATE TABLE `oauth_refresh_tokens` (
  `id` varchar(100) NOT NULL,
  `access_token_id` varchar(100) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `guard_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'locations.1', 'web', '2024-10-25 12:30:02', '2024-10-25 12:30:02'),
(2, 'locations.2', 'web', '2024-10-25 12:30:02', '2024-10-25 12:30:02'),
(3, 'locations.3', 'web', '2024-10-25 12:30:02', '2024-10-25 12:30:02'),
(4, 'locations.4', 'web', '2024-10-25 12:30:02', '2024-10-25 12:30:02'),
(5, 'locations.5', 'web', '2024-10-25 12:30:02', '2024-10-25 12:30:02'),
(6, 'locations.6', 'web', '2024-10-25 12:30:02', '2024-10-25 12:30:02'),
(7, 'locations.7', 'web', '2024-10-25 12:30:02', '2024-10-25 12:30:02'),
(8, 'locations.8', 'web', '2024-10-25 12:30:02', '2024-10-25 12:30:02');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(191) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(50) NOT NULL,
  `type` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `unit_id` int(11) DEFAULT NULL,
  `is_pack` varchar(10) DEFAULT 'N',
  `fraction` decimal(20,2) DEFAULT 0.00,
  `is_weight` varchar(10) DEFAULT 'N',
  `retail_price` decimal(20,2) NOT NULL DEFAULT 0.00,
  `wholesale_price` decimal(20,2) NOT NULL DEFAULT 0.00,
  `reorder_level` decimal(20,2) NOT NULL DEFAULT 0.00,
  `reorder_quantity` decimal(20,2) NOT NULL DEFAULT 0.00,
  `purchase_rate` decimal(20,2) NOT NULL DEFAULT 0.00,
  `avr_cost` decimal(20,2) DEFAULT 0.00,
  `is_vat` varchar(10) NOT NULL DEFAULT 'N',
  `vat_percentage` decimal(10,2) DEFAULT 0.00,
  `is_nbt` varchar(10) DEFAULT 'N',
  `is_size` varchar(10) NOT NULL DEFAULT 'N',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `code`, `type`, `group_id`, `name`, `unit_id`, `is_pack`, `fraction`, `is_weight`, `retail_price`, `wholesale_price`, `reorder_level`, `reorder_quantity`, `purchase_rate`, `avr_cost`, `is_vat`, `vat_percentage`, `is_nbt`, `is_size`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '001-P', 1, 13, 'PP TWINE LARGE', NULL, 'N', 1.00, 'N', 500.00, 360.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(2, '002-P', 1, 13, 'PP TWINE SMALL', NULL, 'N', 0.00, 'N', 35.00, 16.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(3, '01-P', 2, 15, 'C/B 19+6*36*90 YELLOW', NULL, 'N', 0.00, 'N', 7.00, 5.95, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(4, '02-P', 2, 15, 'C/B 19+6*36*90 BLACK', NULL, 'N', 0.00, 'N', 7.50, 5.89, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(5, '03-P', 2, 15, 'G/B 90*36*12+20 ORANGE', NULL, 'N', 0.00, 'N', 9.00, 7.90, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(6, 'PVC 01-P', 2, 16, 'SHRINK FILM', 1, 'N', 1.00, 'Y', 500.00, 425.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(7, 'PVC014-P', 2, 16, 'SHRINK FILM 130MM', 1, 'N', 0.00, 'Y', 500.00, 410.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(8, 'SB001-P', 1, 17, 'shopping bag 18*10*38', 1, 'N', 1.00, 'Y', 35.00, 27.50, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(9, '04-P', 2, 15, 'G/B 28*36 BLACK', NULL, 'N', 0.00, 'Y', 4.00, 4.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(10, '05-P', 2, 15, 'G/B 30*42 BLACK', NULL, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(11, 'PVC02-P', 2, 16, 'SHRINK FILM 450mm', 1, 'N', 0.00, 'Y', 500.00, 410.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(12, 'PVC03-P', 2, 16, 'SHRINK FILM 350mm', 1, 'N', 0.00, 'Y', 500.00, 410.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(13, 'PVC04-P', 2, 16, 'SHRINK FILM 165mm', 1, 'N', 0.00, 'Y', 500.00, 410.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(14, 'PVC05-P', 2, 16, 'SHRINK FILM 152mm', 1, 'N', 0.00, 'Y', 500.00, 410.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(15, 'PVC06-P', 2, 16, 'SHRINK FILM 175mm', 1, 'N', 0.00, 'Y', 500.00, 410.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(16, 'RB01-P', 1, 17, 'ROLL ON BAG 7X10', 1, 'N', 0.00, 'Y', 400.00, 280.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(17, 'RB02-P', 1, 17, 'ROLL ON BAG 9X12', 1, 'N', 0.00, 'Y', 400.00, 280.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(18, 'B001-P', 1, 15, 'Bag HDPE', 1, 'N', 0.00, 'Y', 420.00, 360.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(19, 'B002-P', 1, 15, 'Bag HDPE 12x16', NULL, 'N', 0.00, 'Y', 3.00, 2.80, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(20, 'B003-P', 1, 15, 'Bag HDPE 14x18', NULL, 'N', 0.00, 'Y', 4.30, 3.80, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(21, 'B004-P', 1, 15, 'Bag HDPE 16x20', NULL, 'N', 0.00, 'Y', 6.25, 5.80, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(22, 'LDPE-P', 1, 13, 'LDPE raw material', 1, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(23, 'PP001-P', 1, 13, 'PP raw material', 1, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(24, 'B005-P', 1, 15, 'LDPE bag 10+5x16', 3, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(25, 'B006-P', 1, 15, 'LDPE bag 7+4x14', 3, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(26, 'R001-P', 1, 17, 'Calfin 5052', 3, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(27, 'R002-P', 1, 13, 'Calfin 2052', 3, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(28, 'LLDPE-P', 1, 5, 'LLDPE Raw Material', NULL, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(29, 'G/BAG-P', 1, 13, 'Grocery bag 9x12', NULL, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(30, 'G/BAG 02-P', 1, 13, 'grocery bag 7x10', 3, 'N', 0.00, 'Y', 0.66, 0.60, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(31, 'B007-P', 1, 15, 'LDPE bag 14+6', 3, 'N', 0.00, 'Y', 5.60, 5.25, 0.00, 0.00, 600.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2025-03-25 13:26:24', NULL),
(32, 'PVC07-P', 2, 16, 'Shrink Film 145mm', 1, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(33, 'PVC08-P', 2, 16, 'SHRINK FILM 150mm', 1, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(34, 'PVC09-P', 2, 16, 'Shrink Film 167mm', 1, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(35, 'PVC10-P', 2, 16, 'Shrink Film 180mm', 1, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(36, 'PVC11-P', 2, 16, 'Shrink Film 216mm', 1, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(37, 'PVC12-P', 2, 16, 'Shrink Film 220mm', 1, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(38, 'M001-P', 1, 13, 'Master batch white', 1, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(39, 'M002-P', 1, 13, 'M/batch yellow', 1, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(40, 'M003-P', 1, 13, 'M/batch Green', 1, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(41, 'M004-P', 1, 13, 'M/batch Blue', 1, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(42, 'M005-P', 1, 13, 'M/batch purple', 1, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(43, 'M006-P', 1, 13, 'M/batch Orange', 1, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(44, 'B008-P', 1, 15, 'LDPE bag 11+5', 3, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(45, 'B009-P', 1, 15, 'LDPE S/Bag 17+7', 1, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(46, 'M007-P', 1, 13, 'M/Batch Pink', 1, 'N', 0.00, 'Y', 1.00, 652.17, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(47, 'R003-P', 1, 13, 'Calfin 1052', 1, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(48, 'M008-P', 1, 13, 'Machinery', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(49, 'RAW-PPYAN-', 1, 5, 'PP YARN R-M', 1, 'N', 1.00, 'N', 550.00, 475.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 06:31:11', '2024-09-02 06:31:11', NULL),
(50, 'RAW-MB-P', 1, 5, 'MASTER BATCH R M', 1, 'N', 1.00, 'N', 800.00, 750.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:53', '2024-09-02 09:01:53', NULL),
(51, 'RAW-RC-P', 1, 5, 'RE CYCLE R M', 1, 'N', 1.00, 'N', 200.00, 180.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:53', '2024-09-02 09:01:53', NULL),
(52, 'RAW-CAL-P', 1, 5, 'CALCIAM R M', 1, 'N', 1.00, 'N', 90.00, 90.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:53', '2024-09-02 09:01:53', NULL),
(53, 'FIN-PPTWS-', 1, 1, 'PP TWINE SMALL', 1, 'N', 1.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:53', '2024-09-02 09:01:53', NULL),
(54, '003-P', 1, 1, 'PP TWINE FLOWER', 3, 'N', 1.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:53', '2024-09-02 09:01:53', NULL),
(55, '004-P', 1, 1, 'PP twine 50 g', NULL, 'N', 0.00, 'N', 30.00, 21.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:53', '2024-09-02 09:01:53', NULL),
(56, 'B010-P', 1, 3, 'bags on roll 7 x 10', NULL, 'N', 0.00, 'N', 500.00, 435.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:53', '2024-09-02 09:01:53', NULL),
(57, 'B011-P', 1, 3, 'bags on roll 9 x 12', NULL, 'N', 0.00, 'N', 600.00, 525.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:53', '2024-09-02 09:01:53', NULL),
(58, 'B012-P', 1, 3, 'Grocery bag 5 x 8', NULL, 'N', 0.00, 'N', 0.50, 0.40, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:53', '2024-09-02 09:01:53', NULL),
(59, 'B013-P', 1, 3, 'GROCERY BAG 7 X 10', NULL, 'N', 0.00, 'N', 0.80, 0.60, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:53', '2024-09-02 09:01:53', NULL),
(60, 'B014-P', 1, 3, 'GROCERY BAG 9 X 12', NULL, 'N', 0.00, 'N', 1.00, 0.80, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:53', '2024-09-02 09:01:53', NULL),
(61, 'B015-P', 1, 3, '7+4 chicken dd', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:54', '2024-09-02 09:01:54', NULL),
(62, 'B016-P', 1, 3, '10+5 small dd', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:54', '2024-09-02 09:01:54', NULL),
(63, 'B017-P', 1, 3, '12+5 large dd', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:54', '2024-09-02 09:01:54', NULL),
(64, 'B018-P', 1, 3, '14+6 Jumbo', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:54', '2024-09-02 09:01:54', NULL),
(65, 'FIN-PPTES-', 1, 1, NULL, NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:54', '2024-09-02 09:01:54', NULL),
(66, 'LD01-P', 1, 2, 'LD Clear Film', NULL, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:54', '2024-09-02 09:01:54', NULL),
(67, '005-P', 1, 1, 'PP TWINE MASTER', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:54', '2024-09-02 09:01:54', NULL),
(68, 'B019-P', 1, 3, '17+7 k JUMBO DD', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:54', '2024-09-02 09:01:54', NULL),
(69, 'B020-P', 1, 3, '20+10.5 XXL JUMBO DD', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:54', '2024-09-02 09:01:54', NULL),
(70, 'M009-P', 1, 6, 'block charges', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:54', '2024-09-02 09:01:54', NULL),
(71, 'PPFILM-P', 2, 7, 'PP Film', NULL, 'N', 0.00, 'Y', 520.00, 510.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:54', '2024-09-02 09:01:54', NULL),
(72, 'B021-P', 1, 3, 'LD Bags special', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:54', '2024-09-02 09:01:54', NULL),
(73, 'B022-P', 1, 3, 'BAG ON ROLL 10 X 15', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:54', '2024-09-02 09:01:54', NULL),
(74, 'BR-P', 1, 6, 'LP', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:54', '2024-09-02 09:01:54', NULL),
(75, 'WB001-P', 2, 8, 'WOVEN SACK 75 X120', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-02 09:01:54', '2024-09-02 09:01:54', NULL),
(76, 'RWB001-P', 2, 6, 'Rockwool Board 4x 2', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(77, 'RWWM950-P', 2, 6, 'Rockwool Blanket 950', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(78, 'TAR01-P', 2, 6, 'PE Tarpaulin', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(79, 'C001-P', 2, 6, 'CARPET', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(80, 'T001-P', 2, 6, 'TAPE', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(81, 'A001-P', 2, 6, 'ANTI SLIPMAT', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(82, 'P001-P', 2, 6, 'PVC FILM', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(83, 'CON-P', 1, 10, 'CONVERSION', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(84, 'GW001-P', 2, 11, 'GW ROLL SS 16*50*1.2W*15M L', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(85, 'GW002-P', 2, 11, 'GW ROLL SS 24*25*1.2W*20M L', 4, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(86, 'GW003-P', 2, 11, 'GW ROLL SS 24*50*1.2W*10M L', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(87, 'GW004-P', 2, 11, 'GW ROLL SS 32*50*1.2W*7.5M L', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(88, 'C002-P', 2, 6, 'CANVAS', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(89, 'A002-P', 2, 6, 'A/C CURTAINS', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(90, 'S001-P', 2, 6, 'SHADE NET', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(91, 'P002-P', 2, 6, 'PLASTIC MAT', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(92, 'V001-P', 2, 6, 'VACCUM BAG', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(93, 'A003-P', 2, 6, 'APRON', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(94, 'J001-P', 2, 6, 'Jude Cloth', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(95, 'G001-P', 2, 6, 'Glasswool 24 x 25', NULL, 'N', 1.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(96, 'WB002-P', 2, 6, 'PP WOVEN BAG 30 KG', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(97, 'WB003-P', 2, 6, 'PP WOVEN BAGS 50 KG', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(98, 'B023-P', 1, 3, 'BAGS ON ROLL 12 X 16', NULL, 'N', 1.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(99, 'G002-P', 2, 6, 'GLASSWOOL 32 X 50', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 00:49:48', '2024-09-03 00:49:48', NULL),
(100, 'G003-P', 2, 11, 'GLASSWOOL 1.2X5M X 48KG', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(101, 'P003-P', 2, 27, 'POLYESTER CARPET', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(102, 'L002-P', 2, 20, 'LACE CLOTH', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(103, 'E001-P', 2, 30, 'EVA MAT', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(104, 'G004-P', 2, 11, 'glasswool board 1.2x2.4x50mm', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(105, 'G005-P', 2, 11, 'glasswool 48kg-1.2x5mx50mm', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(106, 'G006-P', 2, 11, 'glasswool 32kgx1.2x10mx50mm', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(107, 'RW001-P', 2, 11, 'rockwool 50mm x 75 mtrs', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(108, 'G007-P', 2, 11, 'GLOVES', NULL, 'N', 0.00, '1', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(109, 'L003-P', 2, 32, 'LONG LACE', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(110, 'S002-P', 2, 31, 'SHOWER CURTAIN', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(111, 'PB001-P', 2, 3, 'POLY BAGS ZIP 7X10', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(112, 'PB002-P', 2, 3, 'POLY BAG ZIP 8X12', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(113, 'V002-P', 2, 3, 'VINYLE BAG (HIKIWA)', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(114, 'F001-P', 2, 11, 'FALCON 18\"', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(115, 'G008-P', 2, 11, 'Grass Roll 36\"', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(116, 'P004-P', 2, 33, 'Printed Polythene', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 700.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2025-05-28 07:49:35', NULL),
(117, 'T002-P', 2, 20, 'Teepo - Premium', NULL, 'N', 0.00, 'N', 900.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2025-05-28 13:25:59', NULL),
(118, 'T003-P', 2, 20, 'Teepo - Sale', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(119, 'T004-P', 1, 41, 'Table Cloth', NULL, 'N', NULL, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, NULL, 'N', '2024-09-03 08:09:21', '2024-10-06 23:56:07', NULL),
(120, 'B024-P', 2, 3, 'NYLON NET BAGS', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(121, 'C003-P', 2, 31, 'CURTAIN ROD', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(122, 'GW001', 2, 11, 'GLASSWOOL BL 16 X 25 P', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(123, 'PVC001', 2, 15, 'PVC CLEAR FILM.05-39\"', 6, 'N', 0.00, 'Y', 50.00, 35.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(124, 'PVC002', 2, 15, 'PVC CLEAR FILM 0.08 *54\"', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(125, 'PVC003', 2, 15, 'PVC CLEAR FILM 0.10*54\"S', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(126, 'PVC004', 2, 15, 'PVC CLEAR FILM 0.10*54\"H', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(127, 'PVC005', 2, 15, 'PVC CLEAR FILM 0.12*54\"S', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(128, 'PVC006', 2, 15, 'PVC CLEAR FILM 0.12*54\"H', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(129, 'PVC007', 2, 15, 'PVC CLEAR FILM 0.15*54\"S', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(130, 'PVC008', 2, 15, 'PVC CLEAR FILM 0.15*54\"H', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(131, 'PVC009', 2, 15, 'PVC CLEAR FILM 0.20*54\"S', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(132, 'PVC010', 2, 15, 'PVC CLEAR FILM 0.20*54\"H', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(133, 'PVC011', 2, 15, 'PVC CLEAR FILM 0.25*54\"', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(134, 'PVC012', 2, 15, 'PVC CLEAR FILM 0.40*54\"', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(135, 'PVC013', 2, 15, 'PVC CLEAR FILM 0.80*54\"', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(136, 'PVC014', 2, 15, 'PVC CLEAR FILM 1.00*54\"', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(137, 'PVC015', 2, 15, 'PVC CLEAR FILM 2.00*54\"', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(138, 'TC001', 2, 22, 'TC Single Side', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(139, 'TC002', 2, 22, 'TC D/Side', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(140, 'TC003', 2, 22, 'TC NONWOVEN', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(141, 'TC004', 2, 22, 'TC P LACE', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(142, 'TC005', 2, 22, 'TC Indi', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(143, 'TC006', 2, 22, 'TC Diamond', 5, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(144, 'LA001', 2, 32, 'LACE T/C 54*72', 5, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(145, 'LA002', 2, 32, 'LACE T/C 60*90/104', 5, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(146, 'LA003', 2, 32, 'LACE TEEPO', 5, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(147, 'LA004', 2, 32, 'LACE T/C  MISA', 5, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(148, 'TC007', 2, 22, 'TC premium 5', 5, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 900.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2025-03-25 13:26:24', NULL),
(149, 'SB001', 1, 3, 'S/BAG CHICKEN', 2, 'N', 0.00, 'N', 0.10, 0.95, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(150, 'SB002', 1, 3, 'S/BAG SMALL', 2, 'N', 0.00, 'N', 1.90, 1.90, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(151, 'SB003', 1, 3, 'S/BAG LARGE', 2, 'N', 0.00, 'N', 2.75, 2.75, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(152, 'SB004', 1, 3, 'S/BAG JUMBO', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(153, 'SB005', 1, 3, 'S/BAG KING JUMBO', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(154, 'BR001', 1, 3, 'BAGS/ROLL 7*10', 4, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(155, 'BR002', 1, 3, 'BAGS/ROLL9*12', 4, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(156, 'PP001', 2, 7, 'PP FILM', 1, 'N', 1.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(157, 'GB001', 1, 3, '5*7 G/BAGS', 2, 'N', 0.00, 'N', 0.10, 0.10, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(158, 'GB002', 1, 3, '7*10 G/BAGS', 2, 'N', 0.00, 'N', 0.10, 0.10, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(159, 'GB003', 1, 3, '9*12 G/BAGS', 2, 'N', 0.00, 'N', 0.01, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(160, 'GB004', 2, 3, 'GARBAGE BAGS', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(161, 'GW002', 2, 11, 'GLASSWOOL BL16x25 s/side alu', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(162, 'GW017', 2, 11, 'GLASSWOOL BL 32x50 s/side alu', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(163, 'GW100', 2, 1, 'pipe cover 1/2\"x 25', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(164, 'GW101', 2, 1, 'pipe cover 3/4\"x 25', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(165, 'GW102', 2, 1, 'pipe cover 1\"x 25', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(166, 'GW103', 2, 1, 'pipe cover 1 1/4\"x 25', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(167, 'GW104', 2, 1, 'pipe cover 1 1/2\" x 25', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(168, 'GW105', 2, 1, 'pipe cover 2\"x 25', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(169, 'GW106', 2, 1, 'pipe cover 2 1/2\"x25', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(170, 'GW107', 2, 1, 'pipe cover 3\" x25', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(171, 'GW108', 2, 1, 'pipe cover 4\"x25', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(172, 'GW109', 2, 1, 'pipe cover 5\"x25', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(173, 'GW125', 2, 1, 'pipe cover 1/2\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(174, 'GW126', 2, 1, 'pipe cover 3/4\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(175, 'GW127', 2, 1, 'pipe cover 1\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(176, 'GW128', 2, 1, 'pipe cover 1 1/4\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(177, 'GW129', 2, 1, 'pipe cover 1 1/2\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(178, 'GW130', 2, 1, 'pipe cover 2\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(179, 'GW131', 2, 1, 'pipe cover 2 1/2\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(180, 'GW132', 2, 1, 'pipe cover 3\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(181, 'GW133', 2, 1, 'pipe cover 4\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(182, 'GW134', 2, 1, 'pipe cover 5\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(183, 'GW135', 2, 1, 'pipe cover 6\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(184, 'GW136', 2, 1, 'pipe cover 8\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(185, 'RW001', 2, 14, 'RW BOARD 4x2x50p 80', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(186, 'RW002', 2, 14, 'RW BOARD 4x2x50 80 S/S alu', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(187, 'RW003', 2, 14, 'RW BOARD 4X2X50 PLAIN', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(188, 'RW004', 2, 14, 'RW BOARD 4X2X50 P 100', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(189, 'RW005', 2, 14, 'RW BOARD 4X2X50 s/s alu 100', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(190, 'RW006', 2, 14, 'RW BOARD 4x2x50 d/s alu 100', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(191, 'RW015', 2, 14, 'RW ROLL WM 1.2X5 X50 80K', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(192, 'RW016', 2, 14, 'RW ROLL WM 1.2x5x50 100k', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(193, 'RW017', 2, 14, 'RW ROLL WM 1.2x5x50T 128K', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(194, 'RW018', 2, 14, 'RW ROLL WM 1.2x3x50 150k', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(195, 'RW025', 2, 14, 'RW ROLL SS ALU 7.5x1.1x50t', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(196, 'RW050', 2, 14, 'RW PIPE COVER 1/2\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(197, 'RW051', 2, 14, 'RW PIPE COVER 3/4\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(198, 'RW052', 2, 14, 'RW PIPE COVER 1\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-03 08:09:21', '2024-09-03 08:09:21', NULL),
(199, 'RW053', 2, 14, 'RW PIPE COVER 1 1/4\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(200, 'RW054', 2, 14, 'RW PIPE COVER 1 1/2\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(201, 'RW055', 2, 14, 'RW PIPE COVER 2\"x50', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(202, 'RW056', 2, 14, 'RW PIPE COVER 2 1/2\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(203, 'RW057', 2, 14, 'RW PIPE COVER 3\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(204, 'RW058', 2, 14, 'RW PIPE COVER 4\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(205, 'RW059', 2, 14, 'RW PIPE COVER 5\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(206, 'RW060', 2, 14, 'RW PIPE COVER 6\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(207, 'RW061', 2, 14, 'RW PIPE COVER 8\"x50', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(208, 'CAN01', 2, 17, 'CANVES CLOTH 72\"h', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(209, 'GW003', 2, 13, 'GLASSWOOL BL 16x25 d/side alu', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(210, 'GW004', 2, 13, 'GLASSWOOL BL 16x50 p', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(211, 'GW005', 2, 13, 'GLASS WOOL BL 16 x50 s/side alu', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(212, 'GW006', 2, 13, 'GLASS WOOL BL 16x50 d/side alu', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(213, 'JU001', 2, 25, 'JUTE HESSIAN CLOTH n', 3, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(214, 'GW007', 2, 13, 'GLASS WOOL BL 24x25 p', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(215, 'GW008', 2, 13, 'GLASS WOOL BL 24x25 s/side alu', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(216, 'GW009', 2, 13, 'GLASS WOOL 24x25 d/side alu', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(217, 'GW010', 2, 13, 'GLASS WOOL BL 24x50 p', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(218, 'GW011', 2, 13, 'GLASS WOOL BL 24x50 s/side alu', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(219, 'GW012', 2, 13, 'GLASS WOOL 24x50 d/side alu', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(220, 'GW013', 2, 13, 'GLASS WOOL BL 32x25 p', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(221, 'GW014', 2, 13, 'GLASS WOOL BL 32x25 s/side alu', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(222, 'GW015', 2, 13, 'GLASS WOOL BL 32x25 d/side alu', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(223, 'GW016', 2, 13, 'GLASS WOOL BL 32x50 p', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(224, 'GW018', 2, 13, 'GLASS WOOL BL 32x50 d/side alu', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(225, 'GW019', 2, 13, 'GLASS WOOL BL 48x50 p', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(226, 'GW020', 2, 13, 'GLASS WOOL BL 48x50 s/side alu', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(227, 'GW021', 2, 13, 'GLASS WOOL BL 48x50 d/side alu', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(228, 'BL001', 2, 19, 'black polythene', NULL, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(229, 'SB006', 1, 18, 'SB XTRA LARGE', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(230, 'BRC01', 2, 35, 'BRC MESH 3X3 ROLL', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 02:23:33', '2024-09-04 02:23:33', NULL),
(231, 'ZIB001', 2, 18, 'ZIB LOCK BAGS', 2, 'N', 0.00, 'N', 0.50, 0.50, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(232, 'LS001', 2, 36, 'LUNCH SHEETS', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(233, 'TAR001', 2, 16, 'TARPAULIN STRIPE 8*Y', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(234, 'TAR002', 2, 16, 'TARPAULIN ROLL 8F XM', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(235, 'TAR003', 2, 16, 'TARPAULIN ROLL 8F B/SILVER', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(236, 'TAR004', 2, 16, 'TARPAULIN ROLL 16F', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(237, 'TAR005', 2, 16, 'TARPAULIN 140GSM B/SILVER', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(238, 'TAR006', 2, 16, 'TRPAULIN ROLL 220', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(239, 'TW001', 1, 23, 'PP TWINE SMALL', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(240, 'TW002', 1, 23, 'PP TWINE 50 S', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(241, 'TW003', 1, 23, 'PP TWINE LARGE', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(242, 'MIS001', 2, 37, 'MACFOIL 25MM D/S', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(243, 'TAR020', 2, 16, 'PE TENT 10 X10X110GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(244, 'TAR021', 2, 16, 'PE TENT 10 X15X110GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(245, 'TAR022', 2, 16, 'PE TENT 15 X20X110GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(246, 'TAR023', 2, 16, 'PE TENT 20 X25X110GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(247, 'TAR024', 2, 16, 'PE TENT 12 X18X110GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(248, 'TAR025', 2, 16, 'PE TENT 20 X 20X110GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(249, 'TAR026', 2, 16, 'PE TENT 20 X30X110GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(250, 'TAR027', 2, 16, 'PE TENT 30 X30X110GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(251, 'TAR028', 2, 16, 'PE TENT 50 X50X110GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(252, 'TAR029', 2, 16, 'PE TENT 9 X12X140GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(253, 'TAR030', 2, 16, 'PE TENT 10 X15X140GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(254, 'TAR031', 2, 16, 'PE TENT 12 X18X140GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(255, 'TAR032', 2, 16, 'PE TENT 15 X20X140GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(256, 'TAR033', 2, 16, 'PE TENT 20 X20X140GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(257, 'TAR034', 2, 16, 'PE TENT 20 X25X140GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(258, 'TAR035', 2, 16, 'PE TENT 25 X30X140GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(259, 'TAR036', 2, 16, 'PE TENT 9 X12X220GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(260, 'TAR037', 2, 16, 'PE TENT 10 X15X220GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(261, 'TAR038', 2, 16, 'PE TENT 12 X18X220GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(262, 'TAR039', 2, 16, 'PE TENT 15 X20X220GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(263, 'TAR040', 2, 16, 'PE TENT 20 X20X220GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(264, 'TAR041', 2, 16, 'PE TENT 20 X25X220GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(265, 'TAR042', 2, 16, 'PE TENT 25 X25X220GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(266, 'TAR043', 2, 16, 'PE TENT 30 X30X220GSM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(267, 'TC008', 2, 22, 'TC premium 6', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(268, 'PE001', 2, 21, 'CLEAR POLY', 1, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(269, 'CA001', 2, 27, 'FLOOR CARPET lino', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(270, 'SF001', 2, 28, 'STRECH FILM PALLET', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(271, 'CP001', 2, 19, 'COLOUR POLY 1', 2, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(272, 'CP002', 2, 19, 'COLOUR POLY 2', 2, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(273, 'YM001', 2, 30, 'YOGA MAT reg', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(274, 'AS001', 2, 30, 'ANTI SLIP MAT', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(275, 'TA01', 2, 38, 'lumi tape', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(276, 'TA02', 2, 38, 'TAPE 2\" clear', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(277, 'TA03', 2, 38, 'TAPE 2\" tan', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(278, 'CF001', 2, 28, 'cling film 12\" retail', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(279, 'CF002', 2, 28, 'cling film 18\" retail', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(280, 'CF003', 2, 28, 'cling film 12\"*300 mtr', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(281, 'CF004', 2, 28, 'cling FALCON 18*300', 7, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(282, 'AF001', 2, 28, 'alu foil 12 retail', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(283, 'AF002', 2, 28, 'alufoil 12x100', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(284, 'AF003', 2, 28, 'alu foil 18 retail', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(285, 'AF004', 2, 28, 'Alu foil 18 x100', 2, 'N', NULL, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, NULL, 'N', '2024-09-04 03:52:36', '2025-01-11 06:27:15', NULL),
(286, 'GL001', 2, 37, 'glause', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 03:52:36', '2024-09-04 03:52:36', NULL),
(287, 'BB001', 2, 18, 'brown bag 1 x4', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(288, 'BB002', 2, 18, 'brown bag 1 x 8', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(289, 'MISA', 2, 37, 'misl items', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL);
INSERT INTO `products` (`id`, `code`, `type`, `group_id`, `name`, `unit_id`, `is_pack`, `fraction`, `is_weight`, `retail_price`, `wholesale_price`, `reorder_level`, `reorder_quantity`, `purchase_rate`, `avr_cost`, `is_vat`, `vat_percentage`, `is_nbt`, `is_size`, `created_at`, `updated_at`, `deleted_at`) VALUES
(290, 'RE001', 2, 26, 'Rexine', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(291, 'JU002', 2, 34, 'JUTE 3 PLY', 1, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(292, 'JU003', 2, 34, 'JUTE SINGLE PLY', 1, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(293, 'SH001', 2, 24, 'SHRINFK FILM', 1, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(294, 'CN001', 2, 35, 'CONS NET 6\' ROLL', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(295, 'CN002', 2, 35, 'CON NET PCS', 5, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(296, 'SN001', 2, 35, 'SHADE NET THAILAND 50 MTR', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(297, 'SN002', 2, 35, 'SHADE NET 2X100 X 50%', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(298, 'SN003', 2, 35, 'SHADE NET 6 X100 X 60%', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(299, 'SN004', 2, 35, 'SHADE NET 2 X 100 X 70%', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(300, 'BF001', 2, 37, 'BUBBLE FORM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(301, 'MIS002', 2, 37, 'TRANSPORT', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(302, 'TULIP', 2, 3, 'TULIP BAGS', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(303, 'TC009', 2, 22, 'TC Premium 7', 2, 'N', 0.00, 'N', 90.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2025-05-28 13:25:59', NULL),
(304, 'TA004', 2, 38, 'TAPE MASKING 1\"', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(305, 'TA005', 2, 38, 'TAPE MASKING 2\"', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(306, 'TA06', 2, 38, 'TAPE CUTTER 2\" NOR', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(307, 'TA07', 2, 38, 'TAPE CUTTER 3\" NOR', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(308, 'TA08', 2, 38, 'TAPE CUTTER 2\" NO 1', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(309, 'AP01', 2, 37, 'APRON normal', 2, 'N', 0.00, 'N', 80.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2025-05-21 02:29:00', NULL),
(310, 'PVC016', 2, 3, 'MACKINTOS', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(311, 'PTD001', 2, 33, 'PTD POLYTHENE', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(312, 'RB01', 2, 37, 'RUBER BAND', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(313, 'CB01', 2, 18, 'PTD SMALL', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(314, 'CB02', 2, 18, 'PTD BAG MEDIUM', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(315, 'CB03', 2, 18, 'PTD BAG LARGE', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(316, 'CB04', 2, 18, 'PTD BAGS XL', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(317, 'PS01', 2, 29, 'POLY SEALER', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(318, 'HG01', 2, 29, 'HEAT GUN NORMAL', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(319, 'AT01', 2, 38, 'ALU TAPE PLAIN 2\"', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(320, 'AT02', 2, 38, 'ALU TAPE RE INF 2\"', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(321, 'AT03', 2, 38, 'ALU TAPE PLAIN 3\"', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(322, 'AT04', 2, 38, 'ALU TAPE RE INFO 3\"', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(323, 'FM01', 2, 37, 'FACE MASK', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(324, 'TC010', 2, 22, 'TC PREMIUM 8', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(325, 'TW004', 1, 23, 'PP TWINE SM FLOWER', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(326, 'TW005', 1, 23, 'PP TWINE LARGE FLOWER', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(327, 'PC01', 2, 37, 'PAPER CUP 180', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(328, 'SN05', 2, 35, 'SHADE NET REG', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(329, 'TEE001', 2, 20, 'TEEPO CLOTH NQ', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(330, 'TE002', 2, 20, 'TEEPO CLOTH GQ', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(331, 'TE003', 2, 20, 'TEEPO CLOTH NEW', 6, 'N', 1.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(332, 'TE004', 2, 20, 'TEEPO GOLD MTR', 6, 'N', 0.00, 'N', 275.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(333, 'TE005', 2, 20, 'TEPO PVC 24INCH', 6, 'N', 0.00, 'N', 250.00, 200.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(334, 'CF005', 2, 28, 'CLING YANGFU 18-600M', 2, 'N', 0.00, 'N', 2600.00, 2350.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(335, 'CF006', 2, 28, 'SUPER PACK 18-600', 7, 'N', 0.00, 'N', 2600.00, 2500.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(336, 'TAR007', 2, 16, 'TARPAULIN 200gsm  8\'', 4, 'N', 0.00, 'N', 9500.00, 8750.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(337, 'TA04', 2, 38, 'TAPE 1\"', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(338, 'CB005', 2, 18, 'NELUM 16 X 22', 2, 'N', 0.00, 'N', 12.00, 10.50, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(339, 'CB006', 2, 18, 'TULIP 12 X 20', 2, 'N', 0.00, 'N', 7.50, 6.75, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(340, 'BB003', 2, 18, 'brown bag 1x16', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(341, 'BB004', 2, 18, 'Brown Bag 1 x 2', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(342, 'BB005', 2, 18, 'Brown Bag1 X3', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(343, 'C001', 2, 37, 'DOOR CURTAIN', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(344, 'C002', 2, 37, 'BEEDS CURTAIN', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(345, 'MS011', 2, 37, 'STAPLE PIN CATON', 2, 'N', 0.00, 'N', 25000.00, 19000.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(346, 'ET001', 2, 38, 'EASY TEAR TAPE 2\"', 2, 'N', 0.00, 'N', 250.00, 225.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(347, 'V001', 2, 18, 'VACUM BAG 6X8', 2, 'N', 1.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(348, 'MIS', 2, 18, 'BAGS', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(349, 'AC001', 2, 3, 'A/C CURTAIN', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:08:51', '2024-09-04 17:08:51', NULL),
(350, 'EX001', 2, 25, 'EXHIBITION CARPET', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(351, 'GR001', 2, 25, 'GRASS CARPET 6 FT', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(352, 'RF01', 2, 37, 'RUBER FOAM', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(353, 'PTD002', 2, 33, 'PTD POLYTHEN R', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(354, 'LI01', 2, 25, 'LINOLIUM CARPET 6\'', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(355, 'GR002', 2, 25, 'GRASS CARPET 3FT', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(356, '3D01', 2, 25, '3D CARPET', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(357, '3D02', 2, 25, '3D CARPET+BACKING', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(358, 'DRM1', 2, 25, 'DRM CARPET IDIAPPAM', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(359, 'RM001', 2, 38, 'ROAD MARKING', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(360, 'DM01', 2, 25, 'DOOR MAT', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(361, 'SOFA01', 2, 25, 'SOFA CARPET', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(362, 'TA09', 2, 38, 'FLOOR TAPE 1\" NETINSIDE', NULL, 'N', 0.00, 'N', 200.00, 200.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(363, 'TA10', 2, 38, 'FLOOR TAPE 2\" NET INSIDE', NULL, 'N', 0.00, 'N', 400.00, 400.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(364, 'TC011', 2, 22, 'TC PREMIUM 9', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 7.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2025-03-30 18:09:33', NULL),
(365, 'TC012', 2, 22, 'TC PREMIUM 10', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(366, 'TC013', 2, 22, 'TC PREMIUM 11', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(367, 'TC014', 2, 22, 'TC PL Sin 54 x 72', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(368, 'TC015', 2, 22, 'TC PL SIN 60 x 90', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(369, 'TC016', 2, 22, 'TC PL SIN 60 X 104', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(370, 'TC017', 2, 22, 'TC PL SIN OVAL 60 X 90', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(371, 'TC018', 2, 22, 'TC PL SIN ROUND', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(372, 'PVC017', 2, 15, 'PVC TRANSLUCENT', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(373, 'HC01', 2, 37, 'Head Cap', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(374, 'T001', 2, 37, 'TEPPETA CLOTH', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(375, 'TAR008', 2, 16, 'TARPAULIN O/BLUE 80GSM', 4, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(376, 'TAR009', 2, 16, 'Tarpaulin 240gsm', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(377, 'BL002', 2, 19, 'Black Polythene 2', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(378, 'C CONE', 2, 23, 'sutli c cone', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(379, 'CAN02', 2, 17, 'CANVAS TENT', 2, 'N', 0.00, 'N', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(380, 'GW137', 2, 13, 'GLASSWOOL BOARD 4 X 2', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(381, 'YM002', 2, 30, 'YOGA Mat 2 eva', 2, 'N', 0.00, 'N', 1300.00, 1170.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(382, 'YM003', 2, 30, 'YOGA Mat other', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(383, 'BM001', 2, 30, 'Baby Mat 4x6', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(384, 'BM002', 2, 30, 'Baby Mat 5x6', 2, 'N', 0.00, 'N', 2500.00, 1750.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(385, 'BM003', 2, 30, 'Baby Mat 6x6', 2, 'N', 0.00, 'N', 2750.00, 1850.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(386, 'TM001', 2, 30, 'TABLE MAT N', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(387, 'TM002', 2, 30, 'TABLE MAT 3D', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(388, 'V002', 2, 18, 'VACUM 7 X 10', NULL, 'N', 1.00, 'N', 22.00, 22.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(389, 'V003', 2, 18, 'VACUM 10 X 14', NULL, 'N', 1.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(390, 'GB005', 1, 18, '5 X 8 GROSERI', NULL, 'N', 0.00, 'N', 0.10, 0.10, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(391, 'TAR044', 2, 16, 'PE TENT 19 X 33', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(392, 'GB006', 2, 18, 'GB 24 X 32', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(393, 'TAR010', 2, 16, 'Tarpolin 150gsm', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(394, 'TAR045', 2, 16, 'PE TENT 10 X15 200GSM', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(395, 'BN001', 2, 35, 'BIRD NET', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(396, 'PC001', 2, 37, 'PVC STRIP CURTAIN', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(397, 'CF007', 2, 28, 'CLING FALCON 12\"', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(398, 'GB007', 2, 18, 'GB 10 X 05', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(399, 'LA005', 2, 32, 'LACE TC ROUND 72\'FABRECK', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(400, 'FL001', 2, 28, 'FALCON 45X600', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(401, 'FL002', 2, 28, 'FALCON 30 X300', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(402, 'TCPL', 2, 22, 'TC POLIESTER 150X180', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(403, 'LC002', 2, 37, 'LACE CURTAIN', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(404, 'FL003', 2, 28, 'falcon 45 x 300', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(405, 'GB008', 2, 25, 'GB 18 X 24', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(406, 'GB009', 2, 25, 'GB 28 X 36', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(407, 'GC001', 2, 27, 'GRASS CARPET 1 mtr', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(408, 'TE006', 2, 20, 'TEEPO BLUE', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(409, 'BC001', 2, 27, 'BELGI Carpet 2.5 x 5', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(410, 'BC002', 2, 27, 'BELGI Carpet 4.5 X6', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(411, 'BC003', 2, 27, 'BELGI Carpet 5 x 7.5', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(412, 'BC005', 2, 27, 'BELGI Carpet 8 x 11', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(413, 'FC02', 2, 27, 'floor carpet Em', NULL, 'N', 0.00, 'N', 6000.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(414, 'FC03', 2, 27, 'Floor Carpet Em/Backing', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(415, 'CC02', 2, 27, 'Grass Carpet 2 mtr', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(416, 'TC03', 2, 41, 'TABLE CLOTH 60 X90', 5, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(417, 'TC019', 2, 22, 'TC EMPOSS', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(418, 'TW006', 1, 23, 'PP TWINE LARGE V', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(419, 'MIS03', 2, 37, 'Round off', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(420, 'TAR046', 2, 16, 'PE TENT 15X20 200GSM', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(421, 'GW022', 2, 13, 'GW BOARD 25X20KG', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(422, 'GB010', 2, 25, 'GB 30 X42', NULL, 'N', 0.00, 'N', 0.10, 0.10, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(423, 'TA11', 1, 38, 'TAPE JUMBO 2\'', NULL, 'N', NULL, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, NULL, 'N', '2024-09-04 17:56:47', '2024-10-06 23:23:04', NULL),
(424, 'TA12', 2, 38, 'TAPE BROWN 2\'', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(425, 'TAP001', 2, 16, 'TAPATA', NULL, 'N', 0.00, 'N', 100.00, 215.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(426, 'TW007', 1, 23, 'PP TWINE LARGE NO2', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(427, 'CP005', 1, 19, 'colour Polythene 36', NULL, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(428, 'TAR011', 2, 20, 'PE TENT 12\'X20 X150GSM', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(429, 'TAR012', 2, 20, 'PE TENT 9X12 X110GSM', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(430, 'TA010', 2, 38, 'Tape Dispenser', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(431, 'TAR047', 2, 16, 'Tarpolin Tent 12x10x140gsm', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(432, 'V004', 2, 18, 'VACCUM BAG 8X10', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(433, 'TAR048', 2, 16, 'Tarpoline Tent 30\'x18\'', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(434, 'TAR049', 2, 16, 'Tarpoline Tent 16.5\'x24\'', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(435, 'CAN03', 2, 17, 'ARMY TENT 17\'X25\'', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(436, 'CAN04', 2, 17, 'ARMY TENT 35\"X25\"', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(437, 'LA006', 2, 32, 'LACE TEEPO 54X30', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(438, 'TE007', 2, 20, 'TEEPO 26\'', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(439, 'GN001', 2, 35, 'Green Net', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(440, 'TE008', 2, 20, 'PVC TEEPO 2\'X3\'', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(441, 'TE009', 2, 20, 'PVC TEEPO 3\'X3\'', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(442, 'CAN05', 2, 17, 'Canvas Cloth 24\'x16\'', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(443, 'PVC018', 2, 15, 'PVC CLEAR FILM 0.30*54\"S', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(444, 'SW001', 2, 37, 'SHOWER CURTAIN', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(445, 'CP003', 2, 19, 'Colour Poly 6\"', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(446, 'TAR050', 2, 16, 'PE TENT 10X10X140GSM', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(447, 'PE047', 2, 16, 'PE TANT 10 X10 X140 GSM', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(448, 'TA006', 2, 38, 'Duct Tape', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-04 17:56:47', '2024-09-04 17:56:47', NULL),
(449, 'TA007', 2, 38, 'Duct Tape euro Pack', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(450, 'PL01', 2, 25, 'Plastic Carpet 3\"', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(451, 'TAR051', 2, 16, 'TARPOLINE TENT 35\'X17\'', 2, 'N', 1.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(452, 'TAR052', 2, 16, 'TARPOLINE TENT 13\'X8\'', 2, 'N', 1.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(453, 'TAR053', 2, 16, 'Tarpolin 10x16x140gsm', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(454, 'TAR054', 2, 16, 'Tarpolin 10x12x140', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(455, 'S001', 2, 29, 'sealer 8inch', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(456, 'S002', 2, 29, 'Sealer 10inch', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(457, 'S003', 2, 29, 'Sealer 12inch', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(458, 'TAR055', 2, 16, 'PE Tent 40x40x110gsm', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(459, 'TAR056', 2, 16, 'PE Tent 25x30x200gsm', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(460, 'BL003', 2, 19, 'Black Guseted Polythene', NULL, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(461, 'AP02', 2, 37, 'APRON Premium', 2, 'N', 0.00, 'N', 1000.00, 700.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(462, 'AP03', 2, 37, 'APRON children', 2, 'N', 0.00, 'N', 400.00, 350.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(463, 'DM02', 2, 25, '1/2Round Ruber mat pre', 2, 'N', NULL, 'N', 1750.00, 1150.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, NULL, 'N', '2024-09-14 18:38:42', '2025-01-11 06:34:21', NULL),
(464, 'DM03', 2, 25, '1/2Round Ruber Normal', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(465, 'DM04', 2, 25, 'Ruber Mat rectengular', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(466, 'DM05', 2, 25, 'Ruber mat Welcome', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(467, 'DM06', 2, 25, 'grass line mat small', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(468, 'DM07', 2, 25, 'grass line mat medium', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(469, 'DM08', 2, 25, 'door mat long pin sm', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(470, 'DM09', 2, 25, 'door mat long pin La', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(471, 'DM10', 2, 25, 'door mat short pin sm', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(472, 'DM11', 2, 25, 'door mat short pin la', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(473, 'DM12', 2, 25, 'ptd Door mat small', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(474, 'DM13', 2, 25, 'ptd door mat medi', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(475, 'DM14', 2, 25, 'ptd door mat lar', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(476, 'DM15', 2, 25, 'normal wool 40 x60', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(477, 'DM16', 2, 25, 'wool soft small', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(478, 'DM17', 2, 25, 'wool soft large', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(479, 'LA007', 2, 32, 'Lace Teepo 34x34', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(480, 'LA008', 2, 32, 'Lace Teepo 24x39', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(481, 'SW002', 2, 37, 'Shower Curtain plain', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(482, 'V005', 2, 18, 'VACCUM BAG 6 X 10', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(483, 'CB001', 2, 18, 'C/BAG 8X12', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(484, 'CB002', 2, 18, 'C/BAG 10X14', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(485, 'CB003', 2, 18, 'C/BAG 12X16', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(486, 'CB004', 2, 18, 'C/BAG 12X20', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(487, 'CB007', 2, 18, 'C/BAG 14X20', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(488, 'GB011', 2, 18, 'GB 36 X 48', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(489, 'AC002', 2, 31, 'A/C Curtain 8x2mm', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(490, 'TAR057', 2, 16, 'PE TENT 20X25X200GSM', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(491, 'WM001', 2, 37, 'WASHING MACHINE CO TOP', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(492, 'WM002', 2, 37, 'WASHING MACHINE CO SIDE', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(493, 'WM003', 2, 37, 'WASHING MACHINE COV DOUBLE', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(494, 'WM004', 2, 37, 'WASHING M COVER REGULAR', 2, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(495, 'AC003', 2, 31, 'AC Curtain 7x2mm', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(496, 'RE002', 2, 26, 'G FOOT', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(497, 'CA002', 2, 27, 'plas carpet drum 3ft', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(498, 'CA003', 2, 27, 'Plas Carpet Needle 3ft', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(499, 'CA004', 2, 27, 'Plas Carpet Square 3ft', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(500, 'CA005', 2, 27, 'Plas Carpet Siczak', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(501, 'AC004', 2, 31, 'AC CURTAIN 12\'X2MM', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:38:42', '2024-09-14 18:38:42', NULL),
(502, 'AC005', 2, 31, 'A/C CURTAIN 8\"X3MM', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(503, 'PE048', 2, 16, 'PE TENT 12X10X200GSM', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(504, 'LA009', 2, 32, 'Lace Tc 64x72', 5, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(505, 'TAR058', 2, 16, 'PE TENT 30X25X110GSM', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(506, 'SW003', 2, 37, 'SHOWER CURTAIN PRINTED', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(507, 'LB001', 2, 18, 'LAMINATED BAG 100X140', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(508, 'LB002', 2, 18, 'LAMINATED BAG 110X170', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(509, 'LB003', 2, 18, 'LAMINATED BAG 130X216', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(510, 'LB004', 2, 18, 'LAMINATED BAG 210X325', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(511, 'AM001', 2, 18, 'ALU METALIZED BAG 180X270', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(512, 'AM002', 2, 18, 'ALU METALIZED BAG 90X140', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(513, 'AM003', 2, 18, 'ALU METALIZED BAG 100X180', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(514, 'AM004', 2, 18, 'ALU METALIZED BAG 210X320', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(515, 'AM005', 2, 18, 'ALU METALIZED BAG 140X210', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(516, 'TA011', 2, 38, 'TAPOLINE TAPE', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(517, 'TAR013', 2, 16, 'Tarpoline 80gsm b/silver', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(518, 'TAR059', 2, 16, 'PE Tent 12x33x200gsm', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(519, 'TC020', 2, 41, 'TC CLOTH 72 X 108', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(520, 'COM01', 2, 25, 'COMENT COVER', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(521, 'S004', 2, 29, 'Sealer 16\"', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(522, 'TAR060', 2, 16, 'PE TENT 10X10X200GSM', 1, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(523, 'V006', 2, 18, 'VACCUM BAG EMBOSS 6X8', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(524, 'V007', 2, 18, 'VACCUM BAG EMBOSS 9X12', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(525, 'V008', 2, 18, 'VACCUM BAG EMPOSE 7X10', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(526, 'V009', 2, 18, 'VACCUM BAG EMPOSE 12X15', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(527, 'KA001', 2, 24, '1/4 REP', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(528, 'K001', 1, 18, '10x14 Kidney cut Bag', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(529, 'K002', 1, 18, '12x16 Kidney Cut Bag', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(530, 'K003', 1, 18, '14x18 Kidney cut Bag', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(531, 'K004', 1, 18, '16x20 Kidney Cut Bag', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(532, 'TE010', 2, 20, 'Teepo 24\"', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(533, 'TE011', 2, 20, 'Teepo 20\'', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(534, 'LA010', 2, 32, 'Lace TC 54\'', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(535, 'GW 023', 2, 13, 'GW Board 8*4*50mm', 2, 'N', 0.00, 'N', 950.00, 800.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(536, 'V010', 2, 18, 'Vaccum Machine', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(537, 'YM004', 2, 30, 'Yoga mat Printed', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 8000.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2025-05-28 07:49:35', NULL),
(538, 'EVA001', 2, 30, 'EVA Puzzle mat', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(539, 'PVC019', 2, 15, 'PVC Clear Film 0.50*54\" S', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(540, 'DM010', 2, 25, 'Rubber Carpet Welcome-L', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(541, 'DM011', 2, 25, 'Rubber Carpet Welcome-S', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(542, 'DM012', 2, 25, 'Rubber Carpet 4x2dot 2', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(543, 'DM013', 2, 25, 'Rubber Carpet Boxmat', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(544, 'DM014', 2, 25, 'Rubber Carpet Diamond Mat-s', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(545, 'DM015', 2, 25, 'Rubber carpet pin', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(546, 'DM016', 2, 25, 'Rubber Carpet pin-L', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(547, 'DM017', 2, 25, 'Rubber Carpet pin xl', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(548, 'DM018', 2, 25, 'Rubber Carpet Rialalto -L', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(549, 'DM019', 2, 25, 'Rubber Carpet Honey Comp -M', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(550, 'DM020', 2, 25, 'Rubber Carpet honey Comp-S', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(551, 'DM021', 2, 25, 'Rubber Carpet Stud Flower', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(552, 'DM022', 2, 25, 'Rubber Carpet Stud Home', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(553, 'TE012', 2, 20, 'Teepo Gold Table Mat', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(554, 'TE013', 2, 20, 'Teepo Gold Small', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(555, 'PTD003', 2, 33, 'Printed Virgin', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(556, 'PVC020', 2, 15, 'pvc Clear Film 6\' 15(S)', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(557, 'TAR061', 2, 16, 'PE TENT 25X30X220GSM', 2, 'N', 0.00, 'Y', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(558, 'LA011', 2, 32, 'LACE TC 60X90 OBLONG', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(559, 'AS002', 2, 30, 'ANTISLIP MAT LARGE', 6, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(560, 'MU001', 2, 27, 'Mussalla Normal', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(561, 'MU002', 2, 27, 'Mussalla Printed', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(562, 'MU003', 2, 27, 'Mussalla Empose', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(563, 'EX002', 2, 25, 'excibition Stripe Carpet', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(564, 'EX003', 2, 25, 'Excibition Design Carpet', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(565, 'EX004', 2, 25, 'Excibition Printed Carpet', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(566, 'MU004', 2, 27, 'MUZELLA EMBOSS PRINTED', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(567, 'CT001', 2, 37, 'CABLE TIE 16', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(568, 'RW062', 2, 14, 'ROCKWOOL BLANKET 1.2M X 3M', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(569, 'TAR062', 2, 16, 'PE TENT 10X12X110GSM', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(570, 'TAR063', 2, 16, 'PE TENT 50\'X27\'X160GSM', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(571, 'AP04', 2, 37, 'APRON FULL', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(572, 'FC04', 2, 27, 'Floor carpet-Global', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(573, 'V011', 2, 18, 'Velvet Cloth Black', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(574, 'SW004', 2, 37, 'Shower curtain Emboss', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(575, 'RE003', 2, 27, 'Red Carpet', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(576, 'PE049', 2, 16, 'PE TENT 10X12X140GSM', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(577, 'TAR064', 2, 16, 'Tarpoline 10x15 140gsm', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL);
INSERT INTO `products` (`id`, `code`, `type`, `group_id`, `name`, `unit_id`, `is_pack`, `fraction`, `is_weight`, `retail_price`, `wholesale_price`, `reorder_level`, `reorder_quantity`, `purchase_rate`, `avr_cost`, `is_vat`, `vat_percentage`, `is_nbt`, `is_size`, `created_at`, `updated_at`, `deleted_at`) VALUES
(578, 'TAR065', 2, 16, 'PE TENT 25X25 200GSM', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(579, 'BC006', 2, 27, 'Belgiyam Carpet 4x6', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(580, 'BC007', 2, 27, 'Belgiyam Carpet 5x7', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(581, 'AC006', 2, 31, 'A/C Curtain 12x3', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(582, 'K005', 1, 18, '8x12 Kidney Bag', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(583, 'FL004', 2, 28, 'Falcon 12x300', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(584, 'FL005', 2, 28, 'Falcon 18x300', NULL, 'N', 0.00, 'N', 1.00, 1.00, 0.00, 0.00, 0.00, 0.00, 'N', 0.00, 'N', 'N', '2024-09-14 18:55:14', '2024-09-14 18:55:14', NULL),
(585, 'GA-BAG-18-18', 1, 3, 'Garbage Bag 18 * 18 Titan', NULL, 'N', NULL, 'N', 7.00, 6.00, 0.00, 0.00, 4.00, 0.00, 'N', 0.00, NULL, 'N', '2024-10-06 23:32:31', '2024-10-06 23:33:42', NULL),
(586, '2\'-PP', 1, 7, '2\'  PP Film', 4, 'N', NULL, 'N', 950.00, 900.00, 0.00, 0.00, 800.00, 0.00, 'N', 0.00, NULL, 'N', '2024-10-06 23:46:01', '2024-10-06 23:46:01', NULL),
(587, '24-PP-F', 1, 7, '24\" PP Film', 4, 'N', NULL, 'N', 690.00, 650.00, 0.00, 0.00, 610.00, 0.00, 'N', 0.00, NULL, 'N', '2024-10-06 23:47:24', '2024-10-06 23:47:24', NULL),
(588, 'PVC-SK-400', 1, 4, 'PVC Shrink Film 400mm-Real-01', 4, 'N', NULL, 'N', 850.00, 800.00, 0.00, 0.00, 785.00, 0.00, 'N', 0.00, NULL, 'N', '2024-10-07 00:36:31', '2024-10-07 00:36:31', NULL),
(589, 'PVC-SK-450', 1, 4, 'PVC Shrink Film 450mm-Real-03', 4, 'N', NULL, 'N', 850.00, 800.00, 0.00, 0.00, 785.00, 0.00, 'N', 0.00, NULL, 'N', '2024-10-07 00:38:08', '2024-10-07 00:38:08', NULL),
(590, 'PVC-SK-550', 1, 4, 'PVC Shrink Film 550mm-Real-03', 4, 'N', NULL, 'N', 850.00, 800.00, 0.00, 0.00, 785.00, 0.00, 'N', 0.00, NULL, 'N', '2024-10-07 00:38:55', '2024-10-07 00:38:55', NULL),
(591, 'GW001-DI', 1, 11, 'Glass Wool BLA 1\"T-16DI-20MM', 2, 'N', NULL, 'N', 625.00, 620.00, 0.00, 0.00, 614.41, 0.00, 'N', 0.00, NULL, 'N', '2024-10-07 00:54:36', '2024-10-07 00:54:36', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_stocks`
--

CREATE TABLE `product_stocks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `store_id` int(10) UNSIGNED NOT NULL,
  `qty_available` decimal(20,2) DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_stocks`
--

INSERT INTO `product_stocks` (`id`, `product_id`, `store_id`, `qty_available`, `created_at`, `updated_at`) VALUES
(1, 116, 3, 10.00, '2025-05-28 07:49:35', '2025-05-28 07:49:35'),
(2, 537, 3, 20.00, '2025-05-28 07:49:35', '2025-05-28 07:49:35');

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `id` int(10) UNSIGNED NOT NULL,
  `is_direct` int(10) DEFAULT 0,
  `import_id` int(10) UNSIGNED DEFAULT NULL,
  `main_status` enum('received','pending','ordered','draft') NOT NULL DEFAULT 'received',
  `status` enum('open_stock','return','local','docs','non_purchase') NOT NULL,
  `transaction_date` datetime NOT NULL,
  `delivery_date` date DEFAULT NULL,
  `payment_status` enum('paid','due','partial') DEFAULT NULL,
  `invoice_no` varchar(20) DEFAULT NULL,
  `purchase_no` varchar(20) DEFAULT NULL,
  `debit_type` varchar(2) DEFAULT NULL,
  `type` varchar(191) DEFAULT NULL,
  `purchase_type` varchar(2) DEFAULT NULL,
  `account_type` varchar(2) DEFAULT NULL,
  `account_id` int(10) UNSIGNED DEFAULT NULL,
  `vat_type` varchar(20) DEFAULT NULL,
  `final_total` decimal(20,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(8,2) NOT NULL DEFAULT 0.00,
  `tax_id` int(10) UNSIGNED DEFAULT NULL,
  `discount_amount` decimal(20,2) DEFAULT NULL,
  `discount_type` varchar(191) NOT NULL DEFAULT 'percentage',
  `doc` varchar(191) DEFAULT NULL,
  `document_one` varchar(191) DEFAULT NULL,
  `created_by` int(10) UNSIGNED NOT NULL,
  `supplier_image` varchar(191) DEFAULT NULL,
  `reciver_image` varchar(191) DEFAULT NULL,
  `purchase_id` int(10) UNSIGNED DEFAULT NULL,
  `old_purchase_no` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`id`, `is_direct`, `import_id`, `main_status`, `status`, `transaction_date`, `delivery_date`, `payment_status`, `invoice_no`, `purchase_no`, `debit_type`, `type`, `purchase_type`, `account_type`, `account_id`, `vat_type`, `final_total`, `tax_amount`, `tax_id`, `discount_amount`, `discount_type`, `doc`, `document_one`, `created_by`, `supplier_image`, `reciver_image`, `purchase_id`, `old_purchase_no`, `created_at`, `updated_at`) VALUES
(1, 0, NULL, 'received', 'local', '2025-03-17 12:00:00', '2025-03-25', 'due', '0001', '001', 'V', NULL, NULL, NULL, 913, NULL, -9000.00, 0.00, NULL, 700.00, 'percentage', NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-03-17 02:43:21', '2025-03-25 13:26:24'),
(2, 0, NULL, 'draft', 'local', '2025-03-17 12:00:00', NULL, 'due', '123', '456', 'V', NULL, NULL, NULL, 913, NULL, 58410.00, 8910.00, 1, 500.00, 'fixed', NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-03-17 06:28:53', '2025-03-17 06:28:53'),
(3, 0, NULL, 'received', 'return', '2025-03-28 12:00:00', NULL, 'paid', NULL, 'PR/2025-0001', NULL, NULL, NULL, NULL, 913, NULL, 600.00, 0.00, NULL, NULL, 'percentage', NULL, NULL, 1, NULL, NULL, 1, '001', '2025-03-28 08:40:31', '2025-03-28 08:40:31'),
(4, 0, NULL, 'draft', 'local', '2025-03-29 12:00:00', NULL, 'due', NULL, 'PO/2025-0003', NULL, NULL, NULL, NULL, 911, NULL, 4400.00, 0.00, NULL, 0.00, 'percentage', NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-03-29 16:52:24', '2025-03-29 16:52:24'),
(5, 0, NULL, 'draft', 'local', '2025-03-29 12:00:00', NULL, 'due', NULL, 'PO/2025-0003', NULL, NULL, NULL, NULL, 911, NULL, 4400.00, 0.00, NULL, 0.00, 'percentage', NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-03-29 16:54:19', '2025-03-29 16:54:19'),
(6, 0, NULL, 'received', 'local', '1970-01-01 12:00:00', '2025-03-30', 'paid', '2025-0006', 'PO/2025-0005', NULL, NULL, NULL, NULL, 911, NULL, 82588.20, 12598.20, 1, 10.00, 'fixed', NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-03-30 09:21:39', '2025-04-01 01:19:28'),
(8, 0, NULL, 'received', 'open_stock', '2025-04-07 12:00:57', NULL, 'due', NULL, 'OS/2025-0001', NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, NULL, 0.00, 'percentage', NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-04-06 18:30:57', '2025-04-06 18:30:57'),
(9, 1, NULL, 'received', 'open_stock', '2025-05-21 07:59:00', NULL, 'due', NULL, 'OS/2025-0002', NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, NULL, 0.00, 'percentage', NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-05-21 02:29:00', '2025-05-21 02:29:00'),
(10, 0, NULL, 'received', 'open_stock', '2025-05-28 01:19:35', NULL, 'due', NULL, 'OS/2025-0003', NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, NULL, 0.00, 'percentage', NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-05-28 07:49:35', '2025-05-28 07:49:35'),
(11, 0, NULL, 'received', 'open_stock', '2025-05-28 06:55:59', NULL, 'due', NULL, 'OS/2025-0004', NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, NULL, 0.00, 'percentage', NULL, NULL, 1, NULL, NULL, NULL, NULL, '2025-05-28 13:25:59', '2025-05-28 13:25:59');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_documents`
--

CREATE TABLE `purchase_documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `purchase_id` int(10) UNSIGNED NOT NULL,
  `docs` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_lines`
--

CREATE TABLE `purchase_lines` (
  `id` int(10) UNSIGNED NOT NULL,
  `transaction_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `store_id` int(10) UNSIGNED NOT NULL,
  `quantity` decimal(20,2) DEFAULT 0.00,
  `umo` varchar(191) DEFAULT NULL,
  `width` decimal(20,2) DEFAULT NULL,
  `unit_id` int(10) UNSIGNED DEFAULT NULL,
  `exchange_rate` decimal(20,2) DEFAULT NULL,
  `size` decimal(20,2) DEFAULT NULL,
  `gage` decimal(20,2) DEFAULT NULL,
  `tax_id` int(10) UNSIGNED DEFAULT NULL,
  `tax_amount` decimal(20,2) DEFAULT NULL,
  `rate` decimal(20,2) DEFAULT 0.00,
  `rate_inc_tax` decimal(20,2) DEFAULT NULL,
  `pack_qty` decimal(20,2) DEFAULT 0.00,
  `amount` decimal(20,2) DEFAULT 0.00,
  `is_return` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_lines`
--

INSERT INTO `purchase_lines` (`id`, `transaction_id`, `product_id`, `store_id`, `quantity`, `umo`, `width`, `unit_id`, `exchange_rate`, `size`, `gage`, `tax_id`, `tax_amount`, `rate`, `rate_inc_tax`, `pack_qty`, `amount`, `is_return`, `created_at`, `updated_at`) VALUES
(1, 10, 116, 3, 10.00, NULL, NULL, 2, 1.00, NULL, NULL, NULL, 0.00, 700.00, 700.00, 0.00, 7000.00, 0, '2025-05-28 07:49:35', '2025-05-28 07:49:35'),
(2, 10, 537, 3, 20.00, NULL, NULL, 2, 1.00, NULL, NULL, NULL, 0.00, 8000.00, 8000.00, 0.00, 160000.00, 0, '2025-05-28 07:49:35', '2025-05-28 07:49:35'),
(3, 11, 117, 1, 10.00, NULL, NULL, 4, 1.00, NULL, NULL, NULL, NULL, 900.00, 900.00, 0.00, 9000.00, 0, '2025-05-28 13:25:59', '2025-05-28 13:25:59'),
(4, 11, 303, 1, 50.00, NULL, NULL, 4, 1.00, NULL, NULL, NULL, NULL, 90.00, 90.00, 0.00, 4500.00, 0, '2025-05-28 13:25:59', '2025-05-28 13:25:59');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_return_lines`
--

CREATE TABLE `purchase_return_lines` (
  `id` int(10) UNSIGNED NOT NULL,
  `transaction_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(20,2) DEFAULT NULL,
  `removed_purchase_line` int(10) UNSIGNED NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `representatives`
--

CREATE TABLE `representatives` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(191) DEFAULT NULL,
  `name` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `representatives`
--

INSERT INTO `representatives` (`id`, `code`, `name`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '001', 'General', '2024-08-27 05:57:07', '2024-08-27 05:57:07', NULL),
(2, '002', 'PRIMO', '2024-08-27 05:57:07', '2024-08-27 05:57:07', NULL),
(3, 'BABU', 'PATHMANATHAN', '2024-08-27 05:57:07', '2024-08-27 05:57:07', NULL),
(4, 'PJR', 'JEYARAJAN', '2024-08-27 05:57:07', '2024-08-27 05:57:07', NULL),
(5, 'SHA', 'SHANMUGAM', '2024-08-27 05:57:07', '2024-08-27 05:57:07', NULL),
(6, 'SOMU', 'SOMASUNDARAM', '2024-08-27 05:57:07', '2024-08-27 05:57:07', NULL),
(7, 'PRA', 'PRATHEEP', '2024-08-27 05:57:07', '2024-08-27 05:57:07', NULL),
(8, 'KUMAR', 'SIVAKUMAR', '2024-08-27 05:57:07', '2024-08-27 05:57:07', NULL),
(9, 'SUNDER', 'SUNDER', '2024-08-27 05:57:07', '2024-08-27 05:57:07', NULL),
(10, 'RAJES', 'RAJESWARAN', '2024-08-27 05:57:07', '2024-08-27 05:57:07', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `retail_stocks`
--

CREATE TABLE `retail_stocks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `store_id` int(10) UNSIGNED NOT NULL,
  `qty_available` decimal(20,2) DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `retail_stocks`
--

INSERT INTO `retail_stocks` (`id`, `product_id`, `store_id`, `qty_available`, `created_at`, `updated_at`) VALUES
(1, 117, 1, 1000.00, '2025-05-28 13:25:59', '2025-05-28 13:25:59'),
(2, 303, 1, 50.00, '2025-05-28 13:25:59', '2025-05-28 13:25:59');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `guard_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'web', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sale_return_lines`
--

CREATE TABLE `sale_return_lines` (
  `id` int(10) UNSIGNED NOT NULL,
  `transaction_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(20,2) DEFAULT NULL,
  `removed_sale_line` int(10) UNSIGNED NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sizes`
--

CREATE TABLE `sizes` (
  `id` int(10) UNSIGNED NOT NULL,
  `size` decimal(20,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stores`
--

CREATE TABLE `stores` (
  `id` int(10) UNSIGNED NOT NULL,
  `store_no` varchar(10) DEFAULT NULL,
  `name` varchar(200) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `department` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stores`
--

INSERT INTO `stores` (`id`, `store_no`, `name`, `address`, `contact_person`, `phone`, `department`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '01', 'FACTORY', NULL, NULL, NULL, NULL, '2024-09-18 05:58:41', '2024-09-18 05:58:41', NULL),
(2, '02', 'WOLFENDHALL STREET', NULL, NULL, NULL, NULL, '2024-09-18 05:58:41', '2024-09-18 05:58:41', NULL),
(3, '03', 'MAIN STREET', NULL, NULL, NULL, NULL, '2024-09-18 05:58:41', '2024-09-18 05:58:41', NULL),
(4, '04', 'Prince of Wales Stores', NULL, NULL, NULL, NULL, '2024-09-18 05:58:41', '2024-09-18 05:58:41', NULL),
(5, '05', 'Premier Stores', NULL, NULL, NULL, NULL, '2024-09-18 05:58:41', '2024-09-18 05:58:41', NULL),
(6, '06', 'Wolfendhall Street Stores', NULL, NULL, NULL, NULL, '2024-09-18 05:58:41', '2024-09-18 05:58:41', NULL),
(7, '07', 'NMW', NULL, NULL, NULL, NULL, '2024-09-18 05:58:41', '2024-09-18 05:58:41', NULL),
(8, '09', 'manufacturing', NULL, NULL, NULL, NULL, '2024-09-18 05:58:41', '2024-09-18 05:58:41', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `taxes`
--

CREATE TABLE `taxes` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `tax_amount` decimal(8,2) NOT NULL DEFAULT 0.00,
  `type` varchar(10) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `taxes`
--

INSERT INTO `taxes` (`id`, `name`, `tax_amount`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Vat', 18.00, 'exclude', '2024-10-07 00:41:21', '2024-10-07 00:41:21', NULL),
(2, 'SVat', 5.00, 'exclude', '2024-10-07 00:41:21', '2024-10-07 00:41:21', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(10) UNSIGNED NOT NULL,
  `entry_no` varchar(100) DEFAULT NULL,
  `store_id` int(10) UNSIGNED DEFAULT NULL,
  `type` enum('manufacture','stock','sell','deliver_note','sell_return') NOT NULL,
  `order_type` varchar(191) DEFAULT NULL,
  `is_direct_sale` int(11) NOT NULL DEFAULT 0,
  `payment_status` enum('paid','partial','due') NOT NULL,
  `status` enum('received','pending','ordered','draft','final') NOT NULL,
  `transaction_date` datetime NOT NULL,
  `invoice_no` varchar(20) DEFAULT NULL,
  `quotation_no` varchar(20) DEFAULT NULL,
  `bill_no` varchar(20) DEFAULT NULL,
  `credit_type` varchar(2) DEFAULT NULL,
  `sale_type` varchar(2) DEFAULT NULL,
  `account_type` varchar(2) DEFAULT NULL,
  `account_id` int(10) UNSIGNED DEFAULT NULL,
  `customer_no` varchar(12) DEFAULT NULL,
  `staff_id` int(10) UNSIGNED DEFAULT NULL,
  `rep_id` int(10) UNSIGNED DEFAULT NULL,
  `vat_type` varchar(2) DEFAULT NULL,
  `tax_before_total` decimal(8,2) NOT NULL DEFAULT 0.00,
  `final_total` decimal(8,2) NOT NULL DEFAULT 0.00,
  `tax_id` int(10) UNSIGNED DEFAULT NULL,
  `tax_amount` decimal(8,2) NOT NULL DEFAULT 0.00,
  `discount_type` varchar(191) NOT NULL DEFAULT 'percentage',
  `discount` decimal(8,2) NOT NULL DEFAULT 0.00,
  `doc` varchar(191) DEFAULT NULL,
  `created_by` int(10) UNSIGNED NOT NULL,
  `supplier_image` varchar(191) DEFAULT NULL,
  `reciver_image` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `purchase_order_no` varchar(191) DEFAULT NULL,
  `m_aod_no` varchar(191) DEFAULT NULL,
  `parent_id` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `entry_no`, `store_id`, `type`, `order_type`, `is_direct_sale`, `payment_status`, `status`, `transaction_date`, `invoice_no`, `quotation_no`, `bill_no`, `credit_type`, `sale_type`, `account_type`, `account_id`, `customer_no`, `staff_id`, `rep_id`, `vat_type`, `tax_before_total`, `final_total`, `tax_id`, `tax_amount`, `discount_type`, `discount`, `doc`, `created_by`, `supplier_image`, `reciver_image`, `created_at`, `updated_at`, `purchase_order_no`, `m_aod_no`, `parent_id`) VALUES
(1, '25-000001', NULL, 'sell', 'Take away', 1, 'paid', 'final', '2025-05-29 16:26:34', '25-000001', NULL, '000001', NULL, NULL, NULL, 1, '0111264774', 1, NULL, 'N', 0.00, 0.00, NULL, 0.00, 'percentage', 0.00, NULL, 1, NULL, NULL, '2025-05-29 10:51:20', '2025-05-29 10:56:34', NULL, NULL, NULL),
(2, '25-000002', NULL, 'sell', 'Take away', 1, 'paid', 'final', '2025-05-29 16:32:51', '25-000002', NULL, '000002', NULL, NULL, NULL, 1, '0111264774', 1, NULL, 'N', 0.00, 900.00, NULL, 0.00, 'percentage', 0.00, NULL, 1, NULL, NULL, '2025-05-29 10:57:39', '2025-05-29 11:02:51', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `transaction_payments`
--

CREATE TABLE `transaction_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('sell','local','docs') NOT NULL,
  `transaction_id` int(10) UNSIGNED NOT NULL,
  `payment_ref_no` varchar(191) NOT NULL,
  `ref_no` varchar(191) DEFAULT NULL,
  `amount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `method` enum('cash','card','cheque','bank_transfer','other') NOT NULL,
  `card_transaction_number` varchar(191) DEFAULT NULL,
  `card_number` varchar(191) DEFAULT NULL,
  `card_type` enum('visa','master') DEFAULT NULL,
  `card_holder_name` varchar(191) DEFAULT NULL,
  `card_month` varchar(191) DEFAULT NULL,
  `card_year` varchar(191) DEFAULT NULL,
  `card_security` varchar(5) DEFAULT NULL,
  `cheque_number` varchar(191) DEFAULT NULL,
  `cheque_due_date` date DEFAULT NULL,
  `cheque_issued_date` date DEFAULT NULL,
  `bank_account_number` varchar(191) DEFAULT NULL,
  `paid_on` date DEFAULT NULL,
  `payment_for` int(10) UNSIGNED DEFAULT NULL,
  `created_by` int(10) UNSIGNED NOT NULL,
  `note` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaction_payments`
--

INSERT INTO `transaction_payments` (`id`, `type`, `transaction_id`, `payment_ref_no`, `ref_no`, `amount`, `method`, `card_transaction_number`, `card_number`, `card_type`, `card_holder_name`, `card_month`, `card_year`, `card_security`, `cheque_number`, `cheque_due_date`, `cheque_issued_date`, `bank_account_number`, `paid_on`, `payment_for`, `created_by`, `note`, `created_at`, `updated_at`) VALUES
(1, 'sell', 1, 'TP2025/4504', NULL, 90.00, 'cash', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, '2025-05-29 10:52:34', '2025-05-29 10:52:34'),
(2, 'sell', 1, 'TP2025/1527', NULL, 0.00, 'cash', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, '2025-05-29 10:56:34', '2025-05-29 10:56:34'),
(3, 'sell', 2, 'TP2025/7161', NULL, 900.00, 'cash', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, '2025-05-29 11:02:47', '2025-05-29 11:02:47'),
(4, 'sell', 2, 'TP2025/5952', NULL, 900.00, 'cash', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, '2025-05-29 11:02:51', '2025-05-29 11:02:51');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_sell_lines`
--

CREATE TABLE `transaction_sell_lines` (
  `id` int(10) UNSIGNED NOT NULL,
  `transaction_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `store_id` int(10) UNSIGNED NOT NULL,
  `unit_id` int(10) UNSIGNED DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `pack_count` int(11) DEFAULT NULL,
  `unit_price` decimal(20,2) DEFAULT NULL COMMENT 'Sell price excluding tax',
  `line_total` decimal(20,2) DEFAULT NULL,
  `item_tax` decimal(20,2) DEFAULT NULL COMMENT 'Tax for one quantity',
  `discount` decimal(20,2) DEFAULT 0.00,
  `parent_id` int(10) UNSIGNED DEFAULT NULL,
  `is_return` int(11) NOT NULL DEFAULT 0,
  `is_deliver` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaction_sell_lines`
--

INSERT INTO `transaction_sell_lines` (`id`, `transaction_id`, `product_id`, `store_id`, `unit_id`, `quantity`, `pack_count`, `unit_price`, `line_total`, `item_tax`, `discount`, `parent_id`, `is_return`, `is_deliver`, `created_at`, `updated_at`) VALUES
(1, 1, 303, 1, NULL, 1, NULL, 0.00, 0.00, 0.00, 0.00, NULL, 0, 0, '2025-05-29 10:51:20', '2025-05-29 10:56:34'),
(2, 2, 117, 1, NULL, 1, NULL, 900.00, 900.00, 0.00, 0.00, NULL, 0, 0, '2025-05-29 10:57:39', '2025-05-29 11:02:51');

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(191) DEFAULT NULL,
  `description` varchar(191) DEFAULT NULL,
  `parent_id` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `code`, `description`, `parent_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'kg', 'Kilo', NULL, '2024-09-02 00:10:45', '2024-09-02 00:10:45', NULL),
(2, 'NOS', 'Nose', NULL, '2024-09-02 00:11:01', '2024-09-02 19:46:25', NULL),
(3, 'Y', 'Yard', NULL, '2024-09-02 00:11:19', '2024-09-02 00:11:19', NULL),
(4, 'ROLL', 'Roll', NULL, '2024-09-02 02:56:08', '2024-09-02 02:56:08', NULL),
(5, 'PCS', 'Pices', NULL, '2024-09-02 19:46:07', '2024-09-02 19:46:07', NULL),
(6, 'ME', 'Meter', NULL, '2024-09-02 19:47:54', '2024-09-02 19:47:54', NULL),
(7, 'BOX', 'Boxes', NULL, '2024-09-03 21:06:39', '2024-09-03 21:06:39', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `surname` varchar(191) NOT NULL,
  `first_name` varchar(191) NOT NULL,
  `last_name` varchar(191) DEFAULT NULL,
  `username` varchar(191) NOT NULL,
  `email` varchar(191) DEFAULT NULL,
  `password` varchar(191) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `surname`, `first_name`, `last_name`, `username`, `email`, `password`, `remember_token`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Mr', 'Admin', NULL, 'demo', NULL, '$2y$10$ek4uDQks7vo1pxDot4aWOuSSolkDXAbhOL04hoMYFbm4EwybYjFEu', NULL, 1, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `banks`
--
ALTER TABLE `banks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `businesses`
--
ALTER TABLE `businesses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `businesses_business_code_unique` (`business_code`);

--
-- Indexes for table `contact_ledgers`
--
ALTER TABLE `contact_ledgers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `credit_cards`
--
ALTER TABLE `credit_cards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `credit_types`
--
ALTER TABLE `credit_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `currencies`
--
ALTER TABLE `currencies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `debit_types`
--
ALTER TABLE `debit_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `delivery_note_lines`
--
ALTER TABLE `delivery_note_lines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `gages`
--
ALTER TABLE `gages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `general_ledgers`
--
ALTER TABLE `general_ledgers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `groups`
--
ALTER TABLE `groups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `imports`
--
ALTER TABLE `imports`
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
-- Indexes for table `oauth_access_tokens`
--
ALTER TABLE `oauth_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_access_tokens_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_auth_codes`
--
ALTER TABLE `oauth_auth_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_auth_codes_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_clients`
--
ALTER TABLE `oauth_clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_clients_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `oauth_refresh_tokens`
--
ALTER TABLE `oauth_refresh_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_refresh_tokens_access_token_id_index` (`access_token_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_stocks`
--
ALTER TABLE `product_stocks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_documents`
--
ALTER TABLE `purchase_documents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_lines`
--
ALTER TABLE `purchase_lines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_return_lines`
--
ALTER TABLE `purchase_return_lines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `representatives`
--
ALTER TABLE `representatives`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `retail_stocks`
--
ALTER TABLE `retail_stocks`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `sale_return_lines`
--
ALTER TABLE `sale_return_lines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sizes`
--
ALTER TABLE `sizes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stores`
--
ALTER TABLE `stores`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `taxes`
--
ALTER TABLE `taxes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaction_payments`
--
ALTER TABLE `transaction_payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaction_sell_lines`
--
ALTER TABLE `transaction_sell_lines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `banks`
--
ALTER TABLE `banks`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `businesses`
--
ALTER TABLE `businesses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_ledgers`
--
ALTER TABLE `contact_ledgers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=914;

--
-- AUTO_INCREMENT for table `credit_cards`
--
ALTER TABLE `credit_cards`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `credit_types`
--
ALTER TABLE `credit_types`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `currencies`
--
ALTER TABLE `currencies`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=137;

--
-- AUTO_INCREMENT for table `debit_types`
--
ALTER TABLE `debit_types`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `delivery_note_lines`
--
ALTER TABLE `delivery_note_lines`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gages`
--
ALTER TABLE `gages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `general_ledgers`
--
ALTER TABLE `general_ledgers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `groups`
--
ALTER TABLE `groups`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `imports`
--
ALTER TABLE `imports`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `oauth_clients`
--
ALTER TABLE `oauth_clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=592;

--
-- AUTO_INCREMENT for table `product_stocks`
--
ALTER TABLE `product_stocks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `purchase_documents`
--
ALTER TABLE `purchase_documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchase_lines`
--
ALTER TABLE `purchase_lines`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `purchase_return_lines`
--
ALTER TABLE `purchase_return_lines`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `representatives`
--
ALTER TABLE `representatives`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `retail_stocks`
--
ALTER TABLE `retail_stocks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sale_return_lines`
--
ALTER TABLE `sale_return_lines`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sizes`
--
ALTER TABLE `sizes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stores`
--
ALTER TABLE `stores`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `taxes`
--
ALTER TABLE `taxes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transaction_payments`
--
ALTER TABLE `transaction_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `transaction_sell_lines`
--
ALTER TABLE `transaction_sell_lines`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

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
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
