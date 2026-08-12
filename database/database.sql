SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Create and use the database
CREATE DATABASE IF NOT EXISTS `clinic_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `clinic_db`;

-- Drop existing tables to ensure a clean setup
DROP TABLE IF EXISTS `prescriptions`, `appointments`, `patients`, `staff`, `roles`, `medicines`, `diseases`, `symptoms`, `tests`;

-- Table structure for table `roles`
CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `role_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `roles`
INSERT INTO `roles` (`id`, `role_name`) VALUES(1, 'Administrator'),(2, 'Doctor'),(3, 'Receptionist');

-- Table structure for table `staff`
CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `staff` with PLAIN TEXT passwords
INSERT INTO `staff` (`id`, `name`, `username`, `password`, `phone`, `address`, `role_id`) VALUES
(1, 'Admin User', 'admin', 'admin', '1234567890', '123 Admin Street', 1),
(2, 'Dr. Priya', 'priya', 'priya123', '0987654321', '456 Doctor Lane', 2),
(3, 'Dr. Diksha', 'diksha', 'diksha123', '1122334455', '789 Cure Avenue', 2);

-- Table structure for table `patients`
CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `guardian` varchar(100) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_token_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `patients` with PLAIN TEXT passwords
INSERT INTO `patients` (`id`, `name`, `email`, `password`, `guardian`, `gender`, `age`, `phone`) VALUES
(1, 'Neha Kadam', 'neha.kadam@email.com', 'neha123', 'Kiran Kadam', 'Female', 34, '0300-1234567'),
(2, 'Tanuj Kadam', 'tanuj.kadam@email.com', 'tanuj123', 'Priyanka Patil', 'Male', 28, '0321-7654321'),
(3, 'Sneha Bate', 'sneha.bate@email.com', 'sneha123', 'Anita Bate', 'Female', 45, '0333-1122334');

-- Table structure for table `appointments`
CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appointment_date` datetime NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `appointments` (all set to 'Pending' for a clean start)
INSERT INTO `appointments` (`id`, `patient_id`, `doctor_id`, `appointment_date`, `status`) VALUES
(1, 1, 2, '2025-09-28 10:00:00', 'Pending'),
(2, 2, 3, '2025-09-28 11:00:00', 'Pending'),
(3, 3, 2, '2025-09-29 09:30:00', 'Pending');

-- Table structure for table `prescriptions`
CREATE TABLE `prescriptions` (
  `id` int(11) NOT NULL,
  `appointment_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `checkup_details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `medicines` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `remarks` text DEFAULT NULL,
  `fees` decimal(10,2) DEFAULT 0.00,
  `discount` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Other tables
CREATE TABLE `medicines` ( `id` int(11) NOT NULL, `medicine_name` varchar(255) NOT NULL, `company` varchar(255) DEFAULT NULL, `type` varchar(50) DEFAULT NULL ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
INSERT INTO `medicines` (`id`, `medicine_name`, `company`, `type`) VALUES (1, 'Panadol', 'GSK', 'Internal'), (2, 'Disprin', 'Reckitt Benckiser', 'Internal'), (3, 'Brufen', 'Abbott', 'Internal'), (4, 'Polymax', 'Polyfine', 'External');

CREATE TABLE `diseases` ( `id` int(11) NOT NULL, `disease_name` varchar(255) NOT NULL ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
INSERT INTO `diseases` (`id`, `disease_name`) VALUES (1, 'Common Cold'), (2, 'Influenza (Flu)'), (3, 'Typhoid Fever');

CREATE TABLE `symptoms` ( `id` int(11) NOT NULL, `symptom_name` varchar(255) NOT NULL ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
INSERT INTO `symptoms` (`id`, `symptom_name`) VALUES (1, 'Fever'), (2, 'Cough'), (3, 'Headache');

CREATE TABLE `tests` ( `id` int(11) NOT NULL, `test_name` varchar(255) NOT NULL ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
INSERT INTO `tests` (`id`, `test_name`) VALUES (1, 'Complete Blood Count (CBC)'), (2, 'Blood Sugar Test'), (3, 'X-Ray');

-- Add Indexes
ALTER TABLE `roles` ADD PRIMARY KEY (`id`);
ALTER TABLE `staff` ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `username` (`username`), ADD KEY `role_id` (`role_id`);
ALTER TABLE `patients` ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `email` (`email`);
ALTER TABLE `appointments` ADD PRIMARY KEY (`id`), ADD KEY `patient_id` (`patient_id`), ADD KEY `doctor_id` (`doctor_id`);
ALTER TABLE `prescriptions` ADD PRIMARY KEY (`id`), ADD KEY `appointment_id` (`appointment_id`), ADD KEY `patient_id` (`patient_id`);
ALTER TABLE `medicines` ADD PRIMARY KEY (`id`);
ALTER TABLE `diseases` ADD PRIMARY KEY (`id`);
ALTER TABLE `symptoms` ADD PRIMARY KEY (`id`);
ALTER TABLE `tests` ADD PRIMARY KEY (`id`);

-- Add AUTO_INCREMENT
ALTER TABLE `roles` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
ALTER TABLE `staff` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
ALTER TABLE `patients` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
ALTER TABLE `appointments` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
ALTER TABLE `prescriptions` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
ALTER TABLE `medicines` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
ALTER TABLE `diseases` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
ALTER TABLE `symptoms` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
ALTER TABLE `tests` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

-- Add Constraints
ALTER TABLE `staff` ADD CONSTRAINT `staff_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
ALTER TABLE `appointments` ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE, ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `staff` (`id`);
ALTER TABLE `prescriptions` ADD CONSTRAINT `prescriptions_ibfk_1` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE, ADD CONSTRAINT `prescriptions_ibfk_2` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;
COMMIT;