-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Oct 20, 2021 at 11:28 AM
-- Server version: 5.7.26
-- PHP Version: 7.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `digisign_qa`
--

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` int(255) NOT NULL,
  `company_name` varchar(200) NOT NULL,
  `user_type` varchar(10) NOT NULL,
  `spoc_name` varchar(200) DEFAULT NULL,
  `spoc_email` varchar(100) DEFAULT NULL,
  `spoc_phone` varchar(100) DEFAULT NULL,
  `subscription_sdate` datetime DEFAULT NULL,
  `subscription_edate` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `company_name`, `user_type`, `spoc_name`, `spoc_email`, `spoc_phone`, `subscription_sdate`, `subscription_edate`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Eternis', 'front', 'Jayesh', 'jayesh.dalvi@eternis.com', NULL, '2020-12-01 00:00:00', '2021-12-01 00:00:00', 1, '2020-11-30 11:19:18', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `digital_documents`
--

CREATE TABLE `digital_documents` (
  `id` int(100) NOT NULL,
  `user_id` int(10) NOT NULL,
  `title` varchar(250) NOT NULL,
  `pdf_original` text NOT NULL,
  `pdf_signed` text,
  `signature_type` varchar(10) NOT NULL,
  `signature_name` varchar(100) NOT NULL,
  `key_name` varchar(100) DEFAULT NULL,
  `signature_password` varchar(200) DEFAULT NULL,
  `signature_page_option` varchar(10) DEFAULT NULL,
  `custom_page_no` smallint(5) DEFAULT NULL,
  `x_coordinate` int(10) NOT NULL,
  `y_coordinate` int(10) NOT NULL,
  `signature_visibility` tinyint(1) NOT NULL DEFAULT '1',
  `background_logo` tinyint(1) DEFAULT '0',
  `document_title` varchar(200) DEFAULT NULL,
  `document_subject` varchar(200) DEFAULT NULL,
  `document_author` varchar(200) DEFAULT NULL,
  `document_producer` varchar(200) DEFAULT NULL,
  `document_creator` varchar(200) DEFAULT NULL,
  `document_keywords` varchar(200) DEFAULT NULL,
  `signature_reason` varchar(200) DEFAULT NULL,
  `signature_location` varchar(200) DEFAULT NULL,
  `merge_status` varchar(500) DEFAULT NULL,
  `merge_description` text,
  `id_code` varchar(200) DEFAULT NULL,
  `pdf_count` tinyint(1) DEFAULT '1',
  `merge_result` text,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `digital_documents`
--

INSERT INTO `digital_documents` (`id`, `user_id`, `title`, `pdf_original`, `pdf_signed`, `signature_type`, `signature_name`, `key_name`, `signature_password`, `signature_page_option`, `custom_page_no`, `x_coordinate`, `y_coordinate`, `signature_visibility`, `background_logo`, `document_title`, `document_subject`, `document_author`, `document_producer`, `document_creator`, `document_keywords`, `signature_reason`, `signature_location`, `merge_status`, `merge_description`, `id_code`, `pdf_count`, `merge_result`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 3, 'Test 2', '1629274489-sample 01.pdf|1629274489-sample 02.pdf|1629274489-sample 03.pdf', '1629274489-sample 01_signed.pdf|1629274489-sample 02_signed.pdf|1629274489-sample 03_signed.pdf', 'sign type', 'New Sign _Test   .pfx', 'key name', '', 'F', NULL, 300, 300, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, 'T2', NULL, 'Success', 'Signature merged successfully for file : 1629274489-sample 03.pdf at 01_48_PM', 'POw8Y7Eo2fU=', 0, 'a:3:{i:0;a:3:{s:9:\"file_name\";s:13:\"sample 01.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}i:1;a:3:{s:9:\"file_name\";s:13:\"sample 02.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}i:2;a:3:{s:9:\"file_name\";s:13:\"sample 03.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}}', '2021-08-18 08:18:22', '2021-08-18 08:18:47', NULL),
(2, 3, 'Test Sin', '1629275299_3_sample 01.pdf', '1629275299_3_sample 01_signed.pdf', 'sign type', 'New Sign _Test   .pfx', 'key name', '', 'F', NULL, 100, 500, 1, 1, 'test', NULL, NULL, NULL, NULL, NULL, 'Test', 'M', 'Success', 'Signature merged successfully for file : 1629275299_3_sample 01.pdf at 02_01_PM', 'cIuBgfs+5Ys=', 1, NULL, '2021-08-18 08:28:19', '2021-08-18 08:31:07', NULL),
(3, 3, 'Test 3', '1629286051-sample.test.pdf|1629286051-sample 04.pdf', '1629286051-sample.test_signed.pdf|1629286051-sample 04_signed.pdf', 'sign type', 'New Sign _Test   .pfx', 'key name', '', 'F', NULL, 300, 300, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Success', 'Signature merged successfully for file : 1629286051-sample 04.pdf at 05_03_PM', 'S058INmDsNM=', 0, 'a:2:{i:0;a:3:{s:9:\"file_name\";s:26:\"1629286051-sample.test.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}i:1;a:3:{s:9:\"file_name\";s:24:\"1629286051-sample 04.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}}', '2021-08-18 11:27:41', '2021-08-18 11:33:35', NULL),
(4, 3, 'Test', '1629286947_3_sample 02.pdf', '1629286947_3_sample 02_signed.pdf', 'sign type', 'New Sign _Test   .pfx', 'key name', '', 'F', NULL, 300, 300, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Success', 'Signature merged successfully for file : 1629286947_3_sample 02.pdf at 05_12_PM', '+ZdUV5DO4/M=', 1, NULL, '2021-08-18 11:42:28', '2021-08-18 11:42:28', NULL),
(5, 3, 'Test', '1629353414_3_sample 02.pdf', '1629353414_3_sample 02_signed.pdf', 'sign type', 'New Sign _Test   .pfx', 'key name', '', 'L', NULL, 300, 300, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Success', 'Signature merged successfully for file : 1629353414_3_sample 02.pdf at 11_40_AM', 'l54f1cE46LA=', 1, NULL, '2021-08-19 06:10:15', '2021-08-19 06:10:15', NULL),
(6, 3, 'Test m', '1629355082-sample 02.pdf|1629355082-sample 01.pdf|1629355082-sample 03.pdf|1629355082-sample 04.pdf|1629355082-sample.test.pdf', '1629355082-sample 02_signed.pdf|1629355082-sample 01_signed.pdf|1629355082-sample 03_signed.pdf|1629355082-sample 04_signed.pdf|1629355082-sample.test_signed.pdf', 'sign type', 'New Sign _Test   .pfx', 'key name', '', 'F', NULL, 300, 300, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Success', 'Signature merged successfully for file : 1629355082-sample.test.pdf at 12_12_PM', 'bV2g9Hqgdt0=', 0, 'a:5:{i:0;a:3:{s:9:\"file_name\";s:24:\"1629355082-sample 02.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}i:1;a:3:{s:9:\"file_name\";s:24:\"1629355082-sample 01.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}i:2;a:3:{s:9:\"file_name\";s:24:\"1629355082-sample 03.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}i:3;a:3:{s:9:\"file_name\";s:24:\"1629355082-sample 04.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}i:4;a:3:{s:9:\"file_name\";s:26:\"1629355082-sample.test.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}}', '2021-08-19 06:42:15', '2021-08-19 06:42:39', NULL),
(7, 3, 'Test', '1629792688-sample 01.pdf|1629792688-sample 02.pdf|1629792688-sample 03.pdf|1629792688-sample 04.pdf|1629792688-sample.test.pdf', '1629792688-sample 01_signed.pdf|1629792688-sample 02_signed.pdf|1629792688-sample 03_signed.pdf|1629792688-sample 04_signed.pdf|1629792688-sample.test_signed.pdf', 'sign type', 'New Sign _Test   .pfx', 'key name', '', 'F', NULL, 300, 300, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Success', 'Signature merged successfully for file : 1629792688-sample.test.pdf at 01_41_PM', 'et4ct2ym+fs=', 0, 'a:5:{i:0;a:3:{s:9:\"file_name\";s:13:\"sample 01.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}i:1;a:3:{s:9:\"file_name\";s:13:\"sample 02.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}i:2;a:3:{s:9:\"file_name\";s:13:\"sample 03.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}i:3;a:3:{s:9:\"file_name\";s:13:\"sample 04.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}i:4;a:3:{s:9:\"file_name\";s:15:\"sample.test.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}}', '2021-08-24 08:11:43', '2021-08-24 08:11:43', NULL),
(8, 3, 'Test', '1629792868-sample 02.pdf|1629792868-sample 03.pdf', '1629792868-sample 02_signed.pdf|1629792868-sample 03_signed.pdf', 'sign type', 'New Sign _Test   .pfx', 'key name', '', 'F', NULL, 300, 300, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Success', 'Signature merged successfully for file : 1629792868-sample 03.pdf at 01_44_PM', 'x0FeZPgX56g=', 0, 'a:2:{i:0;a:3:{s:9:\"file_name\";s:13:\"sample 02.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}i:1;a:3:{s:9:\"file_name\";s:13:\"sample 03.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}}', '2021-08-24 08:14:43', '2021-08-24 08:14:43', NULL),
(9, 3, 'Test', '1630479992-etr-po2.pdf|1630479992-etr-po1.pdf', '1630479992-etr-po2_signed.pdf|1630479992-etr-po1_signed.pdf', 'sign type', 'New Sign _Test   .pfx', 'key name', '', 'F', NULL, 300, 300, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Success', 'Signature merged successfully for file : 1630479992-etr-po1.pdf at 06_57_PM', 'aLjgDZAIfFY=', 0, 'a:2:{i:0;a:3:{s:9:\"file_name\";s:22:\"1630479992-etr-po2.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}i:1;a:3:{s:9:\"file_name\";s:22:\"1630479992-etr-po1.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}}', '2021-09-01 07:06:48', '2021-09-08 13:27:17', NULL),
(10, 3, 'Test New', '1631107656_3_sample 02.pdf', '1631107656_3_sample 02_signed.pdf', 'sign type', 'New Sign _Test   .pfx', 'key name', '', 'F', NULL, 300, 300, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Success', 'Signature merged successfully for file : 1631107656_3_sample 02.pdf at 06_57_PM', 'EoB2sv2nmkk=', 1, NULL, '2021-09-08 13:27:36', '2021-09-08 13:27:36', NULL),
(11, 3, 'Test', '1631169526-sample 02.pdf|1631169526-sample 01.pdf|1631169526-sample 04.pdf|1631169526-sample 03.pdf', '1631169526-sample 02_signed.pdf|1631169526-sample 01_signed.pdf|1631169526-sample 04_signed.pdf|1631169526-sample 03_signed.pdf', 'sign type', 'emudra.pfx', 'key name', '', 'F', NULL, 300, 300, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Success', 'Signature merged successfully for file : 1631169526-sample 03.pdf at 12_09_PM', '1lSMtinR7zM=', 0, 'a:4:{i:0;a:3:{s:9:\"file_name\";s:13:\"sample 02.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}i:1;a:3:{s:9:\"file_name\";s:13:\"sample 01.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}i:2;a:3:{s:9:\"file_name\";s:13:\"sample 04.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}i:3;a:3:{s:9:\"file_name\";s:13:\"sample 03.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}}', '2021-09-09 06:39:03', '2021-09-09 06:39:03', NULL),
(12, 3, 'Test 003', '1632299352_3_sample 02.pdf', '1632299352_3_sample 02_signed.pdf', 'sign type', 'emudra.pfx', 'key name', '', 'F', NULL, 300, 300, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, 'Signed by Mr. XYZ (xyz@pramahikvision.com)', 'Mumbai', 'Success', 'Signature merged successfully for file : 1632299352_3_sample 02.pdf at 01_59_PM', 'oroegX7Cmww=', 1, NULL, '2021-09-22 08:29:13', '2021-09-22 08:29:13', NULL),
(13, 3, 'Test', '1632307061_3_sample 02.pdf', '1632307061_3_sample 02_signed.pdf', 'sign type', 'emudra.pfx', 'key name', '', 'F', NULL, 300, 300, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, 'Test', 'Mumbai', 'Success', 'Signature merged successfully for file : 1632307061_3_sample 02.pdf at 04_07_PM', 'dLm7yhPqmDw=', 1, NULL, '2021-09-22 10:37:42', '2021-09-22 10:37:42', NULL),
(14, 3, 'Test', '1632307832_3_sample 02.pdf', '1632307832_3_sample 02_signed.pdf', 'sign type', 'emudra.pfx', 'key name', '', 'F', NULL, 300, 300, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, 'Test', 'Mumbai', 'Success', 'Signature merged successfully for file : 1632307832_3_sample 02.pdf at 04_20_PM', 'UHcPjMCK7Dc=', 1, NULL, '2021-09-22 10:50:32', '2021-09-22 10:50:32', NULL),
(15, 3, 'Test', '1632318134_3_sample 02.pdf', '1632318134_3_sample 02_signed.pdf', 'sign type', 'kamlesh-jain.pfx', 'key name', '', 'F', NULL, 300, 300, 1, 1, 'Test', NULL, NULL, NULL, NULL, NULL, 'Verified by Mr. Scott Taylor', 'Paris', 'Success', 'Signature merged successfully for file : 1632318134_3_sample 02.pdf at 07_13_PM', 'K4dKtV2KcLQ=', 1, NULL, '2021-09-22 13:42:15', '2021-09-22 13:43:09', NULL),
(16, 3, 'Test PHV 01', '1632725104_3_sample 02.pdf', '1632725104_3_sample 02_signed.pdf', 'sign type', 'emudra.pfx', 'key name', '', 'F', NULL, 300, 300, 1, 1, 'Test', NULL, NULL, NULL, NULL, NULL, 'Signed by Mr. ABC Email:testdsc@e-mudhra.com', 'Mumbai', 'Success', 'Signature merged successfully for file : 1632725104_3_sample 02.pdf at 01_14_PM', 'HTwaCaEHg5Q=', 1, NULL, '2021-09-27 06:45:04', '2021-09-27 07:44:06', NULL),
(17, 3, 'Test', '1632834257_3_sample 02.pdf', '1632834257_3_sample 02_signed.pdf', 'sign type', 'emudra.pfx', 'key name', '', 'F', NULL, 300, 300, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, 'Test Reason', 'Mumbai', 'Success', 'Signature merged successfully for file : 1632834257_3_sample 02.pdf at 06_32_PM', 'waYSzKBY0EM=', 1, NULL, '2021-09-28 13:04:18', '2021-09-30 13:02:22', NULL),
(25, 3, 'Test', '1633950736_3_application.pdf', '1633950736_3_application_signed.pdf', 'sign type', 'emudra.pfx', 'key name', '', 'L', NULL, 590, 330, 1, 1, 'Test', NULL, NULL, NULL, NULL, NULL, 'Test', 'Mumbai', 'Success', 'Signature merged successfully for file : 1633950736_3_application.pdf at 04_42_PM', 'qh8PzWAdggU=', 1, NULL, '2021-10-11 11:12:18', '2021-10-11 11:12:50', NULL),
(23, 3, 'Test', '1633412834_3_sample 02 - Copy.pdf', '1633412834_3_sample 02 - Copy_signed.pdf', 'sign type', 'emudra.pfx', 'key name', '', 'F', NULL, 300, 300, 1, 1, 'Test', NULL, NULL, NULL, NULL, NULL, 'Test', 'Mumbai', 'Success', 'Signature merged successfully for file : 1633412834_3_sample 02 - Copy.pdf at 11_17_AM', 'SdycCcjpOG0=', 1, NULL, '2021-10-05 05:47:15', '2021-10-05 05:47:15', NULL),
(24, 3, 'Test', '1633515070_3_sample 02.pdf', '1633515070_3_sample 02_signed.pdf', 'sign type', 'emudra.pfx', 'key name', '', 'F', NULL, 300, 300, 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'Name of the Authorised Signatory – Mr. Prakash Shah', 'Mumbai', 'Success', 'Signature merged successfully for file : 1633515070_3_sample 02.pdf at 03_43_PM', 'UxHhR8E3IpU=', 1, NULL, '2021-10-06 10:11:12', '2021-10-06 10:13:20', NULL),
(21, 3, 'Test', '1633007133_3_sample 02.pdf', '1633007133_3_sample 02_signed.pdf', 'sign type', 'emudra.pfx', 'key name', '', 'F', NULL, 300, 300, 1, 1, 'Test', NULL, NULL, NULL, NULL, NULL, 'Signed by Mr. ABC', 'Mumbai', 'Success', 'Signature merged successfully for file : 1633007133_3_sample 02.pdf at 06_35_PM', 'KxvtnQoC4qc=', 1, NULL, '2021-09-30 13:05:33', '2021-09-30 13:05:34', NULL),
(22, 3, 'Test 02', '1633007272-sample 01.pdf|1633007272-sample 02.pdf|1633007272-sample 04.pdf', '1633007272-sample 01_signed.pdf|1633007272-sample 02_signed.pdf|1633007272-sample 04_signed.pdf', 'sign type', 'emudra.pfx', 'key name', '', 'F', NULL, 300, 300, 1, 1, 'Test', NULL, NULL, NULL, NULL, NULL, 'Test', 'Mumbai', 'Success', 'Signature merged successfully for file : 1633007272-sample 04.pdf at 06_38_PM', 'xsCQFgCvlJg=', 0, 'a:3:{i:0;a:3:{s:9:\"file_name\";s:13:\"sample 01.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}i:1;a:3:{s:9:\"file_name\";s:13:\"sample 02.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}i:2;a:3:{s:9:\"file_name\";s:13:\"sample 04.pdf\";s:6:\"status\";s:7:\"Success\";s:11:\"description\";s:0:\"\";}}', '2021-09-30 13:08:14', '2021-09-30 13:08:14', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `password_history`
--

CREATE TABLE `password_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `password_history`
--

INSERT INTO `password_history` (`id`, `user_id`, `password`, `created_at`) VALUES
(1, 3, '$2y$10$R.7nCXEaq8OwKJ38ry7rLOtNN3/q4GDzWQRCeLpvrmL9j5E3XFc0y', '2020-12-08 17:44:13'),
(2, 3, '$2y$10$ZpXx2zGlrF8uy..QuyP1hOulquh0mloOPFiON11Mcy7NKDlZOP2k2', '2020-12-08 17:50:50'),
(3, 3, '$2y$10$CFIl7WJ.gPfopk5kWqHUbOuhhApVY.yY.SDBmpQL9HGs8XpvUdpIy', '2020-12-08 17:55:09'),
(4, 2, '$2y$10$Qo5DQqw4xP53lYiyaBT1Iu8nxegi62zCiNBK5dPOCIyXchb2Sglla', '2020-12-11 11:37:33'),
(5, 3, '$2y$10$01tjUSRv0fnHGDanAlbPgucRMR69BPT2WKLkXhNcBMspIPPM.4EPy', '2021-01-12 16:23:29'),
(6, 2, '$2y$10$7Mu/eIbzJ9DOruR8S88BVOo7FNS4FpJs1k3FOr4QnUrVHnmol7DPW', '2021-01-12 16:27:26'),
(7, 1, '$2y$10$OUVVOc4OR2U39oRpQIzMpOFQhxSYYTm9Dvz4bG8BY4jWOpEOS1sWq', '2021-01-13 11:02:54'),
(8, 3, '$2y$10$3/GsL6BTz/lg0wIkCH8qcOkiU.7y2cKFXIg0jw0laj5u1xswiCrmi', '2021-02-12 18:44:27'),
(9, 1, '$2y$10$UgHXotXKTM6C7xIjNe0YH.S.CVZYmO7.u.ewtWX47YGE/nZ8p184e', '2021-02-19 19:07:04'),
(10, 1, '$2y$10$6oqO/cnNSYjrlATpNsSG7OhEd1Q3M1XcE8uaiohrGiTdJVer/UOVm', '2021-02-19 19:07:59'),
(11, 3, '$2y$10$8ZIWR73mMQDbyttXh0o6Cu2wO.wkGeobynE8TzdMaYUFl7pbf4DxO', '2021-02-25 11:12:56'),
(12, 3, '$2y$10$ywV2V0LS1LhqQMz8Za/tley0hHYgVb7QQQLYOAiY6ZIg3iRzGnVWG', '2021-08-19 13:10:20'),
(13, 3, '$2y$10$nKc7dML.kWttEp1IWhU2MebIuVMzIpxtfbSzfOdzDInM5jqwQNJqO', '2021-08-19 13:11:01');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `user_type` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` int(10) UNSIGNED NOT NULL,
  `object` varchar(55) COLLATE utf8_unicode_ci NOT NULL,
  `operation` varchar(55) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `role_user`
--

CREATE TABLE `role_user` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `password_link_expire` int(11) NOT NULL,
  `password_length` int(11) NOT NULL,
  `password_duration` int(11) NOT NULL,
  `password_count_block` int(11) NOT NULL,
  `captcha` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `password_link_expire`, `password_length`, `password_duration`, `password_count_block`, `captcha`, `created_at`, `updated_at`, `created_by`, `updated_by`) VALUES
(1, 50, 8, 36500, 5, 0, '2020-11-10 13:10:34', '2021-02-19 19:17:14', 5, 1);

-- --------------------------------------------------------

--
-- Table structure for table `signatures`
--

CREATE TABLE `signatures` (
  `id` int(10) NOT NULL,
  `signature_file_name` varchar(100) DEFAULT NULL,
  `signature_password` varchar(100) DEFAULT NULL,
  `added_by` int(10) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `signatures`
--

INSERT INTO `signatures` (`id`, `signature_file_name`, `signature_password`, `added_by`, `created_at`) VALUES
(1, 'emudra.pfx', '7in729e2zxo=', 1, '2021-09-09 06:26:00'),
(5, 'test1.pfx', '7in729e2zxo=', 1, '2021-10-06 05:07:33'),
(6, 'kamlesh-jain.pfx', 'yoC0lUbMd3k=', 1, '2021-10-19 10:21:33');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `user_type` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `company` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `phone` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL COMMENT '1=active, 0=deactive',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `password_changed_at` timestamp NULL DEFAULT NULL,
  `password_count` tinyint(1) UNSIGNED ZEROFILL DEFAULT '0',
  `is_locked` tinyint(1) UNSIGNED ZEROFILL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `auto_login_token` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_by` int(50) DEFAULT NULL,
  `updated_by` int(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL,
  `activated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `is_logged_in` tinyint(1) DEFAULT NULL,
  `user_logout` tinyint(1) DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `last_login_ip` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `last_logout_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `user_type`, `company`, `email`, `phone`, `status`, `email_verified_at`, `password`, `password_changed_at`, `password_count`, `is_locked`, `remember_token`, `auto_login_token`, `created_by`, `updated_by`, `created_at`, `updated_at`, `activated_at`, `deleted_at`, `is_logged_in`, `user_logout`, `last_login_at`, `last_login_ip`, `last_logout_at`) VALUES
(1, 'Admin', 'admin', '1', 'admin@ey.com', '9000000000', 1, NULL, '$2y$10$J2lBpA10h7p7XtWDHQSWY.Tncu91PZOLvaD.cWSjebZa0bM9a4vWa', '2021-01-13 05:32:54', 0, NULL, 'kwAmuOIDSVXkatXoRpsLhFN5lsvMYec0yLnqAc4tjt2ByERxthHg7ZiVcqFv', NULL, NULL, 1, '2020-12-08 07:05:50', '2021-03-01 13:17:02', NULL, NULL, 1, 0, '2021-10-19 15:51:20', '127.0.0.1', '2021-10-06 15:35:27'),
(2, 'Admin 2', 'admin', '1', 'admin2@ey.com', '9000000000', 1, NULL, '$2y$10$J2lBpA10h7p7XtWDHQSWY.Tncu91PZOLvaD.cWSjebZa0bM9a4vWa', '2021-01-12 10:57:26', 0, 0, 'N7o0seCKWRH8FkBrhjkllw9L33WRMg7BM5TSAvvwmcvVry65d6P7Dopj33Gy', NULL, 1, 1, '2020-12-08 07:30:23', '2021-03-12 14:06:35', NULL, NULL, 1, 0, '2021-09-29 13:54:34', '127.0.0.1', '2021-08-10 13:47:37'),
(3, 'Deepak', 'front', '1', 'deepak.mohite@in.ey.com', '9000000000', 1, '2021-03-01 12:22:27', '$2y$10$..MMbdc0JVn0/0ZK92F2wO4GUcLiumczUODgg598LbkUoFkCU7yWq', '2021-01-12 10:53:29', 0, 0, 'kKVUe7tlswELxW0T0xkCwQfYQxufzBDNNuM3vKk1qkVC2gzy4cDRh2NEiWkb', NULL, 2, 3, '2020-12-08 11:59:09', '2021-08-19 13:11:01', '2021-08-19 06:59:21', NULL, 0, 0, '2021-10-06 15:35:55', '127.0.0.1', '2021-10-19 15:51:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `digital_documents`
--
ALTER TABLE `digital_documents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_history`
--
ALTER TABLE `password_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_user`
--
ALTER TABLE `role_user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `signatures`
--
ALTER TABLE `signatures`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `digital_documents`
--
ALTER TABLE `digital_documents`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `password_history`
--
ALTER TABLE `password_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `role_permissions`
--
ALTER TABLE `role_permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `role_user`
--
ALTER TABLE `role_user`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `signatures`
--
ALTER TABLE `signatures`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
