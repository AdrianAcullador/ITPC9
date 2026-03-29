-- phpMyAdmin SQL Dump
-- Database: `customer_db`

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------

--
-- Table structure for table `customer_groups` (Account Types)
--

DROP TABLE IF EXISTS `customer_groups`;
CREATE TABLE IF NOT EXISTS `customer_groups` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `customer_groups`
--

INSERT INTO `customer_groups` (`id`, `name`) VALUES
(1, 'Enterprise'),
(2, 'Mid-Market'),
(3, 'Small Business (SMB)'),
(4, 'Startup'),
(5, 'Partner / Reseller'),
(6, 'Government'),
(7, 'Non-Profit'),
(8, 'Education'),
(9, 'Freelance / Individual'),
(10, 'Other');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
CREATE TABLE IF NOT EXISTS `customers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `group_id` int DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `company_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `status` enum('Lead','Contacted','Qualified','Proposal','Won','Lost') NOT NULL DEFAULT 'Lead',
  `deal_value` decimal(10,2) DEFAULT '0.00',
  `last_contacted` date DEFAULT NULL,
  `date_added` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `notes` text,
  PRIMARY KEY (`id`),
  KEY `group_id` (`group_id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `group_id`, `name`, `company_name`, `phone`, `email`, `status`, `deal_value`, `last_contacted`, `notes`) VALUES
(13, 1, 'Enzi Luke Torrento', 'IQor', '09748379934', 'enziluke@gmail.com', 'Won', 15000.00, '2026-03-20', 'Signed multi-year contract.'),
(14, 1, 'Emily Davis', 'Retail Giants', '555-0104', 'emily@retailgiants.com', 'Proposal', 8500.00, '2026-03-25', 'Awaiting signature on Q3 proposal.'),
(15, 3, 'Lawrence', 'SM City', '09321435341', 'frankocean@gmail.com', 'Lead', 1200.00, '2026-03-28', 'Requested bulk pricing.'),
(16, 4, 'kano', 'networking', '09343156345', 'kristianfrenz@gmail.com', 'Contacted', 3000.00, '2026-03-29', 'Scheduled call for next week.'),
(17, 6, 'keirt william', 'DTI', '09465981946', 'williankeirt@gmail.com', 'Lost', 5000.00, '2026-02-15', 'Went with a competitor.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin123'),
(2, 'manager', 'manager123'),
(3, 'paolo', 'paolo123'),
(4, 'enzi', 'enzi123'),
(5, 'lawrence', 'lawrence123'),
(6, 'keirtwillian', 'william123'),
(7, 'charles', 'charles123'),
(8, 'johnwerwin', 'johnerwin123'),
(9, 'justin', 'justin123'),
(10, 'kent', 'kentpass');
COMMIT;