-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2026 at 03:56 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `healthcare_plus`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `appointment_date` date NOT NULL,
  `reason` varchar(1000) NOT NULL,
  `status` varchar(30) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `doctor` varchar(100) DEFAULT NULL,
  `appointment_time` varchar(30) DEFAULT NULL,
  `additional_message` text DEFAULT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `service` varchar(100) NOT NULL DEFAULT 'General Checkup'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `appointment_date`, `reason`, `status`, `created_at`, `full_name`, `email`, `phone`, `gender`, `department`, `doctor`, `appointment_time`, `additional_message`, `patient_id`, `service`) VALUES
(3, 11, '2026-12-02', 'metanally unstabale', 'Pending', '2026-11-30 02:42:44', 'krisha', 'krisha77@gmail.com', '5687414565', NULL, 'General Medicine', 'Dr. Neha Shah', '10:00 AM', NULL, NULL, 'General Checkup'),
(4, 12, '2026-12-02', 'health ckeck up', 'Pending', '2026-11-30 03:30:49', 'nisha parmar', 'sdfgs@gmai.com', '5646987216', NULL, 'General Medicine', 'Dr. Neha Shah', '12:00 PM', NULL, NULL, 'General Checkup'),
(5, 3, '2026-12-12', 'health check up', 'Pending', '2026-12-06 06:53:54', 'nisha parmar', 'nisha@gmail.com', '9852364125', 'Female', 'General Medicine', 'Dr. Neha Shah', '02:00 PM', NULL, NULL, 'General Checkup'),
(6, 13, '2026-12-12', 'check up routin', 'Pending', '2026-12-07 02:15:18', 'Dhruviba Gohil', 'gohildhruviba79@gmail.com', '9016339391', 'Female', 'General Medicine', 'Dr. Neha Shah', '11:00 AM', NULL, NULL, 'General Checkup');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `age` int(11) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `blood_group` varchar(10) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'dhruvibba', 'superadmin@rikhavaccess.com', '$2y$10$cJnbvkxJzhVLtdLQugbnqueuy/fKtBxEC2F5eeXj/VsRaKGWatf42', '2026-11-24 04:04:02'),
(2, 'dhruviba', 'gohil@gmail.com', '$2y$10$mFjeJtBSvGe.KCx8pZzLEuWDjD6MBPkmN9ECboSh/nqa3ZHG1/T.6', '2026-11-25 01:59:43'),
(3, 'dhruvibba', 'gohil10@gmail.com', '$2y$10$ObM.9yNR7sCuN3mnXJBBQOWS4/noSV8v4gD.W1i869O8hgd3gFrO6', '2026-11-25 02:04:25'),
(4, 'krisha', 'krisha50@gmail.com', '$2y$10$EJ62A8uWOvf8/H6Y5Wmofe7cK82L5eLK0LFow6ZAHWRpgsI7b8EuO', '2026-11-26 02:18:31'),
(5, 'krisha', 'krisha@gmail.com', '$2y$10$NmYXNmOsNoY5u8y4ebegUOkhvPK7TSF1pHyv8XXnIRmq3bJ8kTxrm', '2026-11-26 02:19:55'),
(6, 'krisha', 'cebaxa2458@archifun.com', '$2y$10$utwlgO3LdMhB.6urfIVdzeLmT8yq.gTqbLj7JDMB2qr2xKzeSCGfa', '2026-11-27 02:19:37'),
(7, 'krisha', 'krisha79@gmail.come', '$2y$10$8MhtmEwX2vSZk3V12yIpZOjmK4IgDajeIG60/V5ktANLrQ62tpq.u', '2026-11-27 03:21:03'),
(8, 'mahima', 'mahima10@gmail.com', '$2y$10$VhqBCZHKNAU8lMUyAIa4vuUL8i11IXPXdicf8MziRRB82xxQnCo2a', '2026-11-27 04:12:07'),
(9, 'dhruviba', 'gohil40@gmail.com', '$2y$10$Grzrxt6dtazbyRl4AqJLBObv59NFwLhjF7qdblvw.32voVq9GUCcK', '2026-11-30 02:24:54'),
(10, 'krisha', 'krisha777@gmail.com', '$2y$10$aRU7ZY4X3zph4giCCVKUFuGAsXHXKCx.i5K5jEHH6zxW/PSFtIzwO', '2026-11-30 02:28:42'),
(11, 'krisha', 'krisha77@gmail.com', '$2y$10$0JqDWYapaFSKowalDNpVh.3PqMNY4GTEQL90l9FzZnj4PwAXfoptO', '2026-11-30 02:37:35'),
(12, 'nisha parmar', 'sdfgs@gmai.com', '$2y$10$3kJBDKwOPywxKdY.UYfNxOsydOkiY7G2iTRBTvPAMSOYrlgBSE.LS', '2026-11-30 03:22:34'),
(13, 'gohil dhruviba', 'dhruvibaa40@gmail.com', '$2y$10$Bj.jBBtBiG3P6EwvQqu2I.IzcM2kz7Mv76wXwS2BI8LNKJg/XB2U2', '2026-12-07 02:14:17'),
(14, 'gohil dhruviba', 'gohildhruvi@gmail.com', '$2y$10$u6G6Zl.JCoU1TEu0zmw1eu0nzcWTIiD8o6MV/A2EJwVdS.HPfe/Q.', '2026-12-07 03:43:33'),
(15, 'Dhruviba Gohil', 'dhruviba202@gmail.com', '$2y$10$fiiaMfv/1w3OnpBBJMBvWeANhf9PA2Mc0TM8iaT752a6PFIMJzoY6', '2026-12-08 02:10:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
