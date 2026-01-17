-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 31, 2025 at 12:00 PM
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
-- Database: `care_group`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `reason` text DEFAULT NULL,
  `status` enum('scheduled','completed','cancelled','no_show') DEFAULT 'scheduled',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_id`, `doctor_id`, `appointment_date`, `appointment_time`, `reason`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(39, 9, 39, '2025-10-30', '10:00:00', '', 'completed', NULL, '2025-10-24 11:30:21', '2025-10-24 19:39:58'),
(40, 9, 39, '2025-11-25', '09:30:00', '', 'completed', NULL, '2025-10-24 11:33:58', '2025-10-24 19:39:52'),
(41, 10, 40, '2025-10-31', '10:00:00', 'vcghcghcghcghchgc', 'completed', NULL, '2025-10-30 10:24:05', '2025-10-30 10:24:20');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` int(11) NOT NULL,
  `city_name` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `country` varchar(100) NOT NULL,
  `zip_code` varchar(20) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `city_name`, `state`, `country`, `zip_code`, `status`, `created_at`, `updated_at`, `created_by`) VALUES
(19, 'Karachi', 'Sindh', 'Pakistan', '75950', 'active', '2025-10-16 16:12:07', '2025-10-30 10:30:08', 1),
(20, 'Lahore', 'Punjab', 'Pakistan', '96365', 'active', '2025-10-30 10:28:48', '2025-10-30 10:28:48', NULL),
(21, 'Islamabad', ' Capital City / Federal Territory', 'Pakistan', '96385', 'active', '2025-10-30 10:29:48', '2025-10-30 10:30:18', NULL),
(22, 'Faisalabad', 'Punjab', 'Pakistan', '96495', 'active', '2025-10-30 10:32:52', '2025-10-30 10:32:52', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `specialization_id` int(11) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `experience_years` int(11) DEFAULT NULL,
  `status` enum('active','inactive','on_leave') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `passwords` varchar(50) NOT NULL,
  `username` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `first_name`, `last_name`, `specialization_id`, `email`, `phone`, `address`, `city_id`, `profile_image`, `bio`, `experience_years`, `status`, `created_at`, `updated_at`, `passwords`, `username`) VALUES
(39, 'Muhammad', 'muhammad ubaid', 2, 'presntubaid1@black.com', '87615636641', 'asa', 19, NULL, 'sas', 10, 'active', '2025-10-22 18:37:56', '2025-10-24 19:40:16', '$2y$10$MnRpHl7uOoocLldyIsJVyujEYxCHPE8mocbcnQ5dNJy', 'ubaidkhan'),
(40, 'saira jabeen', 'jabeen', 4, 'saira@gmail.com', '587436431', 'care group site', 19, NULL, 'Dr. Saira Jabeen is a top Dermatologist with 10 years of experience. You can book an in-person appointment and with Dr. Saira Jabeen ', 10, 'active', '2025-10-24 11:47:12', '2025-10-30 10:55:31', '$2y$10$TVLmfaaIgLogp8m20XLWUeHza7PvMlYPItVLDu3sZvB', 'saira jabeen'),
(41, 'Prof. Sadiqa ', 'Jafery', 6, 'Sadiqajafery@gmail.com', '03602598774', 'Karachi', 19, NULL, 'Gynecologist, Obstetrician\r\nMBBS, FCPS (Gynecology & Obstetrics)', 8, 'active', '2025-10-30 10:41:32', '2025-10-30 10:41:32', '$2y$10$ilUlz4C4YDj8w10StDKD5ONu.EakHJi6Tm5x1unxYOE', 'Sadiqa'),
(42, ' Zubair', ' Mirza', 5, 'Zubairmirza@gmail.com', '03114724981', 'Private', 19, NULL, 'Orthopedic Surgeon\r\nMBBS, FRCS (England), LMSSA (England)', 6, 'active', '2025-10-30 10:45:54', '2025-10-30 10:45:54', '$2y$10$oo.X3ZCAVoESnoedrV8.ReCGOELwlclm2jUAo5pp8YS', 'Zubair Mirza'),
(43, 'Muniba', 'Tahir', 6, 'munibatahir@gmail.com', '123', 'Private', 20, NULL, 'Orthopedic Surgeon\r\nMBBS, FRCS (England), LMSSA (England)', 9, 'active', '2025-10-30 10:48:56', '2025-10-30 10:48:56', '$2y$10$9s8aa1vlyGVDOmhLKSMKBuanDRxJNk5uT70yMpA.IUS', 'muniba'),
(44, ' Adnan', ' Mehmood', 4, 'adnanmehmood@gmail.com', '03335698741', 'Private', 20, NULL, 'Dermatologist, Hair Transplant Surgeon\r\nMBBS, MD (Dermatology), Post Graduation Diploma in Aesthetic Dermatology,', 9, 'active', '2025-10-30 10:52:10', '2025-10-30 10:52:10', '$2y$10$T94gwBueQ0fnE8NKqwiVruax7Ucn0SxyI4VqeOuW2Ak', 'adnan'),
(45, 'Sana', ' Fatima', 2, 'Sanafatima@gmail.com', '0300258963', 'Private', 20, NULL, 'Neurologist\r\nMBBS, FCPS (Neurology)', 10, 'active', '2025-10-30 10:54:30', '2025-10-30 10:54:30', '$2y$10$6CHQoL1.0hxFjcFvlGYndeC6PbcxwUDCpRxva6DD8TO', 'Sana Fatima'),
(46, 'Ambreen', ' Farhan', 5, 'Ambreenfarhan@gmail.com', '03112524575', 'Private', 20, NULL, 'Orthopedic Surgeon\r\nMBBS, FCPS (Orthopedic Surgery)', 5, 'active', '2025-10-30 10:58:01', '2025-10-30 10:58:01', '$2y$10$veS8uODzuYiOz6ZxSJ7K3OIrS/sho3Hs2tqnfrWIPAX', 'Ambreen '),
(47, 'Prof. Asher', ' Ahmed', 4, 'asherahmed@gmail.com', '03206578954', 'Private', 21, NULL, 'Dermatologist, Aesthetic Physician, Cosmetologist\r\nMBBS, FCPS (Dermatology)', 12, 'active', '2025-10-31 10:26:12', '2025-10-31 10:26:12', '$2y$10$DQy0wLAgK4xBUWXpMrWfCeQPw5jE5CwFhxV9MTOMOgc', 'asher ahmed'),
(48, 'Maliha Akhtar ', 'Qureshi', 3, 'malihaakhter@gmail.com', '03339872552', 'Private', 21, NULL, 'Pediatrician\r\nMBBS, FCPS (Pediatrics)', 13, 'active', '2025-10-31 10:30:24', '2025-10-31 10:30:24', '$2y$10$B834BUiKv0H35rqD22tot.zf83R1/KFzOS4AtQn5lV4', 'Maliha Akhtar '),
(49, 'Naveed ', 'Javed', 2, 'Naveedjaved@gmail.com', '03607891425', 'Private', 21, NULL, 'Neurologist, Psychiatrist\r\nMBChB (UK), MD (Neuro - Medicine) USA, MRCPsych UK, PhD (Oxford) UK, International', 14, 'active', '2025-10-31 10:36:02', '2025-10-31 10:36:02', '$2y$10$crb70/OKEh6QBKXzJwaIseePQMBrq2cjfN94N1lrkj3', 'Naveed Javed'),
(50, 'Tanveer', 'Sadique', 5, 'TanveerSadique@gmail.com', '03116549725', 'Private', 21, NULL, 'Orthopedic Surgeon\r\nMBBS, AO Felloship, FRCS (Orthopaedic), Intercollegiate Board in Orthopedic', 15, 'active', '2025-10-31 10:38:27', '2025-10-31 10:38:27', '$2y$10$h1EWWsMn0S3mwcHzOmmTq.Aso8seBKwCoW0koNPtrSQ', 'Tanveer Sadique');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `emergency_contact_name` varchar(100) DEFAULT NULL,
  `emergency_contact_phone` varchar(20) DEFAULT NULL,
  `medical_history` text DEFAULT NULL,
  `allergies` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `full_name`, `last_name`, `phone`, `address`, `city_id`, `date_of_birth`, `gender`, `emergency_contact_name`, `emergency_contact_phone`, `medical_history`, `allergies`, `status`, `created_at`, `updated_at`, `password`, `email`, `username`) VALUES
(9, 'Muhammad Talha', 'Talha', '985631562', '', 19, '1990-09-07', 'male', '', '98746116974', '', '', 'inactive', '2025-10-23 14:47:54', '2025-10-25 16:47:19', '$2y$10$L0r51lx5uqIywOw7sUIuJOv/vZb6PC9hFJx5NeVH4P3PpCZEDqkTW', 'talha1@gmail.com', 'talhakhan'),
(10, 'ali', 'khan', '0350245825', 'karachi', NULL, '2005-07-29', 'male', NULL, NULL, NULL, NULL, 'active', '2025-10-30 10:23:35', '2025-10-30 10:23:35', '$2y$10$uqdkrVKNmti1e.QP4LmIIu9BSB71cU0anOfjulB9cOIHKIoH1Hwsq', 'ali@gmail.com', 'ali123');

-- --------------------------------------------------------

--
-- Table structure for table `specializations`
--

CREATE TABLE `specializations` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `specializations`
--

INSERT INTO `specializations` (`id`, `name`, `description`, `status`, `created_at`) VALUES
(1, 'Cardiology', 'Heart and cardiovascular system specialists', 'active', '2025-10-12 15:21:54'),
(2, 'Neurology', 'Brain and nervous system specialists', 'active', '2025-10-12 15:21:54'),
(3, 'Pediatrics', 'Child healthcare specialists', 'active', '2025-10-12 15:21:54'),
(4, 'Dermatology', 'Skin, hair, and nail specialists', 'active', '2025-10-12 15:21:54'),
(5, 'Orthopedics', 'Bone and joint specialists', 'active', '2025-10-12 15:21:54'),
(6, 'Gynecology', 'Women health specialists', 'active', '2025-10-12 15:21:54');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('super_admin','manager','content_editor','viewer') DEFAULT 'viewer',
  `status` enum('active','inactive','suspended') DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `email`, `role`, `status`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$9vqfyfECKA3rwzEeDJ6kEeGRVFXRxYTQ/poBHwt.Jk.HQvBEWXP4C', 'Administrator', 'admin1@medicare.com', 'super_admin', 'active', '2025-10-31 03:18:23', '2025-10-12 15:22:24', '2025-10-31 10:18:23'),
(3, 'basimkhan', '$2y$10$kQwm1VID3w3iZ1eleaoyhufqfyNs/9HJFIGs4puYtBNyU4m9pemvy', 'Muhammad basim', 'admin3@medicare.com', 'manager', 'active', NULL, '2025-10-22 19:14:37', '2025-10-25 18:47:05');

-- --------------------------------------------------------

--
-- Table structure for table `website_content`
--

CREATE TABLE `website_content` (
  `id` int(11) NOT NULL,
  `page_section` varchar(100) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `website_content`
--

INSERT INTO `website_content` (`id`, `page_section`, `title`, `content`, `image_url`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'about_hero', 'About Care Group', 'We are committed to providing exceptional healthcare services with compassion and excellence. Our team of dedicated professionals works tirelessly to ensure the well-being of our patients.', '/images/about-hero.jpg', 1, 1, '2025-10-25 18:10:13', '2025-10-25 18:10:13'),
(2, 'about_mission', 'Our Mission', 'To provide compassionate, high-quality healthcare that improves the lives of our patients and communities we serve through innovative medical solutions and personalized care.', NULL, 2, 1, '2025-10-25 18:10:13', '2025-10-25 18:10:13'),
(3, 'about_vision', 'Our Vision', 'To be the leading healthcare provider recognized for excellence in patient care, medical innovation, and community health improvement.', NULL, 3, 1, '2025-10-25 18:10:13', '2025-10-25 18:10:13'),
(4, 'about_values', 'Our Values', 'Compassion, Excellence, Integrity, Innovation, and Patient-Centered Care guide everything we do at Care Group.', NULL, 4, 1, '2025-10-25 18:10:13', '2025-10-25 18:10:13'),
(5, 'about_history', 'Our Story', 'Founded in 2008, Care Group has grown from a single clinic to a comprehensive healthcare network serving thousands of patients across multiple locations. Our journey is built on a foundation of trust, quality care, and continuous improvement.', '/images/history.jpg', 5, 1, '2025-10-25 18:10:13', '2025-10-25 18:10:13'),
(6, 'about_team', 'Meet Our Team', 'Our dedicated team of healthcare professionals includes experienced doctors, nurses, and support staff who are committed to providing the highest standard of medical care.', '/images/team.jpg', 6, 1, '2025-10-25 18:10:13', '2025-10-25 18:10:13'),
(7, 'about_stats', 'Our Impact', 'With over 15 years of experience, we have built a reputation for excellence in healthcare delivery and patient satisfaction.', NULL, 7, 1, '2025-10-25 18:10:13', '2025-10-25 18:10:13'),
(8, 'about_why_choose', 'Why Choose Care Group?', 'We combine advanced medical technology with compassionate care to deliver exceptional healthcare experiences for all our patients.', NULL, 8, 1, '2025-10-25 18:10:13', '2025-10-25 18:10:13'),
(9, 'team_member', 'Dr. Sarah Johnson', 'Chief Medical Officer with 20+ years of experience in healthcare management and patient care.', '/images/team/dr-sarah.jpg', 1, 1, '2025-10-25 18:10:13', '2025-10-25 18:10:13'),
(10, 'team_member', 'Dr. Michael Chen', 'Senior Cardiologist specializing in heart disease prevention and treatment.', '/images/team/dr-chen.jpg', 2, 1, '2025-10-25 18:10:13', '2025-10-25 18:10:13'),
(11, 'team_member', 'Dr. Maria Rodriguez', 'Pediatric Specialist dedicated to children\'s health and wellness.', '/images/team/dr-rodriguez.jpg', 3, 1, '2025-10-25 18:10:13', '2025-10-25 18:10:13'),
(12, 'why_point', 'Expert Medical Team', 'Our doctors and healthcare professionals are highly qualified and experienced in their respective fields.', NULL, 1, 1, '2025-10-25 18:10:13', '2025-10-25 18:10:13'),
(13, 'why_point', 'Advanced Technology', 'We use state-of-the-art medical equipment and technology for accurate diagnosis and treatment.', NULL, 2, 1, '2025-10-25 18:10:13', '2025-10-25 18:10:13'),
(14, 'why_point', 'Patient-Centered Care', 'Every patient receives personalized attention and care tailored to their specific needs.', NULL, 3, 1, '2025-10-25 18:10:13', '2025-10-25 18:10:13'),
(15, 'why_point', 'Easy Appointment System', 'Our streamlined booking process makes it simple to schedule appointments anytime.', NULL, 4, 1, '2025-10-25 18:10:13', '2025-10-25 18:10:13'),
(16, 'about_contact', 'Get In Touch', 'We\'re here to answer any questions you may have about our services or to help you schedule an appointment.', NULL, 9, 1, '2025-10-25 18:10:13', '2025-10-25 18:10:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `fk_appointments_doctor` (`doctor_id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `specialization_id` (`specialization_id`),
  ADD KEY `fk_doctor_city` (`city_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `fk_patient_city` (`city_id`);

--
-- Indexes for table `specializations`
--
ALTER TABLE `specializations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `website_content`
--
ALTER TABLE `website_content`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_page_section` (`page_section`),
  ADD KEY `idx_active_order` (`is_active`,`display_order`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `specializations`
--
ALTER TABLE `specializations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `website_content`
--
ALTER TABLE `website_content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`),
  ADD CONSTRAINT `fk_appointments_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`specialization_id`) REFERENCES `specializations` (`id`),
  ADD CONSTRAINT `fk_doctor_city` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_doctors_city` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `fk_patient_city` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_patients_city` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
