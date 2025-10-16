-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 15, 2025 at 08:29 AM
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
-- Database: `hospital`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `patient_email` varchar(100) NOT NULL,
  `patient_phone` varchar(20) NOT NULL,
  `patient_dob` date NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `concerns` text DEFAULT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`id`, `patient_name`, `patient_email`, `patient_phone`, `patient_dob`, `doctor_id`, `appointment_date`, `appointment_time`, `concerns`, `status`, `created_at`) VALUES
(1, 'Anusha Goura', 'nikitha.upadhyayula@gmail.com', '09035066863', '2025-10-14', 2, '2025-10-20', '17:00:00', 'anixety attack', 'pending', '2025-10-15 04:53:25'),
(2, 'Ankita', 'ankita@gmail.com', '9035066876', '2025-09-28', 1, '2025-10-15', '17:00:00', 'anxitey attack', 'pending', '2025-10-15 05:02:39'),
(3, 'Ankita', 'ankita@gmail.com', '9035066876', '2025-09-28', 1, '2025-10-15', '17:00:00', 'anxitey attack', 'confirmed', '2025-10-15 05:08:57');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `patient_email` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `patient_dob` date NOT NULL,
  `department` varchar(50) DEFAULT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `appointment_date` date DEFAULT NULL,
  `appointment_time` time DEFAULT NULL,
  `concerns` text DEFAULT NULL,
  `time_slot` varchar(50) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` enum('pending','confirmed','cancelled','completed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_name`, `patient_email`, `email`, `phone`, `patient_dob`, `department`, `doctor_id`, `appointment_date`, `appointment_time`, `concerns`, `time_slot`, `message`, `status`, `created_at`) VALUES
(1, 'Anusha Goura', 'anu@gmail.com', NULL, NULL, '1995-10-15', NULL, 3, '2025-10-15', '12:00:00', '', NULL, NULL, 'pending', '2025-10-15 05:44:39'),
(2, 'Anusha Goura', 'anusha.u@gmail.com', NULL, '09035066863', '1995-10-15', NULL, 3, '2025-10-22', '17:00:00', '', NULL, NULL, 'pending', '2025-10-15 06:03:13'),
(3, 'Ambika', 'ambika@gmail.com', NULL, '99035066789', '1995-10-15', NULL, 15, '2025-10-15', '17:00:00', '', NULL, NULL, 'pending', '2025-10-15 06:14:39'),
(4, 'Anusha Goura', 'anusha.u@gmail.com', NULL, '09035066863', '1995-10-15', NULL, 3, '2025-10-15', '14:00:00', '', NULL, NULL, 'pending', '2025-10-15 06:24:09');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `department` varchar(50) DEFAULT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `available_days` varchar(50) DEFAULT NULL,
  `time_slots` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `qualification` varchar(200) DEFAULT NULL,
  `experience` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `name`, `department`, `specialization`, `email`, `phone`, `available_days`, `time_slots`, `status`, `created_at`, `qualification`, `experience`) VALUES
(1, 'Dr. Rajesh Kumar', 'Orthopaedics', 'Joint Replacement Specialist', 'dr.rajesh@hms.com', '+91-9876543210', '1,2,3,4,5', NULL, 'active', '2025-10-14 12:36:18', NULL, NULL),
(2, 'Dr. Priya Sharma', 'Oral Maxillofacial Surgery', 'Oral Surgery Expert', 'dr.priya@hms.com', '+91-9876543211', '2,3,4,5,6', NULL, 'active', '2025-10-14 12:36:18', NULL, NULL),
(3, 'Dr. Amit Verma', 'Neurosurgery', 'Brain & Spine Specialist', 'dr.amit@hms.com', '+91-9876543212', '1,3,5,6', NULL, 'active', '2025-10-14 12:36:18', NULL, NULL),
(4, 'Dr. Sunita Patel', 'Plastic Surgery', 'Reconstructive Surgery', 'dr.sunita@hms.com', '+91-9876543213', '2,4,6,7', NULL, 'active', '2025-10-14 12:36:18', NULL, NULL),
(5, 'Dr. Rohan Mehta', 'Physiotherapy', 'Sports Injury Specialist', 'dr.rohan@hms.com', '+91-9876543214', '1,2,3,4,5,6', NULL, 'active', '2025-10-14 12:36:18', NULL, NULL),
(6, 'Dr. Anjali Singh', 'General Medicine', 'Internal Medicine', 'dr.anjali@hms.com', '+91-9876543215', '1,2,3,4,5', NULL, 'active', '2025-10-14 12:36:18', NULL, NULL),
(7, 'Dr. Rohan Mehta', 'physiotherapy', 'Sports Injury Specialist', NULL, NULL, '1,2,3,4,5,6', NULL, 'active', '2025-10-14 13:35:36', 'MPT, PhD in Sports Medicine', '8 years'),
(8, 'Dr. Priya Sharma', 'physiotherapy', 'Orthopedic Rehabilitation', NULL, NULL, '1,2,3,4,5', NULL, 'active', '2025-10-14 13:35:36', 'MPT, Certified Orthopedic Specialist', '6 years'),
(9, 'Dr. Ankit Verma', 'physiotherapy', 'Neurological Rehabilitation', NULL, NULL, '2,3,4,5,6', NULL, 'active', '2025-10-14 13:35:36', 'MPT, NDT Certified', '7 years'),
(10, 'Dr. Sneha Patel', 'physiotherapy', 'Pediatric Physiotherapy', NULL, NULL, '1,3,5,6', NULL, 'active', '2025-10-14 13:35:36', 'MPT, Pediatric Specialist', '5 years'),
(11, 'Dr. Rohan Mehta', 'physiotherapy', 'Sports Injury Specialist - 8 years experience', NULL, NULL, NULL, NULL, 'active', '2025-10-14 13:36:06', NULL, NULL),
(12, 'Dr. Priya Sharma', 'physiotherapy', 'Orthopedic Rehabilitation - 6 years experience', NULL, NULL, NULL, NULL, 'active', '2025-10-14 13:36:06', NULL, NULL),
(13, 'Dr. Ankit Verma', 'physiotherapy', 'Neurological Rehabilitation - 7 years experience', NULL, NULL, NULL, NULL, 'active', '2025-10-14 13:36:06', NULL, NULL),
(14, 'Dr. Sneha Patel', 'physiotherapy', 'Pediatric Physiotherapy - 5 years experience', NULL, NULL, NULL, NULL, 'active', '2025-10-14 13:36:06', NULL, NULL),
(15, 'Dr. Amit Verma', NULL, 'Brain & Spine Specialist', NULL, NULL, NULL, NULL, 'active', '2025-10-15 05:39:57', 'MBBS, MD - Neurology', '12 years'),
(16, 'Dr. Anjali Singh', NULL, 'Internal Medicine', NULL, NULL, NULL, NULL, 'active', '2025-10-15 05:39:57', 'MBBS, MD - Medicine', '8 years'),
(17, 'Dr. Ankit Verma', NULL, 'Neurological Rehabilitation', NULL, NULL, NULL, NULL, 'active', '2025-10-15 05:39:57', 'MPT, NDT Certified', '7 years');

-- --------------------------------------------------------

--
-- Table structure for table `psychiatrists`
--

CREATE TABLE `psychiatrists` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `specialization` varchar(100) NOT NULL,
  `license_number` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `experience_years` int(11) DEFAULT NULL,
  `qualification` text DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `availability_days` set('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') DEFAULT NULL,
  `consultation_fee` decimal(10,2) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `rating` decimal(3,2) DEFAULT 0.00,
  `total_ratings` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `psychiatrists`
--

INSERT INTO `psychiatrists` (`id`, `name`, `specialization`, `license_number`, `email`, `phone`, `experience_years`, `qualification`, `bio`, `availability_days`, `consultation_fee`, `is_active`, `rating`, `total_ratings`, `created_at`, `updated_at`) VALUES
(1, 'Dr. Anjali Sharma', 'Depression & Anxiety Specialist', 'PSY-LIC-001', 'anjali.sharma@clinic.com', '+1-555-0101', 12, 'MD Psychiatry, Board Certified', 'Specialized in treating depression and anxiety disorders with 12 years of experience. Uses evidence-based therapies including CBT and mindfulness techniques.', 'Monday,Wednesday,Friday', 150.00, 1, 4.80, 124, '2025-10-15 04:37:58', '2025-10-15 04:37:58'),
(2, 'Dr. Rajesh Kumar', 'Child & Adolescent Psychiatry', 'PSY-LIC-002', 'rajesh.kumar@clinic.com', '+1-555-0102', 15, 'MD Psychiatry, Child Specialist', 'Expert in child and adolescent mental health with 15 years of dedicated practice. Specializes in ADHD, autism spectrum, and adolescent depression.', 'Tuesday,Thursday,Saturday', 175.00, 1, 4.90, 98, '2025-10-15 04:37:58', '2025-10-15 04:37:58'),
(3, 'Dr. Priya Verma', 'Addiction Psychiatry', 'PSY-LIC-003', 'priya.verma@clinic.com', '+1-555-0103', 10, 'MD Psychiatry, Addiction Medicine', 'Specialized in addiction treatment and substance abuse disorders. Provides comprehensive care including medication-assisted treatment and therapy.', 'Monday,Tuesday,Wednesday,Thursday,Friday', 160.00, 1, 4.70, 87, '2025-10-15 04:37:58', '2025-10-15 04:37:58'),
(4, 'Dr. Amit Patel', 'Geriatric Psychiatry', 'PSY-LIC-004', 'amit.patel@clinic.com', '+1-555-0104', 18, 'MD Psychiatry, Geriatric Specialist', 'Expert in mental health care for elderly patients. Specializes in dementia, late-life depression, and cognitive disorders.', 'Wednesday,Friday', 170.00, 0, 4.90, 156, '2025-10-15 04:37:58', '2025-10-15 04:37:58');

-- --------------------------------------------------------

--
-- Table structure for table `time_slots`
--

CREATE TABLE `time_slots` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `day_of_week` int(11) DEFAULT NULL,
  `time_slot` varchar(50) DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `time_slots`
--

INSERT INTO `time_slots` (`id`, `doctor_id`, `day_of_week`, `time_slot`, `is_available`) VALUES
(1, 1, 1, '09:00-10:00', 1),
(2, 1, 1, '10:00-11:00', 1),
(3, 1, 1, '11:00-12:00', 1),
(4, 1, 1, '14:00-15:00', 1),
(5, 1, 1, '15:00-16:00', 1),
(6, 1, 2, '09:00-10:00', 1),
(7, 1, 2, '10:00-11:00', 1),
(8, 1, 2, '11:00-12:00', 1),
(9, 1, 2, '14:00-15:00', 1),
(10, 1, 2, '15:00-16:00', 1),
(11, 2, 2, '10:00-11:00', 1),
(12, 2, 2, '11:00-12:00', 1),
(13, 2, 2, '15:00-16:00', 1),
(14, 2, 2, '16:00-17:00', 1),
(15, 3, 1, '09:00-10:00', 1),
(16, 3, 1, '11:00-12:00', 1),
(17, 3, 1, '14:00-15:00', 1),
(18, 3, 3, '09:00-10:00', 1),
(19, 3, 3, '11:00-12:00', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `psychiatrists`
--
ALTER TABLE `psychiatrists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `license_number` (`license_number`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `time_slots`
--
ALTER TABLE `time_slots`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `psychiatrists`
--
ALTER TABLE `psychiatrists`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `time_slots`
--
ALTER TABLE `time_slots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointment`
--
ALTER TABLE `appointment`
  ADD CONSTRAINT `appointment_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `psychiatrists` (`id`);

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`);

--
-- Constraints for table `time_slots`
--
ALTER TABLE `time_slots`
  ADD CONSTRAINT `time_slots_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
