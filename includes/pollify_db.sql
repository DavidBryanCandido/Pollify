-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 04, 2025 at 01:27 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pollify_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_log`
--

CREATE TABLE `audit_log` (
  `id` char(36) NOT NULL,
  `user_id` char(36) NOT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `id` char(36) NOT NULL,
  `election_id` char(36) NOT NULL,
  `user_id` char(36) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `position_id` char(36) NOT NULL,
  `partylist_id` char(36) DEFAULT NULL,
  `platform` text DEFAULT NULL,
  `photo_url` varchar(255) NOT NULL,
  `achievements` text DEFAULT NULL,
  `leadership_experience` text DEFAULT NULL,
  `vision` text DEFAULT NULL,
  `mission` text DEFAULT NULL,
  `status` enum('pending','approved','rejected','withdrawn') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `candidates`
--

INSERT INTO `candidates` (`id`, `election_id`, `user_id`, `student_id`, `first_name`, `last_name`, `position_id`, `partylist_id`, `platform`, `photo_url`, `achievements`, `leadership_experience`, `vision`, `mission`, `status`, `created_at`) VALUES
('02f51a67-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '4283813b-33f9-11f0-ad5f-001a7dda7115', '0014', '', '', '7aaecfa8-2f08-11f0-9d0b-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-18 16:27:37'),
('02f5684a-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '54dac11d-33f9-11f0-ad5f-001a7dda7115', '0015', '', '', '7ab17c61-2f08-11f0-9d0b-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-18 16:27:37'),
('02f5ff03-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '6629cc7c-33f9-11f0-ad5f-001a7dda7115', '0016', '', '', '7ab26421-2f08-11f0-9d0b-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-18 16:27:37'),
('02f62952-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '74e76da8-33f9-11f0-ad5f-001a7dda7115', '0017', '', '', '7ab30d5f-2f08-11f0-9d0b-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-18 16:27:37'),
('02f66203-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '89c3b4dd-33f9-11f0-ad5f-001a7dda7115', '0018', '', '', '7ab3c8fc-2f08-11f0-9d0b-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-18 16:27:37'),
('02f69b24-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '96dedab8-33f9-11f0-ad5f-001a7dda7115', '0019', '', '', '7ab48059-2f08-11f0-9d0b-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-18 16:27:37'),
('02f6d457-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', 'a4a76836-33f9-11f0-ad5f-001a7dda7115', '0020', '', '', '7ab9ea4f-2f08-11f0-9d0b-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-18 16:27:37'),
('02f6faea-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', 'bfb8761d-33f9-11f0-ad5f-001a7dda7115', '0021', '', '', '7ab534d5-2f08-11f0-9d0b-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-18 16:27:37'),
('02f7301d-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', 'd0f1f780-33f9-11f0-ad5f-001a7dda7115', '0022', '', '', '7ab5ebf8-2f08-11f0-9d0b-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-18 16:27:37'),
('02f76e67-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', 'def5f22d-33f9-11f0-ad5f-001a7dda7115', '0023', '', '', '7ab6e823-2f08-11f0-9d0b-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-18 16:27:37'),
('02f7af15-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', 'f071a692-33f9-11f0-ad5f-001a7dda7115', '0024', '', '', '7ab7a38a-2f08-11f0-9d0b-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-18 16:27:37'),
('02f7d61b-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '1018cd13-33fa-11f0-ad5f-001a7dda7115', '0025', '', '', '7ab8631b-2f08-11f0-9d0b-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-18 16:27:37'),
('02f80860-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '1f671b79-33fa-11f0-ad5f-001a7dda7115', '0026', '', '', '7ab92454-2f08-11f0-9d0b-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-18 16:27:37'),
('3fa35c8b-3244-11f0-8314-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '0001', '', '', '7aaecfa8-2f08-11f0-9d0b-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-16 10:55:15'),
('3fa4b155-3244-11f0-8314-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '31d4ea28-300f-11f0-b2a4-001a7dda7115', '0002', '', '', '7ab17c61-2f08-11f0-9d0b-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-16 10:55:15'),
('3fa50701-3244-11f0-8314-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '510d5cbc-300f-11f0-b2a4-001a7dda7115', '0003', '', '', '7ab26421-2f08-11f0-9d0b-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-16 10:55:15'),
('3fa53190-3244-11f0-8314-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '5faa2ec3-300f-11f0-b2a4-001a7dda7115', '0004', '', '', '7ab30d5f-2f08-11f0-9d0b-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-16 10:55:15'),
('3fa598d5-3244-11f0-8314-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '6b7481ef-300f-11f0-b2a4-001a7dda7115', '0005', '', '', '7ab3c8fc-2f08-11f0-9d0b-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-16 10:55:15'),
('3fa5c071-3244-11f0-8314-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '7b963286-300f-11f0-b2a4-001a7dda7115', '0006', '', '', '7ab48059-2f08-11f0-9d0b-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-16 10:55:15'),
('3fa5fbcf-3244-11f0-8314-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '8ef9fd6b-300f-11f0-b2a4-001a7dda7115', '0007', '', '', '7ab534d5-2f08-11f0-9d0b-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-16 10:55:15'),
('3fa625a2-3244-11f0-8314-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '9f02d7b2-300f-11f0-b2a4-001a7dda7115', '0008', '', '', '7ab5ebf8-2f08-11f0-9d0b-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-16 10:55:15'),
('3fa650f0-3244-11f0-8314-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', 'b2b38284-300f-11f0-b2a4-001a7dda7115', '0009', '', '', '7ab6e823-2f08-11f0-9d0b-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-16 10:55:15'),
('3fa690cf-3244-11f0-8314-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', 'c4f9ec64-300f-11f0-b2a4-001a7dda7115', '0010', '', '', '7ab7a38a-2f08-11f0-9d0b-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-16 10:55:15'),
('3fa6cdfd-3244-11f0-8314-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', 'd45148e2-300f-11f0-b2a4-001a7dda7115', '0011', '', '', '7ab8631b-2f08-11f0-9d0b-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-16 10:55:15'),
('3fa6f3c9-3244-11f0-8314-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', 'e2d1a158-300f-11f0-b2a4-001a7dda7115', '0012', '', '', '7ab92454-2f08-11f0-9d0b-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-16 10:55:15'),
('3fa72547-3244-11f0-8314-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', 'ece31864-30a3-11f0-8e71-001a7dda7115', '0013', '', '', '7ab9ea4f-2f08-11f0-9d0b-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', NULL, '', NULL, NULL, NULL, NULL, 'approved', '2025-05-16 10:55:15');

-- --------------------------------------------------------

--
-- Table structure for table `elections`
--

CREATE TABLE `elections` (
  `id` char(36) NOT NULL DEFAULT uuid(),
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `status` enum('draft','scheduled','ongoing','completed','cancelled') DEFAULT 'draft',
  `created_by` char(36) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `elections`
--

INSERT INTO `elections` (`id`, `title`, `description`, `start_date`, `end_date`, `status`, `created_by`, `created_at`) VALUES
('1d6a3f00-2f09-11f0-9d0b-001a7dda7115', 'CSS Student Election test 2', 'test 2', '2025-05-16 16:14:00', '2025-06-07 16:14:00', 'ongoing', '7aa9c162-2f08-11f0-9d0b-001a7dda7115', '2025-05-12 08:14:24'),
('3d1a20d0-2f09-11f0-9d0b-001a7dda7115', 'CSS Student Election test 3', 'test 3', '2025-05-11 15:00:00', '2025-05-15 15:00:00', 'completed', '7aa9c162-2f08-11f0-9d0b-001a7dda7115', '2025-05-12 08:15:17'),
('f4dea818-2f08-11f0-9d0b-001a7dda7115', 'CSS Student Election test 1', 'test 1', '2025-05-07 16:13:00', '2025-05-08 16:13:00', 'completed', '7aa9c162-2f08-11f0-9d0b-001a7dda7115', '2025-05-12 08:13:16');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `user_id` char(36) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','success','warning','error') DEFAULT 'info',
  `read_status` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `partylist`
--

CREATE TABLE `partylist` (
  `id` char(36) NOT NULL DEFAULT uuid(),
  `party_leader_name` varchar(255) NOT NULL,
  `party_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `vision` text DEFAULT NULL,
  `mission` text DEFAULT NULL,
  `created_by` char(36) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_finalized` tinyint(1) DEFAULT 0,
  `election_id` char(36) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `partylist`
--

INSERT INTO `partylist` (`id`, `party_leader_name`, `party_name`, `description`, `vision`, `mission`, `created_by`, `status`, `created_at`, `is_finalized`, `election_id`) VALUES
('455183c3-33fa-11f0-ad5f-001a7dda7115', 'user14 user14', 'Party B', 'test 2', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis doloribus harum dignissimos fugiat quas, consequuntur autem praesentium sit esse quidem itaque eos soluta eveniet similique laborum consectetur! Corrupti aliquam voluptas consequuntur, illo sint quibusdam dolorum, distinctio impedit adipisci atque enim quod dolore illum optio. Quaerat aspernatur sapiente quidem expedita beatae ut, iste omnis eum corporis minus, tenetur vitae voluptate? Laudantium vel veritatis cumque, consectetur numquam placeat odit nemo aliquid labore quaerat commodi exercitationem libero adipisci necessitatibus dolorum repellat repellendus similique culpa tempore dolore eveniet odio accusamus. Eaque corporis sunt et repellendus. Sunt autem accusamus, consequatur dolores cum velit minima harum.', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis doloribus harum dignissimos fugiat quas, consequuntur autem praesentium sit esse quidem itaque eos soluta eveniet similique laborum consectetur! Corrupti aliquam voluptas consequuntur, illo sint quibusdam dolorum, distinctio impedit adipisci atque enim quod dolore illum optio. Quaerat aspernatur sapiente quidem expedita beatae ut, iste omnis eum corporis minus, tenetur vitae voluptate? Laudantium vel veritatis cumque, consectetur numquam placeat odit nemo aliquid labore quaerat commodi exercitationem libero adipisci necessitatibus dolorum repellat repellendus similique culpa tempore dolore eveniet odio accusamus. Eaque corporis sunt et repellendus. Sunt autem accusamus, consequatur dolores cum velit minima harum.', '4283813b-33f9-11f0-ad5f-001a7dda7115', 'approved', '2025-05-18 15:10:44', 1, '1d6a3f00-2f09-11f0-9d0b-001a7dda7115'),
('92c365fa-315d-11f0-bcf8-001a7dda7115', 'David Bryan Candido', 'Party A', 'test 1', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis doloribus harum dignissimos fugiat quas, consequuntur autem praesentium sit esse quidem itaque eos soluta eveniet similique laborum consectetur! Corrupti aliquam voluptas consequuntur, illo sint quibusdam dolorum, distinctio impedit adipisci atque enim quod dolore illum optio. Quaerat aspernatur sapiente quidem expedita beatae ut, iste omnis eum corporis minus, tenetur vitae voluptate? Laudantium vel veritatis cumque, consectetur numquam placeat odit nemo aliquid labore quaerat commodi exercitationem libero adipisci necessitatibus dolorum repellat repellendus similique culpa tempore dolore eveniet odio accusamus. Eaque corporis sunt et repellendus. Sunt autem accusamus, consequatur dolores cum velit minima harum.', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis doloribus harum dignissimos fugiat quas, consequuntur autem praesentium sit esse quidem itaque eos soluta eveniet similique laborum consectetur! Corrupti aliquam voluptas consequuntur, illo sint quibusdam dolorum, distinctio impedit adipisci atque enim quod dolore illum optio. Quaerat aspernatur sapiente quidem expedita beatae ut, iste omnis eum corporis minus, tenetur vitae voluptate? Laudantium vel veritatis cumque, consectetur numquam placeat odit nemo aliquid labore quaerat commodi exercitationem libero adipisci necessitatibus dolorum repellat repellendus similique culpa tempore dolore eveniet odio accusamus. Eaque corporis sunt et repellendus. Sunt autem accusamus, consequatur dolores cum velit minima harum.', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', 'approved', '2025-05-15 07:24:01', 1, '1d6a3f00-2f09-11f0-9d0b-001a7dda7115');

-- --------------------------------------------------------

--
-- Table structure for table `party_requests`
--

CREATE TABLE `party_requests` (
  `id` char(36) NOT NULL DEFAULT uuid(),
  `party_id` char(36) NOT NULL,
  `requester_id` char(36) NOT NULL,
  `requested_member_id` char(36) NOT NULL,
  `status` enum('pending','accepted','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `position_id` char(36) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `party_requests`
--

INSERT INTO `party_requests` (`id`, `party_id`, `requester_id`, `requested_member_id`, `status`, `created_at`, `position_id`) VALUES
('011afee0-3401-11f0-ad5f-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', '4283813b-33f9-11f0-ad5f-001a7dda7115', 'd0f1f780-33f9-11f0-ad5f-001a7dda7115', 'accepted', '2025-05-18 15:58:56', '7ab5ebf8-2f08-11f0-9d0b-001a7dda7115'),
('042ae4d7-3401-11f0-ad5f-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', '4283813b-33f9-11f0-ad5f-001a7dda7115', 'def5f22d-33f9-11f0-ad5f-001a7dda7115', 'accepted', '2025-05-18 15:59:01', '7ab6e823-2f08-11f0-9d0b-001a7dda7115'),
('07ec1600-3401-11f0-ad5f-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', '4283813b-33f9-11f0-ad5f-001a7dda7115', 'f071a692-33f9-11f0-ad5f-001a7dda7115', 'accepted', '2025-05-18 15:59:08', '7ab7a38a-2f08-11f0-9d0b-001a7dda7115'),
('0b884cb1-3401-11f0-ad5f-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', '4283813b-33f9-11f0-ad5f-001a7dda7115', '1018cd13-33fa-11f0-ad5f-001a7dda7115', 'accepted', '2025-05-18 15:59:14', '7ab8631b-2f08-11f0-9d0b-001a7dda7115'),
('0eb85792-3401-11f0-ad5f-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', '4283813b-33f9-11f0-ad5f-001a7dda7115', '1f671b79-33fa-11f0-ad5f-001a7dda7115', 'accepted', '2025-05-18 15:59:19', '7ab92454-2f08-11f0-9d0b-001a7dda7115'),
('476cc73f-33fa-11f0-ad5f-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', '4283813b-33f9-11f0-ad5f-001a7dda7115', '4283813b-33f9-11f0-ad5f-001a7dda7115', 'accepted', '2025-05-18 15:10:48', '7aaecfa8-2f08-11f0-9d0b-001a7dda7115'),
('76851136-3166-11f0-bcf8-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '31d4ea28-300f-11f0-b2a4-001a7dda7115', 'accepted', '2025-05-15 08:27:39', '7ab17c61-2f08-11f0-9d0b-001a7dda7115'),
('79b644d0-3166-11f0-bcf8-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '510d5cbc-300f-11f0-b2a4-001a7dda7115', 'accepted', '2025-05-15 08:27:44', '7ab26421-2f08-11f0-9d0b-001a7dda7115'),
('7cf73f8d-3166-11f0-bcf8-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '5faa2ec3-300f-11f0-b2a4-001a7dda7115', 'accepted', '2025-05-15 08:27:50', '7ab30d5f-2f08-11f0-9d0b-001a7dda7115'),
('7f95f80e-3166-11f0-bcf8-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '6b7481ef-300f-11f0-b2a4-001a7dda7115', 'accepted', '2025-05-15 08:27:54', '7ab3c8fc-2f08-11f0-9d0b-001a7dda7115'),
('85e00929-3166-11f0-bcf8-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '7b963286-300f-11f0-b2a4-001a7dda7115', 'accepted', '2025-05-15 08:28:05', '7ab48059-2f08-11f0-9d0b-001a7dda7115'),
('8b4f57f3-3166-11f0-bcf8-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '8ef9fd6b-300f-11f0-b2a4-001a7dda7115', 'accepted', '2025-05-15 08:28:14', '7ab534d5-2f08-11f0-9d0b-001a7dda7115'),
('8f8256ed-3166-11f0-bcf8-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '9f02d7b2-300f-11f0-b2a4-001a7dda7115', 'accepted', '2025-05-15 08:28:21', '7ab5ebf8-2f08-11f0-9d0b-001a7dda7115'),
('93cc6f5a-3166-11f0-bcf8-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', 'b2b38284-300f-11f0-b2a4-001a7dda7115', 'accepted', '2025-05-15 08:28:28', '7ab6e823-2f08-11f0-9d0b-001a7dda7115'),
('943a7a58-315d-11f0-bcf8-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', 'accepted', '2025-05-15 07:24:03', '7aaecfa8-2f08-11f0-9d0b-001a7dda7115'),
('986f1872-3166-11f0-bcf8-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', 'c4f9ec64-300f-11f0-b2a4-001a7dda7115', 'accepted', '2025-05-15 08:28:36', '7ab7a38a-2f08-11f0-9d0b-001a7dda7115'),
('9cfc52ca-3166-11f0-bcf8-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', 'd45148e2-300f-11f0-b2a4-001a7dda7115', 'accepted', '2025-05-15 08:28:43', '7ab8631b-2f08-11f0-9d0b-001a7dda7115'),
('a182aa5b-3166-11f0-bcf8-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', 'e2d1a158-300f-11f0-b2a4-001a7dda7115', 'accepted', '2025-05-15 08:28:51', '7ab92454-2f08-11f0-9d0b-001a7dda7115'),
('a6bd50c3-3166-11f0-bcf8-001a7dda7115', '92c365fa-315d-11f0-bcf8-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', 'ece31864-30a3-11f0-8e71-001a7dda7115', 'accepted', '2025-05-15 08:29:00', '7ab9ea4f-2f08-11f0-9d0b-001a7dda7115'),
('d6b6ee7c-3400-11f0-ad5f-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', '4283813b-33f9-11f0-ad5f-001a7dda7115', '54dac11d-33f9-11f0-ad5f-001a7dda7115', 'accepted', '2025-05-18 15:57:45', '7ab17c61-2f08-11f0-9d0b-001a7dda7115'),
('da5a2518-3400-11f0-ad5f-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', '4283813b-33f9-11f0-ad5f-001a7dda7115', '6629cc7c-33f9-11f0-ad5f-001a7dda7115', 'accepted', '2025-05-18 15:57:51', '7ab26421-2f08-11f0-9d0b-001a7dda7115'),
('dec6d897-3400-11f0-ad5f-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', '4283813b-33f9-11f0-ad5f-001a7dda7115', '74e76da8-33f9-11f0-ad5f-001a7dda7115', 'accepted', '2025-05-18 15:57:59', '7ab30d5f-2f08-11f0-9d0b-001a7dda7115'),
('e7c9778f-3400-11f0-ad5f-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', '4283813b-33f9-11f0-ad5f-001a7dda7115', '89c3b4dd-33f9-11f0-ad5f-001a7dda7115', 'accepted', '2025-05-18 15:58:14', '7ab3c8fc-2f08-11f0-9d0b-001a7dda7115'),
('ee2dd57b-3400-11f0-ad5f-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', '4283813b-33f9-11f0-ad5f-001a7dda7115', '96dedab8-33f9-11f0-ad5f-001a7dda7115', 'accepted', '2025-05-18 15:58:24', '7ab48059-2f08-11f0-9d0b-001a7dda7115'),
('f27332e0-3400-11f0-ad5f-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', '4283813b-33f9-11f0-ad5f-001a7dda7115', 'a4a76836-33f9-11f0-ad5f-001a7dda7115', 'accepted', '2025-05-18 15:58:32', '7ab9ea4f-2f08-11f0-9d0b-001a7dda7115'),
('fb43a0da-3400-11f0-ad5f-001a7dda7115', '455183c3-33fa-11f0-ad5f-001a7dda7115', '4283813b-33f9-11f0-ad5f-001a7dda7115', 'bfb8761d-33f9-11f0-ad5f-001a7dda7115', 'accepted', '2025-05-18 15:58:46', '7ab534d5-2f08-11f0-9d0b-001a7dda7115');

-- --------------------------------------------------------

--
-- Table structure for table `positions`
--

CREATE TABLE `positions` (
  `id` char(36) NOT NULL,
  `position_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `program` enum('BSIT','BSCS','BSEMC','ALL') DEFAULT 'ALL',
  `rank` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `positions`
--

INSERT INTO `positions` (`id`, `position_name`, `description`, `program`, `rank`, `created_at`) VALUES
('7aaecfa8-2f08-11f0-9d0b-001a7dda7115', 'President', 'Leader of the organization, responsible for overall management and decision-making.', 'ALL', 1, '2025-05-12 08:09:51'),
('7ab17c61-2f08-11f0-9d0b-001a7dda7115', 'Vice President for Internal Affairs', 'Responsible for overseeing internal matters and coordination.', 'ALL', 2, '2025-05-12 08:09:51'),
('7ab26421-2f08-11f0-9d0b-001a7dda7115', 'Vice President for External Affairs', 'Responsible for external partnerships and representation.', 'ALL', 3, '2025-05-12 08:09:51'),
('7ab30d5f-2f08-11f0-9d0b-001a7dda7115', 'Secretary', 'Handles documentation and records of the meetings.', 'ALL', 4, '2025-05-12 08:09:51'),
('7ab3c8fc-2f08-11f0-9d0b-001a7dda7115', 'Treasurer', 'Manages the financials and budgeting for the organization.', 'ALL', 5, '2025-05-12 08:09:51'),
('7ab48059-2f08-11f0-9d0b-001a7dda7115', 'Auditor', 'Oversees financial audits and ensures transparency.', 'ALL', 6, '2025-05-12 08:09:51'),
('7ab534d5-2f08-11f0-9d0b-001a7dda7115', 'BSIT Representative #1', 'Represents the organization in specific areas or groups.', 'BSIT', 8, '2025-05-12 08:09:51'),
('7ab5ebf8-2f08-11f0-9d0b-001a7dda7115', 'BSIT Representative #2', 'Represents the organization in specific areas or groups.', 'BSIT', 9, '2025-05-12 08:09:51'),
('7ab6e823-2f08-11f0-9d0b-001a7dda7115', 'BSCS Representative #1', 'Represents the organization in specific areas or groups.', 'BSCS', 10, '2025-05-12 08:09:51'),
('7ab7a38a-2f08-11f0-9d0b-001a7dda7115', 'BSCS Representative #2', 'Represents the organization in specific areas or groups.', 'BSCS', 11, '2025-05-12 08:09:51'),
('7ab8631b-2f08-11f0-9d0b-001a7dda7115', 'BSEMC Representative #1', 'Represents the organization in specific areas or groups.', 'BSEMC', 12, '2025-05-12 08:09:51'),
('7ab92454-2f08-11f0-9d0b-001a7dda7115', 'BSEMC Representative #2', 'Represents the organization in specific areas or groups.', 'BSEMC', 13, '2025-05-12 08:09:51'),
('7ab9ea4f-2f08-11f0-9d0b-001a7dda7115', 'Public Relations Officer', 'Handles communication and promotion of the organization.', 'ALL', 7, '2025-05-12 08:09:51');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` char(36) NOT NULL,
  `email` varchar(255) NOT NULL,
  `student_id` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `course` varchar(255) NOT NULL,
  `program` varchar(255) NOT NULL,
  `year_level` int(11) NOT NULL,
  `hashed_password` varchar(255) NOT NULL,
  `remember_token` varchar(255) DEFAULT NULL,
  `role` enum('student','admin') DEFAULT 'student',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `photo_url` varchar(255) DEFAULT '../includes/img/default_user_profile2.png',
  `partylist_id` char(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `student_id`, `first_name`, `last_name`, `course`, `program`, `year_level`, `hashed_password`, `remember_token`, `role`, `status`, `created_at`, `photo_url`, `partylist_id`) VALUES
('1018cd13-33fa-11f0-ad5f-001a7dda7115', 'demo25@gmail.com', '0025', 'user25', 'user25', '', '', 0, '$2y$10$FDYNx/63T7vFohFdByiupOsN66VbEiKrHRsomOBdCdpud21bmOLyi', NULL, 'student', 'active', '2025-05-18 15:09:15', '../includes/img/default_user_profile2.png', '455183c3-33fa-11f0-ad5f-001a7dda7115'),
('1c19405e-2fbc-11f0-8f0f-001a7dda7115', 'demo1@gmail.com', '0001', 'David Bryan', 'Candido', '', 'BSIT', 2, '$2y$10$/C7YtPp7rMRJxFce6t5TAOYL1rUf.OQ7rjWuQckpQ40u26JoMmqnS', NULL, 'student', 'active', '2025-05-13 05:35:42', '../includes/profile_photos/profile_683f83883ed508.62824697.jpg', '92c365fa-315d-11f0-bcf8-001a7dda7115'),
('1f671b79-33fa-11f0-ad5f-001a7dda7115', 'demo26@gmail.com', '0026', 'user26', 'user26', '', '', 0, '$2y$10$WkrgOO6gzc.kr08hI8ywCOKTg08vPSd1IUb0dhxqeB4Rp64iy7fsW', NULL, 'student', 'active', '2025-05-18 15:09:41', '../includes/img/default_user_profile2.png', '455183c3-33fa-11f0-ad5f-001a7dda7115'),
('31d4ea28-300f-11f0-b2a4-001a7dda7115', 'demo2@gmail.com', '0002', 'user2', 'user2', '', 'BSIT', 2, '$2y$10$9z.H3RTv3fvggPr.FyDYEerFBDEufKKIROMnBsVq7Sm2NVHSiyaQi', NULL, 'student', 'active', '2025-05-13 15:30:26', '../includes/img/6829af3935ef3-graduates_hat.png', '92c365fa-315d-11f0-bcf8-001a7dda7115'),
('4283813b-33f9-11f0-ad5f-001a7dda7115', 'demo14@gmail.com', '0014', 'user14', 'user14', '', '', 0, '$2y$10$Y272UmyFc.mlUQXblqAPN.HN1Po.hMkEh/1hT1wIhRVua97ez1jWu', NULL, 'student', 'active', '2025-05-18 15:03:30', '../includes/img/682a03f8b72f3-The Terrarian.png', '455183c3-33fa-11f0-ad5f-001a7dda7115'),
('510d5cbc-300f-11f0-b2a4-001a7dda7115', 'demo3@gmail.com', '0003', 'user3', 'user3', '', '', 0, '$2y$10$F4xHfl.UCl5LgH9KSfUz3OmHqLULGjNyFuKziGPVoCAdmgUpclA5S', NULL, 'student', 'active', '2025-05-13 15:31:19', '../includes/img/default_user_profile2.png', '92c365fa-315d-11f0-bcf8-001a7dda7115'),
('54dac11d-33f9-11f0-ad5f-001a7dda7115', 'demo15@gmail.com', '0015', 'user15', 'user15', '', '', 0, '$2y$10$iu/oH6kWc4QsN11SOlWqhuVbiZywEKano5ZA5G.RohreqfR8Usz8q', NULL, 'student', 'active', '2025-05-18 15:04:01', '../includes/img/default_user_profile2.png', '455183c3-33fa-11f0-ad5f-001a7dda7115'),
('5faa2ec3-300f-11f0-b2a4-001a7dda7115', 'demo4@gmail.com', '0004', 'user4', 'user4', '', '', 0, '$2y$10$vDfIyeaY9yIcFl9GwGz3Y.ApE/fHnBlIn3jVz/XN8Lt34HuNBc4bi', NULL, 'student', 'active', '2025-05-13 15:31:43', '../includes/img/default_user_profile2.png', '92c365fa-315d-11f0-bcf8-001a7dda7115'),
('6629cc7c-33f9-11f0-ad5f-001a7dda7115', 'demo16@gmail.com', '0016', 'user16', 'user16', '', '', 0, '$2y$10$Ypz8Vuo.OdrKf1u8OpWCAOc6av5aXA3vUtd2FsJaAizVnk6Vu/9rm', NULL, 'student', 'active', '2025-05-18 15:04:30', '../includes/img/default_user_profile2.png', '455183c3-33fa-11f0-ad5f-001a7dda7115'),
('6b7481ef-300f-11f0-b2a4-001a7dda7115', 'demo5@gmail.com', '0005', 'user5', 'user5', '', '', 0, '$2y$10$gFshaNg5btgcEZzfBZ/a6.6GW02qIKpbZCsu8yOX4/y1VCsy6KWeu', NULL, 'student', 'active', '2025-05-13 15:32:03', '../includes/img/default_user_profile2.png', '92c365fa-315d-11f0-bcf8-001a7dda7115'),
('74e76da8-33f9-11f0-ad5f-001a7dda7115', 'demo17@gmail.com', '0017', 'user17', 'user17', '', '', 0, '$2y$10$ZAHSuX2s28jVVa1VYqY5juCmr7gpW0vqKPM9jGIOTbSS9bap9ZBDW', NULL, 'student', 'active', '2025-05-18 15:04:54', '../includes/img/default_user_profile2.png', '455183c3-33fa-11f0-ad5f-001a7dda7115'),
('7aa9c162-2f08-11f0-9d0b-001a7dda7115', 'admin@pollify.com', 'ADMIN001', 'System', 'Administrator', 'ADMIN', '', 0, '$2y$10$mKfwgxVlld17pADmLrYUmeC5j1qHlfJrGO3UiM.ITy4bFz.k8XLH.', NULL, 'admin', 'active', '2025-05-12 08:09:51', '../includes/img/default_user_profile2.png', NULL),
('7b963286-300f-11f0-b2a4-001a7dda7115', 'demo6@gmail.com', '0006', 'user6', 'user6', '', '', 0, '$2y$10$9JmtmIZQUH9dIZ1xu9F5duaZHXKGC09Cz.t4UzO2cIy0CkbZmW7v6', NULL, 'student', 'active', '2025-05-13 15:32:30', '../includes/img/default_user_profile2.png', '92c365fa-315d-11f0-bcf8-001a7dda7115'),
('89c3b4dd-33f9-11f0-ad5f-001a7dda7115', 'demo18@gmail.com', '0018', 'user18', 'user18', '', '', 0, '$2y$10$ae01RwPU7.xDJ6lnUqg6bO5CIi/rmHSSyOW0Sucnm3kS.Fmo9PPvC', NULL, 'student', 'active', '2025-05-18 15:05:29', '../includes/img/default_user_profile2.png', '455183c3-33fa-11f0-ad5f-001a7dda7115'),
('8ef9fd6b-300f-11f0-b2a4-001a7dda7115', 'demo7@gmail.com', '0007', 'user7', 'user7', '', '', 0, '$2y$10$yVoWaF0MgBT2SUiRKOGi6OyY3aIYda0SG3m8fLUsIIIc.0KLmEfZG', NULL, 'student', 'active', '2025-05-13 15:33:02', '../includes/img/default_user_profile2.png', '92c365fa-315d-11f0-bcf8-001a7dda7115'),
('96dedab8-33f9-11f0-ad5f-001a7dda7115', 'demo19@gmail.com', '0019', 'user19', 'user19', '', '', 0, '$2y$10$ywHrfhOObZCiwU/uyB8HuugyZ8wI4J4I4gxPw94Txeo/aBE9ofVYa', NULL, 'student', 'active', '2025-05-18 15:05:51', '../includes/img/default_user_profile2.png', '455183c3-33fa-11f0-ad5f-001a7dda7115'),
('9f02d7b2-300f-11f0-b2a4-001a7dda7115', 'demo8@gmail.com', '0008', 'user8', 'user8', '', '', 0, '$2y$10$VeJqIxXnOU.VudN4WFHlwem3PFuEaFZZRxS8ZGMlsJrwbipeR9Cra', NULL, 'student', 'active', '2025-05-13 15:33:29', '../includes/img/default_user_profile2.png', '92c365fa-315d-11f0-bcf8-001a7dda7115'),
('a4a76836-33f9-11f0-ad5f-001a7dda7115', 'demo20@gmail.com', '0020', 'user20', 'user20', '', '', 0, '$2y$10$sErhkqC7dwCF9ZRmoxRmDeRUJ9IdkxMF9UF5WjaSskblHVyla5Vz6', NULL, 'student', 'active', '2025-05-18 15:06:15', '../includes/img/default_user_profile2.png', '455183c3-33fa-11f0-ad5f-001a7dda7115'),
('b2b38284-300f-11f0-b2a4-001a7dda7115', 'demo9@gmail.com', '0009', 'user9', 'user9', '', '', 0, '$2y$10$jak47s0A9bUVCXvut0MFbul0pfcajM178BJn66XEF.O7cTXMuHN6e', NULL, 'student', 'active', '2025-05-13 15:34:02', '../includes/img/default_user_profile2.png', '92c365fa-315d-11f0-bcf8-001a7dda7115'),
('bfb8761d-33f9-11f0-ad5f-001a7dda7115', 'demo21@gmail.com', '0021', 'user21', 'user21', '', '', 0, '$2y$10$ToIsdM9BZ4C.KuKk44OjouEiDTwIRbxtcabK1sDgw7.MZnxmYziVm', NULL, 'student', 'active', '2025-05-18 15:07:00', '../includes/img/default_user_profile2.png', '455183c3-33fa-11f0-ad5f-001a7dda7115'),
('c4f9ec64-300f-11f0-b2a4-001a7dda7115', 'demo10@gmail.com', '0010', 'user10', 'user10', '', '', 0, '$2y$10$/W.wqSSnG9Fnwm8Hvn0ipeCSsAtQpHH1Sf5TQqmT8gbBLHXAwwkH2', NULL, 'student', 'active', '2025-05-13 15:34:33', '../includes/img/default_user_profile2.png', '92c365fa-315d-11f0-bcf8-001a7dda7115'),
('d0f1f780-33f9-11f0-ad5f-001a7dda7115', 'demo22@gmail.com', '0022', 'user22', 'user22', '', '', 0, '$2y$10$knTdRmdiTZDffwMpW.BUFucNOa6qRwxedlwPKstyqzjmWaa7lO.ya', NULL, 'student', 'active', '2025-05-18 15:07:29', '../includes/img/default_user_profile2.png', '455183c3-33fa-11f0-ad5f-001a7dda7115'),
('d45148e2-300f-11f0-b2a4-001a7dda7115', 'demo11@gmail.com', '0011', 'user11', 'user11', '', '', 0, '$2y$10$6du.UL/TQ14estbHO.BMm.RK8BCSPl2jPLOS01obGfag3JquStDIK', NULL, 'student', 'active', '2025-05-13 15:34:59', '../includes/img/default_user_profile2.png', '92c365fa-315d-11f0-bcf8-001a7dda7115'),
('def5f22d-33f9-11f0-ad5f-001a7dda7115', 'demo23@gmail.com', '0023', 'user23', 'user23', '', '', 0, '$2y$10$xO4nWGyUOUQEeOkTzsvY9uuOBUvMsFIRK3l2YMHRKNdNzXxzd6nda', NULL, 'student', 'active', '2025-05-18 15:07:52', '../includes/img/default_user_profile2.png', '455183c3-33fa-11f0-ad5f-001a7dda7115'),
('e2d1a158-300f-11f0-b2a4-001a7dda7115', 'demo12@gmail.com', '0012', 'user12', 'user12', '', '', 0, '$2y$10$7MUS8Olhak0.3BDaiO/C9ubgxcwYBKus0MJ6gvqMBxxIQwpeFcJBm', NULL, 'student', 'active', '2025-05-13 15:35:23', '../includes/img/default_user_profile2.png', '92c365fa-315d-11f0-bcf8-001a7dda7115'),
('ece31864-30a3-11f0-8e71-001a7dda7115', 'demo13@gmail.com', '0013', 'user13', 'user13', '', '', 0, '$2y$10$gLLSXl4wyzDURuqFwbh/GOAuRJEs5rd/GSLu2JHl0nQrpBzzB/RWG', NULL, 'student', 'active', '2025-05-14 09:15:06', '../includes/img/default_user_profile2.png', '92c365fa-315d-11f0-bcf8-001a7dda7115'),
('f071a692-33f9-11f0-ad5f-001a7dda7115', 'demo24@gmail.com', '0024', 'user24', 'user24', '', '', 0, '$2y$10$PFTtIaboYpnqMNrpyrH4G.MNzigExycJ.6veU/yrji2FqmUdfGBui', NULL, 'student', 'active', '2025-05-18 15:08:22', '../includes/img/default_user_profile2.png', '455183c3-33fa-11f0-ad5f-001a7dda7115');

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `id` char(36) NOT NULL,
  `election_id` char(36) NOT NULL,
  `candidate_id` char(36) NOT NULL,
  `position_id` char(36) NOT NULL,
  `user_id` char(36) NOT NULL,
  `voter_hash` varchar(255) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `votes`
--

INSERT INTO `votes` (`id`, `election_id`, `candidate_id`, `position_id`, `user_id`, `voter_hash`, `timestamp`) VALUES
('499a4d72-4045-11f0-9162-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa35c8b-3244-11f0-8314-001a7dda7115', '7aaecfa8-2f08-11f0-9d0b-001a7dda7115', '7b963286-300f-11f0-b2a4-001a7dda7115', '', '2025-06-03 06:37:58'),
('499b3394-4045-11f0-9162-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa4b155-3244-11f0-8314-001a7dda7115', '7ab17c61-2f08-11f0-9d0b-001a7dda7115', '7b963286-300f-11f0-b2a4-001a7dda7115', '', '2025-06-03 06:37:58'),
('499b7b37-4045-11f0-9162-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa50701-3244-11f0-8314-001a7dda7115', '7ab26421-2f08-11f0-9d0b-001a7dda7115', '7b963286-300f-11f0-b2a4-001a7dda7115', '', '2025-06-03 06:37:58'),
('499bdd20-4045-11f0-9162-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa53190-3244-11f0-8314-001a7dda7115', '7ab30d5f-2f08-11f0-9d0b-001a7dda7115', '7b963286-300f-11f0-b2a4-001a7dda7115', '', '2025-06-03 06:37:58'),
('499c1eeb-4045-11f0-9162-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa598d5-3244-11f0-8314-001a7dda7115', '7ab3c8fc-2f08-11f0-9d0b-001a7dda7115', '7b963286-300f-11f0-b2a4-001a7dda7115', '', '2025-06-03 06:37:58'),
('499cd0d2-4045-11f0-9162-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa5c071-3244-11f0-8314-001a7dda7115', '7ab48059-2f08-11f0-9d0b-001a7dda7115', '7b963286-300f-11f0-b2a4-001a7dda7115', '', '2025-06-03 06:37:58'),
('499d1572-4045-11f0-9162-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa5fbcf-3244-11f0-8314-001a7dda7115', '7ab534d5-2f08-11f0-9d0b-001a7dda7115', '7b963286-300f-11f0-b2a4-001a7dda7115', '', '2025-06-03 06:37:58'),
('499d4c9a-4045-11f0-9162-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa625a2-3244-11f0-8314-001a7dda7115', '7ab5ebf8-2f08-11f0-9d0b-001a7dda7115', '7b963286-300f-11f0-b2a4-001a7dda7115', '', '2025-06-03 06:37:58'),
('499d798f-4045-11f0-9162-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa650f0-3244-11f0-8314-001a7dda7115', '7ab6e823-2f08-11f0-9d0b-001a7dda7115', '7b963286-300f-11f0-b2a4-001a7dda7115', '', '2025-06-03 06:37:58'),
('499dbf23-4045-11f0-9162-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa690cf-3244-11f0-8314-001a7dda7115', '7ab7a38a-2f08-11f0-9d0b-001a7dda7115', '7b963286-300f-11f0-b2a4-001a7dda7115', '', '2025-06-03 06:37:58'),
('499e5d43-4045-11f0-9162-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa6cdfd-3244-11f0-8314-001a7dda7115', '7ab8631b-2f08-11f0-9d0b-001a7dda7115', '7b963286-300f-11f0-b2a4-001a7dda7115', '', '2025-06-03 06:37:58'),
('499f2b19-4045-11f0-9162-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa6f3c9-3244-11f0-8314-001a7dda7115', '7ab92454-2f08-11f0-9d0b-001a7dda7115', '7b963286-300f-11f0-b2a4-001a7dda7115', '', '2025-06-03 06:37:58'),
('499f68e2-4045-11f0-9162-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa72547-3244-11f0-8314-001a7dda7115', '7ab9ea4f-2f08-11f0-9d0b-001a7dda7115', '7b963286-300f-11f0-b2a4-001a7dda7115', '', '2025-06-03 06:37:58'),
('4cfb5ae4-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f51a67-3405-11f0-ad5f-001a7dda7115', '7aaecfa8-2f08-11f0-9d0b-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '', '2025-05-18 16:29:41'),
('4cfba733-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa4b155-3244-11f0-8314-001a7dda7115', '7ab17c61-2f08-11f0-9d0b-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '', '2025-05-18 16:29:41'),
('4cfbdac1-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa50701-3244-11f0-8314-001a7dda7115', '7ab26421-2f08-11f0-9d0b-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '', '2025-05-18 16:29:41'),
('4cfc168c-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa53190-3244-11f0-8314-001a7dda7115', '7ab30d5f-2f08-11f0-9d0b-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '', '2025-05-18 16:29:41'),
('4cfca5ab-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f66203-3405-11f0-ad5f-001a7dda7115', '7ab3c8fc-2f08-11f0-9d0b-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '', '2025-05-18 16:29:41'),
('4cfcdbeb-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f69b24-3405-11f0-ad5f-001a7dda7115', '7ab48059-2f08-11f0-9d0b-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '', '2025-05-18 16:29:41'),
('4cfd0e2a-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa5fbcf-3244-11f0-8314-001a7dda7115', '7ab534d5-2f08-11f0-9d0b-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '', '2025-05-18 16:29:41'),
('4cfd33cc-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa625a2-3244-11f0-8314-001a7dda7115', '7ab5ebf8-2f08-11f0-9d0b-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '', '2025-05-18 16:29:41'),
('4cfd65c4-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f76e67-3405-11f0-ad5f-001a7dda7115', '7ab6e823-2f08-11f0-9d0b-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '', '2025-05-18 16:29:41'),
('4cfdad1d-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa690cf-3244-11f0-8314-001a7dda7115', '7ab7a38a-2f08-11f0-9d0b-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '', '2025-05-18 16:29:41'),
('4cfde485-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f7d61b-3405-11f0-ad5f-001a7dda7115', '7ab8631b-2f08-11f0-9d0b-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '', '2025-05-18 16:29:41'),
('4cfe075a-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa6f3c9-3244-11f0-8314-001a7dda7115', '7ab92454-2f08-11f0-9d0b-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '', '2025-05-18 16:29:41'),
('4cfe2544-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f6d457-3405-11f0-ad5f-001a7dda7115', '7ab9ea4f-2f08-11f0-9d0b-001a7dda7115', '1c19405e-2fbc-11f0-8f0f-001a7dda7115', '', '2025-05-18 16:29:41'),
('610193a2-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f51a67-3405-11f0-ad5f-001a7dda7115', '7aaecfa8-2f08-11f0-9d0b-001a7dda7115', '510d5cbc-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:15'),
('6101c673-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f5684a-3405-11f0-ad5f-001a7dda7115', '7ab17c61-2f08-11f0-9d0b-001a7dda7115', '510d5cbc-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:15'),
('6101f95a-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa50701-3244-11f0-8314-001a7dda7115', '7ab26421-2f08-11f0-9d0b-001a7dda7115', '510d5cbc-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:15'),
('6102245d-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f62952-3405-11f0-ad5f-001a7dda7115', '7ab30d5f-2f08-11f0-9d0b-001a7dda7115', '510d5cbc-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:15'),
('610247c1-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f66203-3405-11f0-ad5f-001a7dda7115', '7ab3c8fc-2f08-11f0-9d0b-001a7dda7115', '510d5cbc-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:15'),
('61026f7a-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa5c071-3244-11f0-8314-001a7dda7115', '7ab48059-2f08-11f0-9d0b-001a7dda7115', '510d5cbc-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:15'),
('6102d9d3-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa5fbcf-3244-11f0-8314-001a7dda7115', '7ab534d5-2f08-11f0-9d0b-001a7dda7115', '510d5cbc-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:15'),
('61030a28-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f7301d-3405-11f0-ad5f-001a7dda7115', '7ab5ebf8-2f08-11f0-9d0b-001a7dda7115', '510d5cbc-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:15'),
('61033826-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f76e67-3405-11f0-ad5f-001a7dda7115', '7ab6e823-2f08-11f0-9d0b-001a7dda7115', '510d5cbc-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:15'),
('6103656d-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa690cf-3244-11f0-8314-001a7dda7115', '7ab7a38a-2f08-11f0-9d0b-001a7dda7115', '510d5cbc-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:15'),
('610379de-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa6cdfd-3244-11f0-8314-001a7dda7115', '7ab8631b-2f08-11f0-9d0b-001a7dda7115', '510d5cbc-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:15'),
('6103ac14-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f80860-3405-11f0-ad5f-001a7dda7115', '7ab92454-2f08-11f0-9d0b-001a7dda7115', '510d5cbc-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:15'),
('6103da1f-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa72547-3244-11f0-8314-001a7dda7115', '7ab9ea4f-2f08-11f0-9d0b-001a7dda7115', '510d5cbc-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:15'),
('7683932c-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f51a67-3405-11f0-ad5f-001a7dda7115', '7aaecfa8-2f08-11f0-9d0b-001a7dda7115', '5faa2ec3-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:51'),
('7683bb80-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f5684a-3405-11f0-ad5f-001a7dda7115', '7ab17c61-2f08-11f0-9d0b-001a7dda7115', '5faa2ec3-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:51'),
('76840ca8-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa50701-3244-11f0-8314-001a7dda7115', '7ab26421-2f08-11f0-9d0b-001a7dda7115', '5faa2ec3-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:51'),
('768484ab-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f62952-3405-11f0-ad5f-001a7dda7115', '7ab30d5f-2f08-11f0-9d0b-001a7dda7115', '5faa2ec3-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:51'),
('7684a783-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa598d5-3244-11f0-8314-001a7dda7115', '7ab3c8fc-2f08-11f0-9d0b-001a7dda7115', '5faa2ec3-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:51'),
('7684ccb2-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f69b24-3405-11f0-ad5f-001a7dda7115', '7ab48059-2f08-11f0-9d0b-001a7dda7115', '5faa2ec3-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:51'),
('7684fbbe-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa5fbcf-3244-11f0-8314-001a7dda7115', '7ab534d5-2f08-11f0-9d0b-001a7dda7115', '5faa2ec3-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:51'),
('768573f8-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f7301d-3405-11f0-ad5f-001a7dda7115', '7ab5ebf8-2f08-11f0-9d0b-001a7dda7115', '5faa2ec3-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:51'),
('7685a1d9-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa650f0-3244-11f0-8314-001a7dda7115', '7ab6e823-2f08-11f0-9d0b-001a7dda7115', '5faa2ec3-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:51'),
('7685d604-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f7af15-3405-11f0-ad5f-001a7dda7115', '7ab7a38a-2f08-11f0-9d0b-001a7dda7115', '5faa2ec3-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:51'),
('7685f880-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa6cdfd-3244-11f0-8314-001a7dda7115', '7ab8631b-2f08-11f0-9d0b-001a7dda7115', '5faa2ec3-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:51'),
('76861f8d-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa6f3c9-3244-11f0-8314-001a7dda7115', '7ab92454-2f08-11f0-9d0b-001a7dda7115', '5faa2ec3-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:51'),
('76864be2-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f6d457-3405-11f0-ad5f-001a7dda7115', '7ab9ea4f-2f08-11f0-9d0b-001a7dda7115', '5faa2ec3-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:30:51'),
('7ba5cb0d-36b8-11f0-bb6d-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f51a67-3405-11f0-ad5f-001a7dda7115', '7aaecfa8-2f08-11f0-9d0b-001a7dda7115', 'bfb8761d-33f9-11f0-ad5f-001a7dda7115', '', '2025-05-22 02:57:22'),
('7ba61677-36b8-11f0-bb6d-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f5684a-3405-11f0-ad5f-001a7dda7115', '7ab17c61-2f08-11f0-9d0b-001a7dda7115', 'bfb8761d-33f9-11f0-ad5f-001a7dda7115', '', '2025-05-22 02:57:22'),
('7ba63d1c-36b8-11f0-bb6d-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f5ff03-3405-11f0-ad5f-001a7dda7115', '7ab26421-2f08-11f0-9d0b-001a7dda7115', 'bfb8761d-33f9-11f0-ad5f-001a7dda7115', '', '2025-05-22 02:57:22'),
('7ba6771e-36b8-11f0-bb6d-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f62952-3405-11f0-ad5f-001a7dda7115', '7ab30d5f-2f08-11f0-9d0b-001a7dda7115', 'bfb8761d-33f9-11f0-ad5f-001a7dda7115', '', '2025-05-22 02:57:22'),
('7ba69a4a-36b8-11f0-bb6d-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f66203-3405-11f0-ad5f-001a7dda7115', '7ab3c8fc-2f08-11f0-9d0b-001a7dda7115', 'bfb8761d-33f9-11f0-ad5f-001a7dda7115', '', '2025-05-22 02:57:22'),
('7ba6bd02-36b8-11f0-bb6d-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f69b24-3405-11f0-ad5f-001a7dda7115', '7ab48059-2f08-11f0-9d0b-001a7dda7115', 'bfb8761d-33f9-11f0-ad5f-001a7dda7115', '', '2025-05-22 02:57:22'),
('7ba6dfcb-36b8-11f0-bb6d-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f6faea-3405-11f0-ad5f-001a7dda7115', '7ab534d5-2f08-11f0-9d0b-001a7dda7115', 'bfb8761d-33f9-11f0-ad5f-001a7dda7115', '', '2025-05-22 02:57:22'),
('7ba71377-36b8-11f0-bb6d-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f7301d-3405-11f0-ad5f-001a7dda7115', '7ab5ebf8-2f08-11f0-9d0b-001a7dda7115', 'bfb8761d-33f9-11f0-ad5f-001a7dda7115', '', '2025-05-22 02:57:22'),
('7ba737a9-36b8-11f0-bb6d-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f76e67-3405-11f0-ad5f-001a7dda7115', '7ab6e823-2f08-11f0-9d0b-001a7dda7115', 'bfb8761d-33f9-11f0-ad5f-001a7dda7115', '', '2025-05-22 02:57:22'),
('7ba762e0-36b8-11f0-bb6d-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f7af15-3405-11f0-ad5f-001a7dda7115', '7ab7a38a-2f08-11f0-9d0b-001a7dda7115', 'bfb8761d-33f9-11f0-ad5f-001a7dda7115', '', '2025-05-22 02:57:22'),
('7ba8d3b9-36b8-11f0-bb6d-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f7d61b-3405-11f0-ad5f-001a7dda7115', '7ab8631b-2f08-11f0-9d0b-001a7dda7115', 'bfb8761d-33f9-11f0-ad5f-001a7dda7115', '', '2025-05-22 02:57:22'),
('7ba91366-36b8-11f0-bb6d-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f80860-3405-11f0-ad5f-001a7dda7115', '7ab92454-2f08-11f0-9d0b-001a7dda7115', 'bfb8761d-33f9-11f0-ad5f-001a7dda7115', '', '2025-05-22 02:57:22'),
('7ba952fe-36b8-11f0-bb6d-7446a03a02a4', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f6d457-3405-11f0-ad5f-001a7dda7115', '7ab9ea4f-2f08-11f0-9d0b-001a7dda7115', 'bfb8761d-33f9-11f0-ad5f-001a7dda7115', '', '2025-05-22 02:57:22'),
('882c56be-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa35c8b-3244-11f0-8314-001a7dda7115', '7aaecfa8-2f08-11f0-9d0b-001a7dda7115', '6b7481ef-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:31:21'),
('882c7e76-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f5684a-3405-11f0-ad5f-001a7dda7115', '7ab17c61-2f08-11f0-9d0b-001a7dda7115', '6b7481ef-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:31:21'),
('882caf5e-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f5ff03-3405-11f0-ad5f-001a7dda7115', '7ab26421-2f08-11f0-9d0b-001a7dda7115', '6b7481ef-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:31:21'),
('882cd2af-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f62952-3405-11f0-ad5f-001a7dda7115', '7ab30d5f-2f08-11f0-9d0b-001a7dda7115', '6b7481ef-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:31:21'),
('882cf324-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f66203-3405-11f0-ad5f-001a7dda7115', '7ab3c8fc-2f08-11f0-9d0b-001a7dda7115', '6b7481ef-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:31:21'),
('882d1f30-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f69b24-3405-11f0-ad5f-001a7dda7115', '7ab48059-2f08-11f0-9d0b-001a7dda7115', '6b7481ef-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:31:21'),
('882d532c-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f6faea-3405-11f0-ad5f-001a7dda7115', '7ab534d5-2f08-11f0-9d0b-001a7dda7115', '6b7481ef-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:31:21'),
('882d6a74-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f7301d-3405-11f0-ad5f-001a7dda7115', '7ab5ebf8-2f08-11f0-9d0b-001a7dda7115', '6b7481ef-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:31:21'),
('882df9a1-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f76e67-3405-11f0-ad5f-001a7dda7115', '7ab6e823-2f08-11f0-9d0b-001a7dda7115', '6b7481ef-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:31:21'),
('882e2e81-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f7af15-3405-11f0-ad5f-001a7dda7115', '7ab7a38a-2f08-11f0-9d0b-001a7dda7115', '6b7481ef-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:31:21'),
('882e51ca-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f7d61b-3405-11f0-ad5f-001a7dda7115', '7ab8631b-2f08-11f0-9d0b-001a7dda7115', '6b7481ef-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:31:21'),
('882e7ee7-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f80860-3405-11f0-ad5f-001a7dda7115', '7ab92454-2f08-11f0-9d0b-001a7dda7115', '6b7481ef-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:31:21'),
('882ea00a-3405-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '02f6d457-3405-11f0-ad5f-001a7dda7115', '7ab9ea4f-2f08-11f0-9d0b-001a7dda7115', '6b7481ef-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 16:31:21'),
('88b1716d-33ef-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa35c8b-3244-11f0-8314-001a7dda7115', '7aaecfa8-2f08-11f0-9d0b-001a7dda7115', '31d4ea28-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 13:53:53'),
('88b1cc7d-33ef-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa4b155-3244-11f0-8314-001a7dda7115', '7ab17c61-2f08-11f0-9d0b-001a7dda7115', '31d4ea28-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 13:53:53'),
('88b21615-33ef-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa50701-3244-11f0-8314-001a7dda7115', '7ab26421-2f08-11f0-9d0b-001a7dda7115', '31d4ea28-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 13:53:53'),
('88b2badf-33ef-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa53190-3244-11f0-8314-001a7dda7115', '7ab30d5f-2f08-11f0-9d0b-001a7dda7115', '31d4ea28-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 13:53:53'),
('88b2f7aa-33ef-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa598d5-3244-11f0-8314-001a7dda7115', '7ab3c8fc-2f08-11f0-9d0b-001a7dda7115', '31d4ea28-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 13:53:53'),
('88b3289f-33ef-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa5c071-3244-11f0-8314-001a7dda7115', '7ab48059-2f08-11f0-9d0b-001a7dda7115', '31d4ea28-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 13:53:53'),
('88b35e11-33ef-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa5fbcf-3244-11f0-8314-001a7dda7115', '7ab534d5-2f08-11f0-9d0b-001a7dda7115', '31d4ea28-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 13:53:53'),
('88b3949d-33ef-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa625a2-3244-11f0-8314-001a7dda7115', '7ab5ebf8-2f08-11f0-9d0b-001a7dda7115', '31d4ea28-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 13:53:53'),
('88b3db3d-33ef-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa650f0-3244-11f0-8314-001a7dda7115', '7ab6e823-2f08-11f0-9d0b-001a7dda7115', '31d4ea28-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 13:53:53'),
('88b40147-33ef-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa690cf-3244-11f0-8314-001a7dda7115', '7ab7a38a-2f08-11f0-9d0b-001a7dda7115', '31d4ea28-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 13:53:53'),
('88b43a89-33ef-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa6cdfd-3244-11f0-8314-001a7dda7115', '7ab8631b-2f08-11f0-9d0b-001a7dda7115', '31d4ea28-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 13:53:53'),
('88b464c5-33ef-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa6f3c9-3244-11f0-8314-001a7dda7115', '7ab92454-2f08-11f0-9d0b-001a7dda7115', '31d4ea28-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 13:53:53'),
('88b4991e-33ef-11f0-ad5f-001a7dda7115', '1d6a3f00-2f09-11f0-9d0b-001a7dda7115', '3fa72547-3244-11f0-8314-001a7dda7115', '7ab9ea4f-2f08-11f0-9d0b-001a7dda7115', '31d4ea28-300f-11f0-b2a4-001a7dda7115', '', '2025-05-18 13:53:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_log`
--
ALTER TABLE `audit_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `election_id` (`election_id`,`student_id`,`position_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `position_id` (`position_id`),
  ADD KEY `partylist_id` (`partylist_id`);

--
-- Indexes for table `elections`
--
ALTER TABLE `elections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `partylist`
--
ALTER TABLE `partylist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `party_name` (`party_name`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `fk_partylist_election_id` (`election_id`);

--
-- Indexes for table `party_requests`
--
ALTER TABLE `party_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `party_id` (`party_id`),
  ADD KEY `requester_id` (`requester_id`),
  ADD KEY `requested_member_id` (`requested_member_id`),
  ADD KEY `fk_position_id` (`position_id`);

--
-- Indexes for table `positions`
--
ALTER TABLE `positions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `student_id` (`student_id`),
  ADD KEY `fk_partylist` (`partylist_id`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_vote` (`election_id`,`user_id`,`position_id`),
  ADD KEY `candidate_id` (`candidate_id`),
  ADD KEY `position_id` (`position_id`),
  ADD KEY `fk_votes_user_id` (`user_id`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_log`
--
ALTER TABLE `audit_log`
  ADD CONSTRAINT `audit_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `candidates`
--
ALTER TABLE `candidates`
  ADD CONSTRAINT `candidates_ibfk_1` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`),
  ADD CONSTRAINT `candidates_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `candidates_ibfk_3` FOREIGN KEY (`position_id`) REFERENCES `positions` (`id`),
  ADD CONSTRAINT `candidates_ibfk_4` FOREIGN KEY (`partylist_id`) REFERENCES `partylist` (`id`);

--
-- Constraints for table `elections`
--
ALTER TABLE `elections`
  ADD CONSTRAINT `elections_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `partylist`
--
ALTER TABLE `partylist`
  ADD CONSTRAINT `fk_partylist_election_id` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `partylist_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `party_requests`
--
ALTER TABLE `party_requests`
  ADD CONSTRAINT `fk_position_id` FOREIGN KEY (`position_id`) REFERENCES `positions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `party_requests_ibfk_1` FOREIGN KEY (`party_id`) REFERENCES `partylist` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `party_requests_ibfk_2` FOREIGN KEY (`requester_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `party_requests_ibfk_3` FOREIGN KEY (`requested_member_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_partylist` FOREIGN KEY (`partylist_id`) REFERENCES `partylist` (`id`);

--
-- Constraints for table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `fk_votes_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_ibfk_1` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_ibfk_2` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_ibfk_3` FOREIGN KEY (`position_id`) REFERENCES `positions` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
