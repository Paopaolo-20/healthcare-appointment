-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 28, 2025 at 07:08 AM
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
-- Database: `healthcare_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `service_id` int(11) DEFAULT NULL,
  `appointment_date` date NOT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `result` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_id`, `service_id`, `appointment_date`, `status`, `result`, `created_at`) VALUES
(1, 1, NULL, '2026-03-04', 'Accepted', NULL, '2025-10-16 11:48:41'),
(2, 2, NULL, '2026-04-03', 'Accepted', NULL, '2025-10-16 12:03:56'),
(3, 1, 21, '2026-02-12', 'Accepted', NULL, '2025-10-20 12:48:47'),
(4, 3, 9, '2026-03-12', 'Accepted', NULL, '2025-10-20 13:01:41'),
(5, 2, 19, '3323-02-12', 'Declined', NULL, '2025-10-22 05:49:22'),
(6, 5, 22, '2026-02-11', 'Accepted', NULL, '2025-10-27 05:23:54'),
(7, 6, 9, '2122-02-21', 'Accepted', NULL, '2025-10-27 05:57:40'),
(8, 1, 8, '0000-00-00', 'Pending', NULL, '2025-10-27 23:08:01');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `service_name` varchar(255) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `username`, `full_name`, `age`, `service_name`, `phone`, `email`, `address`, `created_at`) VALUES
(1, 'paolo', 'John Paolo', 20, NULL, '09928091984', 'johnpaololuna.05@gmail.com', 'Lumangbayan', '2025-10-16 11:48:18'),
(2, 'jet', 'Jethro Plata', 64, NULL, '099982327348', 'jet@gmail.com', 'Santa Cruz', '2025-10-16 12:03:37'),
(3, 'nganga', 'totot bato', 12, NULL, '0923484123431', 'nganga@gmail.com', 'lupa', '2025-10-20 13:01:19'),
(4, 'ako', 'Ako Lang to', 68, NULL, '0924312414454', 'ako@gmail.com', 'lugar', '2025-10-20 13:16:46'),
(5, 'sarabia', 'KEN SARABIA', 29, NULL, '09437543849324', 'ken@gmail.com', 'NAGIBA', '2025-10-27 05:23:27'),
(6, 'sir', 'Robin Almarez', 35, NULL, '0928173374326', 'robin@gmail.com', 'MALAD', '2025-10-27 05:56:55'),
(7, 'Tricia', 'Paticia Luna', 18, NULL, '09928091984', 'pat@gmail.com', 'lumangbayan', '2025-10-27 23:03:05'),
(8, 'kilkil', 'POGII', 12, NULL, '0992713742', 'pogi@gmail.com', 'lumangbayan', '2025-10-27 23:12:56'),
(9, 'asas', 'asdasdasd', 12, NULL, '213242342', 'asd@gmail.com', 'asdsad', '2025-10-27 23:15:33'),
(10, 'asds', 'hiaisdlas', 12, NULL, '0938746263423', 'gh@gmail.com', '1212', '2025-10-27 23:17:57'),
(11, 'sss', 'ssss', 12, NULL, '09977544342', 'sss@gmail.com', '12', '2025-10-27 23:21:48');

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`id`, `username`, `password_hash`) VALUES
(1, 'admin', 'f865b53623b121fd34ee5426c792e5c33af8c227');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `service_name` varchar(150) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `service_name`, `amount`, `description`, `created_at`) VALUES
(1, 'General Check-up', 300.00, 'Basic health check-up for common concerns', '2025-10-20 12:38:01'),
(2, 'Vaccination', 500.00, 'Immunization services for various diseases', '2025-10-20 12:38:01'),
(3, 'Follow-up Consultation', 250.00, 'Follow-up visit after initial consultation', '2025-10-20 12:38:01'),
(4, 'Blood Test', 450.00, 'Routine laboratory blood analysis', '2025-10-20 12:38:01'),
(5, 'Urine Test', 300.00, 'Urinalysis for diagnostic purposes', '2025-10-20 12:38:01'),
(6, 'X-Ray', 800.00, 'Radiographic examination', '2025-10-20 12:38:01'),
(7, 'Ultrasound', 1200.00, 'Ultrasound diagnostic imaging', '2025-10-20 12:38:01'),
(8, 'Blood Pressure Check', 150.00, 'BP monitoring and evaluation', '2025-10-20 12:38:01'),
(9, 'Dental Check-up', 400.00, 'Routine dental examination', '2025-10-20 12:38:01'),
(10, 'Eye Check-up', 350.00, 'Vision and eye health assessment', '2025-10-20 12:38:01'),
(11, 'Prenatal Check-up', 700.00, 'Regular pregnancy check-up', '2025-10-20 12:38:01'),
(12, 'ECG (Electrocardiogram)', 1000.00, 'Heart electrical activity test', '2025-10-20 12:38:01'),
(13, 'Flu Vaccine', 600.00, 'Influenza vaccination', '2025-10-20 12:38:01'),
(14, 'Covid-19 Test', 1500.00, 'RT-PCR or antigen test for COVID-19', '2025-10-20 12:38:01'),
(15, 'Physical Therapy', 800.00, 'Therapy sessions for rehabilitation', '2025-10-20 12:38:01'),
(16, 'Wound Dressing', 250.00, 'Basic wound care and dressing', '2025-10-20 12:38:01'),
(17, 'Nutrition Counseling', 500.00, 'Consultation with a nutrition specialist', '2025-10-20 12:38:01'),
(18, 'Pediatric Consultation', 600.00, 'Child health consultation', '2025-10-20 12:38:01'),
(19, 'OB-Gyne Consultation', 1000.00, 'Consultation with an OB-Gyne specialist', '2025-10-20 12:38:01'),
(20, 'Senior Wellness Check', 800.00, 'Routine check-up for elderly patients', '2025-10-20 12:38:01'),
(21, 'sakit sa beklog', 2000.00, 'Custom service added by patient', '2025-10-20 12:48:47'),
(22, 'sakit sa beklog', 12345.00, 'Custom service added by patient', '2025-10-27 05:23:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_patient` (`patient_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_patient` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
