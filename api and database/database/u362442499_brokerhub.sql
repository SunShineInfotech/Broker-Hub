-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 22, 2026 at 05:35 PM
-- Server version: 12.3.4-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u362442499_brokerhub`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_amenity`
--

CREATE TABLE `tbl_amenity` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(60) NOT NULL,
  `icon` varchar(40) DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_amenity`
--

INSERT INTO `tbl_amenity` (`id`, `name`, `icon`, `status`, `is_deleted`, `deleted_at`) VALUES
(1, 'Lift', NULL, 1, 1, NULL),
(2, 'Parking', NULL, 1, 1, NULL),
(3, 'Garden', NULL, 1, 1, NULL),
(4, 'Gym', NULL, 1, 1, NULL),
(5, 'Club House', NULL, 1, 1, NULL),
(6, 'CCTV', NULL, 1, 1, NULL),
(7, 'Power Backup', NULL, 1, 1, NULL),
(8, 'Swimming Pool', NULL, 1, 1, NULL),
(9, 'Kids Play Area', NULL, 1, 1, NULL),
(10, 'Security', NULL, 1, 1, NULL),
(11, 'WiFi', NULL, 1, 1, NULL),
(12, 'AC', NULL, 1, 1, NULL),
(13, 'Laundry', NULL, 1, 1, NULL),
(14, 'Housekeeping', NULL, 1, 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_area`
--

CREATE TABLE `tbl_area` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `state_id` bigint(20) UNSIGNED NOT NULL,
  `city_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `pincode` varchar(6) DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_area`
--

INSERT INTO `tbl_area` (`id`, `state_id`, `city_id`, `name`, `pincode`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`, `is_deleted`) VALUES
(1, 1, 1, 'Satellite', '380015', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:19', 1),
(2, 1, 1, 'Bopal', '380058', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(3, 1, 1, 'South Bopal', '380058', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(4, 1, 1, 'Ghuma', '380058', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(5, 1, 1, 'Shela', '380058', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(6, 1, 1, 'Vastrapur', '380015', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(7, 1, 1, 'Bodakdev', '380054', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(8, 1, 1, 'Prahlad Nagar', '380015', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(9, 1, 1, 'Thaltej', '380059', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(10, 1, 1, 'SG Highway', '380054', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(11, 1, 1, 'Chandkheda', '382424', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(12, 1, 1, 'Motera', '380005', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(13, 1, 1, 'Sabarmati', '380005', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(14, 1, 1, 'Navrangpura', '380009', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(15, 1, 1, 'Ellisbridge', '380006', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(16, 1, 1, 'Paldi', '380007', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(17, 1, 1, 'Maninagar', '380008', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(18, 1, 1, 'Vatva', '382445', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(19, 1, 1, 'Naroda', '382330', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(20, 1, 1, 'Nikol', '382350', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(21, 1, 1, 'Odhav', '382415', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(22, 1, 1, 'Bapunagar', '380024', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(23, 1, 1, 'Gota', '382481', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(24, 1, 1, 'Tragad', '382470', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(25, 1, 1, 'Jagatpur', '382470', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(26, 1, 1, 'Science City', '380060', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(27, 1, 1, 'Sola', '380060', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(28, 1, 1, 'Vaishnodevi Circle', '382421', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(29, 1, 1, 'Ranip', '382480', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(30, 1, 1, 'New Ranip', '382470', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(31, 1, 1, 'Zundal', '382421', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(32, 1, 1, 'Chandlodiya', '382481', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(33, 1, 1, 'Ghatlodia', '380061', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(34, 1, 1, 'Memnagar', '380052', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(35, 1, 1, 'Ambawadi', '380015', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(36, 1, 1, 'Gurukul', '380052', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(37, 1, 1, 'Makarba', '380051', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(38, 1, 1, 'Vejalpur', '380051', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(39, 1, 1, 'Jivraj Park', '380051', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(40, 1, 1, 'Vasna', '380007', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(41, 1, 1, 'Sarkhej', '382210', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(42, 1, 1, 'Shilaj', '380059', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(43, 1, 1, 'Ghodasar', '380050', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(44, 1, 1, 'Isanpur', '382443', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(45, 1, 1, 'Vastral', '382418', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(46, 1, 1, 'Ramol', '382449', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(47, 1, 1, 'Khokhra', '380008', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(48, 1, 1, 'CTM', '380026', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(49, 1, 1, 'Hathijan', '382440', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(50, 1, 1, 'Lambha', '382405', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(51, 1, 1, 'Aslali', '382427', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(52, 1, 1, 'Barejadi', '382425', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(53, 1, 1, 'Sanand', '382110', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(54, 1, 1, 'Changodar', '382213', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1),
(55, 1, 1, 'Moraiya', '382213', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:35', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_attendance`
--

CREATE TABLE `tbl_attendance` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `work_date` date NOT NULL,
  `check_in_at` datetime DEFAULT NULL,
  `check_in_lat` decimal(10,7) DEFAULT NULL,
  `check_in_lng` decimal(10,7) DEFAULT NULL,
  `check_in_image` text DEFAULT NULL,
  `lunch1_start_at` datetime DEFAULT NULL,
  `lunch1_start_lat` decimal(10,7) DEFAULT NULL,
  `lunch1_start_lng` decimal(10,7) DEFAULT NULL,
  `lunch1_start_image` text DEFAULT NULL,
  `lunch1_stop_at` datetime DEFAULT NULL,
  `lunch1_stop_lat` decimal(10,7) DEFAULT NULL,
  `lunch1_stop_lng` decimal(10,7) DEFAULT NULL,
  `lunch1_stop_image` text DEFAULT NULL,
  `lunch2_start_at` datetime DEFAULT NULL,
  `lunch2_start_lat` decimal(10,7) DEFAULT NULL,
  `lunch2_start_lng` decimal(10,7) DEFAULT NULL,
  `lunch2_start_image` text DEFAULT NULL,
  `lunch2_stop_at` datetime DEFAULT NULL,
  `lunch2_stop_lat` decimal(10,7) DEFAULT NULL,
  `lunch2_stop_lng` decimal(10,7) DEFAULT NULL,
  `lunch2_stop_image` text DEFAULT NULL,
  `check_out_at` datetime DEFAULT NULL,
  `check_out_lat` decimal(10,7) DEFAULT NULL,
  `check_out_lng` decimal(10,7) DEFAULT NULL,
  `check_out_image` text DEFAULT NULL,
  `total_minutes` int(11) DEFAULT NULL,
  `lunch_minutes` int(11) DEFAULT NULL,
  `working_minutes` int(11) DEFAULT NULL,
  `is_late` tinyint(1) NOT NULL DEFAULT 0,
  `attendance_status` smallint(6) NOT NULL DEFAULT 1,
  `remarks` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_attendance`
--

INSERT INTO `tbl_attendance` (`id`, `company_id`, `employee_id`, `work_date`, `check_in_at`, `check_in_lat`, `check_in_lng`, `check_in_image`, `lunch1_start_at`, `lunch1_start_lat`, `lunch1_start_lng`, `lunch1_start_image`, `lunch1_stop_at`, `lunch1_stop_lat`, `lunch1_stop_lng`, `lunch1_stop_image`, `lunch2_start_at`, `lunch2_start_lat`, `lunch2_start_lng`, `lunch2_start_image`, `lunch2_stop_at`, `lunch2_stop_lat`, `lunch2_stop_lng`, `lunch2_stop_image`, `check_out_at`, `check_out_lat`, `check_out_lng`, `check_out_image`, `total_minutes`, `lunch_minutes`, `working_minutes`, `is_late`, `attendance_status`, `remarks`, `created_by`, `updated_by`, `created_at`, `updated_at`, `is_deleted`) VALUES
(1, 1, 1, '2026-12-19', '2026-12-19 11:58:12', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 1, 1, NULL, 1, NULL, '2026-12-19 11:58:12', '2026-12-19 11:58:12', 1);

--
-- Triggers `tbl_attendance`
--
DELIMITER $$
CREATE TRIGGER `trg_attendance_bi` BEFORE INSERT ON `tbl_attendance` FOR EACH ROW BEGIN
  DECLARE v_full  DECIMAL(4,2);
  DECLARE v_half  DECIMAL(4,2);
  DECLARE v_shift TIME;
  DECLARE v_grace SMALLINT;
  DECLARE l1 INT DEFAULT 0;
  DECLARE l2 INT DEFAULT 0;

  SELECT full_day_hours, half_day_hours, shift_start_time, late_grace_minutes
    INTO v_full, v_half, v_shift, v_grace
    FROM tbl_company WHERE id = NEW.company_id;

  IF NEW.check_in_at IS NOT NULL THEN
    SET NEW.is_late = (TIME(NEW.check_in_at) > ADDTIME(v_shift, SEC_TO_TIME(v_grace * 60)));
  END IF;
  IF NEW.lunch1_start_at IS NOT NULL AND NEW.lunch1_stop_at IS NOT NULL THEN
    SET l1 = TIMESTAMPDIFF(MINUTE, NEW.lunch1_start_at, NEW.lunch1_stop_at);
  END IF;
  IF NEW.lunch2_start_at IS NOT NULL AND NEW.lunch2_stop_at IS NOT NULL THEN
    SET l2 = TIMESTAMPDIFF(MINUTE, NEW.lunch2_start_at, NEW.lunch2_stop_at);
  END IF;
  SET NEW.lunch_minutes = l1 + l2;

  IF NEW.check_in_at IS NOT NULL AND NEW.check_out_at IS NOT NULL THEN
    SET NEW.total_minutes   = TIMESTAMPDIFF(MINUTE, NEW.check_in_at, NEW.check_out_at);
    SET NEW.working_minutes = GREATEST(NEW.total_minutes - NEW.lunch_minutes, 0);
    SET NEW.attendance_status = CASE
        WHEN NEW.working_minutes >= v_full * 60 THEN 1
        WHEN NEW.working_minutes >= v_half * 60 THEN 2
        ELSE 3 END;
  END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_attendance_bu` BEFORE UPDATE ON `tbl_attendance` FOR EACH ROW BEGIN
  DECLARE v_full  DECIMAL(4,2);
  DECLARE v_half  DECIMAL(4,2);
  DECLARE v_shift TIME;
  DECLARE v_grace SMALLINT;
  DECLARE l1 INT DEFAULT 0;
  DECLARE l2 INT DEFAULT 0;

  SELECT full_day_hours, half_day_hours, shift_start_time, late_grace_minutes
    INTO v_full, v_half, v_shift, v_grace
    FROM tbl_company WHERE id = NEW.company_id;

  IF NEW.check_in_at IS NOT NULL THEN
    SET NEW.is_late = (TIME(NEW.check_in_at) > ADDTIME(v_shift, SEC_TO_TIME(v_grace * 60)));
  END IF;
  IF NEW.lunch1_start_at IS NOT NULL AND NEW.lunch1_stop_at IS NOT NULL THEN
    SET l1 = TIMESTAMPDIFF(MINUTE, NEW.lunch1_start_at, NEW.lunch1_stop_at);
  END IF;
  IF NEW.lunch2_start_at IS NOT NULL AND NEW.lunch2_stop_at IS NOT NULL THEN
    SET l2 = TIMESTAMPDIFF(MINUTE, NEW.lunch2_start_at, NEW.lunch2_stop_at);
  END IF;
  SET NEW.lunch_minutes = l1 + l2;

  IF NEW.check_in_at IS NOT NULL AND NEW.check_out_at IS NOT NULL THEN
    SET NEW.total_minutes   = TIMESTAMPDIFF(MINUTE, NEW.check_in_at, NEW.check_out_at);
    SET NEW.working_minutes = GREATEST(NEW.total_minutes - NEW.lunch_minutes, 0);
    SET NEW.attendance_status = CASE
        WHEN NEW.working_minutes >= v_full * 60 THEN 1
        WHEN NEW.working_minutes >= v_half * 60 THEN 2
        ELSE 3 END;
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_audit_log`
--

CREATE TABLE `tbl_audit_log` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL,
  `employee_id` bigint(20) UNSIGNED DEFAULT NULL,
  `table_name` varchar(60) NOT NULL,
  `record_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` char(1) NOT NULL,
  `old_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_data`)),
  `new_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_data`)),
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_city`
--

CREATE TABLE `tbl_city` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `state_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_city`
--

INSERT INTO `tbl_city` (`id`, `state_id`, `name`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`, `is_deleted`) VALUES
(1, 1, 'Ahmedabad', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:04', 1),
(2, 1, 'Surat', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(3, 1, 'Vadodara', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(4, 1, 'Rajkot', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(5, 1, 'Bhavnagar', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(6, 1, 'Jamnagar', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(7, 1, 'Junagadh', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(8, 1, 'Gandhinagar', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(9, 1, 'Gandhidham', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(10, 1, 'Anand', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(11, 1, 'Navsari', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(12, 1, 'Morbi', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(13, 1, 'Nadiad', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(14, 1, 'Surendranagar', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(15, 1, 'Bharuch', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(16, 1, 'Mehsana', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(17, 1, 'Bhuj', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(18, 1, 'Porbandar', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(19, 1, 'Palanpur', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(20, 1, 'Valsad', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(21, 1, 'Vapi', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(22, 1, 'Gondal', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(23, 1, 'Veraval', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(24, 1, 'Godhra', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(25, 1, 'Patan', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(26, 1, 'Kalol', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(27, 1, 'Dahod', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(28, 1, 'Botad', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(29, 1, 'Amreli', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(30, 1, 'Deesa', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(31, 1, 'Jetpur', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(32, 1, 'Dwarka', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(33, 1, 'Ankleshwar', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(34, 1, 'Modasa', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(35, 1, 'Himmatnagar', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(36, 1, 'Keshod', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(37, 1, 'Wadhwan', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(38, 1, 'Mundra', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(39, 1, 'Kadi', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(40, 1, 'Visnagar', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(41, 1, 'Wankaner', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(42, 1, 'Dhoraji', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(43, 1, 'Upleta', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(44, 1, 'Dhrangadhra', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(45, 1, 'Limbdi', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(46, 1, 'Vyara', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1),
(47, 1, 'Bardoli', 1, NULL, NULL, '2026-12-11 17:52:21', '2026-12-11 17:53:13', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_company`
--

CREATE TABLE `tbl_company` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` smallint(6) NOT NULL CHECK (`type` in (1,2)),
  `firm_name` varchar(200) NOT NULL,
  `number_1` varchar(10) NOT NULL CHECK (`number_1` regexp '^[0-9]{10}$'),
  `number_2` varchar(10) DEFAULT NULL CHECK (`number_2` regexp '^[0-9]{10}$'),
  `whatsapp_number` varchar(10) DEFAULT NULL CHECK (`whatsapp_number` regexp '^[0-9]{10}$'),
  `email` varchar(150) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `state_id` bigint(20) UNSIGNED DEFAULT NULL,
  `city_id` bigint(20) UNSIGNED DEFAULT NULL,
  `area_id` bigint(20) UNSIGNED DEFAULT NULL,
  `pincode` varchar(6) DEFAULT NULL,
  `logo` text DEFAULT NULL,
  `office_lat` decimal(10,7) DEFAULT NULL,
  `office_lng` decimal(10,7) DEFAULT NULL,
  `full_day_hours` decimal(4,2) NOT NULL DEFAULT 8.00,
  `half_day_hours` decimal(4,2) NOT NULL DEFAULT 4.00,
  `shift_start_time` time NOT NULL DEFAULT '10:00:00',
  `late_grace_minutes` smallint(6) NOT NULL DEFAULT 15,
  `attendance_radius_m` int(11) NOT NULL DEFAULT 200,
  `gst_no` varchar(20) DEFAULT NULL,
  `pan_no` varchar(10) DEFAULT NULL,
  `rera_no` varchar(50) DEFAULT NULL,
  `established_year` smallint(6) DEFAULT NULL,
  `verification_status` smallint(6) NOT NULL DEFAULT 0,
  `verified_by` bigint(20) UNSIGNED DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `reject_reason` text DEFAULT NULL,
  `plan_name` varchar(50) DEFAULT NULL,
  `plan_expires_on` date DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_company`
--

INSERT INTO `tbl_company` (`id`, `type`, `firm_name`, `number_1`, `number_2`, `whatsapp_number`, `email`, `address`, `state_id`, `city_id`, `area_id`, `pincode`, `logo`, `office_lat`, `office_lng`, `full_day_hours`, `half_day_hours`, `shift_start_time`, `late_grace_minutes`, `attendance_radius_m`, `gst_no`, `pan_no`, `rera_no`, `established_year`, `verification_status`, `verified_by`, `verified_at`, `reject_reason`, `plan_name`, `plan_expires_on`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`, `is_deleted`) VALUES
(1, 1, 'SunShine Infotech', '8200043151', NULL, '8200043151', 'sales@sunshineinfotech.in', '606, Titanium Business Park, near Makarba, Makarba, Ahmedabad, Gujarat 380051', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8.00, 4.00, '10:00:00', 15, 200, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, '2026-12-12 18:03:46', '2026-12-22 17:08:07', 1),
(2, 1, 'HMSC', '9727793751', '9727793751', '9727793751', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8.00, 4.00, '10:00:00', 15, 200, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, '2026-12-15 17:30:49', '2026-12-22 17:08:21', 1),
(3, 2, 'ProBroker', '8511535124', NULL, NULL, 'pro@broker.com', 'GH-02, Vishnu Apprt. Near Shyamal Road, Satellite', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 8.00, 4.00, '10:00:00', 15, 200, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, '2026-12-19 08:43:04', '2026-12-22 17:08:14', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_company_page_permission`
--

CREATE TABLE `tbl_company_page_permission` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `page_key` varchar(64) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `page_label` varchar(80) NOT NULL DEFAULT '',
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_company_page_permission`
--

INSERT INTO `tbl_company_page_permission` (`id`, `company_id`, `page_key`, `created_at`, `page_label`, `is_deleted`) VALUES
(1, 1, '/', '2026-12-13 20:36:32', 'Dashboard', 1),
(2, 1, '/map', '2026-12-13 20:36:32', 'Map', 1),
(3, 1, '/builders', '2026-12-13 20:36:32', 'Brokers & builders', 1),
(4, 1, '/projects', '2026-12-13 20:36:32', 'Sites', 1),
(5, 1, '/wings', '2026-12-13 20:36:32', 'Wings', 1),
(6, 1, '/units', '2026-12-13 20:36:32', 'House Details', 1),
(7, 1, '/walk-ins', '2026-12-13 20:36:32', 'Walking Customer List', 1),
(8, 1, '/companies', '2026-12-13 20:36:32', 'Companies', 1),
(9, 1, '/employees', '2026-12-13 20:36:32', 'Employee', 1),
(10, 1, '/customers', '2026-12-13 20:36:32', 'Customers', 1),
(11, 1, '/my-leads', '2026-12-13 20:36:32', 'My Leads', 1),
(12, 1, '/leads', '2026-12-13 20:36:32', 'All Leads', 1),
(13, 1, '/lead-sources', '2026-12-13 20:36:32', 'Lead Sources', 1),
(14, 1, '/my-follow-ups', '2026-12-13 20:36:32', 'My Follow-up', 1),
(15, 1, '/follow-ups', '2026-12-13 20:36:32', 'All Follow-up', 1),
(16, 1, '/todays-follow-ups', '2026-12-13 20:36:32', 'Today’s Follow-up', 1),
(17, 1, '/properties', '2026-12-13 20:36:32', 'Properties', 1),
(18, 1, '/amenities', '2026-12-13 20:36:32', 'Amenities', 1),
(19, 1, '/lands', '2026-12-13 20:36:32', 'Lands', 1),
(20, 1, '/finance-dashboard', '2026-12-13 20:36:32', 'Finance Overview', 1),
(21, 1, '/finance-accounts', '2026-12-13 20:36:32', 'Finance Accounts', 1),
(22, 1, '/finance-statement', '2026-12-13 20:36:32', 'Account Statement', 1),
(23, 1, '/expense-categories', '2026-12-13 20:36:32', 'Expense Categories', 1),
(24, 1, '/finance', '2026-12-13 20:36:32', 'Income', 1),
(25, 1, '/expenses', '2026-12-13 20:36:32', 'Expense', 1),
(26, 1, '/my-attendance', '2026-12-13 20:36:32', 'My Attendance', 1),
(27, 1, '/attendance', '2026-12-13 20:36:32', 'All Attendance', 1),
(28, 1, '/todays-attendance', '2026-12-13 20:36:32', 'Today’s Attendance', 1),
(29, 1, '/locations', '2026-12-13 20:36:32', 'States', 1),
(30, 1, '/cities', '2026-12-13 20:36:32', 'Cities', 1),
(31, 1, '/areas', '2026-12-13 20:36:32', 'Areas', 1),
(32, 1, '/reports', '2026-12-13 20:36:32', 'Reports', 1),
(33, 1, '/employee-report', '2026-12-13 20:36:32', 'Employee Report', 1),
(34, 1, '/notifications', '2026-12-13 20:36:32', 'Notifications', 1),
(35, 1, '/notices', '2026-12-13 20:36:32', 'Notices', 1),
(36, 1, '/my-tasks', '2026-12-13 20:36:32', 'My Task', 1),
(37, 1, '/my-work', '2026-12-13 20:36:32', 'My Work', 1),
(38, 1, '/tasks', '2026-12-13 20:36:32', 'All Task', 1),
(39, 1, '/my-todos', '2026-12-13 20:36:32', 'My Todo', 1),
(40, 1, '/todos', '2026-12-13 20:36:32', 'All Todo', 1),
(41, 1, '/profile', '2026-12-13 20:36:32', 'Profile', 1),
(66, 1, '/organization-tree', '2026-12-15 17:09:24', 'Organization Tree', 1),
(67, 2, '/', '2026-12-15 17:30:49', 'Dashboard', 1),
(68, 2, '/map', '2026-12-15 17:30:49', 'Map', 1),
(69, 2, '/organization-tree', '2026-12-15 17:30:49', 'Organization Tree', 1),
(70, 2, '/builders', '2026-12-15 17:30:49', 'Brokers & builders', 1),
(71, 2, '/projects', '2026-12-15 17:30:49', 'Sites', 1),
(72, 2, '/wings', '2026-12-15 17:30:49', 'Wings', 1),
(73, 2, '/units', '2026-12-15 17:30:49', 'House Details', 1),
(74, 2, '/walk-ins', '2026-12-15 17:30:49', 'Walking Customer List', 1),
(75, 2, '/companies', '2026-12-15 17:30:49', 'Companies', 1),
(76, 2, '/employees', '2026-12-15 17:30:49', 'Employee', 1),
(77, 2, '/customers', '2026-12-15 17:30:49', 'Customers', 1),
(78, 2, '/my-leads', '2026-12-15 17:30:49', 'My Leads', 1),
(79, 2, '/leads', '2026-12-15 17:30:49', 'All Leads', 1),
(80, 2, '/lead-sources', '2026-12-15 17:30:49', 'Lead Sources', 1),
(81, 2, '/my-follow-ups', '2026-12-15 17:30:49', 'My Follow-up', 1),
(82, 2, '/follow-ups', '2026-12-15 17:30:49', 'All Follow-up', 1),
(83, 2, '/todays-follow-ups', '2026-12-15 17:30:49', 'Today’s Follow-up', 1),
(84, 2, '/properties', '2026-12-15 17:30:49', 'Properties', 1),
(85, 2, '/amenities', '2026-12-15 17:30:49', 'Amenities', 1),
(86, 2, '/lands', '2026-12-15 17:30:49', 'Lands', 1),
(87, 2, '/finance-dashboard', '2026-12-15 17:30:49', 'Finance Overview', 1),
(88, 2, '/finance-accounts', '2026-12-15 17:30:49', 'Finance Accounts', 1),
(89, 2, '/finance-statement', '2026-12-15 17:30:49', 'Account Statement', 1),
(90, 2, '/expense-categories', '2026-12-15 17:30:49', 'Expense Categories', 1),
(91, 2, '/finance', '2026-12-15 17:30:49', 'Income', 1),
(92, 2, '/expenses', '2026-12-15 17:30:49', 'Expense', 1),
(93, 2, '/my-attendance', '2026-12-15 17:30:49', 'My Attendance', 1),
(94, 2, '/attendance', '2026-12-15 17:30:49', 'All Attendance', 1),
(95, 2, '/todays-attendance', '2026-12-15 17:30:49', 'Today’s Attendance', 1),
(96, 2, '/locations', '2026-12-15 17:30:49', 'States', 1),
(97, 2, '/cities', '2026-12-15 17:30:49', 'Cities', 1),
(98, 2, '/areas', '2026-12-15 17:30:49', 'Areas', 1),
(99, 2, '/reports', '2026-12-15 17:30:49', 'Reports', 1),
(100, 2, '/employee-report', '2026-12-15 17:30:49', 'Employee Report', 1),
(101, 2, '/notifications', '2026-12-15 17:30:49', 'Notifications', 1),
(102, 2, '/notices', '2026-12-15 17:30:49', 'Notices', 1),
(103, 2, '/my-tasks', '2026-12-15 17:30:49', 'My Task', 1),
(104, 2, '/my-work', '2026-12-15 17:30:49', 'My Work', 1),
(105, 2, '/tasks', '2026-12-15 17:30:49', 'All Task', 1),
(106, 2, '/my-todos', '2026-12-15 17:30:49', 'My Todo', 1),
(107, 2, '/todos', '2026-12-15 17:30:49', 'All Todo', 1),
(108, 2, '/profile', '2026-12-15 17:30:49', 'Profile', 1),
(277, 1, '/all-properties', '2026-12-15 17:52:51', 'All Properties', 1),
(362, 1, '/how-to-use', '2026-12-17 03:19:00', 'How to Use the System', 1),
(363, 2, '/how-to-use', '2026-12-17 03:19:00', 'How to Use the System', 1),
(365, 1, '/welcome', '2026-12-17 03:19:17', 'Welcome', 1),
(366, 2, '/welcome', '2026-12-17 03:19:17', 'Welcome', 1),
(367, 3, '/builders', '2026-12-19 08:43:04', 'Brokers & builders', 1),
(368, 3, '/employees', '2026-12-19 08:43:04', 'Employee', 1),
(369, 3, '/organization-tree', '2026-12-19 08:43:04', 'Organization Tree', 1),
(370, 3, '/projects', '2026-12-19 08:43:04', 'Sites', 1),
(371, 3, '/wings', '2026-12-19 08:43:04', 'Wings', 1),
(372, 3, '/units', '2026-12-19 08:43:04', 'House Details', 1),
(373, 3, '/walk-ins', '2026-12-19 08:43:04', 'Walking Customer List', 1),
(374, 3, '/my-leads', '2026-12-19 08:43:04', 'My Leads', 1),
(375, 3, '/leads', '2026-12-19 08:43:04', 'All Leads', 1),
(376, 3, '/my-follow-ups', '2026-12-19 08:43:04', 'My Follow-up', 1),
(377, 3, '/todays-follow-ups', '2026-12-19 08:43:04', 'Today’s Follow-up', 1),
(378, 3, '/amenities', '2026-12-19 08:43:04', 'Amenities', 1),
(379, 3, '/properties', '2026-12-19 08:43:04', 'Properties', 1),
(380, 3, '/all-properties', '2026-12-19 08:43:04', 'All Properties', 1),
(381, 3, '/lands', '2026-12-19 08:43:04', 'Lands', 1),
(382, 3, '/my-attendance', '2026-12-19 08:43:04', 'My Attendance', 1),
(383, 3, '/todays-attendance', '2026-12-19 08:43:04', 'Today’s Attendance', 1),
(384, 3, '/locations', '2026-12-19 08:43:04', 'States', 1),
(385, 3, '/cities', '2026-12-19 08:43:04', 'Cities', 1),
(386, 3, '/areas', '2026-12-19 08:43:04', 'Areas', 1),
(387, 3, '/reports', '2026-12-19 08:43:04', 'Reports', 1),
(388, 3, '/notices', '2026-12-19 08:43:04', 'Notices', 1),
(389, 3, '/my-todos', '2026-12-19 08:43:04', 'My Todo', 1),
(390, 3, '/my-tasks', '2026-12-19 08:43:04', 'My Task', 1),
(391, 3, '/my-work', '2026-12-19 08:43:04', 'My Work', 1),
(392, 3, '/profile', '2026-12-19 08:43:04', 'Profile', 1),
(418, 3, '/', '2026-12-19 08:50:07', 'Dashboard', 1),
(419, 3, '/map', '2026-12-19 08:50:07', 'Map', 1),
(420, 3, '/companies', '2026-12-19 08:50:07', 'Companies', 1),
(421, 3, '/customers', '2026-12-19 08:50:07', 'Customers', 1),
(422, 3, '/follow-ups', '2026-12-19 08:50:07', 'All Follow-up', 1),
(423, 3, '/finance-dashboard', '2026-12-19 08:50:07', 'Finance Overview', 1),
(424, 3, '/finance-accounts', '2026-12-19 08:50:07', 'Finance Accounts', 1),
(425, 3, '/finance-statement', '2026-12-19 08:50:07', 'Account Statement', 1),
(426, 3, '/expense-categories', '2026-12-19 08:50:07', 'Expense Categories', 1),
(427, 3, '/finance', '2026-12-19 08:50:07', 'Income', 1),
(428, 3, '/expenses', '2026-12-19 08:50:07', 'Expense', 1),
(429, 3, '/attendance', '2026-12-19 08:50:07', 'All Attendance', 1),
(430, 3, '/employee-report', '2026-12-19 08:50:07', 'Employee Report', 1),
(431, 3, '/notifications', '2026-12-19 08:50:07', 'Notifications', 1),
(432, 3, '/tasks', '2026-12-19 08:50:07', 'All Task', 1),
(433, 3, '/todos', '2026-12-19 08:50:07', 'All Todo', 1),
(434, 3, '/lead-sources', '2026-12-19 08:50:07', 'Lead Sources', 1),
(566, 1, '/reception', '2026-12-19 12:50:07', 'Reception', 1),
(613, 1, '/attendance-report', '2026-12-22 17:08:07', 'Attendance Summary', 1),
(614, 1, '/visitor-report', '2026-12-22 17:08:07', 'Visitor Report', 1),
(615, 1, '/salary', '2026-12-22 17:08:07', 'Salary Calculation', 1),
(658, 3, '/reception', '2026-12-22 17:08:14', 'Reception', 1),
(660, 3, '/attendance-report', '2026-12-22 17:08:14', 'Attendance Summary', 1),
(661, 3, '/visitor-report', '2026-12-22 17:08:14', 'Visitor Report', 1),
(662, 3, '/salary', '2026-12-22 17:08:14', 'Salary Calculation', 1),
(707, 2, '/reception', '2026-12-22 17:08:21', 'Reception', 1),
(708, 2, '/all-properties', '2026-12-22 17:08:21', 'All Properties', 1),
(709, 2, '/attendance-report', '2026-12-22 17:08:21', 'Attendance Summary', 1),
(710, 2, '/visitor-report', '2026-12-22 17:08:21', 'Visitor Report', 1),
(711, 2, '/salary', '2026-12-22 17:08:21', 'Salary Calculation', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_customer`
--

CREATE TABLE `tbl_customer` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `mobile` varchar(10) NOT NULL CHECK (`mobile` regexp '^[0-9]{10}$'),
  `alt_mobile` varchar(10) DEFAULT NULL,
  `whatsapp_number` varchar(10) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `customer_type` smallint(6) NOT NULL,
  `state_id` bigint(20) UNSIGNED DEFAULT NULL,
  `city_id` bigint(20) UNSIGNED DEFAULT NULL,
  `area_id` bigint(20) UNSIGNED DEFAULT NULL,
  `address` text DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `looking_for` varchar(200) DEFAULT NULL,
  `budget_min` decimal(14,2) DEFAULT NULL,
  `budget_max` decimal(14,2) DEFAULT NULL,
  `preferred_location` varchar(200) DEFAULT NULL,
  `aadhaar_no` varchar(12) DEFAULT NULL,
  `pan_no` varchar(10) DEFAULT NULL,
  `photo` text DEFAULT NULL,
  `source_id` bigint(20) UNSIGNED DEFAULT NULL,
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_customer`
--

INSERT INTO `tbl_customer` (`id`, `company_id`, `name`, `mobile`, `alt_mobile`, `whatsapp_number`, `email`, `customer_type`, `state_id`, `city_id`, `area_id`, `address`, `pincode`, `looking_for`, `budget_min`, `budget_max`, `preferred_location`, `aadhaar_no`, `pan_no`, `photo`, `source_id`, `assigned_to`, `notes`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`, `is_deleted`) VALUES
(4, 1, 'Sunshine new', '8200043151', '6359492661', NULL, 'sales@sunshineinfotech.in', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, '2026-12-13 17:59:08', '2026-12-13 17:59:08', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_employee`
--

CREATE TABLE `tbl_employee` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `reporting_to` bigint(20) UNSIGNED DEFAULT NULL,
  `is_owner` tinyint(1) NOT NULL DEFAULT 0,
  `full_name` varchar(150) NOT NULL,
  `mobile` varchar(10) NOT NULL CHECK (`mobile` regexp '^[0-9]{10}$'),
  `email` varchar(150) DEFAULT NULL,
  `password_hash` text NOT NULL,
  `otp` varchar(10) DEFAULT NULL,
  `must_change_password` tinyint(1) NOT NULL DEFAULT 1,
  `mobile_verified_at` datetime DEFAULT NULL,
  `photo` text DEFAULT NULL,
  `gender` smallint(6) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `work_location` varchar(200) DEFAULT NULL,
  `designation` varchar(80) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `joining_date` date DEFAULT NULL,
  `leaving_date` date DEFAULT NULL,
  `salary` decimal(12,2) DEFAULT NULL,
  `pf_no` varchar(30) DEFAULT NULL,
  `uan_no` varchar(30) DEFAULT NULL,
  `esi_no` varchar(30) DEFAULT NULL,
  `commission_pct` decimal(5,2) DEFAULT NULL,
  `aadhaar_no` varchar(12) DEFAULT NULL,
  `pan_no` varchar(10) DEFAULT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `bank_account_no` varchar(30) DEFAULT NULL,
  `bank_ifsc` varchar(15) DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `last_login_ip` varchar(45) DEFAULT NULL,
  `failed_login_count` smallint(6) NOT NULL DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_employee`
--

INSERT INTO `tbl_employee` (`id`, `company_id`, `role_id`, `reporting_to`, `is_owner`, `full_name`, `mobile`, `email`, `password_hash`, `otp`, `must_change_password`, `mobile_verified_at`, `photo`, `gender`, `dob`, `address`, `work_location`, `designation`, `department`, `joining_date`, `leaving_date`, `salary`, `pf_no`, `uan_no`, `esi_no`, `commission_pct`, `aadhaar_no`, `pan_no`, `bank_name`, `bank_account_no`, `bank_ifsc`, `last_login_at`, `last_login_ip`, `failed_login_count`, `locked_until`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`, `is_deleted`) VALUES
(1, 1, 1, NULL, 1, 'Vraj', '8200043151', NULL, '4a7d1ed414474e4033ac29ccb8653d9b', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-22 16:58:28', '2405:201:2035:39b7:ed17:9d25:29d6:ac08', 0, NULL, 1, NULL, 1, '2026-12-12 18:03:46', '2026-12-22 17:08:36', 1),
(2, 1, 2, 1, 0, 'Ajay', '9316392980', 'sales@sunshineinfotech.in', '4a7d1ed414474e4033ac29ccb8653d9b', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-19 08:28:36', '2405:201:2035:3926:ac9f:e341:2d0b:b179', 0, NULL, 1, 1, 1, '2026-12-15 16:21:13', '2026-12-22 17:08:43', 1),
(3, 2, 1, NULL, 1, 'Harsh Pancholi', '9727793751', NULL, '4a7d1ed414474e4033ac29ccb8653d9b', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-15 17:31:20', '2405:201:2035:39b7:4d34:c26c:712:467e', 0, NULL, 1, NULL, NULL, '2026-12-15 17:30:49', '2026-12-15 17:31:20', 1),
(4, 3, 1, NULL, 1, 'Himanshu', '9090909090', NULL, 'cf12b5244051e02a36320761ed0c0cf5', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-22 17:23:24', '2405:201:2035:3926:a998:f8cc:ff88:20c2', 0, NULL, 1, NULL, NULL, '2026-12-19 08:43:04', '2026-12-22 17:23:24', 1),
(5, 3, 3, 4, 0, 'Jatin', '9999988888', 'jatin@probroker.com', '9d0af9e42e6b99008cc3be414d622490', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, 'Senior Broker', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-22 17:01:14', '2405:201:2035:3926:a998:f8cc:ff88:20c2', 0, NULL, 1, 4, NULL, '2026-12-19 08:52:36', '2026-12-22 17:01:14', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_employee_permission`
--

CREATE TABLE `tbl_employee_permission` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `module` varchar(40) NOT NULL,
  `can_view` tinyint(1) DEFAULT NULL,
  `can_add` tinyint(1) DEFAULT NULL,
  `can_edit` tinyint(1) DEFAULT NULL,
  `can_delete` tinyint(1) DEFAULT NULL,
  `can_export` tinyint(1) DEFAULT NULL,
  `can_transfer` tinyint(1) DEFAULT NULL,
  `data_scope` smallint(6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_employee_permission`
--

INSERT INTO `tbl_employee_permission` (`id`, `employee_id`, `module`, `can_view`, `can_add`, `can_edit`, `can_delete`, `can_export`, `can_transfer`, `data_scope`) VALUES
(550, 5, '/builders', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(551, 5, '/employees', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(552, 5, '/organization-tree', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(553, 5, '/customers', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(554, 5, '/projects', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(555, 5, '/wings', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(556, 5, '/units', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(557, 5, '/walk-ins', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(558, 5, '/my-leads', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(559, 5, '/my-follow-ups', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(560, 5, '/todays-follow-ups', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(561, 5, '/amenities', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(562, 5, '/lead-sources', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(563, 5, '/properties', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(564, 5, '/lands', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(565, 5, '/my-attendance', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(566, 5, '/attendance', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(567, 5, '/todays-attendance', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(568, 5, '/reports', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(569, 5, '/employee-report', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(570, 5, '/locations', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(571, 5, '/cities', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(572, 5, '/areas', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(573, 5, '/notifications', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(574, 5, '/notices', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(575, 5, '/my-tasks', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(576, 5, '/my-work', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(577, 5, '/my-todos', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(578, 5, '/todos', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(579, 5, '/profile', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(720, 4, '/builders', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(721, 4, '/employees', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(722, 4, '/organization-tree', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(723, 4, '/projects', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(724, 4, '/wings', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(725, 4, '/units', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(726, 4, '/walk-ins', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(727, 4, '/my-leads', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(728, 4, '/leads', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(729, 4, '/my-follow-ups', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(730, 4, '/todays-follow-ups', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(731, 4, '/amenities', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(732, 4, '/properties', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(733, 4, '/lands', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(734, 4, '/my-attendance', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(735, 4, '/todays-attendance', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(736, 4, '/locations', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(737, 4, '/cities', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(738, 4, '/areas', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(739, 4, '/reports', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(740, 4, '/notices', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(741, 4, '/my-todos', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(742, 4, '/my-tasks', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(743, 4, '/my-work', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(744, 4, '/profile', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(745, 4, '/', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(746, 4, '/map', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(747, 4, '/customers', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(748, 4, '/follow-ups', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(749, 4, '/finance-dashboard', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(750, 4, '/finance-accounts', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(751, 4, '/finance-statement', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(752, 4, '/expense-categories', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(753, 4, '/finance', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(754, 4, '/expenses', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(755, 4, '/attendance', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(756, 4, '/employee-report', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(757, 4, '/notifications', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(758, 4, '/tasks', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(759, 4, '/todos', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(760, 4, '/lead-sources', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(761, 4, '/companies', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(762, 4, '/reception', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(763, 4, '/all-properties', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(764, 4, '/attendance-report', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(765, 4, '/visitor-report', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(766, 4, '/salary', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(767, 3, '/', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(768, 3, '/map', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(769, 3, '/organization-tree', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(770, 3, '/builders', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(771, 3, '/projects', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(772, 3, '/wings', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(773, 3, '/units', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(774, 3, '/walk-ins', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(775, 3, '/companies', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(776, 3, '/employees', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(777, 3, '/customers', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(778, 3, '/my-leads', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(779, 3, '/leads', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(780, 3, '/lead-sources', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(781, 3, '/my-follow-ups', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(782, 3, '/follow-ups', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(783, 3, '/todays-follow-ups', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(784, 3, '/properties', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(785, 3, '/amenities', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(786, 3, '/lands', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(787, 3, '/finance-dashboard', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(788, 3, '/finance-accounts', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(789, 3, '/finance-statement', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(790, 3, '/expense-categories', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(791, 3, '/finance', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(792, 3, '/expenses', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(793, 3, '/my-attendance', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(794, 3, '/attendance', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(795, 3, '/todays-attendance', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(796, 3, '/locations', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(797, 3, '/cities', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(798, 3, '/areas', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(799, 3, '/reports', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(800, 3, '/employee-report', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(801, 3, '/notifications', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(802, 3, '/notices', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(803, 3, '/my-tasks', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(804, 3, '/my-work', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(805, 3, '/tasks', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(806, 3, '/my-todos', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(807, 3, '/todos', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(808, 3, '/profile', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(809, 3, '/how-to-use', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(810, 3, '/welcome', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(811, 3, '/reception', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(812, 3, '/all-properties', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(813, 3, '/attendance-report', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(814, 3, '/visitor-report', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(815, 3, '/salary', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(816, 1, '/', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(817, 1, '/all-properties', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(818, 1, '/amenities', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(819, 1, '/areas', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(820, 1, '/attendance', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(821, 1, '/attendance-report', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(822, 1, '/builders', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(823, 1, '/cities', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(824, 1, '/companies', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(825, 1, '/customers', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(826, 1, '/employee-report', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(827, 1, '/employees', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(828, 1, '/expense-categories', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(829, 1, '/expenses', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(830, 1, '/finance', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(831, 1, '/finance-accounts', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(832, 1, '/finance-dashboard', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(833, 1, '/finance-statement', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(834, 1, '/follow-ups', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(835, 1, '/how-to-use', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(836, 1, '/lands', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(837, 1, '/lead-sources', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(838, 1, '/leads', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(839, 1, '/locations', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(840, 1, '/map', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(841, 1, '/my-attendance', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(842, 1, '/my-follow-ups', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(843, 1, '/my-leads', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(844, 1, '/my-tasks', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(845, 1, '/my-todos', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(846, 1, '/my-work', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(847, 1, '/notices', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(848, 1, '/notifications', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(849, 1, '/organization-tree', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(850, 1, '/profile', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(851, 1, '/projects', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(852, 1, '/properties', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(853, 1, '/reception', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(854, 1, '/reports', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(855, 1, '/salary', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(856, 1, '/tasks', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(857, 1, '/todays-attendance', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(858, 1, '/todays-follow-ups', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(859, 1, '/todos', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(860, 1, '/units', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(861, 1, '/visitor-report', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(862, 1, '/walk-ins', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(863, 1, '/welcome', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(864, 1, '/wings', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(865, 2, '/', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(866, 2, '/all-properties', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(867, 2, '/amenities', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(868, 2, '/areas', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(869, 2, '/attendance', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(870, 2, '/builders', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(871, 2, '/cities', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(872, 2, '/companies', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(873, 2, '/customers', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(874, 2, '/employee-report', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(875, 2, '/employees', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(876, 2, '/expense-categories', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(877, 2, '/expenses', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(878, 2, '/finance', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(879, 2, '/finance-accounts', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(880, 2, '/finance-dashboard', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(881, 2, '/finance-statement', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(882, 2, '/follow-ups', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(883, 2, '/how-to-use', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(884, 2, '/lands', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(885, 2, '/lead-sources', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(886, 2, '/leads', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(887, 2, '/locations', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(888, 2, '/map', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(889, 2, '/my-attendance', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(890, 2, '/my-follow-ups', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(891, 2, '/my-leads', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(892, 2, '/notices', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(893, 2, '/notifications', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(894, 2, '/profile', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(895, 2, '/projects', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(896, 2, '/properties', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(897, 2, '/reports', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(898, 2, '/todays-attendance', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(899, 2, '/todays-follow-ups', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(900, 2, '/units', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(901, 2, '/walk-ins', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(902, 2, '/welcome', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(903, 2, '/wings', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(904, 2, '/organization-tree', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(905, 2, '/reception', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(906, 2, '/attendance-report', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(907, 2, '/visitor-report', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(908, 2, '/salary', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(909, 2, '/my-tasks', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(910, 2, '/my-work', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(911, 2, '/tasks', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(912, 2, '/my-todos', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(913, 2, '/todos', 1, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_employee_session`
--

CREATE TABLE `tbl_employee_session` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `token_hash` text NOT NULL,
  `device_type` varchar(20) DEFAULT NULL,
  `device_name` varchar(150) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `last_seen_at` datetime DEFAULT NULL,
  `expires_at` datetime NOT NULL,
  `revoked_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_finance_account`
--

CREATE TABLE `tbl_finance_account` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `account_name` varchar(120) NOT NULL,
  `account_type` smallint(6) NOT NULL DEFAULT 1 COMMENT '1 bank, 2 cash, 3 UPI, 4 other',
  `account_number` varchar(80) DEFAULT NULL,
  `ifsc` varchar(20) DEFAULT NULL,
  `branch_name` varchar(120) DEFAULT NULL,
  `holder_name` varchar(120) DEFAULT NULL,
  `upi_id` varchar(120) DEFAULT NULL,
  `opening_balance` decimal(14,2) NOT NULL DEFAULT 0.00,
  `current_balance` decimal(14,2) NOT NULL DEFAULT 0.00,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_finance_transfer`
--

CREATE TABLE `tbl_finance_transfer` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `transfer_number` varchar(60) NOT NULL,
  `from_account_id` bigint(20) UNSIGNED NOT NULL,
  `to_account_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(14,2) NOT NULL,
  `transfer_date` date NOT NULL,
  `remarks` varchar(500) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_followup`
--

CREATE TABLE `tbl_followup` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `lead_id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `followup_type` smallint(6) NOT NULL,
  `scheduled_at` datetime NOT NULL,
  `reminder_minutes` smallint(6) DEFAULT NULL,
  `assigned_to` bigint(20) UNSIGNED NOT NULL,
  `property_id` bigint(20) UNSIGNED DEFAULT NULL,
  `unit_id` bigint(20) UNSIGNED DEFAULT NULL,
  `followup_status` smallint(6) NOT NULL DEFAULT 1,
  `outcome` smallint(6) DEFAULT NULL,
  `outcome_note` text DEFAULT NULL,
  `reschedule_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `next_followup_id` bigint(20) UNSIGNED DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_house_detail`
--

CREATE TABLE `tbl_house_detail` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `site_id` bigint(20) UNSIGNED NOT NULL,
  `wing_id` bigint(20) UNSIGNED NOT NULL,
  `wing_name` varchar(60) NOT NULL,
  `floor_no` int(11) NOT NULL,
  `flat_no` varchar(20) NOT NULL,
  `property_type` smallint(6) NOT NULL,
  `bhk` smallint(6) NOT NULL,
  `sqft` decimal(10,2) NOT NULL,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `booked_by_customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_house_detail`
--

INSERT INTO `tbl_house_detail` (`id`, `company_id`, `site_id`, `wing_id`, `wing_name`, `floor_no`, `flat_no`, `property_type`, `bhk`, `sqft`, `status`, `booked_by_customer_id`, `created_by`, `updated_by`, `created_at`, `updated_at`, `is_deleted`) VALUES
(1, 1, 1, 8, 'A', 1, '101', 1, 2, 1280.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:41:11', 1),
(2, 1, 1, 8, 'A', 1, '102', 1, 2, 1289.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 13:08:02', 1),
(3, 1, 1, 8, 'A', 1, '103', 1, 2, 1289.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 13:08:02', 1),
(4, 1, 1, 8, 'A', 1, '104', 1, 2, 1289.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 13:08:02', 1),
(5, 1, 1, 8, 'A', 2, '201', 1, 2, 1289.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 13:08:02', 1),
(6, 1, 1, 8, 'A', 2, '202', 1, 1, 1000.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 13:08:02', 1),
(7, 1, 1, 8, 'A', 2, '203', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(8, 1, 1, 8, 'A', 2, '204', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(9, 1, 1, 8, 'A', 3, '301', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(10, 1, 1, 8, 'A', 3, '302', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(11, 1, 1, 8, 'A', 3, '303', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(12, 1, 1, 8, 'A', 3, '304', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(13, 1, 1, 8, 'A', 4, '401', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(14, 1, 1, 8, 'A', 4, '402', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(15, 1, 1, 8, 'A', 4, '403', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(16, 1, 1, 8, 'A', 4, '404', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(17, 1, 1, 8, 'A', 5, '501', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(18, 1, 1, 8, 'A', 5, '502', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(19, 1, 1, 8, 'A', 5, '503', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(20, 1, 1, 8, 'A', 5, '504', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(21, 1, 1, 8, 'A', 6, '601', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(22, 1, 1, 8, 'A', 6, '602', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(23, 1, 1, 8, 'A', 6, '603', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(24, 1, 1, 8, 'A', 6, '604', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(25, 1, 1, 8, 'A', 7, '701', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(26, 1, 1, 8, 'A', 7, '702', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(27, 1, 1, 8, 'A', 7, '703', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(28, 1, 1, 8, 'A', 7, '704', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(29, 1, 1, 8, 'A', 8, '801', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(30, 1, 1, 8, 'A', 8, '802', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(31, 1, 1, 8, 'A', 8, '803', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(32, 1, 1, 8, 'A', 8, '804', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(33, 1, 1, 8, 'A', 9, '901', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(34, 1, 1, 8, 'A', 9, '902', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(35, 1, 1, 8, 'A', 9, '903', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(36, 1, 1, 8, 'A', 9, '904', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(37, 1, 1, 8, 'A', 10, '1001', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(38, 1, 1, 8, 'A', 10, '1002', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(39, 1, 1, 8, 'A', 10, '1003', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(40, 1, 1, 8, 'A', 10, '1004', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(41, 1, 1, 9, 'B', 1, '101', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(42, 1, 1, 9, 'B', 1, '102', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(43, 1, 1, 9, 'B', 1, '103', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(44, 1, 1, 9, 'B', 1, '104', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(45, 1, 1, 9, 'B', 2, '201', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(46, 1, 1, 9, 'B', 2, '202', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(47, 1, 1, 9, 'B', 2, '203', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(48, 1, 1, 9, 'B', 2, '204', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(49, 1, 1, 9, 'B', 3, '301', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(50, 1, 1, 9, 'B', 3, '302', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(51, 1, 1, 9, 'B', 3, '303', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(52, 1, 1, 9, 'B', 3, '304', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(53, 1, 1, 9, 'B', 4, '401', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(54, 1, 1, 9, 'B', 4, '402', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(55, 1, 1, 9, 'B', 4, '403', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(56, 1, 1, 9, 'B', 4, '404', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(57, 1, 1, 9, 'B', 5, '501', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(58, 1, 1, 9, 'B', 5, '502', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(59, 1, 1, 9, 'B', 5, '503', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(60, 1, 1, 9, 'B', 5, '504', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(61, 1, 1, 9, 'B', 6, '601', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(62, 1, 1, 9, 'B', 6, '602', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(63, 1, 1, 9, 'B', 6, '603', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(64, 1, 1, 9, 'B', 6, '604', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(65, 1, 1, 9, 'B', 7, '701', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(66, 1, 1, 9, 'B', 7, '702', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(67, 1, 1, 9, 'B', 7, '703', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(68, 1, 1, 9, 'B', 7, '704', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(69, 1, 1, 9, 'B', 8, '801', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(70, 1, 1, 9, 'B', 8, '802', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(71, 1, 1, 9, 'B', 8, '803', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(72, 1, 1, 9, 'B', 8, '804', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(73, 1, 1, 9, 'B', 9, '901', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(74, 1, 1, 9, 'B', 9, '902', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(75, 1, 1, 9, 'B', 9, '903', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(76, 1, 1, 9, 'B', 9, '904', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(77, 1, 1, 9, 'B', 10, '1001', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(78, 1, 1, 9, 'B', 10, '1002', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(79, 1, 1, 9, 'B', 10, '1003', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(80, 1, 1, 9, 'B', 10, '1004', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(81, 1, 1, 10, 'C', 1, '101', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(82, 1, 1, 10, 'C', 1, '102', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(83, 1, 1, 10, 'C', 1, '103', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(84, 1, 1, 10, 'C', 1, '104', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(85, 1, 1, 10, 'C', 2, '201', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(86, 1, 1, 10, 'C', 2, '202', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(87, 1, 1, 10, 'C', 2, '203', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(88, 1, 1, 10, 'C', 2, '204', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(89, 1, 1, 10, 'C', 3, '301', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(90, 1, 1, 10, 'C', 3, '302', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(91, 1, 1, 10, 'C', 3, '303', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(92, 1, 1, 10, 'C', 3, '304', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(93, 1, 1, 10, 'C', 4, '401', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(94, 1, 1, 10, 'C', 4, '402', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(95, 1, 1, 10, 'C', 4, '403', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(96, 1, 1, 10, 'C', 4, '404', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(97, 1, 1, 10, 'C', 5, '501', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(98, 1, 1, 10, 'C', 5, '502', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(99, 1, 1, 10, 'C', 5, '503', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(100, 1, 1, 10, 'C', 5, '504', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(101, 1, 1, 10, 'C', 6, '601', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(102, 1, 1, 10, 'C', 6, '602', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(103, 1, 1, 10, 'C', 6, '603', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(104, 1, 1, 10, 'C', 6, '604', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(105, 1, 1, 10, 'C', 7, '701', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(106, 1, 1, 10, 'C', 7, '702', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(107, 1, 1, 10, 'C', 7, '703', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(108, 1, 1, 10, 'C', 7, '704', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(109, 1, 1, 10, 'C', 8, '801', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(110, 1, 1, 10, 'C', 8, '802', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(111, 1, 1, 10, 'C', 8, '803', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(112, 1, 1, 10, 'C', 8, '804', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(113, 1, 1, 10, 'C', 9, '901', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(114, 1, 1, 10, 'C', 9, '902', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(115, 1, 1, 10, 'C', 9, '903', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(116, 1, 1, 10, 'C', 9, '904', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(117, 1, 1, 10, 'C', 10, '1001', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(118, 1, 1, 10, 'C', 10, '1002', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(119, 1, 1, 10, 'C', 10, '1003', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1),
(120, 1, 1, 10, 'C', 10, '1004', 1, 3, 1980.00, 1, NULL, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:38:26', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_land`
--

CREATE TABLE `tbl_land` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(250) NOT NULL,
  `land_type` smallint(6) NOT NULL,
  `owner_customer_id` bigint(20) UNSIGNED NOT NULL,
  `state_id` bigint(20) UNSIGNED NOT NULL,
  `city_id` bigint(20) UNSIGNED NOT NULL,
  `area_id` bigint(20) UNSIGNED NOT NULL,
  `survey_no` varchar(60) DEFAULT NULL,
  `village` varchar(120) DEFAULT NULL,
  `map_link` text DEFAULT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `total_area` decimal(14,2) NOT NULL,
  `area_unit` smallint(6) NOT NULL,
  `road_width_ft` decimal(6,2) DEFAULT NULL,
  `facing` varchar(20) DEFAULT NULL,
  `is_corner_plot` tinyint(1) DEFAULT NULL,
  `is_na` tinyint(1) DEFAULT NULL,
  `title_clear` tinyint(1) DEFAULT NULL,
  `price_per_unit` decimal(14,2) DEFAULT NULL,
  `total_price` decimal(16,2) NOT NULL,
  `negotiable` tinyint(1) NOT NULL DEFAULT 0,
  `land_status` smallint(6) NOT NULL DEFAULT 1,
  `remarks` text DEFAULT NULL,
  `posted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_lead`
--

CREATE TABLE `tbl_lead` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `mobile` varchar(10) NOT NULL CHECK (`mobile` regexp '^[0-9]{10}$'),
  `email` varchar(150) DEFAULT NULL,
  `whatsapp_number` varchar(10) DEFAULT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `walkin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `interest_type` smallint(6) NOT NULL,
  `property_category` smallint(6) DEFAULT NULL,
  `bhk` smallint(6) DEFAULT NULL,
  `budget_min` decimal(14,2) NOT NULL,
  `budget_max` decimal(14,2) NOT NULL,
  `state_id` bigint(20) UNSIGNED DEFAULT NULL,
  `city_id` bigint(20) UNSIGNED NOT NULL,
  `area_id` bigint(20) UNSIGNED DEFAULT NULL,
  `source_id` bigint(20) UNSIGNED NOT NULL,
  `priority` smallint(6) NOT NULL DEFAULT 2,
  `stage` smallint(6) NOT NULL DEFAULT 1,
  `lost_reason` varchar(200) DEFAULT NULL,
  `assigned_to` bigint(20) UNSIGNED NOT NULL,
  `next_followup_at` datetime DEFAULT NULL,
  `last_contacted_at` datetime DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_lead_activity`
--

CREATE TABLE `tbl_lead_activity` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `lead_id` bigint(20) UNSIGNED NOT NULL,
  `activity_type` smallint(6) NOT NULL,
  `description` text DEFAULT NULL,
  `ref_type` varchar(30) DEFAULT NULL,
  `ref_id` bigint(20) UNSIGNED DEFAULT NULL,
  `employee_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_lead_shortlist`
--

CREATE TABLE `tbl_lead_shortlist` (
  `lead_id` bigint(20) UNSIGNED NOT NULL,
  `property_id` bigint(20) UNSIGNED NOT NULL,
  `added_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_lead_source`
--

CREATE TABLE `tbl_lead_source` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(60) NOT NULL,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_lead_source`
--

INSERT INTO `tbl_lead_source` (`id`, `company_id`, `name`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`, `is_deleted`) VALUES
(1, NULL, 'Walk-in', 1, NULL, NULL, '2026-12-11 14:44:27', '2026-12-11 14:44:27', 0),
(2, NULL, 'Facebook', 1, NULL, NULL, '2026-12-11 14:44:27', '2026-12-11 14:44:27', 0),
(3, NULL, 'Instagram', 1, NULL, NULL, '2026-12-11 14:44:27', '2026-12-11 14:44:27', 0),
(4, NULL, '99acres', 1, NULL, NULL, '2026-12-11 14:44:27', '2026-12-11 14:44:27', 0),
(5, NULL, 'MagicBricks', 1, NULL, NULL, '2026-12-11 14:44:27', '2026-12-11 14:44:27', 0),
(6, NULL, 'Reference', 1, NULL, NULL, '2026-12-11 14:44:27', '2026-12-11 14:44:27', 0),
(7, NULL, 'Website', 1, NULL, NULL, '2026-12-11 14:44:27', '2026-12-11 14:44:27', 0),
(8, NULL, 'Call', 1, NULL, NULL, '2026-12-11 14:44:27', '2026-12-11 14:44:27', 0),
(9, 3, 'Online', 1, 4, NULL, '2026-12-19 09:35:51', '2026-12-19 09:35:51', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_lead_transfer`
--

CREATE TABLE `tbl_lead_transfer` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `lead_id` bigint(20) UNSIGNED NOT NULL,
  `from_employee_id` bigint(20) UNSIGNED NOT NULL,
  `to_employee_id` bigint(20) UNSIGNED NOT NULL,
  `reason` smallint(6) NOT NULL,
  `reason_note` text DEFAULT NULL,
  `followups_moved` tinyint(1) NOT NULL DEFAULT 1,
  `batch_id` char(36) DEFAULT NULL,
  `transferred_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ;

--
-- Triggers `tbl_lead_transfer`
--
DELIMITER $$
CREATE TRIGGER `trg_lead_transfer_ai` AFTER INSERT ON `tbl_lead_transfer` FOR EACH ROW BEGIN
  UPDATE tbl_lead SET assigned_to = NEW.to_employee_id WHERE id = NEW.lead_id;
  IF NEW.followups_moved = 1 THEN
    UPDATE tbl_followup SET assigned_to = NEW.to_employee_id
     WHERE lead_id = NEW.lead_id AND followup_status = 1;
  END IF;
  INSERT INTO tbl_lead_activity (company_id, lead_id, activity_type, description, ref_type, ref_id, employee_id)
  VALUES (NEW.company_id, NEW.lead_id, 5,
          CONCAT('Lead transferred (reason code ', NEW.reason, ')'), 'lead_transfer', NEW.id, NEW.transferred_by);
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_leave`
--

CREATE TABLE `tbl_leave` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `leave_type` smallint(6) NOT NULL,
  `reason` text DEFAULT NULL,
  `leave_status` smallint(6) NOT NULL DEFAULT 1,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_login_log`
--

CREATE TABLE `tbl_login_log` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED DEFAULT NULL,
  `super_admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL,
  `mobile` varchar(10) NOT NULL,
  `event_type` smallint(6) NOT NULL,
  `fail_reason` varchar(100) DEFAULT NULL,
  `session_id` bigint(20) UNSIGNED DEFAULT NULL,
  `device_type` varchar(20) DEFAULT NULL,
  `device_name` varchar(150) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_media`
--

CREATE TABLE `tbl_media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `entity_type` varchar(30) NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `media_type` smallint(6) NOT NULL DEFAULT 1,
  `purpose` varchar(30) DEFAULT NULL,
  `file_url` text NOT NULL,
  `file_name` varchar(200) DEFAULT NULL,
  `file_size` bigint(20) UNSIGNED DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_cover` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_notice`
--

CREATE TABLE `tbl_notice` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `audience` smallint(6) NOT NULL DEFAULT 1,
  `priority` smallint(6) NOT NULL DEFAULT 1,
  `publish_date` date NOT NULL DEFAULT curdate(),
  `expiry_date` date DEFAULT NULL,
  `is_pinned` tinyint(1) NOT NULL DEFAULT 0,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_notice_audience`
--

CREATE TABLE `tbl_notice_audience` (
  `notice_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `read_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_notification`
--

CREATE TABLE `tbl_notification` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `notif_type` smallint(6) NOT NULL,
  `title` varchar(200) NOT NULL,
  `body` text DEFAULT NULL,
  `ref_type` varchar(30) DEFAULT NULL,
  `ref_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_otp`
--

CREATE TABLE `tbl_otp` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mobile` varchar(10) NOT NULL,
  `purpose` smallint(6) NOT NULL,
  `otp_hash` text NOT NULL,
  `attempts` smallint(6) NOT NULL DEFAULT 0,
  `is_used` tinyint(1) NOT NULL DEFAULT 0,
  `expires_at` datetime NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_otp`
--

INSERT INTO `tbl_otp` (`id`, `mobile`, `purpose`, `otp_hash`, `attempts`, `is_used`, `expires_at`, `ip_address`, `created_at`) VALUES
(2, '8200043151', 1, '$2y$10$ocobTuEosSSOZnjGUOZywu8ylX1fq7lqp6mR.FAa/NNm23QvYCbT.', 0, 1, '2026-12-22 17:02:50', '2405:201:2035:39b7:ed17:9d25:29d6:ac08', '2026-12-22 16:57:50');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_property`
--

CREATE TABLE `tbl_property` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `listing_type` smallint(6) NOT NULL,
  `category` smallint(6) NOT NULL,
  `title` varchar(250) NOT NULL,
  `description` text DEFAULT NULL,
  `owner_customer_id` bigint(20) UNSIGNED NOT NULL,
  `posted_by` bigint(20) UNSIGNED NOT NULL,
  `state_id` bigint(20) UNSIGNED NOT NULL,
  `city_id` bigint(20) UNSIGNED NOT NULL,
  `area_id` bigint(20) UNSIGNED NOT NULL,
  `site_id` bigint(20) UNSIGNED DEFAULT NULL,
  `unit_id` bigint(20) UNSIGNED DEFAULT NULL,
  `society_name` varchar(200) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `landmark` varchar(200) DEFAULT NULL,
  `map_link` text DEFAULT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `bhk` smallint(6) DEFAULT NULL,
  `bathrooms` smallint(6) DEFAULT NULL,
  `balconies` smallint(6) DEFAULT NULL,
  `carpet_area` decimal(10,2) DEFAULT NULL,
  `builtup_area` decimal(10,2) DEFAULT NULL,
  `floor_no` int(11) DEFAULT NULL,
  `total_floors` int(11) DEFAULT NULL,
  `facing` varchar(20) DEFAULT NULL,
  `property_age_years` decimal(4,1) DEFAULT NULL,
  `furnishing` smallint(6) DEFAULT NULL,
  `price` decimal(14,2) NOT NULL,
  `price_negotiable` tinyint(1) NOT NULL DEFAULT 0,
  `deposit` decimal(14,2) DEFAULT NULL,
  `maintenance` decimal(12,2) DEFAULT NULL,
  `ownership_type` smallint(6) DEFAULT NULL,
  `possession_status` smallint(6) DEFAULT NULL,
  `loan_available` tinyint(1) DEFAULT NULL,
  `brokerage_pct` decimal(5,2) DEFAULT NULL,
  `available_from` date DEFAULT NULL,
  `preferred_tenant` smallint(6) DEFAULT NULL,
  `lease_months` smallint(6) DEFAULT NULL,
  `video_url` text DEFAULT NULL,
  `property_status` smallint(6) NOT NULL DEFAULT 1,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `allow_public_share` tinyint(1) NOT NULL DEFAULT 1,
  `share_token` char(36) NOT NULL DEFAULT uuid(),
  `view_count` int(11) NOT NULL DEFAULT 0,
  `call_count` int(11) NOT NULL DEFAULT 0,
  `whatsapp_count` int(11) NOT NULL DEFAULT 0,
  `share_count` int(11) NOT NULL DEFAULT 0,
  `last_viewed_at` datetime DEFAULT NULL,
  `listed_at` datetime NOT NULL DEFAULT current_timestamp(),
  `expires_at` date DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_property`
--

INSERT INTO `tbl_property` (`id`, `company_id`, `listing_type`, `category`, `title`, `description`, `owner_customer_id`, `posted_by`, `state_id`, `city_id`, `area_id`, `site_id`, `unit_id`, `society_name`, `address`, `landmark`, `map_link`, `lat`, `lng`, `bhk`, `bathrooms`, `balconies`, `carpet_area`, `builtup_area`, `floor_no`, `total_floors`, `facing`, `property_age_years`, `furnishing`, `price`, `price_negotiable`, `deposit`, `maintenance`, `ownership_type`, `possession_status`, `loan_available`, `brokerage_pct`, `available_from`, `preferred_tenant`, `lease_months`, `video_url`, `property_status`, `is_featured`, `allow_public_share`, `share_token`, `view_count`, `call_count`, `whatsapp_count`, `share_count`, `last_viewed_at`, `listed_at`, `expires_at`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`, `is_deleted`) VALUES
(1, 1, 2, 1, 'Residential Rent - Sunshine new', 'testing', 4, 1, 1, 1, 5, NULL, NULL, 'Maher Homes', '606, Titanium Business Park, near Makarba, Makarba, Ahmedabad, Gujarat 380051', NULL, 'https://www.google.com/maps/place/Maher+Homes+Rd,+Shela,+Gujarat+380057/@23.0090967,72.4520757,763m/data=!3m2!1e3!4b1!4m6!3m5!1s0x395e9bb46a2b6cd5:0x4708888ccfa13650!8m2!3d23.0090918!4d72.4546506!16s%2Fg%2F11ftbj9gqt?entry=ttu&g_ep=EgoyMDI2MTIwOS4wIKXMDSoASAFQAw%3D%3D', 23.0090967, 72.4520757, 3, 3, 1, 1890.00, 1560.00, 10, 11, 'West', 5.0, 3, 8800000.00, 1, 30000.00, 2780.00, NULL, NULL, 1, 2.00, '2026-12-24', NULL, NULL, 'https://www.youtube.com/watch?v=ODp3B_pQD48', 1, 0, 1, 'e5192b1c-f71e-11f1-9468-e765421ecfb6', 0, 0, 0, 0, NULL, '2026-12-13 17:59:08', NULL, 2, 1, NULL, '2026-12-13 17:59:08', '2026-12-13 17:59:08', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_property_amenity`
--

CREATE TABLE `tbl_property_amenity` (
  `property_id` bigint(20) UNSIGNED NOT NULL,
  `amenity_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_property_amenity`
--

INSERT INTO `tbl_property_amenity` (`property_id`, `amenity_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 8),
(1, 9),
(1, 10);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_property_image`
--

CREATE TABLE `tbl_property_image` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `property_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(500) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_property_image`
--

INSERT INTO `tbl_property_image` (`id`, `property_id`, `image_path`, `created_at`) VALUES
(1, 1, '../uploadfiles/property_images/company_1_employee_1_property_1_20261213_232908_f6f0586d.png', '2026-12-13 17:59:08'),
(2, 1, '../uploadfiles/property_images/company_1_employee_1_property_1_20261213_232908_c135e6cf.png', '2026-12-13 17:59:08'),
(3, 1, '../uploadfiles/property_images/company_1_employee_1_property_1_20261213_232908_2013346b.jpg', '2026-12-13 17:59:08'),
(4, 1, '../uploadfiles/property_images/company_1_employee_1_property_1_20261213_232908_bee94a06.png', '2026-12-13 17:59:09');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_property_log`
--

CREATE TABLE `tbl_property_log` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `property_id` bigint(20) UNSIGNED DEFAULT NULL,
  `land_id` bigint(20) UNSIGNED DEFAULT NULL,
  `unit_id` bigint(20) UNSIGNED DEFAULT NULL,
  `log_type` smallint(6) NOT NULL,
  `lead_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `device_type` varchar(20) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ;

--
-- Triggers `tbl_property_log`
--
DELIMITER $$
CREATE TRIGGER `trg_property_log_ai` AFTER INSERT ON `tbl_property_log` FOR EACH ROW BEGIN
  IF NEW.property_id IS NOT NULL THEN
    UPDATE tbl_property SET
      view_count     = view_count     + (NEW.log_type = 2),
      call_count     = call_count     + (NEW.log_type = 1),
      whatsapp_count = whatsapp_count + (NEW.log_type = 3),
      share_count    = share_count    + (NEW.log_type = 4),
      last_viewed_at = IF(NEW.log_type = 2, NOW(), last_viewed_at)
    WHERE id = NEW.property_id;
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_property_pg`
--

CREATE TABLE `tbl_property_pg` (
  `property_id` bigint(20) UNSIGNED NOT NULL,
  `sharing_type` smallint(6) NOT NULL,
  `total_beds` smallint(6) NOT NULL,
  `available_beds` smallint(6) NOT NULL,
  `gender` smallint(6) NOT NULL,
  `food_included` tinyint(1) NOT NULL DEFAULT 0,
  `meal_type` smallint(6) DEFAULT NULL,
  `visitors_allowed` tinyint(1) DEFAULT NULL,
  `curfew_time` time DEFAULT NULL,
  `rules` text DEFAULT NULL,
  `facilities` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`facilities`))
) ;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_property_preferred_tenant`
--

CREATE TABLE `tbl_property_preferred_tenant` (
  `property_id` bigint(20) UNSIGNED NOT NULL,
  `tenant_type` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_property_preferred_tenant`
--

INSERT INTO `tbl_property_preferred_tenant` (`property_id`, `tenant_type`) VALUES
(1, 1),
(1, 2);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_role`
--

CREATE TABLE `tbl_role` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(80) NOT NULL,
  `level` smallint(6) NOT NULL DEFAULT 5,
  `is_system` tinyint(1) NOT NULL DEFAULT 0,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_role`
--

INSERT INTO `tbl_role` (`id`, `company_id`, `name`, `level`, `is_system`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`, `is_deleted`) VALUES
(1, NULL, 'Owner', 1, 1, 1, NULL, NULL, '2026-12-11 14:44:27', '2026-12-11 14:44:27', 0),
(2, NULL, 'Manager', 2, 1, 1, NULL, NULL, '2026-12-11 14:44:27', '2026-12-11 14:44:27', 0),
(3, NULL, 'Broker', 3, 1, 1, NULL, NULL, '2026-12-11 14:44:27', '2026-12-11 14:44:27', 0),
(4, NULL, 'Sales Executive', 4, 1, 1, NULL, NULL, '2026-12-11 14:44:27', '2026-12-11 14:44:27', 0),
(5, NULL, 'Telecaller', 5, 1, 1, NULL, NULL, '2026-12-11 14:44:27', '2026-12-11 14:44:27', 0),
(6, NULL, 'Accountant', 5, 1, 1, NULL, NULL, '2026-12-11 14:44:27', '2026-12-11 14:44:27', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_role_permission`
--

CREATE TABLE `tbl_role_permission` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `module` varchar(40) NOT NULL,
  `can_view` tinyint(1) NOT NULL DEFAULT 0,
  `can_add` tinyint(1) NOT NULL DEFAULT 0,
  `can_edit` tinyint(1) NOT NULL DEFAULT 0,
  `can_delete` tinyint(1) NOT NULL DEFAULT 0,
  `can_export` tinyint(1) NOT NULL DEFAULT 0,
  `can_transfer` tinyint(1) NOT NULL DEFAULT 0,
  `data_scope` smallint(6) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_role_permission`
--

INSERT INTO `tbl_role_permission` (`id`, `role_id`, `module`, `can_view`, `can_add`, `can_edit`, `can_delete`, `can_export`, `can_transfer`, `data_scope`) VALUES
(1, 1, 'dashboard', 1, 1, 1, 1, 1, 1, 3),
(2, 1, 'builders', 1, 1, 1, 1, 1, 1, 3),
(3, 1, 'sites', 1, 1, 1, 1, 1, 1, 3),
(4, 1, 'wings', 1, 1, 1, 1, 1, 1, 3),
(5, 1, 'units', 1, 1, 1, 1, 1, 1, 3),
(6, 1, 'walkins', 1, 1, 1, 1, 1, 1, 3),
(7, 1, 'employees', 1, 1, 1, 1, 1, 1, 3),
(8, 1, 'customers', 1, 1, 1, 1, 1, 1, 3),
(9, 1, 'leads', 1, 1, 1, 1, 1, 1, 3),
(10, 1, 'followups', 1, 1, 1, 1, 1, 1, 3),
(11, 1, 'properties', 1, 1, 1, 1, 1, 1, 3),
(12, 1, 'lands', 1, 1, 1, 1, 1, 1, 3),
(13, 1, 'finance', 1, 1, 1, 1, 1, 1, 3),
(14, 1, 'attendance', 1, 1, 1, 1, 1, 1, 3),
(15, 1, 'locations', 1, 1, 1, 1, 1, 1, 3),
(16, 1, 'reports', 1, 1, 1, 1, 1, 1, 3),
(17, 1, 'notices', 1, 1, 1, 1, 1, 1, 3),
(18, 1, 'tasks', 1, 1, 1, 1, 1, 1, 3),
(19, 1, 'todos', 1, 1, 1, 1, 1, 1, 3);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_salary_slip`
--

CREATE TABLE `tbl_salary_slip` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `salary_month` tinyint(3) UNSIGNED NOT NULL,
  `salary_year` smallint(5) UNSIGNED NOT NULL,
  `details_json` longtext NOT NULL,
  `gross_actual` decimal(14,2) NOT NULL DEFAULT 0.00,
  `gross_payable` decimal(14,2) NOT NULL DEFAULT 0.00,
  `total_deductions` decimal(14,2) NOT NULL DEFAULT 0.00,
  `net_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_site`
--

CREATE TABLE `tbl_site` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `company_type` smallint(6) NOT NULL DEFAULT 1 CHECK (`company_type` = 1),
  `name` varchar(200) NOT NULL,
  `project_type` smallint(6) NOT NULL,
  `property_type` smallint(6) DEFAULT NULL,
  `state_id` bigint(20) UNSIGNED NOT NULL,
  `city_id` bigint(20) UNSIGNED NOT NULL,
  `area_id` bigint(20) UNSIGNED NOT NULL,
  `address` text DEFAULT NULL,
  `map_link` text DEFAULT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `total_wings` int(11) DEFAULT NULL,
  `total_units` int(11) DEFAULT NULL,
  `land_area` decimal(12,2) DEFAULT NULL,
  `land_area_unit` smallint(6) DEFAULT NULL,
  `launch_date` date DEFAULT NULL,
  `possession_date` date DEFAULT NULL,
  `rera_no` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `plot_document` varchar(500) DEFAULT NULL,
  `site_status` smallint(6) NOT NULL DEFAULT 2,
  `construction_status` smallint(6) NOT NULL DEFAULT 2,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `site_manager_employee_id` bigint(20) UNSIGNED DEFAULT NULL,
  `site_sr_engineer_employee_id` bigint(20) UNSIGNED DEFAULT NULL,
  `site_employee_id` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_site`
--

INSERT INTO `tbl_site` (`id`, `company_id`, `company_type`, `name`, `project_type`, `property_type`, `state_id`, `city_id`, `area_id`, `address`, `map_link`, `lat`, `lng`, `total_wings`, `total_units`, `land_area`, `land_area_unit`, `launch_date`, `possession_date`, `rera_no`, `description`, `plot_document`, `site_status`, `construction_status`, `status`, `created_by`, `site_manager_employee_id`, `site_sr_engineer_employee_id`, `site_employee_id`, `updated_by`, `created_at`, `updated_at`, `is_deleted`) VALUES
(1, 1, 1, 'Maher Homes', 1, 1, 1, 1, 5, '606, Titanium Business Park, near Makarba, Makarba, Ahmedabad, Gujarat 380051', NULL, 23.0096381, 72.4526329, 3, 30, 1250.00, NULL, '2026-12-13', '2026-12-13', 'RERA 1', NULL, '../uploadfiles/site_documents/company_1_site_new_20261213_144322_2660e3a6.png', 2, 2, 1, 1, 1, 1, 1, NULL, '2026-12-13 09:13:22', '2026-12-17 03:19:30', 1),
(2, 1, 1, 'mahet', 1, 1, 1, 1, 5, NULL, NULL, NULL, NULL, 3, 30, 2400.00, NULL, '2026-12-22', '2026-12-22', '202', NULL, 'company_1_site_new_20261222_225259_1471a897.jpg', 2, 2, 1, 1, 2, 1, 2, NULL, '2026-12-22 17:22:59', '2026-12-22 17:22:59', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_site_amenity`
--

CREATE TABLE `tbl_site_amenity` (
  `site_id` bigint(20) UNSIGNED NOT NULL,
  `amenity_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_site_image`
--

CREATE TABLE `tbl_site_image` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `site_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(500) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_site_image`
--

INSERT INTO `tbl_site_image` (`id`, `site_id`, `image_path`, `created_at`) VALUES
(1, 1, '../uploadfiles/site_images/company_1_employee_1_site_1_20261213_144322_13ff27e6.png', '2026-12-13 09:13:22'),
(2, 1, '../uploadfiles/site_images/company_1_employee_1_site_1_20261213_144322_c0335d6a.jpg', '2026-12-13 09:13:22'),
(3, 1, '../uploadfiles/site_images/company_1_employee_1_site_1_20261213_144322_903af951.png', '2026-12-13 09:13:22'),
(4, 2, 'company_1_employee_1_site_2_20261222_225259_79b72b27.png', '2026-12-22 17:22:59');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sms`
--

CREATE TABLE `tbl_sms` (
  `id` int(11) NOT NULL,
  `type` int(11) NOT NULL,
  `message` text NOT NULL,
  `number` varchar(15) NOT NULL,
  `response` text DEFAULT NULL,
  `message_url` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `tbl_sms`
--

INSERT INTO `tbl_sms` (`id`, `type`, `message`, `number`, `response`, `message_url`, `created_at`) VALUES
(1, 1, 'Dear User, use 192375 for Brokerhub as your login verification code. This code is valid for 5 minutes. Powered by Sunshine Infotech. DE', '8200043151', '{\"Status\":\"Failed\",\"Code\":\"003\",\"Description\":\"Provide valid Authentic Token Key\"}', 'http://sms1.powerstext.in/http-tokenkeyapi.php?authentic-key=3338636b6465736b3130301797690211&senderid=DISSEN&route=1&number=8200043151&message=Dear%20User%2C%20use%20192375%20for%20Brokerhub%20as%20your%20login%20verification%20code.%20This%20code%20is%20valid%20for%205%20minutes.%20Powered%20by%20Sunshine%20Infotech.%20DE&templateid=1677100000000402532', '2026-12-22 16:51:57'),
(2, 1, 'Dear User, use 353326 for Brokerhub as your login verification code. This code is valid for 5 minutes. Powered by Sunshine Infotech. DE', '8200043151', '{\"Status\":\"Failed\",\"Code\":\"003\",\"Description\":\"Provide valid Authentic Token Key\"}', 'http://sms1.powerstext.in/http-tokenkeyapi.php?authentic-key=3338636b6465736b3130301797690211&senderid=DISSEN&route=1&number=8200043151&message=Dear%20User%2C%20use%20353326%20for%20Brokerhub%20as%20your%20login%20verification%20code.%20This%20code%20is%20valid%20for%205%20minutes.%20Powered%20by%20Sunshine%20Infotech.%20DE&templateid=1677100000000402532', '2026-12-22 16:57:06'),
(3, 1, 'Dear User, use 112842 for Brokerhub as your login verification code. This code is valid for 5 minutes. Powered by Sunshine Infotech. DE', '8200043151', '{\"Status\":\"Success\",\"Code\":\"000\",\"Credit\":1,\"Message-Id\":\"MzM5Mjc4NjM=\",\"Description\":\"Message has been Sent Successfully.\"}', 'http://sms1.powerstext.in/http-tokenkeyapi.php?authentic-key=3338747261636b6465736b3130301797690211&senderid=DISSEN&route=1&number=8200043151&message=Dear%20User%2C%20use%20112842%20for%20Brokerhub%20as%20your%20login%20verification%20code.%20This%20code%20is%20valid%20for%205%20minutes.%20Powered%20by%20Sunshine%20Infotech.%20DE&templateid=1677100000000402532', '2026-12-22 16:57:51');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_state`
--

CREATE TABLE `tbl_state` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `code` varchar(10) DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_state`
--

INSERT INTO `tbl_state` (`id`, `name`, `code`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`, `is_deleted`) VALUES
(1, 'Gujrat', 'GJ', 1, NULL, NULL, '2026-12-11 17:46:23', '2026-12-11 17:48:03', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_super_admin`
--

CREATE TABLE `tbl_super_admin` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `mobile` varchar(10) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password_hash` text NOT NULL,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_task`
--

CREATE TABLE `tbl_task` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `task_type` varchar(80) DEFAULT NULL,
  `assigned_to` bigint(20) UNSIGNED NOT NULL,
  `site_id` bigint(20) UNSIGNED DEFAULT NULL,
  `priority` smallint(6) NOT NULL DEFAULT 2,
  `due_at` datetime NOT NULL,
  `lead_id` bigint(20) UNSIGNED DEFAULT NULL,
  `property_id` bigint(20) UNSIGNED DEFAULT NULL,
  `task_status` smallint(6) NOT NULL DEFAULT 1,
  `started_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_task_attachment`
--

CREATE TABLE `tbl_task_attachment` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `task_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `file_name` varchar(120) NOT NULL,
  `original_name` varchar(180) NOT NULL,
  `mime_type` varchar(80) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_task_comment`
--

CREATE TABLE `tbl_task_comment` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `task_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `body` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_task_status_history`
--

CREATE TABLE `tbl_task_status_history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `task_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `old_status` smallint(6) NOT NULL,
  `new_status` smallint(6) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_todo`
--

CREATE TABLE `tbl_todo` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `notes` text DEFAULT NULL,
  `due_at` datetime DEFAULT NULL,
  `reminder_at` datetime DEFAULT NULL,
  `todo_status` smallint(6) NOT NULL DEFAULT 1,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_transaction`
--

CREATE TABLE `tbl_transaction` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `txn_type` smallint(6) NOT NULL CHECK (`txn_type` in (1,2)),
  `txn_date` date NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(14,2) NOT NULL CHECK (`amount` > 0),
  `payment_mode` smallint(6) NOT NULL,
  `reference_no` varchar(60) DEFAULT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `paid_to` varchar(150) DEFAULT NULL,
  `paid_by` bigint(20) UNSIGNED DEFAULT NULL,
  `lead_id` bigint(20) UNSIGNED DEFAULT NULL,
  `property_id` bigint(20) UNSIGNED DEFAULT NULL,
  `unit_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_transaction_category`
--

CREATE TABLE `tbl_transaction_category` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `txn_type` smallint(6) NOT NULL,
  `name` varchar(100) NOT NULL,
  `nature` smallint(6) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_unit`
--

CREATE TABLE `tbl_unit` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `site_id` bigint(20) UNSIGNED NOT NULL,
  `wing_id` bigint(20) UNSIGNED NOT NULL,
  `floor_no` int(11) NOT NULL,
  `unit_no` varchar(20) NOT NULL,
  `unit_type` smallint(6) NOT NULL,
  `facing` varchar(20) DEFAULT NULL,
  `furnishing` smallint(6) DEFAULT NULL,
  `carpet_area` decimal(10,2) NOT NULL,
  `builtup_area` decimal(10,2) DEFAULT NULL,
  `super_builtup_area` decimal(10,2) DEFAULT NULL,
  `base_price` decimal(14,2) NOT NULL,
  `parking_charges` decimal(12,2) DEFAULT 0.00,
  `other_charges` decimal(12,2) DEFAULT 0.00,
  `total_price` decimal(14,2) GENERATED ALWAYS AS (`base_price` + coalesce(`parking_charges`,0) + coalesce(`other_charges`,0)) STORED,
  `booking_amount` decimal(14,2) DEFAULT NULL,
  `unit_status` smallint(6) NOT NULL DEFAULT 1,
  `booked_by_customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `booked_on` date DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_walkin`
--

CREATE TABLE `tbl_walkin` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `token_number` varchar(10) DEFAULT NULL,
  `token_date` date DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `mobile` varchar(10) NOT NULL CHECK (`mobile` regexp '^[0-9]{10}$'),
  `whatsapp_number` varchar(10) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `interest_type` smallint(6) NOT NULL,
  `property_category` smallint(6) DEFAULT NULL,
  `bhk` smallint(6) DEFAULT NULL,
  `budget_min` decimal(14,2) DEFAULT NULL,
  `budget_max` decimal(14,2) DEFAULT NULL,
  `preferred_area_id` bigint(20) UNSIGNED DEFAULT NULL,
  `state_id` bigint(20) UNSIGNED DEFAULT NULL,
  `city_id` bigint(20) UNSIGNED DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `visited_site_id` bigint(20) UNSIGNED DEFAULT NULL,
  `visit_at` datetime NOT NULL DEFAULT current_timestamp(),
  `guided_at` datetime DEFAULT NULL,
  `visit_source` smallint(6) NOT NULL DEFAULT 1,
  `assigned_to` bigint(20) UNSIGNED NOT NULL,
  `remarks` text DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_wing`
--

CREATE TABLE `tbl_wing` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `site_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(60) NOT NULL,
  `total_floors` int(11) NOT NULL,
  `units_per_floor` int(11) NOT NULL,
  `has_lift` tinyint(1) NOT NULL DEFAULT 1,
  `status` smallint(6) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 1,
  `active_name` varchar(60) GENERATED ALWAYS AS (case when `is_deleted` = 1 then `name` else NULL end) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_wing`
--

INSERT INTO `tbl_wing` (`id`, `company_id`, `site_id`, `name`, `total_floors`, `units_per_floor`, `has_lift`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`, `is_deleted`) VALUES
(1, 1, 1, 'AA', 30, 4, 1, 1, 1, NULL, '2026-12-13 12:01:15', '2026-12-13 12:37:22', 2),
(2, 1, 1, 'AB', 30, 4, 1, 1, 1, NULL, '2026-12-13 12:01:15', '2026-12-13 12:37:24', 2),
(3, 1, 1, 'AC', 30, 4, 1, 1, 1, NULL, '2026-12-13 12:01:15', '2026-12-13 12:37:31', 2),
(8, 1, 1, 'A', 10, 4, 1, 1, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:37:34', 1),
(9, 1, 1, 'B', 10, 4, 1, 1, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:37:35', 1),
(10, 1, 1, 'C', 10, 4, 1, 1, 1, NULL, '2026-12-13 12:36:34', '2026-12-13 12:37:38', 1);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_employee_open_leads`
-- (See below for the actual view)
--
CREATE TABLE `v_employee_open_leads` (
`employee_id` bigint(20) unsigned
,`company_id` bigint(20) unsigned
,`full_name` varchar(150)
,`open_leads` bigint(21)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_login_eligibility`
-- (See below for the actual view)
--
CREATE TABLE `v_login_eligibility` (
`employee_id` bigint(20) unsigned
,`mobile` varchar(10)
,`company_id` bigint(20) unsigned
,`can_login` int(1)
,`block_reason` varchar(20)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_property_stats`
-- (See below for the actual view)
--
CREATE TABLE `v_property_stats` (
`id` bigint(20) unsigned
,`company_id` bigint(20) unsigned
,`listing_type` smallint(6)
,`category` smallint(6)
,`title` varchar(250)
,`description` text
,`owner_customer_id` bigint(20) unsigned
,`posted_by` bigint(20) unsigned
,`state_id` bigint(20) unsigned
,`city_id` bigint(20) unsigned
,`area_id` bigint(20) unsigned
,`site_id` bigint(20) unsigned
,`unit_id` bigint(20) unsigned
,`society_name` varchar(200)
,`address` text
,`landmark` varchar(200)
,`map_link` text
,`lat` decimal(10,7)
,`lng` decimal(10,7)
,`bhk` smallint(6)
,`bathrooms` smallint(6)
,`balconies` smallint(6)
,`carpet_area` decimal(10,2)
,`builtup_area` decimal(10,2)
,`floor_no` int(11)
,`total_floors` int(11)
,`facing` varchar(20)
,`property_age_years` decimal(4,1)
,`furnishing` smallint(6)
,`price` decimal(14,2)
,`price_negotiable` tinyint(1)
,`deposit` decimal(14,2)
,`maintenance` decimal(12,2)
,`ownership_type` smallint(6)
,`possession_status` smallint(6)
,`loan_available` tinyint(1)
,`brokerage_pct` decimal(5,2)
,`available_from` date
,`preferred_tenant` smallint(6)
,`lease_months` smallint(6)
,`video_url` text
,`property_status` smallint(6)
,`is_featured` tinyint(1)
,`allow_public_share` tinyint(1)
,`share_token` char(36)
,`view_count` int(11)
,`call_count` int(11)
,`whatsapp_count` int(11)
,`share_count` int(11)
,`last_viewed_at` datetime
,`listed_at` datetime
,`expires_at` date
,`status` smallint(6)
,`created_by` bigint(20) unsigned
,`updated_by` bigint(20) unsigned
,`created_at` datetime
,`updated_at` datetime
,`is_deleted` tinyint(1)
,`listing_age_days` int(8)
,`unique_viewers` bigint(21)
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_amenity`
--
ALTER TABLE `tbl_amenity`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `tbl_area`
--
ALTER TABLE `tbl_area`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `city_id` (`city_id`,`name`),
  ADD KEY `fk_tbl_area_state_id` (`state_id`),
  ADD KEY `idx_area_city` (`city_id`),
  ADD KEY `fk_tbl_area_updated_by` (`updated_by`);

--
-- Indexes for table `tbl_attendance`
--
ALTER TABLE `tbl_attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employee_id` (`employee_id`,`work_date`),
  ADD KEY `idx_att_company_date` (`company_id`,`work_date`),
  ADD KEY `fk_tbl_attendance_created_by` (`created_by`),
  ADD KEY `fk_tbl_attendance_updated_by` (`updated_by`);

--
-- Indexes for table `tbl_audit_log`
--
ALTER TABLE `tbl_audit_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_audit_rec` (`table_name`,`record_id`);

--
-- Indexes for table `tbl_city`
--
ALTER TABLE `tbl_city`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `state_id` (`state_id`,`name`),
  ADD KEY `idx_city_state` (`state_id`),
  ADD KEY `fk_tbl_city_updated_by` (`updated_by`);

--
-- Indexes for table `tbl_company`
--
ALTER TABLE `tbl_company`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`,`type`),
  ADD KEY `fk_tbl_company_state_id` (`state_id`),
  ADD KEY `fk_tbl_company_area_id` (`area_id`),
  ADD KEY `idx_company_type` (`type`,`verification_status`),
  ADD KEY `idx_company_city` (`city_id`),
  ADD KEY `fk_company_verified_by` (`verified_by`),
  ADD KEY `fk_tbl_company_created_by` (`created_by`),
  ADD KEY `fk_tbl_company_updated_by` (`updated_by`);

--
-- Indexes for table `tbl_company_page_permission`
--
ALTER TABLE `tbl_company_page_permission`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_company_page_access` (`company_id`,`page_key`);

--
-- Indexes for table `tbl_customer`
--
ALTER TABLE `tbl_customer`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `company_id` (`company_id`,`mobile`),
  ADD KEY `fk_tbl_customer_state_id` (`state_id`),
  ADD KEY `fk_tbl_customer_city_id` (`city_id`),
  ADD KEY `fk_tbl_customer_area_id` (`area_id`),
  ADD KEY `fk_tbl_customer_source_id` (`source_id`),
  ADD KEY `fk_tbl_customer_assigned_to` (`assigned_to`),
  ADD KEY `idx_customer_assigned` (`company_id`,`assigned_to`),
  ADD KEY `fk_tbl_customer_created_by` (`created_by`),
  ADD KEY `fk_tbl_customer_updated_by` (`updated_by`);

--
-- Indexes for table `tbl_employee`
--
ALTER TABLE `tbl_employee`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mobile` (`mobile`),
  ADD UNIQUE KEY `company_id` (`company_id`,`id`),
  ADD KEY `fk_tbl_employee_role_id` (`role_id`),
  ADD KEY `idx_employee_company` (`company_id`,`status`),
  ADD KEY `idx_employee_report` (`reporting_to`),
  ADD KEY `fk_tbl_employee_created_by` (`created_by`),
  ADD KEY `fk_tbl_employee_updated_by` (`updated_by`),
  ADD KEY `idx_otp` (`otp`);

--
-- Indexes for table `tbl_employee_permission`
--
ALTER TABLE `tbl_employee_permission`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employee_id` (`employee_id`,`module`);

--
-- Indexes for table `tbl_employee_session`
--
ALTER TABLE `tbl_employee_session`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_session_emp` (`employee_id`);

--
-- Indexes for table `tbl_finance_account`
--
ALTER TABLE `tbl_finance_account`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_finance_account_company_active` (`company_id`,`is_deleted`,`status`),
  ADD KEY `fk_finance_account_created_by` (`created_by`),
  ADD KEY `fk_finance_account_updated_by` (`updated_by`);

--
-- Indexes for table `tbl_finance_transfer`
--
ALTER TABLE `tbl_finance_transfer`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_finance_transfer_company_date` (`company_id`,`transfer_date`,`is_deleted`),
  ADD KEY `idx_finance_transfer_from` (`from_account_id`),
  ADD KEY `idx_finance_transfer_to` (`to_account_id`),
  ADD KEY `fk_finance_transfer_created_by` (`created_by`);

--
-- Indexes for table `tbl_followup`
--
ALTER TABLE `tbl_followup`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`,`assigned_to`),
  ADD KEY `fk_tbl_followup_customer_id` (`customer_id`),
  ADD KEY `fk_tbl_followup_property_id` (`property_id`),
  ADD KEY `fk_tbl_followup_unit_id` (`unit_id`),
  ADD KEY `fk_tbl_followup_next_followup_id` (`next_followup_id`),
  ADD KEY `idx_followup_assigned` (`assigned_to`,`followup_status`,`scheduled_at`),
  ADD KEY `idx_followup_lead` (`lead_id`),
  ADD KEY `fk_tbl_followup_created_by` (`created_by`),
  ADD KEY `fk_tbl_followup_updated_by` (`updated_by`);

--
-- Indexes for table `tbl_house_detail`
--
ALTER TABLE `tbl_house_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_house_company_site` (`company_id`,`site_id`,`is_deleted`),
  ADD KEY `idx_house_wing` (`wing_id`),
  ADD KEY `fk_tbl_house_detail_booked_by_customer_id` (`booked_by_customer_id`);

--
-- Indexes for table `tbl_land`
--
ALTER TABLE `tbl_land`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tbl_land_owner_customer_id` (`owner_customer_id`),
  ADD KEY `fk_tbl_land_state_id` (`state_id`),
  ADD KEY `fk_tbl_land_city_id` (`city_id`),
  ADD KEY `fk_tbl_land_area_id` (`area_id`),
  ADD KEY `fk_tbl_land_posted_by` (`posted_by`),
  ADD KEY `idx_land_company` (`company_id`,`land_status`),
  ADD KEY `fk_tbl_land_created_by` (`created_by`),
  ADD KEY `fk_tbl_land_updated_by` (`updated_by`);

--
-- Indexes for table `tbl_lead`
--
ALTER TABLE `tbl_lead`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`,`assigned_to`),
  ADD KEY `fk_tbl_lead_customer_id` (`customer_id`),
  ADD KEY `fk_tbl_lead_walkin_id` (`walkin_id`),
  ADD KEY `fk_tbl_lead_state_id` (`state_id`),
  ADD KEY `fk_tbl_lead_city_id` (`city_id`),
  ADD KEY `fk_tbl_lead_area_id` (`area_id`),
  ADD KEY `fk_tbl_lead_source_id` (`source_id`),
  ADD KEY `idx_lead_company_stage` (`company_id`,`stage`,`priority`),
  ADD KEY `idx_lead_assigned` (`assigned_to`,`stage`),
  ADD KEY `idx_lead_mobile` (`company_id`,`mobile`),
  ADD KEY `idx_lead_next_fu` (`next_followup_at`),
  ADD KEY `fk_tbl_lead_created_by` (`created_by`),
  ADD KEY `fk_tbl_lead_updated_by` (`updated_by`);

--
-- Indexes for table `tbl_lead_activity`
--
ALTER TABLE `tbl_lead_activity`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tbl_lead_activity_company_id` (`company_id`),
  ADD KEY `fk_tbl_lead_activity_employee_id` (`employee_id`),
  ADD KEY `idx_lead_activity` (`lead_id`,`created_at` DESC);

--
-- Indexes for table `tbl_lead_shortlist`
--
ALTER TABLE `tbl_lead_shortlist`
  ADD PRIMARY KEY (`lead_id`,`property_id`),
  ADD KEY `fk_tbl_lead_shortlist_property_id` (`property_id`),
  ADD KEY `fk_tbl_lead_shortlist_added_by` (`added_by`);

--
-- Indexes for table `tbl_lead_source`
--
ALTER TABLE `tbl_lead_source`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tbl_lead_source_company_id` (`company_id`),
  ADD KEY `fk_tbl_lead_source_created_by` (`created_by`),
  ADD KEY `fk_tbl_lead_source_updated_by` (`updated_by`);

--
-- Indexes for table `tbl_lead_transfer`
--
ALTER TABLE `tbl_lead_transfer`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`,`from_employee_id`),
  ADD KEY `company_id_2` (`company_id`,`to_employee_id`),
  ADD KEY `fk_tbl_lead_transfer_transferred_by` (`transferred_by`),
  ADD KEY `idx_transfer_lead` (`lead_id`,`created_at` DESC);

--
-- Indexes for table `tbl_leave`
--
ALTER TABLE `tbl_leave`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tbl_leave_company_id` (`company_id`),
  ADD KEY `fk_tbl_leave_employee_id` (`employee_id`),
  ADD KEY `fk_tbl_leave_approved_by` (`approved_by`),
  ADD KEY `fk_tbl_leave_created_by` (`created_by`),
  ADD KEY `fk_tbl_leave_updated_by` (`updated_by`);

--
-- Indexes for table `tbl_login_log`
--
ALTER TABLE `tbl_login_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tbl_login_log_super_admin_id` (`super_admin_id`),
  ADD KEY `fk_tbl_login_log_session_id` (`session_id`),
  ADD KEY `idx_login_emp` (`employee_id`,`created_at` DESC),
  ADD KEY `idx_login_comp` (`company_id`,`created_at` DESC);

--
-- Indexes for table `tbl_media`
--
ALTER TABLE `tbl_media`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tbl_media_company_id` (`company_id`),
  ADD KEY `idx_media_entity` (`entity_type`,`entity_id`),
  ADD KEY `fk_tbl_media_created_by` (`created_by`);

--
-- Indexes for table `tbl_notice`
--
ALTER TABLE `tbl_notice`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tbl_notice_company_id` (`company_id`),
  ADD KEY `fk_tbl_notice_created_by` (`created_by`),
  ADD KEY `fk_tbl_notice_updated_by` (`updated_by`);

--
-- Indexes for table `tbl_notice_audience`
--
ALTER TABLE `tbl_notice_audience`
  ADD PRIMARY KEY (`notice_id`,`employee_id`),
  ADD KEY `fk_tbl_notice_audience_employee_id` (`employee_id`);

--
-- Indexes for table `tbl_notification`
--
ALTER TABLE `tbl_notification`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tbl_notification_company_id` (`company_id`),
  ADD KEY `idx_notif_emp` (`employee_id`,`is_read`,`created_at` DESC);

--
-- Indexes for table `tbl_otp`
--
ALTER TABLE `tbl_otp`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_otp_mobile` (`mobile`,`purpose`,`created_at` DESC);

--
-- Indexes for table `tbl_property`
--
ALTER TABLE `tbl_property`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `share_token` (`share_token`),
  ADD KEY `fk_tbl_property_owner_customer_id` (`owner_customer_id`),
  ADD KEY `fk_tbl_property_posted_by` (`posted_by`),
  ADD KEY `fk_tbl_property_state_id` (`state_id`),
  ADD KEY `fk_tbl_property_area_id` (`area_id`),
  ADD KEY `fk_tbl_property_site_id` (`site_id`),
  ADD KEY `fk_tbl_property_unit_id` (`unit_id`),
  ADD KEY `idx_property_company` (`company_id`,`listing_type`,`property_status`),
  ADD KEY `idx_property_loc` (`city_id`,`area_id`),
  ADD KEY `idx_property_match` (`listing_type`,`category`,`bhk`,`price`),
  ADD KEY `fk_tbl_property_created_by` (`created_by`),
  ADD KEY `fk_tbl_property_updated_by` (`updated_by`);

--
-- Indexes for table `tbl_property_amenity`
--
ALTER TABLE `tbl_property_amenity`
  ADD PRIMARY KEY (`property_id`,`amenity_id`),
  ADD KEY `fk_tbl_property_amenity_amenity_id` (`amenity_id`);

--
-- Indexes for table `tbl_property_image`
--
ALTER TABLE `tbl_property_image`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tbl_property_image_property` (`property_id`);

--
-- Indexes for table `tbl_property_log`
--
ALTER TABLE `tbl_property_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tbl_property_log_company_id` (`company_id`),
  ADD KEY `fk_tbl_property_log_land_id` (`land_id`),
  ADD KEY `fk_tbl_property_log_unit_id` (`unit_id`),
  ADD KEY `fk_tbl_property_log_customer_id` (`customer_id`),
  ADD KEY `idx_plog_property` (`property_id`,`log_type`,`created_at` DESC),
  ADD KEY `idx_plog_employee` (`employee_id`,`created_at` DESC),
  ADD KEY `idx_plog_lead` (`lead_id`);

--
-- Indexes for table `tbl_property_pg`
--
ALTER TABLE `tbl_property_pg`
  ADD PRIMARY KEY (`property_id`);

--
-- Indexes for table `tbl_property_preferred_tenant`
--
ALTER TABLE `tbl_property_preferred_tenant`
  ADD PRIMARY KEY (`property_id`,`tenant_type`);

--
-- Indexes for table `tbl_role`
--
ALTER TABLE `tbl_role`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tbl_role_company_id` (`company_id`),
  ADD KEY `fk_tbl_role_created_by` (`created_by`),
  ADD KEY `fk_tbl_role_updated_by` (`updated_by`);

--
-- Indexes for table `tbl_role_permission`
--
ALTER TABLE `tbl_role_permission`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_id` (`role_id`,`module`);

--
-- Indexes for table `tbl_salary_slip`
--
ALTER TABLE `tbl_salary_slip`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_salary_employee_month` (`company_id`,`employee_id`,`salary_month`,`salary_year`),
  ADD KEY `idx_salary_month` (`company_id`,`salary_year`,`salary_month`),
  ADD KEY `fk_salary_employee` (`employee_id`),
  ADD KEY `fk_salary_created_by` (`created_by`),
  ADD KEY `fk_salary_updated_by` (`updated_by`);

--
-- Indexes for table `tbl_site`
--
ALTER TABLE `tbl_site`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`,`company_type`),
  ADD KEY `fk_tbl_site_state_id` (`state_id`),
  ADD KEY `fk_tbl_site_area_id` (`area_id`),
  ADD KEY `idx_site_company` (`company_id`,`site_status`),
  ADD KEY `idx_site_loc` (`city_id`,`area_id`),
  ADD KEY `fk_tbl_site_created_by` (`created_by`),
  ADD KEY `fk_tbl_site_updated_by` (`updated_by`);

--
-- Indexes for table `tbl_site_amenity`
--
ALTER TABLE `tbl_site_amenity`
  ADD PRIMARY KEY (`site_id`,`amenity_id`),
  ADD KEY `fk_tbl_site_amenity_amenity_id` (`amenity_id`);

--
-- Indexes for table `tbl_site_image`
--
ALTER TABLE `tbl_site_image`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tbl_site_image_site` (`site_id`);

--
-- Indexes for table `tbl_sms`
--
ALTER TABLE `tbl_sms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_state`
--
ALTER TABLE `tbl_state`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD KEY `fk_tbl_state_updated_by` (`updated_by`);

--
-- Indexes for table `tbl_super_admin`
--
ALTER TABLE `tbl_super_admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mobile` (`mobile`);

--
-- Indexes for table `tbl_task`
--
ALTER TABLE `tbl_task`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tbl_task_company_id` (`company_id`),
  ADD KEY `fk_tbl_task_lead_id` (`lead_id`),
  ADD KEY `fk_tbl_task_property_id` (`property_id`),
  ADD KEY `idx_task_assigned` (`assigned_to`,`task_status`,`due_at`),
  ADD KEY `fk_tbl_task_created_by` (`created_by`),
  ADD KEY `fk_tbl_task_updated_by` (`updated_by`),
  ADD KEY `fk_tbl_task_site_id` (`site_id`);

--
-- Indexes for table `tbl_task_attachment`
--
ALTER TABLE `tbl_task_attachment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_task_attachment_task` (`company_id`,`task_id`),
  ADD KEY `fk_task_attachment_task` (`task_id`),
  ADD KEY `fk_task_attachment_employee` (`employee_id`);

--
-- Indexes for table `tbl_task_comment`
--
ALTER TABLE `tbl_task_comment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_task_comment_task` (`company_id`,`task_id`,`created_at`),
  ADD KEY `fk_task_comment_task` (`task_id`),
  ADD KEY `fk_task_comment_employee` (`employee_id`);

--
-- Indexes for table `tbl_task_status_history`
--
ALTER TABLE `tbl_task_status_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_task_history_task` (`company_id`,`task_id`,`created_at`),
  ADD KEY `fk_task_history_task` (`task_id`),
  ADD KEY `fk_task_history_employee` (`employee_id`);

--
-- Indexes for table `tbl_todo`
--
ALTER TABLE `tbl_todo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tbl_todo_company_id` (`company_id`),
  ADD KEY `fk_tbl_todo_employee_id` (`employee_id`),
  ADD KEY `fk_tbl_todo_created_by` (`created_by`),
  ADD KEY `fk_tbl_todo_updated_by` (`updated_by`);

--
-- Indexes for table `tbl_transaction`
--
ALTER TABLE `tbl_transaction`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tbl_transaction_category_id` (`category_id`),
  ADD KEY `fk_tbl_transaction_customer_id` (`customer_id`),
  ADD KEY `fk_tbl_transaction_paid_by` (`paid_by`),
  ADD KEY `fk_tbl_transaction_lead_id` (`lead_id`),
  ADD KEY `fk_tbl_transaction_property_id` (`property_id`),
  ADD KEY `fk_tbl_transaction_unit_id` (`unit_id`),
  ADD KEY `idx_txn_company_date` (`company_id`,`txn_type`,`txn_date` DESC),
  ADD KEY `fk_tbl_transaction_created_by` (`created_by`),
  ADD KEY `fk_tbl_transaction_updated_by` (`updated_by`),
  ADD KEY `idx_transaction_account_date` (`company_id`,`account_id`,`txn_date`,`is_deleted`);

--
-- Indexes for table `tbl_transaction_category`
--
ALTER TABLE `tbl_transaction_category`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `company_id` (`company_id`,`txn_type`,`name`),
  ADD KEY `fk_tbl_transaction_category_created_by` (`created_by`),
  ADD KEY `fk_tbl_transaction_category_updated_by` (`updated_by`);

--
-- Indexes for table `tbl_unit`
--
ALTER TABLE `tbl_unit`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `wing_id` (`wing_id`,`unit_no`),
  ADD KEY `fk_tbl_unit_company_id` (`company_id`),
  ADD KEY `fk_tbl_unit_booked_by_customer_id` (`booked_by_customer_id`),
  ADD KEY `idx_unit_site_status` (`site_id`,`unit_status`),
  ADD KEY `fk_tbl_unit_created_by` (`created_by`),
  ADD KEY `fk_tbl_unit_updated_by` (`updated_by`);

--
-- Indexes for table `tbl_walkin`
--
ALTER TABLE `tbl_walkin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_walkin_reception_daily` (`company_id`,`token_date`,`token_number`),
  ADD KEY `company_id` (`company_id`,`assigned_to`),
  ADD KEY `fk_tbl_walkin_preferred_area_id` (`preferred_area_id`),
  ADD KEY `fk_tbl_walkin_visited_site_id` (`visited_site_id`),
  ADD KEY `idx_walkin_company` (`company_id`,`visit_at` DESC),
  ADD KEY `fk_tbl_walkin_created_by` (`created_by`),
  ADD KEY `fk_tbl_walkin_updated_by` (`updated_by`),
  ADD KEY `idx_walkin_customer` (`customer_id`),
  ADD KEY `fk_tbl_walkin_state_id` (`state_id`),
  ADD KEY `fk_tbl_walkin_city_id` (`city_id`);

--
-- Indexes for table `tbl_wing`
--
ALTER TABLE `tbl_wing`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_tbl_wing_site_active_name` (`site_id`,`active_name`),
  ADD KEY `fk_tbl_wing_company_id` (`company_id`),
  ADD KEY `fk_tbl_wing_created_by` (`created_by`),
  ADD KEY `fk_tbl_wing_updated_by` (`updated_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_amenity`
--
ALTER TABLE `tbl_amenity`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_area`
--
ALTER TABLE `tbl_area`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `tbl_attendance`
--
ALTER TABLE `tbl_attendance`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_audit_log`
--
ALTER TABLE `tbl_audit_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_city`
--
ALTER TABLE `tbl_city`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `tbl_company`
--
ALTER TABLE `tbl_company`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_company_page_permission`
--
ALTER TABLE `tbl_company_page_permission`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=712;

--
-- AUTO_INCREMENT for table `tbl_customer`
--
ALTER TABLE `tbl_customer`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_employee`
--
ALTER TABLE `tbl_employee`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_employee_permission`
--
ALTER TABLE `tbl_employee_permission`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=914;

--
-- AUTO_INCREMENT for table `tbl_employee_session`
--
ALTER TABLE `tbl_employee_session`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_finance_account`
--
ALTER TABLE `tbl_finance_account`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_finance_transfer`
--
ALTER TABLE `tbl_finance_transfer`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_followup`
--
ALTER TABLE `tbl_followup`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_house_detail`
--
ALTER TABLE `tbl_house_detail`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT for table `tbl_land`
--
ALTER TABLE `tbl_land`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_lead`
--
ALTER TABLE `tbl_lead`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_lead_activity`
--
ALTER TABLE `tbl_lead_activity`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_lead_source`
--
ALTER TABLE `tbl_lead_source`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_lead_transfer`
--
ALTER TABLE `tbl_lead_transfer`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_leave`
--
ALTER TABLE `tbl_leave`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_login_log`
--
ALTER TABLE `tbl_login_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_media`
--
ALTER TABLE `tbl_media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_notice`
--
ALTER TABLE `tbl_notice`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_notification`
--
ALTER TABLE `tbl_notification`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_otp`
--
ALTER TABLE `tbl_otp`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_property`
--
ALTER TABLE `tbl_property`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_property_image`
--
ALTER TABLE `tbl_property_image`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_property_log`
--
ALTER TABLE `tbl_property_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_role`
--
ALTER TABLE `tbl_role`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_role_permission`
--
ALTER TABLE `tbl_role_permission`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tbl_salary_slip`
--
ALTER TABLE `tbl_salary_slip`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_site`
--
ALTER TABLE `tbl_site`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_site_image`
--
ALTER TABLE `tbl_site_image`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_sms`
--
ALTER TABLE `tbl_sms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_state`
--
ALTER TABLE `tbl_state`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_super_admin`
--
ALTER TABLE `tbl_super_admin`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_task`
--
ALTER TABLE `tbl_task`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_task_attachment`
--
ALTER TABLE `tbl_task_attachment`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_task_comment`
--
ALTER TABLE `tbl_task_comment`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_task_status_history`
--
ALTER TABLE `tbl_task_status_history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_todo`
--
ALTER TABLE `tbl_todo`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_transaction`
--
ALTER TABLE `tbl_transaction`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_transaction_category`
--
ALTER TABLE `tbl_transaction_category`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_unit`
--
ALTER TABLE `tbl_unit`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_walkin`
--
ALTER TABLE `tbl_walkin`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_wing`
--
ALTER TABLE `tbl_wing`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

-- --------------------------------------------------------

--
-- Structure for view `v_employee_open_leads`
--
DROP TABLE IF EXISTS `v_employee_open_leads`;

CREATE ALGORITHM=UNDEFINED DEFINER=`u362442499_brokerhub`@`127.0.0.1` SQL SECURITY DEFINER VIEW `v_employee_open_leads`  AS SELECT `e`.`id` AS `employee_id`, `e`.`company_id` AS `company_id`, `e`.`full_name` AS `full_name`, count(case when `l`.`stage` not in (5,6) and `l`.`is_deleted` = 0 then `l`.`id` end) AS `open_leads` FROM (`tbl_employee` `e` left join `tbl_lead` `l` on(`l`.`assigned_to` = `e`.`id`)) GROUP BY `e`.`id`, `e`.`company_id`, `e`.`full_name` ;

-- --------------------------------------------------------

--
-- Structure for view `v_login_eligibility`
--
DROP TABLE IF EXISTS `v_login_eligibility`;

CREATE ALGORITHM=UNDEFINED DEFINER=`u362442499_brokerhub`@`127.0.0.1` SQL SECURITY DEFINER VIEW `v_login_eligibility`  AS SELECT `e`.`id` AS `employee_id`, `e`.`mobile` AS `mobile`, `e`.`company_id` AS `company_id`, `e`.`status`= 1 and `e`.`is_deleted` = 0 and (`e`.`locked_until` is null or `e`.`locked_until` < current_timestamp()) and `c`.`verification_status` = 1 and `c`.`status` = 1 and `c`.`is_deleted` = 0 and (`c`.`plan_expires_on` is null or `c`.`plan_expires_on` >= curdate()) AS `can_login`, CASE WHEN `c`.`verification_status` <> 1 THEN 'company_not_verified' WHEN `e`.`status` <> 1 OR `e`.`is_deleted` = 1 THEN 'employee_inactive' WHEN `e`.`locked_until` > current_timestamp() THEN 'locked' WHEN `c`.`status` <> 1 OR `c`.`is_deleted` = 1 THEN 'company_inactive' WHEN `c`.`plan_expires_on` < curdate() THEN 'plan_expired' END AS `block_reason` FROM (`tbl_employee` `e` join `tbl_company` `c` on(`c`.`id` = `e`.`company_id`)) ;

-- --------------------------------------------------------

--
-- Structure for view `v_property_stats`
--
DROP TABLE IF EXISTS `v_property_stats`;

CREATE ALGORITHM=UNDEFINED DEFINER=`u362442499_brokerhub`@`127.0.0.1` SQL SECURITY DEFINER VIEW `v_property_stats`  AS SELECT `p`.`id` AS `id`, `p`.`company_id` AS `company_id`, `p`.`listing_type` AS `listing_type`, `p`.`category` AS `category`, `p`.`title` AS `title`, `p`.`description` AS `description`, `p`.`owner_customer_id` AS `owner_customer_id`, `p`.`posted_by` AS `posted_by`, `p`.`state_id` AS `state_id`, `p`.`city_id` AS `city_id`, `p`.`area_id` AS `area_id`, `p`.`site_id` AS `site_id`, `p`.`unit_id` AS `unit_id`, `p`.`society_name` AS `society_name`, `p`.`address` AS `address`, `p`.`landmark` AS `landmark`, `p`.`map_link` AS `map_link`, `p`.`lat` AS `lat`, `p`.`lng` AS `lng`, `p`.`bhk` AS `bhk`, `p`.`bathrooms` AS `bathrooms`, `p`.`balconies` AS `balconies`, `p`.`carpet_area` AS `carpet_area`, `p`.`builtup_area` AS `builtup_area`, `p`.`floor_no` AS `floor_no`, `p`.`total_floors` AS `total_floors`, `p`.`facing` AS `facing`, `p`.`property_age_years` AS `property_age_years`, `p`.`furnishing` AS `furnishing`, `p`.`price` AS `price`, `p`.`price_negotiable` AS `price_negotiable`, `p`.`deposit` AS `deposit`, `p`.`maintenance` AS `maintenance`, `p`.`ownership_type` AS `ownership_type`, `p`.`possession_status` AS `possession_status`, `p`.`loan_available` AS `loan_available`, `p`.`brokerage_pct` AS `brokerage_pct`, `p`.`available_from` AS `available_from`, `p`.`preferred_tenant` AS `preferred_tenant`, `p`.`lease_months` AS `lease_months`, `p`.`video_url` AS `video_url`, `p`.`property_status` AS `property_status`, `p`.`is_featured` AS `is_featured`, `p`.`allow_public_share` AS `allow_public_share`, `p`.`share_token` AS `share_token`, `p`.`view_count` AS `view_count`, `p`.`call_count` AS `call_count`, `p`.`whatsapp_count` AS `whatsapp_count`, `p`.`share_count` AS `share_count`, `p`.`last_viewed_at` AS `last_viewed_at`, `p`.`listed_at` AS `listed_at`, `p`.`expires_at` AS `expires_at`, `p`.`status` AS `status`, `p`.`created_by` AS `created_by`, `p`.`updated_by` AS `updated_by`, `p`.`created_at` AS `created_at`, `p`.`updated_at` AS `updated_at`, `p`.`is_deleted` AS `is_deleted`, to_days(curdate()) - to_days(cast(`p`.`listed_at` as date)) AS `listing_age_days`, (select count(distinct `l`.`employee_id`) from `tbl_property_log` `l` where `l`.`property_id` = `p`.`id` and `l`.`log_type` = 2) AS `unique_viewers` FROM `tbl_property` AS `p` WHERE `p`.`is_deleted` = 0 ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_area`
--
ALTER TABLE `tbl_area`
  ADD CONSTRAINT `fk_tbl_area_city_id` FOREIGN KEY (`city_id`) REFERENCES `tbl_city` (`id`),
  ADD CONSTRAINT `fk_tbl_area_state_id` FOREIGN KEY (`state_id`) REFERENCES `tbl_state` (`id`),
  ADD CONSTRAINT `fk_tbl_area_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_attendance`
--
ALTER TABLE `tbl_attendance`
  ADD CONSTRAINT `fk_tbl_attendance_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_tbl_attendance_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_attendance_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee` (`id`),
  ADD CONSTRAINT `fk_tbl_attendance_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_city`
--
ALTER TABLE `tbl_city`
  ADD CONSTRAINT `fk_tbl_city_state_id` FOREIGN KEY (`state_id`) REFERENCES `tbl_state` (`id`),
  ADD CONSTRAINT `fk_tbl_city_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_company`
--
ALTER TABLE `tbl_company`
  ADD CONSTRAINT `fk_company_verified_by` FOREIGN KEY (`verified_by`) REFERENCES `tbl_super_admin` (`id`),
  ADD CONSTRAINT `fk_tbl_company_area_id` FOREIGN KEY (`area_id`) REFERENCES `tbl_area` (`id`),
  ADD CONSTRAINT `fk_tbl_company_city_id` FOREIGN KEY (`city_id`) REFERENCES `tbl_city` (`id`),
  ADD CONSTRAINT `fk_tbl_company_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_company_state_id` FOREIGN KEY (`state_id`) REFERENCES `tbl_state` (`id`),
  ADD CONSTRAINT `fk_tbl_company_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_company_page_permission`
--
ALTER TABLE `tbl_company_page_permission`
  ADD CONSTRAINT `fk_company_page_access_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_customer`
--
ALTER TABLE `tbl_customer`
  ADD CONSTRAINT `fk_tbl_customer_area_id` FOREIGN KEY (`area_id`) REFERENCES `tbl_area` (`id`),
  ADD CONSTRAINT `fk_tbl_customer_assigned_to` FOREIGN KEY (`assigned_to`) REFERENCES `tbl_employee` (`id`),
  ADD CONSTRAINT `fk_tbl_customer_city_id` FOREIGN KEY (`city_id`) REFERENCES `tbl_city` (`id`),
  ADD CONSTRAINT `fk_tbl_customer_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_tbl_customer_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_customer_source_id` FOREIGN KEY (`source_id`) REFERENCES `tbl_lead_source` (`id`),
  ADD CONSTRAINT `fk_tbl_customer_state_id` FOREIGN KEY (`state_id`) REFERENCES `tbl_state` (`id`),
  ADD CONSTRAINT `fk_tbl_customer_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_employee`
--
ALTER TABLE `tbl_employee`
  ADD CONSTRAINT `fk_tbl_employee_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_tbl_employee_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_employee_reporting_to` FOREIGN KEY (`reporting_to`) REFERENCES `tbl_employee` (`id`),
  ADD CONSTRAINT `fk_tbl_employee_role_id` FOREIGN KEY (`role_id`) REFERENCES `tbl_role` (`id`),
  ADD CONSTRAINT `fk_tbl_employee_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_employee_permission`
--
ALTER TABLE `tbl_employee_permission`
  ADD CONSTRAINT `fk_tbl_employee_permission_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_employee_session`
--
ALTER TABLE `tbl_employee_session`
  ADD CONSTRAINT `fk_tbl_employee_session_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_finance_account`
--
ALTER TABLE `tbl_finance_account`
  ADD CONSTRAINT `fk_finance_account_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_finance_account_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_finance_account_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_finance_transfer`
--
ALTER TABLE `tbl_finance_transfer`
  ADD CONSTRAINT `fk_finance_transfer_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_finance_transfer_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_finance_transfer_from` FOREIGN KEY (`from_account_id`) REFERENCES `tbl_finance_account` (`id`),
  ADD CONSTRAINT `fk_finance_transfer_to` FOREIGN KEY (`to_account_id`) REFERENCES `tbl_finance_account` (`id`);

--
-- Constraints for table `tbl_followup`
--
ALTER TABLE `tbl_followup`
  ADD CONSTRAINT `1` FOREIGN KEY (`company_id`,`assigned_to`) REFERENCES `tbl_employee` (`company_id`, `id`),
  ADD CONSTRAINT `fk_tbl_followup_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_followup_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `tbl_customer` (`id`),
  ADD CONSTRAINT `fk_tbl_followup_lead_id` FOREIGN KEY (`lead_id`) REFERENCES `tbl_lead` (`id`),
  ADD CONSTRAINT `fk_tbl_followup_next_followup_id` FOREIGN KEY (`next_followup_id`) REFERENCES `tbl_followup` (`id`),
  ADD CONSTRAINT `fk_tbl_followup_property_id` FOREIGN KEY (`property_id`) REFERENCES `tbl_property` (`id`),
  ADD CONSTRAINT `fk_tbl_followup_unit_id` FOREIGN KEY (`unit_id`) REFERENCES `tbl_unit` (`id`),
  ADD CONSTRAINT `fk_tbl_followup_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_house_detail`
--
ALTER TABLE `tbl_house_detail`
  ADD CONSTRAINT `fk_tbl_house_detail_booked_by_customer_id` FOREIGN KEY (`booked_by_customer_id`) REFERENCES `tbl_customer` (`id`);

--
-- Constraints for table `tbl_land`
--
ALTER TABLE `tbl_land`
  ADD CONSTRAINT `fk_tbl_land_area_id` FOREIGN KEY (`area_id`) REFERENCES `tbl_area` (`id`),
  ADD CONSTRAINT `fk_tbl_land_city_id` FOREIGN KEY (`city_id`) REFERENCES `tbl_city` (`id`),
  ADD CONSTRAINT `fk_tbl_land_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_tbl_land_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_land_owner_customer_id` FOREIGN KEY (`owner_customer_id`) REFERENCES `tbl_customer` (`id`),
  ADD CONSTRAINT `fk_tbl_land_posted_by` FOREIGN KEY (`posted_by`) REFERENCES `tbl_employee` (`id`),
  ADD CONSTRAINT `fk_tbl_land_state_id` FOREIGN KEY (`state_id`) REFERENCES `tbl_state` (`id`),
  ADD CONSTRAINT `fk_tbl_land_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_lead`
--
ALTER TABLE `tbl_lead`
  ADD CONSTRAINT `1` FOREIGN KEY (`company_id`,`assigned_to`) REFERENCES `tbl_employee` (`company_id`, `id`),
  ADD CONSTRAINT `fk_tbl_lead_area_id` FOREIGN KEY (`area_id`) REFERENCES `tbl_area` (`id`),
  ADD CONSTRAINT `fk_tbl_lead_city_id` FOREIGN KEY (`city_id`) REFERENCES `tbl_city` (`id`),
  ADD CONSTRAINT `fk_tbl_lead_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_lead_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `tbl_customer` (`id`),
  ADD CONSTRAINT `fk_tbl_lead_source_id` FOREIGN KEY (`source_id`) REFERENCES `tbl_lead_source` (`id`),
  ADD CONSTRAINT `fk_tbl_lead_state_id` FOREIGN KEY (`state_id`) REFERENCES `tbl_state` (`id`),
  ADD CONSTRAINT `fk_tbl_lead_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_lead_walkin_id` FOREIGN KEY (`walkin_id`) REFERENCES `tbl_walkin` (`id`);

--
-- Constraints for table `tbl_lead_activity`
--
ALTER TABLE `tbl_lead_activity`
  ADD CONSTRAINT `fk_tbl_lead_activity_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_tbl_lead_activity_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee` (`id`),
  ADD CONSTRAINT `fk_tbl_lead_activity_lead_id` FOREIGN KEY (`lead_id`) REFERENCES `tbl_lead` (`id`);

--
-- Constraints for table `tbl_lead_shortlist`
--
ALTER TABLE `tbl_lead_shortlist`
  ADD CONSTRAINT `fk_tbl_lead_shortlist_added_by` FOREIGN KEY (`added_by`) REFERENCES `tbl_employee` (`id`),
  ADD CONSTRAINT `fk_tbl_lead_shortlist_lead_id` FOREIGN KEY (`lead_id`) REFERENCES `tbl_lead` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_tbl_lead_shortlist_property_id` FOREIGN KEY (`property_id`) REFERENCES `tbl_property` (`id`);

--
-- Constraints for table `tbl_lead_source`
--
ALTER TABLE `tbl_lead_source`
  ADD CONSTRAINT `fk_tbl_lead_source_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_tbl_lead_source_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_lead_source_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_lead_transfer`
--
ALTER TABLE `tbl_lead_transfer`
  ADD CONSTRAINT `1` FOREIGN KEY (`company_id`,`from_employee_id`) REFERENCES `tbl_employee` (`company_id`, `id`),
  ADD CONSTRAINT `2` FOREIGN KEY (`company_id`,`to_employee_id`) REFERENCES `tbl_employee` (`company_id`, `id`),
  ADD CONSTRAINT `fk_tbl_lead_transfer_lead_id` FOREIGN KEY (`lead_id`) REFERENCES `tbl_lead` (`id`),
  ADD CONSTRAINT `fk_tbl_lead_transfer_transferred_by` FOREIGN KEY (`transferred_by`) REFERENCES `tbl_employee` (`id`);

--
-- Constraints for table `tbl_leave`
--
ALTER TABLE `tbl_leave`
  ADD CONSTRAINT `fk_tbl_leave_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `tbl_employee` (`id`),
  ADD CONSTRAINT `fk_tbl_leave_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_tbl_leave_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_leave_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee` (`id`),
  ADD CONSTRAINT `fk_tbl_leave_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_login_log`
--
ALTER TABLE `tbl_login_log`
  ADD CONSTRAINT `fk_tbl_login_log_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_tbl_login_log_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee` (`id`),
  ADD CONSTRAINT `fk_tbl_login_log_session_id` FOREIGN KEY (`session_id`) REFERENCES `tbl_employee_session` (`id`),
  ADD CONSTRAINT `fk_tbl_login_log_super_admin_id` FOREIGN KEY (`super_admin_id`) REFERENCES `tbl_super_admin` (`id`);

--
-- Constraints for table `tbl_media`
--
ALTER TABLE `tbl_media`
  ADD CONSTRAINT `fk_tbl_media_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_tbl_media_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_notice`
--
ALTER TABLE `tbl_notice`
  ADD CONSTRAINT `fk_tbl_notice_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_tbl_notice_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_notice_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_notice_audience`
--
ALTER TABLE `tbl_notice_audience`
  ADD CONSTRAINT `fk_tbl_notice_audience_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee` (`id`),
  ADD CONSTRAINT `fk_tbl_notice_audience_notice_id` FOREIGN KEY (`notice_id`) REFERENCES `tbl_notice` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_notification`
--
ALTER TABLE `tbl_notification`
  ADD CONSTRAINT `fk_tbl_notification_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_tbl_notification_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee` (`id`);

--
-- Constraints for table `tbl_property`
--
ALTER TABLE `tbl_property`
  ADD CONSTRAINT `fk_tbl_property_area_id` FOREIGN KEY (`area_id`) REFERENCES `tbl_area` (`id`),
  ADD CONSTRAINT `fk_tbl_property_city_id` FOREIGN KEY (`city_id`) REFERENCES `tbl_city` (`id`),
  ADD CONSTRAINT `fk_tbl_property_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_tbl_property_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_property_owner_customer_id` FOREIGN KEY (`owner_customer_id`) REFERENCES `tbl_customer` (`id`),
  ADD CONSTRAINT `fk_tbl_property_posted_by` FOREIGN KEY (`posted_by`) REFERENCES `tbl_employee` (`id`),
  ADD CONSTRAINT `fk_tbl_property_site_id` FOREIGN KEY (`site_id`) REFERENCES `tbl_site` (`id`),
  ADD CONSTRAINT `fk_tbl_property_state_id` FOREIGN KEY (`state_id`) REFERENCES `tbl_state` (`id`),
  ADD CONSTRAINT `fk_tbl_property_unit_id` FOREIGN KEY (`unit_id`) REFERENCES `tbl_unit` (`id`),
  ADD CONSTRAINT `fk_tbl_property_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_property_amenity`
--
ALTER TABLE `tbl_property_amenity`
  ADD CONSTRAINT `fk_tbl_property_amenity_amenity_id` FOREIGN KEY (`amenity_id`) REFERENCES `tbl_amenity` (`id`),
  ADD CONSTRAINT `fk_tbl_property_amenity_property_id` FOREIGN KEY (`property_id`) REFERENCES `tbl_property` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_property_image`
--
ALTER TABLE `tbl_property_image`
  ADD CONSTRAINT `fk_tbl_property_image_property` FOREIGN KEY (`property_id`) REFERENCES `tbl_property` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_property_log`
--
ALTER TABLE `tbl_property_log`
  ADD CONSTRAINT `fk_tbl_property_log_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_tbl_property_log_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `tbl_customer` (`id`),
  ADD CONSTRAINT `fk_tbl_property_log_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee` (`id`),
  ADD CONSTRAINT `fk_tbl_property_log_land_id` FOREIGN KEY (`land_id`) REFERENCES `tbl_land` (`id`),
  ADD CONSTRAINT `fk_tbl_property_log_lead_id` FOREIGN KEY (`lead_id`) REFERENCES `tbl_lead` (`id`),
  ADD CONSTRAINT `fk_tbl_property_log_property_id` FOREIGN KEY (`property_id`) REFERENCES `tbl_property` (`id`),
  ADD CONSTRAINT `fk_tbl_property_log_unit_id` FOREIGN KEY (`unit_id`) REFERENCES `tbl_unit` (`id`);

--
-- Constraints for table `tbl_property_pg`
--
ALTER TABLE `tbl_property_pg`
  ADD CONSTRAINT `fk_tbl_property_pg_property_id` FOREIGN KEY (`property_id`) REFERENCES `tbl_property` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_property_preferred_tenant`
--
ALTER TABLE `tbl_property_preferred_tenant`
  ADD CONSTRAINT `fk_tbl_property_preferred_tenant_property` FOREIGN KEY (`property_id`) REFERENCES `tbl_property` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_role`
--
ALTER TABLE `tbl_role`
  ADD CONSTRAINT `fk_tbl_role_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_tbl_role_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_role_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_role_permission`
--
ALTER TABLE `tbl_role_permission`
  ADD CONSTRAINT `fk_tbl_role_permission_role_id` FOREIGN KEY (`role_id`) REFERENCES `tbl_role` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_salary_slip`
--
ALTER TABLE `tbl_salary_slip`
  ADD CONSTRAINT `fk_salary_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_salary_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_salary_employee` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee` (`id`),
  ADD CONSTRAINT `fk_salary_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_site`
--
ALTER TABLE `tbl_site`
  ADD CONSTRAINT `1` FOREIGN KEY (`company_id`,`company_type`) REFERENCES `tbl_company` (`id`, `type`),
  ADD CONSTRAINT `fk_tbl_site_area_id` FOREIGN KEY (`area_id`) REFERENCES `tbl_area` (`id`),
  ADD CONSTRAINT `fk_tbl_site_city_id` FOREIGN KEY (`city_id`) REFERENCES `tbl_city` (`id`),
  ADD CONSTRAINT `fk_tbl_site_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_site_state_id` FOREIGN KEY (`state_id`) REFERENCES `tbl_state` (`id`),
  ADD CONSTRAINT `fk_tbl_site_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_site_amenity`
--
ALTER TABLE `tbl_site_amenity`
  ADD CONSTRAINT `fk_tbl_site_amenity_amenity_id` FOREIGN KEY (`amenity_id`) REFERENCES `tbl_amenity` (`id`),
  ADD CONSTRAINT `fk_tbl_site_amenity_site_id` FOREIGN KEY (`site_id`) REFERENCES `tbl_site` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_site_image`
--
ALTER TABLE `tbl_site_image`
  ADD CONSTRAINT `fk_tbl_site_image_site` FOREIGN KEY (`site_id`) REFERENCES `tbl_site` (`id`);

--
-- Constraints for table `tbl_state`
--
ALTER TABLE `tbl_state`
  ADD CONSTRAINT `fk_tbl_state_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_task`
--
ALTER TABLE `tbl_task`
  ADD CONSTRAINT `fk_tbl_task_assigned_to` FOREIGN KEY (`assigned_to`) REFERENCES `tbl_employee` (`id`),
  ADD CONSTRAINT `fk_tbl_task_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_tbl_task_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_task_lead_id` FOREIGN KEY (`lead_id`) REFERENCES `tbl_lead` (`id`),
  ADD CONSTRAINT `fk_tbl_task_property_id` FOREIGN KEY (`property_id`) REFERENCES `tbl_property` (`id`),
  ADD CONSTRAINT `fk_tbl_task_site_id` FOREIGN KEY (`site_id`) REFERENCES `tbl_site` (`id`),
  ADD CONSTRAINT `fk_tbl_task_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_task_attachment`
--
ALTER TABLE `tbl_task_attachment`
  ADD CONSTRAINT `fk_task_attachment_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_task_attachment_employee` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee` (`id`),
  ADD CONSTRAINT `fk_task_attachment_task` FOREIGN KEY (`task_id`) REFERENCES `tbl_task` (`id`);

--
-- Constraints for table `tbl_task_comment`
--
ALTER TABLE `tbl_task_comment`
  ADD CONSTRAINT `fk_task_comment_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_task_comment_employee` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee` (`id`),
  ADD CONSTRAINT `fk_task_comment_task` FOREIGN KEY (`task_id`) REFERENCES `tbl_task` (`id`);

--
-- Constraints for table `tbl_task_status_history`
--
ALTER TABLE `tbl_task_status_history`
  ADD CONSTRAINT `fk_task_history_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_task_history_employee` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee` (`id`),
  ADD CONSTRAINT `fk_task_history_task` FOREIGN KEY (`task_id`) REFERENCES `tbl_task` (`id`);

--
-- Constraints for table `tbl_todo`
--
ALTER TABLE `tbl_todo`
  ADD CONSTRAINT `fk_tbl_todo_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_tbl_todo_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_todo_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee` (`id`),
  ADD CONSTRAINT `fk_tbl_todo_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_transaction`
--
ALTER TABLE `tbl_transaction`
  ADD CONSTRAINT `fk_tbl_transaction_category_id` FOREIGN KEY (`category_id`) REFERENCES `tbl_transaction_category` (`id`),
  ADD CONSTRAINT `fk_tbl_transaction_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_tbl_transaction_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_transaction_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `tbl_customer` (`id`),
  ADD CONSTRAINT `fk_tbl_transaction_lead_id` FOREIGN KEY (`lead_id`) REFERENCES `tbl_lead` (`id`),
  ADD CONSTRAINT `fk_tbl_transaction_paid_by` FOREIGN KEY (`paid_by`) REFERENCES `tbl_employee` (`id`),
  ADD CONSTRAINT `fk_tbl_transaction_property_id` FOREIGN KEY (`property_id`) REFERENCES `tbl_property` (`id`),
  ADD CONSTRAINT `fk_tbl_transaction_unit_id` FOREIGN KEY (`unit_id`) REFERENCES `tbl_unit` (`id`),
  ADD CONSTRAINT `fk_tbl_transaction_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_transaction_category`
--
ALTER TABLE `tbl_transaction_category`
  ADD CONSTRAINT `fk_tbl_transaction_category_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_tbl_transaction_category_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_transaction_category_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_unit`
--
ALTER TABLE `tbl_unit`
  ADD CONSTRAINT `fk_tbl_unit_booked_by_customer_id` FOREIGN KEY (`booked_by_customer_id`) REFERENCES `tbl_customer` (`id`),
  ADD CONSTRAINT `fk_tbl_unit_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_tbl_unit_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_unit_site_id` FOREIGN KEY (`site_id`) REFERENCES `tbl_site` (`id`),
  ADD CONSTRAINT `fk_tbl_unit_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_unit_wing_id` FOREIGN KEY (`wing_id`) REFERENCES `tbl_wing` (`id`);

--
-- Constraints for table `tbl_walkin`
--
ALTER TABLE `tbl_walkin`
  ADD CONSTRAINT `1` FOREIGN KEY (`company_id`,`assigned_to`) REFERENCES `tbl_employee` (`company_id`, `id`),
  ADD CONSTRAINT `fk_tbl_walkin_city_id` FOREIGN KEY (`city_id`) REFERENCES `tbl_city` (`id`),
  ADD CONSTRAINT `fk_tbl_walkin_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_walkin_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `tbl_customer` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_walkin_preferred_area_id` FOREIGN KEY (`preferred_area_id`) REFERENCES `tbl_area` (`id`),
  ADD CONSTRAINT `fk_tbl_walkin_state_id` FOREIGN KEY (`state_id`) REFERENCES `tbl_state` (`id`),
  ADD CONSTRAINT `fk_tbl_walkin_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_walkin_visited_site_id` FOREIGN KEY (`visited_site_id`) REFERENCES `tbl_site` (`id`);

--
-- Constraints for table `tbl_wing`
--
ALTER TABLE `tbl_wing`
  ADD CONSTRAINT `fk_tbl_wing_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_tbl_wing_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tbl_wing_site_id` FOREIGN KEY (`site_id`) REFERENCES `tbl_site` (`id`),
  ADD CONSTRAINT `fk_tbl_wing_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_employee` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
