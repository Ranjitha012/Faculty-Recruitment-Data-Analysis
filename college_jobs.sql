-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 03, 2025 at 09:31 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `college_jobs`
--

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `applicant_name` varchar(100) NOT NULL,
  `applicant_email` varchar(100) NOT NULL,
  `qualification` enum('SSLC','10+2','Diploma','Engineering Degree','M.E','MCA','MBA','M.Com','PhD','Others') NOT NULL,
  `experience` enum('Fresher','0-1 Year','1-2 Years','2-3 Years','3-4 Years','4-5 Years','5+ Years') NOT NULL,
  `mobile_number` varchar(15) NOT NULL,
  `resume` varchar(255) DEFAULT NULL,
  `status` enum('pending','accepted','rejected') DEFAULT 'pending',
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reviewed_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `job_id`, `applicant_name`, `applicant_email`, `qualification`, `experience`, `mobile_number`, `resume`, `status`, `applied_at`, `reviewed_by`) VALUES
(1, 2, 'Appu Reddy', 'appureddy68@gmail.com', 'Diploma', 'Fresher', '07483616268', 'uploads/resumes/1743439958_EAadhaar_0012120182342820240616124259_24032025122929.pdf', 'pending', '2025-03-31 16:52:38', NULL),
(2, 2, 'Appu Reddy', 'appureddy68@gmail.com', 'Diploma', 'Fresher', '07483616268', 'uploads/resumes/1743440194_EAadhaar_0012120182342820240616124259_24032025122929.pdf', 'pending', '2025-03-31 16:56:34', NULL),
(3, 2, 'Appu Reddy', 'appureddy68@gmail.com', 'Diploma', 'Fresher', '07483616268', 'uploads/resumes/1743441139_EAadhaar_0012120182342820240616124259_24032025122929.pdf', 'pending', '2025-03-31 17:12:19', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `branch` varchar(100) NOT NULL,
  `posted_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `qualification` text NOT NULL,
  `last_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `title`, `description`, `branch`, `posted_by`, `created_at`, `qualification`, `last_date`) VALUES
(2, 'teacher', 'teacher for computer network subject', 'CSE', 3, '2025-03-30 17:38:41', 'Engineering Degree, M.E', '2025-03-31');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff','principal') NOT NULL,
  `branch` varchar(100) DEFAULT NULL,
  `dob` date NOT NULL DEFAULT '2000-01-01'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `branch`, `dob`) VALUES
(3, 'Admin User', 'admin@college.com', '$2y$10$NXIBM4m9S3RfX0Z9CUnbWO0AzKPx7wSVtN5kEvOCL.bhLWUZ4A2Fm', 'admin', NULL, '2000-01-01'),
(4, 'sudarshan', 'appureddy68@gmail.com', '$2y$10$jyZVgVdjKG3t1xbO59tFT.Bc91ss/16jljrcFeLJaa3EJeKlCy7AK', 'staff', 'CSE', '2003-01-07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `job_id` (`job_id`),
  ADD KEY `reviewed_by` (`reviewed_by`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `posted_by` (`posted_by`);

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
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`),
  ADD CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `jobs`
--
ALTER TABLE `jobs`
  ADD CONSTRAINT `jobs_ibfk_1` FOREIGN KEY (`posted_by`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
